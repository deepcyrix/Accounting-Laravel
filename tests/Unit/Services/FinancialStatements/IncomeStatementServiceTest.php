<?php

use App\Services\Reports\FinancialStatements\IncomeStatementService;
use Illuminate\Support\Collection;

function incomeStatementTestAccounts(): Collection
{
    return collect([
        ['id' => 1, 'parent_id' => null, 'slug_name' => 'sales', 'label_name' => 'Sales', 'account_code' => '4000'],
        ['id' => 2, 'parent_id' => 1, 'slug_name' => 'product-sales', 'label_name' => 'Product Sales', 'account_code' => '4100', 'account_type' => 'Sales'],
        ['id' => 3, 'parent_id' => 2, 'slug_name' => 'domestic-sales', 'label_name' => 'Domestic Sales', 'account_code' => '4110'],
        ['id' => 4, 'parent_id' => 3, 'slug_name' => 'retail-sales', 'label_name' => 'Retail Sales', 'account_code' => '4111'],
        ['id' => 11, 'parent_id' => 2, 'slug_name' => 'online-sales', 'label_name' => 'Online Sales', 'account_code' => '4120'],
        ['id' => 5, 'parent_id' => null, 'slug_name' => 'expenses', 'label_name' => 'Expenses', 'account_code' => '5000'],
        ['id' => 6, 'parent_id' => 5, 'slug_name' => 'cost-of-sales', 'label_name' => 'Cost of Sales', 'account_code' => '5100', 'account_type' => 'Direct Cost'],
        ['id' => 7, 'parent_id' => 6, 'slug_name' => 'materials', 'label_name' => 'Materials', 'account_code' => '5110'],
        ['id' => 8, 'parent_id' => 7, 'slug_name' => 'raw-materials', 'label_name' => 'Raw Materials', 'account_code' => '5111'],
        ['id' => 9, 'parent_id' => null, 'slug_name' => 'assets', 'label_name' => 'Assets', 'account_code' => '1000'],
        ['id' => 10, 'parent_id' => 9, 'slug_name' => 'cash', 'label_name' => 'Cash', 'account_code' => '1100'],
    ]);
}

it('shows selected-level accounts and limits note breakdowns to their immediate children', function () {
    $result = app(IncomeStatementService::class)->buildSections(
        incomeStatementTestAccounts(),
        2,
        [
            0 => [
                4 => -150,
                8 => 40,
                10 => 900,
            ],
        ]
    );

    expect($result['incomeStatementSections']['sales'])->toHaveCount(1)
        ->and($result['incomeStatementSections']['sales'][0]['label'])->toBe('Product Sales')
        ->and($result['incomeStatementSections']['sales'][0]['is_main'])->toBeTrue()
        ->and($result['incomeStatementSections']['sales'][0]['note_number'])->toBe(1)
        ->and($result['incomeStatementSections']['sales'][0]['balances'][0])->toBe(150.0)
        ->and($result['incomeStatementNotes'][0]['label'])->toBe('Product Sales')
        ->and(collect($result['incomeStatementNotes'][0]['rows'])->pluck('label')->all())
        ->toBe(['Domestic Sales', 'Online Sales'])
        ->and($result['incomeStatementSections']['direct_cost'][0]['label'])->toBe('Cost of Sales')
        ->and($result['incomeStatementSections']['direct_cost'][0]['note_number'])->toBe(2)
        ->and(collect($result['incomeStatementNotes'][1]['rows'])->pluck('label')->all())
        ->toBe(['Materials'])
        ->and($result['incomeStatementNotes'][1]['label'])->toBe('Cost of Sales')
        ->and($result['incomeStatementTotals']['sales'][0])->toBe(150.0)
        ->and($result['incomeStatementTotals']['direct_cost'][0])->toBe(40.0)
        ->and($result['incomeStatementTotals']['gross_income'][0])->toBe(110.0)
        ->and($result['incomeStatementTotals']['net_income'][0])->toBe(110.0)
        ->and($result['hasIncomeStatementAccounts'])->toBeTrue();
});

