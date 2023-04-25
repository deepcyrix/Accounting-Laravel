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
      title: '{{ $entity.$org->code .' '.$org->name }}',
    });
  }
</script>