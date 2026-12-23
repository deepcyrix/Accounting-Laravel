<table>
    <tr>
        <th colspan="{{ 2 + count($comparisonPeriods) }}">Statement of Financial Position</th>
    </tr>
    <tr>
        <td colspan="{{ 2 + count($comparisonPeriods) }}">{{ $organization->name }}</td>
    </tr>
    <tr>
        <td colspan="{{ 2 + count($comparisonPeriods) }}">As of {{ $reportDate->format('F j, Y') }} ({{ $periodDescription }})</td>
    </tr>
    <tr>
        <td colspan="{{ 2 + count($comparisonPeriods) }}">COA Level {{ $coaLevel }}</td>
    </tr>
    @if (! $isBalanceSheetBalanced)
        <tr>
            <th colspan="{{ 2 + count($comparisonPeriods) }}">
                Out of balance for the following period(s):
            </th>
        </tr>
        @foreach ($comparisonPeriods as $periodIndex => $period)
            @php($variance = $balanceSheetVariances[$periodIndex] ?? 0.0)
            @if ($variance !== 0.0)
                <tr>
                    <td colspan="{{ 2 + count($comparisonPeriods) }}">
                        {{ $period['label'] }}
                    </td>
                </tr>
            @endif
        @endforeach
    @endif
</table>

@include('reports.financial-statements._balance-sheet-statement-table', ['excelExport' => true])

@if ($balanceSheetNotes !== [])
    <table>
        <tr>
            <th colspan="{{ 2 + count($comparisonPeriods) }}">Notes to Financial Statements</th>
        </tr>
    </table>
    @include('reports.financial-statements._balance-sheet-notes-tables', ['excelExport' => true])
@endif
