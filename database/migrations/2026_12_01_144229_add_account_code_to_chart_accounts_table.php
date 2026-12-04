<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('chart_accounts', function (Blueprint $table) {
            $table->string('account_code')->nullable()->after('code');
            $table->unique(['organization_id', 'account_code'], 'chart_accounts_org_account_code_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('chart_accounts', function (Blueprint $table) {
            $table->dropUnique('chart_accounts_org_account_code_unique');
            $table->dropColumn('account_code');
        });
    }
};