it('omits accounts without period activity and retains zero-net accounts with posted activity', function () {
    $accounts = incomeStatementTestAccounts()->push(
        ['id' => 12, 'parent_id' => 1, 'slug_name' => 'unused-revenue', 'label_name' => 'Unused Revenue', 'account_code' => '4200']
    );
    $result = app(IncomeStatementService::class)->buildSections(
        $accounts,
        2,
        [
            0 => [
                4 => -150,
                8 => 40,
                11 => 0,
            ],
        ],
        [],
        [4, 8, 11]
    );

    expect(collect($result['incomeStatementSections']['sales'])->pluck('label')->all())
        ->toBe(['Product Sales'])
        ->and(collect($result['incomeStatementNotes'][0]['rows'])->pluck('label')->all())
        ->toBe(['Domestic Sales', 'Online Sales'])
        ->and($result['incomeStatementNotes'][0]['rows'][1]['balances'][0])->toBe(0.0)
        ->and($result['incomeStatementTotals']['sales'][0])->toBe(150.0)
        ->and($result['hasIncomeStatementAccounts'])->toBeTrue();
});

it('changes the income statement COA level without including balance sheet roots', function () {
    $result = app(IncomeStatementService::class)->buildSections(
        incomeStatementTestAccounts(),
        3,
        [
            0 => [
                4 => -150,
                8 => 40,
                10 => 900,
            ],
        ]
    );

    expect($result['incomeStatementSections']['sales'][0]['label'])->toBe('Domestic Sales')
        ->and($result['incomeStatementSections']['sales'])->toHaveCount(2)
        ->and($result['incomeStatementSections']['sales'][1]['label'])->toBe('Online Sales')
        ->and($result['incomeStatementSections']['sales'][0]['balances'][0])->toBe(150.0)
        ->and($result['incomeStatementSections']['direct_cost'][0]['label'])->toBe('Materials')
        ->and($result['incomeStatementSections']['direct_cost'][0]['balances'][0])->toBe(40.0)
        ->and($result['incomeStatementTotals']['net_income'][0])->toBe(110.0);
});

it('applies account order and renumbers notes without changing statement percentages', function () {
    $accounts = incomeStatementTestAccounts()->push(
        ['id' => 12, 'parent_id' => 1, 'slug_name' => 'other-revenue', 'label_name' => 'Other Revenue', 'account_code' => '4200', 'account_type' => 'Revenue'],
        ['id' => 13, 'parent_id' => 12, 'slug_name' => 'consulting-income', 'label_name' => 'Consulting Income', 'account_code' => '4210']
    );
    $result = app(IncomeStatementService::class)->buildSections(
        $accounts,
        2,
        [
            0 => [
                4 => -150,
                8 => 40,
                10 => 900,
                13 => -25,
            ],
        ],
        [6, 12, 2]
    );

    expect(collect($result['incomeStatementSections']['sales'])->pluck('label')->all())->toBe([
        'Product Sales',
    ])
        ->and(collect($result['incomeStatementSections']['revenue'])->pluck('label')->all())
        ->toBe(['Other Revenue'])
        ->and(collect($result['incomeStatementNotes'])->pluck('label')->all())->toBe([
            'Product Sales',
            'Other Revenue',
            'Cost of Sales',
        ])
        ->and(collect($result['incomeStatementNotes'])->pluck('number')->all())->toBe([1, 2, 3])
        ->and($result['incomeStatementSections']['revenue'][0]['note_number'])->toBe(2)
        ->and(round($result['incomeStatementSections']['revenue'][0]['percentage_of_trading_income'][0], 1))->toBe(14.3)
        ->and($result['incomeStatementTotals']['revenue'][0])->toBe(25.0)
        ->and($result['incomeStatementTotals']['gross_income'][0])->toBe(135.0)
        ->and($result['incomeStatementTotals']['net_income'][0])->toBe(135.0);
});

it('calculates statement and note percentages against their respective totals', function () {
    $result = app(IncomeStatementService::class)->buildSections(
        incomeStatementTestAccounts(),
        2,
        [
            0 => [
                4 => -100,
                11 => -50,
                8 => 40,
            ],
            1 => [
                4 => -60,
                11 => -40,
                8 => 20,
            ],
            2 => [
                4 => -50,
                8 => 0,
            ],
            3 => [
                4 => 0,
                8 => 10,
            ],
        ]
    );

    $directCostPercentages = array_map(
        fn (float $percentage) => round($percentage, 1),
        $result['incomeStatementSections']['direct_cost'][0]['percentage_of_trading_income']
    );
    $netIncomePercentages = array_map(
        fn (float $percentage) => round($percentage, 1),
        $result['incomeStatementPercentagesOfTradingIncome']['net_income']
    );
    $noteBreakdownPercentages = array_map(
        fn (float $percentage) => round($percentage, 1),
        $result['incomeStatementNotes'][0]['rows'][0]['percentage_of_note_total']
    );
    $secondNoteBreakdownPercentages = array_map(
        fn (float $percentage) => round($percentage, 1),
        $result['incomeStatementNotes'][0]['rows'][1]['percentage_of_note_total']
    );

    expect($result['incomeStatementSections']['sales'][0]['percentage_of_trading_income'])
        ->toBe([100.0, 100.0, 100.0, 0.0])
        ->and($directCostPercentages)->toBe([26.7, 20.0, 0.0, 0.0])
        ->and($result['incomeStatementNotes'][0]['percentage_of_note_total'])
        ->toBe([100.0, 100.0, 100.0, 0.0])
        ->and($noteBreakdownPercentages)->toBe([66.7, 60.0, 100.0, 0.0])
        ->and($secondNoteBreakdownPercentages)->toBe([33.3, 40.0, 0.0, 0.0])
        ->and($result['incomeStatementTotals']['net_income'])->toBe([110.0, 80.0, 50.0, -10.0])
        ->and($netIncomePercentages)->toBe([73.3, 80.0, 100.0, 0.0]);
});

