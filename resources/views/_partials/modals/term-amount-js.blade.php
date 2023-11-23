<script type = "text/javascript" >
$(document).ready(function() {
  var $select = $('#termSelect');

  $select.on('change', function() {
    var id = $(this).find(':selected').data('id');
    var unit_cost = $('.unitcost');
    $.ajax({
        type: 'GET',
        url: '/get-term-amount/' + id,
    }).then(function (response) {
      unit_cost.val(response.amount).trigger('change');
    });
  });
});
</script>
