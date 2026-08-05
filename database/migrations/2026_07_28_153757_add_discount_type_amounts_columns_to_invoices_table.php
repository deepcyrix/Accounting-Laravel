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
        Schema::table('invoices', function (Blueprint $table) {
            $table->decimal('senior_citizen_amount', 20, 2)->nullable()->after('discount');
            $table->decimal('pwd_amount', 20, 2)->nullable()->after('senior_citizen_amount');
            $table->decimal('special_discount', 20, 2)->nullable()->after('pwd_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn('senior_citizen_amount');
            $table->dropColumn('pwd_amount');
            $table->dropColumn('special_discount');
        });
    }
};
