<div>
  <div class="mb-3">
    <label class="form-label">Select Customer to View</label>
    <select class="form-control customer-select" name="{{ $name }}" id="select-customer">
      <option disabled selected>Select Customer..</option>
      @foreach ($customers as $customer)
        <option value="{{ encrypt($customer->code) }}"
          {{ isset($requestCustomer) ? ($requestCustomer?->code === $customer->code ? 'selected' : '') : '' }}
        >
          {{ $customer->entry }}
        </option>
      @endforeach
    </select>
  </div>
</div>

@script
<script>
  $(".customer-select").select2({
    dropdownAutoWidth: true,
    // allowClear: true,
    width: '100%',
    placeholder: "Select Customer..",
    dropdownParent: $('#filtercanvas'),
    allowClear: {{ $clearable }},
  });
</script>
@endscript
