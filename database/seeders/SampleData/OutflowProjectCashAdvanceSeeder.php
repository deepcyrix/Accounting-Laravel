<?php

namespace Database\Seeders\SampleData;

use App\Models\Core\JournalEntry;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\PaymentRequestItem;
use App\Models\Outflows\ProjectBudgetItem;
use App\Models\Outflows\ProjectCashAdvance;
use App\Models\Outflows\ProjectCashReturn;
use App\Models\Outflows\ProjectLiquidation;
use App\Models\Outflows\ProjectReimbursement;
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

class OutflowProjectCashAdvanceSeeder extends Seeder
{
    use GeneratesActivityLog, GeneratesApprovals, GeneratesAttachments, GeneratesDates, GeneratesDocumentStamp, GeneratesStatuses;

    public SampleDataSeeder $config;

    public int $organizationId;

    protected array $lifecycleMap = [
        'draft' => 'drafted_date',
        'submitted' => 'submitted_date',
        'uploaded' => 'uploaded_date',
        'approved' => 'approved_date',
    ];

    public function run(): void
    {
        $count = $this->config->countFor('project-cash-advances');

        $vendor = $this->resolveVendor();
        $taxCode = TaxCode::query()->first();
        $project = $this->resolveProject();
        $this->reconcileSampleOptionalParentCount(ProjectCashAdvance::class, 'PROJECT-CASH-ADVANCE', $count);
        $this->reconcileSampleOptionalParentCount(PaymentRequest::class, 'PROJECT-REQUEST', $count);
        $start = $this->sampleSequenceStart('PROJECT-CASH-ADVANCE', ProjectCashAdvance::class);

        for ($i = 0; $i < $count; $i++) {
            $this->seedCashAdvance($vendor, $taxCode, $project, $start + $i);
        }
    }

    protected function seedCashAdvance(Vendor $vendor, ?TaxCode $taxCode, Project $project, int $index): void
    {
        $orgId = $this->organizationId;
        $at = $this->randomDateTime();
        $budgetAmt = $this->amountFor('project-cash-advances');
        $key = $this->sampleCode('PROJECT-CASH-ADVANCE', $index);

        $pr = $this->seedPaymentRequest($vendor, $taxCode, $budgetAmt, $at, $index);

        $ca = ProjectCashAdvance::updateOrCreate(
            ['organization_id' => $orgId, 'code_optional' => $key],
            [
                'code_optional' => $key,
                'payment_request_id' => $pr->id,
                'project_id' => $project->id,
                'budget_amt' => $budgetAmt,
                'actual_amt' => 0,
                'purpose' => 'Sample project cash advance for seed data',
                'requestor' => $this->randomActorName(),
                'request_date' => $at->toDateString(),
                'creator_id' => $this->config->creatorId,
                'created_at' => $at,
                'updated_at' => $at,
            ]
        );
        $this->backdateDoc($ca, $at);

        $this->seedBudgetItems($ca, $budgetAmt, $at);

        $chain = $this->applyStatusChain($ca, 'cash-advance', $ca->created_at);
        $this->applyLifecycleDates($ca, $chain, $this->lifecycleMap);
        $this->seedApprovalTrail($ca, $chain, $orgId);

        $keys = array_column($chain['steps'], 'key');
        $hasLiquidation = in_array('post-liquidated', $keys, true) || in_array('liquidated', $keys, true) || in_array('approved', $keys, true);
        $hasRefund = in_array('liquidated', $keys, true) || in_array('approved', $keys, true);

        if (! $hasLiquidation) {
            ProjectLiquidation::where('project_cash_advance_id', $ca->id)->where('ref_no', 'like', 'SAMPLE-PROJECT-CASH-ADVANCE-LIQUIDATION-'.$this->organizationId.'-%')->delete();
        } else {
            $this->seedLiquidations($ca, $budgetAmt, $ca->created_at);
        }

        if (! $hasRefund) {
            ProjectCashReturn::where('project_cash_advance_id', $ca->id)->delete();
            ProjectReimbursement::where('project_cash_advance_id', $ca->id)->delete();
        } else {
            $this->seedRefund($ca, $budgetAmt);
        }

        $this->attachSampleFiles($ca, $at);
        $this->attachSignatories($ca, $ca->document_type, $orgId);
        $this->backdateSignatories($ca, $at);
        $this->ensurePdfDocumentSettings($orgId, $ca->document_type);

        $approvedAt = $this->approvalDate($chain);
        if ($approvedAt) {
            $this->createJournalEntry($ca, $approvedAt);
        }

        if ($this->config->withAudit) {
            $this->logSample($ca, 'created', 'created', $at);
        }
    }

