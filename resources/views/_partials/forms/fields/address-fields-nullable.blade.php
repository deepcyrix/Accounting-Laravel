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
      // dropdownParent: $('#modal-create')
      dropdownParent: $('#country').parent()
    });
    $("#region").select2({
      dropdownAutoWidth: true,
      width: '100%',
      placeholder: "Select a region",
      // dropdownParent: $('#modal-create')
      dropdownParent: $('#region').parent()
    });
    $("#city").select2({
      dropdownAutoWidth: true,
      width: '100%',
      placeholder: "Select a city",
      // dropdownParent: $('#modal-create')
      dropdownParent: $('#city').parent()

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
          $('<option></option>').val(element.name).html(element.name)
        )
      });
    })
  });

  // Function to populate options for Select2
  function populateSelect2($select2,params, data) {
      $select2.empty(); // Clear existing options
      $select2.append('<option></option>'); // Add an empty option
      data.forEach(function (element) {
          $select2.append($('<option></option>').val(element.name).html(element.name));
      });
      $select2.trigger('change'); // Trigger change event to update Select2
      if(params){
        $select2.val(params).trigger('change');
      }
  }

  // Function to make an Ajax request and populate Select2
  function populateSelect2Options(route, params, $select2) {
      $.get(route, params, function (data) {
        populateSelect2($select2,params, data);
      });
  }

  // Country change event
  $('#country').change(function () {
      var country = this.value;
      var $region = $('#region');
      var $city = $('#city');
      var params = $('#hidden-region').val();

      if (country) {
        // Make an Ajax request to get regions for the selected country
        // populateSelect2Options(route('countries.fetch', country), params, $region);
        populateSelect2Options(route('regions.fetch', country), params, $region);
      } else {
        // If no country is selected, clear and trigger change for dependent dropdowns
        $region.empty().trigger('change');
        $city.empty().trigger('change');
      }
  });

  // Region change event
  $('#region').change(function () {
      var region = this.value;
      var country = $('#country').val();
      var $city = $('#city');
      var params = $('#hidden-city').val();

      if (country && region) {
        // Make an Ajax request to get cities for the selected country and region
        populateSelect2Options(route('cities.fetch', region), params, $city);
      } else {
          // If no country or region is selected, clear and trigger change for dependent dropdown
          $city.empty().trigger('change');
      }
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
          var selectedOption = $(this).val();
          if (selectedOption !== null && selectedOption.trim() !== '') {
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
