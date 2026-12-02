<?php

namespace Database\Seeders\SampleData;

use App\Models\Core\JournalEntry;
use App\Models\Outflows\AllocationItem;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\BudgetAllocationPeriod;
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

class OutflowBudgetAllocationSeeder extends Seeder
{
    use GeneratesActivityLog, GeneratesApprovals, GeneratesAttachments, GeneratesDates, GeneratesDocumentStamp, GeneratesStatuses;

    public SampleDataSeeder $config;

    public int $organizationId;

    public function run(): void
    {
        $count = $this->config->countFor('budget-allocations');

        $vendor = $this->resolveVendor();
        $taxCode = TaxCode::query()->first();
        $this->reconcileSampleOptionalParentCount(BudgetAllocation::class, 'BUDGET-ALLOCATION', $count);
        $this->reconcileSampleBusinessFieldCount(BudgetAllocationPeriod::class, 'notes', "SAMPLE-BUDGET-PERIOD-{$this->organizationId}-%", $count);
        $this->reconcileSampleOptionalParentCount(PaymentRequest::class, 'BUDGET-ALLOCATION', $count);
        $start = $this->sampleSequenceStart('BUDGET-ALLOCATION', BudgetAllocation::class);

        for ($i = 0; $i < $count; $i++) {
            $this->seedBudgetAllocation($vendor, $taxCode, $start + $i);
        }
    }

    protected function seedBudgetAllocation(Vendor $vendor, ?TaxCode $taxCode, int $index): void
    {
        $orgId = $this->organizationId;
        $at = $this->randomDateTime();
        $total = $this->amountFor('budget-allocations');
        $project = $this->resolveProject();
        $purpose = 'Sample budget allocation for seed data';
        $key = $this->sampleCode('BUDGET-ALLOCATION', $index);
        $periodKey = $this->sampleCode('BUDGET-PERIOD', $index);

        $period = BudgetAllocationPeriod::updateOrCreate(
            ['organization_id' => $orgId, 'notes' => $periodKey],
            [
                'notes' => $periodKey,
                'project_id' => $project->id,
                'creator_id' => $this->config->creatorId,
                'requestor' => $this->randomActorName(),
                'purpose' => $purpose,
                'period' => 'onetime',
                'start_date' => $at->toDateString(),
                'end_date' => $this->randomDate($at->toDateString()),
                'grand_total' => $total,
                'vendor_id' => $vendor->id,
                'created_at' => $at,
                'updated_at' => $at,
            ]
        );
        $period->forceFill([
            'vendor_id' => $vendor->id,
            'creator_id' => $this->config->creatorId,
        ]);
        $period->save();
        $this->backdateDoc($period, $at);

        $ba = BudgetAllocation::updateOrCreate(
            ['organization_id' => $orgId, 'code_optional' => $key],
            [
                'code_optional' => $key,
                'creator_id' => $this->config->creatorId,
                'project_id' => $project->id,
                'payee_id' => $vendor->id,
                'budget_allocation_period_id' => $period->id,
                'requestor' => $period->requestor,
                'purpose' => $purpose,
                'request_date' => $at->toDateString(),
                'frequency' => 'onetime',
                'approx_date' => $this->randomDate($at->toDateString()),
                'start_date' => $at->toDateString(),
                'end_date' => $period->end_date,
                'total_amt' => $total,
                'notes' => 'Seed data allocation',
                'created_at' => $at,
                'updated_at' => $at,
            ]
        );
        $this->backdateDoc($ba, $at);

        $this->seedItems($ba, $total, $at);

        $chain = $this->applyStatusChain($ba, 'budget-allocation', $ba->created_at);
        $this->applyLifecycleDates($ba, $chain);
        $this->seedApprovalTrail($ba, $chain, $orgId);

        $approvedAt = $this->approvalDate($chain);

        $this->linkPaymentRequest($ba, $vendor, $taxCode, $total, $approvedAt ?? $ba->created_at, $key);

        $this->attachSampleFiles($ba, $at);
        $this->attachSignatories($ba, $ba->document_type, $orgId);
        $this->backdateSignatories($ba, $at);
        $this->ensurePdfDocumentSettings($orgId, $ba->document_type);

        if ($approvedAt) {
            $this->createJournalEntry($ba, $approvedAt);
        }

        if ($this->config->withAudit) {
            $this->logSample($ba, 'created', 'created', $at);
        }
    }

