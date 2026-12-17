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
        <tr><td colspan="14">{{ $organization['name'] ?? '' }}</td></tr>
        <tr><td colspan="14">Summary of Sales (SLS)</td></tr>
        <tr><td colspan="14">Date range: {{ $dateRange }} | Status: {{ $postingStatus }}</td></tr>
        <tr><td colspan="14"></td></tr>
        <tr>
            <td>Taxable Month</td>
            <td>Sequence No</td>
            <td>TIN</td>
            <td>Company Name</td>
            <td>Last Name</td>
            <td>First Name</td>
            <td>Middle Name</td>
            <td>Address</td>
            <td>Gross Sales (net of VAT)</td>
            <td>Taxable Sales</td>
            <td>Exempt Sales</td>
            <td>Zero Rated</td>
            <td>Output Tax</td>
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
            <td>{{ $display($row['gross_sales'] ?? 0) }}</td>
            <td>{{ $display($row['taxable_sales'] ?? 0) }}</td>
            <td>{{ $display($row['exempt_sales'] ?? 0) }}</td>
            <td>{{ $display($row['zero_rated_sales'] ?? 0) }}</td>
            <td>{{ $display($row['output_tax'] ?? 0) }}</td>
            <td>{{ $display($row['tax_rate'] ?? 0) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
