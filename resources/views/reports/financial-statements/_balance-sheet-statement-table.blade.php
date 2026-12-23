<table class="table table-sm table-vcenter card-table balance-sheet-table" style="table-layout: fixed; min-width: 960px; width: 100%;">
    <colgroup>
        <col style="width: 42%;">
        <col style="width: 7%;">
        @foreach ($comparisonPeriods as $period)
            <col style="width: {{ 51 / max(1, count($comparisonPeriods)) }}%;">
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
            @endforeach
        </tr>
    </thead>
    <tbody>
        @unless ($hasBalanceSheetAccounts)
            <tr>
                <td colspan="{{ 2 + count($comparisonPeriods) }}" class="text-muted text-center">
                    No Asset, Liability, or Equity accounts were found at Level {{ $coaLevel }}. Try another COA level.
                </td>
            </tr>
        @endunless

        @foreach (['assets' => 'ASSETS', 'liabilities' => 'LIABILITIES', 'equity' => 'EQUITY'] as $sectionKey => $sectionTitle)
            <tr class="fw-bold" style="background-color: #e2effb; color: #5183ad;">
                <td colspan="{{ 2 + count($comparisonPeriods) }}">{{ $sectionTitle }}</td>
            </tr>

            @php($pendingMainAccount = null)
            @forelse ($balanceSheetSections[$sectionKey] as $account)
                @if ($account['is_main'])
                    @if ($pendingMainAccount !== null)
                        @include('reports.financial-statements._balance-sheet-account-total-row', [
                            'account' => $pendingMainAccount,
                        ])
                    @endif

                    @php($pendingMainAccount = $account)
                    <tr class="fw-bold">
                        <td style="padding-left: {{ 1 + ($account['indent'] * 1.25) }}rem; overflow-wrap: anywhere;">
                            {{ $account['label'] }}
                        </td>
                        <td class="text-center">{{ $account['note_number'] ?? '' }}</td>
                        @foreach ($comparisonPeriods as $period)
                            <td></td>
                        @endforeach
                    </tr>
                @else
                    <tr>
                        <td style="padding-left: {{ 1 + ($account['indent'] * 1.25) }}rem; overflow-wrap: anywhere;">
                            {{ $account['label'] }}
                        </td>
                        <td class="text-center">{{ $account['note_number'] ?? '' }}</td>
                        @foreach ($comparisonPeriods as $periodIndex => $period)
                            @php($balance = $account['balances'][$periodIndex] ?? 0)
                            <td class="text-end" style="white-space: nowrap; {{ $balance < 0 ? 'color: #dc3545;' : '' }}">
                                {{ $excelExport ? $balance : moneyFormat($balance, false, false) }}
                            </td>
                        @endforeach
                    </tr>
                @endif
            @empty
                @if ($hasBalanceSheetAccounts)
                    <tr>
                        <td colspan="{{ 2 + count($comparisonPeriods) }}" class="text-muted">
                            No accounts found at Level {{ $coaLevel }} under this section.
                        </td>
                    </tr>
                @endif
            @endforelse

            @if ($pendingMainAccount !== null)
                @include('reports.financial-statements._balance-sheet-account-total-row', [
                    'account' => $pendingMainAccount,
                ])
            @endif

            @if ($sectionKey === 'assets')
                <tr class="fw-bold">
                    <td style="border-top: 1px solid #212529; border-bottom: 3px double #212529; overflow-wrap: anywhere;">Total Assets</td>
                    <td style="border-top: 1px solid #212529; border-bottom: 3px double #212529;"></td>
                    @foreach ($comparisonPeriods as $periodIndex => $period)
                        @php($balance = $balanceSheetTotals['assets'][$periodIndex] ?? 0)
                        <td class="text-end" style="border-top: 1px solid #212529; border-bottom: 3px double #212529; white-space: nowrap;{{ $balance < 0 ? ' color: #dc3545;' : '' }}">
                            {{ $excelExport ? $balance : moneyFormat($balance, false, false) }}
                        </td>
                    @endforeach
                </tr>
            @else
                <tr class="fw-bold">
                    <td style="border-bottom: 1px solid #212529; overflow-wrap: anywhere;">Total {{ ucfirst($sectionKey) }}</td>
                    <td style="border-bottom: 1px solid #212529;"></td>
                    @foreach ($comparisonPeriods as $periodIndex => $period)
                        @php($balance = $balanceSheetSectionTotals[$sectionKey][$periodIndex] ?? 0)
                        <td class="text-end" style="border-bottom: 1px solid #212529; white-space: nowrap;{{ $balance < 0 ? ' color: #dc3545;' : '' }}">
                            {{ $excelExport ? $balance : moneyFormat($balance, false, false) }}
                        </td>
                    @endforeach
                </tr>
            @endif
        @endforeach

        <tr class="table-light fw-bold">
            <td style="border-top: 2px solid #212529; border-bottom: 3px double #212529; overflow-wrap: anywhere;">TOTAL LIABILITIES AND EQUITY</td>
            <td style="border-top: 2px solid #212529; border-bottom: 3px double #212529;"></td>
            @foreach ($comparisonPeriods as $periodIndex => $period)
                @php($balance = $balanceSheetTotals['liabilities_and_equity'][$periodIndex] ?? 0)
                <td class="text-end" style="border-top: 2px solid #212529; border-bottom: 3px double #212529; white-space: nowrap;{{ $balance < 0 ? ' color: #dc3545;' : '' }}">
                    {{ $excelExport ? $balance : moneyFormat($balance, false, false) }}
                </td>
            @endforeach
        </tr>
    </tbody>
</table>
