<?php $__env->startSection('title', 'Change Password'); ?>

<?php $__env->startSection('page-styles'); ?>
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
        <form method="POST" class="needs-validation" novalidate action="<?php echo e(route('user-password.update')); ?>">
          <?php echo csrf_field(); ?>
          <?php echo method_field('PUT'); ?>
          <div class="card-body">
            <h2 class="mt-1">Change Password</h2>
            <div class="text-muted mb-4">
              Your new password must be different to previously used passwords.
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-12 mb-3">
                  <label class="form-label required">Old Password: </label>
                  <input type="password" name="current_password" class="form-control   <?php $__errorArgs = ['current_password','updatePassword'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required placeholder="Enter Your Old Password">
                  <?php echo $__env->make('_partials.validation', [
                    'invalid' => 'enter old password'
                  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
                <div class="col-12 mb-3">
                  <label class="form-label required">New Password: </label>
                  <div class="input-group">
                    <input id="password" type="password" class="form-control  <?php $__errorArgs = ['password','updatePassword'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="password" required placeholder="Password">
                    <button id="show_password" class="btn" type="button" style="padding:9px;">
                      <span class="eye-icon-password ti ti-eye"></span>
                    </button>
                    <?php $__errorArgs = ['password','updatePassword'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <?php echo $__env->make('_partials.validation', [
                      'invalid' => $message
                    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                  </div>
                </div>
                <div class="col-12 mb-3">
                  <label class="form-label required">Retype New Password: </label>
                  <div class="input-group">
                    <input type="password" id="password_confirmation"  name="password_confirmation" class="form-control  <?php $__errorArgs = ['password_confirmation','updatePassword'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required placeholder="Confirm Password">
                    <button id="show_confirm_password" class="btn" type="button" style="padding:9px;">
                      <span class="eye-icon ti ti-eye"></span>
                    </button>
                    <?php echo $__env->make('_partials.validation', [
                    'invalid' => 'retype new password'
                    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="card-footer bg-transparent mt-auto">
            <div class="btn-list justify-content-end">
              <button type="submit" class="btn btn-primary">
                Save New Password
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<script>
  $('#show_password').on("mousedown", function functionName() {
    $('#password').attr('type', 'text');
    $('.eye-icon-password').removeClass('ti-eye').addClass('ti-eye-off');
  }).on("mouseup", function () {
    $('#password').attr('type', 'password');
    $('.eye-icon-password').removeClass('ti-eye-off').addClass('ti-eye');
  });
</script>
<script>
  $('#show_confirm_password').on("mousedown", function functionName() {
    $('#password_confirmation').attr('type', 'text');
    $('.eye-icon').removeClass('ti-eye').addClass('ti-eye-off');
  }).on("mouseup", function () {
    $('#password_confirmation').attr('type', 'password');
    $('.eye-icon').removeClass('ti-eye-off').addClass('ti-eye');
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.'. userside(), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/account/password-change.blade.php ENDPATH**/ ?>