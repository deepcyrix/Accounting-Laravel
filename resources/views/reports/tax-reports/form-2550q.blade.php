@extends('_layouts.portal')

@section('title', 'Form 2550Q')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
@include('reports.aging-report.ar-layout')
<style>
    /* Prevent interaction with computed fields */
    input.computed-field {
        pointer-events: none;
        background-color: #e9ecef !important;
        cursor: default;
    }
</style>
@endsection

@section('header-actions')
<div class="d-flex col-auto ms-auto align-items-center">
    @php
        $hasFilters = request()->filled('as_of_date') || request()->filled('posting_status');
    @endphp
    <a class="btn {{ $hasFilters ? 'btn-primary' : 'btn-outline-primary' }}"
       data-bs-toggle="offcanvas"
       href="#filtercanvas"
       role="button"
       aria-controls="filtercanvas">
        <i class="ti ti-filter icon mx-0"></i>
    </a>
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
        $colCount = count($periods);
        $labelColClass = $colCount <= 1 ? 'col-md-6' : 'col-md-4';
        $valueColClass = $colCount <= 1 ? 'col-md-6' : ('col-md-' . max(1, intdiv(8, max(1, $colCount))));
        $fmt = fn($n) => number_format((float)($n ?? 0), 2, '.', '');
    @endphp

    {{-- ==================== PART II – TOTAL TAX PAYABLE ==================== --}}
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Part II – Total Tax Payable</h3>
                </div>
                <div class="card-body">
                    <div class="row align-items-center mb-2 fw-bold text-muted small border-bottom pb-2">
                        <div class="{{ $labelColClass }}">Field</div>
                        @foreach($periods as $pi => $period)
                            <div class="{{ $valueColClass }} text-end">{{ $period['label'] }}</div>
                        @endforeach
                    </div>

                    <div class="row align-items-center mb-2">
                        <div class="{{ $labelColClass }}"><label class="form-label mb-0">15. Net VAT Payable/(Excess Input Tax) <small class="text-muted">(From Part IV, Item 61)</small></label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="net_vat_payable_p{{ $pi }}" id="net_vat_payable_p{{ $pi }}" data-field="net_vat_payable" data-period="{{ $pi }}" placeholder="0.00" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>

                    <div class="row mb-2"><div class="col-12"><label class="form-label fw-bold mb-1">Less: Tax Credits/Payments</label></div></div>

                    <div class="row align-items-center mb-2">
                        <div class="{{ $labelColClass }} ps-4"><label class="form-label mb-0">16. Creditable VAT Withheld</label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="creditable_vat_withheld_p{{ $pi }}" id="creditable_vat_withheld_p{{ $pi }}" data-field="creditable_vat_withheld" data-period="{{ $pi }}" value="{{ $fmt(data_get($periodPrefills, $pi.'.withheld', 0)) }}" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>

                    @foreach([
                        ['17','17. Advance VAT Payments','advance_vat_payments'],
                        ['18','18. VAT paid in return previously filed, if this is an amended return','vat_paid_previously'],
                    ] as $row)
                    <div class="row align-items-center mb-2">
                        <div class="{{ $labelColClass }} ps-4"><label class="form-label mb-0">{{ $row[1] }}</label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="{{ $row[2] }}_p{{ $pi }}" id="{{ $row[2] }}_p{{ $pi }}" data-field="{{ $row[2] }}" data-period="{{ $pi }}" value="0.00" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>
                    @endforeach

                    <div class="row align-items-center mb-2">
                        <div class="{{ $labelColClass }} ps-4"><label class="form-label mb-0">19. Other Credits/Payment (Specify)</label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="other_credits_payment_p{{ $pi }}" id="other_credits_payment_p{{ $pi }}" data-field="other_credits_payment" data-period="{{ $pi }}" value="0.00" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>

                    <div class="row align-items-center mb-2">
                        <div class="{{ $labelColClass }} ps-4"><label class="form-label mb-0">20. Total Tax Credits/Payment <small class="text-muted">(Sum of Items 16 to 19)</small></label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="total_tax_credits_p{{ $pi }}" id="total_tax_credits_p{{ $pi }}" data-field="total_tax_credits" data-period="{{ $pi }}" placeholder="0.00" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>

                    <div class="row align-items-center mb-2">
                        <div class="{{ $labelColClass }}"><label class="form-label mb-0">21. Tax Still Payable/(Excess Credits) <small class="text-muted">(Item 15 Less Item 20)</small></label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="tax_still_payable_p{{ $pi }}" id="tax_still_payable_p{{ $pi }}" data-field="tax_still_payable" data-period="{{ $pi }}" placeholder="0.00" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>

                    <div class="row mb-2"><div class="col-12"><label class="form-label fw-bold mb-1">Add: Penalties</label></div></div>

                    @foreach([
                        ['22. Surcharge','surcharge'],
                        ['23. Interest','interest'],
                        ['24. Compromise','compromise'],
                    ] as $row)
                    <div class="row align-items-center mb-2">
                        <div class="{{ $labelColClass }} ps-4"><label class="form-label mb-0">{{ $row[0] }}</label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="{{ $row[1] }}_p{{ $pi }}" id="{{ $row[1] }}_p{{ $pi }}" data-field="{{ $row[1] }}" data-period="{{ $pi }}" value="0.00" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>
                    @endforeach

                    <div class="row align-items-center mb-2">
                        <div class="{{ $labelColClass }} ps-4"><label class="form-label mb-0">25. Total Penalties <small class="text-muted">(Sum of Items 22 to 24)</small></label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="total_penalties_p{{ $pi }}" id="total_penalties_p{{ $pi }}" data-field="total_penalties" data-period="{{ $pi }}" placeholder="0.00" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>

                    <div class="row align-items-center mb-2">
                        <div class="{{ $labelColClass }}"><label class="form-label fw-bold mb-0">26. TOTAL AMOUNT PAYABLE/(Excess Credits) <small class="text-muted">(Sum of Items 21 and 25)</small></label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end fw-bold computed-field" name="total_amount_payable_p{{ $pi }}" id="total_amount_payable_p{{ $pi }}" data-field="total_amount_payable" data-period="{{ $pi }}" placeholder="0.00" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== PART IV – DETAILS OF VAT COMPUTATION ==================== --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Part IV – Details of VAT Computation</h3>
                </div>
                <div class="card-body">
                    <div class="row align-items-center mb-2 fw-bold text-muted small border-bottom pb-2">
                        <div class="{{ $labelColClass }}">Field</div>
                        @foreach($periods as $pi => $period)
                            <div class="{{ $valueColClass }} text-end">{{ $period['label'] }}</div>
                        @endforeach
                    </div>

                    {{-- Sales & Output Tax --}}
                    @foreach([
                        ['31. VATable Sales','vatable_sales','sales.vatable_sales'],
                        ['32. Zero-Rated Sales','zero_rated_sales','sales.zero_rated_sales'],
                        ['33. Exempt Sales','exempt_sales','sales.exempt_sales'],
                    ] as $row)
                    <div class="row align-items-center mb-2">
                        <div class="{{ $labelColClass }}"><label class="form-label mb-0">{{ $row[0] }}</label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="{{ $row[1] }}_p{{ $pi }}" id="{{ $row[1] }}_p{{ $pi }}" data-field="{{ $row[1] }}" data-period="{{ $pi }}" value="{{ $fmt(data_get($periodPrefills, $pi.'.'.$row[2], 0)) }}" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>
                    @endforeach

                    @foreach([
                        ['34.A. Total Sales (Sum of Items 31 to 33)','total_sales'],
                        ['34.B. Output Tax Due (Item 31 x 12%)','output_tax_due'],
                    ] as $row)
                    <div class="row align-items-center mb-2">
                        <div class="{{ $labelColClass }}"><label class="form-label mb-0">{{ $row[0] }}</label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="{{ $row[1] }}_p{{ $pi }}" id="{{ $row[1] }}_p{{ $pi }}" data-field="{{ $row[1] }}" data-period="{{ $pi }}" placeholder="0.00" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>
                    @endforeach

                    @foreach([
                        ['35. Less: Output VAT on Uncollected Receivables','output_vat_uncollected'],
                        ['36. Add: Output VAT on Recovered Uncollected Receivables Previously Deducted','output_vat_recovered'],
                    ] as $row)
                    <div class="row align-items-center mb-2">
                        <div class="{{ $labelColClass }}"><label class="form-label mb-0">{{ $row[0] }}</label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="{{ $row[1] }}_p{{ $pi }}" id="{{ $row[1] }}_p{{ $pi }}" data-field="{{ $row[1] }}" data-period="{{ $pi }}" value="0.00" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>
                    @endforeach

                    <div class="row align-items-center mb-3">
                        <div class="{{ $labelColClass }}"><label class="form-label mb-0">37. Total Adjusted Output Tax Due (Item 34B Less Item 35 Add Item 36)</label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="total_adjusted_output_tax_p{{ $pi }}" id="total_adjusted_output_tax_p{{ $pi }}" data-field="total_adjusted_output_tax" data-period="{{ $pi }}" placeholder="0.00" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>

                    <div class="row mb-2"><div class="col-12"><label class="form-label fw-bold mb-1">Less: Allowable Input Tax</label></div></div>

                    @foreach([
                        ['38. Input Tax Carried Over from Previous Quarter','input_tax_carried_over'],
                        ['39. Input Tax Deferred on Capital Goods Exceeding 1 Million from Prev.Quarter','input_tax_deferred_prev'],
                        ['40. Transitional Input Tax','transitional_input_tax'],
                        ['41. Presumptive Input Tax','presumptive_input_tax'],
                        ['42. Others (Specify)','others_input_tax'],
                    ] as $row)
                    <div class="row align-items-center mb-2">
                        <div class="{{ $labelColClass }} ps-4"><label class="form-label mb-0">{{ $row[0] }}</label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="{{ $row[1] }}_p{{ $pi }}" id="{{ $row[1] }}_p{{ $pi }}" data-field="{{ $row[1] }}" data-period="{{ $pi }}" value="0.00" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>
                    @endforeach

                    <div class="row align-items-center mb-3">
                        <div class="{{ $labelColClass }} ps-4"><label class="form-label mb-0">43. Total (Sum of Items 38 to 42)</label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="total_input_tax_prev_p{{ $pi }}" id="total_input_tax_prev_p{{ $pi }}" data-field="total_input_tax_prev" data-period="{{ $pi }}" placeholder="0.00" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>

                    <div class="row mb-2"><div class="col-12"><label class="form-label fw-bold mb-1">Current Transactions - Purchases</label></div></div>
                    @foreach([
                        ['44.A. Domestic Purchases','domestic_purchases','purchases.domestic_purchases'],
                        ['45.A. Services Rendered by Non-Residents','services_non_residents','purchases.services_non_residents'],
                        ['46.A. Importations','importations','purchases.importations'],
                        ['47.A. Others (Specify)','others_purchases',null],
                        ['48.A. Domestic Purchases with No Input Tax','domestic_purchases_no_input','purchases.domestic_no_input'],
                        ['49.A. VAT-Exempt Importations','vat_exempt_importations','purchases.vat_exempt_importations'],
                    ] as $row)
                    <div class="row align-items-center mb-2">
                        <div class="{{ $labelColClass }} ps-4"><label class="form-label mb-0">{{ $row[0] }}</label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="{{ $row[1] }}_p{{ $pi }}" id="{{ $row[1] }}_p{{ $pi }}" data-field="{{ $row[1] }}" data-period="{{ $pi }}" value="{{ $row[2] ? $fmt(data_get($periodPrefills, $pi.'.'.$row[2], 0)) : '0.00' }}" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>
                    @endforeach

                    <div class="row align-items-center mb-3">
                        <div class="{{ $labelColClass }} ps-4"><label class="form-label mb-0">50.A. Total Current Purchases (Sum of Items 44A to 49A)</label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="total_current_purchases_p{{ $pi }}" id="total_current_purchases_p{{ $pi }}" data-field="total_current_purchases" data-period="{{ $pi }}" placeholder="0.00" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>

                    <div class="row mb-2"><div class="col-12"><label class="form-label fw-bold mb-1">Current Transactions - Input Tax</label></div></div>
                    @foreach([
                        ['44.B. Domestic Purchases (Item 44A x 12%)','domestic_purchases_input_tax'],
                        ['45.B. Services Rendered by Non-Residents (Item 45A x 12%)','services_non_residents_input_tax'],
                        ['46.B. Importations (Item 46A x 12%)','importations_input_tax'],
                        ['47.B. Others (Item 47A x 12%)','others_input_tax_current'],
                    ] as $row)
                    <div class="row align-items-center mb-2">
                        <div class="{{ $labelColClass }} ps-4"><label class="form-label mb-0">{{ $row[0] }}</label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="{{ $row[1] }}_p{{ $pi }}" id="{{ $row[1] }}_p{{ $pi }}" data-field="{{ $row[1] }}" data-period="{{ $pi }}" placeholder="0.00" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>
                    @endforeach

                    <div class="row align-items-center mb-2">
                        <div class="{{ $labelColClass }} ps-4"><label class="form-label mb-0">50.B. Input Tax (Sum of Items 44B to 47B)</label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="input_tax_current_p{{ $pi }}" id="input_tax_current_p{{ $pi }}" data-field="input_tax_current" data-period="{{ $pi }}" placeholder="0.00" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>

                    <div class="row align-items-center mb-3">
                        <div class="{{ $labelColClass }}"><label class="form-label mb-0">51. Total Available Input Tax (Sum of Items 43 and 50B)</label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="total_available_input_tax_p{{ $pi }}" id="total_available_input_tax_p{{ $pi }}" data-field="total_available_input_tax" data-period="{{ $pi }}" placeholder="0.00" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>

                    <div class="row mb-2"><div class="col-12"><label class="form-label fw-bold mb-1">Less: Adjustment/Deductions from Input Tax</label></div></div>

                    <div class="row align-items-center mb-2">
                        <div class="{{ $labelColClass }} ps-4"><label class="form-label mb-0">52. Input Tax on Purch./Import. of Capital Goods exceeding P1M deferred for next period</label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="input_tax_capital_goods_deferred_p{{ $pi }}" id="input_tax_capital_goods_deferred_p{{ $pi }}" data-field="input_tax_capital_goods_deferred" data-period="{{ $pi }}" value="{{ $fmt(data_get($periodPrefills, $pi.'.purchases.capital_goods_input_tax', 0)) }}" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>

                    @foreach([
                        ['53. Input Tax Attribute to VAT Exempt Sales','input_tax_vat_exempt'],
                        ['54. VAT Refund/TCC Claimed','vat_refund_tcc'],
                        ['55. Input VAT on Unpaid Payables','input_vat_unpaid_payables'],
                        ['56. Others (Specify)','others_deductions'],
                    ] as $row)
                    <div class="row align-items-center mb-2">
                        <div class="{{ $labelColClass }} ps-4"><label class="form-label mb-0">{{ $row[0] }}</label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="{{ $row[1] }}_p{{ $pi }}" id="{{ $row[1] }}_p{{ $pi }}" data-field="{{ $row[1] }}" data-period="{{ $pi }}" value="0.00" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>
                    @endforeach

                    @foreach([
                        ['57. Total Deductions from Input Tax (Sum of Items 52 to 56)','total_deductions_input_tax'],
                    ] as $row)
                    <div class="row align-items-center mb-2">
                        <div class="{{ $labelColClass }} ps-4"><label class="form-label mb-0">{{ $row[0] }}</label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="{{ $row[1] }}_p{{ $pi }}" id="{{ $row[1] }}_p{{ $pi }}" data-field="{{ $row[1] }}" data-period="{{ $pi }}" placeholder="0.00" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>
                    @endforeach

                    <div class="row align-items-center mb-2">
                        <div class="{{ $labelColClass }} ps-4"><label class="form-label mb-0">58. Add: Input VAT on Settled Unpaid Payables Previously Deducted</label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="input_vat_settled_unpaid_p{{ $pi }}" id="input_vat_settled_unpaid_p{{ $pi }}" data-field="input_vat_settled_unpaid" data-period="{{ $pi }}" value="0.00" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>

                    @foreach([
                        ['59. Adjusted Deductions from Input Tax (Sum of Items 57 and 58)','adjusted_deductions_input_tax'],
                        ['60. Total Allowable Input Tax (Item 51 Less Item 59)','total_allowable_input_tax'],
                        ['61. Net VAT Payable/(Excess Input Tax) (Item 37 Less Item 60)','net_vat_payable_part4'],
                    ] as $row)
                    <div class="row align-items-center mb-2">
                        <div class="{{ $labelColClass }}"><label class="form-label mb-0">{{ $row[0] }}</label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="{{ $row[1] }}_p{{ $pi }}" id="{{ $row[1] }}_p{{ $pi }}" data-field="{{ $row[1] }}" data-period="{{ $pi }}" placeholder="0.00" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>
                    @endforeach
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
    const get = (field, p) => el(field, p) ? parseNum(el(field, p).value) : 0;
    const set = (field, p, val) => { const node = el(field, p); if (node) node.value = formatNum(val); };

    function recalcPeriod(p) {
        // 34A
        set('total_sales', p, get('vatable_sales', p) + get('zero_rated_sales', p) + get('exempt_sales', p));
        // 34B
        const outputTaxDue = get('vatable_sales', p) * VAT_RATE;
        set('output_tax_due', p, outputTaxDue);
        // 37
        set('total_adjusted_output_tax', p, outputTaxDue - get('output_vat_uncollected', p) + get('output_vat_recovered', p));
        // 43
        set('total_input_tax_prev', p, get('input_tax_carried_over', p) + get('input_tax_deferred_prev', p) + get('transitional_input_tax', p) + get('presumptive_input_tax', p) + get('others_input_tax', p));
        // 50A
        set('total_current_purchases', p, get('domestic_purchases', p) + get('services_non_residents', p) + get('importations', p) + get('others_purchases', p) + get('domestic_purchases_no_input', p) + get('vat_exempt_importations', p));
        // 44B-47B
        set('domestic_purchases_input_tax', p, get('domestic_purchases', p) * VAT_RATE);
        set('services_non_residents_input_tax', p, get('services_non_residents', p) * VAT_RATE);
        set('importations_input_tax', p, get('importations', p) * VAT_RATE);
        set('others_input_tax_current', p, get('others_purchases', p) * VAT_RATE);
        // 50B
        const inputTaxCurrent = get('domestic_purchases_input_tax', p) + get('services_non_residents_input_tax', p) + get('importations_input_tax', p) + get('others_input_tax_current', p);
        set('input_tax_current', p, inputTaxCurrent);
        // 51
        set('total_available_input_tax', p, get('total_input_tax_prev', p) + inputTaxCurrent);
        // 57
        const totalDeductions = get('input_tax_capital_goods_deferred', p) + get('input_tax_vat_exempt', p) + get('vat_refund_tcc', p) + get('input_vat_unpaid_payables', p) + get('others_deductions', p);
        set('total_deductions_input_tax', p, totalDeductions);
        // 59
        const adjustedDeductions = totalDeductions + get('input_vat_settled_unpaid', p);
        set('adjusted_deductions_input_tax', p, adjustedDeductions);
        // 60
        const totalAllowable = get('total_available_input_tax', p) - adjustedDeductions;
        set('total_allowable_input_tax', p, totalAllowable);
        // 61 / 15
        const netVat = get('total_adjusted_output_tax', p) - totalAllowable;
        set('net_vat_payable_part4', p, netVat);
        set('net_vat_payable', p, netVat);
        // 20
        const totalCredits = get('creditable_vat_withheld', p) + get('advance_vat_payments', p) + get('vat_paid_previously', p) + get('other_credits_payment', p);
        set('total_tax_credits', p, totalCredits);
        // 21
        const taxStill = netVat - totalCredits;
        set('tax_still_payable', p, taxStill);
        // 25
        const penalties = get('surcharge', p) + get('interest', p) + get('compromise', p);
        set('total_penalties', p, penalties);
        // 26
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
            'hideDateRange' => false,
            'useAsOfDate' => true,
            'asOfDateName' => 'as_of_date',
            'asOfDateLabel' => 'As Of Date',
            'asOfDateValue' => isset($asOfDate) ? $asOfDate->toDateString() : '',
            'hasPostingStatusFilter' => true,
        ])

        <small class="text-muted d-block mt-2">
            As of {{ isset($asOfDate) ? $asOfDate->format('M j, Y') : '' }} — {{ collect($periodPrefills ?? [])->sum(fn ($p) => data_get($p, 'meta.entry_count', 0)) }} {{ ($postingStatus ?? 'Posted') === 'For Posting' ? 'For Posting' : 'Posted' }} Journal Entr{{ collect($periodPrefills ?? [])->sum(fn ($p) => data_get($p, 'meta.entry_count', 0)) === 1 ? 'y' : 'ies' }} across {{ count($periods ?? []) }} period(s).
        </small>
    </div>
</div>
@endsection
