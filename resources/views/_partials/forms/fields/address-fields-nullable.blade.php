<div class="mb-3">
  <label class="form-label">Address Line</label>
  <textarea class="form-control address-input" id="line" name="line" placeholder="Write address line.." rows="2"></textarea>
  <div class="valid-feedback">
    Looks good!
  </div>
  <div class="invalid-feedback">
    Please enter address line 1
  </div>
</div>
<div class="mb-3">
  <label class="form-label">City</label>
  <input type="text" class="form-control address-input" name="city" placeholder="Enter city name" id="city">
  <div class="valid-feedback">
    Looks good!
  </div>
  <div class="invalid-feedback">
    Please enter city name
  </div>
</div>
<div class="mb-3">
  <label class="form-label">Region</label>
  <input type="text" class="form-control address-input" name="region" placeholder="Enter region name" id="region">
  <div class="valid-feedback">
    Looks good!
  </div>
  <div class="invalid-feedback">
    Please enter region name
  </div>
</div>
<div class="mb-3">
  <label class="form-label">Country</label>
  <input type="text" class="form-control address-input" name="country" placeholder="Enter country name" id="country">
  <div class="valid-feedback">
    Looks good!
  </div>
  <div class="invalid-feedback">
    Please enter country name
  </div>
</div>
<div class="mb-3">
  <label class="form-label">Zip/Postal Code</label>
  <input type="text" maxlength="7" class="regexInput form-control address-input" name="zip" placeholder="Enter zip code" id="zip">
  <div class="valid-feedback">
    Looks good!
  </div>
  <div class="invalid-feedback">
    Please enter zip code
  </div>
</div>

@push('scripts')
<script>
  $(document).ready(function() {
    // Function to update the required attribute based on input values
    function updateRequired() {
      // Check if any of the fields have a value
      var anyFieldValue = false;

      $('.address-input').each(function() {
        if ($(this).val().trim() !== '') {
          anyFieldValue = true;
          return false; // Break out of the loop once a non-empty field is found
        }
      });

      // Set or unset the required attribute based on the result
      $('.address-input').prop('required', anyFieldValue);
    }

    // Attach the event listener to input fields
    $('.address-input').on('input', updateRequired);
  });
</script>
@endpush
