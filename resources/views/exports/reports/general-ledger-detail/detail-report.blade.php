<table>
    <thead>
        <tr>
            <th colspan="{{ $months->count() + 7 }}">{{ $organization->name }}</th>
        </tr>
        <tr>
            <th colspan="{{ $months->count() + 7 }}">General Ledger Detail</th>
        </tr>
        <tr>
            <th colspan="{{ $months->count() + 7 }}">
                {{ $startDate->format('M d, Y') }} - {{ $endDate->format('M d, Y') }}
            </th>
        </tr>
        <tr>
            <th colspan="6"></th>
            <th colspan="{{ $months->count() }}">MONTH</th>
            <th></th>
        </tr>
        <tr>
            <th>GL NAME</th>
            <th>NAME</th>
            <th>PROJECT</th>
            <th>REMARKS</th>
            <th>JE ID</th>
            <th>DOC LINK</th>
            @foreach ($months as $month)
                <th>{{ $month }}</th>
            @endforeach
            <th>Grand Total</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($ledgerGroups as $group)
            @foreach ($group['details'] as $detail)
                <tr>
                    <td>{{ $group['accountName'] }}</td>
                    <td>{{ $detail['name'] }}</td>
                    <td>{{ $detail['project'] }}</td>
                    <td>{{ $detail['remarks'] }}</td>
                    <td>{{ $detail['journalEntryCode'] }}</td>
                    <td>{{ $detail['documentLink'] }}</td>
                    @foreach ($months as $month)
                        <td>
                            @if ($detail['month'] === $month && round($detail['amount'], 2) !== 0.0)
                                {{ $detail['amount'] }}
                            @endif
                        </td>
                    @endforeach
                    <td>{{ round($detail['amount'], 2) !== 0.0 ? $detail['amount'] : '' }}</td>
                </tr>
            @endforeach
            <tr>
                <td>{{ $group['accountName'] }} Total</td>
                <td colspan="5"></td>
                @foreach ($months as $month)
                    <td>
                        {{ round($group['monthlyTotals'][$month], 2) !== 0.0 ? $group['monthlyTotals'][$month] : '' }}
                    </td>
                @endforeach
                <td>{{ round($group['total'], 2) !== 0.0 ? $group['total'] : '' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="{{ $months->count() + 7 }}">No ledger details found for this period.</td>
            </tr>
        @endforelse
        <tr>
            <td>Grand Total</td>
            <td colspan="5"></td>
            @foreach ($months as $month)
                <td>{{ round($grandTotals[$month], 2) !== 0.0 ? $grandTotals[$month] : '' }}</td>
            @endforeach
            <td>{{ round($grandTotal, 2) !== 0.0 ? $grandTotal : '' }}</td>
        </tr>
    </tbody>
</table>
