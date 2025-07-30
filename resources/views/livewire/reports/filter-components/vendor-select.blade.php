<div>
  <div class="mb-3">
    <label class="form-label required">Select Vendor to View</label>
    <select class="form-control vendor-select" name="{{ $name }}" id="select-vendor">
      <option disabled selected>Select Vendor..</option>
      @foreach ($vendors as $vendor)
        <option value="{{ encrypt($vendor->code) }}"
          {{ $requestVendor->code === $vendor->code ? 'selected' : '' }}
        >
          {{ $vendor->entry }}
        </option>
      @endforeach
    </select>
  </div>
</div>

@script
<script>
  $(".vendor-select").select2({
    dropdownAutoWidth: true,
    // allowClear: true,
    width: '100%',
    placeholder: "Select Vendor..",
    dropdownParent: $('#filtercanvas'),
  });
</script>
@endscript
