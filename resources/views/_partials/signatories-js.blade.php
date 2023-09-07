<script>
  $(document).ready(function() {
    let doctype = '{{ $module }}';
    loadSignatories();
    updateOutputSection();

    // Function to generate unique names for inputs
    // function generateInputNames(index) {
    //     return {
    //         title: 'signatories[' + index + '][sign_title]',
    //         name: 'signatories[' + index + '][sign_name]',
    //         position: 'signatories[' + index + '][sign_position]'
    //     };
    // }

    function loadSignatories() {
      $.ajax({
        url: '/get-signatories/' + doctype,
        method: 'GET',
        dataType: 'json',
        success: function (data) {

          data.length < 2 ? $('#repeater-div').removeClass('justify-content-center') : $('#repeater-div').addClass('justify-content-center');

          var index = 0; // Initialize the index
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
            // var inputNames = generateInputNames(index);
            // Update input field names with unique names
            // $(this).find('.sign-title').attr('name', inputNames.title);
            // $(this).find('.sign-name').attr('name', inputNames.name);
            // $(this).find('.sign-position').attr('name', inputNames.position);
            // index++;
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

    $("#btn-edit-sign").click(function() {
      $(this).hide();
      $(".signatories-output").hide()
      $("#signatories-input-settings").show();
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
      updateOutputSection();
      $("#signatories-input-settings").hide();
      $("#btn-edit-sign").show();
      $(".signatories-output").show();
      toastr.warning('Signatory changes are updated but not yet saved unless the ' + kebabToWords(pluralToSingular(doctype)) + ' document is saved..');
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

    $("#submit-btn").submit(function(e) {
      e.preventDefault();
      const formData = $(this).serialize();
      console.log(formData);
    });
  });
</script>
