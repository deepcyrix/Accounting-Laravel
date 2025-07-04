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
        Schema::table('check_vouchers', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('cash_vouchers', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('petty_cash_vouchers', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('telex_vouchers', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('vouchers', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('cash_advances', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('project_cash_advances', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('check_vouchers', function (Blueprint $table) {
            $table->enum('status', ['draft', 'submitted', 'uploaded', 'approved']);
        });

        Schema::table('cash_vouchers', function (Blueprint $table) {
            $table
                ->enum('status', ['draft', 'submitted', 'uploaded', 'approved'])
                ->default('draft');
        });

        Schema::table('petty_cash_vouchers', function (Blueprint $table) {
            $table
                ->enum('status', ['draft', 'submitted', 'uploaded', 'approved'])
                ->default('draft');
        });

        Schema::table('telex_vouchers', function (Blueprint $table) {
            $table
                ->enum('status', ['draft', 'submitted', 'uploaded', 'approved'])
                ->default('draft');
        });

        Schema::table('vouchers', function (Blueprint $table) {
            $table
                ->enum('status', ['draft', 'submitted', 'uploaded', 'approved'])
                ->default('draft');
        });

        Schema::table('cash_advances', function (Blueprint $table) {
            $table
                ->enum('status', [
                    'draft',
                    'submitted',
                    'uploaded',
                    'liquidated',
                    'approved',
                ]);
        });

        Schema::table('project_cash_advances', function (Blueprint $table) {
            $table
                ->enum('status', [
                    'draft',
                    'submitted',
                    'uploaded',
                    'liquidated',
                    'approved',
                ]);
        });
    }
};
