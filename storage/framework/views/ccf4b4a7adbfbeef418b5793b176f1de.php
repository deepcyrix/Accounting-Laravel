<?php $__env->startSection('title','Approver'); ?>

<?php $__env->startSection('page-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/forms/repeater.css')); ?>">
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/buttons.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/modals.css')); ?>">
<link href="<?php echo e(asset('doi/css/styles/forms/form-elements.css')); ?>" rel="stylesheet"/>
<style type="text/css">
  .dtheader {
    background: #fff !important; color: #1ea1f1 !important; /*206bc4*/
  }
  .alert-container .alert{
    width: 448px;
    margin-bottom:0px;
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
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create approvers')): ?>
                  <a class="btn btn-primary store-approver me-2" data-bs-toggle="modal" data-bs-target="#modal-edit-approver">
                    <i class="ti ti-plus icon"></i>
                    New
                  </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['export approvers', 'batch-delete approvers'])): ?>
                  <?php echo $__env->make('_partials.drop-actions', [
                    // 'xlxs' => route('portal.master-lists.customers-xlsx')
                  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php endif; ?>
              </div>
            </div>
          </div>
          <div id="tag_container">
            <?php echo $__env->make('portal.organization.master-lists.approvers.table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
<?php echo $__env->make('_partials.modals.repeater-delete', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.batch-delete', ['url' => route('portal.approvers.batchDelete')], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete', ['entity' => 'Approver'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<div class="modal modal-right large fade" id="modal-edit-approver" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="form-title">Add Approver</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="" class="needs-validation" novalidate id="approver-form" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PATCH'); ?>
        <div class="modal-body">
          <div class="mb-3">
            <div class="d-flex py-1 align-items-center">
              <div class="flex-fill">
                <div class="form-label required">Name</div>
                <input type="text" id="approver-name" name="name" placeholder="enter name.." class="form-control" required/>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <div class="d-flex py-1 align-items-center">
              <div class="flex-fill">
                <div class="form-label required">Position</div>
                <input type="text" id="approver-pos" name="position" placeholder="write position.." class="form-control" required/>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Remarks</label>
            <textarea class="form-control" name="remarks" rows="3" placeholder="Remarks"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn flex-grow-1" data-bs-dismiss="modal">Close</button>
          <button type="submit" id="form-submit-btn" class="btn btn-primary flex-grow-1">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?php echo e(asset('doi/js/vendors/jquery.repeater.min.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.checkbox-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.tables.ajax-table-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.forms.search-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.batch-delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<script>
  $(document).on('click', '.store-approver', function () {
    var url = route('portal.approvers.store');
    var modal = $('#approver-form');

    $('#form-title').text('Add Approver');

    modal.attr('action', url);
    modal.find('input[name=_method]').val('POST');
    // console.log(modal.find('input[name=_method]').val());

    //Clears out the whole inputs in the form
    $(':input', '#approver-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>

<script>
  $(document).on('click', '.update-approver', function () {
    var apv_id = $(this).data('id');
    var modal = $('#approver-form');
    var url = route('portal.approvers.update', apv_id);

    $('#form-title').text('Edit Approver');
    modal.attr('action', url);
    modal.find('input[name=_method]').val('PATCH');

    $.get(route('portal.approvers.edit', apv_id), function (data) {
      modal.find('#approver-name').val(data.name);
      modal.find('#approver-pos').val(data.position);
      modal.find("textarea[name='remarks']").val(data.remarks);
      modal.find('#form-submit-btn').text('Update');
    });
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/organization/master-lists/approvers/index.blade.php ENDPATH**/ ?>