<script type="text/javascript">
  function getServiceItems(projectId, itemId, onSuccess = null) {
    $.ajax({
      url: route('serviceItems.fetch', {project_id: projectId}),
      method: 'GET',
      dataType: 'json',
      beforeSend: function(){
        var serviceElmts = $('.serviceselect');
        serviceElmts.each(function() {
          $(this).prop('disabled',true);
        });
      },
      success: function (data) {
        var serviceElmts = $('.serviceselect');
        serviceElmts.each(function() {
          $(this).prop('disabled',false);
          if (!$(this).val()) { // Check if it doesn't have a selected value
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
          }
          else {
            if(projectId){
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
            }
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
