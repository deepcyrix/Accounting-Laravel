<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chart_accounts', function (Blueprint $table) {
            $table->string('account_type')->nullable()->after('account_code');
        });

        $accounts = DB::table('chart_accounts')
            ->select(['id', 'parent_id', 'label_name'])
            ->whereNull('deleted_at')
            ->orderBy('_lft')
            ->get()
            ->keyBy('id');

        foreach ($accounts->whereNull('parent_id') as $root) {
            $category = match (strtolower(trim($root->label_name))) {
                'asset', 'assets' => 'asset',
                'liability', 'liabilities' => 'liability',
                'equity', 'equities' => 'equity',
                'sales', 'revenue' => 'revenue',
                'expense', 'expenses' => 'expense',
                default => null,
            };

            if ($category === null) {
                continue;
            }

            foreach ($accounts->where('parent_id', $root->id) as $account) {
                $name = strtolower(preg_replace('/[^a-z0-9]+/i', '', $account->label_name));
                $type = match ($category) {
                    'asset' => str_starts_with($name, 'noncurrent')
                        ? 'Non-Current Asset'
                        : (str_starts_with($name, 'current') ? 'Current Asset' : null),
                    'liability' => str_starts_with($name, 'noncurrent')
                        ? 'Non Current Liability'
                        : (str_starts_with($name, 'current') ? 'Current Liability' : null),
                    'equity' => 'Equity',
                    'revenue' => str_contains($name, 'otherincome')
                        ? 'Other Income'
                        : (str_contains($name, 'sales') ? 'Sales' : 'Revenue'),
                    'expense' => str_contains($name, 'depreciation')
                        ? 'Depreciation'
                        : (str_contains($name, 'overhead')
                            ? 'Overhead'
                            : (str_contains($name, 'costofsales') || str_contains($name, 'costsofsales')
                                ? 'Direct Cost'
                                : (str_contains($name, 'operatingexpenses') ? 'Expense' : null))),
                    default => null,
                };

                if ($type !== null) {
                    DB::table('chart_accounts')
                        ->where('id', $account->id)
                        ->update(['account_type' => $type]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::table('chart_accounts', function (Blueprint $table) {
            $table->dropColumn('account_type');
        });
    }
};
