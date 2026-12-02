<?php

namespace Database\Seeders\SampleData;

use App\Models\Banking\BankAccount;
use App\Models\Customer;
use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Project;
use App\Models\User;
use App\Models\UserPosition;
use Carbon\Carbon;
use Database\Seeders\SampleData\Concerns\GeneratesActivityLog;
use Database\Seeders\SampleData\Concerns\GeneratesApprovals;
use Database\Seeders\SampleData\Concerns\GeneratesAttachments;
use Database\Seeders\SampleData\Concerns\GeneratesDates;
use Database\Seeders\SampleData\Concerns\GeneratesDocumentStamp;
use Database\Seeders\SampleData\Concerns\GeneratesStatuses;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Spatie\Activitylog\Models\Activity;

class InflowAcknowledgementReceiptSeeder extends Seeder
{
    use GeneratesActivityLog, GeneratesApprovals, GeneratesAttachments, GeneratesDates, GeneratesDocumentStamp, GeneratesStatuses;

    public SampleDataSeeder $config;

    public int $organizationId;

    public function run(): void
    {
        $count = $this->config->countFor('acknowledgement-receipts');

        $this->ensurePdfDocumentSettings($this->organizationId, 'acknowledgment-receipts');

        $customer = $this->resolveCustomer();
        $project = $this->resolveProject($customer);
        $bankAccount = BankAccount::where('organization_id', $this->organizationId)->first();
        if (! $bankAccount) {
            throw new \LogicException('A validated organization bank account is required before acknowledgement receipts are seeded.');
        }
        $receiver = $this->resolveReceiver();
        $receiverPosition = $receiver
            ? UserPosition::where('user_id', $receiver->id)
                ->where('organization_id', $this->organizationId)
                ->value('position')
            : null;
        $receiverPosition = $receiverPosition ?? 'Staff';
        $this->reconcileSampleOptionalParentCount(AcknowledgementReceipt::class, 'ACK', $count);
        $start = $this->sampleSequenceStart('ACK', AcknowledgementReceipt::class);

        for ($i = 0; $i < $count; $i++) {
            $this->seedReceipt($customer, $project, $bankAccount, $receiver, $receiverPosition, $start + $i);
        }
    }

    private function resolveCustomer(): Customer
    {
        $customer = Customer::where('organization_id', $this->organizationId)
            ->inRandomOrder()
            ->first();

        if (! $customer) {
            $customer = Customer::factory()->create([
                'organization_id' => $this->organizationId,
            ]);
        }

        return $customer;
    }

    private function resolveProject(Customer $customer): Project
    {
        $project = Project::where('organization_id', $this->organizationId)
            ->where('customer_id', $customer->id)
            ->inRandomOrder()
            ->first();

        if (! $project) {
            [$contractDate, $startDate, $completionDate] = $this->projectLifecycleDates();
            $project = Project::factory()->for($customer)->create([
                'organization_id' => $this->organizationId,
                'contract_date' => $contractDate,
                'start_date' => $startDate,
                'completion_date' => $completionDate,
            ]);
            $this->backdateModel($project, $this->rangeStart());
        }

        return $project;
    }

    private function resolveReceiver(): ?User
    {
        $actors = $this->orgActors($this->organizationId);

        return $actors->firstWhere('id', $this->config->creatorId) ?? $actors->first();
    }

    private function seedReceipt(Customer $customer, Project $project, BankAccount $bankAccount, ?User $receiver, string $receiverPosition, int $index): void
    {
        $at = $this->randomDateTime();
        $key = $this->sampleCode('ACK', $index);

        $receipt = AcknowledgementReceipt::updateOrCreate(
            ['organization_id' => $this->organizationId, 'code_optional' => $key],
            [
                'code_optional' => $key,
                'received_from' => $customer->entry,
                'customer_id' => $customer->id,
                'project_id' => $project->id,
                'amount' => $this->amountFor('acknowledgement-receipts'),
                'bank_id' => $bankAccount->bank_id,
                'bank_account_id' => $bankAccount->id,
                'branch' => 'Main',
                'reference' => 'REF-'.$index,
                'terms' => 'Net 30',
                'purpose' => 'Payment for services rendered',
                'type' => 'customer_deposit',
                'receiver' => $receiver ? trim($receiver->first_name.' '.$receiver->last_name) : 'Sample Receiver',
                'receiver_position' => $receiverPosition,
                'received_date' => null,
                'creator_id' => $this->config->creatorId,
                'created_at' => $at,
                'updated_at' => $at,
            ]
        );
        $this->backdateModel($receipt, $at);
        $this->backdateSubjectActivities($receipt, $at);

        $chain = $this->applyStatusChain($receipt, 'acknowledgement-receipt', $at);
        $this->seedApprovalTrail($receipt, $chain, $this->organizationId);

        if ($chain['final']['key'] === 'Received') {
            $this->markReceived($receipt, $chain['dates'][count($chain['dates']) - 1], $receiver, $receiverPosition);
        }

        $this->attachSampleFiles($receipt, $at, $chain['reachedApproved']);
        $this->attachSignatories($receipt, $receipt->document_type, $this->organizationId);
        foreach ($receipt->signatories as $signatory) {
            $this->backdateModel($signatory, $at);
        }
    }

    private function markReceived(AcknowledgementReceipt $receipt, Carbon $at, ?User $receiver, string $receiverPosition): void
    {
        $receipt->received_date = $at;
        $receipt->uploaded_date = $at;
        $receipt->updated_at = $at;
        $receipt->save();

        $stamp = $receipt->approvers()->firstOrCreate(
            [
                'organization_id' => $this->organizationId,
                'type' => 'receiver',
            ],
            [
                'creator_id' => $receiver?->id ?? $this->config->creatorId,
                'date_approved' => $at,
                'position' => $receiverPosition,
                'remarks' => 'Sample data',
                'created_at' => $at,
                'updated_at' => $at,
            ]
        );
        $this->backdateModel($stamp, $at);
    }

    private function backdateSubjectActivities(Model $model, Carbon $at): void
    {
        Activity::query()
            ->where('subject_type', $model->getMorphClass())
            ->where('subject_id', $model->getKey())
            ->where(function ($query) {
                $query->where('created_at', '<', Carbon::parse($this->config->from)->startOfDay())
                    ->orWhere('created_at', '>', Carbon::parse($this->config->to)->endOfDay());
            })
            ->update([
                'created_at' => $at,
                'updated_at' => $at,
            ]);
    }

    private function pick(array $values): string
    {
        return $values[array_rand($values)];
    }
}
