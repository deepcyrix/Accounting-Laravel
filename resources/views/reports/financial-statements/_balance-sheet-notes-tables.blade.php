@foreach ($balanceSheetNotes as $note)
    @if (! $loop->first)
        <hr>
    @endif
    <h3 class="h4">Note {{ $note['number'] }}: {{ $note['label'] }}</h3>
    <div class="table-responsive">
        @php($periodColumnWidth = 51 / max(1, count($comparisonPeriods)))
        <table class="table table-sm table-vcenter balance-sheet-note-table" style="table-layout: fixed; min-width: 960px; width: 100%;">
            <colgroup>
                <col style="width: 42%;">
                <col style="width: 7%;">
                @foreach ($comparisonPeriods as $period)
                    <col style="width: {{ $periodColumnWidth }}%;">
                @endforeach
            </colgroup>
            <thead>
                <tr>
                    <th style="background-color: #fff; color: #2487c8; overflow-wrap: anywhere;">Account</th>
                    @if ($excelExport)
                        <th style="background-color: #fff; color: #2487c8; white-space: nowrap;">Notes</th>
                    @else
                        <th style="background-color: #fff; color: #2487c8; white-space: nowrap;" class="text-center"></th>
                    @endif
                    @foreach ($comparisonPeriods as $period)
                        <th class="text-end" style="background-color: #fff; color: #2487c8; white-space: nowrap;">
                            {{ $period['label'] }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($note['rows'] as $account)
                    <tr class="{{ $account['is_main'] ? 'fw-bold' : '' }}">
                        <td style="padding-left: {{ 1 + ($account['indent'] * 1.25) }}rem; overflow-wrap: anywhere;">
                            {{ $account['label'] }}
                        </td>
                        <td></td>
                        @foreach ($comparisonPeriods as $periodIndex => $period)
                            @php($balance = $account['balances'][$periodIndex] ?? 0)
                            <td class="text-end" style="white-space: nowrap; {{ $balance < 0 ? 'color: #dc3545;' : '' }}">
                                {{ $excelExport ? $balance : moneyFormat($balance, false, false) }}
                            </td>
                        @endforeach
                    </tr>
                @endforeach
                <tr class="fw-bold">
                    <td style="border-top: 2px solid #212529; border-bottom: 3px double #212529; overflow-wrap: anywhere;">Total {{ $note['label'] }}</td>
                    <td style="border-top: 2px solid #212529; border-bottom: 3px double #212529;"></td>
                    @foreach ($comparisonPeriods as $periodIndex => $period)
                        @php($balance = $note['balances'][$periodIndex] ?? 0)
                        <td class="text-end" style="border-top: 2px solid #212529; border-bottom: 3px double #212529; white-space: nowrap;{{ $balance < 0 ? ' color: #dc3545;' : '' }}">
                            {{ $excelExport ? $balance : moneyFormat($balance, false, false) }}
                        </td>
                    @endforeach
                </tr>
            </tbody>
        </table>
    </div>
@endforeach
