@extends('_layouts.portal')

@section('title', 'Form 1601EQ')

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
    .tax-table tr.lvl3 td { background-color: #D4E6F1; }
    .tax-table tr.lvl3 td:first-child,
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

    @php
        $periods = $periods ?? [];
        $periodPrefills = $periodPrefills ?? [];
        $fmt = fn($n) => number_format((float)($n ?? 0), 2, '.', '');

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

    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header" style="background-color:#2471A3;color:#FFFFFF;">
                    <h3 class="card-title" style="color:#FFFFFF;">Part II – Computation of Tax</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive table-scroll">
                        <table class="table card-table table-vcenter text-nowrap datatable table-bordered mb-0 tax-table">
                            <thead>
                                <tr>
                                    <th style="width:70px;" rowspan="2" class="dtheader align-middle">No.</th>
                                    <th style="width:120px;" rowspan="2" class="dtheader align-middle">ATC</th>
                                    <th rowspan="2" class="dtheader align-middle label-col">Nature of Income Payment</th>
                                    <th style="width:100px;" rowspan="2" class="dtheader align-middle text-end">Tax Rate</th>
                                    @forelse($periods as $period)
                                        <th colspan="2" class="dtheader text-center">{{ $period['label'] }}</th>
                                    @empty
                                        <th colspan="2" class="dtheader text-center">Period</th>
                                    @endforelse
                                </tr>
                                <tr>
                                    @forelse($periods as $period)
                                        <th class="dtheader text-end" style="min-width:120px;">Tax Base</th>
                                        <th class="dtheader text-end" style="min-width:120px;">Tax Withheld</th>
                                    @empty
                                        <th class="dtheader text-end" style="min-width:120px;">Tax Base</th>
                                        <th class="dtheader text-end" style="min-width:120px;">Tax Withheld</th>
                                    @endforelse
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($compiledAtcRows as $index => $row)
                                @php $lineNo = 13 + $index; @endphp
                                <tr>
                                    <td class="text-muted">{{ $lineNo }}</td>
                                    <td><span class="computed-value" id="atc_{{ $lineNo }}" style="text-align:left;">{{ $row['atc'] ?? '' }}</span></td>
                                    <td><span class="computed-value" id="atc_description_{{ $lineNo }}" style="text-align:left;">{{ $row['description'] ?? '' }}</span></td>
                                    <td class="value-cell"><span class="computed-value" id="tax_rate_{{ $lineNo }}">{{ $row['tax_rate'] ?? '' }}</span></td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"><span class="computed-value" id="tax_base_p{{ $pi }}_{{ $lineNo }}">{{ $fmt(data_get($row, 'tax_base_by_period.'.$pi, 0)) }}</span></td>
                                    <td class="value-cell"><span class="computed-value" id="tax_withheld_p{{ $pi }}_{{ $lineNo }}">{{ $fmt(data_get($row, 'tax_withheld_by_period.'.$pi, 0)) }}</span></td>
                                    @endforeach
                                </tr>
                                @endforeach

                                <tr class="lvl3">
                                    <td colspan="4">19. Total Taxes Withheld for the Quarter</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"></td>
                                    <td class="value-cell"><span class="computed-value fw-bold" id="total_taxes_withheld_p{{ $pi }}" data-field="total_taxes_withheld" data-period="{{ $pi }}">{{ $fmt(data_get($periodPrefills, $pi.'.totals.total_taxes_withheld', 0)) }}</span></td>
                                    @endforeach
                                </tr>

                                <tr class="section-head">
                                    <td colspan="{{ 4 + 2 * max(1, count($periods)) }}">20. Less: Remittances Made</td>
                                </tr>

                                @foreach([
                                    ['20A. 1st Month of the Quarter', 'remittance_1st_month'],
                                    ['20B. 2nd Month of the Quarter', 'remittance_2nd_month'],
                                    ['20C. 3rd Month of the Quarter', 'remittance_3rd_month'],
                                ] as $row)
                                <tr>
                                    <td colspan="4" class="ps-4">{{ $row[0] }}</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"></td>
                                    <td class="value-cell"><span class="computed-value" id="{{ $row[1] }}_p{{ $pi }}" data-field="{{ $row[1] }}" data-period="{{ $pi }}">{{ $fmt(data_get($periodPrefills, $pi.'.totals.'.$row[1], 0)) }}</span></td>
                                    @endforeach
                                </tr>
                                @endforeach

                                @foreach([
                                    ['21. Tax Remitted in Return Previously Filed, if this is an Amended Return', 'tax_remitted_previously', false],
                                    ['22. Over-remittance from Previous Quarter of the Same Taxable Year', 'over_remittance_previous_quarter', false],
                                    ['23. Other Payments Made (Specify)', 'other_payments_made', false],
                                    ['24. Total Remittances Made (Sum of Items 20A to 23)', 'total_remittances_made', true],
                                    ['25. Tax Still Due/(Over-remittance) (Item 19 Less Item 24)', 'tax_still_due', true],
                                ] as $row)
                                <tr class="{{ $row[2] ? 'lvl3' : '' }}">
                                    <td colspan="4">{{ $row[0] }}</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"></td>
                                    <td class="value-cell"><span class="computed-value {{ $row[2] ? 'fw-bold' : '' }}" id="{{ $row[1] }}_p{{ $pi }}" data-field="{{ $row[1] }}" data-period="{{ $pi }}">{{ $fmt(data_get($periodPrefills, $pi.'.totals.'.$row[1], 0)) }}</span></td>
                                    @endforeach
                                </tr>
                                @endforeach

                                <tr class="section-head">
                                    <td colspan="{{ 4 + 2 * max(1, count($periods)) }}">Add: Penalties</td>
                                </tr>

                                @foreach([
                                    ['26. Surcharge', 'surcharge', false],
                                    ['27. Interest', 'interest', false],
                                    ['28. Compromise', 'compromise', false],
                                    ['29. Total Penalties (Sum of Items 26 to 28)', 'total_penalties', true],
                                ] as $row)
                                <tr class="{{ $row[2] ? 'lvl3' : '' }}">
                                    <td colspan="4" class="ps-4">{{ $row[0] }}</td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"></td>
                                    <td class="value-cell"><span class="computed-value {{ $row[2] ? 'fw-bold' : '' }}" id="{{ $row[1] }}_p{{ $pi }}" data-field="{{ $row[1] }}" data-period="{{ $pi }}">{{ $fmt(data_get($periodPrefills, $pi.'.totals.'.$row[1], 0)) }}</span></td>
                                    @endforeach
                                </tr>
                                @endforeach

                                <tr class="lvl3">
                                    <td colspan="4">30. TOTAL AMOUNT STILL DUE/(Over-remittance) <small class="text-muted fw-normal">(Sum of Items 25 and 29)</small></td>
                                    @foreach($periods as $pi => $period)
                                    <td class="value-cell"></td>
                                    <td class="value-cell"><span class="computed-value fw-bold" id="total_amount_still_due_p{{ $pi }}" data-field="total_amount_still_due" data-period="{{ $pi }}">{{ $fmt(data_get($periodPrefills, $pi.'.totals.total_amount_still_due', 0)) }}</span></td>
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