    protected function seedItems(BudgetAllocation $ba, float $total, Carbon $at): void
    {
        foreach ($this->splitAmount($total, mt_rand(1, 4)) as $i => $amount) {
            $item = AllocationItem::firstOrCreate(
                [
                    'organization_id' => $this->organizationId,
                    'budget_allocation_id' => $ba->id,
                    'ref_no' => $this->sampleCode('BUDGET-ALLOCATION-ITEM', $i + 1),
                ],
                [
                    'allocation_item' => 'Sample allocation item',
                    'approx_amt' => $amount,
                    'created_at' => $at,
                    'updated_at' => $at,
                ]
            );
            $this->backdateDoc($item, $at);
        }
    }

    protected function linkPaymentRequest(BudgetAllocation $ba, Vendor $vendor, ?TaxCode $taxCode, float $total, Carbon $minStart, string $key): void
    {
        $pr = $this->seedPaymentRequest($vendor, $taxCode, $total, $minStart, $key);

        $ba->paymentRequests()->sync([
            $pr->id => [
                'amount' => $total,
                'created_at' => $pr->created_at,
                'updated_at' => $pr->created_at,
            ],
        ]);
    }

    protected function seedPaymentRequest(Vendor $vendor, ?TaxCode $taxCode, float $total, Carbon $minStart, string $allocationKey): PaymentRequest
    {
        $at = $this->randomDateTime($minStart->toDateTimeString());
        $requestDate = $at->toDateString();

        $key = $allocationKey.'-REQUEST';
        $pr = PaymentRequest::updateOrCreate(
            ['organization_id' => $this->organizationId, 'code_optional' => $key],
            [
                'code_optional' => $key,
                'requestor' => $this->randomActorName(),
                'type' => 'ip',
                'mop' => 'wt',
                'purpose' => 'Sample budget allocation payment request',
                'request_date' => $requestDate,
                'req_payment_date' => $this->randomDate($requestDate),
                'payee_id' => $vendor->id,
                'total_amt' => $total,
                'total_amt_lewt' => $total,
                'instructions' => 'Process upon budget release',
                'creator_id' => $this->config->creatorId,
                'created_at' => $at,
                'updated_at' => $at,
            ]
        );
        $pr->tax_code_id = $taxCode?->id;
        $pr->save();
        $this->backdateDoc($pr, $at);

        $item = PaymentRequestItem::firstOrCreate(
            ['organization_id' => $this->organizationId, 'payment_request_id' => $pr->id, 'name' => $this->sampleCode('BUDGET-ALLOCATION-REQUEST-ITEM', $pr->id)],
            ['amt' => $total, 'purpose' => 'Seed data line', 'created_at' => $at, 'updated_at' => $at]
        );
        $this->backdateDoc($item, $at);

        $chain = $this->applyStatusChain($pr, 'payment-request', $pr->created_at);
        $this->seedApprovalTrail($pr, $chain, $this->organizationId);
        $this->attachSampleFiles($pr, $at, true);
        $this->attachSignatories($pr, $pr->document_type, $this->organizationId);
        $this->backdateSignatories($pr, $at);
        $this->ensurePdfDocumentSettings($this->organizationId, $pr->document_type);

        $approvedAt = $this->approvalDate($chain);
        if ($approvedAt) {
            $this->createJournalEntry($pr, $approvedAt);
        }

        if ($this->config->withAudit) {
            $this->logSample($pr, 'created', 'created', $at);
        }

        return $pr;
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

    protected function resolveProject(): Project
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

    protected function applyLifecycleDates(Model $doc, array $chain): void
    {
        $updates = ['processed_date' => null];

        foreach ($chain['steps'] as $i => $step) {
            if ($step['key'] === 'Processed') {
                $updates['processed_date'] = $chain['dates'][$i];
            }
        }

        if ($updates !== []) {
            $doc->update($updates);
        }
    }

    protected function createJournalEntry(Model $doc, Carbon $at): void
    {
        $column = $doc->journal_amount_column;
        $amount = (float) ($doc->{$column} ?? 0);

        if ($amount <= 0 || $doc->journalEntries()->exists()) {
            return;
        }

        $je = new JournalEntry([
            'organization_id' => $this->organizationId,
            'project_id' => $doc->project_id ?? null,
            'description' => $doc->journal_description ?? null,
            'journal_date' => $at->toDateString(),
            'posting_status' => 'unposted',
            'debit_amount' => $amount,
            'credit_amount' => $amount,
            'ledger_amount' => $amount,
        ]);
        $je->creator_id = $this->config->creatorId;
        $doc->journalEntries()->save($je);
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
