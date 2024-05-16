<?php $__env->startSection('title', 'Account Profile'); ?>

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
          <div class="card-body">
            <h2 class="mt-1 mb-4">My Account</h2>
              <div class="d-flex py-1 align-items-center">
                <?php if(auser()->avatar): ?>
                  <img class="avatar avatar-xl me-3"
                  id="attachment-img-tag"
                  src="<?php echo e(getSftpFile(auser()->avatar)); ?>"
                  height="40" width="40">
                <?php else: ?>
                  <span class="avatar avatar-xl me-3"
                  id="attachment-avatar-tag"><?php echo e(auser()->initialName()); ?></span>
                <?php endif; ?>
              <div>
                <form id="upload-avatar-form" class="needs-validation" novalidate action="<?php echo e(route('account.uploadAvatar')); ?>" method="post" enctype="multipart/form-data">
                  <?php echo csrf_field(); ?>
                  <div class="me-3">
                    <label class="form-label">Upload your profile image</label>
                    <input type="file" class="form-control" name="avatar" id="avatar" accept="image/*" required>
                    <small class="text-muted">Allowed JPG, GIF or PNG. Max size of 1MB</small>
                  </div>
                </form>
                <div class="text-center" id="loader" style="display: none;">
                  <div class="spinner-grow text-blue" role="status"></div>
                </div>
                </div>
              </div>
          <form class="needs-validation" id="update-form" novalidate method="POST" action="<?php echo e(route('user-profile-information.update')); ?>" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <h3 class="card-title mt-4 text-primary">Profile Information</h3>
            <div class="row g-3 mb-3">
              <div class="col-md">
                <div class="form-label required">First Name: </div>
                <input type="text" class="form-control" name="first_name" placeholder="First Name" value="<?php echo e(auser()->first_name); ?>" required>
                <?php echo $__env->make('_partials.validation', [
                  'invalid' => 'first name required'
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              </div>
              <div class="col-md">
                <div class="form-label">Middle Name: </div>
                <input type="text" class="form-control" name="middle_name" placeholder="Middle Name" value="<?php echo e(auser()->middle_name); ?>">
                <?php echo $__env->make('_partials.validation', [
                  'invalid' => 'middle name required'
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              </div>
              <div class="col-md">
                <div class="form-label required">Last Name: </div>
                <input type="text" class="form-control" name="last_name" placeholder="Last Name" value="<?php echo e(auser()->last_name); ?>" required>
                <?php echo $__env->make('_partials.validation', [
                  'invalid' => 'last name required'
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              </div>
              <div class="col-md">
                <div class="form-label">Suffix: </div>
                <input type="text" class="form-control" name="suffix" placeholder="Suffix" value="<?php echo e(auser()->suffix); ?>">
                <?php echo $__env->make('_partials.validation', [
                  'invalid' => 'suffix required'
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              </div>
            </div>
            <div class="row mt-3 mb-3">
              <div class="col-md">
                <label class="form-label required">Position</label>
                <input type="text" class="form-control" name="bio"
                  placeholder="Position" value="<?php echo e($bio?->position); ?>" required>
                  <?php echo $__env->make('_partials.validation', [
                  'invalid' => 'position required'
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              </div>
              <div class="col-md">
                <div class="form-label">Birthday: </div>
                <div class="input-icon">
                  <input type="date" class="form-control <?php $__errorArgs = ['birthday'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="birthday" placeholder="2000-01-01" value="<?php echo e(auser()->birthday? date('Y-m-d', strtotime(auser()->birthday)):''); ?>"/>
                </div>
                <?php echo $__env->make('_partials.validation', [
                  'invalid' => 'birthday required'
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              </div>
              <h3 class="card-title mt-4 text-primary">Contact Information</h3>
              <div class="row mb-2">
                <div class="col-md">
                  <label class="form-label">Phone <small class="text-muted"></small></label>
                  <input type="text" id="phone-mask" class="form-control" name="phone"
                    placeholder="Phone Number" value="<?php echo e(auser()->phone); ?>">
                    <?php echo $__env->make('_partials.validation', [
                      'invalid' => 'phone number required'
                    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
                <div class="col-md mb-2">
                  <div class="form-label required">Email: </div>
                  <input type="email" name="email" placeholder="Email Address" class="form-control" value="<?php echo e(auser()->email); ?>" required>
                  <?php if(session()->has('await_email')): ?>
                  <small class="text-warning">Pending email change: <?php echo e(session('await_email')); ?></small>
                  <?php endif; ?>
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
                  <?php echo $__env->make('_partials.validation', [
                    'invalid' => 'email address required'
                  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
              </div>
            </div>
            <div class="card-footer bg-transparent mt-auto">
              <div class="btn-list justify-content-end">
                <button type="submit" class="btn btn-primary" id="btn-submit">
                  Update
                </button>
                <button type="button" class="btn btn-primary" id="btn-modal" data-bs-toggle="modal" data-bs-target="#email-info">
                  Update
                </button>
              </div>
            </div>
          </form>
          </div>
        </div>
      </div>
    </div>
  </div>
<div class="modal modal-blur fade" id="email-info" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-primary"></div>
      <div class="modal-body text-center py-4">
        <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
        <h1 class="text-primary"><i class="ti ti-info-circle"></i></h1>
        <h3>Are you sure?</h3>
        <div class="text-muted">Updating your email will proceed to a process. Are you sure you want to continue?</div>
      </div>
      <div class="modal-footer">
        <div class="w-100">
          <div class="row">
            <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                Cancel
              </a></div>
            <div class="col"><button href="#" class="btn btn-primary w-100" data-bs-dismiss="modal" id="submit-wemail">
                Proceed
              </button></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<script>
  $('#avatar').change(function() {
    var formData = new FormData($('#upload-avatar-form')[0]);
    $.ajax({
      url: $('#upload-avatar-form').attr('action'),
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      beforeSend: function ()
      {
        $('#loader').show();
        $('#upload-avatar-form').hide();
      },
      success: function(response) {
        $('#attachment-img-tag').attr('src', response.path);
        if(response.success){
          let alert = document.getElementById("alert-success")
          alert.classList.remove("d-none");
          document.getElementById("success-msg").innerHTML = 'Profile avatar was uploaded successfully.'
          setTimeout(function() {
            alert.classList.add('fade-out');
          }, 1100);
        }
        else{
          var errorToast = `
          <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" >
                <div class="d-flex">
                <div class="me-1">
                    <i class="ti ti-alert-circle icon"></i>
                </div>
                <div id="error-msg" class="error-msg">
                  Profile avatar not uploaded
                </div>
                </div>
                <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
          `;
          $('#alert-con').append(errorToast);
        }
      },
      complete: function ()
      {
        $('#loader').hide();
        $('#upload-avatar-form').show();
      },
      error: function(xhr, status, error) {
        var errorToast = `
          <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" >
                <div class="d-flex">
                <div class="me-1">
                    <i class="ti ti-alert-circle icon"></i>
                </div>
                <div id="error-msg" class="error-msg">
                  An error occurred while uploading the avatar.
                </div>
                </div>
                <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
          `;
          $('#alert-con').append(errorToast);
      }
    });
  });
</script>
<script>
  var phoneMask = IMask(
    document.getElementById('phone-mask'), {
      mask: '+{63}(000)000-00-00'
    });
</script>
<script>
    // Function to check if the email is updated
    function checkEmailUpdate() {
    var currentEmail = "<?php echo e(auser()->email); ?>";
    var inputEmail = $('input[name="email"]').val();

    if (inputEmail !== currentEmail) {
      $("#btn-modal").show();
      $("#btn-submit").hide();
    } else {
      $("#btn-modal").hide();
      $("#btn-submit").show();
    }
  }

  // Attach the checkEmailUpdate function to the email input change event
  $('input[name="email"]').on('input', function () {
    checkEmailUpdate();
  });

  // Check the email status on page load
  checkEmailUpdate();

  document.getElementById('submit-wemail').addEventListener('click', function(){
    document.getElementById('update-form').dispatchEvent(new Event('submit'));
  })
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.' . userside(), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/account/profile.blade.php ENDPATH**/ ?>