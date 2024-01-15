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
  <label class="form-label">Country</label>
  {{-- <input type="text" class="form-control address-input" name="country" placeholder="Enter country name" id="country"> --}}
  <select class="form-select address-input" name="country" id="country">
  </select>
  <div class="valid-feedback">
    Looks good!
  </div>
  <div class="invalid-feedback">
    Please enter country name
  </div>
</div>
<div class="mb-3">
  <label class="form-label">Region</label>
  {{-- <input type="text" class="form-control address-input" name="region" placeholder="Enter region name" id="region"> --}}
  <select class="form-select address-input" name="region" id="region">
  </select>
  <div class="valid-feedback">
    Looks good!
  </div>
  <div class="invalid-feedback">
    Please enter region name
  </div>
</div>
<div class="mb-3">
  <label class="form-label">City</label>
  {{-- <input type="text" class="form-control address-input" name="city" placeholder="Enter city name" id="city"> --}}
  <select class="form-select address-input" name="city" id="city">
  </select>
  <div class="valid-feedback">
    Looks good!
  </div>
  <div class="invalid-feedback">
    Please enter city name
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
    $("#country").select2({
      dropdownAutoWidth: true,
      width: '100%',
      placeholder: "Select a country",
      dropdownParent: $('#modal-create')
    });
    $("#region").select2({
      dropdownAutoWidth: true,
      width: '100%',
      placeholder: "Select a region",
      dropdownParent: $('#modal-create')
    });
    $("#city").select2({
      dropdownAutoWidth: true,
      width: '100%',
      placeholder: "Select a city",
      dropdownParent: $('#modal-create')
    });
    var country = $('#country');
    $.get(route('api.world.countries'), function (data) {
      country
        .find('option')
        .remove()
        .end()
        .append('<option></option>')
      data.forEach(element => {
        country.append(
          $('<option></option>').val(element).html(element)
        )
      });
    })
  });

  $('#country').change(function () {
    var name = this.value
    var region = $('#region')
    var city = $('#city')
    if(name){
      $.get(route('api.world.states', name), function (data) {
        region
          .find('option')
          .remove()
          .end()
          .append('<option></option>')
        city
          .find('option')
          .remove()
          .end()
          .append('<option></option>')
        data.forEach(element => {
          region.append(
            $('<option></option>').val(element.name).html(element.name)
          )
        });
      })
    }

    // Update Select2 after changing options
    region.val(null).trigger('change');
    city.val(null).trigger('change');
  })

  $('#region').change(function () {
    let name = $(this).val();
    let country = $('#country').find(':selected').val()
    var city = $('#city');
    if (country !== null && country.trim() !== '' && name !== null && name.trim() !== '') {
      $.get(route('api.world.cities', {country: country, state: name}), function (data) {
        city
          .find('option')
          .remove()
          .end()
          .append('<option></option>')
        data.forEach(element => {
          city.append(
            $('<option></option').val(element.name).html(element.name)
          )
        });
      });
    }
    city.trigger('change');
  });

</script>
<script>
  $(document).ready(function() {
    // Function to update the required attribute based on input values
    function updateRequired() {
      // Check if any of the fields have a value
      var anyFieldValue = false;

      $('.address-input').each(function() {
        // Check if the element is a select element
        if ($(this).is('select')) {
          if ($(this).find(":selected:not(:disabled)").length > 0) {
            anyFieldValue = true;
            return false; // Break out of the loop once a non-empty and non-disabled field is found
          }
        } else {
          // For other input elements, use .val().trim() as before
        if ($(this).val().trim() !== '') {
          anyFieldValue = true;
          return false; // Break out of the loop once a non-empty field is found
          }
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
