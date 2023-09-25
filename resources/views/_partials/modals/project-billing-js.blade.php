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
        toastr.error(errorMessage, 'Notice!', {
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
          console.log(response);
          console.log('from set default project');
          var selectedOption = new Option(response.project.entry, response.project.id, true, true);
          select2Project.append(selectedOption).trigger('change');
        });
      // } else {
      //   select2Project.val(project_id).trigger('change');
      // }
      displayResponse(response);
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
    $('.projectselect').on('select2:select', function(e) {
      const selectedValue = e.params.data.id;
      var editLink = $('#project-edit');
      if (!editLink.is(":visible")) {
        editLink.toggle(true);
      }
      $.ajax({
        url: '/get-project-terms/' + selectedValue,
        type: 'GET',
        success: function(response) {
          // console.log(response);
          // console.log('selection changes');
          $('#project_amt').val(response.project.amount);
          $('#project_amt').trigger('change');
          displayResponse(response);
        },
        error: function(error) {
          console.error(error);
        }
      });
    });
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
    })

    $(document).ready(function() {
      $('#create-project-form').submit(function(event) {
        event.preventDefault();
        var form = $(this);
        var formData = new FormData(form[0]);
        var submitBtn = $('#form-submit-btn');

        $.ajax({
          url: form.attr('action'),
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function(response) {
            $('#modal-create').modal('hide');
            const project_id = response.project_id;

            loadInitialData();
            if(project_id){
              setDefaultProject(project_id);
            }

            form[0].reset();
            toastr.success('' + response.message, 'Success!', {
              "progressBar": true
            });
          },
          complete: function() {
            $('#project-submit-btn').html('Create Project')
            $('#project-title').html('Create Project')
          },
          error: function(xhr, status, error) {
            toastr.error('' + xhr.responseText, 'Error!', {
              "progressBar": true
            });
          }
        });
      });
    });
    // End Modal related
  });
</script>
