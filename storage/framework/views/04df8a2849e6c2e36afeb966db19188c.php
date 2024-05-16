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
</script><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/checkbox-js.blade.php ENDPATH**/ ?>