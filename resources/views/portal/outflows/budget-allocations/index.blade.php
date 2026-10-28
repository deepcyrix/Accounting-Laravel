@extends('_layouts.portal')

@section('title', 'Budget Allocations')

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
      @can('create budget-allocations')
      {{-- <a href="{{ route('portal.budget-allocations.create') }}" class="btn btn-primary store-record">
        <i class="ti ti-plus icon"></i>
        New
      </a> --}}
      @include('_particles.ba-multi-new', ['side' => 'portal'])
      @endcan
      @canany(['delete budget-allocations','export budget-allocations'])
        @include('_partials.drop-actions', [
          'financial_export' => '#modal-financial-export',
          'recon_export' => '#modal-recon-export',
          'pdf_export' => '#modal-pdf-export',
        ])
      @endcanany
      <a class="btn btn-outline-primary" data-bs-toggle="offcanvas" href="#filtercanvas" role="button" aria-controls="offcanvasEnd"><i class="ti ti-filter icon mx-0"></i>
      </a>
      @canany(['delete budget-allocations','restore budget-allocations','permanent-delete budget-allocations'])
      <a id="archive-btn" href="{{ route('portal.budget-allocations.archives') }}" id="archive-btn" class="btn btn-outline-primary">
        <i class="ti ti-archive icon mx-0"></i>
      </a>
      @endcanany
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1100">
    <div id="livewireToast" class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body fw-medium"></div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
    </div>
  </div>
<div class="alert-container d-flex justify-content-end p-0" id="alert-con">
  @include('_partials.error-alert')
  @include('_partials.warning-alert')
  @include('_partials.danger-alert')
  @include('_partials.info-alert')
</div>
  @widget('budget_allocation_widget')
  @include('_partials.alert-filter', ['allowedQueryParams' => [
    ['display' => 'Search', 'paramName' => 'search'],
    ['display' => 'Status',      'paramName' => 'status'],
    ['display' => 'Date Range',  'paramName' => 'daterange'],
    ['display' => 'Journal Entry Status',  'paramName' => 'has_journal_entry'],
    ['display' => 'Bank Recon Status',  'paramName' => 'recon_status']
  ], 'includesListedStatus' => true])
  <div id="tag_container">
    @include('portal.outflows.budget-allocations.new-table', [
      'isArchive' => false
    ])
  </div>
</div>
@endsection

@section('modals')
@include('_partials.modals.batch-delete', ['url' => route('portal.budget-allocations.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Budget Allocation Period'])
@include('_partials.modals.export', [
  'url' => route(userside(). '.budget-allocations.export', array_merge(request()->all())),
  'modal_id' => 'modal-financial-export',
])

@include('_partials.modals.export', [
  'url' => route(userside(). '.budget-allocations.exportBankRecon', array_merge(request()->all())),
  'modal_id' => 'modal-recon-export',
])

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" role="dialog" aria-modal="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirm Deletion</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Are you sure you want to delete this record? This action cannot be undone.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn me-auto" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
      </div>
    </div>
  </div>
</div>

@include('_partials.modals.export', [
  'url' => route(userside(). '.budget-allocations.exportZip', array_merge(request()->all())),
  'modal_id' => 'modal-pdf-export',
  'file_type' => 'PDF',
  'message' => 'Do you really want to export the selected entries as PDF?',
  'note_message' => 'This will generate a PDF for each selected disbursement voucher and compile them into a zip file for download.',
  'has_selected_entries' => true,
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
    ])
  </div>
</div>
@endsection

@section('vendor-scripts')
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
@include('_partials.amount-masking-repeater-js')
@include('_partials.amount-masking-js')
@endsection

@section('page-scripts')
@include('_partials.checkbox-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')
@include('_partials.calendar-js')
@include('_partials.amount-masking-repeater-js')
@include('_partials.amount-masking-js')
@include('_partials.copy-row-js')


<script>
  let selectedComponentKey = null;
  let selectedItemId = null;

  // When delete icon is clicked, store the item id
  document.addEventListener('click', function (e) {
    if (e.target.closest('.delete-record')) {
      selectedComponentKey = e.target.closest('.delete-record').dataset.component_key;
      selectedItemId = e.target.closest('.delete-record').dataset.itemId;
    }
  });

  // When confirmed, dispatch to the specific Livewire component
  $('#confirmDeleteBtn').on('click', function(e) {
    if (selectedComponentKey && selectedItemId) {
      Livewire.dispatch(`deleteRecord.${selectedComponentKey}`, [selectedItemId]);
      selectedComponentKey = null;
      selectedItemId = null;
      $('#deleteConfirmModal').modal('hide');
    }
  });
</script>

@endsection
