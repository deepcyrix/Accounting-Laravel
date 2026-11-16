<?php

namespace App\Console\Commands\OneTimeUse;

use App\Models\Inflows\Invoice;
use App\Models\Outflows\CashVoucher;
use App\Models\Outflows\CheckVoucher;
use App\Models\Outflows\PettyCashVoucher;
use App\Models\Outflows\TelexVoucher;
use App\Models\Outflows\Voucher;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CorrectTaxCodeIds extends Command
{
    protected $signature = 'maxima:one-time:correct-tax-code-ids
        {--dry-run : Preview matching records without updating them}';

    protected $description = 'Replace obsolete tax-code IDs on vouchers and invoices';

    private const MODELS = [
        Voucher::class,
        CashVoucher::class,
        CheckVoucher::class,
        PettyCashVoucher::class,
        TelexVoucher::class,
        Invoice::class,
    ];

    private const TAX_CODE_REPLACEMENTS = [
        61 => ['code' => 'WC158-1', 'replacement_id' => 53, 'replacement_code' => 'WC158'],
        57 => ['code' => 'WI158-1', 'replacement_id' => 52, 'replacement_code' => 'WI158'],
    ];

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');

        $results = DB::transaction(function () use ($dryRun): array {
            $results = [];

            foreach (self::MODELS as $model) {
                foreach (self::TAX_CODE_REPLACEMENTS as $oldId => $replacement) {
                    $query = $model::withoutGlobalScopes()
                        ->where('tax_code_id', $oldId);
                    $count = $query->count();

                    if (! $dryRun) {
                        $count = $query->update([
                            'tax_code_id' => $replacement['replacement_id'],
                        ]);
                    }

                    $results[] = [
                        class_basename($model),
                        $replacement['code'].' ('.$oldId.')',
                        $replacement['replacement_code'].' ('.$replacement['replacement_id'].')',
                        $count,
                    ];
                }
            }

            return $results;
        });

        $this->table(
            ['Model', 'Old tax code', 'New tax code', $dryRun ? 'Matching records' : 'Updated records'],
            $results
        );

        if ($dryRun) {
            $this->comment('Dry run complete. Run without --dry-run to apply these changes.');
        } else {
            $this->info('Tax-code IDs corrected.');
        }

        return self::SUCCESS;
    }
}
