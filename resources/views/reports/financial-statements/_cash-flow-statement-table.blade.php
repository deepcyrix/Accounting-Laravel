@php($comparisonColumnCount = 1 + count($comparisonPeriods) + count($cashFlowComparisonPeriods))
@php($amountColumnWidth = 65 / max(1, count($comparisonPeriods) + count($cashFlowComparisonPeriods)))
<table class="table table-sm table-vcenter card-table" style="table-layout: fixed; min-width: 1400px; width: 100%;">
    <colgroup>
        <col style="width: 35%;">
        @foreach ($comparisonPeriods as $period)
            <col style="width: {{ $amountColumnWidth }}%;">
        @endforeach
        @foreach ($cashFlowComparisonPeriods as $period)
            <col style="width: {{ $amountColumnWidth }}%;">
        @endforeach
    </colgroup>
    <thead>
        <tr>
            <th style="overflow-wrap: anywhere;">Account</th>
            @foreach ($comparisonPeriods as $period)
                <th class="text-end" style="white-space: nowrap;">{{ $period['label'] }}</th>
            @endforeach
            @foreach ($cashFlowComparisonPeriods as $period)
                <th class="text-end" style="white-space: nowrap;">{{ $period['label'] }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @unless ($hasCashFlowAccounts)
            <tr>
                <td colspan="{{ $comparisonColumnCount }}" class="text-muted text-center">
                    No Asset, Liability, or Equity accounts were found at Level {{ $coaLevel }}. Try another COA level.
                </td>
            </tr>
        @endunless

        @foreach (['assets' => 'ASSETS', 'liabilities' => 'LIABILITIES', 'equity' => 'EQUITY'] as $sectionKey => $sectionTitle)
            <tr class="fw-bold" style="background-color: #e2effb; color: #5183ad;">
                <td colspan="{{ $comparisonColumnCount }}">{{ $sectionTitle }}</td>
            </tr>

            @php($pendingMainAccount = null)
            @foreach ($cashFlowSections[$sectionKey] as $account)
                @if ($account['is_main'])
                    @if ($pendingMainAccount !== null)
                        @include('reports.financial-statements._cash-flow-comparison-total-row', [
                            'label' => 'Total '.$pendingMainAccount['label'],
                            'balances' => $pendingMainAccount['balances'],
                            'changes' => $pendingMainAccount['changes'],
                        ])
                    @endif

                    @php($pendingMainAccount = $account)
                    <tr class="fw-bold">
                        <td style="padding-left: 1rem; overflow-wrap: anywhere;">{{ $account['label'] }}</td>
                        @foreach ($comparisonPeriods as $period)
                            <td></td>
                        @endforeach
                        @foreach ($cashFlowComparisonPeriods as $period)
                            <td></td>
                        @endforeach
                    </tr>
                @else
                    <tr>
                        <td style="padding-left: {{ 1 + ($account['indent'] * 1.25) }}rem; overflow-wrap: anywhere;">
                            {{ $account['label'] }}
                        </td>
                        @include('reports.financial-statements._cash-flow-comparison-cells', [
                            'balances' => $account['balances'],
                            'changes' => $account['changes'],
                        ])
                    </tr>
                @endif
            @endforeach

            @if ($pendingMainAccount !== null)
                @include('reports.financial-statements._cash-flow-comparison-total-row', [
                    'label' => 'Total '.$pendingMainAccount['label'],
                    'balances' => $pendingMainAccount['balances'],
                    'changes' => $pendingMainAccount['changes'],
                ])
            @endif

            <tr class="fw-bold">
                <td style="border-top: 2px solid #6c757d; overflow-wrap: anywhere;">
                    Total {{ $sectionKey === 'equity' ? 'Equity' : ucfirst($sectionKey) }}
                </td>
                @include('reports.financial-statements._cash-flow-comparison-cells', [
                    'balances' => $cashFlowSectionTotals[$sectionKey]['balances'],
                    'changes' => $cashFlowSectionTotals[$sectionKey]['changes'],
                    'cellStyle' => 'border-top: 2px solid #6c757d;',
                ])
            </tr>
        @endforeach

        <tr class="table-light fw-bold">
            <td style="border-top: 2px solid #212529; border-bottom: 3px double #212529; overflow-wrap: anywhere;">
                Total Liabilities and Equity
            </td>
            @include('reports.financial-statements._cash-flow-comparison-cells', [
                'balances' => $cashFlowTotals['liabilities_and_equity']['balances'],
                'changes' => $cashFlowTotals['liabilities_and_equity']['changes'],
                'cellStyle' => 'border-top: 2px solid #212529; border-bottom: 3px double #212529;',
            ])
        </tr>
    </tbody>
</table>
