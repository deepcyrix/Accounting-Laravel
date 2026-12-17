@php
    $display = function ($value) {
        if (is_numeric($value)) {
            $number = (float) $value;

            return $number == 0.0 ? '' : $value;
        }

        return $value ?? '';
    };
@endphp
<table>
    <tbody>
        <tr><td colspan="17">{{ $organization['name'] ?? '' }}</td></tr>
        <tr><td colspan="17">Summary of Purchases (SLP)</td></tr>
        <tr><td colspan="17">Date range: {{ $dateRange }} | Status: {{ $postingStatus }}</td></tr>
        <tr><td colspan="17"></td></tr>
        <tr>
            <td>Taxable Month</td>
            <td>Sequence No</td>
            <td>TIN</td>
            <td>Company Name</td>
            <td>Last Name</td>
            <td>First Name</td>
            <td>Middle Name</td>
            <td>Address</td>
            <td>Total Purchase (net of VAT)</td>
            <td>Gross Taxable Purchase</td>
            <td>Exempt Purchase</td>
            <td>Zero Rated Purchase</td>
            <td>Purchase of Service</td>
            <td>Purchase of Capital Goods</td>
            <td>Purchase of Other than Capital Goods</td>
            <td>Input Tax</td>
            <td>Tax Rate</td>
        </tr>
        @foreach($rows as $row)
        @php
            $taxableMonth = $row['taxable_month'] ?? '';
            $formattedMonth = '';
            if ($taxableMonth !== '') {
                try {
                    $year = isset($asOfDate) ? \Illuminate\Support\Carbon::parse($asOfDate)->year : now()->year;
                    $formattedMonth = \Illuminate\Support\Carbon::parse($taxableMonth.' '.$year)->endOfMonth()->format('m/d/Y');
                } catch (\Throwable $e) {
                    $formattedMonth = $taxableMonth;
                }
            }
        @endphp
        <tr>
            <td>{{ $formattedMonth }}</td>
            <td>{{ $display($row['sequence_no'] ?? '') }}</td>
            <td>{{ $display($row['tin'] ?? '') }}</td>
            <td>{{ $display($row['company_name'] ?? '') }}</td>
            <td>{{ $display($row['last_name'] ?? '') }}</td>
            <td>{{ $display($row['first_name'] ?? '') }}</td>
            <td>{{ $display($row['middle_name'] ?? '') }}</td>
            <td>{{ $display($row['address'] ?? '') }}</td>
            <td>{{ $display($row['total_purchase'] ?? 0) }}</td>
            <td>{{ $display($row['gross_taxable_purchase'] ?? 0) }}</td>
            <td>{{ $display($row['exempt_purchase'] ?? 0) }}</td>
            <td>{{ $display($row['zero_rated_purchase'] ?? 0) }}</td>
            <td>{{ $display($row['purchase_of_service'] ?? 0) }}</td>
            <td>{{ $display($row['purchase_of_capital_goods'] ?? 0) }}</td>
            <td>{{ $display($row['purchase_of_other_capital_goods'] ?? 0) }}</td>
            <td>{{ $display($row['input_tax'] ?? 0) }}</td>
            <td>{{ $display($row['tax_rate'] ?? 0) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
