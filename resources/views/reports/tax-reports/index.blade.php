@extends('_layouts.portal')

@section('title', 'Tax Report')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
@include('reports.aging-report.ar-layout')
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

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('portal.tax-reports.form-2550q') }}" class="btn btn-outline-primary">
                            <i class="ti ti-file-text me-1"></i> Form 2550Q
                        </a>
                        <a href="{{ route('portal.tax-reports.form-1702q') }}" class="btn btn-outline-primary">
                            <i class="ti ti-file-text me-1"></i> Form 1702Q
                        </a>
                        <a href="{{ route('portal.tax-reports.form-1601eq') }}" class="btn btn-outline-primary">
                            <i class="ti ti-file-text me-1"></i> Form 1601-EQ
                        </a>
                        @if (Route::has('portal.tax-reports.qap'))
                            <a href="{{ route('portal.tax-reports.qap') }}" class="btn btn-outline-primary">
                                <i class="ti ti-file-text me-1"></i> QAP
                            </a>
                        @endif
                        <a href="{{ route('portal.tax-reports.sawt') }}" class="btn btn-outline-primary">
                            <i class="ti ti-file-text me-1"></i> SAWT
                        </a>
                        @can('view-any', \App\Policies\SalesSummaryReportPolicy::class)
                            <a href="{{ route('portal.tax-reports.summary-of-sales') }}" class="btn btn-outline-primary">
                                <i class="ti ti-file-text me-1"></i> Summary of Sales (SLS)
                            </a>
                        @endcan
                        @can('view-any', \App\Policies\PaymentListingReportPolicy::class)
                            <a href="{{ route('portal.tax-reports.summary-of-purchases') }}" class="btn btn-outline-primary">
                                <i class="ti ti-file-text me-1"></i> Summary of Purchases (SLP)
                            </a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
