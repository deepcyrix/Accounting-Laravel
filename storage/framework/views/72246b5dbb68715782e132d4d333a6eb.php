<?php $__env->startSection('title', 'Two Factor Authentication'); ?>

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
            <div class="text-muted">Please confirm your account by entering the confirmation code you can see in your authentication app.</div>
          </div>
          <form method="POST" action="<?php echo e(route('two-factor.login')); ?>" id="passForm" role="form">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
              <input type="text" class="form-control passInput" name="pass" maxlength="1" autocomplete="off" autofocus>
              <input type="text" class="form-control passInput" name="pass" maxlength="1" autocomplete="off">
              <input type="text" class="form-control passInput" name="pass" maxlength="1" autocomplete="off">
              <input type="text" class="form-control passInput" name="pass" maxlength="1" autocomplete="off">
              <input type="text" class="form-control passInput" name="pass" maxlength="1" autocomplete="off">
              <input type="text" class="form-control passInput" name="pass" maxlength="1" autocomplete="off">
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
            <div class="form-footer px-lg-4">
              <button id="otpBtn" type="submit" class="btn btn-primary w-100">Submit</button>
            </div>

            <div class="text-muted mt-3 px-lg-4">
              If you lost access to your Google Authentication App you can use <a href="<?php echo e(route('twofactor.recovery')); ?>">Recovery Code</a> instead.
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection("page-scripts"); ?>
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
    $('#otpBtn').click(onClick);
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/auth/two-factor-auth/confirmation-code.blade.php ENDPATH**/ ?>