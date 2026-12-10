@php
    $quarters = $quarters ?? [];
    $periodPrefills = $periodPrefills ?? [];
    $organization = $organization ?? [];
    $fmt = function ($n, $decimals = 2) {
        return round((float) ($n ?? 0), $decimals);
    };
    $pct = function ($n) {
        $n = (float) ($n ?? 0);
        $text = rtrim(rtrim(number_format($n, 2, '.', ''), '0'), '.');
        return $text.'%';
    };

    $q = [];
    for ($i = 0; $i < 4; $i++) {
        $p = $periodPrefills[$i] ?? [];
        $s2 = data_get($p, 'schedule2', []);
        $s2q = data_get($p, 'schedule2_q', []);
        $s3 = data_get($p, 'schedule3', []);
        $s4 = data_get($p, 'schedule4', []);
        $d = data_get($p, 'derived', []);

        $normalRate = 25;
        $rcit = (float) data_get($s2, 'taxable_income', 0) * ($normalRate / 100);
        $mcit = (float) data_get($s3, 'mcit', 0);
        $taxDueRegular = (float) data_get($d, 'tax_due_regular', 0);
        $taxDueSpecial = (float) data_get($d, 'tax_due_special', 0);
        $aggregate = (float) data_get($d, 'aggregate_tax_due', 0);
        $credits = (float) data_get($d, 'total_credits', 0);
        $netTax = $aggregate - $credits;

        $q[$i] = [
            's2' => $s2,
            's2q' => $s2q,
            's3' => $s3,
            's4' => $s4,
            'item_14' => $taxDueRegular,
            'item_15' => 0,
            'item_16' => $taxDueRegular,
            'item_17' => $taxDueSpecial,
            'item_18' => $aggregate,
            'item_19' => $credits,
            'item_20' => $netTax,
            'item_21' => 0,
            'item_22' => 0,
            'item_23' => 0,
            'item_24' => 0,
            'item_26' => $netTax,
            's2_prev_quarters_taxable' => (float) data_get($s2, 'taxable_income', 0) - (float) data_get($s2q, 'taxable_income', 0),
            's2_rate' => $normalRate,
            's2_rcit' => $rcit,
            's2_mcit' => $mcit,
        ];
    }

    $val = fn($i, $key) => $fmt(data_get($q, $i.'.'.$key, 0));
    $valRaw = fn($i, $key) => data_get($q, $i.'.'.$key, 0);
@endphp
@php
    $dateFrom = !empty($quarters) ? collect($quarters)->first()['from'] ?? null : null;
    $dateTo = !empty($quarters) ? collect($quarters)->last()['to'] ?? null : null;
    $dateRange = ($dateFrom && $dateTo)
        ? $dateFrom->format('M j, Y').' - '.$dateTo->format('M j, Y')
        : '';
    $filterLine = 'Date range: '.$dateRange.' | Status: '.($postingStatus ?? 'Posted');
