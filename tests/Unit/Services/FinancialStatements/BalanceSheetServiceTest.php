<?php

use App\Services\Reports\FinancialStatements\BalanceSheetService;
use Illuminate\Support\Collection;

function balanceSheetTestAccounts(): Collection
{
    return collect([
        ['id' => 1, 'parent_id' => null, 'slug_name' => 'assets', 'label_name' => 'Assets', 'account_code' => '1000'],
        ['id' => 2, 'parent_id' => 1, 'slug_name' => 'current-assets', 'label_name' => 'Current Assets Sample', 'account_code' => '1100'],
        ['id' => 3, 'parent_id' => 2, 'slug_name' => 'cash', 'label_name' => 'Cash', 'account_code' => '1110'],
        ['id' => 9, 'parent_id' => 3, 'slug_name' => 'cash-in-hand', 'label_name' => 'Cash in Hand', 'account_code' => '1111'],
        ['id' => 10, 'parent_id' => 9, 'slug_name' => 'petty-cash', 'label_name' => 'Petty Cash', 'account_code' => '1112'],
        ['id' => 11, 'parent_id' => 2, 'slug_name' => 'receivables', 'label_name' => 'Trade and Other Receivables', 'account_code' => '1120'],
        ['id' => 12, 'parent_id' => 11, 'slug_name' => 'accounts-receivable', 'label_name' => 'Accounts Receivable', 'account_code' => '1121'],
        ['id' => 4, 'parent_id' => 1, 'slug_name' => 'other-assets', 'label_name' => 'Something Sample Asset', 'account_code' => '1200'],
        ['id' => 5, 'parent_id' => null, 'slug_name' => 'liabilities', 'label_name' => 'Liabilities', 'account_code' => '2000'],
        ['id' => 6, 'parent_id' => 5, 'slug_name' => 'accounts-payable', 'label_name' => 'Accounts Payable', 'account_code' => '2100'],
        ['id' => 7, 'parent_id' => null, 'slug_name' => 'equity', 'label_name' => 'Equity', 'account_code' => '3000'],
        ['id' => 8, 'parent_id' => 7, 'slug_name' => 'retained-earnings', 'label_name' => 'Retained Earnings', 'account_code' => '3100'],
    ]);
}

it('lists the selected level and its immediate children and automatically creates notes', function () {
    $result = app(BalanceSheetService::class)->buildSections(
        balanceSheetTestAccounts(),
        2,
        [
            0 => [
                3 => 0,
                4 => 25,
                9 => 75,
                10 => 25,
                12 => 20,
                6 => -40,
                8 => -85,
            ],
        ]
    );

    expect($result['balanceSheetSections']['assets'])->toHaveCount(4)
        ->and($result['balanceSheetSections']['assets'][0]['label'])->toBe('Current Assets Sample')
        ->and($result['balanceSheetSections']['assets'][0]['is_main'])->toBeTrue()
        ->and($result['balanceSheetSections']['assets'][0]['note_number'])->toBeNull()
        ->and($result['balanceSheetSections']['assets'][0]['balances'][0])->toBe(120.0)
        ->and($result['balanceSheetSections']['assets'][1]['label'])->toBe('Cash')
        ->and($result['balanceSheetSections']['assets'][1]['indent'])->toBe(1)
        ->and($result['balanceSheetSections']['assets'][1]['note_number'])->toBe(1)
        ->and($result['balanceSheetSections']['assets'][2]['label'])->toBe('Trade and Other Receivables')
        ->and($result['balanceSheetSections']['assets'][2]['note_number'])->toBe(2)
        ->and($result['balanceSheetSections']['assets'][3]['label'])->toBe('Something Sample Asset')
        ->and($result['balanceSheetNotes'])->toHaveCount(2)
        ->and($result['balanceSheetNotes'][0]['label'])->toBe('Cash')
        ->and($result['balanceSheetNotes'][0]['rows'][0]['label'])->toBe('Cash in Hand')
        ->and($result['balanceSheetNotes'][0]['rows'][1]['label'])->toBe('Petty Cash')
        ->and($result['balanceSheetNotes'][1]['label'])->toBe('Trade and Other Receivables')
        ->and($result['balanceSheetNotes'][1]['rows'][0]['label'])->toBe('Accounts Receivable')
        ->and($result['balanceSheetSectionTotals']['assets'][0])->toBe(145.0)
        ->and($result['balanceSheetSectionTotals']['liabilities'][0])->toBe(40.0)
        ->and($result['balanceSheetSectionTotals']['equity'][0])->toBe(85.0)
        ->and($result['balanceSheetTotals']['liabilities_and_equity'][0])->toBe(125.0)
        ->and($result['balanceSheetVariances'][0])->toBe(20.0)
        ->and($result['isBalanceSheetBalanced'])->toBeFalse();
});

it('checks the balance of every comparison period', function () {
    $result = app(BalanceSheetService::class)->buildSections(
        balanceSheetTestAccounts(),
        2,
        [
            0 => [4 => 100, 6 => -60, 8 => -40],
            1 => [4 => 110, 6 => -60, 8 => -40],
        ]
    );

    expect($result['balanceSheetVariances'])->toBe([0.0, 10.0])
        ->and($result['isBalanceSheetBalanced'])->toBeFalse();
});

