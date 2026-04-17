<div>
  <div class="row">
    <div class="col">
      @livewire('task-select', [
        'name'        => 'customer_id',
        'placeholder' => '--Select Customer--',
        'required'    => true,
        'searchable'  => true,
        'clearable'   => true,
        'options'     => $options,
        'preselected' => old('customer_id', $defaultValue),
      ])
      @include('_partials.validation', [
        'invalid' => 'Select Customer'
      ])
      <div class="position-absolute top-50 start-50 translate-middle d-none" id="select-loader">
        <div class="spinner-border" role="status"></div>
      </div>
    </div>
  </div>
  <p class="text-muted form-text">
    Can't find the customer? <a href="{{ route('portal.customers.index') }}" class="store-customer" target="_blank">Click Here <i class="ti ti-external-link"></i></a> to create.
  </p>

  @if($is_detail_show)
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
  @endif
</div>

@push('scripts')
  @if ($form_type == 'create')
    <script>
      document.addEventListener('livewire:initialized', function () {
        const defaultValue = '{{ $defaultValue }}';
        if (defaultValue) {
          Livewire.dispatch('fetchCustomer', { customer_id: defaultValue });
          @if ($for_progress_billing)
            Livewire.dispatch('dispatchCustomerId', { customer_id: defaultValue });
          @endif
        }
      });
    </script>
  @endif

  <script>
    document.addEventListener('livewire:init', function () {
      Livewire.on('taskSelectChanged', function (payload) {
        const data = Array.isArray(payload) ? payload[0] : payload;
        if (data.name !== 'customer_id') return;
        const value = data.value;

        if (value) {
          Livewire.dispatch('fetchCustomer', { customer_id: value });

          @if ($for_progress_billing)
            Livewire.dispatch('dispatchCustomerId', { customer_id: value });
          @endif
        }
      });

      Livewire.on('customer_details', (payload) => {
        toggleCustomerInfo('#span-tin',     'TIN',            payload.customer.tin);
        toggleCustomerInfo('#span-email',   'Email',          payload.customer.email);
        toggleCustomerInfo('#span-address', 'Address',        payload.address);
        toggleCustomerInfo('#span-contact', 'Contact Number', payload.customer.contact_num, 'yellow');
      });
    });
  </script>

  <script>
    function toggleCustomerInfo(elementId, type, value, color) {
      const $customerDetails = $('#customer-details');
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
      if ($customerDetails.hasClass('d-none')) {
        $customerDetails.removeClass('d-none');
      }
    }
  </script>

  <script>
    $('#modal_customer_address_book').on('show.bs.modal', function () {
      const customerId = $('#customer_address_book_modal_button').attr('data-customer_id');
      if (customerId) {
        $('#modal-customer-id').val(customerId);
        Livewire.dispatch('setCustomerId', [customerId]);
      }
    });
  </script>
@endpush