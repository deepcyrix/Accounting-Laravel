<script type="text/javascript">
  function getServiceItems(projectId, itemId) {
    $.ajax({
      url: '/get-serviceItems/' + projectId,
      method: 'GET',
      dataType: 'json',
      success: function (data) {
        var serviceElmts = $('.serviceselect');
        serviceElmts.each(function() {
          // console.log($(this).val(),!$(this).val());
          // if (!$(this).val()) { // Check if it doesn't have a selected value
            var serviceElmt = $(this);
            $(this).empty();
            $(this).append('<option value="" disabled selected>Select Item</option>');
            data.forEach(function (item){
              var option = $('<option>', {
                value: item.id,
                text: item.text,
                selected: itemId == item.id ? true : false
              });
              serviceElmt.append(option);
            });
          // }
        });
      },
      error: function (error) {
          console.error(error);
      }
    });
  }
</script>
