@foreach ($incomeStatementNotes as $note)
    @if (! $loop->first && ! ($excelExport ?? false))
        <hr>
    @endif
    <h3 class="h4">Note {{ $note['number'] }}: {{ $note['label'] }}</h3>
    <div class="table-responsive">
        @php($periodGroupWidth = 51 / max(1, count($comparisonPeriods)))
        <table class="table table-sm table-vcenter income-statement-note-table" style="table-layout: fixed; min-width: 1200px; width: 100%;">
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
                    @if ($excelExport ?? false)
                        <th class="text-center" style="background-color: #fff; color: #2487c8; white-space: nowrap;">Notes</th>
                    @else
                        <th class="text-center" style="background-color: #fff; color: #2487c8; white-space: nowrap;"></th>
                    @endif
                    @foreach ($comparisonPeriods as $period)
                        <th class="text-end" style="background-color: #fff; color: #2487c8; white-space: nowrap;">{{ $period['label'] }}</th>
                        <th class="text-end" style="background-color: #fff; color: #2487c8; white-space: nowrap;">%</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($note['rows'] as $account)
                    <tr class="{{ $account['is_main'] ? 'fw-bold' : '' }}">
                        <td style="overflow-wrap: anywhere;">
                            {{ $account['label'] }}
                        </td>
                        <td></td>
                        @include('reports.financial-statements._income-statement-period-cells', [
                            'balances' => $account['balances'],
                            'percentages' => $account['percentage_of_note_total'],
                            'excelExport' => $excelExport ?? false,
                        ])
                    </tr>
                @endforeach
                <tr class="fw-bold">
                    <td style="border-top: 2px solid #212529; border-bottom: 3px double #212529; overflow-wrap: anywhere;">Total {{ $note['label'] }}</td>
                    <td style="border-top: 2px solid #212529; border-bottom: 3px double #212529;"></td>
                    @include('reports.financial-statements._income-statement-period-cells', [
                        'balances' => $note['balances'],
                        'percentages' => $note['percentage_of_note_total'],
                        'excelExport' => $excelExport ?? false,
                        'cellStyle' => 'border-top: 2px solid #212529; border-bottom: 3px double #212529;',
                    ])
                </tr>
            </tbody>
        </table>
    </div>
@endforeach
