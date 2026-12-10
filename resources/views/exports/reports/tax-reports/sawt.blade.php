@php
    $periods = $periods ?? [];
    $periodPrefills = $periodPrefills ?? [];
    $fmt = fn($n) => number_format((float) ($n ?? 0), 2, '.', ',');
    $allRows = [];
    $grandAmount = 0.0;
    $grandWithheld = 0.0;
    foreach ($periods as $pi => $period) {
        $rows = collect(data_get($periodPrefills, $pi.'.sawt_rows', []))->values()->all();
        foreach ($rows as $row) {
            $allRows[] = $row;
            $grandAmount += (float) ($row['amount'] ?? $row['tax_base'] ?? 0);
            $grandWithheld += (float) ($row['withheld'] ?? $row['tax_withheld'] ?? 0);
        }
    }
@endphp
<table>
    <thead>
        <tr><th colspan="8">DOI_Summary Alphalist of Withholding Taxes (SAWT)</th></tr>
        <tr><th colspan="8">As of {{ isset($asOfDate) ? $asOfDate->format('M j, Y') : '' }} | Status: {{ $postingStatus ?? 'Posted' }}</th></tr>
        <tr>
            <th>QUARTER FILED</th>
            <th>MONTH</th>
            <th>TIN NUMBER</th>
            <th>REGISTERED NAME</th>
            <th>ATC CODE</th>
            <th>AMOUNT</th>
            <th>RATE</th>
            <th>WITHHELD</th>
        </tr>
    </thead>
    <tbody>
        @forelse($allRows as $row)
            <tr>
                <td>{{ $row['quarter_filed'] ?? '' }}</td>
                <td>{{ $row['month'] ?? '' }}</td>
                <td>{{ $row['tin'] ?? '' }}</td>
                <td>{{ $row['registered_name'] ?? '' }}</td>
                <td>{{ $row['atc'] ?? '' }}</td>
                <td>{{ $fmt($row['amount'] ?? $row['tax_base'] ?? 0) }}</td>
                <td>{{ $row['rate'] ?? $row['tax_rate'] ?? '' }}</td>
                <td>{{ $fmt($row['withheld'] ?? $row['tax_withheld'] ?? 0) }}</td>
            </tr>
        @empty
            <tr><td colspan="8">No withholding transactions found for the selected periods.</td></tr>
        @endforelse
        <tr>
            <td colspan="5">TOTAL</td>
            <td>{{ $fmt($grandAmount) }}</td>
            <td></td>
            <td>{{ $fmt($grandWithheld) }}</td>
        </tr>
    </tbody>
</table>
