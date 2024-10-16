<div class="dropdown">
  <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
    <i class="ti ti-copy-check me-2 icon"></i> Bulk Actions
  </button>
  <div class="dropdown-menu dropdown-menu-end">
    <a class="dropdown-item" data-bs-target="#batch-delete" data-bs-toggle="modal">
      <i class="ti ti-trash me-2"></i> Delete Selected
    </a>
    {{-- <a class="dropdown-item" data-bs-target="#batch-approve" data-bs-toggle="modal">
      <i class="ti ti-fingerprint me-2"></i> Approve Selected
    </a> --}}
    @if (isset($xlxs))
      <a data-bs-toggle="modal" data-bs-target="{{ $xlxs?? '#' }}" class="dropdown-item">
        <i class="ti ti-file-export me-2"></i> Export as xlxs
      </a>
    @endif
    {{-- <a
        class="dropdown-item"
        data-bs-target="#bulk-export-to-pdf"
        data-bs-toggle="modal"
        id="export_to_pdf_btn"
        >
        <i class="ti ti-file-export me-2"></i> Export as PDF
    </a> --}}
  </div>
</div>
