@props([
  'can_delete' => true
])

<div class="dropdown">
  <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
    <i class="ti ti-copy-check me-2 icon"></i> Bulk Actions
  </button>
  <div class="dropdown-menu dropdown-menu-end">
    @if ($can_delete)
      <a class="dropdown-item" data-bs-target="#batch-delete" data-bs-toggle="modal">
        <i class="ti ti-trash me-2"></i> Delete Selected
      </a>
    @endif
    @if (isset($can_approve))
      <a class="dropdown-item" data-bs-target="#batch-approve" data-bs-toggle="modal">
        <i class="ti ti-fingerprint me-2"></i> Approve Selected
      </a>
    @endif
    {{-- <a class="dropdown-item" data-bs-target="#batch-approve" data-bs-toggle="modal">
      <i class="ti ti-fingerprint me-2"></i> Approve Selected
    </a> --}}
    @if (isset($xlxs))
      <a data-bs-toggle="modal" data-bs-target="{{ $xlxs?? '#' }}" class="dropdown-item">
        <i class="ti ti-file-export me-2"></i> Export as xlxs
      </a>
    @endif
    @if (isset($financial_export))
      <a data-bs-toggle="modal" data-bs-target="{{ $financial_export?? '#' }}" class="dropdown-item">
        <i class="ti ti-file-export me-2"></i> Export Financial Entries
      </a>
    @endif
    @if (isset($recon_export))
      <a data-bs-toggle="modal" data-bs-target="{{ $recon_export?? '#' }}" class="dropdown-item">
        <i class="ti ti-file-export me-2"></i> Export Bank Recon
      </a>
    @endif
    @if (isset($pdf_export))
      <a data-bs-toggle="modal" data-bs-target="{{ $pdf_export?? '#' }}" class="dropdown-item">
        <i class="ti ti-file-type-pdf me-2"></i> Export PDF Document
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
