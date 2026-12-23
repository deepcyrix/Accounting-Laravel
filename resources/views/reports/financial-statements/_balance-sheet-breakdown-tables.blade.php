@foreach ($balanceSheetBreakdowns as $breakdown)
    @if (! $loop->first)
        <hr>
    @endif
    <h3 class="h4">Breakdown: {{ $breakdown['account'] }}</h3>
    <div class="table-responsive">
        <table class="table table-sm table-vcenter balance-sheet-breakdown-table" style="table-layout: fixed; min-width: 960px; width: 100%;">
            <colgroup>
                <col style="width: 42%;">
                <col style="width: 7%;">
                @foreach ($comparisonPeriods as $period)
                    <col style="width: {{ 51 / max(1, count($comparisonPeriods)) }}%;">
                @endforeach
            </colgroup>
            <thead>
                <tr>
                    <th style="overflow-wrap: anywhere;">Account</th>
                    <th class="text-center" style="white-space: nowrap;">Notes</th>
                    @foreach ($comparisonPeriods as $period)
                        <th class="text-end" style="white-space: nowrap;">{{ $period['label'] }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($breakdown['rows'] as $account)
                    <tr class="{{ $account['is_main'] ? 'fw-bold' : '' }}">
                        <td style="overflow-wrap: anywhere;">{{ $account['label'] }}</td>
                        <td class="text-center">{{ $account['note_number'] ?? '' }}</td>
                        @foreach ($comparisonPeriods as $periodIndex => $period)
                            @php($balance = $account['balances'][$periodIndex] ?? 0)
                            <td class="text-end" style="white-space: nowrap; {{ $balance < 0 ? 'color: #dc3545;' : '' }}">
                                {{ $excelExport ? $balance : moneyFormat($balance, true, false) }}
                            </td>
                        @endforeach
                    </tr>
                @endforeach
                <tr class="fw-bold border-top">
                    <td style="overflow-wrap: anywhere;">Total {{ $breakdown['account'] }}</td>
                    <td></td>
                    @foreach ($comparisonPeriods as $periodIndex => $period)
                        @php($balance = $breakdown['balances'][$periodIndex] ?? 0)
                        <td class="text-end" style="white-space: nowrap; {{ $balance < 0 ? 'color: #dc3545;' : '' }}">
                            {{ $excelExport ? $balance : moneyFormat($balance, true, false) }}
                        </td>
                    @endforeach
                </tr>
            </tbody>
        </table>
    </div>
@endforeach