it('groups COAs by inherited account type and calculates gross and net income by period', function () {
    $accounts = incomeStatementTestAccounts()->push(
        ['id' => 12, 'parent_id' => 1, 'slug_name' => 'service-revenue', 'label_name' => 'Service Revenue', 'account_code' => '4200', 'account_type' => 'Revenue'],
        ['id' => 13, 'parent_id' => 1, 'slug_name' => 'other-income', 'label_name' => 'Other Income', 'account_code' => '4300', 'account_type' => 'Other Income'],
        ['id' => 14, 'parent_id' => 5, 'slug_name' => 'operating-expense', 'label_name' => 'Operating Expense', 'account_code' => '5200', 'account_type' => 'Expense'],
        ['id' => 15, 'parent_id' => 5, 'slug_name' => 'overhead', 'label_name' => 'Overhead', 'account_code' => '5300', 'account_type' => 'Overhead'],
        ['id' => 16, 'parent_id' => 5, 'slug_name' => 'depreciation', 'label_name' => 'Depreciation', 'account_code' => '5400', 'account_type' => 'Depreciation'],
        ['id' => 17, 'parent_id' => 1, 'slug_name' => 'uncategorized-income', 'label_name' => 'Uncategorized Income', 'account_code' => '4400'],
        ['id' => 18, 'parent_id' => 5, 'slug_name' => 'uncategorized-expense', 'label_name' => 'Uncategorized Expense', 'account_code' => '5500'],
        ['id' => 19, 'parent_id' => 5, 'slug_name' => 'other-expense', 'label_name' => 'Other Expense', 'account_code' => '5600', 'account_type' => 'Other Expense']
    );
    $result = app(IncomeStatementService::class)->buildSections(
        $accounts,
        2,
        [
            0 => [4 => -100, 8 => 50, 12 => -200, 13 => -30, 14 => 20, 15 => 10, 16 => 5, 17 => -15, 18 => 7, 19 => 4],
            1 => [4 => -50, 8 => 20, 12 => -50, 13 => -10, 14 => 5, 15 => 3, 16 => 2, 17 => -5, 18 => 4, 19 => 0],
        ]
    );

    expect(collect($result['incomeStatementSections']['sales'])->pluck('label')->all())->toBe(['Product Sales'])
        ->and(collect($result['incomeStatementSections']['revenue'])->pluck('label')->all())->toBe(['Service Revenue'])
        ->and(collect($result['incomeStatementSections']['direct_cost'])->pluck('label')->all())->toBe(['Cost of Sales'])
        ->and(collect($result['incomeStatementSections']['other_income'])->pluck('label')->all())->toBe(['Other Income'])
        ->and(collect($result['incomeStatementSections']['other_expense'])->pluck('label')->all())->toBe(['Other Expense'])
        ->and(collect($result['incomeStatementSections']['unclassified_income'])->pluck('label')->all())->toBe(['Uncategorized Income'])
        ->and($result['incomeStatementTotals']['gross_income'])->toBe([250.0, 80.0])
        ->and($result['incomeStatementTotals']['income_from_operations'])->toBe([230.0, 75.0])
        ->and($result['incomeStatementTotals']['other_expenses'])->toBe([26.0, 9.0])
        ->and($result['incomeStatementTotals']['net_income'])->toBe([249.0, 81.0])
        ->and(round($result['incomeStatementPercentagesOfTradingIncome']['gross_income'][0], 1))->toBe(83.3)
        ->and(array_map(
            fn (float $percentage) => round($percentage, 1),
            $result['incomeStatementPercentagesOfTradingIncome']['net_income']
        ))->toBe([83.0, 81.0]);
});
