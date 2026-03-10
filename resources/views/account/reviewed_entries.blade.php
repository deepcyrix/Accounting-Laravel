@extends('_layouts.' . userside())

@section('title', 'Account Reviewed Entries')

@section('page-styles')
<link rel="stylesheet" href="{{ asset('doi/css/styles/pages/timeline.css') }}">
@include('_partials.tables.styles.header-dark')
<style>
  .alert-container .alert {
    width: 448px;
    margin-bottom: 0px;
  }
  .heading-with-export {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1rem;
  }
  .heading-with-export h2 {
    margin-bottom: 0;
  }
</style>
@endsection

@section('header-actions')
<div class="d-flex col-auto ms-auto align-items-center">
  <div class="alert-container d-flex justify-content-end p-0 ps-2" id="alert-con">
    @include('_partials.error-alert')
    @include('_partials.warning-alert')
    @include('_partials.danger-alert')
    @include('_partials.info-alert')
  </div>
</div>
@endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="row g-0">
      <div class="col-3 d-md-block border-end">
        @include('account.partials.settings-sidemenu')
      </div>

      <div class="col d-flex flex-column">
        <div class="card-body">
          <div class="heading-with-export">
            <h2 class="mt-1 mb-4">Reviewed Entries</h2>

            {{-- Export Dropdown --}}
            <div class="dropdown">
              <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
                <i class="ti ti-file-export me-2 icon"></i> Export
              </button>
              <div class="dropdown-menu dropdown-menu-end">
                <a class="dropdown-item" data-bs-target="#account-reviewed-export" data-bs-toggle="modal">
                  <i class="ti ti-file-type-xls icon me-2"></i> Excel
                </a>
              </div>
            </div>
          </div>

          <p class="text-muted mb-4">These are the records you've reviewed across different modules.</p>

          {{-- Add Alpine.js wrapper to capture Livewire events --}}
          <div
            x-data="{
              filters: { selectedModule: '', startDate: '', endDate: '' },
              init() {
                // Listen for Livewire events
                Livewire.on('review-filters-updated', (data) => {
                  this.filters = data;

                  // Update hidden form fields in the modal
                  const moduleInput = document.querySelector('input[name=\"selected_module\"]');
                  const startDateInput = document.querySelector('input[name=\"start_date\"]');
                  const endDateInput = document.querySelector('input[name=\"end_date\"]');

                  if (moduleInput) moduleInput.value = data.selectedModule || '';
                  if (startDateInput) startDateInput.value = data.startDate || '';
                  if (endDateInput) endDateInput.value = data.endDate || '';
                });
              }
            }"
          >
            @livewire('masterlist.reviewed-log.reviewed-log-table',['table_type' => 'user_based'])
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('modals')
{{-- Export Modal for Account Reviewed Entries --}}
<div class="modal fade" id="account-reviewed-export" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="account-reviewed-export-label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form action="{{ route('account.reviewedEntries.export') }}" method="POST">
        @csrf

        <div class="modal-header">
          <h5 class="modal-title" id="account-reviewed-export-label">Export Your Reviewed Entries</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label for="file_name" class="form-label">File Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="file_name" name="file_name" required placeholder="Enter file name">
          </div>

          <div class="mb-3">
            <small class="text-muted">
              <i class="ti ti-info-circle me-1"></i>
              The export will include records based on your current filters (module and date range).
            </small>
          </div>

          {{-- Hidden fields to store filter values from Livewire --}}
          <input type="hidden" name="selected_module" value="">
          <input type="hidden" name="start_date" value="">
          <input type="hidden" name="end_date" value="">
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">
            <i class="ti ti-file-export me-2"></i> Export
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script>

{{-- Add this script to handle Livewire events --}}
<script>
  document.addEventListener('livewire:init', function() {
    console.log('Livewire initialized for account reviewed entries');

    // Capture Livewire events
    Livewire.on('review-filters-updated', (data) => {
      console.log('Review filters updated:', data);

      // Update hidden form fields
      const moduleInput = document.querySelector('input[name="selected_module"]');
      const startDateInput = document.querySelector('input[name="start_date"]');
      const endDateInput = document.querySelector('input[name="end_date"]');

      if (moduleInput) moduleInput.value = data.selectedModule || '';
      if (startDateInput) startDateInput.value = data.startDate || '';
      if (endDateInput) endDateInput.value = data.endDate || '';
    });
  });

  // Also update filters when modal is about to show
  document.addEventListener('DOMContentLoaded', function() {
    const exportModal = document.getElementById('account-reviewed-export');
    if (exportModal) {
      exportModal.addEventListener('show.bs.modal', function() {
        // Request current filters from Livewire component
        if (typeof Livewire !== 'undefined') {
          Livewire.emit('request-review-filters');
        }
      });
    }
  });
</script>
@endsection
