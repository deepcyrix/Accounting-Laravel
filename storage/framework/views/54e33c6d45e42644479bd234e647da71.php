<div class="card-body">
  <h4 class="subheader d-none d-md-block">Settings</h4>
  <div class="list-group list-group-transparent">
    <a href="<?php echo e(route('account.profile')); ?>" class="list-group-item list-group-item-action d-flex align-items-center <?php echo e(activeMenu('account.profile')); ?>">
      <div class="row">
        <div class="col-auto">
          <div class="sw-9 sh-10 d-inline-block d-flex">
            <i class="ti ti-settings icon text-primary"></i>
          </div>
        </div>
        <div class="col">
          <div class="d-flex flex-column ps-0 pt-0 pb-0 h-100 justify-content-center d-none d-md-block">
            <div class="d-flex flex-column">
              <div class="text-alternate">My Account</div>
              <div class="text-small text-muted">Update your personal information</div>
            </div>
          </div>
        </div>
      </div>
    </a>
    <a href="<?php echo e(route('account.devices.index')); ?>" class="list-group-item list-group-item-action d-flex align-items-center <?php echo e(activeMenu('account.devices.index')); ?>">
      <div class="row">
        <div class="col-auto">
            <div class="sw-9 sh-10 d-inline-block d-flex justify-content-center align-items-center">
                <i class="ti ti-key icon text-primary"></i>
            </div>
        </div>
        <div class="col">
          <div class="d-flex flex-column ps-0 pt-0 pb-0 h-100 justify-content-center d-none d-md-block">
              <div class="d-flex flex-column">
                  <div class="text-alternate">Security</div>
                  <div class="text-small text-muted">Update and manage your login settings</div>
              </div>
          </div>
        </div>
      </div>
    </a>
    <a href="<?php echo e(route('account.activityLogs')); ?>" class="list-group-item list-group-item-action d-flex align-items-center <?php echo e(activeMenu('account.activityLogs')); ?>">
      <div class="row">
        <div class="col-auto">
            <div class="sw-9 sh-10 d-inline-block d-flex justify-content-center align-items-center">
                <i class="ti ti-activity icon text-primary"></i>
            </div>
        </div>
        <div class="col">
          <div class="d-flex flex-column ps-0 pt-0 pb-0 h-100 justify-content-center d-none d-md-block">
              <div class="d-flex flex-column">
                  <div class="text-alternate">Activity Logs</div>
                  <div class="text-small text-muted">Explore the chronological record of your activities</div>
              </div>
          </div>
        </div>
      </div>
    </a>
  </div>
  <hr>
  <h4 class="subheader d-none d-md-block mt-4">Experience</h4>
  <div class="list-group list-group-transparent">
    <a href="<?php echo e(route('account.feedback')); ?>" class="list-group-item list-group-item-action d-flex align-items-center <?php echo e(activeMenu('account.feedback')); ?>">
      <div class="row">
        <div class="col-auto">
            <div class="sw-9 sh-10 d-inline-block d-flex justify-content-center align-items-center">
                <i class="ti ti-message-2 icon text-primary"></i>
            </div>
        </div>
        <div class="col">
          <div class="d-flex flex-column ps-0 pt-0 pb-0 h-100 justify-content-center d-none d-md-block">
              <div class="d-flex flex-column">
                  <div class="text-alternate">Give Feedback</div>
              </div>
          </div>
        </div>
      </div>
    </a>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/account/partials/settings-sidemenu.blade.php ENDPATH**/ ?>