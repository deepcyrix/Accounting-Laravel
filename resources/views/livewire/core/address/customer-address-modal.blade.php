<div>
  
  <form id="customerAddressForm">

    <!-- Address -->
    <div class="mb-3">
      <label class="form-label required">Customer Address</label>
      <select class="form-select" id="addressSelect" wire:model.live="selected_address">
        <option value="" selected disabled>-- Select Address --</option>
        @foreach ($addresses as $address)
          <option value="{{ $address->id }}">
            {{ $address->line }}
          </option>
        @endforeach
      </select>
    </div>

    <!-- Preview -->
    <div class="mb-3" id="addressPreviewBox">
      <label class="form-label">Selected Address</label>
      <div class="card p-3 bg-light border">
        <div id="addressPreview" class="text-muted">
          {!! $preview_address !!}
        </div>
      </div>
    </div>

    <div class="modal-footer mb-3">
      <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">
        Cancel
      </button>
      <button type="button" class="btn btn-primary" id="saveCustomerAddress">
        <i class="ti ti-check me-1"></i> Save
      </button>
    </div>
  </form>

</div>


@script
<script>
  $('#saveCustomerAddress').on('click', function () {
    // Get the preview address from Livewire
    const previewAddress = $('#addressPreview').html();
    const selectedAddressId = $('#addressSelect').val();

    if (!selectedAddressId) {
        alert('Please select an address.');
        return;
    }

    // Update the span
    $('#span-address')
        .html(previewAddress)
        .removeClass('badge badge-outline text-pink');

    // Update the hidden input
    $('#selected_customer_address_id').val(selectedAddressId);

    // Optional: add a data attribute to the button if needed
    $('#customer_address_book_modal_button').attr('data-selected-address', selectedAddressId);

    // Close the modal
    $('#modal_customer_address_book').modal('hide');
  });
</script>
@endscript