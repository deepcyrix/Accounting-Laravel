<script>
  $(document).ready(function() {
    loadSignatories();
    let doctype = '{{ $module }}';
    function loadSignatories() {
      $.ajax({
        url: '/get-signatories/' + doctype,
        method: 'GET',
        dataType: 'json',
        success: function (data) {
          // console.log(data);
          // $('#repeater-div').empty();
          $.each(data, function (index, signatory) {
            var signatoryItem = `
              <div class="signatory-entry col-4 row p-1 m-0" data-repeater-item>
                <div class="col p-0 mt-4 signatory-input">
                  <div class="form-group d-block">
                    <input type="text" class="form-control sign-title text-center" name="sign_title_${signatory.level}" value="${signatory.title}" placeholder="Role Title">
                  </div>
                  <div class="form-group d-block">
                    <input type="text" class="form-control text-center fw-bold mt-4" name="sign_name_${signatory.level}" value="${signatory.name}" placeholder="Name">
                  </div>
                  <div class="form-group d-block">
                    <input type="text" class="form-control text-center" name="sign_position_${signatory.level}" value="${signatory.position}" placeholder="Position">
                  </div>
                </div>
                <div class="col-auto p-0">
                  <button class="btn btn-icon btn-ghost-danger mt-4" type="button" data-repeater-delete>
                    <i class="ti ti-x icon"></i>
                  </button>
                </div>
              </div>
            `;
            $('#repeater-div').append(signatoryItem);
          });
        },
        error: function (error) {
          console.error(error);
        }
      });
    }

    var confirmExit = false;

    $("#btn-edit-sign").click(function() {
      $(this).hide();
      $(".signatories-output").hide()
      $("#signatories-input-settings").show();
      // console.log('btn-edit-sign clicked');
      // loadSignatories();
    });

    $("#add-item").click(function() {
      console.log('btn-add-item clicked');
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
      createButton: $('#add-item'),
      show: function() {
        $(this).slideDown();
      },
      hide: function(deleteElement) {
        var modalConfirm = $('#modal-remove-repeater-item');
        modalConfirm.modal('show');

        $('#remove-signatory').on('click', function() {
          modalConfirm.modal('hide');
          toastr.success('Signatory item removed successfully');
          $(deleteElement).slideUp();
        });
      }
    });
  });
</script>
