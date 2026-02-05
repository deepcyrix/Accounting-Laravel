<div>
  <div class="row">
    <div class="col">
      <select id="vendor-select" class="vendorselect form-select" name="vendor_id" required>
        <option value="" disabled selected>--Select Payee--</option>
        @foreach ($options as $option)
          <option value="{{ $option->id }}"
            @selected($option->id === $defaultValue)>
            {{ $option->entry }}
          </option>
        @endforeach
      </select>
        @include('_partials.validation', [
          'invalid' => 'Select Payee',
        ])
      <div class="position-absolute top-50 start-50 translate-middle d-none" id="select-loader">
        <div class="spinner-border" role="status"></div>
      </div>
    </div>
    <!-- <div class="col-auto d-flex align-items-center">
      <a href="#" id="edit-link" class="update-vendor" style="display: none;" data-bs-toggle="modal" data-bs-target="#modal-vendor-create"><i class="ti ti-pencil"></i> Edit</a>
    </div> -->
  </div>
  <p class="text-muted form-text mb-0">
    {{-- Can't find the vendor? <a href="#" class="store-vendor" data-bs-toggle="modal" data-bs-target="#modal-vendor-create">Click Here</a> to create. --}}
    Can't find the vendor? <a href="{{ route('portal.vendors.index') }}" class="store-vendor" target="_blank">Click Here <i class="ti ti-external-link"></i></a> to create.
  </p>

  @if($is_detail_show)
    <div id="vendor-details" class="fs-5 d-none">
      <div class="mb-1">
        <span class="me-1">TIN:</span>
        <span id="span-tin" class="badge badge-outline text-pink text-capitalize fw-normal fs-6">No TIN found</span>
      </div>
      <div class="mb-1">
        <span class="me-1">Address:</span>
        <span id="span-address" class="badge badge-outline text-pink text-capitalize fw-normal fs-6">No Address Found</span>
        <a href="#"
          id="vendor_address_book_modal_button"
          data-bs-toggle="modal"
          data-bs-target="#modal_vendor_address_book"
          >
          <i class="ti ti-address-book"></i>
        </a>
        <input type="hidden" id="selected_vendor_address_id" name="selected_vendor_address_id" value="">
      </div>
      <div class="mb-1">
        <span class="me-1">Email:</span>
        <span id="span-email" class="badge badge-outline text-pink fw-normal fs-6">No Email Address Found</span>
      </div>
      <div class="mb-1">
        <span class="me-1">Contact:</span>
        <span id="span-contact" class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">No Contact Number Found</span>
      </div>
    </div>
  @endif


</div>


@push('scripts')
  <script>
    function initSelect2(){
      var vendElmt = $('#vendor-select');
      vendElmt.select2({
        dropdownAutoWidth: true,
        width: '100%',
        placeholder: "Select Vendor",
      });
    }
    initSelect2();
  </script>

  @if ($form_type == 'create')
    <script>
      document.addEventListener('livewire:initialized', function () {
        const defaultValue = $('.vendorselect').val();
        if (defaultValue) {
          Livewire.dispatch('fetchVendor', {
            vendor_id: defaultValue
          });
        }
      });
    </script>
  @endif

  <script>

    $(".vendorselect").on('select2:select', function(e) {
      let value = $(this).val();
      Livewire.dispatch('fetchVendor', {vendor_id: value});
    });

    document.addEventListener('livewire:init', function () {
      Livewire.on('payee_primary_address', ({ address }) => {
        $('#address-field').val(address);
        initSelect2();
      });
      Livewire.on('vendor_details', (payload) => {
        toggleVendorInfo('#span-tin', 'TIN', payload.vendor.tin);
        toggleVendorInfo('#span-email', 'Email', payload.vendor.email);
        toggleVendorInfo('#span-address', 'Address', payload.address);
        toggleVendorInfo('#span-contact', 'Contact Number', payload.vendor.contact_num, 'yellow');

      });
    });
  </script>

  <script>
    function toggleVendorInfo(elementId, type, value, color) {
      const $vendorDetails = $('#vendor-details')
      const $spanEl = $(elementId);
      color = color ?? 'pink';
      if (value) {
        $spanEl.text(value);
        $spanEl.removeClass('badge badge-outline text-' + color);
      } else {
        $spanEl.text('No ' + type + ' Found');
        if (!$spanEl.hasClass('badge badge-outline text-' + color)) {
          $spanEl.addClass('badge badge-outline text-' + color);
        }
      }

      if($vendorDetails.hasClass('d-none')) {
        $vendorDetails.removeClass('d-none')
      }
    }
  </script>

  <script>
    $('#modal_vendor_address_book').on('show.bs.modal', function () {
      const vendorId = $('#vendor_address_book_modal_button').attr('data-vendor_id');

      if (vendorId) {
        // Set it to the hidden input inside the modal
        $('#modal-vendor-id').val(vendorId);

        // Trigger Livewire to update based on the new vendor_id
        Livewire.dispatch('setVendorId', [vendorId]);
      }
    });

  </script>
@endpush  