@endphp
<table>
    <tbody>
        <tr><td colspan="8">INCOME TAX RETURN</td></tr>
        <tr><td colspan="8">BIR FORM 1702Q</td></tr>
        <tr><td colspan="8">{{ $filterLine }}</td></tr>
        <tr><td colspan="8"></td></tr>
        <tr><td colspan="8"></td></tr>

        <tr style="background-color:#2471A3;color:#FFFFFF;font-weight:bold;"><td colspan="8">Part I - Background Information</td></tr>
        <tr>
            <td>6</td>
            <td colspan="3">Taxpayer Identification Number (TIN)</td>
            <td colspan="4">{{ $organization['tin'] ?? '' }}</td>
        </tr>
        <tr>
            <td>7</td>
            <td colspan="3">RDO Code</td>
            <td colspan="4">{{ $organization['rdo_code'] ?? '' }}</td>
        </tr>
        <tr>
            <td>8</td>
            <td colspan="3">Taxpayer's Name</td>
            <td colspan="4">{{ $organization['name'] ?? '' }}</td>
        </tr>
        <tr>
            <td>9</td>
            <td colspan="3">Registered Address</td>
            <td colspan="4">{{ preg_replace('/<br\s*\/?>/i', ' ', $organization['address'] ?? '') }}</td>
        </tr>
        <tr>
            <td>10</td>
            <td colspan="3">Contact Number(Landline/Cellphone No.)</td>
            <td colspan="4">{{ $organization['contact_number'] ?? '' }}</td>
        </tr>
        <tr>
            <td>11</td>
            <td colspan="3">Email Address</td>
            <td colspan="4">{{ $organization['email'] ?? '' }}</td>
        </tr>
        <tr>
            <td>12</td>
            <td colspan="3">Method of Deduction</td>
            <td colspan="4">Itemized Deduction</td>
        </tr>

        <tr><td colspan="8"></td></tr>
        <tr style="background-color:#2471A3;color:#FFFFFF;font-weight:bold;">
            <td colspan="4">PART II-Total Tax Payable</td>
            @for($i = 0; $i < 4; $i++)
                <td>{{ data_get($quarters, $i.'.label', 'Q'.($i + 1)) }}</td>
            @endfor
        </tr>
        <tr style="background-color:#D4E6F1;">
            <td>14</td>
            <td colspan="3">Income Tax Due - Regular/Normal Rate</td>
            <td>{{ $val(0,'item_14') }}</td><td>{{ $val(1,'item_14') }}</td><td>{{ $val(2,'item_14') }}</td><td>{{ $val(3,'item_14') }}</td>
        </tr>
        <tr>
            <td>15</td>
            <td colspan="3">Less: Unexpired Excess of Prior year's MCIT over RCIT</td>
            <td>{{ $val(0,'item_15') }}</td><td>{{ $val(1,'item_15') }}</td><td>{{ $val(2,'item_15') }}</td><td>{{ $val(3,'item_15') }}</td>
        </tr>
        <tr style="background-color:#D4E6F1;">
            <td>16</td>
            <td colspan="3">Income Tax Still Due - RCIT (Item 14 Less Item 15)</td>
            <td>{{ $val(0,'item_16') }}</td><td>{{ $val(1,'item_16') }}</td><td>{{ $val(2,'item_16') }}</td><td>{{ $val(3,'item_16') }}</td>
        </tr>
        <tr style="background-color:#D4E6F1;">
            <td>17</td>
            <td colspan="3">Add: Income Tax Due - Special Rate</td>
            <td>{{ $val(0,'item_17') }}</td><td>{{ $val(1,'item_17') }}</td><td>{{ $val(2,'item_17') }}</td><td>{{ $val(3,'item_17') }}</td>
        </tr>
        <tr style="background-color:#D4E6F1;">
            <td>18</td>
            <td colspan="3">Aggregate Income Tax Due (Sum of Items 16 and 17)</td>
            <td>{{ $val(0,'item_18') }}</td><td>{{ $val(1,'item_18') }}</td><td>{{ $val(2,'item_18') }}</td><td>{{ $val(3,'item_18') }}</td>
        </tr>
        <tr style="background-color:#D4E6F1;">
            <td>19</td>
            <td colspan="3">Less: Total Tax Credits/Payments (From Part IV - Schedule 4, Item 7)</td>
            <td>{{ $val(0,'item_19') }}</td><td>{{ $val(1,'item_19') }}</td><td>{{ $val(2,'item_19') }}</td><td>{{ $val(3,'item_19') }}</td>
        </tr>
        <tr style="background-color:#D4E6F1;">
            <td>20</td>
            <td colspan="3">Net Tax Payable / (Overpayment) (Item 18 Less Item 19)</td>
            <td>{{ $val(0,'item_20') }}</td><td>{{ $val(1,'item_20') }}</td><td>{{ $val(2,'item_20') }}</td><td>{{ $val(3,'item_20') }}</td>
        </tr>
        <tr>
            <td></td>
            <td colspan="3">Add: Penalties</td>
            <td></td><td></td><td></td><td></td>
        </tr>
        <tr>
            <td></td>
            <td>21</td>
            <td colspan="2">Surcharge</td>
            <td>{{ $val(0,'item_21') }}</td><td>{{ $val(1,'item_21') }}</td><td>{{ $val(2,'item_21') }}</td><td>{{ $val(3,'item_21') }}</td>
        </tr>
        <tr>
            <td></td>
            <td>22</td>
            <td colspan="2">Interest</td>
            <td>{{ $val(0,'item_22') }}</td><td>{{ $val(1,'item_22') }}</td><td>{{ $val(2,'item_22') }}</td><td>{{ $val(3,'item_22') }}</td>
        </tr>
        <tr>
            <td></td>
            <td>23</td>
            <td colspan="2">Compromise</td>
            <td>{{ $val(0,'item_23') }}</td><td>{{ $val(1,'item_23') }}</td><td>{{ $val(2,'item_23') }}</td><td>{{ $val(3,'item_23') }}</td>
        </tr>
        <tr>
            <td></td>
            <td>24</td>
            <td colspan="2">Total Penalties</td>
            <td>{{ $val(0,'item_24') }}</td><td>{{ $val(1,'item_24') }}</td><td>{{ $val(2,'item_24') }}</td><td>{{ $val(3,'item_24') }}</td>
        </tr>
        <tr style="background-color:#D4E6F1;">
            <td>25</td>
            <td colspan="3">TOTAL AMOUNT PAYABLE / (Overpayment) (Sum of Items 20 and 24)</td>
            <td>{{ $val(0,'item_26') }}</td><td>{{ $val(1,'item_26') }}</td><td>{{ $val(2,'item_26') }}</td><td>{{ $val(3,'item_26') }}</td>
        </tr>

        <tr><td colspan="8"></td></tr>
        <tr style="background-color:#2471A3;color:#FFFFFF;font-weight:bold;"><td colspan="8">Part IV - Schedules</td></tr>

        <tr style="background-color:#5499C7;color:#FFFFFF;font-weight:bold;"><td colspan="8">Schedule 2 Declaration This Quarter [Regular / Normal Rate]</td></tr>
        @foreach([
            ['1','Sales/Revenues/Receipts/Fees','s2.sales'],
            ['2','Less: Cost of Sales/Services','s2.cost'],
            ['3','Gross Income from Operation (Item 1 less Item 2)','s2.gross_income'],
            ['4','Add : Non-Operating and Other Taxable Income','s2.other_income'],
            ['5','Total Gross Income (Sum of Items 3 and 4)','s2.total_gross_income'],
            ['6','Less : Deductions','s2.deductions'],
            ['7','Taxable Income This Quarter (Item 5 less Item 6)','s2q.taxable_income'],
        ] as $row)
        @php $isGrey = in_array($row[0], ['5'], true); @endphp
        <tr @if($isGrey) style="background-color:#D4E6F1;" @endif>
            <td>{{ $row[0] }}</td>
            <td colspan="3">{{ $row[1] }}</td>
            @for($i=0;$i<4;$i++)
                <td>{{ $fmt(data_get($q[$i], $row[2], 0)) }}</td>
            @endfor
        </tr>
        @endforeach
        <tr>
            <td>8</td><td colspan="3">Add : Taxable Income from Previous Quarter(s)</td>
            @for($i=0;$i<4;$i++)<td>{{ $fmt($q[$i]['s2_prev_quarters_taxable']) }}</td>@endfor
        </tr>
        <tr>
            <td>9</td><td colspan="3">Total Taxable Income to Date (Sum of Items 7 and 8)</td>
            @for($i=0;$i<4;$i++)<td>{{ $fmt(data_get($q[$i], 's2.taxable_income', 0)) }}</td>@endfor
        </tr>
        <tr>
            <td>10</td><td colspan="3">Applicable Income Tax Rate [except minimum corporate income (MCIT) rate]</td>
            @for($i=0;$i<4;$i++)<td>{{ $pct($q[$i]['s2_rate']) }}</td>@endfor
        </tr>
        <tr style="background-color:#D4E6F1;">
            <td>11</td><td colspan="3">Income Tax Due Other than MCIT (Item 9 x Item 10)</td>
            @for($i=0;$i<4;$i++)<td>{{ $fmt($q[$i]['s2_rcit']) }}</td>@endfor
        </tr>
        <tr style="background-color:#D4E6F1;">
            <td>12</td><td colspan="3">Minimum Corporate Income Tax (MCIT) ( From Schedule 3 Item 6)</td>
            @for($i=0;$i<4;$i++)<td>{{ $fmt($q[$i]['s2_mcit']) }}</td>@endfor
        </tr>
        <tr style="background-color:#D4E6F1;">
            <td>13</td><td colspan="3">Income Tax Due (RCIT in Item 11 or MCIT in Item 12 whichever is higher)</td>
            @for($i=0;$i<4;$i++)<td>{{ $val($i,'item_14') }}</td>@endfor
        </tr>

        <tr style="background-color:#5499C7;color:#FFFFFF;font-weight:bold;"><td colspan="8">Schedule 3 - Computation of Minimum Corporate Income (MCIT) Tax for the Quarter/s</td></tr>
        <tr>
            <td>1</td><td colspan="3">Gross Income Regular/Normal Rate - 1st Quarter</td>
            @for($i=0;$i<4;$i++)<td>{{ $fmt(data_get($q[$i], 's3.q1', 0)) }}</td>@endfor
        </tr>
        <tr>
            <td>2</td><td colspan="3">Gross Income Regular/Normal Rate - 2nd Quarter</td>
            @for($i=0;$i<4;$i++)<td>{{ $fmt(data_get($q[$i], 's3.q2', 0)) }}</td>@endfor
        </tr>
        <tr>
            <td>3</td><td colspan="3">Gross Income Regular/Normal Rate - 3rd Quarter</td>
            @for($i=0;$i<4;$i++)<td>{{ $fmt(data_get($q[$i], 's3.q3', 0)) }}</td>@endfor
        </tr>
        <tr style="background-color:#D4E6F1;">
            <td>4</td><td colspan="3">Total Gross Income (Sum of Items 1 to 3)</td>
            @for($i=0;$i<4;$i++)<td>{{ $fmt(data_get($q[$i], 's3.total_gross_income', 0)) }}</td>@endfor
        </tr>
        <tr>
            <td>5</td><td colspan="3">MCIT Rate</td>
            @for($i=0;$i<4;$i++)<td>2%</td>@endfor
        </tr>
        <tr style="background-color:#D4E6F1;">
            <td>6</td><td colspan="3">Minimum Corporate Income Tax (To Schedule 2 Item 12)</td>
            @for($i=0;$i<4;$i++)<td>{{ $fmt(data_get($q[$i], 's3.mcit', 0)) }}</td>@endfor
        </tr>

        <tr style="background-color:#5499C7;color:#FFFFFF;font-weight:bold;"><td colspan="8">Schedule 4 - Tax Credits/Payments (attach additional sheet/s, if necessary)</td></tr>
        <tr>
            <td>1</td><td colspan="3">Prior Year's Excess Credits</td>
            @for($i=0;$i<4;$i++)<td>{{ $fmt(data_get($q[$i], 's4.prior_year_excess', 0)) }}</td>@endfor
        </tr>
        <tr>
            <td>2</td><td colspan="3">Tax payment/s for the previous quarter/s of the same taxable year other than MCIT</td>
            @for($i=0;$i<4;$i++)<td>{{ $fmt(data_get($q[$i], 's4.prior_quarter_tax_paid', 0)) }}</td>@endfor
        </tr>
        <tr>
            <td>3</td><td colspan="3">MCIT payment/s for the previous quarter/s of the same taxable year</td>
            @for($i=0;$i<4;$i++)<td>{{ $fmt(data_get($q[$i], 's4.prior_quarter_mcit_paid', 0)) }}</td>@endfor
        </tr>
        <tr>
            <td>4</td><td colspan="3">Creditable Tax Withheld for the previous quarter/s</td>
            @for($i=0;$i<4;$i++)<td>{{ $fmt(data_get($q[$i], 's4.prior_quarters_withheld', 0)) }}</td>@endfor
        </tr>
        <tr>
            <td>5</td><td colspan="3">Creditable Tax Withheld per BIR Form No. 2307 for this quarter</td>
            @for($i=0;$i<4;$i++)<td>{{ $fmt(data_get($q[$i], 's4.this_quarter_withheld', 0)) }}</td>@endfor
        </tr>
        <tr>
            <td>6</td><td colspan="3">Tax paid in return previously filed if this is an amended return</td>
            @for($i=0;$i<4;$i++)<td>{{ $fmt(data_get($q[$i], 's4.tax_paid_amended', 0)) }}</td>@endfor
        </tr>
        <tr>
            <td></td><td colspan="3">Other Tax Credits/Payments (specify below)</td>
            @for($i=0;$i<4;$i++)<td></td>@endfor
        </tr>
        <tr>
            <td></td><td colspan="3">a.</td>
            @for($i=0;$i<4;$i++)<td>{{ $fmt(data_get($q[$i], 's4.other_a', 0)) }}</td>@endfor
        </tr>
        <tr>
            <td></td><td colspan="3">b.</td>
            @for($i=0;$i<4;$i++)<td>{{ $fmt(data_get($q[$i], 's4.other_b', 0)) }}</td>@endfor
        </tr>
        <tr style="background-color:#D4E6F1;">
            <td>7</td><td colspan="3">Total Tax Credits/Payments (Sum of Items 1 to 6b) (To Part II Item 19)</td>
            @for($i=0;$i<4;$i++)<td>{{ $fmt(data_get($q[$i], 's4.total_credits', 0)) }}</td>@endfor
        </tr>
    </tbody>
</table>
