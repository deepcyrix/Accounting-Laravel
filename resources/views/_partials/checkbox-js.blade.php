<script type="text/javascript">
  $(document).on("click", "td.form-check-input",function(){
    $('.selected').removeClass('selected');
    $(this).find("td").addClass("selected");
  });
  $(document).on("change", ".checkAll",function(){
    $(".form-check-input").prop("checked", this.checked);
    var searchIDs = $("#entitybody input:checkbox:checked").map(function(){
      return $(this).val();
    }).get();
  });
</script>