<?php

use App\Models\Banking\BankTransaction;
use App\Services\Banking\BankTransactionVarianceQuery;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\Support\BankReconDatabaseTestCase;

uses(BankReconDatabaseTestCase::class);

beforeEach(function () {
    Schema::connection('sqlite_testing')->create('bank_transactions', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('organization_id');
        $table->unsignedBigInteger('bank_account_id');
        $table->date('date');
        $table->unsignedBigInteger('level');
        $table->decimal('withdrawal', 15, 2)->nullable();
        $table->decimal('deposit', 15, 2)->nullable();
        $table->decimal('balance', 15, 2)->nullable();
        $table->timestamp('deleted_at')->nullable();
    });
});

it('calculates variance against the previous transaction balance to the cent', function () {
    DB::table('bank_transactions')->insert([
        ['organization_id' => 1, 'bank_account_id' => 10, 'date' => '2026-01-01', 'level' => 1, 'deposit' => 0, 'withdrawal' => 0, 'balance' => 100, 'deleted_at' => null],
        ['organization_id' => 1, 'bank_account_id' => 10, 'date' => '2026-01-02', 'level' => 1, 'deposit' => 10, 'withdrawal' => 0, 'balance' => 110, 'deleted_at' => null],
        ['organization_id' => 1, 'bank_account_id' => 10, 'date' => '2026-01-02', 'level' => 2, 'deposit' => 5, 'withdrawal' => 0, 'balance' => 115, 'deleted_at' => null],
        ['organization_id' => 1, 'bank_account_id' => 10, 'date' => '2026-01-02', 'level' => 3, 'deposit' => 0, 'withdrawal' => 0, 'balance' => 999, 'deleted_at' => now()],
        ['organization_id' => 1, 'bank_account_id' => 10, 'date' => '2026-01-03', 'level' => 1, 'deposit' => 0, 'withdrawal' => 0, 'balance' => '114.99', 'deleted_at' => null],
        ['organization_id' => 1, 'bank_account_id' => 10, 'date' => '2026-01-04', 'level' => 1, 'deposit' => 0, 'withdrawal' => 0, 'balance' => '114.50', 'deleted_at' => null],
        ['organization_id' => 1, 'bank_account_id' => 11, 'date' => '2026-01-01', 'level' => 1, 'deposit' => 0, 'withdrawal' => 0, 'balance' => 500, 'deleted_at' => null],
    ]);

    $query = (new BankTransactionVarianceQuery)->forAccount(1, 10, '100.00');
    $rows = $query->orderBy('date')->get();

    $formattedVariances = $rows->pluck('balance_variance')
        ->map(fn ($variance) => number_format((float) $variance, 2, '.', ''))
        ->all();

    expect($formattedVariances)->toBe(['0.00', '0.00', '0.00', '-0.01', '-0.49']);
});

it('keeps variance detection correct when date filters are applied afterward', function () {
    DB::table('bank_transactions')->insert([
        ['organization_id' => 1, 'bank_account_id' => 10, 'date' => '2026-01-01', 'level' => 1, 'deposit' => 0, 'withdrawal' => 0, 'balance' => 100, 'deleted_at' => null],
        ['organization_id' => 1, 'bank_account_id' => 10, 'date' => '2026-01-02', 'level' => 1, 'deposit' => 10, 'withdrawal' => 0, 'balance' => 110, 'deleted_at' => null],
        ['organization_id' => 1, 'bank_account_id' => 10, 'date' => '2026-01-03', 'level' => 1, 'deposit' => 0, 'withdrawal' => 0, 'balance' => '109.50', 'deleted_at' => null],
    ]);

    $varianceQuery = (new BankTransactionVarianceQuery)->forAccount(1, 10, '100.00');
    $filteredRows = DB::query()
        ->fromSub($varianceQuery, 'bank_transactions')
        ->whereDate('date', '2026-01-03')
        ->whereRaw('ABS(balance_variance) >= 0.01')
        ->get();

    expect($filteredRows)->toHaveCount(1)
        ->and(number_format((float) $filteredRows->first()->balance_variance, 2, '.', ''))->toBe('-0.50');
});

it('hydrates variance values onto bank transaction models', function () {
    DB::table('bank_transactions')->insert([
        ['organization_id' => 1, 'bank_account_id' => 10, 'date' => '2026-01-01', 'level' => 1, 'deposit' => 0, 'withdrawal' => 0, 'balance' => 100, 'deleted_at' => null],
        ['organization_id' => 1, 'bank_account_id' => 10, 'date' => '2026-01-02', 'level' => 1, 'deposit' => 10, 'withdrawal' => 0, 'balance' => '109.99', 'deleted_at' => null],
    ]);

    $transactions = BankTransaction::query()
        ->fromSub((new BankTransactionVarianceQuery)->forAccount(1, 10, '100.00'), 'bank_transactions')
        ->organizationWide(1)
        ->whereBankAccountId(10)
        ->get();

    expect($transactions)->toHaveCount(2)
        ->and($transactions->last())->toBeInstanceOf(BankTransaction::class)
        ->and(number_format((float) $transactions->last()->balance_variance, 2, '.', ''))->toBe('-0.01');
});
