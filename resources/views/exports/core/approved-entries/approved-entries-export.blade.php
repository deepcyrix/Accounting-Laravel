<table>
    <thead>
        <tr>
            <th>Approval ID</th>
            <th>Module</th>
            <th>Module Code</th>
            <th>Amount</th>
            <th>Approval Date</th>
            <th>Approved By</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($records as $record)
        <tr>
            <td>{{ $record->code }}</td>
            <td>{{ $record->module }}</td>
            <td>{{ $record->module_code }}</td>
            <td>{{ number_format($record->amount, 2) }}</td>
            <td>{{ $record->approved_date }}</td>
            <td>{{ $record->approved_by }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="6">No approved entries found for the selected criteria.</td>
        </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3">Total Records: {{ $records->count() }}</td>
            <td>{{ number_format($records->sum('amount'), 2) }}</td>
            <td colspan="2"></td>
        </tr>
        <tr>
            <td colspan="6">
                Report Filters - Module: {{ $selectedModule ?? 'All' }} | Date Range: {{ $dateRange }}
            </td>
        </tr>
    </tfoot>
</table>
