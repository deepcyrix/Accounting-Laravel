<!-- <style>
  .was-validated .pcustomerselect:invalid + .select2-container--default .select2-selection--single{
        border: 1px solid red !important;
      }
  .was-validated .pcustomerselect:valid + .select2-container--default .select2-selection--single{
    border: 1px solid #2fb344 !important;
  }
</style> -->
<div class="modal modal-blur fade" id="project-create-modal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="project-title">Create Project</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form class="needs-validation" data-ajax="true" novalidate id="project-create-form" method="POST" enctype="multipart/form-data" action="{{ route('portal.projects.ajaxStore') }}">
        @csrf
        <div class="modal-body pb-0">
          <div class="row">
            {{-- <div class="col-12 mb-3">
              <label for="type" class="form-label required">Select Type</label>
              <select name="type" class="form-select" id="fortype" required>
                <option value="" selected disabled>Select ..</option>
                <option value="vendor">For Disbursement</option>
                <option value="customer">For Customer</option>
              </select>
              @include('_partials.validation', [
                'invalid' => 'select type'
              ])
            </div> --}}
            <div class="col-12 mb-3" id="for-customer">
              <label for="customerModal" class="form-label required">Customer</label>
              <select name="customer_id" class="form-select pcustomerselect" id="customerModal" required>
                <option value="" selected disabled></option>
                {{-- @foreach(auser()->organization?->customers as $customer)
                  <option value="{{ $customer->id }}">{{ $customer?->entry }}</option>
                @endforeach --}}
              </select>
              @include('_partials.validation', [
                'invalid' => 'select customer '
              ])
            </div>
            <div class="col-12 mb-3" id="for-vendor">
              <label for="vendorModal" class="form-label">For Disbursement</label>
              <select name="vendors[]" class="form-select pcustomerselect" multiple id="vendorModal">
                {{-- <option value="" selected disabled></option> --}}
                {{-- @foreach(auser()->organization?->vendors as $vendor)
                  <option value="{{ $vendor->id }}">{{ $vendor?->entry }}</option>
                @endforeach --}}
              </select>
              @include('_partials.validation', [
                'invalid' => 'select vendor name'
              ])
            </div>
            <div class="col-12 mb-3">
              <label for="project-name" class="form-label required">Name</label>
              <input type="text" name="name" id="project-name" class="form-control" placeholder="Name" required>
              @include('_partials.validation', [
                'invalid' => 'enter name'
              ])
            </div>
            <div class="col-12 mb-3">
              <label class="form-label">Remarks <span class="text-small">(Optional)</span></label>
					    <textarea id="remarks" class="form-control" name="remarks" rows="4" placeholder="Enter Remarks"></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn flex-grow-1 ms-auto" data-bs-dismiss="modal" aria-label="Close">
              Cancel
          </button>
          <button type="submit" id="project-submit-btn" class="btn btn-primary flex-grow-1">
              Create Project
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

@push('scripts')
  {{-- <script type="text/javascript">
    $('.pcustomerselect').select2({
      dropdownAutoWidth: true,
      width: '100%',
      placeholder: "Select ...",
      allowClear: true,
      dropdownParent: $('#project-create-modal')
    });
  </script> --}}
  <script>
    var vendorId = $('#vendorModal');
    function initializeSelect2(data) {
        vendorId.select2({
          data: data, // Use the preloaded data
          dropdownAutoWidth: true,
          width: '100%',
          placeholder: "Select Vendor",
          allowClear: true,
          dropdownParent: $('#project-create-modal')
        });
      }
    function loadInitialDataVendor() {
      var preloadedDataVendor;
      $.ajax({
        url: '/get-vendors',
        dataType: 'json',
        success: function (data) {
          preloadedDataVendor = data; // Store the data in the variable
          initializeSelect2(preloadedDataVendor); // Initialize Select2 with the data
        },
        error: function (error) {
          console.error(error);
        }
      });
    }
    $(document).ready(function() {
      var custId = $('#customerModal');
      
      var preloadedData;
      function loadInitialDataCustomer() {
        $.ajax({
          url: route('portal.customers.fetch-list'),
          dataType: 'json',
          success: function (data) {
            preloadedData = data; // Store the data in the variable
            initializeCustomerData(preloadedData); // Initialize Select2 with the data
          },
          error: function (error) {
            console.error(error);
          }
        });
      }

      function initializeCustomerData(data) {
        custId.select2({
          data: data, // Use the preloaded data
          dropdownAutoWidth: true,
          width: '100%',
          placeholder: "Select Customer",
          // allowClear: true,
          dropdownParent: $('#project-create-modal')
        });
      }
      loadInitialDataVendor();
      loadInitialDataCustomer();
      // $('#fortype').change(function() {
      //   var selectedOption = $(this).val();
      //   $('.pcustomerselect').val('').trigger('change');

      //   $('#for-vendor').toggle(selectedOption === 'vendor');
      //   $('#for-customer').toggle(selectedOption === 'customer');
      //   if(selectedOption == 'vendor'){
      //     $('#vendorModal').prop('disabled',false)
      //     $('#customerModal').prop('disabled',true)
      //     loadInitialDataVendor();
      //   }
      //   if(selectedOption == 'customer'){
      //     $('#customerModal').prop('disabled',false)
      //     $('#vendorModal').prop('disabled',true)
      //     loadInitialDataCustomer();
      //   }
      // });
    });
  </script>
  <script type="text/javascript">
    $('#project-create-modal').on('show.bs.modal', function(e) {
      var link = $(e.relatedTarget),
        url = link.data('url'),
        modal = $(this);
      $('#project-create-form').attr('action', url);
      loadInitialDataVendor();
    });
  </script>
@endpush
