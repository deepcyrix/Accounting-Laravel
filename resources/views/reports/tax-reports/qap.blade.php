@extends('_layouts.portal')

@section('title', 'QAP - Quarterly Alphalist of Payees')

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
        $qapRows = $qapRows ?? [];
        $fmt = fn($n) => number_format((float) ($n ?? 0), 2, '.', ',');
    @endphp

    <div class="row mb-3">
        <div class="col-12">
            @if(count($periods) === 0)
                <div class="alert alert-info">No reporting period available.</div>
            @endif

            @php
                $allQapRows = [];
                $grandTaxBase = 0.0;
                $grandTaxWithheld = 0.0;
                foreach ($periods as $pi => $period) {
                    $rows = collect(data_get($periodPrefills, $pi.'.qap_rows', []))->values()->all();
                    if (empty($rows) && $pi === count($periods) - 1 && ! empty($qapRows)) {
                        $rows = collect($qapRows)->values()->all();
                    }
                    foreach ($rows as $row) {
                        $row['_period_label'] = $period['label'] ?? ('Q'.($pi + 1));
                        $allQapRows[] = $row;
                        $grandTaxBase += (float) ($row['tax_base'] ?? $row['total_tax_base'] ?? 0);
                        $grandTaxWithheld += (float) ($row['tax_withheld'] ?? $row['total_tax_due'] ?? $row['tax_due'] ?? 0);
                    }
                }
            @endphp

            <div class="card">
                <div class="table-responsive table-scroll">
                    <table class="table card-table table-vcenter text-nowrap datatable">
                        <thead>
                            <tr>
                                <th class="dtheader text-center" style="min-width: 90px;">MONTHS</th>
                                <th class="dtheader text-center" style="min-width: 100px;">ATC CODE</th>
                                <th class="dtheader text-center" style="min-width: 180px;">DETAILS</th>
                                <th class="dtheader text-center" style="min-width: 140px;">TIN NUMBER</th>
                                <th class="dtheader text-center" style="min-width: 220px;">CORPORATION</th>
                                <th class="dtheader text-center" style="min-width: 140px;">LAST NAME</th>
                                <th class="dtheader text-center" style="min-width: 140px;">FIRST NAME</th>
                                <th class="dtheader text-center" style="min-width: 140px;">MIDDLE NAME</th>
                                <th class="dtheader text-center" style="min-width: 140px;">TOTAL TAX BASE</th>
                                <th class="dtheader text-center" style="min-width: 90px;">TAX RATE</th>
                                <th class="dtheader text-center" style="min-width: 140px;">TOTAL TAX DUE</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($allQapRows as $row)
                                @php
                                    $month = $row['month'] ?? $row['months'] ?? '';
                                    $atc = $row['atc'] ?? $row['atc_code'] ?? '';
                                    $details = $row['details'] ?? $row['nature_of_income_payment'] ?? $row['description'] ?? $row['atc_description'] ?? '';
                                    $tin = $row['tin'] ?? $row['tin_number'] ?? '';
                                    $corporation = $row['corporation'] ?? $row['registered_name'] ?? $row['name'] ?? '';
                                    $lastName = $row['last_name'] ?? '';
                                    $firstName = $row['first_name'] ?? '';
                                    $middleName = $row['middle_name'] ?? '';
                                    $taxBase = (float) ($row['tax_base'] ?? $row['total_tax_base'] ?? 0);
                                    $taxRate = $row['tax_rate'] ?? '';
                                    $taxDue = (float) ($row['tax_withheld'] ?? $row['total_tax_due'] ?? $row['tax_due'] ?? 0);
                                @endphp
                                <tr>
                                    <td>{{ $month }}</td>
                                    <td>{{ $atc }}</td>
                                    <td>{{ $details }}</td>
                                    <td>{{ $tin }}</td>
                                    <td>{{ $corporation }}</td>
                                    <td>{{ $lastName }}</td>
                                    <td>{{ $firstName }}</td>
                                    <td>{{ $middleName }}</td>
                                    <td class="text-end">{{ $fmt($taxBase) }}</td>
                                    <td class="text-end">{{ $taxRate }}</td>
                                    <td class="text-end">{{ $fmt($taxDue) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center text-muted py-3">No payees found for the selected periods.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="fw-semibold">
                                <td colspan="8" class="text-end">Total</td>
                                <td class="text-end">{{ $fmt($grandTaxBase) }}</td>
                                <td></td>
                                <td class="text-end">{{ $fmt($grandTaxWithheld) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="card-footer">
                    <small class="text-muted">
                        Note: Each payee must be listed individually (no "Various Payees"). Ensure TINs are valid before filing.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('modals')
@include('_partials.modals.export', [
    'url' => route('portal.tax-reports.qap.export', request()->all()),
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
            'route' => route('portal.tax-reports.qap'),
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
