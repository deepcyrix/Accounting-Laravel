<?php $__env->startSection('title', 'Recovery Code'); ?>

<?php $__env->startSection('page-styles'); ?>
  <link href="<?php echo e(asset('doi/css/styles/pages/authentication/auth-style.css')); ?>" rel="stylesheet"/>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div class="page">
    <div class="row g-0 flex-fill h-100">

      <div id="two-factor-auth" class="col-12 col-lg-6 col-xl-7 d-none d-lg-flex">
      </div>
      <div id="login-form" class="col-12 col-lg-6 col-xl-5 bg-white d-flex align-items-center justify-content-center text-center overflow-auto py-5">
        <div class="container px-5">
          <div class="text-center mb-4">
            <?php echo $__env->make('_layouts.sections.branding.logo', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>
          <h2 class="card-title mb-3">Two-Factor Authentication</h2>
          <div class="mb-4">
            <div>
              <p>Please confirm your account by entering the recovery code. </p>
              <p class="text-muted">Take note that the recovery code can only be used once. Once you've entered it and completed the verification process, it will no longer be valid for future use.</p>
            </div>
          </div>
          <form method="POST" action="<?php echo e(route('two-factor.login')); ?>" role="form">
            <?php echo csrf_field(); ?>
            <div class="mb-3 px-lg-4">
              <input id="recovery_code" type="recovery_code" class="form-control <?php $__errorArgs = ['recovery_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="recovery_code" required autocomplete="current-recovery_code" autofocus>
              <?php $__errorArgs = ['recovery_code'];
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
            <div class="form-footer px-lg-4">
              <button id="otpBtn" type="submit" class="btn btn-primary w-100">Submit</button>
            </div>

            <div class="text-muted mt-3 px-lg-4">
              Return to <a href="<?php echo e(route('two-factor.login')); ?>">Two-Factor challenge</a> instead.
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/auth/two-factor-auth/recovery-code.blade.php ENDPATH**/ ?>