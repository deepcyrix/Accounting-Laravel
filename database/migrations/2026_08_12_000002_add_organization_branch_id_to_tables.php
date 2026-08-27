<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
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

    public function up()
    {
        foreach ($this->tables as $table) {
            if (! Schema::hasColumn($table, 'organization_branch_id')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->unsignedBigInteger('organization_branch_id')->nullable()->after('organization_id');
                });
            }
        }
    }

    public function down()
    {
        foreach ($this->tables as $table) {
            if (Schema::hasColumn($table, 'organization_branch_id')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->dropColumn('organization_branch_id');
                });
            }
        }
    }
};
