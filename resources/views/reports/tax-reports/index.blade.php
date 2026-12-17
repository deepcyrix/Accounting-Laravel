@extends('_layouts.portal')

@section('title', 'Tax Reports')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
@include('reports.aging-report.ar-layout')
<style>
    .bir-form-card {
        border: 1px solid #e9ecef;
        box-shadow: none;
    }
    .bir-form-card .card-header {
        background: #f8fafc;
        border-bottom: 1px solid #e9ecef;
        padding: 0.9rem 1.25rem;
    }
    .bir-form-card .card-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 0.15rem;
    }
    .bir-form-card .card-subtitle {
        font-size: 0.8125rem;
        color: #6c757d;
    }
    .bir-form-label {
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #6c757d;
        margin-bottom: 0.75rem;
    }
    .bir-report-link {
        min-width: 220px;
        text-align: left;
    }
</style>
@endsection

@section('header-actions')
<div class="d-flex col-auto ms-auto align-items-center">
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

    {{-- BIR Form 2550-Q --}}
    <div class="row mb-3">
        <div class="col-12">
            <div class="card bir-form-card">
                <div class="card-header">
                    <h3 class="card-title">BIR Form 2550-Q</h3>
                    <div class="card-subtitle">Quarterly Value-Added Tax Return</div>
                </div>
                <div class="card-body">
                    <div class="bir-form-label">Available Reports</div>
                    <div class="d-flex flex-wrap" style="gap: 0.5rem;">
                        <a href="{{ route('portal.tax-reports.form-2550q') }}" class="btn btn-outline-secondary bir-report-link">
                            <i class="ti ti-file-text me-1 text-muted"></i> 2550-Q
                        </a>
                        @can('view-any', \App\Policies\SalesSummaryReportPolicy::class)
                            <a href="{{ route('portal.tax-reports.summary-of-sales') }}" class="btn btn-outline-secondary bir-report-link">
                                <i class="ti ti-list-details me-1 text-muted"></i> Summary of Sales (SLS)
                            </a>
                        @endcan
                        @can('view-any', \App\Policies\PaymentListingReportPolicy::class)
                            <a href="{{ route('portal.tax-reports.summary-of-purchases') }}" class="btn btn-outline-secondary bir-report-link">
                                <i class="ti ti-list-details me-1 text-muted"></i> Summary of Purchases (SLP)
                            </a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- BIR Form 1702 --}}
    <div class="row mb-3">
        <div class="col-12">
            <div class="card bir-form-card">
                <div class="card-header">
                    <h3 class="card-title">BIR Form 1702</h3>
                    <div class="card-subtitle">Income Tax Return for Corporations (Quarterly/Annual) and supporting alphalist</div>
                </div>
                <div class="card-body">
                    <div class="bir-form-label">Available Reports</div>
                    <div class="d-flex flex-wrap" style="gap: 0.5rem;">
                        <a href="{{ route('portal.tax-reports.form-1702q') }}" class="btn btn-outline-secondary bir-report-link">
                            <i class="ti ti-file-text me-1 text-muted"></i> 1702-Q
                        </a>
                        <a href="{{ route('portal.tax-reports.form-1702rt') }}" class="btn btn-outline-secondary bir-report-link">
                            <i class="ti ti-file-text me-1 text-muted"></i> 1702-RT
                        </a>
                        <a href="{{ route('portal.tax-reports.summary-alphalist-of-withholding-taxes') }}" class="btn btn-outline-secondary bir-report-link">
                            <i class="ti ti-list-details me-1 text-muted"></i> SAWT (Summary Alphalist of Withholding Taxes)
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- BIR Form 1601-EQ --}}
    <div class="row mb-3">
        <div class="col-12">
            <div class="card bir-form-card">
                <div class="card-header">
                    <h3 class="card-title">BIR Form 1601-EQ</h3>
                    <div class="card-subtitle">Quarterly Remittance Return of Creditable Income Taxes Withheld (Expanded)</div>
                </div>
                <div class="card-body">
                    <div class="bir-form-label">Available Reports</div>
                    <div class="d-flex flex-wrap" style="gap: 0.5rem;">
                        <a href="{{ route('portal.tax-reports.form-1601eq') }}" class="btn btn-outline-secondary bir-report-link">
                            <i class="ti ti-file-text me-1 text-muted"></i> 1601-EQ
                        </a>
                        @if (Route::has('portal.tax-reports.quarterly-alphalist-of-payees'))
                            <a href="{{ route('portal.tax-reports.quarterly-alphalist-of-payees') }}" class="btn btn-outline-secondary bir-report-link">
                                <i class="ti ti-list-details me-1 text-muted"></i> QAP (Quarterly Alphalist of Payees)
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
