@extends('_layouts.'.userside())

@section('title', 'Summary Alphalist of Withholding Taxes (SAWT)')

@section('page-styles')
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
    .tax-table thead th {
        font-weight: 700;
        text-align: center;
        white-space: nowrap;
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
                <a class="dropdown-item" data-bs-target="#entity-export" data-bs-toggle="modal">
                    <i class="ti ti-file-type-xls icon me-2"></i> Excel
                </a>
            </div>
        </div>
        <a class="btn {{ $hasFilters ? 'btn-primary' : 'btn-outline-primary' }}"
            data-bs-toggle="offcanvas" href="#filtercanvas" role="button" aria-controls="filtercanvas">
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
            @include('reports.tax-reports._partials.sidenav', ['activeReport' => 'summary-alphalist-of-withholding-taxes'])
        </div>
        <div class="col-lg-9 col-xl-10">
            @php
                $periods = $periods ?? [];
                $periodPrefills = $periodPrefills ?? [];
                $sawtRows = $sawtRows ?? [];
                $fmt = function ($n) {
                    $value = (float) ($n ?? 0);
                    if ($value == 0.0) {
                        return '';
                    }
                    $formatted = number_format(abs($value), 2, '.', ',');
                    return $value < 0 ? '<span class="text-danger">(' . $formatted . ')</span>' : $formatted;
                };

                $allSawtRows = [];
                $grandAmount = 0.0;
                $grandWithheld = 0.0;
                foreach ($periods as $pi => $period) {
                    $rows = collect(data_get($periodPrefills, $pi.'.sawt_rows', []))->values()->all();
                    if (empty($rows) && $pi === count($periods) - 1 && ! empty($sawtRows)) {
                        $rows = collect($sawtRows)->values()->all();
                    }
                    foreach ($rows as $row) {
                        $row['_period_label'] = $period['label'] ?? ('Q'.($pi + 1));
                        $allSawtRows[] = $row;
                        $grandAmount += (float) ($row['amount'] ?? $row['tax_base'] ?? 0);
                        $grandWithheld += (float) ($row['withheld'] ?? $row['tax_withheld'] ?? 0);
                    }
                }
            @endphp

            @if(count($periods) === 0)
                <div class="alert alert-info">No reporting period available.</div>
            @endif

            <div class="row mb-2">
                <div class="col-12">
                    <div class="card">
                        <div class="table-responsive">
                            <table class="table card-table table-vcenter text-nowrap datatable mb-0 tax-table">
                                <thead>
                                    <tr>
                                        <th class="dtheader text-center">Quarter Filed</th>
                                        <th class="dtheader text-center">Month</th>
                                        <th class="dtheader text-center">TIN</th>
                                        <th class="dtheader text-center">Registered Name</th>
                                        <th class="dtheader text-center">ATC Code</th>
                                        <th class="dtheader text-center">Amount</th>
                                        <th class="dtheader text-center">Rate</th>
                                        <th class="dtheader text-center">Withheld</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($allSawtRows as $row)
                                        @php
                                            $quarterFiled = $row['quarter_filed'] ?? $row['quarter'] ?? '';
                                            $month = $row['month'] ?? $row['months'] ?? '';
                                            $month = $month !== '' ? \Illuminate\Support\Str::title(substr((string) $month, 0, 3)) : '';
                                            $tin = $row['tin'] ?? $row['tin_number'] ?? '';
                                            $registeredName = $row['registered_name'] ?? $row['name'] ?? $row['corporation'] ?? '';
                                            $atc = $row['atc'] ?? $row['atc_code'] ?? '';
                                            $amount = (float) ($row['amount'] ?? $row['tax_base'] ?? 0);
                                            $rate = $row['rate'] ?? $row['tax_rate'] ?? '';
                                            $withheld = (float) ($row['withheld'] ?? $row['tax_withheld'] ?? 0);
                                        @endphp
                                        <tr>
                                            <td class="text-center">{{ $quarterFiled }}</td>
                                            <td class="text-center">{{ $month }}</td>
                                            <td class="text-center">{{ $tin }}</td>
                                            <td class="text-center">{{ $registeredName }}</td>
                                            <td class="text-center">{{ $atc }}</td>
                                            <td class="text-end report-mono-col">{!! $fmt($amount) !!}</td>
                                            <td class="text-center">{{ $rate }}</td>
                                            <td class="text-end report-mono-col">{!! $fmt($withheld) !!}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-3 text-muted">No withholding records found for the selected periods.</td>
                                        </tr>
                                    @endforelse
                                    <tr class="fw-semibold">
                                        <td colspan="5" class="text-end">Total</td>
                                        <td class="text-end report-mono-col">{!! $fmt($grandAmount) !!}</td>
                                        <td></td>
                                        <td class="text-end report-mono-col">{!! $fmt($grandWithheld) !!}</td>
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
@endsection

@section('modals')
    @include('_partials.modals.export', [
        'url' => route('portal.tax-reports.summary-alphalist-of-withholding-taxes.export', request()->all()),
        'modal_id' => 'entity-export',
    ])
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" id="filtercanvas" tabindex="-1" aria-labelledby="filtercanvasLabel">
    <div class="offcanvas-header">
        <h2 class="offcanvas-title" id="filtercanvasLabel">Filter</h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        @include('components.side-filter', [
            'route' => route('portal.tax-reports.summary-alphalist-of-withholding-taxes'),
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
@endsection
