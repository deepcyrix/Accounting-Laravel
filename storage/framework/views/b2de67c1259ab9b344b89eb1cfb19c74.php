<?php $__env->startSection('title',' Projects'); ?>

<?php $__env->startSection('page-styles'); ?>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<style type="text/css">
  .dtheader {
    background: #fff !important; color: #1ea1f1 !important; /*206bc4*/
  }
  .alert-container .alert{
    width: 448px;
    margin-bottom: 0px;
  }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header-actions'); ?>
<div class="col-auto ms-auto">
  <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
    <?php echo $__env->make('_partials.error-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_partials.warning-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_partials.danger-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_partials.info-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
  <div class="card">
    <div class="row g-0">
      <div class="col-2 d-md-block border-end">
        <?php echo $__env->make('portal.organization._partials.masterlist-sidemenu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
      <div class="col d-flex flex-column mb-4">
        <div class="card-body">
          
          <div class="row mb-3">
            <div class="col-4">
              <?php echo $__env->make('_partials.forms.search', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <div class="col-auto ms-auto">
              <div class="d-flex align-items-center">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create projects')): ?>
                  <a class="store-project btn btn-primary store-record me-2" id="project-create" data-bs-toggle="modal" data-bs-target="#project-create-modal">
                    <i class="ti ti-plus icon"></i>
                    New
                  </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['batch-delete projects', 'export projects'])): ?>
                  <?php echo $__env->make('_partials.drop-actions', [], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php endif; ?>
                
              </div>
            </div>
          </div>
          <div id="tag_container">
            <?php echo $__env->make('portal.organization.master-lists.projects.table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('modals'); ?>
<?php echo $__env->make('_partials.modals.batch-delete', ['url' => route('portal.projects.batchDelete')], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete', ['entity' => 'Project'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<div class="modal modal-right fade" id="project-create-modal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="project-title">Create Project</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form class="needs-validation" novalidate id="project-create-form" method="POST" enctype="multipart/form-data" action="<?php echo e(route('portal.projects.quickCreate')); ?>">
        <?php echo csrf_field(); ?>
        <div class="modal-body">
          <div class="row">
            <div class="col-12 mb-3">
              <label for="type" class="form-label required" required>Select Type</label>
              <select name="type" class="form-select" id="type" required>
                <option value="" selected disabled>Select ..</option>
                <option value="vendor">For Vendor</option>
                <option value="customer">For Customer</option>
              </select>
              <?php echo $__env->make('_partials.validation', [
                'invalid' => 'select Type'
              ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <div class="col-12 mb-3" id="for-vendor" style="display: none;">
              <label for="vendor_id" class="form-label required">For Vendor</label>
              <select name="vendor_id" class="form-select customerselect" id="vendor_id"  required>
                <option value=""></option>
                <?php $__currentLoopData = auser()->organization?->vendors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vendor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($vendor->id); ?>"><?php echo e($vendor?->entry); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
              <?php echo $__env->make('_partials.validation', [
                'invalid' => 'select Vendor'
              ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <div class="col-12 mb-3" id="for-customer" style="display: none;">
              <label for="customer_id" class="form-label required">For Customer</label>
              <select name="customer_id" class="form-select customerselect" id="customer_id" required>
                <option value=""></option>
                <?php $__currentLoopData = auser()->organization?->customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($customer->id); ?>"><?php echo e($customer?->entry); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
              <?php echo $__env->make('_partials.validation', [
                'invalid' => 'select Customer'
              ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <div class="col-12 mb-3">
              <label for="project-name" class="form-label required">Name</label>
              <input type="text" name="name" id="project-name" class="form-control" placeholder="Name" required>
              <?php echo $__env->make('_partials.validation', [
                  'invalid' => 'enter name'
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <div class="col-12 mb-3">
              <label class="form-label">Remarks <span class="text-small">(Optional)</span></label>
					    <textarea id="remarks" class="form-control mb-3" name="remarks" rows="4" placeholder="Enter Remarks"></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn flex-grow-1" data-bs-dismiss="modal" aria-label="Close">
            Cancel
          </button>
          <button type="submit" id="project-submit-btn" class="btn btn-primary flex-grow-1">
            Create Project
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.checkbox-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.tables.ajax-table-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.forms.search-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.batch-delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<script type="text/javascript">
  $('.customerselect').select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select..",
    // allowClear: true,
    dropdownParent: $('#project-create-modal')
  });
</script>
<script>

  $(document).on('click', '.store-record', function () {
    var url = route('portal.projects.quickCreate');
    var modal = $('#project-create-modal');
    var form = $('#project-create-form');

    form.attr('action', url);
    modal.find('#project-title').text('Create Project')
    modal.find('#project-submit-btn').text('Create Project');
    form.find('input[name=_method]').val('PATCH');

    //Clears out the whole inputs in the form
    $(':input','#project-create-modal')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);

    $('.customerselect').val('').trigger('change');
  });

  $('.project-edit').on('click', function () {
      var id = $(this).data('id');
      var cipher = $(this).data('cipher');
      $.get(route('project.fetch', id), function (data) {
        if(data.customer_id){
          $('#type').val('customer').trigger('change');
        }

        if(data.vendor_id){
          $('#type').val('vendor').trigger('change');
        }
        $('#customer_id').val(data.customer_id).trigger('change');
        $('#project-name').val(data.name)
        $('#remarks').val(data.remarks)
      })
      $('#project-submit-btn').html('Update Project')
      $('#project-title').html('Update Project')
      $('#project-create-form').attr('action', route('portal.projects.quickUpdate', cipher));
      $('#project-create-form').find('input[name=_method]').val('PATCH');

      $('<input>').attr({
        type: 'hidden',
        name: 'project_id',
        value: id,
        id: 'project-id'
      }).appendTo('#project-create-form')
  })

  // $(document).on('click','#project-submit-btn', function(){
  //   window.location.reload();
  // });
</script>
<script>
  $(document).ready(function() {
    $('#type').change(function() {
        var selectedOption = $(this).val();
        $('.customerselect').val('').trigger('change');
        if (selectedOption === 'vendor') {
            $('#for-vendor').show();
            $('#for-customer').hide();
            $('#vendor_id').prop('disabled',false)
            $('#customer_id').prop('disabled',true)
        } else if (selectedOption === 'customer') {
            $('#for-vendor').hide();
            $('#for-customer').show();
            $('#customer_id').prop('disabled',false)
            $('#vendor_id').prop('disabled',true)
        } else {
            $('#for-vendor').hide();
            $('#for-customer').hide();
        }
    });
  });

</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/organization/master-lists/projects/index.blade.php ENDPATH**/ ?>