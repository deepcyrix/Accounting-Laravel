<script type="text/javascript">
  $('#batch-delete').on('show.bs.modal', function(e) {
    var link = $(e.relatedTarget), modal = $(this);

    // Gather all checked row checkboxes on the page (scoped per-table via data-model)
    var ids = [];
    var models = {};
    $('input:checkbox.form-check-input:checked').each(function() {
      var $inp = $(this);
      var val = $inp.val();
      if (val === undefined || val === 'on' || !Number.isInteger(Number(val))) return; // skip if no value
      ids.push(val);
      var model = $inp.closest('table').data('model') || $inp.data('model') || 'period';
      models[model] = (models[model] || 0) + 1;
    });

    // Fallback to legacy #entitybody selector if none found
    if (ids.length === 0) {
      ids = $("#entitybody input:checkbox:checked").map(function(){ return $(this).val(); }).get();
      // assume period for compatibility
      modal.find('#model_type').val('period');
    } else {
      var modelKeys = Object.keys(models);
      // If all selected checkboxes belong to a single model, set that model; otherwise mark as mixed
      var modelType = (modelKeys.length === 1) ? modelKeys[0] : 'mixed';
      modal.find('#model_type').val(modelType);
    }

    modal.find('.idLength').html(ids.length);
    modal.find('#bulkids').val(ids);
  });
</script>
