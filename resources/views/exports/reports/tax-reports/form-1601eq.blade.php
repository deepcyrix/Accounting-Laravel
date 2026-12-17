@php
    $periods = $periods ?? [];
    $periodPrefills = $periodPrefills ?? [];
    $organization = $organization ?? [];
    $fmt = function ($n) {
        $value = round((float) ($n ?? 0), 2);

        return $value == 0.0 ? '' : $value;
    };

    $compiledAtcRows = [];
    foreach ($periods as $pi => $period) {
        foreach (data_get($periodPrefills, $pi.'.atc_rows', []) as $row) {
            $atcCode = trim((string) ($row['atc'] ?? ''));
            $key = $atcCode !== '' ? $atcCode : '__blank_'.$pi.'_'.count($compiledAtcRows);

            if (! isset($compiledAtcRows[$key])) {
                $compiledAtcRows[$key] = [
                    'atc' => $atcCode,
                    'description' => $row['description'] ?? '',
                    'tax_rate' => $row['tax_rate'] ?? '',
                    'tax_base_by_period' => array_fill(0, max(1, count($periods)), 0.0),
                    'tax_withheld_by_period' => array_fill(0, max(1, count($periods)), 0.0),
                ];
            }

            $compiledAtcRows[$key]['tax_base_by_period'][$pi] = ($compiledAtcRows[$key]['tax_base_by_period'][$pi] ?? 0) + (float) ($row['tax_base'] ?? 0);
            $compiledAtcRows[$key]['tax_withheld_by_period'][$pi] = ($compiledAtcRows[$key]['tax_withheld_by_period'][$pi] ?? 0) + (float) ($row['tax_withheld'] ?? 0);

            if (($compiledAtcRows[$key]['description'] ?? '') === '' && ! empty($row['description'])) {
                $compiledAtcRows[$key]['description'] = $row['description'];
            }
            if (($compiledAtcRows[$key]['tax_rate'] ?? '') === '' && ! empty($row['tax_rate'])) {
                $compiledAtcRows[$key]['tax_rate'] = $row['tax_rate'];
            }
        }
    }

    $compiledAtcRows = array_values($compiledAtcRows);
    usort($compiledAtcRows, function ($a, $b) {
        $aAtc = trim((string) ($a['atc'] ?? ''));
        $bAtc = trim((string) ($b['atc'] ?? ''));
        if ($aAtc === $bAtc) return 0;
        if ($aAtc === '') return 1;
        if ($bAtc === '') return -1;
        return strcmp($aAtc, $bAtc);
    });

    $minRows = 6;
    for ($i = count($compiledAtcRows); $i < $minRows; $i++) {
        $compiledAtcRows[] = [
            'atc' => '',
            'description' => '',
            'tax_rate' => '',
            'tax_base_by_period' => array_fill(0, max(1, count($periods)), 0.0),
            'tax_withheld_by_period' => array_fill(0, max(1, count($periods)), 0.0),
        ];
    }

    $dateFrom = !empty($periods) ? ($periods[0]['from'] ?? null) : null;
    $dateTo = !empty($periods) ? ($periods[count($periods) - 1]['to'] ?? null) : null;
    $dateRange = ($dateFrom && $dateTo)
        ? $dateFrom->format('M j, Y').' - '.$dateTo->format('M j, Y')
        : '';
    $filterLine = 'Date range: '.$dateRange.' | Status: '.($postingStatus ?? 'Posted');

    $colspan = 4 + (2 * max(1, count($periods)));
