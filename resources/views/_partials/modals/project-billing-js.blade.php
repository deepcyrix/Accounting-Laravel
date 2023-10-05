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
          preloadedData = data; // Store the data in the variable
          initializeProject(preloadedData); // Initialize Select2 with the data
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
        toastr.options.allowHtml = true;
        toastr.warning(errorMessage, 'Notice!', {
          "progressBar": true
        });
      }
    }

    function setDefaultProject($id) {
      const project_id = $id;
      // if (select2Project.find("option[value='" + project_id + "']").length === 0) {
        $.ajax({
          type: 'GET',
          url: '/get-project-terms/' + project_id,
        }).then(function(response) {
          // var selectedOption = new Option(response.project.name, response.project.id, true, true);
          // select2Project.append(selectedOption).trigger('change');
          select2Project.val(response.project.id).trigger('change');
          // var $option = select2Project.find('option[value="' + response.project.id + '"]');

          // if ($option.length > 0) {
          //   // If the option exists, update its text
          //   $option.text(response.project.name);
          //   select2Project.val(response.project.id).trigger('change');
          // } else {
          //     // If the option does not exist, create a new one
          //     var newOption = new Option(response.project.name, response.project.id, true, true);
          //     select2Project.append(newOption).trigger('change');
          // }
          // displayResponse(response);
        });
      // } else {
      //   select2Project.val(project_id).trigger('change');
      // }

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
          url: '/get-project-terms/' + id,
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
                value: term.percentage,
                text: prefix + ": " + term.percentage + "%",
                selected: term.invoice_id !== null,
                disabled: term.invoice_id !== null
              }));
            });
            toastr.success('Project amount and billing progress percentage loaded..', 'Success!', { "progressBar": true });
          } else {
            if(response.message) {
              toastr.error(response.message, 'Error!', { "progressBar": true });
            }
          }
        } else {
          console.log("PB required Element does not exist.");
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
      $.get(`/get-project-details/${id}`, function (data) {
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
          console.log(response);
          $('#project-create-modal').modal('hide');
          $('#project-create-form')[0].reset();
          toastr.success(''+response.message, 'Success!', { "progressBar": true });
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
          toastr.error(''+xhr.responseText, 'Error!', { "progressBar": true });
        }
      });
    });
    // End Modal related
  });
</script>
