<div>
  @can('approver payment-requests')
    <span class="text-danger">Missing</span>
    <a href="javascript:void(0)" 
      data-bs-toggle="modal" 
      data-bs-target="#modal-linking-advances">
      <i class="ti ti-external-link"></i>
      Link New Entry
    </a>
  @endcan
  @cannot('approver payment-requests')
    <span class="text-danger">Missing</span>
    <small class="text-muted d-block fst-italic">
      Linking a new entry requires approver access.
    </small>
  @endcannot
</div>

@push('modals-push')
  <div class="modal modal-blur fade" id="modal-linking-advances" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <form 
        id="batch-approve-form" 
        action="{{ route('portal.payment-requests.linkAdvance', ['cipher' => encrypt($paymentRequest->code), 'type' => $type]) }}" 
        method="POST" 
        enctype="multipart/form-data">
        @csrf
        <div class="modal-content">
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          <div class="modal-status bg-primary"></div>
          <div class="modal-body text-center py-3">
            <h3 class="text-start mt-1">Link a Cash Advance (For Liquidation)</h3>
            <div class="modal-body py-0 mt-3 text-start">
              <div class="mb-3 px-4">
                <label for="select-advances" class="form-label required">Cash Advance</label>
                <select name="cash_advance" id="select-advances" class="form-control" required>
                  <option value="" selected disabled>-- Select Cash Advance --</option>
                  @foreach ($advances as $advance)
                    <option value="{{ encrypt($advance->code) }}">
                      {{ $advance->code }} : {{ decimy($advance->budget_amt) }}
                    </option>
                  @endforeach
                </select>
                <small class="text-muted form-text d-block mt-2">
                  Once linked, the selected Cash Advance’s details, breakdowns, and total amount will be reflected automatically.
                </small>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <div class="w-100 px-4">
              <div class="row">
                <div class="col">
                  <a href="#" class="btn w-100" data-bs-dismiss="modal">Cancel</a>
                </div>
                <div class="col">
                  <button type="submit" class="btn btn-primary w-100">
                    <i class="ti ti-plus me-1"></i> Link
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
@endpush

@push('scripts')
<script>
  $(document).ready(function() {
  // select2 email fields initialization
    $('#select-advances').select2({
      dropdownParent: $('#modal-linking-advances'),
      placeholder: 'Select a Cash Advance',
      dropdownAutoWidth: true,
      width: '100%',
    });
  });
</script>
@endpush
