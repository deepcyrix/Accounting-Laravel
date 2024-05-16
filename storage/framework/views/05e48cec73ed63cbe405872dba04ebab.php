<script>
  $(document).ready(function() {
    $('.copy-row').click(function() {
      var row = $(this).closest('tr');
      var rowDataArray = [];
      row.find('td:not(:last-child)').each(function() {
        let toPush = $(this).text().trim();
        if(toPush !== '') {
          rowDataArray.push(toPush);
        }
      });
      var rowDataString = rowDataArray.join('\n');
      var tempInput = $('<textarea>');
      $('body').append(tempInput);
      tempInput.val(rowDataString);
      tempInput.select();
      document.execCommand('copy');
      tempInput.remove();
      flashAlert('Row copied to clipboard', 'success');
    });
  });
</script>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/copy-row-js.blade.php ENDPATH**/ ?>