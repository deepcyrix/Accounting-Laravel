<?php

use App\Services\Banking\BankTransactionSequencer;

it('orders transactions by their balance progression', function () {
    $transactions = [
        ['id' => 3, 'balance' => '110.00', 'deposit' => '0.00', 'withdrawal' => '20.00'],
        ['id' => 4, 'balance' => '140.00', 'deposit' => '30.00', 'withdrawal' => '0.00'],
        ['id' => 1, 'balance' => '100.00', 'deposit' => '100.00', 'withdrawal' => '0.00'],
        ['id' => 2, 'balance' => '130.00', 'deposit' => '30.00', 'withdrawal' => '0.00'],
    ];

    expect((new BankTransactionSequencer)->order($transactions))->toBe([1, 2, 3, 4]);
});

it('returns no order when the balance progression is ambiguous', function () {
    $transactions = [
        ['id' => 1, 'balance' => '100.00', 'deposit' => '100.00', 'withdrawal' => '0.00'],
        ['id' => 2, 'balance' => '120.00', 'deposit' => '20.00', 'withdrawal' => '0.00'],
        ['id' => 3, 'balance' => '130.00', 'deposit' => '30.00', 'withdrawal' => '0.00'],
    ];

    expect((new BankTransactionSequencer)->order($transactions))->toBeNull();
});

it('returns no order when transactions do not form one complete balance chain', function () {
    $transactions = [
        ['id' => 1, 'balance' => '100.00', 'deposit' => '100.00', 'withdrawal' => '0.00'],
        ['id' => 2, 'balance' => '220.00', 'deposit' => '20.00', 'withdrawal' => '0.00'],
    ];

    expect((new BankTransactionSequencer)->order($transactions))->toBeNull();
});

it('matches balances to exact cents without floating point arithmetic', function () {
    $transactions = [
        ['id' => 2, 'balance' => '1000000000000.02', 'deposit' => '0.01', 'withdrawal' => '0.00'],
        ['id' => 1, 'balance' => '1000000000000.01', 'deposit' => '1000000000000.01', 'withdrawal' => '0.00'],
    ];

    expect((new BankTransactionSequencer)->order($transactions))->toBe([1, 2]);
});

it('uses the previous closing balance to resolve balance cycles', function () {
    $transactions = [
        ['id' => 3, 'balance' => '22717397.10', 'deposit' => '0.00', 'withdrawal' => '1000.00'],
        ['id' => 1, 'balance' => '22717397.10', 'deposit' => '22000000.00', 'withdrawal' => '0.00'],
        ['id' => 4, 'balance' => '717397.10', 'deposit' => '0.00', 'withdrawal' => '22000000.00'],
        ['id' => 2, 'balance' => '22718397.10', 'deposit' => '1000.00', 'withdrawal' => '0.00'],
    ];

    expect((new BankTransactionSequencer)->order($transactions, '717397.10'))->toBe([1, 2, 3, 4]);
});

it('recalculates balances in date and transaction order using exact cents', function () {
    $transactions = [
        ['id' => 3, 'date' => '2024-01-03', 'level' => 1, 'deposit' => '0.00', 'withdrawal' => '10.02'],
        ['id' => 2, 'date' => '2024-01-02', 'level' => 1, 'deposit' => '0.02', 'withdrawal' => '0.00'],
        ['id' => 1, 'date' => '2024-01-02', 'level' => 1, 'deposit' => '0.01', 'withdrawal' => '0.00'],
    ];

    expect((new BankTransactionSequencer)->recalculate($transactions, '100.00'))->toBe([
        ['id' => 1, 'level' => 1, 'balance' => '100.01'],
        ['id' => 2, 'level' => 2, 'balance' => '100.03'],
        ['id' => 3, 'level' => 1, 'balance' => '90.01'],
    ]);
});

it('recalculates later balances from a corrected transaction balance', function () {
    $transactions = [
        ['id' => 2, 'date' => '2026-11-12', 'level' => 1, 'deposit' => '100.00', 'withdrawal' => '0.00'],
        ['id' => 3, 'date' => '2026-11-30', 'level' => 1, 'deposit' => '200.00', 'withdrawal' => '0.00'],
    ];

    expect((new BankTransactionSequencer)->recalculateBalances($transactions, '1500.00'))->toBe([
        ['id' => 2, 'balance' => '1600.00'],
        ['id' => 3, 'balance' => '1800.00'],
    ]);
});

it('preserves reconciled balances as anchors when recalculating later transactions', function () {
    $transactions = [
        ['id' => 1, 'date' => '2024-01-01', 'level' => 1, 'deposit' => '20.00', 'withdrawal' => '0.00', 'recon_status' => 'unreconciled'],
        ['id' => 2, 'date' => '2024-01-02', 'level' => 1, 'deposit' => '0.00', 'withdrawal' => '5.00', 'balance' => '110.00', 'recon_status' => 'reconciled'],
        ['id' => 3, 'date' => '2024-01-03', 'level' => 1, 'deposit' => '1.00', 'withdrawal' => '0.00', 'recon_status' => 'unreconciled'],
    ];

    expect((new BankTransactionSequencer)->recalculate($transactions, '100.00'))->toBe([
        ['id' => 1, 'level' => 1, 'balance' => '120.00'],
        ['id' => 2, 'level' => 1, 'balance' => '110.00'],
        ['id' => 3, 'level' => 1, 'balance' => '111.00'],
    ]);
});

it('keeps reconciled balances fixed when rebasing later transactions', function () {
    $transactions = [
        ['id' => 2, 'date' => '2026-11-12', 'level' => 1, 'deposit' => '100.00', 'withdrawal' => '0.00', 'recon_status' => 'unreconciled'],
        ['id' => 3, 'date' => '2026-11-20', 'level' => 1, 'deposit' => '0.00', 'withdrawal' => '50.00', 'balance' => '2000.00', 'recon_status' => 'reconciled'],
        ['id' => 4, 'date' => '2026-11-30', 'level' => 1, 'deposit' => '200.00', 'withdrawal' => '0.00', 'recon_status' => 'unreconciled'],
    ];

    expect((new BankTransactionSequencer)->recalculateBalances($transactions, '1500.00'))->toBe([
        ['id' => 2, 'balance' => '1600.00'],
        ['id' => 3, 'balance' => '2000.00'],
        ['id' => 4, 'balance' => '2200.00'],
    ]);
});
