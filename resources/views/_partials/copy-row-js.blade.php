<script>
  $(document).ready(function() {
    $('.copy-row').click(function() {
      var row = $(this).closest('tr');
      var rowDataArray = [];
      row.find('td:not(:first-child):not(:last-child)').each(function() {
        rowDataArray.push($(this).text().trim());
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
