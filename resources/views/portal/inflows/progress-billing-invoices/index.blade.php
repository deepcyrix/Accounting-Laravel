@extends('_layouts.portal')

@section('title', 'Progress Billing Invoices')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/components/table-scroll.css')}}">
@endsection

@section('page-styles')
  @include('_partials.tables.styles.header-dark')
  <style>
    .alert-container .alert{
      width: 448px;
    }
  </style>
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.forms.search')
      @can('create progress-billing-invoices')
      <a href="{{ route('portal.progress-billing-invoices.create') }}" id="create-btn" class="btn btn-primary store-record">
        <i class="ti ti-plus icon"></i>
        New
      </a>
      @endcan
      @canany(['delete progress-billing-invoices','export progress-billing-invoices', 'approver progress-billing-invoices'])
      @include('_partials.drop-actions', [
        // 'xlxs' => '#entity-export',
        'can_approve' => auth()->user()->type === 'backoffice' || auth()->user()->hasPermissionTo('approver progress-billing-invoices'),
        'financial_export' => '#modal-financial-export',
        'recon_export' => '#modal-recon-export',
        'pdf_export' => '#modal-pdf-export',
      ])
      @endcanany
      <a class="btn btn-outline-primary" data-bs-toggle="offcanvas" href="#filtercanvas" role="button" aria-controls="offcanvasEnd"><i class="ti ti-filter icon mx-0"></i>
      </a>
      @canany(['delete progress-billing-invoices','restore progress-billing-invoices','permanent-delete progress-billing-invoices'])
      <a id="archive-btn" href="{{ route('portal.progress-billing-invoices.archives') }}" class="btn btn-outline-primary">
        <i class="ti ti-archive icon mx-0"></i>
      </a>
      @endcanany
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
  @widget('progress_billing_invoice')
  @include('_partials.alert-filter', ['allowedQueryParams' => [
    ['display' => 'Search', 'paramName' => 'search'],
    ['display' => 'Status',      'paramName' => 'status'],
    ['display' => 'Date Range',  'paramName' => 'daterange'],
    ['display' => 'Journal Entry Status',  'paramName' => 'has_journal_entry'],
    ['display' => 'Bank Recon Status',  'paramName' => 'recon_status']
  ]])
  {{-- @include('_partials.alert-filter') --}}
  <div id="tag_container">
    @include('portal.inflows.progress-billing-invoices.table')
  </div>
</div>
@endsection

@section('modals')
<x-modal.bulk-action id="batch-approve" bulkids="bulkids" color="success" icon="ti ti-fingerprint"
message="Do you really want to approve the selected entries?" button="Approve">
  <form id="bulk-approve-form" action="{{ route('portal.progress-billing-invoices.batchApprove', array_merge(request()->all())) }}"
    method="POST" enctype="multipart/form-data">
    @csrf
</x-modal.bulk-action>
@include('_partials.modals.batch-delete', ['url' => route('portal.progress-billing-invoices.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Progress Billing Invoice'])
@include('_partials.modals.export', [
  'url' => route(userside(). '.progress-billing-invoices.export', array_merge(request()->all())),
  'modal_id' => 'modal-financial-export',
])
@include('_partials.modals.export', [
  'url' => route(userside(). '.progress-billing-invoices.exportBankRecon', array_merge(request()->all())),
  'modal_id' => 'modal-recon-export',
])

@include('_partials.modals.export', [
  'url' => route(userside(). '.progress-billing-invoices.exportZip', array_merge(request()->all())),
  'modal_id' => 'modal-pdf-export',
  'file_type' => 'PDF',
  'message' => 'Do you really want to export the selected entries as PDF?',
  'note_message' => 'This will generate a PDF for each selected progress billing invoice and compile them into a zip file for download.',
  'has_selected_entries' => true,
  'options' => documentStampExportOptions('progress-billing-invoices'),
])
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="filtercanvas" data-bs-focus="false" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel">Filter</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    @include('components.side-filter', [
      'route' => route('portal.progress-billing-invoices.index'), 
      'listedStatus' => $listedStatus,
      'hasJournalFilter' => true,
      'hasBankReconStatus' => true,
      'hasApprover' => true,
      'hasReviewer' => true,
      'permissionModule' => 'progress-billing-invoices'
    ])
  </div>
</div>
@endsection

@section('vendor-scripts')
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.tables.ajax-table-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')
@include('_partials.calendar-js')
@include('_partials.copy-row-js')
@endsection
