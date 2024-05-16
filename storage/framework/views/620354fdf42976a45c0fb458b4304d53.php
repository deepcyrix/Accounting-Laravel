<?php $__env->startSection('title', 'Fund Accounts'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
  <?php echo $__env->make('_partials.tables.styles.header-dark', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<style>
  .alert-container .alert{
    width: 448px;
  }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header-actions'); ?>
  <div class="col-auto ms-auto">
    <div class="btn-list">
      <?php echo $__env->make('_partials.forms.search', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create fund-accounts')): ?>
      <!-- <a data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"
        href="#" class="btn btn-primary store-record">
        <i class="ti ti-plus me-1 icon"></i>
        New
      </a> -->
      <a href="#" class="btn btn-primary store-record" data-bs-toggle="modal" data-bs-target="#entity-add">
        <i class="ti ti-plus me-1 icon"></i>
        New
      </a>
      <?php endif; ?>
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['batch-delete fund-accounts', 'export fund-accounts'])): ?>
      <?php echo $__env->make('_partials.drop-actions', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php endif; ?>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
<div class="alert-container d-flex justify-content-end p-0" id="alert-con">
  <?php echo $__env->make('_partials.error-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php echo $__env->make('_partials.warning-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php echo $__env->make('_partials.danger-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php echo $__env->make('_partials.info-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</div>
  <?php echo app('arrilot.widget')->run('fund_account'); ?>
  <?php echo $__env->make('_partials.alert-filter', ['allowedQueryParams' => [
    ['display' => 'Category', 'paramName' => 'status'],
  ], 'includesListedStatus' => true], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <div id="tag_container">
    <?php echo $__env->make('funding.fund-accounts.table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('offcanvas'); ?>
<div class="modal modal-right fade" id="entity-add" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><span id="form-title">Add Fund Account</span></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
          <div class="modal-body">
            <form action="" class="needs-validation" id="modal-form" novalidate method="POST" enctype="multipart/form-data">
              <?php echo csrf_field(); ?>
              <?php echo method_field('PATCH'); ?>
              <div class="row">
                <div class="mb-3">
                  <label class="form-label required">Custodian</label>
                  <select class="basic form-select" name="custodian_id" id="custodian_id" required>
                    <option value="" selected disabled>Select custodian</option>
                    <?php $__currentLoopData = $custodians; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($item->id); ?>">
                        <?php echo e($item->name); ?>

                      </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
                  <?php echo $__env->make('_partials.validation', [
                    'invalid' => 'select custodian'
                  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
                <div class="mb-3">
                  <label class="form-label required">Category</label>
                  <select class="form-select" name="category" id="category" required>
                    <option value="" selected disabled>--</option>
                    <option value="revolving">Revolving</option>
                    <option value="petty-cash">Petty Cash</option>
                  </select>
                  <?php echo $__env->make('_partials.validation', [
                    'invalid' => 'select category'
                  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
                <div class="mb-3">
                  <label class="form-label">Label</label>
                  <input type="text" class="form-control" name="label" placeholder="Enter Label" id="label">
                  <?php echo $__env->make('_partials.validation', [
                    'invalid' => 'enter label'
                  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
                <div class="mb-3">
                  <label class="form-label required">Purpose</label>
                  <textarea class="form-control" name="purpose" id="purpose" rows="2" placeholder="purpose" required></textarea>
                  <?php echo $__env->make('_partials.validation', [
                    'invalid' => 'enter purpose'
                  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
                <div class="mb-3">
                  <label class="form-label required">Currency</label>
                  <select class="basic form-select" name="currency_id" id="currency_id" required>
                    <option value="" selected disabled>Select Currency</option>
                    <?php $__currentLoopData = $currencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($item->id); ?>">
                        <?php echo e($item->name); ?>

                      </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
                  <?php echo $__env->make('_partials.validation', [
                    'invalid' => 'select currency'
                  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
                <div class="mb-3">
                  <label class="form-label">Balance Date</label>
                  <input type="date" id="bb_date" class="form-control" name="date" value="<?php echo e(date('Y-m-d')); ?>">
                  <?php echo $__env->make('_partials.validation', [
                    'invalid' => 'select balance date'
                  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
                <div class="mb-3">
                  <label class="form-label" id="bb-label">Balance</label>
                  <input type="text" id="bb_balance" step="0.01" class="maskedInput form-control" name="" placeholder="Balance" value="0.00" data-hidden-input="amount_fieldx">
                  <input type="hidden" id="amount_fieldx" name="balance" />
                  <?php echo $__env->make('_partials.validation', [
                    'invalid' => 'enter beginning balance'
                  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
              </div>
              <div class="modal-footer p-0">
                <button class="btn flex-grow-1 ms-auto" type="button">
                  Cancel
                </button>
                <button class="btn flex-grow-1 btn-primary me-auto" type="submit">
                  Save
                </button>
              </div>
            </form>
          </div>
      </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
<?php echo $__env->make('_partials.modals.batch-delete', ['url' => route(userside().'.fund-accounts.batchDelete')], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete', ['entity' => 'Fund'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<script src="<?php echo e(asset('doi/js/vendors/select2.full.min.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.checkbox-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.tables.ajax-table-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.forms.search-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.batch-delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.amount-masking-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<script>
  $(".basic").select2({
    placeholder: "Select",
    dropdownAutoWidth: true,
    allowClear: true,
    width: '100%',
    dropdownParent: $('#entity-add')
  });
</script>

<script>
  $(document).on('click', '.store-record', function () {
    var url = route('<?php echo e(userside()); ?>' + '.fund-accounts.store');
    var offcanvas = $('#modal-form');

    $('#form-title').text('Add Fund Account');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');
    $('#entity-add').find('input[name=_method]').val('POST');
    offcanvas.find('#bb_date').val('<?php echo e(date('Y-m-d')); ?>');
    offcanvas.find('#bb_balance').val('');

    //Clears out the whole inputs in the form
    offcanvas.find('#custodian_id').val('').trigger('change');
    offcanvas.find('#currency_id').val('').trigger('change');
    $(':input','#offcanvas-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>

<script>
  $(document).on('click', '.update-record', function () {
    var mod_id = $(this).data('id');
    var offcanvas = $('#modal-form');
    var url = route('<?php echo e(userside()); ?>' + '.fund-accounts.update', mod_id);

    $('#form-title').text('Edit Fund Account');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('<?php echo e(userside()); ?>' + '.fund-accounts.edit', mod_id), function (data) {
      offcanvas.find('#custodian_id').val(data[0].custodian_id).trigger('change');
      offcanvas.find('#category').val(data[0].category).attr('selected', 'selected');
      offcanvas.find('#label').val(data[0].label);
      offcanvas.find('#purpose').val(data[0].purpose);
      offcanvas.find('#currency_id').val(data[0].currency_id).trigger('change');
      offcanvas.find('#bb_date').val(data[2]);
      offcanvas.find('#bb_balance').val(data[1]);
      offcanvas.find('#form-submit-btn').text('Update');
    });
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.'.userside(), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/funding/fund-accounts/index.blade.php ENDPATH**/ ?>