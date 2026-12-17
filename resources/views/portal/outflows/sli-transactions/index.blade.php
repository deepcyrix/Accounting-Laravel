@extends('_layouts.portal')

@section('title', 'Summary List of Imports')

@section('page-styles')
  @include('_partials.tables.styles.header-dark')
<style>
  .alert-container .alert{
    width: 448px;
  }
</style>
@endsection

@section('content')
  <div class="container-fluid">
    <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
      @include('_partials.error-alert')
      @include('_partials.warning-alert')
    </div>

    <div class="row mb-3">
      <div class="col">
        <h2 class="page-title"></h2>
      </div>
      <div class="col-auto ms-auto d-flex gap-2">
        @can('export', \App\Models\Outflows\SliTransaction::class)
          <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#sli-export-modal">Export</button>
        @endcan

        @can('import', \App\Models\Outflows\SliTransaction::class)
          <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#sli-import-modal">Import</button>
        @endcan
      </div>
    </div>

    @livewire('outflows.sli-transactions.table')
  </div>
@endsection

@section('modals')
  @can('import', \App\Models\Outflows\SliTransaction::class)
    <div class="modal modal-blur fade" id="sli-import-modal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="{{ route('portal.sli-transactions.import') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-primary"></div>
            <div class="modal-body py-4">
              <h3 class="mt-1">Import Summary List of Imports</h3>
              <h4 class="mt-4">Import Guidelines</h4>
              <ol class="text-start ps-4">
                <li class="mb-2">Use the template below and keep the column headings unchanged. Each row should contain one import entry.</li>
                <li class="mb-2">Enter Taxable Month and other dates as <code>YYYY-MM-DD</code>.</li>
                <li class="mb-2">Enter amounts as non-negative numbers with up to two decimal places. Amount of Charges Before Release from Customs may be left blank.</li>
                <li class="mb-2">Supported formats are XLS, and XLSX. Each import creates new entries; remove any rows that have already been imported.</li>
              </ol>

              <div class="text-center my-3">
                <a
                  class="btn btn-primary"
                  href="{{ asset('doi/import-templates/Sample-Summary-List-of-Imports.xlsx') }}"
                  download="Sample-Summary-List-of-Imports.xlsx"
                >Download Excel Template</a>
              </div>

              <div class="alert alert-important bg-warning-lt">
                <i class="ti ti-alert-triangle icon text-yellow me-1"></i>
                Check the data and column headings before importing. Invalid rows will fail validation.
              </div>

              <label for="sli-import-file" class="form-label required">Import File</label>
              <input
                type="file"
                id="sli-import-file"
                name="import_file"
                class="form-control @error('import_file') is-invalid @enderror"
                accept=".csv,.xls,.xlsx"
                required
              >
              <small class="form-text text-muted">Maximum file size: 30 MB. Supported formats: CSV, XLS, XLSX.</small>
              @error('import_file')
                <div class="text-danger mt-1">{{ $message }}</div>
              @enderror
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary">
                <i class="ti ti-file-import me-1"></i>Import
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  @endcan

  @can('export', \App\Models\Outflows\SliTransaction::class)
    <div class="modal modal-blur fade" id="sli-export-modal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-md modal-dialog-centered">
        <form action="{{ route('portal.sli-transactions.export') }}" method="POST">
          @csrf
          <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-primary"></div>
            <div class="modal-body text-center py-4">
              <i class="ti ti-file-export icon mb-2 text-primary" style="font-size: 2rem"></i>
              <h3>Export Summary List of Imports</h3>
              <p class="text-muted mb-0">Download all Summary List of Imports records as an Excel file.</p>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary">
                <i class="ti ti-download me-1"></i>Export
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  @endcan
@endsection
