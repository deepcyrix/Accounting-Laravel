<?php

namespace Database\Seeders\SampleData;

use App\Models\Core\JournalEntry;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\PaymentRequestItem;
use App\Models\Project;
use App\Models\TaxCode;
use App\Models\Vendor;
use Carbon\Carbon;
use Database\Seeders\SampleData\Concerns\GeneratesActivityLog;
use Database\Seeders\SampleData\Concerns\GeneratesApprovals;
use Database\Seeders\SampleData\Concerns\GeneratesAttachments;
use Database\Seeders\SampleData\Concerns\GeneratesDates;
use Database\Seeders\SampleData\Concerns\GeneratesDocumentStamp;
use Database\Seeders\SampleData\Concerns\GeneratesStatuses;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class OutflowPaymentRequestSeeder extends Seeder
{
    use GeneratesActivityLog, GeneratesApprovals, GeneratesAttachments, GeneratesDates, GeneratesDocumentStamp, GeneratesStatuses;

    public SampleDataSeeder $config;

    public int $organizationId;

    public function run(): void
    {
        $count = $this->config->countFor('payment-requests');

        $vendor = $this->resolveVendor();
        $taxCode = TaxCode::query()->first();
        $project = Project::where('organization_id', $this->organizationId)->inRandomOrder()->first();
        $types = ['ip', 'dr', 're'];
        $mops = ['chv', 'wt', 'cav', 'pcv', 'txv'];
        $this->reconcileSampleOptionalParentCount(PaymentRequest::class, 'PAYMENT-REQUEST', $count);
        $start = $this->sampleSequenceStart('PAYMENT-REQUEST', PaymentRequest::class);

        for ($i = 0; $i < $count; $i++) {
            $this->seedPaymentRequest([
                'vendor' => $vendor,
                'taxCode' => $taxCode,
                'project' => $project ?? $this->resolveProject(),
                'type' => $types[$i % count($types)],
                'mop' => $mops[$i % count($mops)],
            ], $start + $i);
        }
    }

    protected function seedPaymentRequest(array $options, int $index = 0): PaymentRequest
    {
        $orgId = $this->organizationId;
        $at = $this->randomDateTime();
        $total = $this->amountFor('payment-requests');
        $requestDate = $at->toDateString();
        $key = $this->sampleCode('PAYMENT-REQUEST', $index);

        $pr = PaymentRequest::updateOrCreate(
            ['organization_id' => $orgId, 'code_optional' => $key],
            [
                'code_optional' => $key,
                'requestor' => $this->randomActorName(),
                'type' => $options['type'],
                'mop' => $options['mop'],
                'purpose' => 'Sample payment request for seed data',
                'request_date' => $requestDate,
                'req_payment_date' => $this->randomDate($requestDate),
                'payee_id' => $options['vendor']->id,
                'project_id' => $options['project']?->id,
                'total_amt' => $total,
                'total_amt_lewt' => $total,
                'instructions' => 'Process during business hours',
                'creator_id' => $this->config->creatorId,
                'tax_code_id' => $options['taxCode']?->id,
                'created_at' => $at,
                'updated_at' => $at,
            ]
        );
        $pr->tax_code_id = $options['taxCode']?->id;
        $pr->save();
        $this->backdateDoc($pr, $at);

        $this->seedItems($pr, $total, $at);

        $chain = $this->applyStatusChain($pr, 'payment-request', $pr->created_at);
        $this->seedApprovalTrail($pr, $chain, $orgId);

        $this->attachSampleFiles($pr, $at, $options['mop'] === 'wt');
        $this->attachSignatories($pr, $pr->document_type, $orgId);
        $this->backdateSignatories($pr, $at);
        $this->ensurePdfDocumentSettings($orgId, $pr->document_type);

        $approvedAt = $this->approvalDate($chain);
        if ($approvedAt) {
            $this->createJournalEntry($pr, $approvedAt);
        }

        if ($this->config->withAudit) {
            $this->logSample($pr, 'created', 'created', $at);
        }

        return $pr;
    }

    protected function seedItems(PaymentRequest $pr, float $total, Carbon $at): void
    {
        $count = mt_rand(1, 3);
        $names = collect(range(1, $count))->map(fn ($i) => $this->sampleCode('PAYMENT-REQUEST-ITEM', $i));
        PaymentRequestItem::query()
            ->where('payment_request_id', $pr->id)
            ->where('name', 'like', 'SAMPLE-PAYMENT-REQUEST-ITEM-'.$this->organizationId.'-%')
            ->whereNotIn('name', $names)
            ->delete();

        foreach ($this->splitAmount($total, $count) as $i => $amount) {
            $item = PaymentRequestItem::firstOrCreate(
                [
                    'organization_id' => $this->organizationId,
                    'payment_request_id' => $pr->id,
                    'name' => $this->sampleCode('PAYMENT-REQUEST-ITEM', $i + 1),
                ],
                [
                    'amt' => $amount,
                    'purpose' => 'Seed data line',
                    'created_at' => $this->randomDateTime($at->toDateTimeString()),
                    'updated_at' => $this->randomDateTime($at->toDateTimeString()),
                ]
            );
            $itemAt = $this->randomDateTime($at->toDateTimeString());
            $this->backdateDoc($item, $itemAt);
            $this->attachSampleFiles($item, $itemAt);
        }
    }

    protected function resolveVendor(): Vendor
    {
        $vendor = Vendor::where('organization_id', $this->organizationId)->inRandomOrder()->first();

        if ($vendor) {
            return $vendor;
        }

        $vendor = Vendor::factory()->create(['organization_id' => $this->organizationId]);
        $this->backdateDoc($vendor, $this->randomDateTime());

        return $vendor;
    }

    protected function resolveProject(): ?Project
    {
        $project = Project::where('organization_id', $this->organizationId)->inRandomOrder()->first();

        if ($project) {
            return $project;
        }

        [$contractDate, $startDate, $completionDate] = $this->projectLifecycleDates();
        $project = Project::factory()->create([
            'organization_id' => $this->organizationId,
            'contract_date' => $contractDate,
            'start_date' => $startDate,
            'completion_date' => $completionDate,
        ]);
        $this->backdateDoc($project, $this->rangeStart());

        return $project;
    }

    protected function randomActorName(): string
    {
        $actors = $this->orgActors($this->organizationId);
        $user = $actors->isNotEmpty() ? $actors->random() : auth()->user();

        return $user ? trim("{$user->first_name} {$user->last_name}") : 'Sample Requestor';
    }

    protected function approvalDate(array $chain): ?Carbon
    {
        foreach ($chain['steps'] as $i => $step) {
            if ($this->isApprovedStep($step)) {
                return $chain['dates'][$i];
            }
        }

        return null;
    }

    protected function createJournalEntry(PaymentRequest $pr, Carbon $at): void
    {
        $amount = (float) $pr->total_amt;
        if ($amount <= 0 || $pr->journalEntries()->exists()) {
            return;
        }

        $je = new JournalEntry([
            'organization_id' => $this->organizationId,
            'project_id' => $pr->project_id,
            'description' => $pr->journal_description,
            'journal_date' => $at->toDateString(),
            'posting_status' => 'unposted',
            'debit_amount' => $amount,
            'credit_amount' => $amount,
            'ledger_amount' => $amount,
        ]);
        $je->creator_id = $this->config->creatorId;
        $pr->journalEntries()->save($je);
        $this->backdateModel($je, $at);
    }

    protected function backdateDoc(Model $doc, Carbon $at): void
    {
        $this->backdateModel($doc, $at);

        if (method_exists($doc, 'moneyable')) {
            $money = $doc->moneyable()->first();
            if ($money) {
                $this->backdateModel($money, $at);
            }
        }
    }

    protected function backdateSignatories(Model $doc, Carbon $at): void
    {
        if (! method_exists($doc, 'signatories')) {
            return;
        }

        foreach ($doc->signatories()->get() as $signatory) {
            $this->backdateModel($signatory, $at);
        }
    }

    protected function splitAmount(float $total, int $count): array
    {
        if ($count <= 1) {
            return [round($total, 2)];
        }

        $weights = [];
        for ($i = 0; $i < $count; $i++) {
            $weights[] = mt_rand(10, 100);
        }

        $weightSum = array_sum($weights);
        $amounts = [];
        $running = 0.0;

        for ($i = 0; $i < $count - 1; $i++) {
            $amount = round($total * $weights[$i] / $weightSum, 2);
            $amounts[] = $amount;
            $running += $amount;
        }

        $last = round($total - $running, 2);
        if ($last <= 0) {
            return $this->equalSplit($total, $count);
        }

        $amounts[] = $last;

        return $amounts;
    }

    protected function equalSplit(float $total, int $count): array
    {
        $base = floor($total * 100 / $count) / 100;
        $amounts = array_fill(0, $count, $base);
        $amounts[$count - 1] = round($total - $base * ($count - 1), 2);

        return $amounts;
    }
}
