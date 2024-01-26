<script>
  $(document).ready(function() {
    var select2Project = $('.projectselect');
    var preloadedData;
    var isSelect2Initialized = false;

    function loadInitialData() {
      if (isSelect2Initialized) {
        select2Project.select2('destroy');
        isSelect2Initialized = false;
      }

      $.ajax({
        url: '/get-projects',
        dataType: 'json',
        success: function (data) {
          //preloadedData = data; // Store the data in the variable
          initializeProject(); // Initialize Select2 with the data
        },
        error: function (error) {
          console.error(error);
        }
      });
    }

    function initializeProject(data) {
      select2Project.select2({
        data: data, // Use the preloaded data
        dropdownAutoWidth: true,
        width: '100%',
        placeholder: "Select Project",
      });
      isSelect2Initialized = true;
    }

    loadInitialData();
    @if(isset($advanceEntry))
      setDefaultProject({{ $advanceEntry->project_id }});
    @endif

    @if(isset($order))
      setDefaultProject({{ $order->project_id }});
    @endif

    @if(isset($invoice))
      setDefaultProject({{ $invoice->project_id }});
    @endif

    @if(isset($ba))
      setDefaultProject({{ $ba->project_id }});
    @endif

    @if(isset($pr))
      setDefaultProject({{ $pr->project_id }});
    @endif

    @if(isset($ot))
      setDefaultProject({{ $ot->project_id }});
    @endif

    function displayResponse(response) {
      toggleProjectInfo('#span-amt', 'Contract Amount', response.project.amount);
      if (response.project.amount && response.project.terms) {
      } else {
        let errorMessage = 'Please update required information:';
        if (!response.project || !response.project.amount) {
          errorMessage += ' <br>Project Contract Amount is missing.';
        }
        if (!response.project || !response.project.terms) {
          errorMessage += ' <br>Project Contract Terms is missing.';
        }        
        var warningAlert = `
        <div class="alert alert-important bg-warning-lt alert-dismissible" role="alert">
          <div class="d-flex">
            <div class="me-1">
              <i class="ti ti-alert-triangle icon"></i>
            </div>
            <div>
              ${errorMessage}, 'Notice!'
            </div>
          </div>
          <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
        </div>`;
        $('#alert-con').append(warningAlert);
      }
    }

    function setDefaultProject($id) {
      const project_id = $id;
      $.ajax({
        type: 'GET',
        url: route('project.terms', project_id),
      }).then(function(response) {
        select2Project.val(response.project.id).trigger('change');
      });
    }

    function toggleProjectInfo(elementId, type, value, color) {
      const $spanEl = $(elementId);
      color = color ?? 'pink';
      if (value) {
        $spanEl.text(value);
        $spanEl.removeClass('badge badge-outline text-' + color);
      } else {
        $spanEl.text('No ' + type + ' Found');
        if (!$spanEl.hasClass('badge badge-outline text-' + color)) {
          $spanEl.addClass('badge badge-outline text-' + color);
        }
      }
    }
    // End Page loading related

    // Selection Changes
    select2Project.on('change', function () {
      var id = $(this).find(':selected').val();
      $('#term-add').removeClass('d-none');
      $('#project-edit').removeClass('d-none');
      $('#project-dd').removeClass('col-12');
      $('#project-dd').addClass('col-10');
      $.ajax({
          type: 'GET',
          url: route('project.terms', id),
      }).then(function (response) {
        var element = document.getElementById('project_amt');
        if (element !== null) {
          $('#project_amt').val(response.project.amount);
          $('#project_amt').change();
          $("#term-add").attr("href", "/portal/projects/" + response.cipher);
          $("#term-add").attr("target", "_blank");
          var $select = $('#termSelect');
          $select.empty();
          $select.append($('<option>', {
                value: "",
                text: "Select %",
                disabled: true,
                selected: true
          }));
          if(response.terms) {
            $.each(response.terms, function(index, term) {
              var prefix = 'PB';
              if (index === 0) {
                  prefix = 'DP';
              } else if (index === response.terms.length - 1) {
                  prefix = 'FB';
              }

              if (prefix === 'PB') {
                  prefix = 'PB' + (index + 1);
              }

              $select.append($('<option>', {
                // value: term.percentage,
                value: term.id,
                text: prefix + ": " + term.percentage + "%",
                selected: term.invoice_id !== null,
                disabled: term.invoice_id !== null
              })).trigger('change');
            });
            let alert = document.getElementById("alert-success")
            alert.classList.remove("d-none");
            document.getElementById("success-msg").innerHTML = 'Project amount and billing progress percentage loaded.., Success'
            setTimeout(function() {
              alert.classList.add('fade-out');
            }, 1100);
          } else {
            if(response.message) {
              var warningAlert = `
              <div class="alert alert-important bg-warning-lt alert-dismissible" role="alert">
                <div class="d-flex">
                  <div class="me-1">
                    <i class="ti ti-alert-triangle icon"></i>
                  </div>
                  <div>
                    ${response.message}, 'Warning!'
                  </div>
                </div>
                <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
              </div>`;
              $('#alert-con').append(warningAlert);
            }
          }
        } else {
          // console.log("PB required Element does not exist.");
        }
      });
    })
    // End Selection Changes

    // Modal related
    $('#project-create').on('click', function () {
      $('#project-submit-btn').html('Create Project')
      $('#project-title').html('Create Project')
      $('#project-request').remove()
      $('#project-id').remove()
      $('#project-create-form')[0].reset();
      $('#project-create-form').attr('action', route('core.projects.ajaxStore'));
    })

    $('#project-edit').on('click', function () {
      var id = select2Project.find(':selected').val()
      $.get(route('project.fetch', id), function (data) {
        $('#project-name').val(data.name)
        $('#project-start-date').val(data.formattedStart)
        $('#project-due-date').val(data.formattedDue)
        $('#amount').val(data.amount)
        $('#remarks').val(data.remarks)
      })
      $('#project-submit-btn').html('Update Project')
      $('#project-title').html('Update Project')
      $('#project-create-form').attr('action', route('core.projects.ajaxUpdate'));

      $('<input>').attr({
        type: 'hidden',
        name: 'project_id',
        value: id,
        id: 'project-id'
      }).appendTo('#project-create-form')
    });

    $('#project-create-form').submit(function(event) {
      event.preventDefault();
      var form = $('#project-create-form');
      var formData = new FormData(this);
      $.ajax({
        url: form.attr('action'),
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        beforeSend: function ()
        {
          // $('#project-submit-btn').prop('disabled', true);
        },
        success: function(response) {
          $('#project-create-modal').modal('hide');
          $('#project-create-form')[0].reset();
          let alert = document.getElementById("alert-success")
          alert.classList.remove("d-none");
          document.getElementById("success-msg").innerHTML = response.message +','+'Success!'
          setTimeout(function() {
            alert.classList.add('fade-out');
          }, 1100);
          const project_id = response.project.id;
          select2Project.empty();
          loadInitialData();
          if(project_id){
            setDefaultProject(project_id);
          }
        },
        complete: function ()
        {
          $('#project-submit-btn').html('Create Project')
          $('#project-title').html('Create Project')
        },
        error: function(xhr, status, error) {
          var errorToast = `
           <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" style="width:448px">
                <div class="d-flex">
                <div class="me-1">
                    <i class="ti ti-alert-circle icon"></i>
                </div>
                <div id="error-msg" class="error-msg">
                  ${xhr.responseText}, 'Error!'
                </div>
                </div>
                <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
          `;
          $('#alert-con').append(errorToast);
        }
      });
    });
    // End Modal related
  });
</script>
