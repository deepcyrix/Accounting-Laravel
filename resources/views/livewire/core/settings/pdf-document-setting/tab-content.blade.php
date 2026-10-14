<div>
    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    <form action="{{ route('portal.organization.pdf-document-settings.saved', ['documentType' => $documentType]) }}" method="POST">
      @csrf
        <div class="card mb-3">
            <div class="card-header">
                <h4 class="mb-0">Document Categories</h4>
            </div>
            <div class="card-body">
                <p class="text-muted">Select the parent categories displayed in this document's PDF.</p>

                @forelse ($parentCategories as $category)
                    <label class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="categoryIds[]" wire:model="categoryIds" value="{{ $category->id }}">
                        <span class="form-check-label">{{ $category->name }}</span>
                    </label>
                @empty
                    <p class="text-muted mb-0">No parent categories are available.</p>
                @endforelse
                @error('categoryIds') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">
                <h4 class="mb-0">Document ID</h4>
            </div>
            <div class="card-body">
                <label class="form-check form-switch mb-1">
                    <input class="form-check-input" type="checkbox" name="hide_document_id" wire:model="hideDocumentId">
                    <span class="form-check-label">Hide document ID in PDF</span>
                </label>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">
                <h4 class="mb-0">Document Stamp</h4>
            </div>
            <div class="card-body">
                <p class="text-muted">Choose whether documents include the stamp by default, and which fields it shows.</p>

                <label class="form-check form-switch mb-1">
                    <input class="form-check-input" type="checkbox" name="show_document_stamp" wire:model.live="showDocumentStamp">
                    <span class="form-check-label">Include document stamp</span>
                </label>
                <small class="text-muted d-block mb-3 ps-4">
                    Pre-checks the "Include Document Stamp" control on each document and each bulk export. Users can still switch it on or off per document.
                </small>

                <div class="ps-3 border-start">
                    <label class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="show_prepared_by" wire:model="showPreparedBy">
                        <span class="form-check-label">Show Prepared by</span>
                    </label>
                    @if ($documentType !== 'acknowledgment-receipts')
                      <label class="form-check mb-2">
                          <input class="form-check-input" type="checkbox" name="show_reviewed_by" wire:model="showReviewedBy">
                          <span class="form-check-label">Show Reviewed by</span>
                      </label>
                      <label class="form-check mb-2">
                          <input class="form-check-input" type="checkbox" name="show_approved_by" wire:model="showApprovedBy">
                          <span class="form-check-label">Show Approved by</span>
                      </label>
                    @endif
                    @if ($documentType == 'acknowledgment-receipts')
                      <label class="form-check mb-2">
                          <input class="form-check-input" type="checkbox" name="show_received_by" wire:model="showReceivedBy">
                          <span class="form-check-label">Show Received by</span>
                      </label>
                    @endif
                </div>
            </div>
        </div>

        <div class="card mb-3">
          <div class="card-header">
            <h4>Manual Approver</h4>
          </div>
          <div class="card-body">
            <label class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" name="show_manual_approver" wire:model="showManualApprover">
                <span class="form-check-label">Show manual approver</span>
            </label>
          </div>
        </div>

        <div class="border-top pt-3 mt-4 d-flex justify-content-end">
            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                {{-- <span wire:loading.remove>Save Changes</span>
                <span wire:loading>Saving...</span> --}}
                <span>Save Changes</span>
            </button>
        </div>
    </form>
</div>
