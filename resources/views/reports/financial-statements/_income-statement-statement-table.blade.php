@php($periodGroupWidth = 51 / max(1, count($comparisonPeriods)))
@php($columnCount = 2 + (2 * count($comparisonPeriods)))
<table class="table table-sm table-vcenter card-table income-statement-table" style="table-layout: fixed; min-width: 1200px; width: 100%;">
    <colgroup>
        <col style="width: 42%;">
        <col style="width: 7%;">
        @foreach ($comparisonPeriods as $period)
            <col style="width: {{ $periodGroupWidth * 0.6 }}%;">
            <col style="width: {{ $periodGroupWidth * 0.4 }}%;">
        @endforeach
    </colgroup>
    <thead>
        <tr>
            <th style="background-color: #fff; color: #2487c8; overflow-wrap: anywhere;">Account</th>
            <th class="text-center" style="background-color: #fff; color: #2487c8; white-space: nowrap;">Notes</th>
            @foreach ($comparisonPeriods as $period)
                <th class="text-end" style="background-color: #fff; color: #2487c8; white-space: nowrap;">
                    {{ $period['label'] }}
                </th>
                <th class="text-end" style="background-color: #fff; color: #2487c8; white-space: nowrap;">%</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @unless ($hasIncomeStatementAccounts)
            <tr>
                <td colspan="{{ $columnCount }}" class="text-muted text-center">
                    No Sales, Revenue, or Expense accounts were found at Level {{ $coaLevel }}. Try another COA level.
                </td>
            </tr>
        @endunless

        @foreach (['sales', 'revenue', 'direct_cost'] as $sectionKey)
            @foreach ($incomeStatementSections[$sectionKey] as $account)
                <tr>
                    <td style="overflow-wrap: anywhere;">{{ $account['label'] }}</td>
                    <td class="text-center">{{ $account['note_number'] ?? '' }}</td>
                    @include('reports.financial-statements._income-statement-period-cells', [
                        'balances' => $account['balances'],
                        'percentages' => $account['percentage_of_trading_income'],
                        'excelExport' => $excelExport ?? false,
                    ])
                </tr>
            @endforeach
        @endforeach

        @if (
            $incomeStatementSections['sales'] !== []
            || $incomeStatementSections['revenue'] !== []
            || $incomeStatementSections['direct_cost'] !== []
        )
            <tr class="fw-bold">
                <td style="border-top: 2px solid #6c757d; overflow-wrap: anywhere;">GROSS INCOME</td>
                <td style="border-top: 2px solid #6c757d;"></td>
                @include('reports.financial-statements._income-statement-period-cells', [
                    'balances' => $incomeStatementTotals['gross_income'],
                    'percentages' => $incomeStatementPercentagesOfTradingIncome['gross_income'],
                    'excelExport' => $excelExport ?? false,
                    'cellStyle' => 'border-top: 2px solid #6c757d;',
                ])
            </tr>
        @endif

        <tr class="fw-bold" style="background-color: #e2effb; color: #5183ad;">
            <td colspan="{{ $columnCount }}">OPERATING EXPENSE</td>
        </tr>
        @foreach ($incomeStatementSections['expense'] as $account)
            <tr>
                <td style="padding-left: {{ 1 + ($account['indent'] * 1.25) }}rem; overflow-wrap: anywhere;">
                    {{ $account['label'] }}
                </td>
                <td class="text-center">{{ $account['note_number'] ?? '' }}</td>
                @include('reports.financial-statements._income-statement-period-cells', [
                    'balances' => $account['balances'],
                    'percentages' => $account['percentage_of_trading_income'],
                    'excelExport' => $excelExport ?? false,
                ])
            </tr>
        @endforeach

        @if (
            $incomeStatementSections['sales'] !== []
            || $incomeStatementSections['revenue'] !== []
            || $incomeStatementSections['direct_cost'] !== []
            || $incomeStatementSections['expense'] !== []
        )
            <tr class="fw-bold">
                <td style="border-top: 2px solid #6c757d; overflow-wrap: anywhere;">INCOME FROM OPERATIONS</td>
                <td style="border-top: 2px solid #6c757d;"></td>
                @include('reports.financial-statements._income-statement-period-cells', [
                    'balances' => $incomeStatementTotals['income_from_operations'],
                    'percentages' => $incomeStatementPercentagesOfTradingIncome['income_from_operations'],
                    'excelExport' => $excelExport ?? false,
                    'cellStyle' => 'border-top: 2px solid #6c757d;',
                ])
            </tr>
        @endif

        @foreach (['other_income' => ['title' => 'OTHER INCOME', 'total' => 'TOTAL OTHER INCOME'], 'unclassified_income' => ['title' => 'UNCLASSIFIED INCOME', 'total' => 'Total Unclassified Income']] as $sectionKey => $group)
            @if ($incomeStatementSections[$sectionKey] !== [])
                <tr class="fw-bold" style="background-color: #e2effb; color: #5183ad;">
                    <td colspan="{{ $columnCount }}">{{ $group['title'] }}</td>
                </tr>
                @foreach ($incomeStatementSections[$sectionKey] as $account)
                    <tr
                      {{-- class="{{ $account['is_main'] ? 'fw-bold' : '' }}" --}}
                      >
                        <td style="padding-left: {{ 1 + ($account['indent'] * 1.25) }}rem; overflow-wrap: anywhere;">
                            {{ $account['label'] }}
                        </td>
                        <td class="text-center">{{ $account['note_number'] ?? '' }}</td>
                        @include('reports.financial-statements._income-statement-period-cells', [
                            'balances' => $account['balances'],
                            'percentages' => $account['percentage_of_trading_income'],
                            'excelExport' => $excelExport ?? false,
                        ])
                    </tr>
                @endforeach
                <tr class="fw-bold">
                    <td style="border-top: 2px solid #6c757d; overflow-wrap: anywhere;">{{ $group['total'] }}</td>
                    <td style="border-top: 2px solid #6c757d;"></td>
                    @include('reports.financial-statements._income-statement-period-cells', [
                        'balances' => $incomeStatementTotals[$sectionKey],
                        'percentages' => $incomeStatementPercentagesOfTradingIncome[$sectionKey],
                        'excelExport' => $excelExport ?? false,
                        'cellStyle' => 'border-top: 2px solid #6c757d;',
                    ])
                </tr>
            @endif
        @endforeach

        @if (
            $incomeStatementSections['other_expense'] !== []
            || $incomeStatementSections['overhead'] !== []
            || $incomeStatementSections['depreciation'] !== []
            || $incomeStatementSections['unclassified_expenses'] !== []
        )
            <tr class="fw-bold" style="background-color: #e2effb; color: #5183ad;">
                <td colspan="{{ $columnCount }}">OTHER EXPENSES</td>
            </tr>
            @foreach (['other_expense' => 'Other Expense', 'overhead' => 'Overhead', 'depreciation' => 'Depreciation', 'unclassified_expenses' => 'Unclassified Expenses'] as $sectionKey => $title)
                @if ($incomeStatementSections[$sectionKey] !== [])
                    {{-- <tr class="">
                        <td colspan="{{ $columnCount }}">{{ $title }}</td>
                    </tr> --}}
                    @foreach ($incomeStatementSections[$sectionKey] as $account)
                        <tr
                          {{-- class="{{ $account['is_main'] ? 'fw-bold' : '' }}" --}}
                          >
                            <td style="padding-left: {{ 1 + ($account['indent'] * 1.25) }}rem; overflow-wrap: anywhere;">
                                {{ $account['label'] }}
                            </td>
                            <td class="text-center">{{ $account['note_number'] ?? '' }}</td>
                            @include('reports.financial-statements._income-statement-period-cells', [
                                'balances' => $account['balances'],
                                'percentages' => $account['percentage_of_trading_income'],
                                'excelExport' => $excelExport ?? false,
                            ])
                        </tr>
                    @endforeach
                @endif
            @endforeach
            <tr class="fw-bold">
                <td style="border-top: 2px solid #6c757d; overflow-wrap: anywhere;">Total Other Expenses</td>
                <td style="border-top: 2px solid #6c757d;"></td>
                @include('reports.financial-statements._income-statement-period-cells', [
                    'balances' => $incomeStatementTotals['other_expenses'],
                    'percentages' => $incomeStatementPercentagesOfTradingIncome['other_expenses'],
                    'excelExport' => $excelExport ?? false,
                    'cellStyle' => 'border-top: 2px solid #6c757d;',
                ])
            </tr>
        @endif

        <tr class="table-light fw-bold">
            <td style="border-top: 2px solid #212529; border-bottom: 3px double #212529; overflow-wrap: anywhere;">NET INCOME (LOSS)</td>
            <td style="border-top: 2px solid #212529; border-bottom: 3px double #212529;"></td>
            @include('reports.financial-statements._income-statement-period-cells', [
                'balances' => $incomeStatementTotals['net_income'],
                'percentages' => $incomeStatementPercentagesOfTradingIncome['net_income'],
                'excelExport' => $excelExport ?? false,
                'cellStyle' => 'border-top: 2px solid #212529; border-bottom: 3px double #212529;',
            ])
        </tr>
    </tbody>
</table>
