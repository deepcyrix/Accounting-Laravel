@extends('_layouts.portal')

@section('title', 'Form 1702Q')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
@include('reports.aging-report.ar-layout')
<style>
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
                <div class="card-header"><h3 class="card-title">Part II – Total Tax Payable</h3></div>
                <div class="card-body">
                    <div class="row align-items-center mb-2 fw-bold text-muted small border-bottom pb-2">
                        <div class="{{ $labelColClass }}">Field</div>
                        @foreach($periods as $period)
                            <div class="{{ $valueColClass }} text-end">{{ $period['label'] }}</div>
                        @endforeach
                    </div>

                    @php
                    $partTwoRows = [
                        ['14. Income Tax Due – Regular/Normal Rate','income_tax_due_regular'],
                        ['15. Less: Unexpired Excess of Prior Year\'s MCIT','unexpired_excess_mcit'],
                        ['16. Balance/Income Tax Still Due – Regular/Normal Rate','balance_tax_still_due'],
                        ['17. Add: Income Tax Due – Special Rate','income_tax_due_special'],
                        ['18. Aggregate Income Tax Due','aggregate_income_tax'],
                        ['19. Less: Total Tax Credits/Payments','total_tax_credits'],
                        ['20. Net Tax Payable / (Overpayment)','net_tax_payable'],
                    ];
                    @endphp

                    @foreach($partTwoRows as $row)
                    <div class="row align-items-center mb-2">
                        <div class="{{ $labelColClass }}"><label class="form-label mb-0">{{ $row[0] }}</label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="{{ $row[1] }}_p{{ $pi }}" id="{{ $row[1] }}_p{{ $pi }}" data-field="{{ $row[1] }}" data-period="{{ $pi }}" placeholder="0.00" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>
                    @endforeach

                    <div class="row mb-2"><div class="col-12"><label class="form-label fw-bold mb-1">Add: Penalties</label></div></div>
                    @foreach([
                        ['21. Surcharge','surcharge'],
                        ['22. Interest','interest'],
                        ['23. Compromise','compromise'],
                        ['24. Total Penalties','total_penalties'],
                        ['25. TOTAL AMOUNT PAYABLE/(Overpayment)','total_amount_payable'],
                    ] as $row)
                    <div class="row align-items-center mb-2">
                        <div class="{{ $labelColClass }} ps-4"><label class="form-label mb-0">{{ $row[0] }}</label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end {{ in_array($row[1], ['total_penalties','total_amount_payable']) ? 'fw-bold' : '' }} computed-field" name="{{ $row[1] }}_p{{ $pi }}" id="{{ $row[1] }}_p{{ $pi }}" data-field="{{ $row[1] }}" data-period="{{ $pi }}" placeholder="0.00" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== SCHEDULE 2 – REGULAR/NORMAL ==================== --}}
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Schedule 2 – Declaration this Quarter – REGULAR/NORMAL RATE</h3></div>
                <div class="card-body">
                    <div class="row align-items-center mb-2 fw-bold text-muted small border-bottom pb-2">
                        <div class="{{ $labelColClass }}">Field</div>
                        @foreach($periods as $period)
                            <div class="{{ $valueColClass }} text-end">{{ $period['label'] }}</div>
                        @endforeach
                    </div>

                    @foreach([
                        ['1. Sales/Receipts/Revenues/Fees','s2_sales'],
                        ['2. Less: Cost of Sales/Services','s2_cost'],
                        ['3. Gross Income from Operation','s2_gross_income'],
                        ['4. Add: Non-Operating and Other Taxable Income','s2_other_income'],
                        ['5. Total Gross Income','s2_total_gross_income'],
                        ['6. Less: Deductions','s2_deductions'],
                        ['7. Taxable Income this Quarter','s2_taxable_income'],
                        ['8. Add: Taxable Income Previous Quarter/s','s2_prev_quarters_taxable'],
                        ['9. Total Taxable Income to Date','s2_total_taxable_ytd'],
                        ['10. Applicable Income Tax Rate (%)','s2_tax_rate'],
                        ['11. Income Tax Due Other than MCIT','s2_tax_due_non_mcit'],
                        ['12. Minimum Corporate Income Tax (MCIT)','s2_mcit'],
                        ['13. Income Tax Due','s2_income_tax_due'],
                    ] as $row)
                    <div class="row align-items-center mb-2">
                        <div class="{{ $labelColClass }} ps-4"><label class="form-label mb-0">{{ $row[0] }}</label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="{{ $row[1] }}_p{{ $pi }}" id="{{ $row[1] }}_p{{ $pi }}" data-field="{{ $row[1] }}" data-period="{{ $pi }}" placeholder="0.00" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== SCHEDULE 1 – EXEMPT / SPECIAL ==================== --}}
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Schedule 1 – Declaration this Quarter – EXEMPT / SPECIAL</h3></div>
                <div class="card-body">
                    <div class="row align-items-center mb-2 fw-bold text-muted small border-bottom pb-2">
                        <div class="{{ $labelColClass }}">Field</div>
                        @foreach($periods as $period)
                            <div class="{{ $valueColClass }} text-end">{{ $period['label'] }}</div>
                        @endforeach
                    </div>

                    @foreach([
                        ['1. Sales/Receipts/Revenues/Fees','s1_sales'],
                        ['2. Less: Cost of Sales/Services','s1_cost'],
                        ['3. Gross Income from Operation','s1_gross_income'],
                        ['4. Add: Non-Operating and Other Taxable Income','s1_other_income'],
                        ['5. Total Gross Income','s1_total_gross_income'],
                        ['6. Less: Deductions','s1_deductions'],
                        ['7. Taxable Income this Quarter','s1_taxable_income'],
                        ['8. Add: Taxable Income Previous Quarter/s','s1_prev_quarters_taxable'],
                        ['9. Total Taxable Income to Date','s1_total_taxable_ytd'],
                        ['10. Applicable Income Tax Rate (%)','s1_tax_rate'],
                        ['11. Income Tax Due Other than MCIT','s1_tax_due_non_mcit'],
                        ['12. Less: Share of Other Agencies, if remitted directly','s1_share_other_agencies'],
                        ['13. Net Income Tax Due to National Government','s1_net_tax_due'],
                    ] as $row)
                    <div class="row align-items-center mb-2">
                        <div class="{{ $labelColClass }} ps-4"><label class="form-label mb-0">{{ $row[0] }}</label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="{{ $row[1] }}_p{{ $pi }}" id="{{ $row[1] }}_p{{ $pi }}" data-field="{{ $row[1] }}" data-period="{{ $pi }}" placeholder="0.00" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== SCHEDULE 3 – MCIT ==================== --}}
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Schedule 3 – Computation of MCIT</h3></div>
                <div class="card-body">
                    <div class="row align-items-center mb-2 fw-bold text-muted small border-bottom pb-2">
                        <div class="{{ $labelColClass }}">Field</div>
                        @foreach($periods as $period)
                            <div class="{{ $valueColClass }} text-end">{{ $period['label'] }}</div>
                        @endforeach
                    </div>

                    @foreach([
                        ['1. Gross Income Regular/Normal Rate – 1st Quarter','s3_q1'],
                        ['2. Gross Income Regular/Normal Rate – 2nd Quarter','s3_q2'],
                        ['3. Gross Income Regular/Normal Rate – 3rd Quarter','s3_q3'],
                        ['4. Total Gross Income','s3_total_gross_income'],
                        ['5. MCIT Rate (%)','s3_mcit_rate'],
                        ['6. Minimum Corporate Income Tax','s3_mcit'],
                    ] as $row)
                    <div class="row align-items-center mb-2">
                        <div class="{{ $labelColClass }} ps-4"><label class="form-label mb-0">{{ $row[0] }}</label></div>
                        @foreach($periods as $pi => $period)
                        <div class="{{ $valueColClass }}"><input type="text" class="form-control text-end computed-field" name="{{ $row[1] }}_p{{ $pi }}" id="{{ $row[1] }}_p{{ $pi }}" data-field="{{ $row[1] }}" data-period="{{ $pi }}" placeholder="0.00" readonly tabindex="-1" aria-hidden="true"></div>
                        @endforeach
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== SCHEDULE 4 – TAX CREDITS ==================== --}}
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Schedule 4 – Tax Credits/Payments</h3></div>
                <div class="card-body">
                    <div class="row align-items-center mb-2 fw-bold text-muted small border-bottom pb-2">
                        <div class="{{ $labelColClass }}">Field</div>
                        @foreach($periods as $period)
                            <div class="{{ $valueColClass }} text-end">{{ $period['label'] }}</div>
                        @endforeach
                    </div>

                    @foreach([
                        ['1. Prior Year\'s Excess Credits','s4_prior_year_excess'],
                        ['2. Tax payment/s for the previous quarter/s (other than MCIT)','s4_prior_quarter_tax_paid'],
                        ['3. MCIT payment/s for the previous quarter/s','s4_prior_quarter_mcit_paid'],
                        ['4. Creditable Tax Withheld for the previous quarter/s','s4_prior_quarters_withheld'],
                        ['5. Creditable Tax Withheld per BIR Form 2307 for this quarter','s4_this_quarter_withheld'],
                        ['6. Tax paid in return previously filed (if amended)','s4_tax_paid_amended'],
                        ['6a. Other Tax Credits/Payments (a)','s4_other_a'],
                        ['6b. Other Tax Credits/Payments (b)','s4_other_b'],
                        ['7. Total Tax Credits/Payments','s4_total_credits'],
                    ] as $row)
                    <div class="row align-items-center mb-2">
                        <div class="{{ $labelColClass }} ps-4"><label class="form-label mb-0">{{ $row[0] }}</label></div>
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
    const PERIOD_COUNT = {{ count($periods ?? []) }};
    const PREFILLS = @json($periodPrefills ?? []);
    const NORMAL_RATE = 0.30;
    const SPECIAL_RATE = 0.10;
    const MCIT_RATE = 0.02;

    function parseNum(val) {
        if (val === null || val === undefined) return 0;
        let cleaned = String(val).trim();
        if (cleaned === '') return 0;
        let negative = false;
        if (/^\(.*\)$/.test(cleaned)) { negative = true; cleaned = cleaned.slice(1, -1); }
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

    // Populate from PREFILLS on load
    function populateFromPrefill(p) {
        const d = PREFILLS[p] || {};
        const s1 = d.schedule1 || {};
        const s1q = d.schedule1_q || {};
        const s2 = d.schedule2 || {};
        const s2q = d.schedule2_q || {};
        const s3 = d.schedule3 || {};
        const s4 = d.schedule4 || {};
        const dv = d.derived || {};

        // Schedule 1
        set('s1_sales', p, s1.sales);
        set('s1_cost', p, s1.cost);
        set('s1_gross_income', p, s1.gross_income);
        set('s1_other_income', p, s1.other_income);
        set('s1_total_gross_income', p, s1.total_gross_income);
        set('s1_deductions', p, s1.deductions);
        set('s1_taxable_income', p, s1.taxable_income);
        set('s1_prev_quarters_taxable', p, 0);
        set('s1_total_taxable_ytd', p, s1.taxable_income);
        set('s1_tax_rate', p, SPECIAL_RATE * 100);
        set('s1_tax_due_non_mcit', p, dv.tax_due_special);
        set('s1_share_other_agencies', p, 0);
        set('s1_net_tax_due', p, dv.tax_due_special);

        // Schedule 2
        set('s2_sales', p, s2.sales);
        set('s2_cost', p, s2.cost);
        set('s2_gross_income', p, s2.gross_income);
        set('s2_other_income', p, s2.other_income);
        set('s2_total_gross_income', p, s2.total_gross_income);
        set('s2_deductions', p, s2.deductions);
        set('s2_taxable_income', p, s2q.taxable_income);
        set('s2_prev_quarters_taxable', p, (s2.taxable_income || 0) - (s2q.taxable_income || 0));
        set('s2_total_taxable_ytd', p, s2.taxable_income);
        set('s2_tax_rate', p, NORMAL_RATE * 100);
        set('s2_tax_due_non_mcit', p, (s2.taxable_income || 0) * NORMAL_RATE);
        set('s2_mcit', p, s3.mcit);
        set('s2_income_tax_due', p, dv.tax_due_regular);

        // Schedule 3
        set('s3_q1', p, s3.q1);
        set('s3_q2', p, s3.q2);
        set('s3_q3', p, s3.q3);
        set('s3_total_gross_income', p, s3.total_gross_income);
        set('s3_mcit_rate', p, MCIT_RATE * 100);
        set('s3_mcit', p, s3.mcit);

        // Schedule 4
        set('s4_prior_year_excess', p, s4.prior_year_excess);
        set('s4_prior_quarter_tax_paid', p, s4.prior_quarter_tax_paid);
        set('s4_prior_quarter_mcit_paid', p, s4.prior_quarter_mcit_paid);
        set('s4_prior_quarters_withheld', p, s4.prior_quarters_withheld);
        set('s4_this_quarter_withheld', p, s4.this_quarter_withheld);
        set('s4_tax_paid_amended', p, s4.tax_paid_amended);
        set('s4_other_a', p, s4.other_a);
        set('s4_other_b', p, s4.other_b);
        set('s4_total_credits', p, s4.total_credits);

        // Part II
        set('income_tax_due_regular', p, dv.tax_due_regular);
        set('unexpired_excess_mcit', p, 0);
        set('balance_tax_still_due', p, dv.tax_due_regular);
        set('income_tax_due_special', p, dv.tax_due_special);
        set('aggregate_income_tax', p, dv.aggregate_tax_due);
        set('total_tax_credits', p, dv.total_credits);
        set('net_tax_payable', p, dv.aggregate_tax_due - dv.total_credits);
        set('surcharge', p, 0);
        set('interest', p, 0);
        set('compromise', p, 0);
        set('total_penalties', p, 0);
        set('total_amount_payable', p, dv.aggregate_tax_due - dv.total_credits);
    }

    for (let p = 0; p < PERIOD_COUNT; p++) populateFromPrefill(p);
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
            'route' => route('portal.tax-reports.form-1702q'),
            'hideListedStatus' => true,
            'hideDateRange' => false,
            'useAsOfDate' => true,
            'asOfDateName' => 'as_of_date',
            'asOfDateLabel' => 'As Of Date',
            'asOfDateValue' => isset($asOfDate) ? $asOfDate->toDateString() : '',
            'hasPostingStatusFilter' => true,
        ])

        <small class="text-muted d-block mt-2">
            As of {{ isset($asOfDate) ? $asOfDate->format('M j, Y') : '' }} —
            {{ collect($periodPrefills ?? [])->sum(fn ($p) => data_get($p, 'meta.entry_count', 0)) }}
            {{ ($postingStatus ?? 'Posted') === 'For Posting' ? 'For Posting' : 'Posted' }}
            Journal Entries across {{ count($periods ?? []) }} quarter(s).
        </small>
    </div>
</div>
@endsection