    protected function seedPaymentRequest(Vendor $vendor, ?TaxCode $taxCode, float $total, Carbon $at, int $index): PaymentRequest
    {
        $requestDate = $at->toDateString();
        $key = $this->sampleCode('PROJECT-REQUEST', $index);

        $pr = PaymentRequest::updateOrCreate(
            ['organization_id' => $this->organizationId, 'code_optional' => $key],
            [
                'code_optional' => $key,
                'requestor' => $this->randomActorName(),
                'type' => 'ca',
                'mop' => 'cav',
                'purpose' => 'Sample project cash advance funding request',
                'request_date' => $requestDate,
                'req_payment_date' => $this->randomDate($requestDate),
                'payee_id' => $vendor->id,
                'total_amt' => $total,
                'total_amt_lewt' => $total,
                'instructions' => 'Release upon approval',
                'creator_id' => $this->config->creatorId,
                'created_at' => $at,
                'updated_at' => $at,
            ]
        );
        $pr->tax_code_id = $taxCode?->id;
        $pr->save();
        $this->backdateDoc($pr, $at);

        $item = PaymentRequestItem::firstOrCreate(
            ['organization_id' => $this->organizationId, 'payment_request_id' => $pr->id, 'name' => 'Project cash advance funding'],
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

    protected function seedBudgetItems(ProjectCashAdvance $ca, float $budgetAmt, Carbon $at): void
    {
        foreach ($this->splitAmount($budgetAmt, 1) as $i => $amount) {
            $item = ProjectBudgetItem::firstOrCreate(
                [
                    'organization_id' => $this->organizationId,
                    'project_cash_advance_id' => $ca->id,
                    'ref_no' => $this->sampleCode('PROJECT-CASH-ADVANCE-BUDGET-ITEM', $i + 1),
                ],
                [
                    'supplier' => 'Sample Supplier',
                    'date' => $at->toDateString(),
                    'budget_amt' => $amount,
                    'budget_item' => 'Sample budget item',
                    'purpose' => 'Seed data line',
                    'input_tax_type' => 'dpg',
                    'created_at' => $at,
                    'updated_at' => $at,
                ]
            );
            $this->backdateDoc($item, $at);
        }
    }

    protected function seedLiquidations(ProjectCashAdvance $ca, float $budgetAmt, Carbon $at): void
    {
        $count = mt_rand(1, 2);
        ProjectLiquidation::query()
            ->where('project_cash_advance_id', $ca->id)
            ->where('ref_no', 'like', 'SAMPLE-PROJECT-CASH-ADVANCE-LIQUIDATION-'.$this->organizationId.'-%')
            ->whereNotIn('ref_no', collect(range(1, $count))->map(fn ($i) => $this->sampleCode('PROJECT-CASH-ADVANCE-LIQUIDATION', $i)))
            ->delete();
        $actualTotal = round($budgetAmt * mt_rand(70, 130) / 100, 2);

        $budgetParts = $this->splitAmount($budgetAmt, $count);
        $actualParts = $this->splitAmount($actualTotal, $count);
        $actualSum = 0.0;

        foreach ($budgetParts as $i => $budgetPart) {
            $actual = $actualParts[$i];
            $actualSum += $actual;

            $liq = ProjectLiquidation::firstOrCreate([
                'organization_id' => $this->organizationId,
                'project_cash_advance_id' => $ca->id,
                'ref_no' => $this->sampleCode('PROJECT-CASH-ADVANCE-LIQUIDATION', $i + 1),
            ], [
                'organization_id' => $this->organizationId,
                'project_cash_advance_id' => $ca->id,
                'supplier' => 'Sample Supplier',
                'date' => $this->randomDate($ca->created_at->toDateString()),
                'budget_amt' => $budgetPart,
                'actual_amt' => $actual,
                'ref_no' => $this->sampleCode('PROJECT-CASH-ADVANCE-LIQUIDATION', $i + 1),
                'budget_item' => 'Sample liquidated item',
                'variance' => $budgetPart > $actual ? 'under' : 'over',
                'variance_value' => round($budgetPart - $actual, 2),
                'purpose' => 'Seed data liquidation',
                'input_tax_type' => 'dpg',
                'vat_category' => 'domestic_purchase_of_goods',
                'deductibility' => 'deductible',
            ]);
            $this->backdateDoc($liq, $this->randomDateTime($ca->created_at->toDateTimeString()));
        }

        $actualSum = round($actualSum, 2);

        $ca->update([
            'actual_amt' => $actualSum,
            'variance' => $budgetAmt > $actualSum ? 'under' : 'over',
            'variance_value' => round($budgetAmt - $actualSum, 2),
        ]);
    }

    protected function seedRefund(ProjectCashAdvance $ca, float $budgetAmt): void
    {
        $actual = (float) $ca->actual_amt;
        $diff = round($budgetAmt - $actual, 2);

        if (abs($diff) < 0.01) {
            return;
        }

        $refundAt = $this->randomDateTime($ca->created_at->toDateTimeString());

        if ($diff > 0) {
            ProjectReimbursement::where('project_cash_advance_id', $ca->id)->delete();
            $refund = ProjectCashReturn::firstOrCreate([
                'organization_id' => $this->organizationId,
                'project_cash_advance_id' => $ca->id,
            ], [
                'organization_id' => $this->organizationId,
                'project_cash_advance_id' => $ca->id,
                'cash_returned' => $diff,
                'received_by' => $this->randomActorName(),
                'returned_date' => $refundAt,
            ]);
        } else {
            ProjectCashReturn::where('project_cash_advance_id', $ca->id)->delete();
            $refund = ProjectReimbursement::firstOrCreate([
                'organization_id' => $this->organizationId,
                'project_cash_advance_id' => $ca->id,
            ], [
                'organization_id' => $this->organizationId,
                'project_cash_advance_id' => $ca->id,
                'cash_reimbursed' => abs($diff),
                'reimbursed_by' => $this->randomActorName(),
                'reimbursed_date' => $refundAt,
                'variance' => 'over',
                'variance_value' => $diff,
            ]);
        }

        $this->backdateDoc($refund, $refundAt);
        $this->attachSampleFiles($refund, $refundAt);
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

    protected function applyLifecycleDates(Model $doc, array $chain, array $map): void
    {
        $updates = array_fill_keys(array_values($map), null);

        foreach ($chain['steps'] as $i => $step) {
            if (isset($map[$step['key']])) {
                $updates[$map[$step['key']]] = $chain['dates'][$i];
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
