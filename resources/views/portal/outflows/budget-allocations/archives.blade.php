@extends('_layouts.portal')

@section('title', 'Archived Budget Allocation')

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
      @canany('batch-permanent-delete budget-allocations', 'batch-restore budget-allocations')
      @include('_partials.drop-actions-archives')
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
  <div id="tag_container">
    @include('portal.outflows.budget-allocations.new-table', [
      'isArchive' => true
    ])
  </div>
</div>
@endsection

@section('modals')
<div class="modal modal-blur fade" id="batch-delete" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <form id="batch-approve-form" action="{{ route('portal.budget-allocations.batchForceDelete') }}" method="POST" enctype="multipart/form-data">
    @csrf
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-danger"></div>
        <div class="modal-body text-center py-4">
          <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
          <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
          <h3>Are you sure?</h3>
          <div class="text-muted">Be careful!<br> Do you really want to remove <span class="idLength"></span> items?<br> This action can be undone in archive if you have permission.</div>
          <input type="hidden" name="bulkids" id="bulkids" required>
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                  Cancel
                </a></div>
              <div class="col"><button type="submit" class="btn btn-danger w-100" data-bs-dismiss="modal">
                  <i class="ti ti-trash me-1"></i>Delete <span class="idLength mx-1"></span> items
                </button></div>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>

<x-modal.bulk-action id="batch-restore" bulkids="bulkids" color="primary" icon="ti ti-repeat"
message="Do you really want to restore the selected entries?" button="Restore">
  <form id="bulk-restore-form" action="{{ route('portal.budget-allocations.batchRestore') }}"
  method="POST" enctype="multipart/form-data">
    @csrf
</x-modal.bulk-action>

<!--RESTORE MODAL -->
<x-modal.restore id="entity-restore" form="entity-restore-form">
  <!--message variable optional message="message" -->
</x-modal.restore>

@include('_partials.modals.delete', ['entity' => 'Budget Allocation'])

<!-- Restore Confirmation Modal (Item) -->
<div class="modal fade" id="restoreConfirmModal" tabindex="-1" role="dialog" aria-modal="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirm Restoration</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Are you sure you want to restore this record? This action cannot be undone.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn me-auto" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="confirmRestoreBtn">Restore</button>
      </div>
    </div>
  </div>
</div>

@endsection

@section('offcanvas')
@endsection

@section('vendor-scripts')
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.tables.ajax-table-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')

<script>
  let selectedComponentKey = null;
  let selectedItemId = null;

  // When restore icon is clicked, store the item id
  document.addEventListener('click', function (e) {
    if (e.target.closest('.restore-record')) {
      selectedComponentKey = e.target.closest('.restore-record').dataset.component_key;
      selectedItemId = e.target.closest('.restore-record').dataset.itemId;
    }
  });

  // When confirmed, dispatch to the specific Livewire component
  $('#confirmRestoreBtn').on('click', function(e) {
    if (selectedComponentKey && selectedItemId) {
      Livewire.dispatch(`restoreRecord.${selectedComponentKey}`, [selectedItemId]);
      selectedComponentKey = null;
      selectedItemId = null;
      $('#restoreConfirmModal').modal('hide');
    }
  });
</script>
@endsection
