<script type = "text/javascript" >
$(document).ready(function() {
  var $select = $('#termSelect');

  $select.on('change', function() {
    var id = $(this).find(':selected').data('id');
    var unit_cost = $('.unitcost');
    $.ajax({
        type: 'GET',
        url: route('term.amount', id),
    }).then(function (response) {
      unit_cost.val(response.amount).trigger('change');
    });
  });
});
</script>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/modals/term-amount-js.blade.php ENDPATH**/ ?>