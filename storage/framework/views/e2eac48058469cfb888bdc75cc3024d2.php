<script>
  $(document).ready(function() {
    let doctype = '<?php echo e($module); ?>';
    let entry = '<?php echo e($entry); ?>';
    loadSignatories();
    updateOutputSection();

    function loadSignatories() {
      $.ajax({
        url: route('modules.signatories', [doctype, entry]),
        // '/get-module-signatories/' + doctype + '/' + entry,
        method: 'GET',
        dataType: 'json',
        success: function (data) {

          data.signatories.length < 2 ? $('#repeater-div').removeClass('justify-content-center') : $('#repeater-div').addClass('justify-content-center');

          $.each(data.signatories, function (index, signatory) {
            var outputSignatory = `
            <div class="signatory-entry col-4">
              <div class="sign-title">${signatory.title}</div>
              <div class="fw-bold mt-4">
                <div class="signatory-name">${signatory.name}</div>
                <small class="text-danger existential">
                  `;
                  var approverExists = false;
                  $.each(data.approvers, function(index, approver) {
                    if (signatory.name !== null && signatory.name === approver.name) {
                      approverExists = true;
                      return false; // Break out of the loop since the approver is found
                    }
                  })
                  if (!approverExists) {
                    outputSignatory += `Approver no longer exists!`;
                  }
                  outputSignatory +=`
                </small>
              </div>
              <div id="position">${signatory.position}</div>
            </div>
            `;
            $('#signatories-output-div').append(outputSignatory);

            var signatoryItem = `
              <div class="signatory-entry col-4 row p-1 m-0" data-repeater-item>
                <div class="col p-0 mt-4 signatory-input">
                  <div class="form-group d-block">
                    <input type="text" class="form-control sign-title text-center" name="signatories[${signatory.level}][sign_title]" value="${signatory.title}" placeholder="Role Title">
                    <small class="form-hint">example: Prepared By, Approved By, etc.</small>
                  </div>
                  <div class="form-group d-block my-2">
                    <select  name="signatories[${signatory.level}][sign_name]" class="form-select selectApprover sign-name" id="" data-cy="signatories-name">
                      `;
                    signatoryItem += `<option value="" disabled selected>Select Approver</option>`;

                    $.each(data.approvers, function(index, approver) {
                      signatoryItem += `
                      <option value="${approver.name}" data-position="${approver.position}"
                      ${signatory.name === approver.name ? 'selected' : ''} >
                        ${approver.name}
                      </option>`;
                    });

                    signatoryItem += `
                    </select>
                  </div>
                  <div class="form-group d-block">
                    <input type="text" class="form-control sign-position text-center" name="signatories[${signatory.level}][sign_position]" value="${signatory.position}" placeholder="Position" readonly>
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
            var selectApprover = $('#repeater-div').find('.sign-name');
            selectApprover.select2({
              dropdownAutoWidth: true,
              width: '100%'
            });
            // fetchOptions(selectApprover,signatory.name);
             // Trigger change event for selectApprover to update position
             selectApprover.on('change', function() {
              var position = $(this).find(':selected').data('position');
              $(this).closest('.signatory-entry').find('.sign-position').val(position);
            });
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
              <div class="fw-bold mt-4 ${name ? '' :'text-danger'}">${name ?? 'No selected approver'}</div>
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

      // flashAlert(`Please save ' ${kebabToWords(pluralToSingular(doctype))}, ' to update signatories..`, 'warning');
      // flashAlert('Signatories updated to form entry..', 'warning');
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
  function fetchOptions(selectElement,selected = null) {
    // Make an AJAX request to fetch options
    $.ajax({
      url: route('approvers.fetch'),
      method: 'GET',
      success: function(response) {
        // Populate Select2 with fetched options
        selectElement.empty(); // Clear existing options
        selectElement.append('<option value="" disabled selected>Select Approver</option>'); // Add default option
        $.each(response, function(key, value) {
          var option = $('<option></option>').attr('value', value.name).attr('data-position', value.position).text(value.name);
          if (selected !== null && selected === value.name) {
              option.attr('selected', 'selected');
          }
          selectElement.append(option); // Add fetched options
        });
        // Initialize Select2
        selectElement.select2({
            dropdownAutoWidth: true,
            width: '100%'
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
        var repeaterItem = $(this);
        $(this).slideDown();
        fetchOptions(repeaterItem.find('.selectApprover'));
        repeaterItem.find('.selectApprover').on('change', function() {
          var position = $(this).find(':selected').data('position');
          repeaterItem.find('.sign-position').val(position);
        });
      },
      hide: function(deleteElement) {
        var modalConfirm = $('#modal-remove-repeater-item');
        modalConfirm.modal('show');

        $('#remove-signatory').on('click', function() {
          modalConfirm.modal('hide');
          let alert = document.getElementById("alert-success")
          alert.classList.remove("d-none");
          document.getElementById("success-msg").innerHTML = 'Signatory removed successfully'
          setTimeout(function() {
            alert.classList.add('fade-out');
          }, 1100);
          deleteElement();
        });
      }
    });

    $("#submit-btn").submit(function(e) {
      e.preventDefault();
      const formData = $(this).serialize();
    });
  });
</script>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/signatories/edit-page-js.blade.php ENDPATH**/ ?>