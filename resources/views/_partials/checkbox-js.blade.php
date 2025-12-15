<script type="text/javascript">
  // When a row checkbox is clicked, highlight its row
  $(document).on("click", "input.form-check-input", function(){
    // Remove existing highlights in the same table
    var $table = $(this).closest('table');
    $table.find('.selected').removeClass('selected');
    // Highlight the clicked row
    $(this).closest('tr').addClass('selected');
  });

  // Scope the "check all" to only affect checkboxes inside the same table
  $(document).on("change", ".checkAll", function(){
    var $table = $(this).closest('table');
    // Toggle only inputs with .form-check-input inside the same table
    $table.find('input.form-check-input').prop('checked', this.checked);

    // Collect checked IDs within this table's tbody (if needed elsewhere)
    var searchIDs = $table.find('tbody input:checkbox:checked').map(function(){
      return $(this).val();
    }).get();
  });
</script>