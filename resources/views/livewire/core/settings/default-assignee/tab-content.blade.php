<div>

  <form action="{{ route('portal.organization.assignee-settings.saved', ['documentType' => $documentType]) }}" method="POST">
    @csrf
    <!-- Default Reviewers -->
    <div class="card mb-3">
      <div class="card-header">
        <h4 class="mb-0">Default Reviewers</h4>
      </div>
      <div class="card-body">

        <p class="text-muted">
          Automatically assigned reviewers when this document {{ $documentType }} is created.
        </p>

        <div class="mb-3">

          <label class="form-label">Assigned Reviewers</label>

            <select class="form-select reviewer-select" multiple name="reviewers[]">
              @if (!empty($reviewers))
                @foreach ($reviewers as $reviewer)
                  <option value="{{ $reviewer['id'] }}"
                  @if(in_array($reviewer['id'], $default_reviewers ?? [])) selected @endif>
                    {{ $reviewer['full_name'] }}
                  </option>
                @endforeach
              @endif
            </select>

        </div>

      </div>
    </div>

    <!-- Approval Policy for Reviewers -->
    <div class="card mb-2">
      <div class="card-header">
        <h4 class="mb-0">Reviewer Approval Policy</h4>
      </div>

      <div class="card-body">

        <p class="text-muted mb-3">
          Configure the minimum and maximum number of reviewers allowed for this document.
        </p>
        <div class="row mb-3">
          <div class="col-md-4">
            <label class="form-label">Minimum Assignable</label>
            <input
              type="number"
              class="form-control"
              name="reviewer_min_assignable"
              value="{{ $reviewerMinAssignable }}"
              max="6"
            >
          </div>

          <div class="col-md-4">
            <label class="form-label">Maximum Assignable</label>
            <input
              type="number"
              class="form-control"
              name="reviewer_max_assignable"
              value="{{ $reviewerMaxAssignable }}"
              max="6"
            >
          </div>

          {{-- <div class="col-md-4">
            <label class="form-label">Required Count</label>
            <input
              type="number"
              class="form-control"
              name="reviewer_required_count"
              value="{{ $reviewerRequiredCount }}"
            >
          </div> --}}
        </div>

        {{-- Completion mode can be enabled later if needed --}}
        {{--
        <div class="mb-3">
          <label class="form-label">Completion Mode</label>
          <select
            class="form-select"
            name="reviewer_completion_mode"
          >
            <option value="all" @selected($reviewerCompletionMode === 'all')>
              All reviewers must approve
            </option>
            <option value="any" @selected($reviewerCompletionMode === 'any')>
              Any one reviewer
            </option>
            <option value="quorum" @selected($reviewerCompletionMode === 'quorum')>
              Quorum-based
            </option>
          </select>
        </div>
        --}}
      </div>
    </div>


    <!-- Default Approvers -->
    <div class="card mb-3">
      <div class="card-header">
        <h4 class="mb-0">Default Approvers</h4>
      </div>
      <div class="card-body">

        <p class="text-muted">
          Automatically assigned approvers when review is completed.
        </p>

        <div class="mb-3">
          <label class="form-label">Assigned Approvers</label>

            <select class="form-select approver-select" multiple name="approvers[]">
              @if (!empty($approvers))
                @foreach ($approvers as $approver)
                  <option value="{{ $approver['id'] }}"
                  @if(in_array($approver['id'], $default_approvers ?? [])) selected @endif>
                    {{ $approver['full_name'] }}
                  </option>
                @endforeach
              @endif
            </select>

        </div>

      </div>
    </div>

    <!-- Approval Policy for Approvers -->
    <div class="card">
      <div class="card-header">
        <h4 class="mb-0">Approver Approval Policy</h4>
      </div>

      <div class="card-body">
        <p class="text-muted mb-3">
          Configure the minimum and maximum number of approvers allowed for this document.
        </p>
        <div class="row mb-3">
          <div class="col-md-4">
            <label class="form-label">Minimum Assignable</label>
            <input
              type="number"
              class="form-control"
              name="approver_min_assignable"
              value="{{ $approverMinAssignable }}"
              max="6"
            >
          </div>

          <div class="col-md-4">
            <label class="form-label">Maximum Assignable</label>
            <input
              type="number"
              class="form-control"
              name="approver_max_assignable"
              value="{{ $approverMaxAssignable }}"
              max="6"
            >
          </div>

          {{-- <div class="col-md-4">
            <label class="form-label">Required Count</label>
            <input
              type="number"
              class="form-control"
              name="approver_required_count"
              value="{{ $approverRequiredCount }}"
            >
          </div> --}}
        </div>

        {{-- Enable when completion logic is required --}}
        {{--
        <div class="mb-3">
          <label class="form-label">Completion Mode</label>
          <select
            class="form-select"
            name="approver_completion_mode"
          >
            <option value="all" @selected($approverCompletionMode === 'all')>
              All approvers must approve
            </option>
            <option value="any" @selected($approverCompletionMode === 'any')>
              Any one approver
            </option>
            <option value="quorum" @selected($approverCompletionMode === 'quorum')>
              Quorum-based
            </option>
          </select>
        </div>
        --}}
      </div>
    </div>


    <!-- ACTION BAR -->
    <div class="border-top pt-3 mt-4 d-flex justify-content-end">
      <button type="submit" class="btn btn-primary">
        Save Changes
      </button>
    </div>
  </form>

</div>

@push('scripts')
  <script>
    document.addEventListener('livewire:init', function () {
      initSelect2();
    });

    Livewire.on('render_select2', function(){
      initSelect2();
    });

    function initSelect2() {
      // Destroy existing Select2 instances
      $('.reviewer-select, .approver-select').each(function () {
        if ($(this).hasClass('select2-hidden-accessible')) {
          $(this).select2('destroy');
        }
      });

      // Reinitialize Select2
      $(".reviewer-select, .approver-select").select2({
        placeholder: "Select User...",
        dropdownAutoWidth: true,
        width: '100%'
      });
    }
  </script>
@endpush
