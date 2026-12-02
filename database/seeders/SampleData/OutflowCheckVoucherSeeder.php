<?php

namespace Database\Seeders\SampleData;

use App\Models\Banking\BankAccount;
use App\Models\Core\JournalEntry;
use App\Models\Outflows\CheckItem;
use App\Models\Outflows\CheckVoucher;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\PaymentRequestItem;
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

class OutflowCheckVoucherSeeder extends Seeder
{
    public const VOUCHER_MOP = 'chv';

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
        $count = $this->config->countFor('check-vouchers');

        $vendor = $this->resolveVendor();
        $taxCode = TaxCode::query()->first();
        $bankAccount = $this->resolveBankAccount();
        $this->reconcileSampleOptionalParentCount(CheckVoucher::class, 'CHECK-VOUCHER', $count);
        $this->reconcileSampleOptionalParentCount(PaymentRequest::class, 'CHECK-VOUCHER', $count);
        $start = $this->sampleSequenceStart('CHECK-VOUCHER', CheckVoucher::class);

        for ($i = 0; $i < $count; $i++) {
            $this->seedCheckVoucher($vendor, $taxCode, $bankAccount, $start + $i);
        }
    }

    protected function resolveBankAccount(): BankAccount
    {
        $bankAccount = BankAccount::where('organization_id', $this->organizationId)->first();

        if ($bankAccount) {
            return $bankAccount;
        }

        throw new \LogicException('A validated organization bank account is required before check vouchers are seeded.');
    }

    protected function seedCheckVoucher(Vendor $vendor, ?TaxCode $taxCode, BankAccount $bankAccount, int $index): void
    {
        $orgId = $this->organizationId;
        $at = $this->randomDateTime();
        $total = $this->amountFor('check-vouchers');
        $key = $this->sampleCode('CHECK-VOUCHER', $index);

        $voucher = CheckVoucher::updateOrCreate(
            ['organization_id' => $orgId, 'code_optional' => $key],
            [
                'code_optional' => $key,
                'date' => $at->toDateString(),
                'payee_id' => $vendor->id,
                'bank_id' => $bankAccount->bank_id,
                'check_num' => $this->sampleCode('CHECKNO', $index),
                'check_date' => $this->randomDate($at->toDateString()),
                'total_amt' => $total,
                'remarks' => 'Sample check voucher',
                'tax_code_id' => $taxCode?->id,
                'receiver' => $this->randomActorName(),
                'received_from' => $this->payeeName($vendor),
                'creator_id' => $this->config->creatorId,
                'created_at' => $at,
                'updated_at' => $at,
            ]
        );
        $voucher->forceFill([
            'tax_code_id' => $taxCode?->id,
        ]);
        $voucher->save();
        $this->backdateDoc($voucher, $at);

        $this->seedItems($voucher, $total, $taxCode, $at);
        $this->linkPaymentRequest($voucher, $vendor, $taxCode, $total, $at);

        $chain = $this->applyStatusChain($voucher, 'voucher', $voucher->created_at);
        $this->applyLifecycleDates($voucher, $chain, $this->lifecycleMap);
        $this->seedApprovalTrail($voucher, $chain, $orgId);

        $this->attachSampleFiles($voucher, $at);
        $this->attachSignatories($voucher, $voucher->document_type, $orgId);
        $this->backdateSignatories($voucher, $at);
        $this->ensurePdfDocumentSettings($orgId, $voucher->document_type);

        $approvedAt = $this->approvalDate($chain);
        if ($approvedAt) {
            $this->createJournalEntry($voucher, $approvedAt);
        }

        if ($this->config->withAudit) {
            $this->logSample($voucher, 'created', 'created', $at);
        }
    }

    protected function seedItems(CheckVoucher $voucher, float $total, ?TaxCode $taxCode, Carbon $at): void
    {
        $count = mt_rand(1, 3);
        $names = collect(range(1, $count))->map(fn ($i) => $this->sampleCode('CHECK-VOUCHER-ITEM', $i));
        CheckItem::query()
            ->where('check_voucher_id', $voucher->id)
            ->where('name', 'like', 'SAMPLE-CHECK-VOUCHER-ITEM-'.$this->organizationId.'-%')
            ->whereNotIn('name', $names)
            ->delete();

        foreach ($this->splitAmount($total, $count) as $i => $amount) {
            $item = CheckItem::firstOrCreate(
                ['organization_id' => $this->organizationId, 'check_voucher_id' => $voucher->id, 'name' => $this->sampleCode('CHECK-VOUCHER-ITEM', $i + 1)],
                ['amt' => $amount, 'vat_type' => 'VATable', 'tax_code_id' => $taxCode?->id, 'created_at' => $at, 'updated_at' => $at]
            );
            $item->forceFill(['tax_code_id' => $taxCode?->id])->save();
            $this->backdateDoc($item, $at);
        }
    }

    protected function voucherMop(): string
    {
        return self::VOUCHER_MOP;
    }

    public static function paymentRequestCode(string $voucherCode): string
    {
        return $voucherCode.'-REQUEST';
    }

    protected function linkPaymentRequest(CheckVoucher $voucher, Vendor $vendor, ?TaxCode $taxCode, float $total, Carbon $at): void
    {
        $mop = $this->voucherMop();
        $pr = $this->findPaymentRequest($voucher, $mop) ?? $this->createPaymentRequest($voucher, $vendor, $taxCode, $mop, $total, $at);
        if (! $pr->statusFlags()->exists()) {
            $chain = $this->applyStatusChain($pr, 'payment-request', $pr->created_at);
            $this->seedApprovalTrail($pr, $chain, $this->organizationId);
            $this->attachSampleFiles($pr, $at);
        }

        $voucher->paymentRequests()->sync([
            $pr->id => ['amount' => $total, 'created_at' => $at, 'updated_at' => $at],
        ]);
    }

    protected function createPaymentRequest(CheckVoucher $voucher, Vendor $vendor, ?TaxCode $taxCode, string $mop, float $total, Carbon $at): PaymentRequest
    {
        $key = self::paymentRequestCode($voucher->code_optional ?? $voucher->code);
        $pr = PaymentRequest::updateOrCreate(
            ['organization_id' => $this->organizationId, 'code_optional' => $key],
            [
                'code_optional' => $key,
                'requestor' => $this->randomActorName(),
                'type' => 'ip',
                'mop' => $mop,
                'purpose' => 'Sample voucher funding request',
                'request_date' => $at->toDateString(),
                'req_payment_date' => $at->toDateString(),
                'payee_id' => $vendor->id,
                'total_amt' => $total,
                'total_amt_lewt' => $total,
                'instructions' => 'Process sample voucher',
                'creator_id' => $this->config->creatorId,
                'created_at' => $at,
                'updated_at' => $at,
            ]
        );
        $pr->forceFill(['creator_id' => $this->config->creatorId, 'tax_code_id' => $taxCode?->id]);
        $pr->save();
        $this->backdateModel($pr, $at);
        $item = PaymentRequestItem::firstOrCreate(
            ['organization_id' => $this->organizationId, 'payment_request_id' => $pr->id, 'name' => $this->sampleCode('CHECK-VOUCHER-REQUEST-ITEM', $voucher->id)],
            ['amt' => $total, 'purpose' => 'Seed data line', 'created_at' => $at, 'updated_at' => $at]
        );
        $this->backdateModel($item, $at);
        $this->attachSampleFiles($item, $at);
        $chain = $this->applyStatusChain($pr, 'payment-request', $pr->created_at);
        $this->seedApprovalTrail($pr, $chain, $this->organizationId);
        $this->attachSampleFiles($pr, $at);

        return $pr;
    }

    protected function findPaymentRequest(CheckVoucher $voucher, string $mop): ?PaymentRequest
    {
        $key = self::paymentRequestCode($voucher->code_optional ?? $voucher->code);
        $pr = PaymentRequest::where('organization_id', $this->organizationId)
            ->where(function ($query) use ($key) {
                $query->where('code_optional', $key)
                    ->orWhere('code', $key);
            })
            ->where('mop', $mop)
            ->first();

        if ($pr && ! $pr->code_optional) {
            $pr->forceFill(['code_optional' => $key])->save();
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

    protected function payeeName(Vendor $vendor): string
    {
        if ($vendor->company_name) {
            return $vendor->company_name;
        }

        return trim(($vendor->first_name ?? '').' '.($vendor->last_name ?? '')) ?: 'Sample Payee';
    }

    protected function randomActorName(): string
    {
        $actors = $this->orgActors($this->organizationId);
        $user = $actors->isNotEmpty() ? $actors->random() : auth()->user();

        return $user ? trim("{$user->first_name} {$user->last_name}") : 'Sample User';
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
