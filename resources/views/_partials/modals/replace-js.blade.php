<script type="text/javascript">
  $('#entity-replace').on('show.bs.modal', function(e) {
    var link = $(e.relatedTarget),
      url = link.data('url'),
      modal = $(this);
    $('#entity-replace-form').attr('action', url);
  });
</script>
