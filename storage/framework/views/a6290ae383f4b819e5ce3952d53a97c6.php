<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('vendor-styles'); ?>
  <link href="<?php echo e(asset('css/tabler-flags.min.css')); ?>" rel="stylesheet"/>
  <link href="<?php echo e(asset('css/tabler-payments.min.css')); ?>" rel="stylesheet"/>
  <link href="<?php echo e(asset('css/tabler-vendors.min.css')); ?>" rel="stylesheet"/>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
  <link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/interface/contents/avatar.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/buttons.css')); ?>">
  <style>
    span.verse {
      font-size: 1.15em;
    }
    table.table thead tr th {
      background: #f4f6fa!important;
    }
    table#ar-overview tr th,
    table#ar-overview tr td {
      text-align: center;
    }
    table#ar-overview td:first-child > div.amount {
      font-weight: 500;
    }
    table#ar-overview .amount {
      font-size: 1.15em;
      font-weight: 400;
    }
    .dtheader {
      /* background: #fff !important; */
      /* color: #1ea1f1 !important; */
    }

  </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div class="container-fluid">
    <div class="row">
      <div class="dashboard-heading pb-3">
        <div class="d-flex justify-content-between">
          <div>
            <h1 class="greeting mb-0"><?php echo e(greetings()); ?>, <?php echo e(auser()->first_name); ?></h1>
            <span class="date"><?php echo e(date('d F')); ?>,</span> <span class="day"><?php echo e(date('l')); ?></span>
          </div>
          <div class="time">
            <h1 class="mb-0">
              <?php echo e(date('h:i A')); ?>

            </h1>
            <span class="country float-end">Philippines</span>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-3">
          <div class="card mb-3">
            <div class="card-body py-4">
              <h2 class="greeting mb-3">Welcome to <?php echo e(env('APP_NAME')); ?>, <?php echo e(auser()->first_name); ?>!</h2>
              <span class="verse"><?php echo e(quote()); ?></span>
            </div>
          </div>
        </div>
        <div class="col-lg-9">
          <div id="overview-widgets" class="row mb-1">
            <div class="col-lg-12 mb-3">
              <div class="card">
                <div class="card-body">
                  <div class="empty">
                    <div class="mb-2">
                      <img src="<?php echo e(asset('doi/assets/illustrations/coming-soon.png')); ?>" height="150" alt="">
                    </div>
                    <p class="empty-title">Coming Soon</p>
                    <p class="empty-subtitle">
                      Stay tuned for upcoming features!
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php $__env->stopSection(); ?>




<?php echo $__env->make('_layouts.deep-header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/home.blade.php ENDPATH**/ ?>