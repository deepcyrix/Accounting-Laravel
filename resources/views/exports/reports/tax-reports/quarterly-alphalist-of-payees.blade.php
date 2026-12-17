@php
    $periods = $periods ?? [];
    $periodPrefills = $periodPrefills ?? [];
    $organization = $organization ?? [];
    $fmt = function ($n) {
        $value = round((float) ($n ?? 0), 2);

        return $value == 0.0 ? '' : $value;
    };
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
    $dateFrom = $asOfDate?->copy()->startOfYear();
    $dateTo = !empty($periods) ? ($periods[count($periods) - 1]['to'] ?? null) : null;
    $dateRange = ($dateFrom && $dateTo)
        ? $dateFrom->format('M j, Y').' - '.$dateTo->format('M j, Y')
        : '';
    $filterLine = 'Date range: '.$dateRange.' | Status: '.($postingStatus ?? 'Posted');
@endphp
<table>
    <tbody>
        <tr><td colspan="11">{{ $organization['name'] ?? '' }}</td></tr>
        <tr><td colspan="11">Quarterly Alphalist of Payees (QAP)</td></tr>
        <tr><td colspan="11">{{ $filterLine }}</td></tr>
        <tr><td colspan="11"></td></tr>
        <tr>
            <td>MONTHS</td>
            <td>ATC CODE</td>
            <td>DESCRIPTION</td>
            <td>TIN</td>
            <td>CORPORATION</td>
            <td>LAST NAME</td>
            <td>FIRST NAME</td>
            <td>MIDDLE NAME</td>
            <td>TOTAL TAX BASE</td>
            <td>TAX RATE</td>
            <td>TOTAL TAX DUE</td>
        </tr>
        @forelse($allRows as $row)
        <tr>
            <td>{{ $row['months'] ?? '' }}</td>
            <td>{{ $row['atc'] ?? '' }}</td>
            <td>{{ $row['description'] ?? '' }}</td>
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
