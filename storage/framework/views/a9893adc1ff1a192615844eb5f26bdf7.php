<script type="text/javascript">
  $('#entity-delete').on('show.bs.modal', function(e) {
    var link = $(e.relatedTarget),
      url = link.data('url'),
      modal = $(this);
    $('#entity-delete-form').attr('action', url);
  });
</script><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/modals/delete-js.blade.php ENDPATH**/ ?>