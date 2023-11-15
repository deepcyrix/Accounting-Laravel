<script>
  $(document).ready(function() {
      function updateMaskedNumber($input) {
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

      function updateDisplayedCost() {
          var $input = $(this);
          var maskedNumberValue = $input.val();
          $input.val(formatNumber(maskedNumberValue));

          var hiddenInputId = $input.data('hidden-input');
          $('#' + hiddenInputId).val(maskedNumberValue.replace(/,/g, ''));
      }

      $('.maskedInput').on('input', function(event) {
          updateMaskedNumber($(this));
      });

      $('.maskedInput').on('change', updateDisplayedCost);

      // Initial setup of displayed cost for each input
      $('.maskedInput').each(function() {
          var $input = $(this);
          var maskedNumberValue = $input.val();
          $input.val(formatNumber(maskedNumberValue));
      });
  });
</script>
