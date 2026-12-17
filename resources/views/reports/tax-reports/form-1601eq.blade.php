@extends('_layouts.portal')

@section('title', '1601-EQ')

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
    .tax-table thead th.label-col { text-align: left; }
    .tax-table td.value-cell {
        min-width: 130px;
        text-align: right;
        white-space: nowrap;
    }
    .tax-table .computed-value {
        display: block;
        text-align: right;
        font-variant-numeric: tabular-nums;
    }
    .tax-table tr.lvl3 td:first-child,
    .tax-table tr.lvl3 td.label-cell { font-weight: 600; }
    .tax-table tr.section-head td { font-weight: 700; }
    /* Indentation for remittance and penalty sub-items */
    .tax-table td.indent-item {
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
                <a class="dropdown-item" href="{{ route('portal.tax-reports.form-1601eq.generatePdf', request()->all()) }}" target="_blank">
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
            @include('reports.tax-reports._partials.sidenav', ['activeReport' => 'form-1601eq'])
        </div>
        <div class="col-lg-9 col-xl-10">
    @php
        $periods = $periods ?? [];
        $periodPrefills = $periodPrefills ?? [];
        $fmt = function ($n) {
            $n = (float) ($n ?? 0);
            $formatted = number_format(abs($n), 2, '.', ',');
            return $n < 0 ? '<span class="text-danger">(' . $formatted . ')</span>' : $formatted;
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
    @endphp

    <div class="row mb-2">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">BIR Form 1601-EQ</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive table-scroll">
                        <table class="table card-table table-vcenter text-nowrap datatable mb-0 tax-table">
                            <thead>
                                <tr>
                                    <th style="width:70px;" rowspan="2" class="dtheader align-middle">No.</th>
                                    <th style="width:120px;" rowspan="2" class="dtheader align-middle">ATC</th>
                                    <th rowspan="2" class="dtheader align-middle text-center">Nature of Income Payment</th>
                                    <th style="width:100px;" rowspan="2" class="dtheader align-middle text-center">Tax Rate</th>
                                    @forelse($periods as $period)
                                        <th colspan="2" class="dtheader text-center">{{ $period['label'] }}</th>
                                    @empty
                                        <th colspan="2" class="dtheader text-center">Period</th>
                                    @endforelse
                                </tr>
                                <tr>
                                    @forelse($periods as $period)
                                        <th class="dtheader text-center" style="min-width:120px;">Tax Base</th>
                                        <th class="dtheader text-center" style="min-width:120px;">Tax Withheld</th>
                                    @empty
                                        <th class="dtheader text-center" style="min-width:120px;">Tax Base</th>
                                        <th class="dtheader text-center" style="min-width:120px;">Tax Withheld</th>
                                    @endforelse
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="section-head">
                                    <td colspan="{{ 4 + 2 * max(1, count($periods)) }}">Part II – Computation of Tax</td>
                                </tr>
                                @foreach($compiledAtcRows as $index => $row)
                                @php $lineNo = 13 + $index; @endphp
                                <tr>
                                    <td class="text-muted">{{ $lineNo }}</td>
                                    <td class="text-center"><span class="computed-value" id="atc_{{ $lineNo }}" style="text-align:center;">{{ $row['atc'] ?? '' }}</span></td>
                                    <td class="text-center"><span class="computed-value" id="atc_description_{{ $lineNo }}" style="text-align:center;">{{ $row['description'] ?? '' }}</span></td>
                                    <td class="text-center"><span class="computed-value" id="tax_rate_{{ $lineNo }}" style="text-align:center;">{{ $row['tax_rate'] ?? '' }}</span></td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="tax_base_p{{ $pi }}_{{ $lineNo }}">{!! $fmt(data_get($row, 'tax_base_by_period.'.$pi, 0)) !!}</span></td>
                                    <td class="value-cell"><span class="computed-value" id="tax_withheld_p{{ $pi }}_{{ $lineNo }}">{!! $fmt(data_get($row, 'tax_withheld_by_period.'.$pi, 0)) !!}</span></td>
                                    @endforeach
                                </tr>
                                @endforeach

                                <tr class="lvl3">
                                    <td colspan="4">19. Total Taxes Withheld for the Quarter</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"></td>
                                    <td class="value-cell"><span class="computed-value fw-bold" id="total_taxes_withheld_p{{ $pi }}" data-field="total_taxes_withheld" data-period="{{ $pi }}">{!! $fmt(data_get($periodPrefills, $pi.'.totals.total_taxes_withheld', 0)) !!}</span></td>
                                    @endforeach
                                </tr>

                                <tr class="section-head">
                                    <td colspan="{{ 4 + 2 * max(1, count($periods)) }}">Less: Remittances Made</td>
                                </tr>

                                @foreach([
                                    ['20. 1st Month of the Quarter', 'remittance_1st_month'],
                                    ['21. 2nd Month of the Quarter', 'remittance_2nd_month'],
                                ] as $row)
                                <tr>
                                    <td colspan="4" class="indent-item">{{ $row[0] }}</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"></td>
                                    <td class="value-cell"><span class="computed-value" id="{{ $row[1] }}_p{{ $pi }}" data-field="{{ $row[1] }}" data-period="{{ $pi }}">{!! $fmt(data_get($periodPrefills, $pi.'.totals.'.$row[1], 0)) !!}</span></td>
                                    @endforeach
                                </tr>
                                @endforeach

                                @foreach([
                                    ['22. Tax Remitted in Return Previously Filed, if this is an amended return', 'tax_remitted_previously', false],
                                    ['23. Over-remittance from Previous Quarter of the same taxable year', 'over_remittance_previous_quarter', false],
                                    ['24. Other Payments Made (please attach proof of payments – BIR Form No. 0605)', 'other_payments_made', false],
                                    ['25. Total Remittances Made (Sum of Items 20 to 24)', 'total_remittances_made', true],
                                    ['26. Tax Still Due/(Over-remittance) (Item 19 Less Item 25)', 'tax_still_due', true],
                                ] as $row)
                                <tr class="{{ $row[2] ? 'lvl3' : '' }}">
                                    <td colspan="4" class="{{ ! $row[2] ? 'indent-item' : '' }}">{{ $row[0] }}</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"></td>
                                    <td class="value-cell"><span class="computed-value {{ $row[2] ? 'fw-bold' : '' }}" id="{{ $row[1] }}_p{{ $pi }}" data-field="{{ $row[1] }}" data-period="{{ $pi }}">{!! $fmt(data_get($periodPrefills, $pi.'.totals.'.$row[1], 0)) !!}</span></td>
                                    @endforeach
                                </tr>
                                @endforeach

                                <tr class="section-head">
                                    <td colspan="{{ 4 + 2 * max(1, count($periods)) }}">Add: Penalties</td>
                                </tr>

                                @foreach([
                                    ['27. Surcharge', 'surcharge', false],
                                    ['28. Interest', 'interest', false],
                                    ['29. Compromise', 'compromise', false],
                                    ['30. Total Penalties (Sum of Items 27 to 29)', 'total_penalties', true],
                                ] as $row)
                                <tr class="{{ $row[2] ? 'lvl3' : '' }}">
                                    <td colspan="4" class="{{ ! $row[2] ? 'indent-item' : '' }}">{{ $row[0] }}</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"></td>
                                    <td class="value-cell"><span class="computed-value {{ $row[2] ? 'fw-bold' : '' }}" id="{{ $row[1] }}_p{{ $pi }}" data-field="{{ $row[1] }}" data-period="{{ $pi }}">{!! $fmt(data_get($periodPrefills, $pi.'.totals.'.$row[1], 0)) !!}</span></td>
                                    @endforeach
                                </tr>
                                @endforeach

                                <tr class="lvl3">
                                    <td colspan="4">31. TOTAL AMOUNT STILL DUE/(Over-remittance) <small class="text-muted fw-normal">(Sum of Items 26 and 30)</small></td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"></td>
                                    <td class="value-cell"><span class="computed-value fw-bold" id="total_amount_still_due_p{{ $pi }}" data-field="total_amount_still_due" data-period="{{ $pi }}">{!! $fmt(data_get($periodPrefills, $pi.'.totals.total_amount_still_due', 0)) !!}</span></td>
                                    @endforeach
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
            'route' => route('portal.tax-reports.form-1601eq'),
            'hideListedStatus' => true,
            'hideDateRange' => true,
            'hasYearSelect' => true,
            'yearSelectName' => 'year',
            'yearSelectLabel' => 'Select Year',
            'yearSelectValue' => $selectedYear ?? request('year', now()->year),
            'hasPostingStatusFilter' => true,
        ])

        <small class="text-muted d-block mt-2">
            Year {{ $selectedYear ?? now()->year }} — showing {{ $postingStatus ?? 'Posted' }} journal entries across {{ count($periods ?? []) }} quarter(s).
        </small>
    </div>
</div>

@include('_partials.modals.export', [
    'url' => route('portal.tax-reports.form-1601eq.export', request()->all()),
    'modal_id' => 'modal-tax-export',
])
@endsection
