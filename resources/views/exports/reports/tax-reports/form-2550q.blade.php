@php
    $periods = $periods ?? [];
    $periodPrefills = $periodPrefills ?? [];
    $organization = $organization ?? [];
    $fmt = function ($n) {
        return round((float) ($n ?? 0), 2);
    };

    $q = [];
    for ($i = 0; $i < 4; $i++) {
        $p = $periodPrefills[$i] ?? [];
        $vatable = (float) data_get($p, 'sales.vatable_sales', 0);
        $zero = (float) data_get($p, 'sales.zero_rated_sales', 0);
        $exempt = (float) data_get($p, 'sales.exempt_sales', 0);
        $outputTaxDue = $vatable * 0.12;

        $domestic = (float) data_get($p, 'purchases.domestic_purchases', 0);
        $servicesNr = (float) data_get($p, 'purchases.services_non_residents', 0);
        $importations = (float) data_get($p, 'purchases.importations', 0);
        $othersPurchases = 0.0;
        $domNoInput = (float) data_get($p, 'purchases.domestic_no_input', 0);
        $vatExemptImport = (float) data_get($p, 'purchases.vat_exempt_importations', 0);

        $domInputTax = $domestic * 0.12;
        $servicesNrInputTax = $servicesNr * 0.12;
        $importationsInputTax = $importations * 0.12;
        $othersInputTax = $othersPurchases * 0.12;
        $inputTaxCurrent = $domInputTax + $servicesNrInputTax + $importationsInputTax + $othersInputTax;

        $totalInputTaxPrev = 0.0;
        $totalAvailableInputTax = $totalInputTaxPrev + $inputTaxCurrent;

        $capitalGoodsDeferred = (float) data_get($p, 'purchases.capital_goods_input_tax', 0);
        $inputTaxVatExempt = 0.0;
        $vatRefundTcc = 0.0;
        $inputVatUnpaid = 0.0;
        $othersDeductions = 0.0;
        $totalDeductions = $capitalGoodsDeferred + $inputTaxVatExempt + $vatRefundTcc + $inputVatUnpaid + $othersDeductions;
        $inputVatSettled = 0.0;
        $adjustedDeductions = $totalDeductions + $inputVatSettled;
        $totalAllowable = $totalAvailableInputTax - $adjustedDeductions;
        $netVat = $outputTaxDue - $totalAllowable;

        $withheld = (float) data_get($p, 'withheld', 0);
        $advanceVat = 0.0;
        $vatPaidPrev = 0.0;
        $otherCredits = 0.0;
        $totalCredits = $withheld + $advanceVat + $vatPaidPrev + $otherCredits;
        $taxStill = $netVat - $totalCredits;

        $surcharge = 0.0;
        $interest = 0.0;
        $compromise = 0.0;
        $totalPenalties = $surcharge + $interest + $compromise;
        $totalAmountPayable = $taxStill + $totalPenalties;

        $q[$i] = [
            'vatable_sales' => $vatable,
            'zero_rated_sales' => $zero,
            'exempt_sales' => $exempt,
            'total_sales' => $vatable + $zero + $exempt,
            'output_tax_due' => $outputTaxDue,
            'output_vat_uncollected' => 0.0,
            'output_vat_recovered' => 0.0,
            'total_adjusted_output_tax' => $outputTaxDue,
            'input_tax_carried_over' => 0.0,
            'input_tax_deferred_prev' => 0.0,
            'transitional_input_tax' => 0.0,
            'presumptive_input_tax' => 0.0,
            'others_input_tax' => 0.0,
            'total_input_tax_prev' => $totalInputTaxPrev,
            'domestic_purchases' => $domestic,
            'services_non_residents' => $servicesNr,
            'importations' => $importations,
            'others_purchases' => $othersPurchases,
            'domestic_no_input' => $domNoInput,
            'vat_exempt_importations' => $vatExemptImport,
            'total_current_purchases' => $domestic + $servicesNr + $importations + $othersPurchases + $domNoInput + $vatExemptImport,
            'domestic_purchases_input_tax' => $domInputTax,
            'services_non_residents_input_tax' => $servicesNrInputTax,
            'importations_input_tax' => $importationsInputTax,
            'others_input_tax_current' => $othersInputTax,
            'input_tax_current' => $inputTaxCurrent,
            'total_available_input_tax' => $totalAvailableInputTax,
            'input_tax_capital_goods_deferred' => $capitalGoodsDeferred,
            'input_tax_vat_exempt' => $inputTaxVatExempt,
            'vat_refund_tcc' => $vatRefundTcc,
            'input_vat_unpaid_payables' => $inputVatUnpaid,
            'others_deductions' => $othersDeductions,
            'total_deductions_input_tax' => $totalDeductions,
            'input_vat_settled_unpaid' => $inputVatSettled,
            'adjusted_deductions_input_tax' => $adjustedDeductions,
            'total_allowable_input_tax' => $totalAllowable,
            'net_vat' => $netVat,
            'withheld' => $withheld,
            'advance_vat' => $advanceVat,
            'vat_paid_prev' => $vatPaidPrev,
            'other_credits' => $otherCredits,
            'total_credits' => $totalCredits,
            'tax_still' => $taxStill,
            'surcharge' => $surcharge,
            'interest' => $interest,
            'compromise' => $compromise,
            'total_penalties' => $totalPenalties,
            'total_amount_payable' => $totalAmountPayable,
        ];
    }

    $val = function ($i, $key) use ($q, $fmt) {
        $v = $fmt(data_get($q, $i.'.'.$key, 0));

        return $v == 0.0 ? '' : $v;
    };
    $label = function (int $i) use ($periods) {
        $period = $periods[$i] ?? null;
        $from = data_get($period, 'from');

        return $from ? 'Q'.$from->quarter : 'Q'.($i + 1);
    };

    $dateFrom = ! empty($periods) ? ($periods[0]['from'] ?? null) : null;
    $dateTo = ! empty($periods) ? ($periods[count($periods) - 1]['to'] ?? null) : null;
    $dateRange = ($dateFrom && $dateTo)
        ? $dateFrom->format('M j, Y').' - '.$dateTo->format('M j, Y')
        : '';
    $filterLine = 'Date range: '.$dateRange.' | Status: '.($postingStatus ?? 'Posted');
    $orgName = (string) ($organization['name'] ?? '');
