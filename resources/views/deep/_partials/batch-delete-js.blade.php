<script type="text/javascript">
  $('#batch-delete').on('show.bs.modal', function(e) {
    var link = $(e.relatedTarget),
      modal = $(this);
      var searchIDs = $("#entitybody input:checkbox:checked").map(function(){
        return $(this).val();
      }).get();
      console.log(searchIDs.length);
      modal.find('.idLength').html(searchIDs.length);
      modal.find('#bulkids').val(searchIDs);
  });
</script>