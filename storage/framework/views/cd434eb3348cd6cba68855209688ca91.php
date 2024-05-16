<?php $__env->startSection('title', 'Forgot Password'); ?>

<?php $__env->startSection('page-styles'); ?>
  <link href="<?php echo e(asset('doi/css/styles/pages/authentication/auth-style.css')); ?>" rel="stylesheet"/>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div id="forgot-pass" class="page page-center">
    <div class="container-tight">
      <form class="card card-lg border-0" action="<?php echo e(route('password.update')); ?>" method="POST" autocomplete="off">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="token" value="<?php echo e(request()->token); ?>">
        <input type="hidden" id="email" name="email" value="<?php echo e(request()->email); ?>">
        <div class="card-body pt-5">
    <!-- STEP 3 (PASSWORD RESET): Enter new password -->
          <div class="step-3">
            <div class="text-center mb-4">
              <?php echo $__env->make('_layouts.sections.branding.logo', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <h2 class="card-title text-center mb-3">Reset your Password</h2>
            <?php if(count($errors) > 0): ?>
              <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" style="width:308px">
                  <div class="d-flex">
                    <div class="me-1">
                      <i class="ti ti-alert-circle icon"></i>
                    </div>
                    <div id="error-msg" class="error-msg">
                      <?php echo e($error); ?>

                    </div>
                  </div>
                  <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
                </div>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
            <div class="mb-4">
              <div class="text-muted">
                Your new password must be different to previously used passwords.
                <br/>Email: <i><b><?php echo e(request()->email); ?></b></i>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">
              Password
              </label>
              <div class="input-group input-group-flat">
                <input id="password" type="password" name="password" class="form-control password-field <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Password" required autocomplete="new-password">
                <span class="input-group-text">
                  <a href="#" class="link-secondary toggle-password" title="Show password" data-bs-toggle="tooltip" tabindex="-1">
                    <i class="ti ti-eye icon"></i>
                  </a>
                </span>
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
            </div>
            <div class="mb-2">
              <label class="form-label">
              Confirm password
              </label>
              <div class="input-group input-group-flat">
                <input id="password-confirm" type="password" class="form-control password-field" name="password_confirmation" placeholder="Confirm password" autocomplete="new-password">
                <span class="input-group-text">
                  <a href="#" class="link-secondary toggle-password" title="Show password" data-bs-toggle="tooltip" tabindex="-1">
                    <i class="ti ti-eye icon"></i>
                  </a>
                </span>
              </div>
            </div>
            <div class="form-footer">
              <button type="submit" class="btn btn-primary w-100">Reset Password</button>
            </div>
            <div class="text-center text-muted mt-3">
              <a class="muted-link" href="<?php echo e(route('login')); ?>" tabindex="-1">Back to login</a>
            </div>
          </div>
    <!-- STEP 3 (PASSWORD RESET) END -->
        </div>
      </form>
    </div>
  </div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection("page-scripts"); ?>
<script type="text/javascript">
  const passwordFields = document.querySelectorAll(".password-field");
  const toggleButtons = document.querySelectorAll(".toggle-password");

  toggleButtons.forEach(function (button, index) {
    button.addEventListener("click", function () {
      const passwordField = passwordFields[index];
      const type = passwordField.getAttribute("type") === "password" ? "text" : "password";
      passwordField.setAttribute("type", type);
      const title = type === "password" ? "Show password" : "Hide password";
      button.setAttribute("title", title);
      button.querySelector("i").classList.toggle("ti-eye");
      button.querySelector("i").classList.toggle("ti-eye-off");
      button.dataset.originalTitle = title; // update the Bootstrap tooltip
    });
  });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('_layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/auth/passwords/reset/3-enter-newpass.blade.php ENDPATH**/ ?>