<?php $__env->startSection('title', 'Cash Flow Categories'); ?>

<?php $__env->startSection('vendor-styles'); ?>

<link rel="stylesheet" href="<?php echo e(asset ('doi/js/vendors/jstree/jstree.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/interface/components/tabs.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('doi/prime/css/cashflow-categories.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div class="container-fluid">
    <div class="cash-pos-tabs mb-3">
      <ul class="nav nav-tabs-primary tabs-line" data-bs-toggle="tabs">
        <li class="nav-item ">
          <a href="#tab-inflow-categ" class="nav-link nav-link-title active" data-bs-toggle="tab">
            Cash Inflow
          </a>
        </li>
        <li class="nav-item">
          <a href="#tab-outflow-categ" class="nav-link nav-link-title" data-bs-toggle="tab">
            Cash Outflow
          </a>
        </li>
      </ul>

      <div class="tab-content mt-3">
        <div class="tab-pane active show" id="tab-inflow-categ">
          <?php echo $__env->make('portal.settings.cashflow.categ-inflow', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
        <div class="tab-pane" id="tab-per-bank">
          <?php echo $__env->make('portal.settings.cashflow.categ-outflow', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
  <script src="<?php echo e(asset('doi/js/vendors/jstree/jstree.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>

  <script src="<?php echo e(asset('doi/js/scripts/interface/plugins/cashflow-categories.js')); ?>"></script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/settings/cashflow/categories.blade.php ENDPATH**/ ?>