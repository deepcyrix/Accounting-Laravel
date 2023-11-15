<div class="modal modal-blur fade" id="project-create-modal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="project-title">Create Project</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="project-create-form" method="POST" enctype="multipart/form-data" action="{{ route('core.projects.ajaxStore') }}">
        @csrf
        <div class="modal-body">
          <div class="row">
            <div class="col-12 mb-3">
              <label for="customer_id" class="form-label required">For Customer</label>
              <select name="customer_id" class="form-select customerselect" id="customerModal" required>
                <option value=""></option>
                @foreach(auser()->organization?->customers as $customer)
                  <option value="{{ $customer->id }}">{{ $customer?->entry }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-12 mb-3">
              <label for="project-name" class="form-label required">Name</label>
              <input type="text" name="name" id="project-name" class="form-control" placeholder="Name">
              <div class="valid-feedback">
                Looks good!
              </div>
              <div class="invalid-feedback">
                Please enter name
              </div>
            </div>
            <div class="col mb-3">
              <label class="form-label required" for="project-start-date">Start Date</label>
              <input type="date" class="form-control
                @error('start') is-invalid @enderror"
                name="start"
                id="project-start-date"
                required value="{{ date('Y-m-d') }}" required>
              <div class="valid-feedback">
                Looks good!
              </div>
              <div class="invalid-feedback">
                Please enter start date
              </div>
            </div>
            <div class="col mb-3">
              <label class="form-label" for="project-due-date">Completion Date</label>
              <input type="date" class="form-control
                @error('due') is-invalid @enderror"
                name="due"
                id="project-due-date"
                value="{{ date('Y-m-d') }}" required>
              <div class="valid-feedback">
                Looks good!
              </div>
              <div class="invalid-feedback">
                Please enter due date
              </div>
            </div>
            <div class="col-12 mb-3">
              <label class="form-label">Contract Amount <span class="text-small">(Optional)</span></label>
					    {{-- <input type="number" name="amount" id="amount" placeholder="Enter Total amount of the Project" class="form-control"> --}}

              <input id="maskedNumber" class="form-control display_cost" placeholder="Enter Total amount of the Project" />
              <input type="hidden" id="projectAmt" name="amount" />
            </div>
            <div class="col-12 mb-3">
              <label class="form-label">Remarks <span class="text-small">(Optional)</span></label>
					    <textarea id="remarks" class="form-control" name="remarks" rows="4" placeholder="Enter Remarks"></textarea>
            </div>
          </div>
          <button type="submit" id="project-submit-btn" class="btn btn-primary ms-auto">
            Create Project
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

@push('scripts')
  <script type="text/javascript">
    $('.customerselect').select2({
      dropdownAutoWidth: true,
      width: '100%',
      placeholder: "Select Customer",
      allowClear: true,
      dropdownParent: $('#project-create-modal')
    });
  </script>
  <script>
    $(document).ready(function() {
        var maskedNumber = 1;
        var projectAmt = 1.0;

        function updateMaskedNumber(inputValue) {
            var formattedValue = formatNumber(inputValue);

            $('#maskedNumber').val(formattedValue);
            projectAmt = inputValue;
            $('#projectAmt').val(inputValue);
        }

        function formatNumber(value) {
            var parts = value.toString().split('.');
            parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            return parts.join('.');
        }

        $('#maskedNumber').on('input', function(event) {
            var inputValue = $(this).val().replace(/,/g, '');
            updateMaskedNumber(inputValue);
        });

        $('#maskedNumber').on('change', function() {
            var maskedNumberValue = $(this).val().replace(/,/g, '');
            $('#projectAmt').val(maskedNumberValue);
        });

        function updateDisplayedCost() {
            var maskedNumberValue = $('#maskedNumber').val();
            $('#maskedNumber').val(formatNumber(maskedNumberValue));
        }

        // Trigger update of displayed cost when maskedNumber changes
        $('#maskedNumber').on('change', updateDisplayedCost);

        // Initial setup of displayed cost
        updateDisplayedCost();
    });
</script>
@endpush
