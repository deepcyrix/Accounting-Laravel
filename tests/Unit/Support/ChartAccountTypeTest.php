<?php

use App\Support\ChartAccountType;

it('provides the supported account types for each root category', function () {
    expect(ChartAccountType::optionsByCategory())->toBe([
        'asset' => ['Current Asset', 'Non-Current Asset'],
        'liability' => ['Current Liability', 'Non Current Liability'],
        'equity' => ['Equity'],
        'revenue' => ['Other Income', 'Revenue', 'Sales'],
        'expense' => ['Direct Cost', 'Expense', 'Overhead', 'Depreciation', 'Other Expense'],
    ]);
});

it('only allows account types matching the root category', function () {
    expect(ChartAccountType::allows('Direct Cost', 'Expenses'))->toBeTrue()
        ->and(ChartAccountType::allows('Other Expense', 'Expenses'))->toBeTrue()
        ->and(ChartAccountType::allows('Direct Cost', 'Assets'))->toBeFalse()
        ->and(ChartAccountType::allows('Current Asset', 'Assets'))->toBeTrue()
        ->and(ChartAccountType::allows(null, 'Assets'))->toBeTrue();
});
