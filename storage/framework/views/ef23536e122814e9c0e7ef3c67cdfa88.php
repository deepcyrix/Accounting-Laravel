<?php $__env->startSection('title', 'Two Factor Authentication'); ?>

<?php $__env->startSection('page-styles'); ?>
<style>
  .passInput {
    text-align: center;
    width: 25px;
    height: 30px;
    background-color: #1ea1f11A;
    border: 1px solid #1ea1f1;
    border-radius: 5px;
    color: #1ea1f1;
    font-weight: bold;

  }
  .passInput:focus{
    outline: none !important;
    border: 2px solid #206bc4 !important;
    color: #206bc4;
  }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<div class="container">
  <div class="card">
    <div class="card-body">
      <div class="text-center">
        <img src="<?php echo e(asset('doi/images/illustrations/otp.png')); ?>" width="250">
      </div>
      <div class="card-title text-center mb-1">Verification Code</div>
      <form method="POST" class="needs-validation" novalidate action="<?php echo e(route('two-factor.login')); ?>" role="form" id="passForm">
        <?php echo csrf_field(); ?>
      <div class="text-center mx-2">
        <p class="text-muted">Please confirm your account by entering tthe authorization code.</p>

        <div class="m-3">
          <input type="text" class="passInput" name="pass" maxlength="1" autocomplete="off" autofocus>
          <input type="text" class="passInput" name="pass" maxlength="1" autocomplete="off">
          <input type="text" class="passInput" name="pass" maxlength="1" autocomplete="off">
          <input type="text" class="passInput" name="pass" maxlength="1" autocomplete="off">
          <input type="text" class="passInput" name="pass" maxlength="1" autocomplete="off">
          <input type="text" class="passInput" name="pass" maxlength="1" autocomplete="off">
          <?php $__errorArgs = ['code'];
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
      <div class="card-footer">
        <div class="row align-items-center">
          <div class="col-8">
            <p class="m-0">If you lost access to your Google Authentication you can use
              <a href="#" data-bs-toggle="modal" data-bs-target="#modal-small">Recovery Code</a> instead.
            </p>
          </div>
          <div class="col-4">
            <button type="submit" id="otpBtn" class="btn btn-primary w-100">
              Submit
            </button>
          </div>
        </div>
      </div>


    </form>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
<div class="modal modal-blur fade" id="modal-small" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-body">
        <div class="modal-title">Enter Recovery Code</div>
        <p>Please enter your recovery code if you have lost the code for authentication from google.</p>
        <form method="POST" action="<?php echo e(route('two-factor.login')); ?>" class="needs-validation" novalidate>
          <?php echo csrf_field(); ?>
          <div class="form-group mb-3 ">
            <label for="recovery_code" class="form-label required">Recovery Code</label>
            <div>
              <input id="recovery_code" type="recovery_code" class="form-control <?php $__errorArgs = ['recovery_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="recovery_code" required autocomplete="current-recovery_code">
              <small class="form-hint">Recovery Code will reset after you use one</small>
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
            <div class="row mt-3">
              <button type="submit" class="btn btn-primary m-auto">
                Submit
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
  const $inp = $(".passInput");

  $inp.on({
    paste(ev) { // For Pasting
      const clip = ev.originalEvent.clipboardData.getData('text').trim();
      if (!/\d{6}/.test(clip)) return ev.preventDefault();
      // Split string to Array or characters
      const s = [...clip];
      // Populate inputs. Focus last input.
      $inp.val(i => s[i]).eq(5).focus();
    },
    input(ev) { // For Typing
      const i = $inp.index(this);
      if (this.value) $inp.eq(i + 1).focus();
    },
    keydown(ev) { // For Deleting
      const i = $inp.index(this);
      if (!this.value && ev.key === "Backspace" && i) $inp.eq(i - 1).focus();
    }

  });
</script>
<script>
  function onClick(event) {
    types = [];
    $("input[name='pass']").each(function() {
        types.push($(this).val());
    });

    var num = types.map(str => { return Number(str);});
    var otp = (num = []) => {
      let res ='';
      num = num.map(String);
      res = num[0] + num[1] + num[2] + num[3] + num[4] + num[5];
      return res;
    }
    var input = $("<input>")
    .attr("type", "hidden")
    .attr("name", "code").val(otp(num));
    $('#passForm').append($(input));
    $('#passForm').submit();
  }

  $(function() {
    $('#otpBtn').click(onClick); // submit button
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/auth/two-factor-challenge.blade.php ENDPATH**/ ?>