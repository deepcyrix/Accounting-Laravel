<?php $__env->startSection('title', $organization->name. ' Data Management'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
  <?php echo $__env->make('_partials.tables.styles.header-dark', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <style>
    .icon-sm {
      font-size: 14px;
    }
  </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header-actions'); ?>
<div class="col-auto ms-auto">
  <div class="btn-list">
    <?php echo $__env->make('_partials.forms.search', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['batch-delete sales-orders','export sales-orders'])): ?>
    <?php echo $__env->make('_partials.drop-actions', ['xlxs' => route('portal.reports.sales-xlsx'), 'import' => route('portal.sales-orders.import')], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>
    <a class="btn btn-outline-primary" data-bs-toggle="offcanvas" href="#filtercanvas" role="button" aria-controls="offcanvasEnd"><i class="ti ti-filter icon ms-1"></i>
    </a>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
  <div class="card">
    <div class="row g-0">
      <div class="col-3 d-md-block border-end">
        <?php echo $__env->make('portal.organization._partials.sidemenu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
      <div class="col d-flex flex-column">
        <div class="card-body">
          <div class="mb-3">
            <h2 class="mt-1">
              Data Management
            </h2>
            <p>Here you can manage your export request history..</p>
            <form action="<?php echo e(route('portal.organization.data-management.store')); ?>" method="POST">
              <?php echo csrf_field(); ?>
              <div class="row mb-0">
                <div class="col-4">
                  <label for="modules" class="form-label required">Modules</label>
                  <select id="modules-select" class="form-control" multiple name="modules[]" required>
                    <option value="select-all">Select All</option>
                    <option value="inflows">Inflows</option>
                    <option value="outflows">Outflows</option>
                    <?php $__currentLoopData = $modules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option><?php echo e($module); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
                </div>
                <div class="col">
                  <label for="start_date" class="form-label required">Start Date</label>
                  <input type="date" value="<?php echo e(date('Y-m-d')); ?>" class="form-control" id="start_date" name="start_date" required>
                </div>
                <div class="col">
                  <label for="end_date" class="form-label required">End Date</label>
                  <input type="date" value="<?php echo e(date('Y-m-d')); ?>" class="form-control" id="end_date" name="end_date" required>
                </div>
                <div class="col">
                  <label for="submit" class="form-label">&nbsp;</label>
                  <button type="submit" class="btn btn-primary">
                    <i class="ti ti-download icon"></i>Process Download
                  </button>
                </div>
              </div>
            </form>
            <small>Processing time may take long when range is too big and too many data in selected modules..</small>
          </div>
          <div class="px-3 border">
            <?php echo $__env->make('portal.organization.data-exports.table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
<?php echo $__env->make('_partials.modals.batch-delete', ['url' => route('portal.sales-invoices.batchDelete')], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete', ['entity' => 'Sales Invoice'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('offcanvas'); ?>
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
  var $modulesSelect = $('#modules-select');
  $modulesSelect.select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Module"
  });

  // Event handler for "inflows"
  $modulesSelect.on('select2:select', function(e) {
    if (e.params.data.id === 'inflows') {
      $modulesSelect.val([
        'acknowledgement-receipts',
        'sales-orders',
        'job-orders',
        'sales-invoices',
        'service-invoices',
        'progress-billing-invoices',
        'other-inflows'
      ]).trigger('change');
    }
  });

  // Event handler for "outflows"
  $modulesSelect.on('select2:select', function(e) {
    if (e.params.data.id === 'outflows') {
      $modulesSelect.val([
        'payment-requests',
        'budget-allocations',
        'cash-advances',
        'project-cash-advances',
        'cash-vouchers',
        'check-vouchers',
        'petty-cash-vouchers',
        'telex-vouchers'
      ]).trigger('change');
    }
  });

  $modulesSelect.on('select2:select', function(e) {
    if (e.params.data.id === 'select-all') {
      var optionValues = $modulesSelect.find('option').map(function() {
        return this.value;
      }).get();
      optionValues = optionValues.filter(function(value) {
        return value !== 'select-all' && value !== 'inflows' && value !== 'outflows';
      });
      $modulesSelect.val(optionValues).trigger('change');
    }
  });

  $modulesSelect.on('select2:unselect', function(e) {
    if (e.params.data.id === 'select-all') {
      $modulesSelect.val([]).trigger('change');
    }
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/organization/data-exports/index.blade.php ENDPATH**/ ?>