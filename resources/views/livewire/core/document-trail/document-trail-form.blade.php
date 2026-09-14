<div>
  <!-- Modal -->
  <div class="modal fade" id="documentTrailModalForm" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content shadow-lg border-0">

        <div class="modal-header">
          <h5 class="modal-title"><i class="ti ti-user-check me-2"></i>Document Review Form</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <form action="{{ route('portal.reviews.storeAssignee', ['model' => encrypt($reviewableType), 'id' => encrypt($reviewableId)]) }}" 
            class="needs-validation"
            novalidate
            method="POST">
            @csrf
            <!-- Description -->
            <div class="mb-3">
              <label class="form-label fw-semibold">Remarks / Description</label>
              <textarea class="form-control" rows="4" wire:model.defer="description"
                        name="description"
                        placeholder="Enter your remarks or notes here..."></textarea>
              @error('description') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <!-- Decision -->
            <div class="mb-4">
              <label class="form-label fw-semibold mb-3"></label>

              <div class="list-group list-group-flush border-top border-bottom">

                <!-- Comment -->
                <label class="list-group-item py-3 px-2 d-flex align-items-start">
                  <input type="radio" class="form-check-input mt-1 me-3" wire:model="decision" name="decision" value="comment" required>
                  <div>
                    <div class="fw-semibold">Comment</div>
                    <div class="text-muted small">
                      Submit general feedback without explicit approval.
                    </div>
                  </div>
                </label>

                <!-- Approve -->
                <label class="list-group-item py-3 px-2 d-flex align-items-start">
                  <input type="radio" class="form-check-input mt-1 me-3" wire:model="decision" 
                    name="decision" value="reviewed" 
                    @disabled($isAuthor)
                    @disabled(!auser()->type === 'backoffice' && !auser()->hasPermissionTo("review {$this->permissionModule}"))
                    required>
                  <div>
                    <div class="fw-semibold text-primary">Reviewed</div>
                    <div class="text-muted small">
                      @if ($isAuthor)
                        You cannot review your own document as authors are not permitted to self-review.
                      @elseif (auser()->type !== 'backoffice' && !auser()->hasPermissionTo("review {$this->permissionModule}"))
                        You cannot review this document.
                      @else
                        Confirms your review of this document or transaction.
                      @endif
                    </div>
                  </div>
                </label>

                <!-- Request Changes -->
                <label class="list-group-item py-3 px-2 d-flex align-items-start">
                  <input type="radio" class="form-check-input mt-1 me-3" wire:model="decision" 
                    name="decision" 
                    value="needs_revision" 
                    @disabled($isAuthor)
                    @disabled(!auser()->type === 'backoffice' && !auser()->hasPermissionTo("review {$this->permissionModule}") && !auser()->hasPermissionTo("approver {$this->permissionModule}"))
                    required>
                  <div>
                    <div class="fw-semibold text-warning">Request Changes</div>
                    <div class="text-muted small">
                      @if ($isAuthor)
                        You cannot request changes on your own submission since this action is reserved for other reviewers.
                      @elseif (
                        auser()->type !== 'backoffice'
                        && !auser()->hasPermissionTo("review {$this->permissionModule}") 
                        &&
                        !auser()->hasPermissionTo("approver {$this->permissionModule}")
                      )
                        You cannot request changes
                      @else
                        Suggest revisions before final approval.
                      @endif
                    </div>
                  </div>
                </label>
                @error('decision') 
                  <div class="text-danger small mt-2">{{ $message }}</div> 
                @enderror
              </div>


            <div class="text-end mt-3">
              <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary">
                <i class="ti ti-check me-1"></i>Submit Review
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
