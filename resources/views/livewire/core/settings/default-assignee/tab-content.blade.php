<div>

  <form id="assignee-settings-form" 
    action="{{ route('portal.organization.assignee-settings.saved', ['documentType' => $documentType, 'modelClass' => $modelClass]) }}" 
    method="POST">
    @csrf

    <div class="mb-3">
      <label class="form-check form-switch">
        <input
          id="toggle-review-approval"
          class="form-check-input"
          type="checkbox"
          name="is_enabled"
          @if ($isEnabled) checked @endif>
        <span class="form-check-label">Enable Review & Approval Process</span>
      </label>
      <small class="text-muted">
        Turning this off will bypass the review stage and require a single approval.
      </small>

    </div>

    <!-- WHOLE SETTING -->
    <div @if (!$isEnabled) class="disabledbutton" @endif id="review-approval-settings">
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
              <div class="form-text">Maximum 6</div>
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
              <div class="form-text">Maximum 6</div>
            </div>

            <div class="col-md-4">
              <label class="form-label">Required Count</label>
              <input
                type="number"
                class="form-control"
                name="reviewer_required_count"
                value="{{ $reviewerRequiredCount }}"
                max="6"
              >
              <div class="form-text">Maximum 6</div>
            </div>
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
              <div class="form-text">Maximum 6</div>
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
              <div class="form-text">Maximum 6</div>
            </div>

            <div class="col-md-4">
              <label class="form-label">Required Count</label>
              <input
                type="number"
                class="form-control"
                name="approver_required_count"
                value="{{ $approverRequiredCount }}"
                max="6"
              >
              <div class="form-text">Maximum 6</div>
            </div>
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
    </div>


    <!-- ACTION BAR -->
    <div class="border-top pt-3 mt-4 d-flex justify-content-end">
      <button type="submit" class="btn btn-primary">
        Save Changes
      </button>
    </div>
  </form>

</div>

@push('styles')

<style>
  .disabledbutton {
    pointer-events: none;
    opacity: 0.4;
  }

</style>

@endpush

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

  <script>
    $(document).ready(function () {
      const $toggle = $('#toggle-review-approval');
      const $settings = $('#review-approval-settings');
      const $form = $('#assignee-settings-form');

      function toggleSettings() {
        if ($toggle.is(':checked')) {
          $settings.removeClass('disabledbutton');
        } else {
          $settings.addClass('disabledbutton');
        }
      }

      $form.on('submit', function (e) {
        e.preventDefault();

        const isEnabled = $toggle.is(':checked');
        const title = isEnabled
          ? 'Switch to Review Status?'
          : 'Switch to Approved Status?';
        const text = isEnabled
          ? 'This will convert all documents currently marked as For Approval to For Review.'
          : 'This will convert all documents currently marked as For Review to For Approval.';

        Swal.fire({
          title: title,
          text: text,
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Yes, continue',
          cancelButtonText: 'Cancel',
          reverseButtons: true,
        }).then((result) => {
          if (result.isConfirmed) {
            $form.off('submit').submit();
          }
        });
      });

      // On toggle change
      $toggle.on('change', toggleSettings);
    });

  </script>
@endpush
