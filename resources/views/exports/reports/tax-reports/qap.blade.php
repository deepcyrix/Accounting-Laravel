@php
    $periods = $periods ?? [];
    $periodPrefills = $periodPrefills ?? [];
    $fmt = fn($n) => number_format((float) ($n ?? 0), 2, '.', ',');
    $allRows = [];
    $grandTaxBase = 0.0;
    $grandTaxWithheld = 0.0;
    foreach ($periods as $pi => $period) {
        $rows = collect(data_get($periodPrefills, $pi.'.qap_rows', []))->values()->all();
        foreach ($rows as $row) {
            $allRows[] = $row;
            $grandTaxBase += (float) ($row['tax_base'] ?? 0);
            $grandTaxWithheld += (float) ($row['tax_withheld'] ?? 0);
        }
    }
@endphp
<table>
    <thead>
        <tr><th colspan="11">DOI_Quarterly Alphalist of Payees (QAP)</th></tr>
        <tr><th colspan="11">As of {{ isset($asOfDate) ? $asOfDate->format('M j, Y') : '' }} | Status: {{ $postingStatus ?? 'Posted' }}</th></tr>
        <tr>
            <th>MONTHS</th>
            <th>ATC CODE</th>
            <th>DETAILS</th>
            <th>TIN NUMBER</th>
            <th>CORPORATION</th>
            <th>LAST NAME</th>
            <th>FIRST NAME</th>
            <th>MIDDLE NAME</th>
            <th>TOTAL TAX BASE</th>
            <th>TAX RATE</th>
            <th>TOTAL TAX DUE</th>
        </tr>
    </thead>
    <tbody>
        @forelse($allRows as $row)
            <tr>
                <td>{{ $row['month'] ?? '' }}</td>
                <td>{{ $row['atc'] ?? '' }}</td>
                <td>{{ $row['details'] ?? $row['nature_of_income_payment'] ?? '' }}</td>
                <td>{{ $row['tin'] ?? '' }}</td>
                <td>{{ $row['corporation'] ?? '' }}</td>
                <td>{{ $row['last_name'] ?? '' }}</td>
                <td>{{ $row['first_name'] ?? '' }}</td>
                <td>{{ $row['middle_name'] ?? '' }}</td>
                <td>{{ $fmt($row['tax_base'] ?? 0) }}</td>
                <td>{{ $row['tax_rate'] ?? '' }}</td>
                <td>{{ $fmt($row['tax_withheld'] ?? 0) }}</td>
            </tr>
        @empty
            <tr><td colspan="11">No withholding transactions found for the selected periods.</td></tr>
        @endforelse
        <tr>
            <td colspan="8">TOTAL</td>
            <td>{{ $fmt($grandTaxBase) }}</td>
            <td></td>
            <td>{{ $fmt($grandTaxWithheld) }}</td>
        </tr>
    </tbody>
</table>
