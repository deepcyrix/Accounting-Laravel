<script type="text/javascript">
  function getServiceItems(projectId, itemId) {
    $.ajax({
      url: '/get-serviceItems/' + projectId,
      method: 'GET',
      dataType: 'json',
      success: function (data) {
        var serviceElmts = $('.serviceselect');
        serviceElmts.each(function() {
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
        });
      },
      error: function (error) {
          console.error(error);
      }
    });
  }

  // function addBreakdownRow($closestSvBreakdowns, brk_desc, brk_qty) {
  //   var newRow = `
  //       <tr>
  //           <td>
  //               <input placeholder="description" value="${brk_desc}" class="brkdescription form-control form-control-sm d-inline" style="width: 100%" />
  //           </td>
  //           <td>
  //               <input type="text" placeholder="quantity" value="${brk_qty}" class="brkqty form-control form-control-sm d-inline" style="width: 100%" onkeypress="validateInput(event)" />
  //           </td>
  //           <td class="text-center">
  //               <a class="icon" href="javascript:void(0);" data-bind="click: $root.removeBreakline"><i class="ti ti-trash text-danger"></i></a>
  //           </td>
  //       </tr>
  //   `;
  //   $closestSvBreakdowns.append(newRow);
  // }

  // $(document).on('change', '.serviceselect', function() {
  //   var selectedValue = $(this).val();

  //   var $closestServiceselect = $(this);
  //   var $closestItemText = $(this).closest('tr').find('.itemText');

  //   var $closestDescription = $(this).closest('tr').find('.description');
  //   var $closestVatType = $(this).closest('tr').find('.vat_type');
  //   var $closestSvBreakdowns = $closestServiceselect.closest('tr').find('.sv-breakdowns');
  //   $.ajax({
  //     url: '/get-service-details/' + selectedValue,
  //     method: 'GET',
  //     dataType: 'json',
  //     success: function (data) {
  //       $closestItemText.val(data.itemText).trigger('change');
  //       $closestVatType.val(data.vat_type).trigger('change');
  //       $closestDescription.val(data.description).trigger('change');
  //       $closestSvBreakdowns.empty();
  //       $.each(data.breakdowns, function(index, item) {
  //         addBreakdownRow($closestSvBreakdowns, item.description, item.qty);
  //       });
  //     },
  //     error: function (error) {
  //       console.error(error);
  //     }
  //   });
  // });
</script>
