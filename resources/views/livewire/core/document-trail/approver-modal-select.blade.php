<div>
  <!-- Modal -->
  <div class="modal fade" id="requestApproverModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content shadow-lg border-0">

        <div class="modal-header">
          <h5 class="modal-title"><i class="ti ti-user-check me-2"></i>Request Approver</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <form 
            action="{{ route('portal.assignees.assignApprover', array_merge([
              'model' => encrypt($reviewableType), 
              'id' => encrypt($reviewableId)
            ], ['previous_url' => request()->url()])) }}"
            class="needs-validation"
            novalidate
            method="POST">
            @csrf

            <div class="mb-3">
              <label class="form-label">Select Approver</label>

              <select id="approver_select"
                  class="form-select @error('approver_id') is-invalid @enderror"
                  name="approvers[]"
                  multiple
                  required>
                <option value="">— Select approver —</option>

                @foreach ($approvers as $user)
                  <option value="{{ $user->id }}"
                    @if(in_array($user->id, $default_approver ?? [])) selected @endif>
                    {{ $user->full_name }}
                  </option>
                @endforeach
              </select>

              @error('approver_id')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>


            <div class="text-end mt-3">
              <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary">
                <i class="ti ti-check me-1"></i>Submit Request
              </button>
            </div>
          </form>
        </div>

      </div>
    </div>
  </div>
</div>

@push('scripts')
  <script>
    $("#approver_select").select2({
      dropdownAutoWidth: true,
      width: '100%',
      placeholder: "Select Approvers..",
      dropdownParent: $('#requestApproverModal')
    });
  </script>
@endpush
