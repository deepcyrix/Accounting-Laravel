<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class applyBranchCode extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'maxima:apply-branch-code {--dry-run : Preview the rows that would be updated without writing}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set the head-office branch code on documents for organizations that have a main office';

    /**
     * Document tables that carry the organization_branch_id column.
     */
    private array $tables = [
        'invoices',
        'sales_orders',
        'acknowledgement_receipts',
        'other_inflows',
        'other_inflow_periods',
        'cash_advances',
        'project_cash_advances',
        'payment_requests',
        'cash_vouchers',
        'check_vouchers',
        'petty_cash_vouchers',
        'telex_vouchers',
        'vouchers',
        'budget_allocations',
        'budget_allocation_periods',
    ];

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $headBranches = DB::connection('mysql2')
            ->table('organization_branches')
            ->where('is_head_office', true)
            ->where('status', 'active')
            ->whereNull('deleted_at')
            ->get();

        if ($headBranches->isEmpty()) {
            $this->info('No head-office branches found. Nothing to do.');

            return self::SUCCESS;
        }

        $branchesByOrg = $headBranches->groupBy('organization_id');

        $duplicateOrgs = $branchesByOrg->filter(fn ($branches) => $branches->count() > 1);

        if ($duplicateOrgs->isNotEmpty()) {
            $this->error('Multiple active head-office branches found for organizations: '.$duplicateOrgs->keys()->implode(', '));
            $this->error('Aborting before applying any updates.');

            return self::FAILURE;
        }

        $this->info('Head-office branches found for organizations: '.$branchesByOrg->keys()->implode(', '));
        $this->newLine();

        $dryRun = (bool) $this->option('dry-run');
        $grandTotal = 0;
        $rows = [];

        foreach ($this->tables as $table) {
            $tableTotal = 0;

            foreach ($headBranches as $branch) {
                $query = DB::table($table)
                    ->where('organization_id', $branch->organization_id)
                    ->whereNull('organization_branch_id');

                $count = $query->count();

                if ($count === 0) {
                    continue;
                }

                if ($dryRun) {
                    $this->line("[dry-run] {$table}: {$count} row(s) for org {$branch->organization_id} would be set to branch {$branch->id}");
                    $tableTotal += $count;
                } else {
                    $tableTotal += $query->update(['organization_branch_id' => $branch->id]);
                }
            }

            if ($tableTotal > 0) {
                $rows[] = [$table, $tableTotal];
            }

            $grandTotal += $tableTotal;
        }

        if (! empty($rows)) {
            $this->table(['Table', $dryRun ? 'Rows to update' : 'Rows updated'], $rows);
        }

        $this->newLine();
        $this->info(($dryRun ? '[dry-run] ' : '')."Total rows affected: {$grandTotal}");

        return self::SUCCESS;
    }
}
