<script>
  $(document).ready(function() {

    var select2Project = $('#project-select');
    select2Project.select2({
      dropdownAutoWidth: true,
      width: '100%',
      placeholder: "Select Projects",
      ajax: {
        url: '/get-projects',
      }
    });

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

    function setDefaultProject($id) {
      const project_id = $id;
      $.ajax({
          type: 'GET',
          url: '/get-project-details/' + project_id,
      }).then(function (data) {
        var selectedOption = new Option(data.name, data.id, true, true);
        select2Project.append(selectedOption).trigger('change');
      });
    }

    $('#project-select').on('change', function () {
      var id = $(this).find(':selected').val()
      $('#project-edit').removeClass('d-none')
    })

    $('#project-edit').on('click', function () {
      var id = $('#project-select').find(':selected').val()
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

    $('#project-create').on('click', function () {
      $('#project-submit-btn').prop('disabled', false);
      $('#project-submit-btn').html('Create Project')
      $('#project-title').html('Create Project')
      $('#project-request').remove()
      $('#project-id').remove()
      $('#project-create-form')[0].reset();
      $('#project-create-form').attr('action', route('core.projects.ajaxStore'));
    })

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
          $('#project-submit-btn').prop('disabled', true);
        },
        success: function(response) {
          $('#project-create-modal').modal('hide');
          $('#project-create-form')[0].reset();
          toastr.success(''+response.message, 'Success!', { "progressBar": true });
          var select2Project = $('#project-select');
          var selectedOption = new Option(response.project.name, response.project.id, true, true);
          select2Project.append(selectedOption).trigger('change');
        },
        complete: function ()
        {
          $('#project-submit-btn').prop('disabled', false);
          $('#project-submit-btn').html('Create Project')
          $('#project-title').html('Create Project')
        },
        error: function(xhr, status, error) {
          toastr.error(''+xhr.responseText, 'Error!', { "progressBar": true });
        }
      });
    });
  });
</script>
