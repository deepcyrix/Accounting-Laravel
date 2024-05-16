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
          preloadedData = data;
          initializeProject(preloadedData);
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
    <?php if(isset($advanceEntry)): ?>
      setDefaultProject(<?php echo e($advanceEntry->project_id); ?>);
    <?php endif; ?>

    <?php if(isset($order)): ?>
      setDefaultProject(<?php echo e($order->project_id); ?>);
    <?php endif; ?>

    <?php if(isset($invoice)): ?>
      setDefaultProject(<?php echo e($invoice->project_id); ?>);
    <?php endif; ?>

    <?php if(isset($ba)): ?>
      setDefaultProject(<?php echo e($ba->project_id); ?>);
    <?php endif; ?>

    <?php if(isset($pr)): ?>
      setDefaultProject(<?php echo e($pr->project_id); ?>);
    <?php endif; ?>

    <?php if(isset($ot)): ?>
      setDefaultProject(<?php echo e($ot->project_id); ?>);
    <?php endif; ?>

    <?php if(old('project_id')): ?>
      setDefaultProject(<?php echo e(old('project_id')); ?>);
    <?php endif; ?>

    function setDefaultProject($id) {
      const project_id = $id;
        $.ajax({
          type: 'GET',
          url: route('project.fetch', project_id),
        }).then(function (data) {
          select2Project.val(data.id).trigger('change');
        });
    }

    select2Project.on('change', function () {
      var id = $(this).find(':selected').val();
      $('#project-edit').removeClass('d-none');
      $('#project-dd').removeClass('col-12');
      $('#project-dd').addClass('col-10');
      $.ajax({
          type: 'GET',
          url: route('project.fetch', id),
      }).then(function (data) {
        var element = document.getElementById('project_amt');
        if (element !== null) {
          $('#project_amt').val(data.amount);
          $('#project_amt').change();
        } else {
          // console.log("PB required Element does not exist.");
        }
      });
    })

    $("#project-edit").on('click', function(){
      var id = select2Project.find(':selected').val();
      $.get(route('project.fetch', id), function (data) {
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
      if (form[0].checkValidity() === false) {
        event.preventDefault();
      }
      else{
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
            document.getElementById("success-msg").innerHTML = response.message;
            setTimeout(function() {
              alert.classList.add('fade-out');
            }, 1100);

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
            $('#project-create-modal').modal('hide');

            flashAlert(`${xhr.responseText}`);
          }
        });
      }
    });
  });
</script>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/modals/project-create-js.blade.php ENDPATH**/ ?>