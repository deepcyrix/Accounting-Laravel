<script>
  $(document).ready(function() {
    let doctype = '{{ $module }}';
    loadSignatories();
    updateOutputSection();

    function loadSignatories() {
      $.ajax({
        url: route('signatories.fetch', doctype),
        method: 'GET',
        dataType: 'json',
        success: function (data) {

          data.length < 2 ? $('#repeater-div').removeClass('justify-content-center') : $('#repeater-div').addClass('justify-content-center');

          $.each(data, function (index, signatory) {
            var outputSignatory = `
            <div class="signatory-entry col-4">
              <div class="sign-title">${signatory.title}</div>
              <div class="fw-bold mt-4">${signatory.name}</div>
              <div id="position">${signatory.position}</div>
            </div>
            `;
            $('#signatories-output-div').append(outputSignatory);

            var signatoryItem = `
              <div class="signatory-entry col-4 row p-1 m-0" data-repeater-item>
                <div class="col p-0 mt-4 signatory-input">
                  <div class="form-group d-block">
                    <input type="text" class="form-control sign-title text-center" name="signatories[${signatory.level}][sign_title]" value="${signatory.title}" placeholder="Role Title">
                  </div>
                  <div class="form-group d-block">
                    <input type="text" class="form-control sign-name text-center fw-bold mt-4" name="signatories[${signatory.level}][sign_name]" value="${signatory.name}" placeholder="Name">
                  </div>
                  <div class="form-group d-block">
                    <input type="text" class="form-control sign-position text-center" name="signatories[${signatory.level}][sign_position]" value="${signatory.position}" placeholder="Position">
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

    function updateOutputSection() {
      var outputSignatories = '';
      var isFirstItem = true;

      $('#repeater-div .signatory-entry').each(function() {
        if (!isFirstItem) {
          var title = $(this).find('.sign-title').val();
          var name = $(this).find('.sign-name').val();
          var position = $(this).find('.sign-position').val();

          var outputSignatory = `
            <div class="signatory-entry col-4">
              <div class="sign-title">${title}</div>
              <div class="fw-bold mt-4">${name}</div>
              <div id="position">${position}</div>
            </div>
          `;

          outputSignatories += outputSignatory;
        }
        isFirstItem = false;
      });

      $('#signatories-output-div').html(outputSignatories);
    }

    var confirmExit = false;
    $("#signatories-input-settings").hide();
    $("#btn-edit-sign").show();
    $(".signatories-output").show();

    $("#btn-edit-sign").click(function() {
      $(this).hide();
      $(".signatories-output").hide()
      $("#signatories-input-settings").show();
    });

    $("#add-item").click(function() {
      // add functions here when add button is clicked
    });

    $("#close-edit").click(function() {
      $("#modal-confirm").modal('show');
    });

    $("#exit-nosave").click(function() {
      confirmExit = true;
      $("#modal-confirm").modal('hide');
    });

    $("#done-edit").click(function() {
      updateOutputSection();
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
  function fetchOptions() {
    // Make an AJAX request to fetch options
    $.ajax({
        url: route('approvers.fetch'),
        method: 'GET',
        success: function(response) {
            // Populate Select2 with fetched options
            $('.approverselect').empty(); // Clear existing options
            $('.approverselect').append('<option value="" disabled selected>Select Something</option>'); // Add default option
            $.each(response, function(key, value) {
                $('.approverselect').append('<option value="' + value.name + '">' + value.name + '</option>'); // Add fetched options
            });
            
            // Initialize Select2
            $('.approverselect').select2({
                dropdownAutoWidth: true,
                width: '100%',
            });
        },
        error: function(xhr, status, error) {
            console.error(error);
        }
    });
}
</script>

<script>
  $(document).ready(function() {
    $('.signatory-repeater').repeater({
      createButton: $('#add-item'),
      show: function() {
        $(this).slideDown();
        setTimeout(function () {
          $('.selectApprover').select2({
            dropdownAutoWidth: true,
            width: '100%',
            placeholder: 'Select Approver'
          });
        }, 100);
      },
      hide: function(deleteElement) {
        var modalConfirm = $('#modal-remove-repeater-item');
        modalConfirm.modal('show');
        $('#remove-signatory').on('click', function() {
          modalConfirm.modal('hide');
          let alert = document.getElementById("alert-success")
          alert.classList.remove("d-none");
          document.getElementById("success-msg").innerHTML = 'Signatory item removed successfully'
          setTimeout(function() {
            alert.classList.add('fade-out');
          }, 1100);
          $(deleteElement).slideUp();
        });
      }
    });

    $("#submit-btn").submit(function(e) {
      e.preventDefault();
      const formData = $(this).serialize();
    });
  });
</script>
