<script>
  $(document).ready(function() {
    var select2Project = $('#project-select');
    var select2Customer = $('#customer-select');
    var select2CustomerValue = select2Customer.val();
    var preloadedData;
    var isSelect2Initialized = false;

    function loadInitialData() {
      if (isSelect2Initialized) {
        select2Project.select2('destroy');
        isSelect2Initialized = false;
      }

      $.ajax({
        url: '/get-projects/' + select2CustomerValue,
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

    function setDefaultProject($id) {
      const project_id = $id;
      // if (select2Project.find("option[value='" + project_id + "']").length === 0) {
        $.ajax({
          type: 'GET',
          url: '/get-project-details/' + project_id,
        }).then(function (data) {
          // var selectedOption = new Option(data.name, data.id, true, true);
          // select2Project.append(selectedOption).trigger('change');
          select2Project.val(data.id).trigger('change');
        });
      // } else {
      //   select2Project.val(project_id).trigger('change');
      // }
    }

    select2Project.on('change', function () {
      var id = $(this).find(':selected').val();
      $('#project-edit').removeClass('d-none');
      $('#project-dd').removeClass('col-12');
      $('#project-dd').addClass('col-10');
      $.ajax({
          type: 'GET',
          url: '/get-project-details/' + id,
      }).then(function (data) {
        var element = document.getElementById('project_amt');
        if (element !== null) {
          $('#project_amt').val(data.amount);
          $('#project_amt').change();
        } else {
          console.log("PB required Element does not exist.");
        }
      });
    })

    // $('#project-edit').on('click', function () {
    //   var id = select2Project.find(':selected').val()
    //   $.get(`/get-project-details/${id}`, function (data) {
    //     $('#project-name').val(data.name)
    //     $('#project-start-date').val(data.formattedStart)
    //     $('#project-due-date').val(data.formattedDue)
    //     $('#amount').val(data.amount)
    //     $('#remarks').val(data.remarks)
    //   })
    //   $('#project-submit-btn').html('Update Project')
    //   $('#project-title').html('Update Project')
    //   $('#project-create-form').attr('action', route('core.projects.ajaxUpdate'));

    //   $('<input>').attr({
    //     type: 'hidden',
    //     name: 'project_id',
    //     value: id,
    //     id: 'project-id'
    //   }).appendTo('#project-create-form')
    // })

    $("#project-edit").on('click', function(){
      var id = select2Project.find(':selected').val();
      $.get(`/get-project-details/${id}`, function (data) {
        // window.location.href = `/portal/master-lists/projects?search=${data.name}`;
        window.location.href = route('portal.projects.show',data.vaultCode)
      });
    });

    $('#project-create').on('click', function () {
      // $('#project-submit-btn').prop('disabled', false);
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
          // $('#project-submit-btn').prop('disabled', true);
        },
        success: function(response) {
          $('#project-create-modal').modal('hide');
          $('#project-create-form')[0].reset();
          toastr.success(''+response.message, 'Success!', { "progressBar": true });
          const project_id = response.project.id;
          const vendor_id = response.project.vendor_id;
          select2Project.empty();
          loadInitialData();
          if(project_id){
            setDefaultProject(project_id);
          }
          if(vendor_id){
            getProjects(vendor_id);
            setDefaultProject(project_id);
          }
        },
        complete: function ()
        {
          // $('#project-submit-btn').prop('disabled', false);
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
