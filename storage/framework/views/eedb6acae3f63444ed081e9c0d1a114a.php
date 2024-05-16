<?php $__env->startSection('title', 'Two-Factor Authentication'); ?>

<?php $__env->startSection('page-styles'); ?>
<style>
  .nav-tabs .tabs{
    padding: 10px;
    margin-bottom: 10px;
    transition: .3s;
  }
  .nav-tabs .nav-link{
    background-color: white;
  }
  .nav-tabs .nav-link.active{
    border: 1px solid #206bc4;
    background-color: white;
    border-radius: 4px;
  }
  .theme-dark .nav-tabs .nav-link{
    border: 1px solid inherit;
    background-color: transparent;
    color: white;
  }
  .theme-dark .nav-tabs .nav-link.active{
    border: 1px solid #2aa4f2;
    background-color: transparent;
    color: white;
  }
  .theme-dark .card .card-body .bg-qr-white{
    background-color: white !important;
    border-radius: 10px !important;
  }

  /* Recovery Code Style */
  .list-column{
    column-count: 2;
  }

  @media only screen and (max-device-width: 600px), only screen and (max-width: 600px) {
    .list-column{
      column-count: 1;
    }
  }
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
        <form method="POST" action="<?php echo e(route('two-factor.enable')); ?>" id="ajaxform">
          <?php echo csrf_field(); ?>
          <div class="card-body">
            <h2 class="mt-1 mb-4">Two Factor Authentication</h2>
            <p>
              Add an extra layer of security to your account by using a one-time security code. Each time you login into your account, you'll need your password and your security code.
            </p>
            <?php if(auth()->user()->two_factor_secret): ?>
              <?php echo method_field("DELETE"); ?>
              
              <div class="d-lg-flex d-md-block align-items-center justify-content-center">
                <div class="">
                <h4>Google Authenticator</h4>
                <p>Download and Install Google Authenticator to access your code<br>
                  Scan the QR Code.
                </p>
                <p>
                  <a href="https://chrome.google.com/webstore/detail/authenticator/bhghoamapcdpbohphigoooaddinpkbai"
                      class="btn btn-light mb-1">
                    <i class="ti ti-puzzle me-1"></i>
                    Google Extention
                  </a>

                  <a href="https://play.google.com/store/apps/details?id=com.google.android.apps.authenticator2&gl=US"
                      class="btn btn-light mb-1">
                    <i class="ti ti-brand-google-play me-1"></i>
                    Play Store
                  </a>

                  <a href="https://apps.apple.com/us/app/google-authenticator/id388497605"
                      class="btn btn-light mb-1">
                    <i class="ti ti-brand-apple me-1"></i>
                    App Store
                  </a>
                </p>
                </div>
                <div class="text-center m-md-3">
                  <p class="p-3 bg-qr-white"><?php echo auth()->user()->twoFactorQrCodeSvg(); ?></p>
                </div>
              </div>
              <div class="card border-0 mb-3">
                <div class="card-body">
                  <h3>Recovery Codes:</h3>
                  <p>If you lose your account or can't retrieve a code via authentication app, you can use use these codes to get back into your account. <b>Save them in a safe place.</b>
                  </p>
                  <div class="d-flex justify-content-center">
                    <div>
                      <div class="border p-2">
                        <ul class="list-column  m-0">
                          <?php $__currentLoopData = json_decode(decrypt(auth()->user()->two_factor_recovery_codes)); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <li class="m-1"><?php echo e($code); ?></li>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                      </div>
                      <p class="text-muted text-center"> Each code can only be used <b>once</b>.</p>
                    </div>
                  </div>
                  <div class="alert alert-important bg-info-lt" role="alert">
                    <div class="d-flex">
                      <div class="me-2">
                        <i class="ti ti-alert-circle"></i>
                      </div>
                      <div class="">
                        Make sure to store these codes where you can easily retrieve them.
                        You'll need them to log in if you can't access you account.
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <p>Two Factor Authentication is currently <strong>enabled</strong>.</p>
              <div class="btn-list justify-content-center">
                <button type="submit" class="btn btn-outline-danger px-4">
                  Disable
                </button>
              </div>
            <?php else: ?>
              <p>Two Factor Authentication is currently <strong>disabled</strong>.</p>
              <div class="btn-list justify-content-center">
                <button type="submit" class="btn btn-primary px-4">
                  Enable
                </button>
              </div>
            <?php endif; ?>
          </div>
        </form>
      </div>

    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.'. userside(), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/account/2fa.blade.php ENDPATH**/ ?>