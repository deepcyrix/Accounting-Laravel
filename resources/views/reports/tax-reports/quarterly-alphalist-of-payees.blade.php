@extends('_layouts.'.userside())

@section('title', 'Quarterly Alphalist of Payees (QAP)')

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
    .tax-table tbody.excluded-group tr td {
        background-color: #f5f5f5;
        color: #6c757d;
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
            @include('reports.tax-reports._partials.sidenav', ['activeReport' => 'quarterly-alphalist-of-payees'])
        </div>
        <div class="col-lg-9 col-xl-10">
            @php
                $periods = $periods ?? [];
                $periodPrefills = $periodPrefills ?? [];
                $incompleteCount = $incompleteCount ?? collect($periodPrefills)->sum(fn ($p) => (int) count($p['incomplete_rows'] ?? []));
                $fmt = function ($n) {
                    $value = (float) ($n ?? 0);
                    $formatted = number_format(abs($value), 2, '.', ',');
                    return $value < 0 ? '<span class="text-danger">(' . $formatted . ')</span>' : $formatted;
                };
            @endphp

            @if ($incompleteCount > 0)
                <div class="alert alert-warning d-flex align-items-center justify-content-between py-2 mb-2" role="alert">
                    <span>
                        {{ $incompleteCount }} incomplete {{ $incompleteCount === 1 ? 'entry was' : 'entries were' }}
                        excluded because they are missing a TIN or address.
                    </span>
                    <button class="btn btn-sm btn-outline-warning ms-3" type="button" data-bs-toggle="collapse"
                        data-bs-target="#incomplete-data" aria-expanded="false" aria-controls="incomplete-data">
                        Show excluded entries
                    </button>
                </div>
            @endif

            <div class="row mb-2">
                <div class="col-12">
                    <div class="card">
                        <div class="table-responsive">
                            <table class="table card-table table-vcenter text-nowrap datatable mb-0 tax-table">
                                <thead>
                                    <tr>
                                        <th class="dtheader text-center">Month</th>
                                        <th class="dtheader text-center">Seq No</th>
                                        <th class="dtheader text-center">TIN</th>
                                        <th class="dtheader text-center">Corporation / Registered Name</th>
                                        <th class="dtheader text-center">Last Name</th>
                                        <th class="dtheader text-center">First Name</th>
                                        <th class="dtheader text-center">Middle Name</th>
                                        <th class="dtheader text-center">ATC</th>
                                        <th class="dtheader text-center">Nature of Income Payment</th>
                                        <th class="dtheader text-center">Income Payment</th>
                                        <th class="dtheader text-center">Tax Rate</th>
                                        <th class="dtheader text-center">Tax Withheld</th>
                                    </tr>
                                </thead>
                                @if ($incompleteCount > 0)
                                    <tbody class="collapse excluded-group" id="incomplete-data">
                                        <tr class="section-head">
                                            <td colspan="12" class="fw-bold">Excluded Entries (Incomplete Data)</td>
                                        </tr>
                                        @foreach ($periods as $pi => $period)
                                            @php
                                                $quarterIncompleteRows = data_get($periodPrefills, $pi.'.incomplete_rows', []);
                                                $quarterIncompleteCount = count($quarterIncompleteRows);
                                            @endphp
                                            @if ($quarterIncompleteCount > 0)
                                                <tr>
                                                    <td colspan="12" class="fw-semibold">
                                                        {{ $period['label'] ?? 'Quarter' }}
                                                        <span class="text-muted fw-normal ms-2">({{ $quarterIncompleteCount }} {{ $quarterIncompleteCount === 1 ? 'entry' : 'entries' }})</span>
                                                    </td>
                                                </tr>
                                                @foreach ($quarterIncompleteRows as $row)
                                                    @php
                                                        $missingFields = $row['missing_fields'] ?? [];
                                                        $isMissingTin = in_array('TIN', $missingFields, true);
                                                    @endphp
                                                    @php
                                                        $month = $row['month'] ?? '';
                                                        $month = $month !== '' ? \Illuminate\Support\Str::title(substr((string) $month, 0, 3)) : '';
                                                    @endphp
                                                    <tr>
                                                        <td class="text-center">{{ $month }}</td>
                                                        <td class="text-center">{{ $row['seq'] ?? $row['sequence_no'] ?? '' }}</td>
                                                        <td class="text-center {{ $isMissingTin ? 'text-danger fst-italic' : '' }}">{{ $isMissingTin ? '(Missing)' : ($row['tin'] ?? '') }}</td>
                                                        <td class="text-center">{{ $row['corporation'] ?? $row['registered_name'] ?? '' }}</td>
                                                        <td class="text-center">{{ $row['last_name'] ?? '' }}</td>
                                                        <td class="text-center">{{ $row['first_name'] ?? '' }}</td>
                                                        <td class="text-center">{{ $row['middle_name'] ?? '' }}</td>
                                                        <td>{{ $row['atc'] ?? '' }}</td>
                                                        <td>{{ $row['details'] ?? $row['nature_of_income_payment'] ?? '' }}</td>
                                                        <td class="text-end report-mono-col">{!! $fmt($row['tax_base'] ?? $row['total_tax_base'] ?? 0) !!}</td>
                                                        <td class="text-center">{{ $row['tax_rate'] ?? '' }}</td>
                                                        <td class="text-end report-mono-col">{!! $fmt($row['tax_withheld'] ?? $row['total_tax_due'] ?? $row['tax_due'] ?? 0) !!}</td>
                                                    </tr>
                                                @endforeach
                                            @endif
                                        @endforeach
                                    </tbody>
                                @endif
                                <tbody>
                                    @php $hasAnyRows = false; @endphp
                                    @foreach ($periods as $pi => $period)
                                        @php
                                            $rows = collect(data_get($periodPrefills, $pi.'.qap_rows', []))->values();
                                            $rowCount = $rows->count();
                                            if ($rowCount > 0) {
                                                $hasAnyRows = true;
                                            }
                                        @endphp
                                        @if ($rowCount > 0)
                                            <tr>
                                                <td colspan="12" class="fw-semibold">
                                                    {{ $period['label'] ?? 'Quarter' }}
                                                    <span class="text-muted fw-normal ms-2">({{ $rowCount }} {{ $rowCount === 1 ? 'entry' : 'entries' }})</span>
                                                </td>
                                            </tr>
                                            @foreach ($rows as $row)
                                                @php
                                                    $month = $row['month'] ?? '';
                                                    $month = $month !== '' ? \Illuminate\Support\Str::title(substr((string) $month, 0, 3)) : '';
                                                @endphp
                                                <tr>
                                                    <td class="text-center">{{ $month }}</td>
                                                    <td class="text-center">{{ $row['seq'] ?? '' }}</td>
                                                    <td class="text-center">{{ $row['tin'] ?? '' }}</td>
                                                    <td class="text-center">{{ $row['corporation'] ?? $row['registered_name'] ?? '' }}</td>
                                                    <td class="text-center">{{ $row['last_name'] ?? '' }}</td>
                                                    <td class="text-center">{{ $row['first_name'] ?? '' }}</td>
                                                    <td class="text-center">{{ $row['middle_name'] ?? '' }}</td>
                                                    <td>{{ $row['atc'] ?? '' }}</td>
                                                    <td>{{ $row['details'] ?? $row['nature_of_income_payment'] ?? '' }}</td>
                                                    <td class="text-end report-mono-col">{!! $fmt($row['tax_base'] ?? $row['total_tax_base'] ?? 0) !!}</td>
                                                    <td class="text-center">{{ $row['tax_rate'] ?? '' }}</td>
                                                    <td class="text-end report-mono-col">{!! $fmt($row['tax_withheld'] ?? $row['total_tax_due'] ?? $row['tax_due'] ?? 0) !!}</td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    @endforeach
                                    @if (! $hasAnyRows)
                                        <tr>
                                            <td colspan="12" class="text-center py-3 text-muted">No entries for the selected period.</td>
                                        </tr>
                                    @endif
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
        'url' => route('portal.tax-reports.quarterly-alphalist-of-payees.export', [
            'year' => $selectedYear ?? now()->year,
            'posting_status' => $postingStatus ?? 'Posted',
        ]),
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
            'route' => route('portal.tax-reports.quarterly-alphalist-of-payees'),
            'hideListedStatus' => true,
            'hideDateRange' => true,
            'hasYearSelect' => true,
            'yearSelectName' => 'year',
            'yearSelectLabel' => 'Select Year',
            'yearSelectValue' => $selectedYear ?? request('year', now()->year),
            'hasPostingStatusFilter' => true,
        ])
    </div>
</div>
@endsection
