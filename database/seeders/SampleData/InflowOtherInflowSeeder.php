<?php

namespace Database\Seeders\SampleData;

use App\Models\Customer;
use App\Models\Inflows\OtherInflow;
use App\Models\Inflows\OtherInflowItem;
use App\Models\Inflows\OtherInflowPeriod;
use App\Models\Project;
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

class InflowOtherInflowSeeder extends Seeder
{
    use GeneratesActivityLog, GeneratesApprovals, GeneratesAttachments, GeneratesDates, GeneratesDocumentStamp, GeneratesStatuses;

    public SampleDataSeeder $config;

    public int $organizationId;

    public function run(): void
    {
        $count = $this->config->countFor('other-inflows');

        $this->ensurePdfDocumentSettings($this->organizationId, 'other-inflows');

        [$customer, $project] = $this->resolveCustomerAndProject();
        $this->reconcileSampleOptionalParentCount(OtherInflow::class, 'OTHER-INFLOW', $count);
        $this->reconcileSampleBusinessFieldCount(OtherInflowPeriod::class, 'description', "SAMPLE-OTHER-INFLOW-PERIOD-{$this->organizationId}-%", $count);
        $start = $this->sampleSequenceStart('OTHER-INFLOW', OtherInflow::class);

        for ($i = 0; $i < $count; $i++) {
            $this->seedOtherInflow($customer, $project, $start + $i);
        }
    }

    private function resolveCustomerAndProject(): array
    {
        $customer = Customer::where('organization_id', $this->organizationId)
            ->inRandomOrder()
            ->first();

        if (! $customer) {
            $customer = Customer::factory()->create([
                'organization_id' => $this->organizationId,
            ]);
        }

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

        return [$customer, $project];
    }

    private function seedOtherInflow(Customer $customer, Project $project, int $index): void
    {
        $at = $this->randomDateTime();
        $key = $this->sampleCode('OTHER-INFLOW', $index);
        $periodKey = $this->sampleCode('OTHER-INFLOW-PERIOD', $index);
        $total = $this->amountFor('other-inflows');
        $firstAmount = round($total / 2, 2);
        $amounts = [$firstAmount, round($total - $firstAmount, 2)];

        $period = OtherInflowPeriod::updateOrCreate(
            ['organization_id' => $this->organizationId, 'description' => $periodKey],
            [
                'description' => $periodKey,
                'customer_id' => $customer->id,
                'project_id' => $project->id,
                'creator_id' => $this->config->creatorId,
                'period' => 'onetime',
                'start_date' => $at->toDateString(),
                'end_date' => $at->toDateString(),
                'grand_total' => $total,
                'notes' => 'Sample data',
                'created_at' => $at,
                'updated_at' => $at,
            ]
        );
        $this->backdateModel($period, $at);

        $inflow = OtherInflow::updateOrCreate(
            ['organization_id' => $this->organizationId, 'code_optional' => $key],
            [
                'code_optional' => $key,
                'customer_id' => $customer->id,
                'project_id' => $project->id,
                'creator_id' => $this->config->creatorId,
                'other_inflow_period_id' => $period->id,
                'description' => 'Sample other inflow',
                'expected_date' => $at->toDateString(),
                'start_date' => null,
                'end_date' => null,
                'total_expected_amt' => $total,
                'frequency' => 'onetime',
                'weekday' => null,
                'received_date' => null,
                'notes' => 'Sample data',
                'created_at' => $at,
                'updated_at' => $at,
            ]
        );
        $this->backdateModel($inflow, $at);

        $this->backdateSubjectActivities($inflow, $at);

        foreach ($amounts as $i => $amount) {
            $item = OtherInflowItem::firstOrCreate(
                [
                    'organization_id' => $this->organizationId,
                    'other_inflow_id' => $inflow->id,
                    'ref_no' => $this->sampleCode('OTHER-INFLOW-ITEM', $i + 1),
                ],
                [
                    'inflow_item' => 'Miscellaneous income',
                    'expected_amt' => $amount,
                    'created_at' => $at,
                    'updated_at' => $at,
                ]
            );
            $this->backdateModel($item, $at);
        }

        $chain = $this->applyStatusChain($inflow, 'other-inflow', $at);
        $this->seedApprovalTrail($inflow, $chain, $this->organizationId);

        if ($chain['final']['key'] === 'Received') {
            $receivedAt = $chain['dates'][count($chain['dates']) - 1];
            $inflow->received_date = $receivedAt->toDateString();
            $inflow->timestamps = false;
            $inflow->updated_at = $receivedAt;
            $inflow->save();
            $inflow->timestamps = true;
        }

        $finalAt = $chain['dates'][count($chain['dates']) - 1];
        $period->statusFlags()
            ->where('remarks', 'like', 'Sample data:%')
            ->where('name', '!=', $chain['final']['key'])
            ->delete();
        $periodFlag = $period->statusFlags()->firstOrCreate(
            ['name' => $chain['final']['key']],
            [
                'remarks' => "Sample data: {$chain['final']['display']}",
                'date' => $finalAt->toDateString(),
                'creator_id' => $this->config->creatorId,
                'created_at' => $finalAt,
                'updated_at' => $finalAt,
            ]
        );
        $this->backdateModel($periodFlag, $finalAt);

        $this->attachSampleFiles($inflow, $at, $chain['reachedApproved']);
        $this->attachSignatories($inflow, $inflow->document_type, $this->organizationId);
        foreach ($inflow->signatories as $signatory) {
            $this->backdateModel($signatory, $at);
        }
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
