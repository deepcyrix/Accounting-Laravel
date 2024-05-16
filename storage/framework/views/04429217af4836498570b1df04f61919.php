<script type="text/javascript">
  $('#doc-printer-btn').click(function() {
    docprint();
  });
  function docprint(){
    $("#form-printable").print({
      addGlobalStyles : true,
      stylesheet : null,
      rejectWindow : true,
      noPrintSelector : ".no-print",
      iframe : true,
      append : null,
      prepend : null,
      title: '<?php echo e($entity.auser()->organization->code .' '.auser()->organization->name); ?>',
    });
  }
</script><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_particles/print-doc-js.blade.php ENDPATH**/ ?>