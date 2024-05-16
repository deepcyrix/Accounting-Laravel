<?php $__env->startSection('title', 'Login'); ?>

<?php $__env->startSection('page-styles'); ?>
  <link href="<?php echo e(asset('doi/css/styles/pages/authentication/auth-style.css')); ?>" rel="stylesheet"/>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div class="row g-0 flex-fill h-100">
    <div id="login-2-bg" class="d-none d-md-none d-lg-flex">
      <div class="d-flex align-items-end">
        <div class="app-title">
          <?php echo $__env->make('_layouts.sections.branding.description', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
      </div>
    </div>
    <div id="login-2-form" class="col-md-12 bg-white d-flex flex-column justify-content-center" >
      <div class="container container-tight my-5 px-lg-5">
        <div class="text-center mb-4">
            <?php echo $__env->make('_layouts.sections.branding.logo', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
          <h2 class="card-title text-center mb-4">Login to your account</h2>
          <form class="card-md" method="POST" action="<?php echo e(route('login')); ?>">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
              <label class="form-label">Email address</label>
              <input id="email" type="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="email" value="<?php echo e(old('email')); ?>" required autocomplete="email" autofocus placeholder="Enter email">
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
            <div class="mb-2">
              <label class="form-label">
                Password
                <span class="form-label-description">
                  <a href="<?php echo e(route('password.request')); ?>">I forgot password</a>
                </span>
              </label>
              <div class="input-group input-group-flat">
                <input id="password" type="password" class="form-control password-field <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="password" required autocomplete="current-password" placeholder="Password">
                <span class="input-group-text p-2">
                  <a id="show-pass" href="#" class="link-secondary toggle-password" title="Show password" data-bs-toggle="tooltip">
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
              <label class="form-check" for="remember">
              <input class="form-check-input" type="checkbox" name="remember" id="remember" <?php echo e(old('remember') ? 'checked' : ''); ?>>
              <span class="form-check-label">Remember me on this device</span>
              </label>
            </div>
            <div class="form-footer">
                <button type="submit" class="btn  w-100" style="background:#2487c8/*#196cc5*/;color:#fff">Login</button>
            </div>
          </form>
          <div class="text-center text-muted mt-3">
            Don't have an account yet? Kindly contact your organization's admin.
          </div>
      </div>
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

<?php echo $__env->make('_layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/auth/login.blade.php ENDPATH**/ ?>