<?php

namespace Tests\Support;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

abstract class BankReconDatabaseTestCase extends TestCase
{
    /**
     * These tests run against an in-memory SQLite database, so the parent
     * transaction guard (which targets MySQL) must stay disabled.
     *
     * @var array<int, string>
     */
    protected $connectionsToTransact = [];

    protected function setUp(): void
    {
        parent::setUp();

        config(['database.default' => 'sqlite_testing']);
        DB::purge('sqlite_testing');
        DB::setDefaultConnection('sqlite_testing');
    }

    protected function createBankReconSchema(): void
    {
        $schema = Schema::connection('sqlite_testing');

        $schema->create('invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->string('category');
            $table->decimal('total', 15, 2)->default(0);
            $table->string('status')->nullable();
            $table->date('inv_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        $schema->create('other_inflow_periods', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->decimal('grand_total', 15, 2)->default(0);
            $table->string('status')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        $schema->create('other_inflows', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('other_inflow_period_id')->nullable();
            $table->decimal('total_expected_amt', 15, 2)->default(0);
            $table->string('status')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        $schema->create('budget_allocation_periods', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->decimal('grand_total', 15, 2)->default(0);
            $table->string('status')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        $schema->create('budget_allocations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('budget_allocation_period_id')->nullable();
            $table->decimal('total_amt', 15, 2)->default(0);
            $table->date('approx_date')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        $schema->create('bank_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('recon_status')->default('unreconciled');
            $table->timestamps();
            $table->softDeletes();
        });

        $schema->create('transactables', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bank_transaction_id');
            $table->string('transactable_type');
            $table->unsignedBigInteger('transactable_id');
            $table->decimal('outstanding_amount', 20, 2)->nullable();
            $table->decimal('allocated_amount', 20, 2)->nullable();
            $table->timestamps();
        });
    }

    protected function reconcile(string $transactableType, int $transactableId, float $allocated, bool $active = true, float $outstanding = 0): void
    {
        $transactionId = DB::table('bank_transactions')->insertGetId([
            'recon_status' => 'reconciled',
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => $active ? null : now(),
        ]);

        DB::table('transactables')->insert([
            'bank_transaction_id' => $transactionId,
            'transactable_type' => $transactableType,
            'transactable_id' => $transactableId,
            'outstanding_amount' => $outstanding,
            'allocated_amount' => $allocated,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
