<?php

namespace Database\Seeders\SampleData;

use App\Models\Core\ChartAccount;
use App\Models\Customer;
use App\Models\Inflows\CollectionHistory;
use App\Models\Inflows\ContractTerm;
use App\Models\Inflows\Discount;
use App\Models\Inflows\DiscountItem;
use App\Models\Inflows\EmailHistory;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\InvoiceItem;
use App\Models\Inflows\ItemBreakdown;
use App\Models\Project;
use App\Models\TaxCode;
use Carbon\Carbon;
use Database\Seeders\SampleData\Concerns\GeneratesActivityLog;
use Database\Seeders\SampleData\Concerns\GeneratesApprovals;
use Database\Seeders\SampleData\Concerns\GeneratesAttachments;
use Database\Seeders\SampleData\Concerns\GeneratesDates;
use Database\Seeders\SampleData\Concerns\GeneratesDocumentStamp;
use Database\Seeders\SampleData\Concerns\GeneratesStatuses;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class InflowInvoiceSeeder extends Seeder
{
    use GeneratesActivityLog, GeneratesApprovals, GeneratesAttachments, GeneratesDates, GeneratesDocumentStamp, GeneratesStatuses;

    public SampleDataSeeder $config;

    public int $organizationId;

    public function run(): void
    {
        $count = $this->config->countFor('invoices');

        $this->ensurePdfDocumentSettings($this->organizationId, 'sales-invoices');
        $this->ensurePdfDocumentSettings($this->organizationId, 'service-invoices');

        [$customer, $project] = $this->resolveCustomerAndProject();
        $taxCode = TaxCode::query()->first();
        $this->reconcileSampleOptionalParentCount(Invoice::class, 'INVOICE', $count);
        $start = $this->sampleSequenceStart('INVOICE', Invoice::class);

        for ($i = 0; $i < $count; $i++) {
            $this->seedInvoice($customer, $project, $taxCode, $start + $i);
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

    private function seedInvoice(Customer $customer, Project $project, ?TaxCode $taxCode, int $index): void
    {
        $at = $this->randomDateTime();
        $category = mt_rand(1, 10) <= 7 ? 'sales' : 'service';
        $itemAmounts = $this->splitAmount($this->amountFor('invoices'), 2);

        $dueAt = $at->copy()->addDays(mt_rand(15, 45));
        $maxDue = Carbon::parse($this->config->to)->endOfDay();
        if ($dueAt->gt($maxDue)) {
            $dueAt = $maxDue->copy();
        }

        $key = $this->sampleCode('INVOICE', $index);
        $inv = Invoice::updateOrCreate(
            ['organization_id' => $this->organizationId, 'code_optional' => $key],
            [
                'code_optional' => $key,
                'customer_id' => $customer->id,
                'project_id' => $project->id,
                'creator_id' => $this->config->creatorId,
                'category' => $category,
                'inv_date' => $at->toDateString(),
                'due_date' => $dueAt->toDateString(),
                'tax_code_id' => $taxCode?->id,
                'vatable' => 0,
                'vatz' => 0,
                'vatx' => 0,
                'vat' => 0,
                'subtotal' => 0,
                'subtotal_sales' => 0,
                'total' => 0,
                'balance' => 0,
                'ptd' => 0,
                'collection_status' => 'unpaid',
                'public_notes' => 'Sample invoice for demonstration.',
                'private_notes' => 'Sample data: internal notes.',
                'created_at' => $at,
                'updated_at' => $at,
            ]
        );
        $inv->forceFill([
            'creator_id' => $this->config->creatorId,
            'tax_code_id' => $taxCode?->id,
        ]);
        $inv->save();
        $this->backdateModel($inv, $at);

        if ($this->config->withAudit) {
            $this->logSample($inv, 'created', 'created', $at);
        }

        $items = collect();
        for ($i = 0; $i < 2; $i++) {
            $item = InvoiceItem::firstOrCreate(
                ['invoice_id' => $inv->id, 'item' => $this->sampleCode('INVOICE-ITEM', $i + 1)],
                [
                    'vat_type' => 'VATable',
                    'tax_code_id' => $taxCode?->id,
                    'description' => $this->sampleCode('INVOICE-ITEM-DESCRIPTION', $i + 1),
                    'qty' => 1,
                    'unit_cost' => $itemAmounts[$i],
                    'subtotal' => $itemAmounts[$i],
                    'created_at' => $at,
                    'updated_at' => $at,
                ]
            );
            $item->forceFill(['tax_code_id' => $taxCode?->id])->save();
            $this->backdateModel($item, $at);
            $items->push($item);
        }

        $this->applyInvoiceTotals($inv, $items);
        $this->seedItemBreakdowns($items, $at);
        $this->reconcileOptionalInvoiceChildren($inv, $items);

        if (mt_rand(1, 10) <= 3) {
            $this->seedDiscount($inv, $items->first(), $at);
        }

        if (mt_rand(1, 10) <= 2) {
            $this->seedContractTerm($inv, $project, $items->first(), $at);
        }

        $chain = $this->applyStatusChain($inv, 'invoice', $at);
        $this->seedApprovalTrail($inv, $chain, $this->organizationId);

        $this->seedCollections($inv, $chain);
        $this->seedEmailHistory($inv, $chain);
        $this->seedJournalEntry($inv, $chain);

        $this->attachSampleFiles($inv, $at, $chain['reachedApproved']);
        $this->attachSignatories($inv, $inv->document_type, $this->organizationId);
        foreach ($inv->signatories as $signatory) {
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
            $base = floor($total * 100 / $count) / 100;
            $amounts = array_fill(0, $count, $base);
            $amounts[$count - 1] = round($total - $base * ($count - 1), 2);

            return $amounts;
        }

        $amounts[] = $last;

        return $amounts;
    }

    private function applyInvoiceTotals(Invoice $inv, $items): void
    {
        $configuredAt = $inv->updated_at;
        $subtotal = 0;
        $vatable = 0;
        $vat = 0;
        $vatx = 0;
        $vatz = 0;

        foreach ($items as $item) {
            $subtotal += (float) $item->subtotal;

            if ($item->vat_type === 'VATable') {
                $vatable += $item->subtotal * (100 / 112);
                $vat += $item->subtotal * (12 / 112);
            } elseif ($item->vat_type === 'VAT Exempt') {
                $vatx += $item->subtotal;
            } elseif ($item->vat_type === 'VAT Zero_Rated') {
                $vatz += $item->subtotal;
            }
        }

        $subtotalSales = $vatable + $vatx + $vatz;
        $total = $subtotalSales + $vat;

        $inv->fill([
            'subtotal' => round($subtotal, 2),
            'vatable' => round($vatable, 2),
            'vat' => round($vat, 2),
            'vatx' => round($vatx, 2),
            'vatz' => round($vatz, 2),
            'subtotal_sales' => round($subtotalSales, 2),
            'total' => round($total, 2),
            'balance' => round($total, 2),
        ]);
        $inv->updated_at = $configuredAt;
        $inv->save();
    }

    public static function collectionTotals(iterable $amounts, float $total): array
    {
        $ptd = 0.0;
        foreach ($amounts as $amount) {
            $ptd += (float) $amount;
        }
        $ptd = round($ptd, 2);
        $balance = round($total - $ptd, 2);

        return [
            'ptd' => $ptd,
            'balance' => $balance,
            'collection_status' => $ptd >= $total ? 'paid' : ($ptd > 0 ? 'partial' : 'unpaid'),
        ];
    }

    protected function recomputeInvoiceCollections(Model $inv): void
    {
        $configuredAt = $inv->updated_at;
        $totals = self::collectionTotals(
            $inv->histories()->get()->map(fn ($history) => (float) $history->pivot->amount),
            (float) $inv->total
        );
        $inv->forceFill($totals);
        $inv->updated_at = $configuredAt;
        $inv->save();
    }

    private function seedItemBreakdowns($items, Carbon $at): void
    {
        foreach ($items as $item) {
            ItemBreakdown::firstOrCreate(
                ['invoice_item_id' => $item->id, 'description' => $this->sampleCode('INVOICE-BREAKDOWN', $item->id)],
                ['qty' => (string) max(1, (int) $item->qty), 'created_at' => $at, 'updated_at' => $at]
            );
        }
    }

    private function reconcileOptionalInvoiceChildren(Invoice $inv, $items): void
    {
        Discount::where('invoice_id', $inv->id)->where('document_type', 'regular')->delete();
        DiscountItem::whereIn('invoice_item_id', $items->pluck('id'))->where('document_type', 'regular_discount')->delete();
        ContractTerm::where('invoice_id', $inv->id)->delete();
    }

    private function seedDiscount(Invoice $inv, InvoiceItem $item, Carbon $at): void
    {
        $type = mt_rand(1, 2) === 1 ? 'percent' : 'amount';
        $amount = $type === 'percent'
            ? mt_rand(5, 20)
            : round(max(1, (float) $inv->total * mt_rand(5, 15) / 100), 2);

        $discount = Discount::firstOrCreate(
            [
                'invoice_id' => $inv->id,
                'type' => $type,
            ],
            [
                'amount' => $amount,
                'document_type' => 'regular',
                'created_at' => $at,
                'updated_at' => $at,
            ]
        );
        $this->backdateModel($discount, $at);

        $discountItem = DiscountItem::firstOrCreate(
            [
                'invoice_item_id' => $item->id,
                'type' => $type,
            ],
            [
                'amount' => $amount,
                'document_type' => 'regular_discount',
                'value' => $type === 'percent' ? (float) $amount : null,
                'created_at' => $at,
                'updated_at' => $at,
            ]
        );
        $this->backdateModel($discountItem, $at);
    }

    private function seedContractTerm(Invoice $inv, Project $project, InvoiceItem $item, Carbon $at): void
    {
        $percentage = mt_rand(10, 50);

        $term = ContractTerm::firstOrCreate(
            [
                'invoice_id' => $inv->id,
                'invoice_item_id' => $item->id,
                'term' => 'Sample milestone',
            ],
            [
                'project_id' => $project->id,
                'percentage' => (string) $percentage,
                'amount' => round(max(0, (float) $inv->total * $percentage / 100), 2),
                'target_date' => $inv->due_date?->toDateString() ?? $at->toDateString(),
                'remarks' => 'Sample contract term',
                'created_at' => $at,
                'updated_at' => $at,
            ]
        );
        $this->backdateModel($term, $at);
    }

    private function seedCollections(Invoice $inv, array $chain): void
    {
        $this->recomputeInvoiceCollections($inv);
        $steps = array_column($chain['steps'], 'key');
        $dates = $chain['dates'];

        $desiredKinds = [];
        $partialIdx = array_search('Partially collected', $steps, true);
        if ($partialIdx !== false) {
            $desiredKinds[] = 'partial';
            $amount = round(max(0.01, (float) $inv->total * mt_rand(30, 70) / 100), 2);
            if ($amount >= (float) $inv->total) {
                $amount = round((float) $inv->total / 2, 2);
            }
            $this->addCollection($inv, $amount, $dates[$partialIdx], 'partial');
        }

        $fullIdx = array_search('Fully collected', $steps, true);
        if ($fullIdx !== false) {
            $desiredKinds[] = 'full';
            $amount = round(max(0.01, (float) $inv->total - (float) $inv->ptd), 2);
            $this->addCollection($inv, $amount, $dates[$fullIdx], 'full');
        }

        $this->reconcileSampleCollections($inv, $desiredKinds);
        $this->recomputeInvoiceCollections($inv);
    }

    private function reconcileSampleCollections(Invoice $inv, array $desiredKinds): void
    {
        $histories = $inv->histories()
            ->where('collection_histories.reference', 'like', 'SAMPLE-INVOICE-COLLECTION-%-'.$this->organizationId.'-%')
            ->get();

        foreach ($histories as $history) {
            $kind = str_contains($history->reference, '-full-') ? 'full' : 'partial';

            if (! in_array($kind, $desiredKinds, true)) {
                $inv->histories()->detach($history->id);
                $history->delete();
            }
        }
    }

    private function addCollection(Invoice $inv, float $amount, Carbon $at, string $kind): void
    {
        $reference = $this->sampleCode('INVOICE-COLLECTION-'.$kind, $inv->id);
        $history = CollectionHistory::firstOrCreate(
            ['customer_id' => $inv->customer_id, 'reference' => $reference],
            [
                'date' => $at->toDateString(),
                'amount' => $amount,
                'type' => 'cash',
                'remarks' => 'Sample collection',
                'creator_id' => $this->config->creatorId,
                'created_at' => $at,
                'updated_at' => $at,
            ]
        );
        $this->backdateModel($history, $at);

        $inv->histories()->syncWithoutDetaching([
            $history->id => ['amount' => (float) $history->amount],
        ]);

        if ($history->wasRecentlyCreated) {
            $inv->ptd = round((float) $inv->ptd + (float) $history->amount, 2);
            $inv->balance = round((float) $inv->total - (float) $inv->ptd, 2);
            $inv->collection_status = (float) $inv->ptd >= (float) $inv->total ? 'paid' : 'partial';
            $inv->updated_at = $at;
            $inv->save();
        }
    }

    private function seedEmailHistory(Invoice $inv, array $chain): void
    {
        $steps = array_column($chain['steps'], 'key');
        $idx = array_search('Sent to client', $steps, true);
        if ($idx === false) {
            return;
        }

        $at = $chain['dates'][$idx];

        $email = EmailHistory::firstOrCreate(
            [
                'organization_id' => $this->organizationId,
                'invoice_id' => $inv->id,
                'template' => 'initial',
            ],
            [
                'subject' => "Sample invoice {$inv->code}",
                'receiver' => ['sample.recipient@example.com'],
                'date' => $at->toDateTimeString(),
                'status' => 'delivered',
                'created_at' => $at,
                'updated_at' => $at,
            ]
        );
        $this->backdateModel($email, $at);
    }

    private function seedJournalEntry(Invoice $inv, array $chain): void
    {
        $steps = array_column($chain['steps'], 'key');
        $idx = array_search('Approved', $steps, true);
        if ($idx === false) {
            return;
        }

        $at = $chain['dates'][$idx];
        $total = round((float) $inv->total, 2);

        $entry = $inv->journalEntries()->firstOrCreate(
            [
                'description' => "Journal entry for invoice {$inv->code}",
            ],
            [
                'organization_id' => $this->organizationId,
                'project_id' => $inv->project_id,
                'journal_date' => $at->toDateString(),
                'debit_amount' => $total,
                'credit_amount' => $total,
                'ledger_amount' => $total,
                'remarks' => 'Sample data',
                'created_at' => $at,
                'updated_at' => $at,
            ]
        );
        $entry->forceFill(['creator_id' => $this->config->creatorId]);
        $entry->save();
        $this->backdateModel($entry, $at);

        $accounts = ChartAccount::where('organization_id', $this->organizationId)
            ->orderBy('id')
            ->limit(2)
            ->get();

        if ($accounts->count() < 2) {
            return;
        }

        $debitLine = $entry->lines()->firstOrCreate(
            [
                'chart_of_account_id' => $accounts[0]->id,
                'debit' => $total,
            ],
            [
                'organization_id' => $this->organizationId,
                'credit' => 0,
                'ledger_amount' => $total,
                'customer_id' => $inv->customer_id,
                'created_at' => $at,
                'updated_at' => $at,
            ]
        );
        $this->backdateModel($debitLine, $at);

        $creditLine = $entry->lines()->firstOrCreate(
            [
                'chart_of_account_id' => $accounts[1]->id,
                'credit' => $total,
            ],
            [
                'organization_id' => $this->organizationId,
                'debit' => 0,
                'ledger_amount' => -$total,
                'customer_id' => $inv->customer_id,
                'created_at' => $at,
                'updated_at' => $at,
            ]
        );
        $this->backdateModel($creditLine, $at);
    }

    private function pick(array $values): string
    {
        return $values[array_rand($values)];
    }
}
