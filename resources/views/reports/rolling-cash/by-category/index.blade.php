<div id="rcff-report-table" class="row mt-3">
  <div class="col-lg-12">
    <div class="d-flex mb-3">
      <h3 class="fw-normal">By Category Report</h3>
    </div>
    <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
      @include('_partials.error-alert')
      @include('_partials.warning-alert')
      @include('_partials.danger-alert')
      @include('_partials.info-alert')
    </div>
    <div class="card mb-4">
      <div class="table-responsive">
        @include('reports.rolling-cash.by-category.table')
      </div>
    </div>
  </div>
</div>

@push('modals-push')
  @include('_partials.modals.delete', ['entity' => 'Report'])

  <!-- Edit Form -->
  <div class="modal modal-right fade" id="entity-add" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title" id="offcanvasEndLabel"><span id="form-title">Update Report Details</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
          <div class="modal-body">
            @csrf
            @method('PATCH')

            <div class="mb-3">
              <label class="form-label required">Name</label>
              <input type="text" class="form-control" name="name" id="report_name" placeholder="e.g. Geographical" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Description <span class="form-label-description">(optional)</span></label>
              <textarea class="form-control" name="description" id="report_description" rows="3" placeholder="Describe this report's categorization..."></textarea>
            </div>

            <!-- Category -->
            <div class="mb-3">
              <label class="form-label required">Categories <span class="form-label-description">(Select at least one category)</span></label>
              @livewire('core.category.forms.checkbox-select',[
                'isDisablingChild' => true
              ])
            </div>

          </div>
          <div class="modal-footer">
            <button id="form-submit-btn" class="btn flex-grow-1 btn-primary me-auto" type="submit">
              Save
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Export PDF Modal -->
  <div class="modal fade" id="exportPdfModal" tabindex="-1" aria-labelledby="exportPdfModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form method="POST" action="{{ route('portal.rolling-cashflow.export-pdf', array_merge(request()->all(), ['type' => $type])) }}" class="modal-content">
        @csrf
        {{-- @foreach(request()->all() as $key => $value)
          @if(is_array($value))
            @foreach($value as $subValue)
              <input type="hidden" name="{{ $key }}[]" value="{{ $subValue }}">
            @endforeach
          @else
            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
          @endif
        @endforeach --}}

        <div class="modal-header">
          <h5 class="modal-title" id="exportPdfModalLabel">Export Report to PDF</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">

          <div class="mb-3">
            <label class="form-label required">File Name</label>
            <div class="input-group custom-file-button">
              <input type="text" name="file_name" id="file_name" class="form-control" required>
            </div>
          </div>

          <div class="mb-3">
            <label for="reportSelect" class="form-label required">Select Report</label>
            <select name="custom_report" id="reportSelect" class="form-select select2" required>
              <option value="" disabled selected>Select a Report</option>
              @foreach ($custom_reports as $report)
                <option value="{{ encrypt($report->id) }}">{{ $report->label_name }}</option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label class="form-check form-switch">
              <input 
                class="form-check-input" 
                type="checkbox" 
                name="has_breakdowns_pdf"
                value="1"
              >
              <span class="form-check-label">Include Breakdowns?</span>
            </label>
          </div>

        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">
            <i class="ti ti-file-type-pdf me-1"></i> Generate PDF
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Export Excel Modal -->
  <div class="modal fade" id="exportExcelModal" tabindex="-1" aria-labelledby="exportExcelModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form method="POST" action="{{ route('portal.rolling-cashflow.export', array_merge(request()->all(), ['type' => $type])) }}" class="modal-content" enctype="multipart/form-data">
        @csrf

        <div class="modal-header">
          <h5 class="modal-title" id="exportExcelModalLabel">Export Report to Excel</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">

          <div class="mb-3">
            <label class="form-label required">File Name</label>
            <div class="input-group custom-file-button">
              <input type="text" name="file_name" id="file_name" class="form-control" required>
            </div>
          </div>

          <div class="mb-3">
            <label for="reportSelect" class="form-label required">Select Report</label>
            <select name="custom_report" id="reportSelect2" class="form-select select2" required>
              <option value="" disabled selected>Select a Report</option>
              @foreach ($custom_reports as $report)
                <option value="{{ encrypt($report->id) }}">{{ $report->label_name }}</option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label class="form-check form-switch">
              {{-- <input type="hidden" name="has_breakdowns_excel" value="false"> --}}
              <input 
                class="form-check-input" 
                type="checkbox" 
                name="has_breakdowns_excel"
              >
              <span class="form-check-label">Include Breakdowns?</span>
            </label>
          </div>

        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">
            <i class="ti ti-file-type-xml me-1"></i> Export Excel
          </button>
        </div>
      </form>
    </div>
  </div>


@endpush

@push('scripts')
  @include('_partials.modals.delete-js')
  <script type="text/javascript">
    // Select2 initializations
    $('#reportSelect').select2({
      width: '100%',
      dropdownParent: $('#exportPdfModal')
    });
  </script>

  <script type="text/javascript">
    // Select2 initializations
    $('#reportSelect2').select2({
      width: '100%',
      dropdownParent: $('#exportExcelModal')
    });
  </script>
@endpush