@endphp
<table>
    <tbody>
        <tr><td colspan="13">{{ $organization['name'] ?? '' }}</td></tr>
        <tr><td colspan="13">BIR FORM 1601-EQ</td></tr>
        <tr><td colspan="13">{{ $filterLine }}</td></tr>
        <tr>
            <td></td><td></td><td></td><td></td><td></td><td></td><td></td>
            <td></td><td></td><td></td><td></td><td></td><td></td>
        </tr>

        <tr style="background-color:#D9D9D9;"><td colspan="13">Part I - Background Information</td></tr>
        <tr>
            <td>6</td>
            <td colspan="2">Taxpayer Identification Number (TIN)</td>
            <td>{{ $organization['tin'] ?? '' }}</td>
        </tr>
        <tr>
            <td>7</td>
            <td colspan="2">RDO Code</td>
            <td>{{ $organization['rdo_code'] ?? '' }}</td>
        </tr>
        <tr>
            <td>8</td>
            <td colspan="2">Taxpayer's Name</td>
            <td>{{ $organization['name'] ?? '' }}</td>
        </tr>
        <tr>
            <td>9</td>
            <td colspan="2">Registered Address</td>
            <td>{{ preg_replace('/<br\s*\/?>/i', ' ', $organization['address'] ?? '') }}</td>
        </tr>
        <tr>
            <td>10</td>
            <td colspan="2">Contact Number(Landline/Cellphone No.)</td>
            <td>{{ $organization['contact_number'] ?? '' }}</td>
        </tr>
        <tr>
            <td>11</td>
            <td colspan="2">Category of Withholding Agent</td>
            <td>Private</td>
        </tr>
        <tr>
            <td>12</td>
            <td colspan="2">Email Address</td>
            <td>{{ $organization['email'] ?? '' }}</td>
        </tr>
        <tr>
            <td></td><td></td><td></td><td></td><td></td><td></td><td></td>
            <td></td><td></td><td></td><td></td><td></td><td></td>
        </tr>

        <tr style="background-color:#D9D9D9;"><td colspan="13">Part II - Computation of Tax</td></tr>
        <tr>
            <td></td>
            <td colspan="2">ATC</td>
            <td>Nature of Income Payment</td>
            <td>Tax Rate</td>
            @foreach($periods as $period)
                <td colspan="2">{{ $period['label'] }}</td>
            @endforeach
        </tr>
        <tr>
            <td></td>
            <td colspan="2"></td>
            <td></td>
            <td></td>
            @foreach($periods as $period)
                <td>Tax Base</td>
                <td>Tax Withheld</td>
            @endforeach
        </tr>

        @foreach($compiledAtcRows as $index => $row)
            @php $lineNo = 13 + $index; @endphp
            <tr>
                <td>{{ $lineNo }}</td>
                <td colspan="2">{{ $row['atc'] ?? '' }}</td>
                <td>{{ $row['description'] ?? '' }}</td>
                <td>{{ $row['tax_rate'] ?? '' }}</td>
                @foreach($periods as $pi => $period)
                    <td>{{ $fmt(data_get($row, 'tax_base_by_period.'.$pi, 0)) }}</td>
                    <td>{{ $fmt(data_get($row, 'tax_withheld_by_period.'.$pi, 0)) }}</td>
                @endforeach
            </tr>
        @endforeach

        <tr>
            <td>19</td>
            <td colspan="2">Total Taxes Withheld for the Quarter</td>
            <td></td>
            <td></td>
            @foreach($periods as $pi => $period)
                <td></td>
                <td>{{ $fmt(data_get($periodPrefills, $pi.'.totals.total_taxes_withheld', 0)) }}</td>
            @endforeach
        </tr>

        <tr style="background-color:#F2F2F2;"><td colspan="13">20. Less: Remittances Made</td></tr>

        <tr>
            <td></td>
            <td>20</td>
            <td>1st Month of the Quarter</td>
            <td></td>
            <td></td>
            @foreach($periods as $pi => $period)
                <td></td>
                <td>{{ $fmt(data_get($periodPrefills, $pi.'.totals.remittance_1st_month', 0)) }}</td>
            @endforeach
        </tr>
        <tr>
            <td></td>
            <td>21</td>
            <td>2nd Month of the Quarter</td>
            <td></td>
            <td></td>
            @foreach($periods as $pi => $period)
                <td></td>
                <td>{{ $fmt(data_get($periodPrefills, $pi.'.totals.remittance_2nd_month', 0)) }}</td>
            @endforeach
        </tr>
        <tr>
            <td></td>
            <td>22</td>
            <td>Tax Remitted in Return Previously Filed, if this is an Amended Return</td>
            <td></td>
            <td></td>
            @foreach($periods as $pi => $period)
                <td></td>
                <td>{{ $fmt(data_get($periodPrefills, $pi.'.totals.tax_remitted_previously', 0)) }}</td>
            @endforeach
        </tr>
        <tr>
            <td></td>
            <td>23</td>
            <td>Over-remittance from Previous Quarter of the Same Taxable Year</td>
            <td></td>
            <td></td>
            @foreach($periods as $pi => $period)
                <td></td>
                <td>{{ $fmt(data_get($periodPrefills, $pi.'.totals.over_remittance_previous_quarter', 0)) }}</td>
            @endforeach
        </tr>
        <tr>
            <td></td>
            <td>24</td>
            <td>Other Payments Made (Specify)</td>
            <td></td>
            <td></td>
            @foreach($periods as $pi => $period)
                <td></td>
                <td>{{ $fmt(data_get($periodPrefills, $pi.'.totals.other_payments_made', 0)) }}</td>
            @endforeach
        </tr>

        <tr>
            <td>25</td>
            <td colspan="2">Total Remittances Made (Sum of Items 20 to 24)</td>
            <td></td>
            <td></td>
            @foreach($periods as $pi => $period)
                <td></td>
                <td>{{ $fmt(data_get($periodPrefills, $pi.'.totals.total_remittances_made', 0)) }}</td>
            @endforeach
        </tr>
        <tr>
            <td>26</td>
            <td colspan="2">Tax Still Due/(Over-remittance) (Item 19 Less Item 25)</td>
            <td></td>
            <td></td>
            @foreach($periods as $pi => $period)
                <td></td>
                <td>{{ $fmt(data_get($periodPrefills, $pi.'.totals.tax_still_due', 0)) }}</td>
            @endforeach
        </tr>

        <tr style="background-color:#F2F2F2;"><td colspan="13">Add: Penalties</td></tr>
        <tr>
            <td></td>
            <td>27</td>
            <td>Surcharge</td>
            <td></td>
            <td></td>
            @foreach($periods as $pi => $period)
                <td></td>
                <td>{{ $fmt(data_get($periodPrefills, $pi.'.totals.surcharge', 0)) }}</td>
            @endforeach
        </tr>
        <tr>
            <td></td>
            <td>28</td>
            <td>Interest</td>
            <td></td>
            <td></td>
            @foreach($periods as $pi => $period)
                <td></td>
                <td>{{ $fmt(data_get($periodPrefills, $pi.'.totals.interest', 0)) }}</td>
            @endforeach
        </tr>
        <tr>
            <td></td>
            <td>29</td>
            <td>Compromise</td>
            <td></td>
            <td></td>
            @foreach($periods as $pi => $period)
                <td></td>
                <td>{{ $fmt(data_get($periodPrefills, $pi.'.totals.compromise', 0)) }}</td>
            @endforeach
        </tr>
        <tr>
            <td></td>
            <td>30</td>
            <td>Total Penalties (Sum of Items 27 to 29)</td>
            <td></td>
            <td></td>
            @foreach($periods as $pi => $period)
                <td></td>
                <td>{{ $fmt(data_get($periodPrefills, $pi.'.totals.total_penalties', 0)) }}</td>
            @endforeach
        </tr>
        <tr>
            <td>31</td>
            <td colspan="2">TOTAL AMOUNT STILL DUE/(Over-remittance) (Sum of Items 26 and 30)</td>
            <td></td>
            <td></td>
            @foreach($periods as $pi => $period)
                <td></td>
                <td>{{ $fmt(data_get($periodPrefills, $pi.'.totals.total_amount_still_due', 0)) }}</td>
            @endforeach
        </tr>
    </tbody>
</table>
