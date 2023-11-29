<script>
  $(document).ready(function() {
      function updateMaskedInput($input) {
          var inputValue = $input.val().replace(/,/g, '');
          var formattedValue = formatNumber(inputValue);

          $input.val(formattedValue);

          var hiddenInputId = $input.data('hidden-input');
          $('#' + hiddenInputId).val(inputValue);
      }

      function formatNumber(value) {
          var parts = value.toString().split('.');
          parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
          return parts.join('.');
      }

      function updateDisplayedCost($input) {
        console.log("luh")
          var maskedNumberValue = $input.val();

          if (maskedNumberValue !== '') {
              var inputValue = maskedNumberValue.replace(/,/g, '');
              var formattedValue = formatNumber(inputValue);
              $input.val(formattedValue);

              var hiddenInputId = $input.data('hidden-input');
              $('#' + hiddenInputId).val(inputValue);
          }
      }

      $('.maskedInput').each(function() {
          updateMaskedInput($(this));
      });

      $('.maskedInput').on('input', function(event) {
          updateDisplayedCost($(this));
      });

      $('.maskedInput[readonly]').each(function() {
          updateDisplayedCost($(this));
      });
  });
</script>
