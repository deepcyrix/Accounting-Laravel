@extends('_layouts.portal')

@section('title', 'SAWT - Summary Alphalist of Withholding Taxes')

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
<div class="col-auto ms-auto">
    <div class="btn-list">
        @php
            $hasFilters = request()->filled('year') || request()->filled('as_of_date') || request()->filled('posting_status');
        @endphp
        @include('_partials.drop-actions', [
            'can_delete' => false,
            'xlxs' => '#modal-tax-export',
        ])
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
        $sawtRows = $sawtRows ?? [];
        $fmt = fn($n) => number_format((float) ($n ?? 0), 2, '.', ',');
    @endphp

    <div class="row mb-3">
        <div class="col-12">
            @if(count($periods) === 0)
                <div class="alert alert-info">No reporting period available.</div>
            @endif

            @php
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

            <div class="card">
                <div class="table-responsive table-scroll">
                    <table class="table card-table table-vcenter text-nowrap datatable">
                        <thead>
                            <tr>
                                <th class="dtheader text-center" style="min-width: 120px;">QUARTER FILED</th>
                                <th class="dtheader text-center" style="min-width: 90px;">MONTH</th>
                                <th class="dtheader text-center" style="min-width: 140px;">TIN NUMBER</th>
                                <th class="dtheader text-center" style="min-width: 260px;">REGISTERED NAME</th>
                                <th class="dtheader text-center" style="min-width: 110px;">ATC CODE</th>
                                <th class="dtheader text-center" style="min-width: 140px;">AMOUNT</th>
                                <th class="dtheader text-center" style="min-width: 90px;">RATE</th>
                                <th class="dtheader text-center" style="min-width: 140px;">WITHHELD</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($allSawtRows as $row)
                                @php
                                    $quarterFiled = $row['quarter_filed'] ?? $row['quarter'] ?? '';
                                    $month = $row['month'] ?? $row['months'] ?? '';
                                    $tin = $row['tin'] ?? $row['tin_number'] ?? '';
                                    $registeredName = $row['registered_name'] ?? $row['name'] ?? $row['corporation'] ?? '';
                                    $atc = $row['atc'] ?? $row['atc_code'] ?? '';
                                    $amount = (float) ($row['amount'] ?? $row['tax_base'] ?? 0);
                                    $rate = $row['rate'] ?? $row['tax_rate'] ?? '';
                                    $withheld = (float) ($row['withheld'] ?? $row['tax_withheld'] ?? 0);
                                @endphp
                                <tr>
                                    <td>{{ $quarterFiled }}</td>
                                    <td>{{ $month }}</td>
                                    <td>{{ $tin }}</td>
                                    <td>{{ $registeredName }}</td>
                                    <td>{{ $atc }}</td>
                                    <td class="text-end">{{ $fmt($amount) }}</td>
                                    <td class="text-end">{{ $rate }}</td>
                                    <td class="text-end">{{ $fmt($withheld) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-3">No withholding records found for the selected periods.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="fw-semibold">
                                <td colspan="5" class="text-end">Total</td>
                                <td class="text-end">{{ $fmt($grandAmount) }}</td>
                                <td></td>
                                <td class="text-end">{{ $fmt($grandWithheld) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="card-footer">
                    <small class="text-muted">
                        Note: SAWT lists withholding agents/payors who withheld tax from income payments to you (used to claim tax credit).
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('modals')
@include('_partials.modals.export', [
    'url' => route('portal.tax-reports.sawt.export', request()->all()),
    'modal_id' => 'modal-tax-export',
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
            'route' => route('portal.tax-reports.sawt'),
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
