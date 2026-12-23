<table>
    <tr>
        <th colspan="{{ 2 + (2 * count($comparisonPeriods)) }}">Statement of Profit or Loss</th>
    </tr>
    <tr>
        <td colspan="{{ 2 + (2 * count($comparisonPeriods)) }}">{{ $organization->name }}</td>
    </tr>
    <tr>
        <td colspan="{{ 2 + (2 * count($comparisonPeriods)) }}">
            For the period {{ $startDate->format('F j, Y') }} to {{ $reportDate->format('F j, Y') }}
        </td>
    </tr>
    <tr>
        <td colspan="{{ 2 + (2 * count($comparisonPeriods)) }}">COA Level {{ $coaLevel }}</td>
    </tr>
</table>

@include('reports.financial-statements._income-statement-statement-table', ['excelExport' => true])

@if ($incomeStatementNotes !== [])
    <table>
        <tr>
            <th colspan="{{ 2 + (2 * count($comparisonPeriods)) }}">Notes to Financial Statements</th>
        </tr>
    </table>
    @include('reports.financial-statements._income-statement-notes-tables', ['excelExport' => true])
@endif