@endphp
<table>
    <tbody>
        <tr><td colspan="8">{{ $orgName }}</td></tr>
        <tr><td colspan="8">BIR FORM 2550Q</td></tr>
        <tr><td colspan="8">{{ $filterLine }}</td></tr>
        <tr>
            <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
        </tr>

        <tr style="background-color:#D9D9D9;"><td colspan="8">Part I - Background Information</td></tr>
        <tr>
            <td>7</td>
            <td colspan="2">Taxpayer Identification Number (TIN)</td>
            <td colspan="5">{{ $organization['tin'] ?? '' }}</td>
        </tr>
        <tr>
            <td>8</td>
            <td colspan="2">RDO Code</td>
            <td colspan="5">{{ $organization['rdo_code'] ?? '' }}</td>
        </tr>
        <tr>
            <td>9</td>
            <td colspan="2">Taxpayer's Name</td>
            <td colspan="5">{{ $organization['name'] ?? '' }}</td>
        </tr>
        <tr>
            <td>10</td>
            <td colspan="2">Registered Address</td>
            <td colspan="5">{{ preg_replace('/<br\s*\/?>/i', ' ', $organization['address'] ?? '') }}</td>
        </tr>
        <tr>
            <td>11</td>
            <td colspan="2">Contact Number</td>
            <td colspan="5">{{ $organization['contact_number'] ?? '' }}</td>
        </tr>
        <tr>
            <td>12</td>
            <td colspan="2">Email Address</td>
            <td colspan="5">{{ $organization['email'] ?? '' }}</td>
        </tr>

        <tr>
            <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
        </tr>
        <tr style="background-color:#D9D9D9;">
            <td colspan="4">Part II - Total Tax Payable</td>
            <td>{{ $label(0) }}</td>
            <td>{{ $label(1) }}</td>
            <td>{{ $label(2) }}</td>
            <td>{{ $label(3) }}</td>
        </tr>
        <tr>
            <td>15</td>
            <td colspan="3">Net VAT Payable/(Excess Input Tax) (From Part IV, Item 61)</td>
            <td>{{ $val(0,'net_vat') }}</td><td>{{ $val(1,'net_vat') }}</td><td>{{ $val(2,'net_vat') }}</td><td>{{ $val(3,'net_vat') }}</td>
        </tr>
        <tr style="background-color:#F2F2F2;">
            <td colspan="8">Less: Tax Credits/Payments</td>
        </tr>
        <tr>
            <td>16</td>
            <td colspan="3">Creditable VAT Withheld</td>
            <td>{{ $val(0,'withheld') }}</td><td>{{ $val(1,'withheld') }}</td><td>{{ $val(2,'withheld') }}</td><td>{{ $val(3,'withheld') }}</td>
        </tr>
        <tr>
            <td>17</td>
            <td colspan="3">Advance VAT Payments</td>
            <td>{{ $val(0,'advance_vat') }}</td><td>{{ $val(1,'advance_vat') }}</td><td>{{ $val(2,'advance_vat') }}</td><td>{{ $val(3,'advance_vat') }}</td>
        </tr>
        <tr>
            <td>18</td>
            <td colspan="3">VAT paid in return previously filed, if this is an amended return</td>
            <td>{{ $val(0,'vat_paid_prev') }}</td><td>{{ $val(1,'vat_paid_prev') }}</td><td>{{ $val(2,'vat_paid_prev') }}</td><td>{{ $val(3,'vat_paid_prev') }}</td>
        </tr>
        <tr>
            <td>19</td>
            <td colspan="3">Other Credits/Payment (Specify)</td>
            <td>{{ $val(0,'other_credits') }}</td><td>{{ $val(1,'other_credits') }}</td><td>{{ $val(2,'other_credits') }}</td><td>{{ $val(3,'other_credits') }}</td>
        </tr>
        <tr style="background-color:#F2F2F2;">
            <td>20</td>
            <td colspan="3">Total Tax Credits/Payment (Sum of Items 16 to 19)</td>
            <td>{{ $val(0,'total_credits') }}</td><td>{{ $val(1,'total_credits') }}</td><td>{{ $val(2,'total_credits') }}</td><td>{{ $val(3,'total_credits') }}</td>
        </tr>
        <tr style="background-color:#F2F2F2;">
            <td>21</td>
            <td colspan="3">Tax Still Payable/(Excess Credits) (Item 15 Less Item 20)</td>
            <td>{{ $val(0,'tax_still') }}</td><td>{{ $val(1,'tax_still') }}</td><td>{{ $val(2,'tax_still') }}</td><td>{{ $val(3,'tax_still') }}</td>
        </tr>
        <tr style="background-color:#F2F2F2;">
            <td colspan="8">Add: Penalties</td>
        </tr>
        <tr>
            <td></td>
            <td>22</td>
            <td colspan="2">Surcharge</td>
            <td>{{ $val(0,'surcharge') }}</td><td>{{ $val(1,'surcharge') }}</td><td>{{ $val(2,'surcharge') }}</td><td>{{ $val(3,'surcharge') }}</td>
        </tr>
        <tr>
            <td></td>
            <td>23</td>
            <td colspan="2">Interest</td>
            <td>{{ $val(0,'interest') }}</td><td>{{ $val(1,'interest') }}</td><td>{{ $val(2,'interest') }}</td><td>{{ $val(3,'interest') }}</td>
        </tr>
        <tr>
            <td></td>
            <td>24</td>
            <td colspan="2">Compromise</td>
            <td>{{ $val(0,'compromise') }}</td><td>{{ $val(1,'compromise') }}</td><td>{{ $val(2,'compromise') }}</td><td>{{ $val(3,'compromise') }}</td>
        </tr>
        <tr style="background-color:#F2F2F2;">
            <td></td>
            <td>25</td>
            <td colspan="2">Total Penalties (Sum of Items 22 to 24)</td>
            <td>{{ $val(0,'total_penalties') }}</td><td>{{ $val(1,'total_penalties') }}</td><td>{{ $val(2,'total_penalties') }}</td><td>{{ $val(3,'total_penalties') }}</td>
        </tr>
        <tr>
            <td>26</td>
            <td colspan="3">TOTAL AMOUNT PAYABLE/(Excess Credits) (Sum of Items 21 and 25)</td>
            <td>{{ $val(0,'total_amount_payable') }}</td><td>{{ $val(1,'total_amount_payable') }}</td><td>{{ $val(2,'total_amount_payable') }}</td><td>{{ $val(3,'total_amount_payable') }}</td>
        </tr>

        <tr>
            <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
        </tr>
        <tr style="background-color:#D9D9D9;"><td colspan="8">Part IV - Details of VAT Computation</td></tr>

        <tr style="background-color:#F2F2F2;"><td colspan="8">Sales &amp; Output Tax</td></tr>
        <tr>
            <td>31A</td>
            <td colspan="3">VATable Sales</td>
            <td>{{ $val(0,'vatable_sales') }}</td><td>{{ $val(1,'vatable_sales') }}</td><td>{{ $val(2,'vatable_sales') }}</td><td>{{ $val(3,'vatable_sales') }}</td>
        </tr>
        <tr>
            <td>31B</td>
            <td colspan="3">Output Tax Due</td>
            <td>{{ $val(0,'output_tax_due') }}</td><td>{{ $val(1,'output_tax_due') }}</td><td>{{ $val(2,'output_tax_due') }}</td><td>{{ $val(3,'output_tax_due') }}</td>
        </tr>
        <tr>
            <td>32</td>
            <td colspan="3">Zero-Rated Sales</td>
            <td>{{ $val(0,'zero_rated_sales') }}</td><td>{{ $val(1,'zero_rated_sales') }}</td><td>{{ $val(2,'zero_rated_sales') }}</td><td>{{ $val(3,'zero_rated_sales') }}</td>
        </tr>
        <tr>
            <td>33</td>
            <td colspan="3">Exempt Sales</td>
            <td>{{ $val(0,'exempt_sales') }}</td><td>{{ $val(1,'exempt_sales') }}</td><td>{{ $val(2,'exempt_sales') }}</td><td>{{ $val(3,'exempt_sales') }}</td>
        </tr>
        <tr style="background-color:#F2F2F2;">
            <td>34A</td>
            <td colspan="3">Total Sales (Sum of Items 31 to 33)</td>
            <td>{{ $val(0,'total_sales') }}</td><td>{{ $val(1,'total_sales') }}</td><td>{{ $val(2,'total_sales') }}</td><td>{{ $val(3,'total_sales') }}</td>
        </tr>
        <tr style="background-color:#F2F2F2;">
            <td>34B</td>
            <td colspan="3">Output Tax Due (Item 31 x 12%)</td>
            <td>{{ $val(0,'output_tax_due') }}</td><td>{{ $val(1,'output_tax_due') }}</td><td>{{ $val(2,'output_tax_due') }}</td><td>{{ $val(3,'output_tax_due') }}</td>
        </tr>
        <tr>
            <td>35</td>
            <td colspan="3">Less: Output VAT on Uncollected Receivables</td>
            <td>{{ $val(0,'output_vat_uncollected') }}</td><td>{{ $val(1,'output_vat_uncollected') }}</td><td>{{ $val(2,'output_vat_uncollected') }}</td><td>{{ $val(3,'output_vat_uncollected') }}</td>
        </tr>
        <tr>
            <td>36</td>
            <td colspan="3">Add: Output VAT on Recovered Uncollected Receivables Previously Deducted</td>
            <td>{{ $val(0,'output_vat_recovered') }}</td><td>{{ $val(1,'output_vat_recovered') }}</td><td>{{ $val(2,'output_vat_recovered') }}</td><td>{{ $val(3,'output_vat_recovered') }}</td>
        </tr>
        <tr style="background-color:#F2F2F2;">
            <td>37</td>
            <td colspan="3">Total Adjusted Output Tax Due (Item 34B Less Item 35 Add Item 36)</td>
            <td>{{ $val(0,'total_adjusted_output_tax') }}</td><td>{{ $val(1,'total_adjusted_output_tax') }}</td><td>{{ $val(2,'total_adjusted_output_tax') }}</td><td>{{ $val(3,'total_adjusted_output_tax') }}</td>
        </tr>

        <tr style="background-color:#F2F2F2;"><td colspan="8">Less: Allowable Input Tax</td></tr>
        <tr>
            <td>38</td>
            <td colspan="3" style="padding-left: 2.25rem;">Input Tax Carried Over from Previous Quarter</td>
            <td>{{ $val(0,'input_tax_carried_over') }}</td><td>{{ $val(1,'input_tax_carried_over') }}</td><td>{{ $val(2,'input_tax_carried_over') }}</td><td>{{ $val(3,'input_tax_carried_over') }}</td>
        </tr>
        <tr>
            <td>39</td>
            <td colspan="3" style="padding-left: 2.25rem;">Input Tax Deferred on Capital Goods Exceeding 1 Million from Prev. Quarter</td>
            <td>{{ $val(0,'input_tax_deferred_prev') }}</td><td>{{ $val(1,'input_tax_deferred_prev') }}</td><td>{{ $val(2,'input_tax_deferred_prev') }}</td><td>{{ $val(3,'input_tax_deferred_prev') }}</td>
        </tr>
        <tr>
            <td>40</td>
            <td colspan="3" style="padding-left: 2.25rem;">Transitional Input Tax</td>
            <td>{{ $val(0,'transitional_input_tax') }}</td><td>{{ $val(1,'transitional_input_tax') }}</td><td>{{ $val(2,'transitional_input_tax') }}</td><td>{{ $val(3,'transitional_input_tax') }}</td>
        </tr>
        <tr>
            <td>41</td>
            <td colspan="3" style="padding-left: 2.25rem;">Presumptive Input Tax</td>
            <td>{{ $val(0,'presumptive_input_tax') }}</td><td>{{ $val(1,'presumptive_input_tax') }}</td><td>{{ $val(2,'presumptive_input_tax') }}</td><td>{{ $val(3,'presumptive_input_tax') }}</td>
        </tr>
        <tr>
            <td>42</td>
            <td colspan="3" style="padding-left: 2.25rem;">Others (Specify)</td>
            <td>{{ $val(0,'others_input_tax') }}</td><td>{{ $val(1,'others_input_tax') }}</td><td>{{ $val(2,'others_input_tax') }}</td><td>{{ $val(3,'others_input_tax') }}</td>
        </tr>
        <tr style="background-color:#F2F2F2;">
            <td>43</td>
            <td colspan="3" style="padding-left: 2.25rem;">Total (Sum of Items 38 to 42)</td>
            <td>{{ $val(0,'total_input_tax_prev') }}</td><td>{{ $val(1,'total_input_tax_prev') }}</td><td>{{ $val(2,'total_input_tax_prev') }}</td><td>{{ $val(3,'total_input_tax_prev') }}</td>
        </tr>

        <tr style="background-color:#F2F2F2;"><td colspan="8">Current Transactions - Purchases</td></tr>
        <tr>
            <td>44A</td>
            <td colspan="3" style="padding-left: 2.25rem;">Domestic Purchases</td>
            <td>{{ $val(0,'domestic_purchases') }}</td><td>{{ $val(1,'domestic_purchases') }}</td><td>{{ $val(2,'domestic_purchases') }}</td><td>{{ $val(3,'domestic_purchases') }}</td>
        </tr>
        <tr>
            <td>45A</td>
            <td colspan="3" style="padding-left: 2.25rem;">Services Rendered by Non-Residents</td>
            <td>{{ $val(0,'services_non_residents') }}</td><td>{{ $val(1,'services_non_residents') }}</td><td>{{ $val(2,'services_non_residents') }}</td><td>{{ $val(3,'services_non_residents') }}</td>
        </tr>
        <tr>
            <td>46A</td>
            <td colspan="3" style="padding-left: 2.25rem;">Importations</td>
            <td>{{ $val(0,'importations') }}</td><td>{{ $val(1,'importations') }}</td><td>{{ $val(2,'importations') }}</td><td>{{ $val(3,'importations') }}</td>
        </tr>
        <tr>
            <td>47A</td>
            <td colspan="3" style="padding-left: 2.25rem;">Others (Specify)</td>
            <td>{{ $val(0,'others_purchases') }}</td><td>{{ $val(1,'others_purchases') }}</td><td>{{ $val(2,'others_purchases') }}</td><td>{{ $val(3,'others_purchases') }}</td>
        </tr>
        <tr>
            <td>48A</td>
            <td colspan="3" style="padding-left: 2.25rem;">Domestic Purchases with No Input Tax</td>
            <td>{{ $val(0,'domestic_no_input') }}</td><td>{{ $val(1,'domestic_no_input') }}</td><td>{{ $val(2,'domestic_no_input') }}</td><td>{{ $val(3,'domestic_no_input') }}</td>
        </tr>
        <tr>
            <td>49A</td>
            <td colspan="3" style="padding-left: 2.25rem;">VAT-Exempt Importations</td>
            <td>{{ $val(0,'vat_exempt_importations') }}</td><td>{{ $val(1,'vat_exempt_importations') }}</td><td>{{ $val(2,'vat_exempt_importations') }}</td><td>{{ $val(3,'vat_exempt_importations') }}</td>
        </tr>
        <tr style="background-color:#F2F2F2;">
            <td>50A</td>
            <td colspan="3" style="padding-left: 2.25rem;">Total Current Purchases (Sum of Items 44A to 49A)</td>
            <td>{{ $val(0,'total_current_purchases') }}</td><td>{{ $val(1,'total_current_purchases') }}</td><td>{{ $val(2,'total_current_purchases') }}</td><td>{{ $val(3,'total_current_purchases') }}</td>
        </tr>

        <tr style="background-color:#F2F2F2;"><td colspan="8">Current Transactions - Input Tax</td></tr>
        <tr>
            <td>44B</td>
            <td colspan="3" style="padding-left: 2.25rem;">Domestic Purchases (Item 44A x 12%)</td>
            <td>{{ $val(0,'domestic_purchases_input_tax') }}</td><td>{{ $val(1,'domestic_purchases_input_tax') }}</td><td>{{ $val(2,'domestic_purchases_input_tax') }}</td><td>{{ $val(3,'domestic_purchases_input_tax') }}</td>
        </tr>
        <tr>
            <td>45B</td>
            <td colspan="3" style="padding-left: 2.25rem;">Services Rendered by Non-Residents (Item 45A x 12%)</td>
            <td>{{ $val(0,'services_non_residents_input_tax') }}</td><td>{{ $val(1,'services_non_residents_input_tax') }}</td><td>{{ $val(2,'services_non_residents_input_tax') }}</td><td>{{ $val(3,'services_non_residents_input_tax') }}</td>
        </tr>
        <tr>
            <td>46B</td>
            <td colspan="3" style="padding-left: 2.25rem;">Importations (Item 46A x 12%)</td>
            <td>{{ $val(0,'importations_input_tax') }}</td><td>{{ $val(1,'importations_input_tax') }}</td><td>{{ $val(2,'importations_input_tax') }}</td><td>{{ $val(3,'importations_input_tax') }}</td>
        </tr>
        <tr>
            <td>47B</td>
            <td colspan="3" style="padding-left: 2.25rem;">Others (Item 47A x 12%)</td>
            <td>{{ $val(0,'others_input_tax_current') }}</td><td>{{ $val(1,'others_input_tax_current') }}</td><td>{{ $val(2,'others_input_tax_current') }}</td><td>{{ $val(3,'others_input_tax_current') }}</td>
        </tr>
        <tr style="background-color:#F2F2F2;">
            <td>50B</td>
            <td colspan="3" style="padding-left: 2.25rem;">Input Tax (Sum of Items 44B to 47B)</td>
            <td>{{ $val(0,'input_tax_current') }}</td><td>{{ $val(1,'input_tax_current') }}</td><td>{{ $val(2,'input_tax_current') }}</td><td>{{ $val(3,'input_tax_current') }}</td>
        </tr>
        <tr style="background-color:#F2F2F2;">
            <td>51</td>
            <td colspan="3">Total Available Input Tax (Sum of Items 43 and 50B)</td>
            <td>{{ $val(0,'total_available_input_tax') }}</td><td>{{ $val(1,'total_available_input_tax') }}</td><td>{{ $val(2,'total_available_input_tax') }}</td><td>{{ $val(3,'total_available_input_tax') }}</td>
        </tr>

        <tr style="background-color:#F2F2F2;"><td colspan="8">Less: Adjustment/Deductions from Input Tax</td></tr>
        <tr>
            <td>52</td>
            <td colspan="3" style="padding-left: 2.25rem;">Input Tax on Purch./Import. of Capital Goods exceeding P1M deferred for next period</td>
            <td>{{ $val(0,'input_tax_capital_goods_deferred') }}</td><td>{{ $val(1,'input_tax_capital_goods_deferred') }}</td><td>{{ $val(2,'input_tax_capital_goods_deferred') }}</td><td>{{ $val(3,'input_tax_capital_goods_deferred') }}</td>
        </tr>
        <tr>
            <td>53</td>
            <td colspan="3" style="padding-left: 2.25rem;">Input Tax Attribute to VAT Exempt Sales</td>
            <td>{{ $val(0,'input_tax_vat_exempt') }}</td><td>{{ $val(1,'input_tax_vat_exempt') }}</td><td>{{ $val(2,'input_tax_vat_exempt') }}</td><td>{{ $val(3,'input_tax_vat_exempt') }}</td>
        </tr>
        <tr>
            <td>54</td>
            <td colspan="3" style="padding-left: 2.25rem;">VAT Refund/TCC Claimed</td>
            <td>{{ $val(0,'vat_refund_tcc') }}</td><td>{{ $val(1,'vat_refund_tcc') }}</td><td>{{ $val(2,'vat_refund_tcc') }}</td><td>{{ $val(3,'vat_refund_tcc') }}</td>
        </tr>
        <tr>
            <td>55</td>
            <td colspan="3" style="padding-left: 2.25rem;">Input VAT on Unpaid Payables</td>
            <td>{{ $val(0,'input_vat_unpaid_payables') }}</td><td>{{ $val(1,'input_vat_unpaid_payables') }}</td><td>{{ $val(2,'input_vat_unpaid_payables') }}</td><td>{{ $val(3,'input_vat_unpaid_payables') }}</td>
        </tr>
        <tr>
            <td>56</td>
            <td colspan="3" style="padding-left: 2.25rem;">Others (Specify)</td>
            <td>{{ $val(0,'others_deductions') }}</td><td>{{ $val(1,'others_deductions') }}</td><td>{{ $val(2,'others_deductions') }}</td><td>{{ $val(3,'others_deductions') }}</td>
        </tr>
        <tr style="background-color:#F2F2F2;">
            <td>57</td>
            <td colspan="3" style="padding-left: 2.25rem;">Total Deductions from Input Tax (Sum of Items 52 to 56)</td>
            <td>{{ $val(0,'total_deductions_input_tax') }}</td><td>{{ $val(1,'total_deductions_input_tax') }}</td><td>{{ $val(2,'total_deductions_input_tax') }}</td><td>{{ $val(3,'total_deductions_input_tax') }}</td>
        </tr>
        <tr>
            <td>58</td>
            <td colspan="3" style="padding-left: 2.25rem;">Add: Input VAT on Settled Unpaid Payables Previously Deducted</td>
            <td>{{ $val(0,'input_vat_settled_unpaid') }}</td><td>{{ $val(1,'input_vat_settled_unpaid') }}</td><td>{{ $val(2,'input_vat_settled_unpaid') }}</td><td>{{ $val(3,'input_vat_settled_unpaid') }}</td>
        </tr>
        <tr style="background-color:#F2F2F2;">
            <td>59</td>
            <td colspan="3" style="padding-left: 2.25rem;">Adjusted Deductions from Input Tax (Sum of Items 57 and 58)</td>
            <td>{{ $val(0,'adjusted_deductions_input_tax') }}</td><td>{{ $val(1,'adjusted_deductions_input_tax') }}</td><td>{{ $val(2,'adjusted_deductions_input_tax') }}</td><td>{{ $val(3,'adjusted_deductions_input_tax') }}</td>
        </tr>
        <tr style="background-color:#F2F2F2;">
            <td>60</td>
            <td colspan="3">Total Allowable Input Tax (Item 51 Less Item 59)</td>
            <td>{{ $val(0,'total_allowable_input_tax') }}</td><td>{{ $val(1,'total_allowable_input_tax') }}</td><td>{{ $val(2,'total_allowable_input_tax') }}</td><td>{{ $val(3,'total_allowable_input_tax') }}</td>
        </tr>
        <tr style="background-color:#F2F2F2;">
            <td>61</td>
            <td colspan="3">Net VAT Payable/(Excess Input Tax) (Item 37 Less Item 60)</td>
            <td>{{ $val(0,'net_vat') }}</td><td>{{ $val(1,'net_vat') }}</td><td>{{ $val(2,'net_vat') }}</td><td>{{ $val(3,'net_vat') }}</td>
        </tr>
    </tbody>
</table>
