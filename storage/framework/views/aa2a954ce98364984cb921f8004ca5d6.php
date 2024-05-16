<?php $__env->startSection('title', 'Forgot Password'); ?>

<?php $__env->startSection('page-styles'); ?>
  <link href="<?php echo e(asset('doi/css/styles/pages/authentication/auth-style.css')); ?>" rel="stylesheet"/>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div id="forgot-pass" class="page page-center">
    <div class="container-tight">
      <form class="card card-lg border-0" action="." method="get" autocomplete="off">
        <div class="card-body pt-5">
    <!-- STEP 2 (PASSWORD RESET): Check email for a password reset link -->
          <div class="step-2">
            <div class="text-center mb-4">
              <?php echo $__env->make('_layouts.sections.branding.logo', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <h2 class="card-title text-center mb-3">Check your email</h2>
            <div class="text-center mb-4">
              <div class="text-muted">
                We sent a password reset link to
                <p class="fw-bold"><?php echo e(request()->input('email')); ?></p>
              </div>
            </div>
            
            <div class="text-center text-muted mt-3">
              Didn't receive the email? <a class="muted-link" href="<?php echo e(route('password.email', ['email' => request()->email])); ?>" tabindex="-1">Click here to resend</a>
            </div>
            <div class="text-center text-muted mt-3">
              <a class="muted-link" href="<?php echo e(route('login')); ?>" tabindex="-1">Back to login</a>
            </div>
          </div>
    <!-- STEP 2 (PASSWORD RESET) END -->
        </div>
      </form>
    </div>
  </div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection("page-scripts"); ?>
  <script src="<?php echo e(asset('doi/js/scripts/functions/show-pass.js')); ?>"></script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('_layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/auth/passwords/reset/2-check-email.blade.php ENDPATH**/ ?>