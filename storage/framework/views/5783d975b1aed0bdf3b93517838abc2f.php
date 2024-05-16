<script>
  $(document).ready(function() {
      function updateMaskedInput($input) {
          var inputValue = $input.val().replace(/[^\d.]/g, '');
          var formattedValue = formatNumber(inputValue);

          $input.val(formattedValue);
          var hiddenInputId = $input.data('hidden-input');
          $('#' + hiddenInputId).val(inputValue).trigger('change');
      }

      function formatNumber(value) {
          var parts = value.toString().split('.');
          parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
          return parts.join('.');
      }

      function updateDisplayedCost($input) {
          var maskedNumberValue = $input.val();
          if (maskedNumberValue !== '') {
              var inputValue = maskedNumberValue.replace(/[^\d.]/g, '');
              var formattedValue = formatNumber(inputValue);
              $input.val(formattedValue);

              var hiddenInputId = $input.data('hidden-input');
              $('#' + hiddenInputId).val(inputValue).trigger('change');
          } else {
              // Handle the case when the input value is empty
              $input.val('');
              var hiddenInputId = $input.data('hidden-input');
              $('#' + hiddenInputId).val('').trigger('change');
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
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/amount-masking-js.blade.php ENDPATH**/ ?>