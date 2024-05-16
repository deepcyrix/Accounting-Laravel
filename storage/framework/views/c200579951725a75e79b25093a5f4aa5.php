<?php $__env->startSection('title', 'Forgot Password'); ?>

<?php $__env->startSection('page-styles'); ?>
  <link href="<?php echo e(asset('doi/css/styles/pages/authentication/auth-style.css')); ?>" rel="stylesheet"/>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div id="forgot-pass" class="page page-center">
    <div class="container-tight">
      <form class="card card-lg border-0" action="<?php echo e(route('password.email')); ?>" method="post" autocomplete="off">
        <?php echo csrf_field(); ?>
        <div class="card-body pt-5">

    <!-- STEP 1 (PASSWORD RESET): Input email address for a password reset link -->
          <div class="step-1">
            <div class="text-center mb-4">
              <?php echo $__env->make('_layouts.sections.branding.logo', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <h2 class="card-title text-center mb-3">Forgot Password?</h2>
            <div class="mb-4">
              <div class="text-muted">Enter the email address associated with your account and we'll send you the password reset link.</div>
            </div>
            <div class="mb-3">
              <label class="form-label">Email address</label>
              <input type="email" name="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter email" value="<?php echo e(request()->email); ?>" autocomplete="email" autofocus>
              <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <span class="invalid-feedback" role="alert">
                  <strong><?php echo e($message); ?></strong>
                </span>
              <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="form-footer">
              <button type="submit" class="btn btn-primary w-100">Continue</button>
            </div>
            <div class="text-center text-muted mt-3">
              <a class="muted-link" href="<?php echo e(route('login')); ?>" tabindex="-1">Back to login</a>
            </div>
          </div>
    <!-- STEP 1 (PASSWORD RESET) END -->
        </div>
      </form>
    </div>
  </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/auth/passwords/reset/1-enter-email.blade.php ENDPATH**/ ?>