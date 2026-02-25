<div>
  
  <div class="row">
    <div class="col">
      <select id="customer-select" class="customerselect form-select" name="customer_id" required data-cy="customer-dropdown-select">
        <option value="" disabled selected>--Select Customer--</option>
        @foreach ($options as $option)
          <option value="{{ $option->id }}"
            @selected($option->id === $defaultValue)>
            {{ $option->entry }}
          </option>
        @endforeach
      </select>
      @include('_partials.validation', [
        'invalid' => 'Select Customer'
      ])
      <div class="position-absolute top-50 start-50 translate-middle d-none" id="select-loader">
        <div class="spinner-border" role="status"></div>
      </div>
    </div>
  </div>
  <p class="text-muted form-text">
    {{-- Can't find the customer? <a href="#" class="store-customer" data-bs-toggle="modal" data-bs-target="#modal-create" data-cy="customer-dropdown-create">Click Here</a> to create. --}}
    Can't find the customer? <a href="{{ route('portal.customers.index') }}" class="store-customer" target="_blank">Click Here <i class="ti ti-external-link"></i></a> to create.
  </p>

  <div id="customer-details" class="fs-5 d-none">
    <div class="mb-1">
      <span class="me-1">TIN:</span>
      <span id="span-tin" class="badge badge-outline text-pink text-capitalize fw-normal fs-6" data-cy="customer-dropdown-tin">No TIN found</span>
    </div>
    <div class="mb-1">
      <span class="me-1">Address:</span>
      <span id="span-address" class="badge badge-outline text-pink text-capitalize fw-normal fs-6" data-cy="customer-dropdown-address">No Address Found</span>
      <a href="#"
        id="customer_address_book_modal_button"
        data-bs-toggle="modal"
        data-bs-target="#modal_customer_address_book"
        >
        <i class="ti ti-address-book"></i>
      </a>
      <input type="hidden" id="selected_customer_address_id" name="selected_customer_address_id" value="">
    </div>
    <div class="mb-1">
      <span class="me-1">Email:</span>
      <span id="span-email" class="badge badge-outline text-pink fw-normal fs-6" data-cy="customer-dropdown-email">No Email Address Found</span>
    </div>
    <div class="mb-1">
      <span class="me-1">Contact:</span>
      <span id="span-contact" class="badge badge-outline text-yellow text-capitalize fw-normal fs-6" data-cy="customer-dropdown-contact">No Contact Number Found</span>
    </div>
  </div>

</div>


@push('scripts')
  <script>
    function initSelect2(){
      var vendElmt = $('#customer-select');
      vendElmt.select2({
        dropdownAutoWidth: true,
        width: '100%',
        placeholder: "Select Customer",
      });
    }
    initSelect2();
  </script>

  @if ($form_type == 'create')
    <script>
      document.addEventListener('livewire:initialized', function () {
        const defaultValue = $('.customerselect').val();
        if (defaultValue) {
          Livewire.dispatch('fetchCustomer', {
            customer_id: defaultValue
          });
        }
      });
    </script>
  @endif

  @if ($for_progress_billing)
    <script>
      $(".customerselect").on('select2:select', function(e) {
        let value = $(this).val();
        Livewire.dispatch('dispatchCustomerId', {customer_id: value});
      });
    </script>

    @if ($defaultValue)
      <script>
        $(document).ready(function(){
          $(".customerselect").trigger('select2:select');
        });
      </script>
    @endif
  @endif

  <script>

    $(".customerselect").on('select2:select', function(e) {
      let value = $(this).val();
      Livewire.dispatch('fetchCustomer', {customer_id: value});
    });

    document.addEventListener('livewire:init', function () {
      Livewire.on('payee_primary_address', ({ address }) => {
        $('#address-field').val(address);
        initSelect2();
      });
      Livewire.on('customer_details', (payload) => {
        toggleCustomerInfo('#span-tin', 'TIN', payload.customer.tin);
        toggleCustomerInfo('#span-email', 'Email', payload.customer.email);
        toggleCustomerInfo('#span-address', 'Address', payload.address);
        toggleCustomerInfo('#span-contact', 'Contact Number', payload.customer.contact_num, 'yellow');
      });
    });
  </script>

  <script>
    function toggleCustomerInfo(elementId, type, value, color) {
      const $customerDetails = $('#customer-details')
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

      if($customerDetails.hasClass('d-none')) {
        $customerDetails.removeClass('d-none')
      }
    }
  </script>

  <script>
    $('#modal_customer_address_book').on('show.bs.modal', function () {
      const customerId = $('#customer_address_book_modal_button').attr('data-customer_id');

      if (customerId) {
        // Set it to the hidden input inside the modal
        $('#modal-customer-id').val(customerId);

        // Trigger Livewire to update based on the new customer_id
        Livewire.dispatch('setCustomerId', [customerId]);
      }
    });

  </script>
@endpush  
