
<script>
  $(document).ready(function() {
    var confirmExit = false; 

    $("#btn-edit-sign").click(function() {
      $(this).hide();
      $(".signatories-output").hide()
      $("#signatories-input-settings").show();
    });

    $("#close-edit").click(function() {
      $("#modal-confirm").modal('show');
    });

    $("#exit-nosave").click(function() {
      confirmExit = true;
      $("#modal-confirm").modal('hide');
    });

    $("#done-edit").click(function() {
      // Save the edited signatories here

      $("#signatories-input-settings").hide();
      $("#btn-edit-sign").show();
      $(".signatories-output").show();
    });

    $('#modal-confirm').on('hidden.bs.modal', function () {
      if (confirmExit) {
        $("#signatories-input-settings").hide();
        $("#btn-edit-sign").show();
        $(".signatories-output").show();
      }
      confirmExit = false;
    });
  });
</script>


<script>
  $(document).ready(function() {
    $('.signatory-repeater').repeater({
      show: function() {
        $(this).slideDown();
      },
      hide: function(deleteElement) {
        if (confirm('Are you sure you want to delete this element?')) {
            $(this).slideUp(deleteElement);
        }
      }
    });
  });
</script>