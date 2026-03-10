<table>
    <thead>
        <tr>
            <th>Review ID</th>
            <th>Module</th>
            <th>Module Code</th>
            <th>Amount</th>
            <th>Review Date</th>
            <th>Reviewed By</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($records as $record)
        <tr>
            <td>{{ $record->code }}</td>
            <td>{{ $record->module }}</td>
            <td>{{ $record->module_code }}</td>
            <td>{{ number_format($record->amount, 2) }}</td>
            <td>{{ $record->review_date }}</td>
            <td>{{ $record->reviewed_by }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="6">No reviewed entries found for the selected criteria.</td>
        </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3"><strong>Total Records: {{ $records->count() }}</strong></td>
            <td><strong>{{ number_format($totalAmount, 2) }}</strong></td>
            <td colspan="2"></td>
        </tr>
        <tr>
            <td colspan="6">
                <em>Report Filters - Module: {{ $selectedModule ? class_basename($selectedModule) : 'All' }} | Date Range: {{ $dateRange }}</em>
            </td>
        </tr>
        <tr>
            <td colspan="6">
                <em>Generated on: {{ $export_date }}</em>
            </td>
        </tr>
    </tfoot>
</table>
