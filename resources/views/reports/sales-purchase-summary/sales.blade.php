@extends('_layouts.'.userside())

@section('title', $organization->name.' Summary of Sales (SLS)')
@include('reports.aging-report.ar-layout')

@section('header-actions')
<div class="d-flex col-auto ms-auto align-items-center">
    <a class="btn {{ request()->filled('month') ? 'btn-primary' : 'btn-outline-primary' }}"
        data-bs-toggle="offcanvas" href="#filtercanvas" role="button" aria-controls="filtercanvas">
        <i class="ti ti-filter icon mx-0"></i>
    </a>
    <div class="dropdown ps-2">
        <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
            <i class="ti ti-file-export me-2 icon"></i> Export
        </button>
        <div class="dropdown-menu dropdown-menu-end">
            <a class="dropdown-item" data-bs-target="#entity-export" data-bs-toggle="modal">
                <i class="ti ti-file-type-xls icon me-2"></i> Excel
            </a>
        </div>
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
    <h3 class="fw-normal mb-2">Summary of Sales (SLS)</h3>
    <div class="card mb-3" id="form-printable">
        <div class="table-responsive">
            <table class="table card-table table-vcenter text-nowrap datatable">
                <thead>
                    <tr>
                        <th class="dtheader">Taxable Month</th>
                        <th class="dtheader text-center">Sequence No</th>
                        <th class="dtheader">TIN</th>
                        <th class="dtheader">Entry</th>
                        <th class="dtheader">Street/Brgy</th>
                        <th class="dtheader">City/Municipality</th>
                        <th class="dtheader text-end">Gross Sales (net of VAT)</th>
                        <th class="dtheader text-end">Taxable Sales</th>
                        <th class="dtheader text-end">Exempt Sales</th>
                        <th class="dtheader text-end">Zero Rated</th>
                        <th class="dtheader text-end">Output Tax</th>
                        <th class="dtheader text-end">Tax Rate</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $row)
                        <tr>
                            <td>{{ $row['taxable_month'] }}</td>
                            <td>{{ $row['sequence_no'] }}</td>
                            <td>{{ $row['tin'] }}</td>
                            <td>{{ $row['entry'] }}</td>
                            <td>{{ $row['street_brgy'] }}</td>
                            <td>{{ $row['city_municipality'] }}</td>
                            <td class="text-end report-mono-col">{{ numReport($row['gross_sales']) }}</td>
                            <td class="text-end report-mono-col">{{ numReport($row['taxable_sales']) }}</td>
                            <td class="text-end report-mono-col">{{ numReport($row['exempt_sales']) }}</td>
                            <td class="text-end report-mono-col">{{ numReport($row['zero_rated_sales']) }}</td>
                            <td class="text-end report-mono-col">{{ numReport($row['output_tax']) }}</td>
                            <td class="text-end">{{ $row['tax_rate'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center">
                                @include('_partials.empty-state')
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('modals')
    @include('_partials.modals.export', [
        'url' => route('portal.sales-purchase-summaries.exportSls', ['month' => $month->format('Y-m')]),
    ])
@endsection

@push('report-filters')
    @livewire('reports.filter-components.month-input', [
        'label_name' => 'Taxable Month',
        'name' => 'month',
    ])
@endpush

@section('offcanvas')
<div class="offcanvas offcanvas-end" id="filtercanvas" tabindex="-1">
    <div class="offcanvas-header">
        <h2 class="offcanvas-title">Filter</h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <form action="{{ url()->current() }}" method="GET">
            @csrf
            @stack('report-filters')
            <div class="offcanvas-footer border-top mt-3 pt-2">
                <button class="btn btn-outline-secondary" type="reset" data-bs-dismiss="offcanvas">Dismiss</button>
                <button class="btn btn-primary float-end" type="submit" data-bs-dismiss="offcanvas">Generate</button>
            </div>
        </form>
    </div>
</div>
@endsection

