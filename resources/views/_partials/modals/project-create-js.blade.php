<script>
  $(document).ready(function() {
    $('#project-select').select2({
      dropdownAutoWidth: true,
      width: '100%',
      ajax: {
        url: '/get-projects',
      }
    })

    $('#project-select').on('change', function () {
      var id = $(this).find(':selected').val()
      $('#project-edit').removeClass('d-none')
    })

    $('#project-edit').on('click', function () {
      var id = $('#project-select').find(':selected').val()
      $.get(`/get-project-details/${id}`, function (data) {
        console.log(data)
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
        },
        complete: function ()
        {
          $('#project-submit-btn').prop('disabled', false);
          var select2Element = $('#project-select');
          select2Element.val(null).trigger('change');
          select2Element.select2({
            dropdownAutoWidth: true,
            width: '100%',
            ajax: {
              url: '/get-projects',
            }
          });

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
