@php
    $periods = $periods ?? [];
    $periodPrefills = $periodPrefills ?? [];
    $fmt = function ($n) {
        $value = round((float) ($n ?? 0), 2);

        return $value == 0.0 ? '' : $value;
    };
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
    <tbody>
        <tr><td colspan="8">{{ $organization['name'] ?? '' }}</td></tr>
        <tr><td colspan="8">Alphalist of Withholding Taxes (SAWT)</td></tr>
        <tr><td colspan="8">As of {{ isset($asOfDate) ? $asOfDate->format('M j, Y') : '' }} | Status: {{ $postingStatus ?? 'Posted' }}</td></tr>
        <tr><td colspan="8"></td></tr>
        <tr>
            <td>QUARTER FILED</td>
            <td>MONTH</td>
            <td>TIN</td>
            <td>REGISTERED NAME</td>
            <td>ATC CODE</td>
            <td>AMOUNT</td>
            <td>RATE</td>
            <td>WITHHELD</td>
        </tr>
        @forelse($allRows as $row)
        @php
            $month = $row['month'] ?? '';
            $month = $month !== '' ? \Illuminate\Support\Str::title(substr((string) $month, 0, 3)) : '';
        @endphp
        <tr>
            <td>{{ $row['quarter_filed'] ?? '' }}</td>
            <td>{{ $month }}</td>
            <td>{{ $row['tin'] ?? '' }}</td>
            <td>{{ $row['registered_name'] ?? '' }}</td>
            <td>{{ $row['atc'] ?? '' }}</td>
            <td>{{ $fmt($row['amount'] ?? 0) }}</td>
            <td>{{ $row['rate'] ?? '' }}</td>
            <td>{{ $fmt($row['withheld'] ?? 0) }}</td>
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
