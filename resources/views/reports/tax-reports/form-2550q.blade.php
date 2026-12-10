@extends('_layouts.portal')

@section('title', 'Form 2550Q')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
@include('reports.aging-report.ar-layout')
<style>
    .tax-table th,
    .tax-table td {
        vertical-align: middle;
        padding: 6px 8px;
        font-size: 0.85rem;
        border: 1px solid #dee2e6;
    }
    .tax-table thead th {
        background: #f1f5f9;
        font-weight: 700;
        text-align: center;
        white-space: nowrap;
    }
    .tax-table thead th.label-col {
        text-align: left;
        width: 45%;
    }
    .tax-table td.label-cell { width: 45%; }
    .tax-table td.value-cell {
        min-width: 140px;
        text-align: right;
        white-space: nowrap;
    }
    .tax-table .computed-value {
        display: block;
        text-align: right;
        font-variant-numeric: tabular-nums;
    }
    .tax-table tr.lvl3 td { background-color: #D4E6F1; }
    .tax-table tr.lvl3 td.label-cell { font-weight: 600; }
    .tax-table tr.section-head td { font-weight: 700; background: #f8fafc; }
</style>
@endsection

@section('header-actions')
<div class="col-auto ms-auto">
    <div class="btn-list">
        @php
            $hasFilters = request()->filled('year') || request()->filled('as_of_date') || request()->filled('posting_status');
        @endphp
        <div class="dropdown">
            <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
                <i class="ti ti-file-export me-2 icon"></i> Export
            </button>
            <div class="dropdown-menu dropdown-menu-end">
                <a class="dropdown-item" href="{{ route('portal.tax-reports.form-2550q.generatePdf', request()->all()) }}" target="_blank">
                    <i class="ti ti-file-type-pdf icon me-2"></i> PDF
                </a>
                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modal-tax-export">
                    <i class="ti ti-file-type-xls icon me-2"></i> Excel
                </a>
            </div>
        </div>
        <a class="btn {{ $hasFilters ? 'btn-primary' : 'btn-outline-primary' }}"
           data-bs-toggle="offcanvas"
           href="#filtercanvas"
           role="button"
           aria-controls="filtercanvas">
            <i class="ti ti-filter icon mx-0"></i>
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="container-fluid">
    <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
        @include('_partials.error-alert')
        @include('_partials.warning-alert')
        @include('_partials.danger-alert')
        @include('_partials.info-alert')
    </div>

    @php
        $periods = $periods ?? [];
        $periodPrefills = $periodPrefills ?? [];
        $fmt = fn($n) => number_format((float)($n ?? 0), 2, '.', '');
        $val = function($pi, $key) use ($periodPrefills, $fmt) {
            return $fmt(data_get($periodPrefills, $pi.'.'.$key, 0));
        };
    @endphp

    {{-- ==================== PART II – TOTAL TAX PAYABLE ==================== --}}
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header" style="background-color:#2471A3;color:#FFFFFF;">
                    <h3 class="card-title" style="color:#FFFFFF;">Part II – Total Tax Payable</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive table-scroll">
                        <table class="table card-table table-vcenter text-nowrap datatable table-bordered mb-0 tax-table">
                            <thead>
                                <tr>
                                    <th class="dtheader label-col">Field</th>
                                    @foreach($periods as $period)
                                        <th class="dtheader text-end">{{ $period['label'] }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="lvl3">
                                    <td class="label-cell">15. Net VAT Payable/(Excess Input Tax) <small class="text-muted">(From Part IV, Item 61)</small></td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value fw-bold" id="net_vat_payable_p{{ $pi }}" data-field="net_vat_payable" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>

                                <tr class="section-head">
                                    <td colspan="{{ 1 + count($periods) }}">Less: Tax Credits/Payments</td>
                                </tr>
                                <tr>
                                    <td class="label-cell ps-4">16. Creditable VAT Withheld</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="creditable_vat_withheld_p{{ $pi }}" data-field="creditable_vat_withheld" data-period="{{ $pi }}">{{ $val($pi,'withheld') }}</span></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="label-cell ps-4">17. Advance VAT Payments</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="advance_vat_payments_p{{ $pi }}" data-field="advance_vat_payments" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="label-cell ps-4">18. VAT paid in return previously filed, if this is an amended return</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="vat_paid_previously_p{{ $pi }}" data-field="vat_paid_previously" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="label-cell ps-4">19. Other Credits/Payment (Specify)</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="other_credits_payment_p{{ $pi }}" data-field="other_credits_payment" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr class="lvl3">
                                    <td class="label-cell ps-4">20. Total Tax Credits/Payment <small class="text-muted">(Sum of Items 16 to 19)</small></td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value fw-bold" id="total_tax_credits_p{{ $pi }}" data-field="total_tax_credits" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr class="lvl3">
                                    <td class="label-cell">21. Tax Still Payable/(Excess Credits) <small class="text-muted">(Item 15 Less Item 20)</small></td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value fw-bold" id="tax_still_payable_p{{ $pi }}" data-field="tax_still_payable" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>

                                <tr class="section-head">
                                    <td colspan="{{ 1 + count($periods) }}">Add: Penalties</td>
                                </tr>
                                <tr>
                                    <td class="label-cell ps-4">22. Surcharge</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="surcharge_p{{ $pi }}" data-field="surcharge" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="label-cell ps-4">23. Interest</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="interest_p{{ $pi }}" data-field="interest" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="label-cell ps-4">24. Compromise</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="compromise_p{{ $pi }}" data-field="compromise" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr class="lvl3">
                                    <td class="label-cell ps-4">25. Total Penalties <small class="text-muted">(Sum of Items 22 to 24)</small></td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value fw-bold" id="total_penalties_p{{ $pi }}" data-field="total_penalties" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr class="lvl3">
                                    <td class="label-cell">26. TOTAL AMOUNT PAYABLE/(Excess Credits) <small class="text-muted">(Sum of Items 21 and 25)</small></td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value fw-bold" id="total_amount_payable_p{{ $pi }}" data-field="total_amount_payable" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== PART IV – DETAILS OF VAT COMPUTATION ==================== --}}
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header" style="background-color:#2471A3;color:#FFFFFF;">
                    <h3 class="card-title" style="color:#FFFFFF;">Part IV – Details of VAT Computation</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive table-scroll">
                        <table class="table card-table table-vcenter text-nowrap datatable table-bordered mb-0 tax-table">
                            <thead>
                                <tr>
                                    <th class="dtheader label-col">Field</th>
                                    @foreach($periods as $period)
                                        <th class="dtheader text-end">{{ $period['label'] }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="section-head"><td colspan="{{ 1 + count($periods) }}">Sales &amp; Output Tax</td></tr>
                                <tr>
                                    <td class="label-cell">31.A. VATable Sales</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="vatable_sales_p{{ $pi }}" data-field="vatable_sales" data-period="{{ $pi }}">{{ $val($pi,'sales.vatable_sales') }}</span></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="label-cell">31.B. Output Tax Due</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="vatable_sales_output_tax_p{{ $pi }}" data-field="vatable_sales_output_tax" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="label-cell">32. Zero-Rated Sales</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="zero_rated_sales_p{{ $pi }}" data-field="zero_rated_sales" data-period="{{ $pi }}">{{ $val($pi,'sales.zero_rated_sales') }}</span></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="label-cell">33. Exempt Sales</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="exempt_sales_p{{ $pi }}" data-field="exempt_sales" data-period="{{ $pi }}">{{ $val($pi,'sales.exempt_sales') }}</span></td>
                                    @endforeach
                                </tr>
                                <tr class="lvl3">
                                    <td class="label-cell">34.A. Total Sales (Sum of Items 31 to 33)</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value fw-bold" id="total_sales_p{{ $pi }}" data-field="total_sales" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr class="lvl3">
                                    <td class="label-cell">34.B. Output Tax Due (Item 31 x 12%)</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value fw-bold" id="output_tax_due_p{{ $pi }}" data-field="output_tax_due" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="label-cell">35. Less: Output VAT on Uncollected Receivables</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="output_vat_uncollected_p{{ $pi }}" data-field="output_vat_uncollected" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="label-cell">36. Add: Output VAT on Recovered Uncollected Receivables Previously Deducted</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="output_vat_recovered_p{{ $pi }}" data-field="output_vat_recovered" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr class="lvl3">
                                    <td class="label-cell">37. Total Adjusted Output Tax Due (Item 34B Less Item 35 Add Item 36)</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value fw-bold" id="total_adjusted_output_tax_p{{ $pi }}" data-field="total_adjusted_output_tax" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>

                                <tr class="section-head"><td colspan="{{ 1 + count($periods) }}">Less: Allowable Input Tax</td></tr>
                                <tr>
                                    <td class="label-cell ps-4">38. Input Tax Carried Over from Previous Quarter</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="input_tax_carried_over_p{{ $pi }}" data-field="input_tax_carried_over" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="label-cell ps-4">39. Input Tax Deferred on Capital Goods Exceeding 1 Million from Prev.Quarter</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="input_tax_deferred_prev_p{{ $pi }}" data-field="input_tax_deferred_prev" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="label-cell ps-4">40. Transitional Input Tax</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="transitional_input_tax_p{{ $pi }}" data-field="transitional_input_tax" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="label-cell ps-4">41. Presumptive Input Tax</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="presumptive_input_tax_p{{ $pi }}" data-field="presumptive_input_tax" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="label-cell ps-4">42. Others (Specify)</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="others_input_tax_p{{ $pi }}" data-field="others_input_tax" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr class="lvl3">
                                    <td class="label-cell ps-4">43. Total (Sum of Items 38 to 42)</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value fw-bold" id="total_input_tax_prev_p{{ $pi }}" data-field="total_input_tax_prev" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>

                                <tr class="section-head"><td colspan="{{ 1 + count($periods) }}">Current Transactions - Purchases</td></tr>
                                <tr>
                                    <td class="label-cell ps-4">44.A. Domestic Purchases</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="domestic_purchases_p{{ $pi }}" data-field="domestic_purchases" data-period="{{ $pi }}">{{ $val($pi,'purchases.domestic_purchases') }}</span></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="label-cell ps-4">45.A. Services Rendered by Non-Residents</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="services_non_residents_p{{ $pi }}" data-field="services_non_residents" data-period="{{ $pi }}">{{ $val($pi,'purchases.services_non_residents') }}</span></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="label-cell ps-4">46.A. Importations</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="importations_p{{ $pi }}" data-field="importations" data-period="{{ $pi }}">{{ $val($pi,'purchases.importations') }}</span></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="label-cell ps-4">47.A. Others (Specify)</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="others_purchases_p{{ $pi }}" data-field="others_purchases" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="label-cell ps-4">48.A. Domestic Purchases with No Input Tax</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="domestic_purchases_no_input_p{{ $pi }}" data-field="domestic_purchases_no_input" data-period="{{ $pi }}">{{ $val($pi,'purchases.domestic_no_input') }}</span></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="label-cell ps-4">49.A. VAT-Exempt Importations</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="vat_exempt_importations_p{{ $pi }}" data-field="vat_exempt_importations" data-period="{{ $pi }}">{{ $val($pi,'purchases.vat_exempt_importations') }}</span></td>
                                    @endforeach
                                </tr>
                                <tr class="lvl3">
                                    <td class="label-cell ps-4">50.A. Total Current Purchases (Sum of Items 44A to 49A)</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value fw-bold" id="total_current_purchases_p{{ $pi }}" data-field="total_current_purchases" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>

                                <tr class="section-head"><td colspan="{{ 1 + count($periods) }}">Current Transactions - Input Tax</td></tr>
                                <tr>
                                    <td class="label-cell ps-4">44.B. Domestic Purchases (Item 44A x 12%)</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="domestic_purchases_input_tax_p{{ $pi }}" data-field="domestic_purchases_input_tax" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="label-cell ps-4">45.B. Services Rendered by Non-Residents (Item 45A x 12%)</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="services_non_residents_input_tax_p{{ $pi }}" data-field="services_non_residents_input_tax" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="label-cell ps-4">46.B. Importations (Item 46A x 12%)</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="importations_input_tax_p{{ $pi }}" data-field="importations_input_tax" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="label-cell ps-4">47.B. Others (Item 47A x 12%)</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="others_input_tax_current_p{{ $pi }}" data-field="others_input_tax_current" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr class="lvl3">
                                    <td class="label-cell ps-4">50.B. Input Tax (Sum of Items 44B to 47B)</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value fw-bold" id="input_tax_current_p{{ $pi }}" data-field="input_tax_current" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr class="lvl3">
                                    <td class="label-cell">51. Total Available Input Tax (Sum of Items 43 and 50B)</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value fw-bold" id="total_available_input_tax_p{{ $pi }}" data-field="total_available_input_tax" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>

                                <tr class="section-head"><td colspan="{{ 1 + count($periods) }}">Less: Adjustment/Deductions from Input Tax</td></tr>
                                <tr>
                                    <td class="label-cell ps-4">52. Input Tax on Purch./Import. of Capital Goods exceeding P1M deferred for next period</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="input_tax_capital_goods_deferred_p{{ $pi }}" data-field="input_tax_capital_goods_deferred" data-period="{{ $pi }}">{{ $val($pi,'purchases.capital_goods_input_tax') }}</span></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="label-cell ps-4">53. Input Tax Attribute to VAT Exempt Sales</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="input_tax_vat_exempt_p{{ $pi }}" data-field="input_tax_vat_exempt" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="label-cell ps-4">54. VAT Refund/TCC Claimed</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="vat_refund_tcc_p{{ $pi }}" data-field="vat_refund_tcc" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="label-cell ps-4">55. Input VAT on Unpaid Payables</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="input_vat_unpaid_payables_p{{ $pi }}" data-field="input_vat_unpaid_payables" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="label-cell ps-4">56. Others (Specify)</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="others_deductions_p{{ $pi }}" data-field="others_deductions" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr class="lvl3">
                                    <td class="label-cell ps-4">57. Total Deductions from Input Tax (Sum of Items 52 to 56)</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value fw-bold" id="total_deductions_input_tax_p{{ $pi }}" data-field="total_deductions_input_tax" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td class="label-cell ps-4">58. Add: Input VAT on Settled Unpaid Payables Previously Deducted</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="input_vat_settled_unpaid_p{{ $pi }}" data-field="input_vat_settled_unpaid" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr class="lvl3">
                                    <td class="label-cell ps-4">59. Adjusted Deductions from Input Tax (Sum of Items 57 and 58)</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value fw-bold" id="adjusted_deductions_input_tax_p{{ $pi }}" data-field="adjusted_deductions_input_tax" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr class="lvl3">
                                    <td class="label-cell">60. Total Allowable Input Tax (Item 51 Less Item 59)</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value fw-bold" id="total_allowable_input_tax_p{{ $pi }}" data-field="total_allowable_input_tax" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                                <tr class="lvl3">
                                    <td class="label-cell">61. Net VAT Payable/(Excess Input Tax) (Item 37 Less Item 60)</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value fw-bold" id="net_vat_payable_part4_p{{ $pi }}" data-field="net_vat_payable_part4" data-period="{{ $pi }}">0.00</span></td>
                                    @endforeach
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const VAT_RATE = 0.12;
    const PERIOD_COUNT = {{ count($periods ?? []) }};

    function parseNum(val) {
        if (val === null || val === undefined) return 0;
        let cleaned = String(val).trim();
        if (cleaned === '') return 0;
        let negative = false;
        if (/^\(.*\)$/.test(cleaned)) {
            negative = true;
            cleaned = cleaned.slice(1, -1);
        }
        cleaned = cleaned.replace(/,/g, '').trim();
        if (cleaned === '') return 0;
        const n = parseFloat(cleaned);
        if (isNaN(n)) return 0;
        return negative ? -Math.abs(n) : n;
    }

    function formatNum(n) {
        if (n === null || n === undefined || isNaN(n)) return '';
        const negative = n < 0;
        const formatted = Math.abs(n).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        return negative ? `(${formatted})` : formatted;
    }

    const el = (field, p) => document.getElementById(`${field}_p${p}`);
    const get = (field, p) => {
        const node = el(field, p);
        if (!node) return 0;
        return parseNum('value' in node && node.tagName !== 'SPAN' ? node.value : node.textContent);
    };
    const set = (field, p, val) => {
        const node = el(field, p);
        if (!node) return;
        const formatted = formatNum(val);
        if ('value' in node && node.tagName !== 'SPAN') {
            node.value = formatted;
        } else {
            node.textContent = formatted;
        }
    };

    function recalcPeriod(p) {
        set('total_sales', p, get('vatable_sales', p) + get('zero_rated_sales', p) + get('exempt_sales', p));
        const outputTaxDue = get('vatable_sales', p) * VAT_RATE;
        set('vatable_sales_output_tax', p, outputTaxDue);
        set('output_tax_due', p, outputTaxDue);
        set('total_adjusted_output_tax', p, outputTaxDue - get('output_vat_uncollected', p) + get('output_vat_recovered', p));
        set('total_input_tax_prev', p, get('input_tax_carried_over', p) + get('input_tax_deferred_prev', p) + get('transitional_input_tax', p) + get('presumptive_input_tax', p) + get('others_input_tax', p));
        set('total_current_purchases', p, get('domestic_purchases', p) + get('services_non_residents', p) + get('importations', p) + get('others_purchases', p) + get('domestic_purchases_no_input', p) + get('vat_exempt_importations', p));
        set('domestic_purchases_input_tax', p, get('domestic_purchases', p) * VAT_RATE);
        set('services_non_residents_input_tax', p, get('services_non_residents', p) * VAT_RATE);
        set('importations_input_tax', p, get('importations', p) * VAT_RATE);
        set('others_input_tax_current', p, get('others_purchases', p) * VAT_RATE);
        const inputTaxCurrent = get('domestic_purchases_input_tax', p) + get('services_non_residents_input_tax', p) + get('importations_input_tax', p) + get('others_input_tax_current', p);
        set('input_tax_current', p, inputTaxCurrent);
        set('total_available_input_tax', p, get('total_input_tax_prev', p) + inputTaxCurrent);
        const totalDeductions = get('input_tax_capital_goods_deferred', p) + get('input_tax_vat_exempt', p) + get('vat_refund_tcc', p) + get('input_vat_unpaid_payables', p) + get('others_deductions', p);
        set('total_deductions_input_tax', p, totalDeductions);
        const adjustedDeductions = totalDeductions + get('input_vat_settled_unpaid', p);
        set('adjusted_deductions_input_tax', p, adjustedDeductions);
        const totalAllowable = get('total_available_input_tax', p) - adjustedDeductions;
        set('total_allowable_input_tax', p, totalAllowable);
        const netVat = get('total_adjusted_output_tax', p) - totalAllowable;
        set('net_vat_payable_part4', p, netVat);
        set('net_vat_payable', p, netVat);
        const totalCredits = get('creditable_vat_withheld', p) + get('advance_vat_payments', p) + get('vat_paid_previously', p) + get('other_credits_payment', p);
        set('total_tax_credits', p, totalCredits);
        const taxStill = netVat - totalCredits;
        set('tax_still_payable', p, taxStill);
        const penalties = get('surcharge', p) + get('interest', p) + get('compromise', p);
        set('total_penalties', p, penalties);
        set('total_amount_payable', p, taxStill + penalties);
    }

    function recalcAll() {
        for (let p = 0; p < PERIOD_COUNT; p++) recalcPeriod(p);
    }

    recalcAll();
});
</script>
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" id="filtercanvas" tabindex="-1" aria-labelledby="filtercanvasLabel">
    <div class="offcanvas-header">
        <h2 class="offcanvas-title" id="filtercanvasLabel">Filter</h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        @include('components.side-filter', [
            'route' => route('portal.tax-reports.form-2550q'),
            'hideListedStatus' => true,
            'hideDateRange' => true,
            'hasYearSelect' => true,
            'yearSelectName' => 'year',
            'yearSelectLabel' => 'Select Year',
            'yearSelectValue' => $selectedYear ?? request('year', now()->year),
            'hasPostingStatusFilter' => true,
        ])

        <small class="text-muted d-block mt-2">
            Year {{ $selectedYear ?? now()->year }} — {{ collect($periodPrefills ?? [])->sum(fn ($p) => data_get($p, 'meta.entry_count', 0)) }} {{ ($postingStatus ?? 'Posted') === 'For Posting' ? 'For Posting' : 'Posted' }} Journal Entr{{ collect($periodPrefills ?? [])->sum(fn ($p) => data_get($p, 'meta.entry_count', 0)) === 1 ? 'y' : 'ies' }} across {{ count($periods ?? []) }} quarter(s).
        </small>
    </div>
</div>

@include('_partials.modals.export', [
    'url' => route('portal.tax-reports.form-2550q.export', request()->all()),
    'modal_id' => 'modal-tax-export',
])
@endsection
