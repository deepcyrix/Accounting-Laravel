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
        Schema::table('cash_vouchers', function (Blueprint $table) {
            $table->decimal('total_vat_inc', 20, 2)->default(0);
            $table->decimal('total_vat_ex', 20, 2)->default(0);
            $table->decimal('vat', 20, 2)->default(0);
            $table->decimal('vatz', 20, 2)->default(0);
            $table->decimal('vatable', 20, 2)->default(0);
            $table->decimal('vatx', 20, 2)->default(0);
            $table->decimal('non_vat', 20, 2)->default(0);
            $table->decimal('total_lewt', 20, 2)->default(0);
            $table->unsignedBigInteger('tax_code_id')->nullable();
        });


        Schema::table('check_vouchers', function (Blueprint $table) {
            $table->decimal('total_vat_inc', 20, 2)->default(0);
            $table->decimal('total_vat_ex', 20, 2)->default(0);
            $table->decimal('vat', 20, 2)->default(0);
            $table->decimal('vatz', 20, 2)->default(0);
            $table->decimal('vatable', 20, 2)->default(0);
            $table->decimal('vatx', 20, 2)->default(0);
            $table->decimal('non_vat', 20, 2)->default(0);
            $table->decimal('total_lewt', 20, 2)->default(0);
            $table->unsignedBigInteger('tax_code_id')->nullable();
        });


        Schema::table('petty_cash_vouchers', function (Blueprint $table) {
            $table->decimal('total_vat_inc', 20, 2)->default(0);
            $table->decimal('total_vat_ex', 20, 2)->default(0);
            $table->decimal('vat', 20, 2)->default(0);
            $table->decimal('vatz', 20, 2)->default(0);
            $table->decimal('vatable', 20, 2)->default(0);
            $table->decimal('vatx', 20, 2)->default(0);
            $table->decimal('non_vat', 20, 2)->default(0);
            $table->decimal('total_lewt', 20, 2)->default(0);
            $table->unsignedBigInteger('tax_code_id')->nullable();
        });

        Schema::table('telex_vouchers', function (Blueprint $table) {
            $table->decimal('total_vat_inc', 20, 2)->default(0);
            $table->decimal('total_vat_ex', 20, 2)->default(0);
            $table->decimal('vat', 20, 2)->default(0);
            $table->decimal('vatz', 20, 2)->default(0);
            $table->decimal('vatable', 20, 2)->default(0);
            $table->decimal('vatx', 20, 2)->default(0);
            $table->decimal('non_vat', 20, 2)->default(0);
            $table->decimal('total_lewt', 20, 2)->default(0);
            $table->unsignedBigInteger('tax_code_id')->nullable();
        });

        Schema::table('vouchers', function (Blueprint $table) {
            $table->decimal('total_vat_inc', 20, 2)->default(0);
            $table->decimal('total_vat_ex', 20, 2)->default(0);
            $table->decimal('vat', 20, 2)->default(0);
            $table->decimal('vatz', 20, 2)->default(0);
            $table->decimal('vatable', 20, 2)->default(0);
            $table->decimal('vatx', 20, 2)->default(0);
            $table->decimal('non_vat', 20, 2)->default(0);
            $table->decimal('total_lewt', 20, 2)->default(0);
            $table->unsignedBigInteger('tax_code_id')->nullable();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cash_vouchers', function (Blueprint $table) {
            $table->dropColumn('total_vat_inc');
            $table->dropColumn('total_vat_ex');
            $table->dropColumn('vat');
            $table->dropColumn('vatz');
            $table->dropColumn('vatable');
            $table->dropColumn('vatx');
            $table->dropColumn('non_vat');
            $table->dropColumn('total_lewt');
            $table->dropColumn('tax_code_id');
        });

        Schema::table('check_vouchers', function (Blueprint $table) {
            $table->dropColumn('total_vat_inc');
            $table->dropColumn('total_vat_ex');
            $table->dropColumn('vat');
            $table->dropColumn('vatz');
            $table->dropColumn('vatable');
            $table->dropColumn('vatx');
            $table->dropColumn('non_vat');
            $table->dropColumn('total_lewt');
            $table->dropColumn('tax_code_id');
        });

        Schema::table('petty_cash_vouchers', function (Blueprint $table) {
            $table->dropColumn('total_vat_inc');
            $table->dropColumn('total_vat_ex');
            $table->dropColumn('vat');
            $table->dropColumn('vatz');
            $table->dropColumn('vatable');
            $table->dropColumn('vatx');
            $table->dropColumn('non_vat');
            $table->dropColumn('total_lewt');
            $table->dropColumn('tax_code_id');
        });

        Schema::table('telex_vouchers', function (Blueprint $table) {
            $table->dropColumn('total_vat_inc');
            $table->dropColumn('total_vat_ex');
            $table->dropColumn('vat');
            $table->dropColumn('vatz');
            $table->dropColumn('vatable');
            $table->dropColumn('vatx');
            $table->dropColumn('non_vat');
            $table->dropColumn('total_lewt');
            $table->dropColumn('tax_code_id');
        });

        Schema::table('vouchers', function (Blueprint $table) {
            $table->dropColumn('total_vat_inc');
            $table->dropColumn('total_vat_ex');
            $table->dropColumn('vat');
            $table->dropColumn('vatz');
            $table->dropColumn('vatable');
            $table->dropColumn('vatx');
            $table->dropColumn('non_vat');
            $table->dropColumn('total_lewt');
            $table->dropColumn('tax_code_id');
        });
    }
};
