@extends('_layouts.portal')

@section('title', 'Cash Advances')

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
  <style>
    .table {
        overflow: auto;
    }
    .table th:first-child,
    .table th:nth-child(2),
    .table td:first-child,
    .table td:nth-child(2) {
        position: sticky;
        left: 0;
        background-color: #fff;
    }
  </style>
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.forms.search')
      @can('create cash-advances')
      @include('_particles.ca-multi-new', ['side' => 'portal'])
      @endcan
      @canany(['delete cash-advances','export cash-advances', 'approver cash-advances'])
      @include('_partials.drop-actions', [
        'xlxs' => '#entity-export',
        'can_approve' => auth()->user()->type === 'backoffice' || auth()->user()->hasPermissionTo('approver cash-advances'),
        'pdf_export' => '#modal-pdf-export',
      ])
      @endcanany
      <a class="btn btn-outline-primary" data-bs-toggle="offcanvas" href="#filtercanvas" role="button" aria-controls="offcanvasEnd"><i class="ti ti-filter icon mx-0"></i>
      </a>
      @canany(['delete cash-advances','restore cash-advances','permanent-delete cash-advances'])
      <a id="archive-btn" href="{{ route('portal.cash-advances.archives') }}" id="archive-btn" class="btn btn-outline-primary">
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
  @widget('cash_advances')
  @include('_partials.alert-filter', ['allowedQueryParams' => [
    ['display' => 'Search', 'paramName' => 'search'],
    ['display' => 'Status',      'paramName' => 'status'],
    ['display' => 'Date Range',  'paramName' => 'daterange'],
    ['display' => 'Journal Entry Status',  'paramName' => 'has_journal_entry'],
    ['display' => 'Has Voucher',  'paramName' => 'has_voucher'],
    [
      'display' => 'Cash Advance Liquidation Requirement',
      'paramName' => 'requirements_satisfied',
      'valueLabels' => ['true' => 'Satisfied', 'false' => 'Not Satisfied'],
    ],
    ['display' => 'Has Approver',  'paramName' => 'has_approver'],
    ['display' => 'Has Reviewer',  'paramName' => 'has_reviewer'],
  ], 'includesListedStatus' => true])
  <div id="tag_container">
    @include('portal.outflows.cash-advances.table')
  </div>
</div>
@endsection

@section('modals')

<x-modal.bulk-action id="batch-approve" bulkids="bulkids" color="success" icon="ti ti-fingerprint"
message="Do you really want to approve the selected entries?" button="Approve">
  <form id="bulk-approve-form" action="{{ route('portal.cash-advances.batchApprove', array_merge(request()->all())) }}"
    method="POST" enctype="multipart/form-data">
    @csrf
</x-modal.bulk-action>

@include('_partials.modals.batch-delete', ['url' => route('portal.cash-advances.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Cash Advance'])
@include('_partials.modals.export', ['url' => route(userside(). '.cash-advances.export', array_merge(request()->all()))])

@include('_partials.modals.export', [
  'url' => route(userside(). '.cash-advances.exportZip', array_merge(request()->all())),
  'modal_id' => 'modal-pdf-export',
  'file_type' => 'PDF',
  'message' => 'Do you really want to export the selected entries as PDF?',
  'note_message' => 'This will generate a PDF for each selected cash advance and compile them into a zip file for download.',
  'has_selected_entries' => true,
  'options' => documentStampExportOptions('cash-advances'),
])
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="filtercanvas" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel">Filter</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    @include('components.side-filter', [
      'listedStatus' => $listedStatus,
      'hasRequirementsFilter' => true,
      'requirementsFilterLabel' => 'Cash Advance Liquidation Requirement',
      'hasJournalFilter' => true,
      'hasApprover' => isApprovalPolicyEnabledForDocType('cash-advances') ?? true,
      'hasReviewer' => isApprovalPolicyEnabledForDocType('cash-advances') ?? true,
      'permissionModule' => 'cash-advances'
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
