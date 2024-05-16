<script type="text/javascript">
  function getProductItems(projectId, itemId, onSuccess = null) {
    $.ajax({
      url: route('productItems.fetch'),
      method: 'GET',
      dataType: 'json',
      success: function (data) {
        var productElmts = $('.productselect');
        productElmts.each(function() {
          if (!$(this).val()) { // Check if it doesn't have a selected value
            var productElmt = $(this);
            $(this).empty();
            $(this).append('<option value="" disabled selected>Select Item</option>');
            data.forEach(function (item){
              var option = $('<option>', {
                value: item.id,
                text: item.text,
                selected: itemId == item.id ? true : false
              });
              productElmt.append(option);
            });
          }
        });

        if(onSuccess) {
          onSuccess()
        }
      },
      error: function (error) {
          console.error(error);
      }
    });
  }
</script>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/product-items.blade.php ENDPATH**/ ?>