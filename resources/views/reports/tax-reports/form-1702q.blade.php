@extends('_layouts.portal')

@section('title', '1702-Q')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
@include('reports.aging-report.ar-layout')
<style>
    .tax-table th,
    .tax-table td {
        vertical-align: middle;
        padding: 4px 6px;
        font-size: 0.8rem;
        border-top: 1px solid #dee2e6;
        border-bottom: 1px solid #dee2e6;
        border-left: 0;
        border-right: 0;
    }
    .card-header {
        padding: 0.45rem 0.75rem;
        min-height: 0;
    }
    .card-header .card-title {
        font-size: 0.85rem;
        margin-bottom: 0;
    }
    .card-body.p-0 + .card-body {
        padding: 0.5rem;
    }
    .tax-table thead th {
        font-weight: 700;
        text-align: center;
        white-space: nowrap;
    }
    .tax-table thead th.label-col {
        text-align: center;
        width: 45%;
    }
    .tax-table td.label-cell {
        width: 45%;
    }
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
    .tax-table tr.lvl3 td.label-cell {
        font-weight: 600;
    }
    .tax-table tr.penalty-head td {
        font-weight: 700;
    }
    /* Indentation for penalty items 21-24 */
    .tax-table td.penalty-item {
        padding-left: 2.25rem !important;
    }
    /* Indentation for Other Tax Credits/Payments a. and b. */
    .tax-table td.other-credit-item {
        padding-left: 2.25rem !important;
    }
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
                <i class="ti ti-file-export me-2 icon"></i> Export as
            </button>
            <div class="dropdown-menu dropdown-menu-end">
                <a class="dropdown-item" href="{{ route('portal.tax-reports.form-1702q.generatePdf', request()->all()) }}" target="_blank">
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

    <div class="row">
        <div class="col-lg-3 col-xl-2 mb-2">
            @include('reports.tax-reports._partials.sidenav', ['activeReport' => 'form-1702q'])
        </div>
        <div class="col-lg-9 col-xl-10">
            @php
                $periods = $periods ?? [];
                $periodPrefills = $periodPrefills ?? [];
                $colCount = count($periods);
                $fmt = fn($n) => number_format((float)($n ?? 0), 2, '.', '');
            @endphp

            {{-- ==================== FORM 1702Q SINGLE TABLE ==================== --}}
            <div class="row mb-2">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">BIR Form 1702Q</h3>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive table-scroll">
                                <table class="table card-table table-vcenter text-nowrap datatable mb-0 tax-table">
                                    <thead>
                                        <tr>
                                            <th class="dtheader label-col">Field</th>
                                            @foreach($periods as $period)
                                                <th class="dtheader text-center">{{ $period['label'] }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="{{ 1 + count($periods) }}" class="fw-bold">Part II – Total Tax Payable</td>
                                        </tr>
                                        @php
                                        $partTwoRows = [
                                            ['14. Income Tax Due – Regular/Normal Rate','income_tax_due_regular', true],
                                            ['15. Less: Unexpired Excess of Prior Year\'s MCIT','unexpired_excess_mcit', false],
                                            ['16. Balance/Income Tax Still Due – Regular/Normal Rate','balance_tax_still_due', true],
                                            ['17. Add: Income Tax Due – Special Rate','income_tax_due_special', true],
                                            ['18. Aggregate Income Tax Due','aggregate_income_tax', true],
                                            ['19. Less: Total Tax Credits/Payments','total_tax_credits', true],
                                            ['20. Net Tax Payable / (Overpayment)','net_tax_payable', true],
                                        ];
                                        @endphp
                                        @foreach($partTwoRows as $row)
                                        <tr class="{{ $row[2] ? 'lvl3' : '' }}">
                                            <td class="label-cell">{{ $row[0] }}</td>
                                            @foreach($periods as $pi => $period)
                                            <td class="value-cell">
                                                <span class="computed-value {{ $row[2] ? 'fw-bold' : '' }}" id="{{ $row[1] }}_p{{ $pi }}" data-field="{{ $row[1] }}" data-period="{{ $pi }}">0.00</span>
                                            </td>
                                            @endforeach
                                        </tr>
                                        @endforeach

                                        <tr class="penalty-head">
                                            <td colspan="{{ 1 + count($periods) }}" class="ps-4">Add: Penalties</td>
                                        </tr>
                                        @foreach([
                                            ['21. Surcharge','surcharge', false],
                                            ['22. Interest','interest', false],
                                            ['23. Compromise','compromise', false],
                                            ['24. Total Penalties','total_penalties', false],
                                            ['25. TOTAL AMOUNT PAYABLE/(Overpayment)','total_amount_payable', true],
                                        ] as $row)
                                        @php
                                            $isPenaltyItem = in_array($row[1], ['surcharge', 'interest', 'compromise', 'total_penalties'], true);
                                        @endphp
                                        <tr class="{{ $row[2] ? 'lvl3' : '' }}">
                                            <td class="label-cell {{ $isPenaltyItem ? 'penalty-item' : 'ps-4' }}">{{ $row[0] }}</td>
                                            @foreach($periods as $pi => $period)
                                            <td class="value-cell">
                                                <span class="computed-value {{ in_array($row[1], ['total_penalties','total_amount_payable']) ? 'fw-bold' : '' }}" id="{{ $row[1] }}_p{{ $pi }}" data-field="{{ $row[1] }}" data-period="{{ $pi }}">0.00</span>
                                            </td>
                                            @endforeach
                                        </tr>
                                        @endforeach

                                        <tr>
                                            <td colspan="{{ 1 + count($periods) }}" class="fw-bold">Part IV - Schedules</td>
                                        </tr>
                                        <tr>
                                            <td colspan="{{ 1 + count($periods) }}" class="fw-bold ps-4">Schedule 2 – Declaration this Quarter – REGULAR/NORMAL RATE</td>
                                        </tr>
                                        @foreach([
                                            ['1. Sales/Receipts/Revenues/Fees','s2_sales', false],
                                            ['2. Less: Cost of Sales/Services','s2_cost', false],
                                            ['3. Gross Income from Operation','s2_gross_income', false],
                                            ['4. Add: Non-Operating and Other Taxable Income','s2_other_income', false],
                                            ['5. Total Gross Income','s2_total_gross_income', true],
                                            ['6. Less: Deductions','s2_deductions', false],
                                            ['7. Taxable Income this Quarter','s2_taxable_income', false],
                                            ['8. Add: Taxable Income Previous Quarter/s','s2_prev_quarters_taxable', false],
                                            ['9. Total Taxable Income to Date','s2_total_taxable_ytd', false],
                                            ['10. Applicable Income Tax Rate (%)','s2_tax_rate', false],
                                            ['11. Income Tax Due Other than MCIT','s2_tax_due_non_mcit', true],
                                            ['12. Minimum Corporate Income Tax (MCIT)','s2_mcit', true],
                                            ['13. Income Tax Due','s2_income_tax_due', true],
                                        ] as $row)
                                        <tr class="{{ $row[2] ? 'lvl3' : '' }}">
                                            <td class="label-cell">{{ $row[0] }}</td>
                                            @foreach($periods as $pi => $period)
                                            <td class="value-cell">
                                                <span class="computed-value {{ $row[2] ? 'fw-bold' : '' }}" id="{{ $row[1] }}_p{{ $pi }}" data-field="{{ $row[1] }}" data-period="{{ $pi }}">0.00</span>
                                            </td>
                                            @endforeach
                                        </tr>
                                        @endforeach

                                        <tr>
                                            <td colspan="{{ 1 + count($periods) }}" class="fw-bold ps-4">Schedule 3 – Computation of MCIT</td>
                                        </tr>
                                        @foreach([
                                            ['1. Gross Income Regular/Normal Rate – 1st Quarter','s3_q1', false],
                                            ['2. Gross Income Regular/Normal Rate – 2nd Quarter','s3_q2', false],
                                            ['3. Gross Income Regular/Normal Rate – 3rd Quarter','s3_q3', false],
                                            ['4. Total Gross Income','s3_total_gross_income', true],
                                            ['5. MCIT Rate (%)','s3_mcit_rate', false],
                                            ['6. Minimum Corporate Income Tax','s3_mcit', true],
                                        ] as $row)
                                        <tr class="{{ $row[2] ? 'lvl3' : '' }}">
                                            <td class="label-cell">{{ $row[0] }}</td>
                                            @foreach($periods as $pi => $period)
                                            <td class="value-cell">
                                                <span class="computed-value {{ $row[2] ? 'fw-bold' : '' }}" id="{{ $row[1] }}_p{{ $pi }}" data-field="{{ $row[1] }}" data-period="{{ $pi }}">0.00</span>
                                            </td>
                                            @endforeach
                                        </tr>
                                        @endforeach

                                        <tr>
                                            <td colspan="{{ 1 + count($periods) }}" class="fw-bold ps-4">Schedule 4 – Tax Credits/Payments</td>
                                        </tr>
                                        @foreach([
                                            ['1. Prior Year\'s Excess Credits','s4_prior_year_excess', false],
                                            ['2. Tax payment/s for the previous quarter/s (other than MCIT)','s4_prior_quarter_tax_paid', false],
                                            ['3. MCIT payment/s for the previous quarter/s','s4_prior_quarter_mcit_paid', false],
                                            ['4. Creditable Tax Withheld for the previous quarter/s','s4_prior_quarters_withheld', false],
                                            ['5. Creditable Tax Withheld per BIR Form 2307 for this quarter','s4_this_quarter_withheld', false],
                                            ['6. Tax paid in return previously filed (if amended)','s4_tax_paid_amended', false],
                                        ] as $row)
                                        <tr class="{{ $row[2] ? 'lvl3' : '' }}">
                                            <td class="label-cell">{{ $row[0] }}</td>
                                            @foreach($periods as $pi => $period)
                                            <td class="value-cell">
                                                <span class="computed-value {{ $row[2] ? 'fw-bold' : '' }}" id="{{ $row[1] }}_p{{ $pi }}" data-field="{{ $row[1] }}" data-period="{{ $pi }}">0.00</span>
                                            </td>
                                            @endforeach
                                        </tr>
                                        @endforeach
                                        <tr>
                                            <td class="label-cell ps-4" colspan="{{ 1 + count($periods) }}">Other Tax Credits/Payments (specify below)</td>
                                        </tr>
                                        @foreach([
                                            ['a.', 's4_other_a', false],
                                            ['b.', 's4_other_b', false],
                                        ] as $row)
                                        <tr class="{{ $row[2] ? 'lvl3' : '' }}">
                                            <td class="label-cell other-credit-item">{{ $row[0] }}</td>
                                            @foreach($periods as $pi => $period)
                                            <td class="value-cell">
                                                <span class="computed-value {{ $row[2] ? 'fw-bold' : '' }}" id="{{ $row[1] }}_p{{ $pi }}" data-field="{{ $row[1] }}" data-period="{{ $pi }}">0.00</span>
                                            </td>
                                            @endforeach
                                        </tr>
                                        @endforeach
                                        <tr class="lvl3">
                                            <td class="label-cell">7. Total Tax Credits/Payments</td>
                                            @foreach($periods as $pi => $period)
                                            <td class="value-cell">
                                                <span class="computed-value fw-bold" id="s4_total_credits_p{{ $pi }}" data-field="s4_total_credits" data-period="{{ $pi }}">0.00</span>
                                            </td>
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
            const get = (field, p) => {
                const node = el(field, p);
                if (!node) return 0;
                return parseNum('value' in node ? node.value : node.textContent);
            };
            const set = (field, p, val) => {
                const node = el(field, p);
                if (!node) return;
                const formatted = formatNum(val);
                if ('value' in node && node.tagName !== 'SPAN') {
                    node.value = formatted;
                } else {
                    node.textContent = formatted;
                    node.classList.toggle('text-danger', Number(val) < 0);
                }
            };

            // Populate from PREFILLS on load
            function populateFromPrefill(p) {
                const d = PREFILLS[p] || {};
                const s2 = d.schedule2 || {};
                const s2q = d.schedule2_q || {};
                const s3 = d.schedule3 || {};
                const s4 = d.schedule4 || {};
                const dv = d.derived || {};

                const normalRate = Number(s2.normal_rate ?? NORMAL_RATE);
                const mcitRate = Number(s3.mcit_rate ?? MCIT_RATE);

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
                set('s2_tax_rate', p, normalRate * 100);
                set('s2_tax_due_non_mcit', p, (s2.taxable_income || 0) * normalRate);
                set('s2_mcit', p, s3.mcit);
                set('s2_income_tax_due', p, dv.tax_due_regular);

                // Schedule 3
                set('s3_q1', p, s3.q1);
                set('s3_q2', p, s3.q2);
                set('s3_q3', p, s3.q3);
                set('s3_total_gross_income', p, s3.total_gross_income);
                set('s3_mcit_rate', p, mcitRate * 100);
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
        </div>
    </div>
</div>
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
            'hideDateRange' => true,
            'hasYearSelect' => true,
            'yearSelectName' => 'year',
            'yearSelectLabel' => 'Select Year',
            'yearSelectValue' => $selectedYear ?? request('year', now()->year),
            'hasPostingStatusFilter' => true,
        ])

        <small class="text-muted d-block mt-2">
            Year {{ $selectedYear ?? now()->year }} —
            {{ collect($periodPrefills ?? [])->sum(fn ($p) => data_get($p, 'meta.entry_count', 0)) }}
            {{ ($postingStatus ?? 'Posted') === 'For Posting' ? 'For Posting' : 'Posted' }}
            Journal Entries across {{ count($periods ?? []) }} quarter(s).
        </small>
    </div>
</div>

@include('_partials.modals.export', [
    'url' => route('portal.tax-reports.form-1702q.export', request()->all()),
    'modal_id' => 'modal-tax-export',
])
@endsection
