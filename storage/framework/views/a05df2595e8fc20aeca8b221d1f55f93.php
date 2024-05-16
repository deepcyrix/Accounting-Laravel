<?php $__env->startSection('title', 'Account Locked'); ?>

<?php $__env->startSection('page-styles'); ?>
  <link href="<?php echo e(asset('doi/css/styles/pages/authentication/auth-style.css')); ?>" rel="stylesheet"/>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div id="lock-screen" class="page page-center">
    <div class="container-tight">
      <form class="card card-lg border-0" action="<?php echo e(route('unlock-screen')); ?>" method="POST" autocomplete="off">
        <?php echo csrf_field(); ?>
        <div class="card-body pt-5">
          <div class="step-1">
            <div class="text-center mb-4">
              <?php echo $__env->make('_layouts.sections.branding.logo', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <h2 class="card-title text-center mb-3">Session Lock Screen</h2>
            <div class="mb-4">
              <div class="text-muted text-center">Auto-locks your session after inactivity to protect your privacy and data. Simply enter your password to unlock.</div>
            </div>
            <div class="text-center">
              <?php if(auser()->avatar): ?>
                <span class="avatar avatar-xl mb-3 avatar-rounded" style="background-image: url(<?php echo e(getSftpFile(auser()->avatar)); ?>)"></span>
              <?php else: ?>
                <span id="attachment-span-tag" class="avatar avatar-xl mb-3 avatar-rounded"><?php echo e(auser()->initialName()); ?></span>
              <?php endif; ?>
              <h3 class="m-0 mb-1"><a href="#"><?php echo e(auser()->full_name); ?></a></h3>
            </div>
            <div class="my-3">
              <input type="hidden" name="url" value="<?php echo e(request()->url ?? $url); ?>">
              <input id="password" type="password" name="password" class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter password" required autocomplete="off">
              <?php $__errorArgs = ['password'];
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
              <button type="submit" class="btn btn-primary w-100">Unlock</button>
            </div>
            <div class="text-center text-muted mt-3">
              <a class="muted-link" href="<?php echo e(route('login')); ?>" tabindex="-1">Login to other account</a>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<script>
   history.pushState(null, null, location.href);
  window.addEventListener('popstate', function(event) {
      history.pushState(null, null, location.href);
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/auth/lock-screen.blade.php ENDPATH**/ ?>