<?php $__env->startSection('title', 'DeepOffice, Inc. Settings'); ?>

<?php $__env->startSection('content'); ?>

    <div class="page-body">
      <div class="container-xl">
        <div class="card">
          <div class="row g-0">
            <div class="col-3 d-md-block border-end">
              <?php echo $__env->make('portal.settings.org-settings.account-settings-sidemenu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <div class="col d-flex flex-column">
              <div class="card-body">
                <h2 class="mb-4">Give Feedback</h2>
                <label class="form-label">What do you feel when using our platform.</label>
                <div class="form-selectgroup">
                  <label class="form-selectgroup-item">
                    <input type="radio" name="icons" value="home" class="form-selectgroup-input" checked>
                    <span class="form-selectgroup-label">
                      <i class="ti ti-mood-crazy-happy" style="font-size: 2.5rem"></i>
                      <div>Crazy</div>
                    </span>
                  </label>
                  <label class="form-selectgroup-item">
                    <input type="radio" name="icons" value="user" class="form-selectgroup-input">
                    <span class="form-selectgroup-label">
                      <i class="ti ti-mood-happy" style="font-size: 2.5rem"></i>
                      <div>Happy</div>
                    </span>
                  </label>
                  <label class="form-selectgroup-item">
                    <input type="radio" name="icons" value="circle" class="form-selectgroup-input">
                    <span class="form-selectgroup-label">
                      <i class="ti ti-mood-empty" style="font-size: 2.5rem"></i>
                      <div>Empty</div>
                    </span>
                  </label>
                  <label class="form-selectgroup-item">
                    <input type="radio" name="icons" value="square" class="form-selectgroup-input">
                    <span class="form-selectgroup-label">
                      <i class="ti ti-mood-sad" style="font-size: 2.5rem"></i>
                      <div>Sad</div>
                    </span>
                  </label>
                  <label class="form-selectgroup-item">
                    <input type="radio" name="icons" value="square" class="form-selectgroup-input">
                    <span class="form-selectgroup-label">
                      <i class="ti ti-mood-angry" style="font-size: 2.5rem"></i>
                      <div>Angry</div>
                    </span>
                  </label>
          
                  
                </div>
                <div class="mt-3">
                  <label class="form-label required">What are the main reason for your rating?</label>
                  <textarea class="form-control" data-bs-toggle="autosize" placeholder="Type something…" required></textarea>
                </div>
              </div>
              <div class="card-footer bg-transparent mt-auto">
                <div class="btn-list justify-content-end">
                  <a href="#" class="btn btn-primary">
                    Submit
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/settings/org-settings/feedback.blade.php ENDPATH**/ ?>