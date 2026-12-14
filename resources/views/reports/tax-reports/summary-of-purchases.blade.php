@extends('_layouts.'.userside())

@section('title', $organization->name.' Summary of Purchases (SLP)')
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
    @if ($incompleteCount > 0)
        <div class="alert alert-warning d-flex align-items-center justify-content-between" role="alert">
            <span>
                {{ $incompleteCount }} incomplete {{ $incompleteCount === 1 ? 'entry was' : 'entries were' }}
                excluded because they are missing a TIN or address.
            </span>
            <button class="btn btn-sm btn-outline-warning ms-3" type="button" data-bs-toggle="collapse"
                data-bs-target="#incomplete-data" aria-expanded="false" aria-controls="incomplete-data">
                Show excluded entries
            </button>
        </div>
        <div class="collapse mb-3" id="incomplete-data">
            <div class="card">
                <div class="table-responsive">
                    <table class="table card-table table-vcenter text-nowrap datatable">
                        <thead>
                            <tr>
                                <th>Taxable Month</th>
                                <th>Sequence No</th>
                                <th>TIN</th>
                                <th>Company Name</th>
                                <th>Last Name</th>
                                <th>First Name</th>
                                <th>Middle Name</th>
                                <th>Address</th>
                                <th>Missing Data</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($incompleteRows as $row)
                                <tr>
                                    <td>{{ $row['taxable_month'] }}</td>
                                    <td>{{ $row['sequence_no'] }}</td>
                                    <td>{{ $row['tin'] }}</td>
                                    <td>{{ $row['company_name'] }}</td>
                                    <td>{{ $row['last_name'] }}</td>
                                    <td>{{ $row['first_name'] }}</td>
                                    <td>{{ $row['middle_name'] }}</td>
                                    <td>{{ $row['address'] }}</td>
                                    <td>{{ implode(', ', $row['missing_fields']) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
    <h3 class="fw-normal mb-2">Summary of Purchases (SLP)</h3>
    <div class="card mb-3" id="form-printable">
        <div class="table-responsive">
            <table class="table card-table table-vcenter text-nowrap datatable">
                <thead>
                    <tr>
                        <th class="dtheader">Taxable Month</th>
                        <th class="dtheader text-center">Sequence No</th>
                        <th class="dtheader">TIN</th>
                        <th class="dtheader">Company Name</th>
                        <th class="dtheader">Last Name</th>
                        <th class="dtheader">First Name</th>
                        <th class="dtheader">Middle Name</th>
                        <th class="dtheader">Address</th>
                        <th class="dtheader text-end">Total Purchase (net of VAT)</th>
                        <th class="dtheader text-end">Gross Taxable Purchase</th>
                        <th class="dtheader text-end">Exempt Purchase</th>
                        <th class="dtheader text-end">Zero Rated Purchase</th>
                        <th class="dtheader text-end">Purchase of Service</th>
                        <th class="dtheader text-end">Purchase of Capital Goods</th>
                        <th class="dtheader text-end">Purchase of Other than Capital Goods</th>
                        <th class="dtheader text-end">Input Tax</th>
                        <th class="dtheader text-end">Tax Rate</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $row)
                        <tr>
                            <td>{{ $row['taxable_month'] }}</td>
                            <td>{{ $row['sequence_no'] }}</td>
                            <td>{{ $row['tin'] }}</td>
                            <td>{{ $row['company_name'] }}</td>
                            <td>{{ $row['last_name'] }}</td>
                            <td>{{ $row['first_name'] }}</td>
                            <td>{{ $row['middle_name'] }}</td>
                            <td>{{ $row['address'] }}</td>
                            <td class="text-end report-mono-col">{{ numReport($row['total_purchase']) ?: '0' }}</td>
                            <td class="text-end report-mono-col">{{ numReport($row['gross_taxable_purchase']) ?: '0' }}</td>
                            <td class="text-end report-mono-col">{{ numReport($row['exempt_purchase']) ?: '0' }}</td>
                            <td class="text-end report-mono-col">{{ numReport($row['zero_rated_purchase']) ?: '0' }}</td>
                            <td class="text-end report-mono-col">{{ numReport($row['purchase_of_service']) ?: '0' }}</td>
                            <td class="text-end report-mono-col">{{ numReport($row['purchase_of_capital_goods']) ?: '0' }}</td>
                            <td class="text-end report-mono-col">{{ numReport($row['purchase_of_other_capital_goods']) ?: '0' }}</td>
                            <td class="text-end report-mono-col">{{ numReport($row['input_tax']) ?: '0' }}</td>
                            <td class="text-end">{{ $row['tax_rate'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="18" class="text-center">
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
        'url' => route('portal.tax-reports.summary-of-purchases.export', ['month' => $month->format('Y-m')]),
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

