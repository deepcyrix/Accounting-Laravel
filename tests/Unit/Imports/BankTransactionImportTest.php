<?php

use App\Imports\BankTransactionImport;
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
        $table->string('code')->nullable();
        $table->string('desc')->nullable();
        $table->decimal('withdrawal', 15, 2)->default(0);
        $table->decimal('deposit', 15, 2)->default(0);
        $table->decimal('balance', 15, 2)->nullable();
        $table->string('recon_status')->default('unreconciled');
        $table->timestamps();
        $table->softDeletes();
    });

    DB::table('bank_transactions')->insert([
        'organization_id' => 1,
        'bank_account_id' => 10,
        'date' => '2026-11-26',
        'level' => 1,
        'withdrawal' => 0,
        'deposit' => 50000,
        'balance' => 963900,
        'recon_status' => 'unreconciled',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
});

it('stops importing rows after a withdrawal would make the running balance negative', function () {
    $import = makeBankTransactionImportForBalanceTest();

    $firstRow = [
        'Bank Account' => 'BANK *****1234 Checking',
        'Transaction Date' => '2026-11-30',
        'Description' => 'Overdraw',
        'Withdrawal' => 1000000,
        'Deposit' => null,
        'Remarks' => '',
        'Reference' => '',
    ];
    $laterWithdrawal = [
        ...$firstRow,
        'Transaction Date' => '2026-12-01',
        'Description' => 'Later withdrawal',
        'Withdrawal' => 100,
    ];
    $laterDeposit = [
        ...$firstRow,
        'Transaction Date' => '2026-12-02',
        'Description' => 'Later deposit',
        'Withdrawal' => null,
        'Deposit' => 3000,
    ];

    $import->rememberRowNumber(3);
    expect($import->model($firstRow))->toBeNull();

    $import->rememberRowNumber(4);
    expect($import->model($laterWithdrawal))->toBeNull();

    $import->rememberRowNumber(5);
    expect($import->model($laterDeposit))->toBeNull()
        ->and(DB::table('bank_transactions')->count())->toBe(1)
        ->and($import->failures()->map(fn ($failure) => $failure->row())->all())->toBe([3, 4, 5])
        ->and($import->failures()->first()->errors()[0])
        ->toContain('running balance negative')
        ->and($import->failures()->last()->errors()[0])
        ->toContain('earlier transaction');
});

it('sets the calculated balance on an accepted imported transaction', function () {
    $import = makeBankTransactionImportForBalanceTest();
    $row = [
        'Bank Account' => 'BANK *****1234 Checking',
        'Transaction Date' => '2026-11-27',
        'Description' => 'Valid deposit',
        'Withdrawal' => null,
        'Deposit' => 100,
        'Remarks' => '',
        'Reference' => '',
    ];

    $import->rememberRowNumber(3);
    $transaction = $import->model($row);

    expect($transaction->balance)->toBe(964000.0);
});

function makeBankTransactionImportForBalanceTest(): BankTransactionImport
{
    $import = (new ReflectionClass(BankTransactionImport::class))->newInstanceWithoutConstructor();
    $import->bank_account_id = 10;
    $import->organization_id = 1;
    $import->creator_id = 7;
    $import->bankAccount = (object) [
        'id' => 10,
        'bank_filter' => 'BANK *****1234 Checking',
        'opening_balance' => 100000,
        'currency_code' => 'USD',
        'bank' => (object) ['alias' => 'BANK'],
    ];
    $import->decrypted_account_number = '00001234';

    return $import;
}
