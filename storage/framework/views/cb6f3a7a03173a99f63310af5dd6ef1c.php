<?php $__env->startSection('title', 'Forgot Password'); ?>

<?php $__env->startSection('page-styles'); ?>
  <link href="<?php echo e(asset('doi/css/styles/pages/authentication/auth-style.css')); ?>" rel="stylesheet"/>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div id="forgot-pass" class="page page-center">
    <div class="container-tight">
      <div class="card card-lg border-0">
        <div class="card-body pt-5">
    <!-- STEP 4 (PASSWORD RESET): Password Reset successful confirmation -->
          <div class="step-4">
            <div class="text-center mb-4">
              <?php echo $__env->make('_layouts.sections.branding.logo', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <h2 class="card-title text-center mb-3">Password Reset Confirmed</h2>
            <div class="text-center mb-4">
              <div class="text-muted">
                <i class="ti ti-checks icon text-success"></i> <i><b><?php echo e(request()->email); ?></b></i><br />
                Your password has been successfully reset. Click below to continue logging-in.
              </div>
            </div>
            <div class="form-footer">
              <a href="<?php echo e(route('login')); ?>" class="btn btn-primary w-100">Back to Login</a>
            </div>
          </div>
    <!-- STEP 4 (PASSWORD RESET) END -->
        </div>
    </div>
  </div>
  </div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('_layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/auth/passwords/reset/4-success.blade.php ENDPATH**/ ?>