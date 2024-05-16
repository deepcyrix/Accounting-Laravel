<?php $__env->startSection('title', 'Profile Completion'); ?>

<?php $__env->startSection('page-styles'); ?>
  <link href="<?php echo e(asset('doi/css/styles/pages/authentication/auth-style.css')); ?>" rel="stylesheet"/>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex bg-register justify-content-around align-items-center">
  <div class="app-title">
    <?php echo $__env->make('_layouts.sections.branding.description', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
  <div class="bg-register-form d-flex flex-column justify-content-center rounded">
    <div class="container px-5 pt-1 pb-2">
      <div class="text-center mb-1">
          <?php echo $__env->make('_layouts.sections.branding.logo', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
        <h2 class="card-title text-center mb-3">Complete your profile</h2>
        <form class="card-md" method="POST" action="<?php echo e(route('invitations.complete')); ?>">
          <?php echo csrf_field(); ?>
          <div class="mb-2">
            <div class="row">
              <div class="col-6">
                <label class="form-label">First Name</label>
                <input name="first_name" type="text" value="<?php echo e($invitation?->first_name); ?>" class="form-control" placeholder="Enter first name" required>
                <?php echo $__env->make('_partials.validation', [
                  'invalid' => 'enter first name'
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              </div>
              <div class="col-6">
                <label class="form-label">Last Name</label>
                <input name="last_name" type="text" value="<?php echo e($invitation?->last_name); ?>" class="form-control" placeholder="Enter last name" required>
                <?php echo $__env->make('_partials.validation', [
                  'invalid' => 'enter last name'
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              </div>
            </div>
          </div>
          <div class="mb-2">
            <label class="form-label">Email address</label>
            <input type="email" name="email" value="<?php echo e($invitation->email); ?>" class="form-control" placeholder="Enter email" readonly>
          </div>
          <div class="mb-2">
            <label class="form-label">Password</label>
            <div class="input-group input-group-flat mb-2">
              <input id="password" type="password" class="form-control password-field <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="password" required placeholder="Password">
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
              <label class="form-check">
              <input type="checkbox" class="form-check-input" required/>
              <span class="form-check-label">I agree to the <a href="./terms-of-service.html" tabindex="-1">terms and policy</a>.</span>
              </label>
          </div>
          <div class="form-footer">
              <button type="submit" class="btn  w-100" style="background:#2487c8/*#196cc5*/;color:#fff">Login</button>
          </div>
        </form>
        <div class="text-center text-muted mt-3">
          Already have account? <a href="<?php echo e(route('login')); ?>" tabindex="-1">Sign in</a>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection("page-scripts"); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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

<?php echo $__env->make('_layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/auth/complete.blade.php ENDPATH**/ ?>