it('changes the main COA level without listing lower levels in the main report', function () {
    $result = app(BalanceSheetService::class)->buildSections(
        balanceSheetTestAccounts(),
        3,
        [
            0 => [
                3 => 0,
                4 => 25,
                9 => 75,
                10 => 25,
                12 => 20,
                6 => -40,
                8 => -85,
            ],
        ]
    );

    expect($result['balanceSheetSections']['assets'])->toHaveCount(4)
        ->and($result['balanceSheetSections']['assets'][0]['label'])->toBe('Cash')
        ->and($result['balanceSheetSections']['assets'][0]['is_main'])->toBeTrue()
        ->and($result['balanceSheetSections']['assets'][1]['label'])->toBe('Cash in Hand')
        ->and($result['balanceSheetSections']['assets'][1]['note_number'])->toBe(1)
        ->and($result['balanceSheetSections']['assets'][2]['label'])->toBe('Trade and Other Receivables')
        ->and($result['balanceSheetSections']['assets'][3]['label'])->toBe('Accounts Receivable')
        ->and($result['balanceSheetNotes'])->toHaveCount(1)
        ->and($result['balanceSheetNotes'][0]['label'])->toBe('Cash in Hand')
        ->and($result['balanceSheetNotes'][0]['rows'][0]['label'])->toBe('Petty Cash')
        ->and($result['balanceSheetSectionTotals']['assets'][0])->toBe(120.0);
});

it('omits accounts without journal activity while retaining accounts with zero net balances', function () {
    $accounts = balanceSheetTestAccounts()->push(
        ['id' => 13, 'parent_id' => 1, 'slug_name' => 'unused-assets', 'label_name' => 'Unused Assets', 'account_code' => '1300']
    );
    $result = app(BalanceSheetService::class)->buildSections(
        $accounts,
        2,
        [
            0 => [
                3 => 0,
                4 => 0,
                9 => 0,
                10 => 0,
                12 => 20,
                6 => 0,
                8 => -85,
            ],
        ],
        [],
        [3, 4, 10, 12, 6, 8]
    );

    expect(collect($result['balanceSheetSections']['assets'])->pluck('label')->all())->toBe([
        'Current Assets Sample',
        'Cash',
        'Trade and Other Receivables',
        'Something Sample Asset',
    ])
        ->and($result['balanceSheetSections']['assets'][3]['balances'][0])->toBe(0.0)
        ->and($result['balanceSheetNotes'])->toHaveCount(2)
        ->and($result['balanceSheetSectionTotals']['assets'][0])->toBe(20.0)
        ->and($result['hasBalanceSheetAccounts'])->toBeTrue();
});

it('uses the saved account order without changing totals or note breakdowns', function () {
    $result = app(BalanceSheetService::class)->buildSections(
        balanceSheetTestAccounts(),
        2,
        [
            0 => [
                3 => 0,
                4 => 25,
                9 => 75,
                10 => 25,
                12 => 20,
                6 => -40,
                8 => -85,
            ],
        ],
        [4, 2]
    );

    expect(collect($result['balanceSheetSections']['assets'])->pluck('label')->all())->toBe([
        'Something Sample Asset',
        'Current Assets Sample',
        'Cash',
        'Trade and Other Receivables',
    ])
        ->and($result['balanceSheetNotes'][0]['label'])->toBe('Cash')
        ->and($result['balanceSheetNotes'][0]['number'])->toBe(1)
        ->and($result['balanceSheetSectionTotals']['assets'][0])->toBe(145.0)
        ->and($result['balanceSheetTotals']['assets'][0])->toBe(145.0);
});

it('renumbers account notes to match the reordered Balance Sheet sections', function () {
    $accounts = balanceSheetTestAccounts()->push(
        ['id' => 13, 'parent_id' => 4, 'slug_name' => 'inventory', 'label_name' => 'Inventory', 'account_code' => '1210'],
        ['id' => 14, 'parent_id' => 13, 'slug_name' => 'raw-materials', 'label_name' => 'Raw Materials', 'account_code' => '1211']
    );
    $result = app(BalanceSheetService::class)->buildSections(
        $accounts,
        2,
        [
            0 => [
                3 => 0,
                4 => 25,
                9 => 75,
                10 => 25,
                12 => 20,
                13 => 10,
                14 => 5,
                6 => -40,
                8 => -85,
            ],
        ],
        [4, 2]
    );

    expect(collect($result['balanceSheetSections']['assets'])->pluck('label')->all())->toBe([
        'Something Sample Asset',
        'Inventory',
        'Current Assets Sample',
        'Cash',
        'Trade and Other Receivables',
    ])
        ->and(collect($result['balanceSheetNotes'])->pluck('label')->all())->toBe([
            'Inventory',
            'Cash',
            'Trade and Other Receivables',
        ])
        ->and(collect($result['balanceSheetNotes'])->pluck('number')->all())->toBe([1, 2, 3])
        ->and($result['balanceSheetNotes'][0]['rows'][0]['label'])->toBe('Raw Materials')
        ->and($result['balanceSheetSectionTotals']['assets'][0])->toBe(160.0);
});
