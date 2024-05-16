<script type="text/javascript">
  $(document).ready(function() {
    function updateMaskedInput($input) {
        var inputValue = $input.val().replace(/[^\d.]/g, '');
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
        var maskedNumberValue = $input.val();

        if (maskedNumberValue !== '') {
            var inputValue = maskedNumberValue.replace(/[^\d.]/g, '');
            var formattedValue = formatNumber(inputValue);
            $input.val(formattedValue);

            var hiddenInputId = $input.data('hidden-input');
            $('#' + hiddenInputId).val(inputValue);
        }
        else {
              // Handle the case when the input value is empty
              $input.val('');  // or set it to whatever default value you prefer
              var hiddenInputId = $input.data('hidden-input');
              $('#' + hiddenInputId).val('').trigger('change');
        }
    }

    function initializeRepeaterInputs($repeaterContainer) {
        $repeaterContainer.find('.maskedInput').each(function(index) {
            var uniqueId = 'input_' + index + '_' + Date.now(); // Generating a unique ID
            var $input = $(this);

            $input.attr('id', uniqueId);

            // Update data attribute for hidden input
            var hiddenInputId = $input.data('hidden-input');
            $('#' + hiddenInputId).attr('id', 'hidden_' + uniqueId);
            $input.data('hidden-input', 'hidden_' + uniqueId);

            updateMaskedInput($input);
        });
    }

    // Initialize existing repeater inputs
    initializeRepeaterInputs($('.repeater'));

    // Event listener for input changes within the repeater
    $('.repeater').on('input', '.maskedInput', function(event) {
        updateDisplayedCost($(this));
    });

    // Event listener for newly added repeater items
    $('.repeater').on('click', '[data-repeater-create]', function(event) {
        var $repeaterContainer = $(this).closest('.repeater');
        // Add a new repeater item

        // Reinitialize inputs for the updated repeater
        initializeRepeaterInputs($repeaterContainer);
    });

    // Apply formatting to readonly inputs within the repeater
    $('.repeater .maskedInput[readonly]').each(function() {
        updateDisplayedCost($(this));
    });
    // Apply formatting to automated readonly inputs
    $('.repeater .maskedInput[readonly]').each(function() {
        $('.maskedInput').on('change', function(){
            updateDisplayedCost($(this))
        })
    });

    // // Initialize existing repeater inputs
    initializeRepeaterInputs($('.pritem-repeater'));

    // Event listener for input changes within the repeater
    $('.pritem-repeater').on('input', '.maskedInput', function(event) {
        updateDisplayedCost($(this));
    });

    // Event listener for newly added repeater items
    $('.pritem-repeater').on('click', '[data-repeater-create]', function(event) {
        var $repeaterContainer = $(this).closest('.pritem-repeater');
        // Add a new repeater item

        // Reinitialize inputs for the updated repeater
        initializeRepeaterInputs($repeaterContainer);
    });

    // Apply formatting to readonly inputs within the repeater
    $('.pritem-repeater .maskedInput[readonly]').each(function() {
        updateDisplayedCost($(this));
    });
  });
</script>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/amount-masking-repeater-js.blade.php ENDPATH**/ ?>