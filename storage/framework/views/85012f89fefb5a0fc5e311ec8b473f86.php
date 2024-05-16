<script type="text/javascript">
  $('#batch-delete').on('show.bs.modal', function(e) {
    var link = $(e.relatedTarget),
      modal = $(this);
      var searchIDs = $("#entitybody input:checkbox:checked").map(function(){
        return $(this).val();
      }).get();
      modal.find('.idLength').html(searchIDs.length);
      modal.find('#bulkids').val(searchIDs);
  });
</script>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/modals/batch-delete-js.blade.php ENDPATH**/ ?>