<?php

use App\Helpers\BIR2307Helper;

test('format_payee_name renders an individual payee as lastname, firstname middlename', function () {
    $data = [
        'supplier_name' => 'Juan Santos Dela Cruz',
        'payee_first_name' => 'Juan',
        'payee_middle_name' => 'Santos',
        'payee_last_name' => 'Dela Cruz',
    ];

    expect(BIR2307Helper::formatPayeeName($data))->toBe('Dela Cruz, Juan Santos');
});

test('format_payee_name omits the middlename when the vendor has none', function () {
    $data = [
        'supplier_name' => 'Juan Cruz',
        'payee_first_name' => 'Juan',
        'payee_middle_name' => null,
        'payee_last_name' => 'Cruz',
    ];

    expect(BIR2307Helper::formatPayeeName($data))->toBe('Cruz, Juan');
});

test('format_payee_name keeps the company name unchanged for non-individual payees', function () {
    $data = [
        'supplier_name' => 'ABC Corporation',
        'payee_company_name' => 'ABC Corporation',
        'payee_first_name' => null,
        'payee_middle_name' => null,
        'payee_last_name' => null,
    ];

    expect(BIR2307Helper::formatPayeeName($data))->toBe('ABC Corporation');
});

test('format_payee_name prefers the company name when the vendor has both', function () {
    $data = [
        'supplier_name' => 'ABC Corporation',
        'payee_company_name' => 'ABC Corporation',
        'payee_first_name' => 'Juan',
        'payee_middle_name' => 'Santos',
        'payee_last_name' => 'Dela Cruz',
    ];

    expect(BIR2307Helper::formatPayeeName($data))->toBe('ABC Corporation');
});

test('format_payee_name falls back to supplier_name when only part of the name is present', function () {
    $data = [
        'supplier_name' => 'Juan Cruz',
        'payee_first_name' => 'Juan',
        'payee_middle_name' => null,
        'payee_last_name' => '',
    ];

    expect(BIR2307Helper::formatPayeeName($data))->toBe('Juan Cruz');
});
