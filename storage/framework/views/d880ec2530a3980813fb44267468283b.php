<?php $__env->startSection('title', 'Account Activity Logs'); ?>

<?php $__env->startSection('page-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/timeline.css')); ?>">
<style>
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
      <div class="col-3 d-md-block border-end">
        <?php echo $__env->make('account.partials.settings-sidemenu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
      <div class="col d-flex flex-column">
        <div class="card-body">
          <h2 class="mt-1 mb-4">Activity Logs</h2>
            <div class="d-flex py-1 align-items-center">
              <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('user-logs');

$__html = app('livewire')->mount($__name, $__params, 'lw-312083685-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php $__env->stopSection(); ?>


<?php $__env->startSection('vendor-scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.' . userside(), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/account/activities.blade.php ENDPATH**/ ?>