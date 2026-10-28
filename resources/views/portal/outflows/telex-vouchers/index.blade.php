@extends('_layouts.portal')

@section('title', 'Telex Vouchers')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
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
      @can('create telex-vouchers')
      <a href="{{ route('portal.telex-vouchers.create') }}" class="btn btn-primary store-record">
        <i class="ti ti-plus icon"></i>
        New
      </a>
      @endcan
      @canany(['delete telex-vouchers','export telex-vouchers', 'approver telex-vouchers'])
        @include('_partials.drop-actions', [
          'can_approve' => auth()->user()->type === 'backoffice' || auth()->user()->hasPermissionTo('approver telex-vouchers'),
          'financial_export' => '#modal-financial-export',
          'recon_export' => '#modal-recon-export',
          'pdf_export' => '#modal-pdf-export',
        ])
      @endcanany
      <a class="btn btn-outline-primary" data-bs-toggle="offcanvas" href="#filtercanvas" role="button" aria-controls="offcanvasEnd"><i class="ti ti-filter icon mx-0"></i>
      </a>
      @canany(['delete telex-vouchers','restore telex-vouchers','permanent-delete telex-vouchers'])
      <a href="{{ route('portal.telex-vouchers.archives') }}" id="archive-btn" class="btn btn-outline-primary">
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
  @widget('telex_voucher')
  @include('_partials.alert-filter', ['allowedQueryParams' => [
    ['display' => 'Search', 'paramName' => 'search'],
    ['display' => 'Status',      'paramName' => 'status'],
    ['display' => 'Date Range',  'paramName' => 'daterange'],
    ['display' => 'Journal Entry Status',  'paramName' => 'has_journal_entry'],
    ['display' => 'Bank Recon Status',  'paramName' => 'recon_status'],
    ['display' => 'Has Voucher',  'paramName' => 'has_voucher'],
    ['display' => 'Has Approver',  'paramName' => 'has_approver'],
    ['display' => 'Has Reviewer',  'paramName' => 'has_reviewer'],
  ], 'includesListedStatus' => true])
  <div id="tag_container">
    @include('portal.outflows.telex-vouchers.table')
  </div>
</div>
@endsection

@section('modals')

<x-modal.bulk-action id="batch-approve" bulkids="bulkids" color="success" icon="ti ti-fingerprint"
message="Do you really want to approve the selected entries?" button="Approve">
  <form id="bulk-approve-form" action="{{ route('portal.telex-vouchers.batchApprove', array_merge(request()->all())) }}"
    method="POST" enctype="multipart/form-data">
    @csrf
</x-modal.bulk-action>

@include('_partials.modals.batch-delete', ['url' => route('portal.telex-vouchers.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Telex Voucher'])
@include('_partials.modals.export', [
  'url' => route(userside(). '.telex-vouchers.export', array_merge(request()->all())),
  'modal_id' => 'modal-financial-export',
])

@include('_partials.modals.export', [
  'url' => route(userside(). '.telex-vouchers.exportBankRecon', array_merge(request()->all())),
  'modal_id' => 'modal-recon-export',
])

@include('_partials.modals.export', [
  'url' => route(userside(). '.telex-vouchers.exportZip', array_merge(request()->all())),
  'modal_id' => 'modal-pdf-export',
  'file_type' => 'PDF',
  'message' => 'Do you really want to export the selected entries as PDF?',
  'note_message' => 'This will generate a PDF for each selected telex voucher and compile them into a zip file for download.',
  'has_selected_entries' => true,
  'options' => documentStampExportOptions('telex-vouchers'),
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
      'listedStatus' => $listedStatus,
      'hasJournalFilter' => true,
      'hasBankReconStatus' => true,
      'hasApprover' => isApprovalPolicyEnabledForDocType('telex-vouchers') ?? true,
      'hasReviewer' => isApprovalPolicyEnabledForDocType('telex-vouchers') ?? true,
      'permissionModule' => 'telex-vouchers'
    ])
  </div>
</div>
@endsection

@section('vendor-scripts')
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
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
