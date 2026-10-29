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
