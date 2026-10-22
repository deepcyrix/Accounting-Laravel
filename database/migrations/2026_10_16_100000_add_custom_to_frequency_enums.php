<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE `budget_allocations` MODIFY `frequency` ENUM('onetime','daily','weekly','monthly','quarterly','yearly','custom') NOT NULL DEFAULT 'onetime'");

        DB::statement("ALTER TABLE `budget_allocation_periods` MODIFY `period` ENUM('onetime','daily','weekly','monthly','quarterly','yearly','custom') NOT NULL DEFAULT 'onetime'");

        DB::statement("ALTER TABLE `other_inflows` MODIFY `frequency` ENUM('onetime','daily','weekly','monthly','quarterly','yearly','custom') NOT NULL DEFAULT 'onetime'");

        DB::statement("ALTER TABLE `other_inflow_periods` MODIFY `period` ENUM('onetime','daily','weekly','monthly','quarterly','yearly','custom') NOT NULL DEFAULT 'onetime'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `budget_allocations` MODIFY `frequency` ENUM('onetime','daily','weekly','monthly','quarterly','yearly') NOT NULL DEFAULT 'onetime'");

        DB::statement("ALTER TABLE `budget_allocation_periods` MODIFY `period` ENUM('onetime','daily','weekly','monthly','quarterly','yearly') NOT NULL DEFAULT 'onetime'");

        DB::statement("ALTER TABLE `other_inflows` MODIFY `frequency` ENUM('onetime','daily','weekly','monthly','quarterly','yearly') NOT NULL DEFAULT 'onetime'");

        DB::statement("ALTER TABLE `other_inflow_periods` MODIFY `period` ENUM('onetime','daily','weekly','monthly','quarterly','yearly') NOT NULL DEFAULT 'onetime'");
    }
};
