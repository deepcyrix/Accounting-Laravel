<?php $__env->startSection('title', 'DeepOffice, Inc. Settings'); ?>

<?php $__env->startSection('page-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/timeline.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div class="container-xl">
    <div class="card">
      <div class="row g-0">
        <div class="col-3 d-md-block border-end">
          <?php echo $__env->make('portal.settings.org-settings.account-settings-sidemenu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
        <div class="col d-flex flex-column">
          <div class="card-body">
            <h2 class="mt-1 mb-4">Activity Log</h2>
						<div class="px-3 mb-3">
	            <ul class="list list-timeline mb-4">
	              <li>
	                <div class="list-timeline-icon timeline-border-green list-custom-icon-size">
	                  <i class="ti ti-file-dollar icon"></i>
	                </div>
	                <div class="list-timeline-content">
	                  <div class="list-timeline-time">Jan 28, 2022 <span class="text-muted">12:04pm</span></div>
	                  <p class="list-timeline-title">Billing Invoice Sent</p>
	                  <p class="text-muted"><a href="#">INV#000001</a> has been sent to <strong>Pamela-Ruth Esquivel</strong>.</p>
	                </div>
	              </li>
	              <li>
	                <div class="list-timeline-icon timeline-border-red list-custom-icon-size">
	                  <i class="ti ti-cash icon"></i>
	                </div>
	                <div class="list-timeline-content">
	                  <div class="list-timeline-time">Jan 28, 2022 <span class="text-muted">12:04pm</span></div>
	                  <p class="list-timeline-title">Payment Request Created</p>
	                  <p class="text-muted"><a href="#">PRF#000001</a> has been been created amounting to <strong>100.00</strong>.</p>
	                </div>
	              </li>
	              <li>
	                <div class="list-timeline-icon timeline-border-blue list-custom-icon-size">
	                  <i class="ti ti-building-bank icon"></i>
	                </div>
	                <div class="list-timeline-content">
	                  <div class="list-timeline-time">Jan 28, 2022 <span class="text-muted">12:04pm</span></div>
	                  <p class="list-timeline-title">New Bank Transaction Added</p>
	                  <p class="text-muted"><a href="#">AUBPHP000001</a> has been been added <strong>100.00</strong>.</p>
	                </div>
	              </li>
	              <li>
	                <div class="list-timeline-icon timeline-border-cyan list-custom-icon-size">
	                  <i class="ti ti-coins icon"></i>
	                </div>
	                <div class="list-timeline-content">
	                  <div class="list-timeline-time">Jan 28, 2022 <span class="text-muted">12:04pm</span></div>
	                  <p class="list-timeline-title">New Fund Account Added</p>
	                  <p class="text-muted"><a href="#">Revolving Fund</a> has been been added</p>
	                </div>
	              </li>
	              <li>
	                <div class="list-timeline-icon timeline-border-facebook list-custom-icon-size">
	                  <i class="ti ti-clipboard-data icon"></i>
	                </div>
	                <div class="list-timeline-content">
	                  <div class="list-timeline-time">Jan 28, 2022 <span class="text-muted">12:04pm</span></div>
	                  <p class="list-timeline-title">New Report Generated</p>
	                  <p class="text-muted"><a href="#">AUBPHP000001</a> has been been added <strong>100.00</strong>.</p>
	                </div>
	              </li>
	              <li>
	                <div class="list-timeline-icon timeline-border-yellow list-custom-icon-size">
	                  <i class="ti ti-settings icon"></i>
	                </div>
	                <div class="list-timeline-content">
	                  <div class="list-timeline-time">Jan 28, 2022 <span class="text-muted">12:04pm</span></div>
	                  <p class="list-timeline-title">Billing Invoice Information Updated</p>
	                  <p class="text-muted"><a href="#">AUBPHP000001</a> has been been added <strong>100.00</strong>.</p>
	                </div>
	              </li>
	              <li>
	                <div class="list-timeline-icon timeline-border-default list-custom-icon-size">
	                  <i class="ti ti-user icon"></i>
	                </div>
	                <div class="list-timeline-content">
	                  <div class="list-timeline-time">Jan 28, 2022 <span class="text-muted">12:04pm</span></div>
	                  <p class="list-timeline-title">New User Added</p>
	                  <p class="text-muted"><a href="#">AUBPHP000001</a> has been been added <strong>100.00</strong>.</p>
	                </div>
	              </li>
	            </ul>
	            <div class="btn-list justify-content-center mb-3">
	              <a href="#" class="btn btn-outline-primary px-4">
	                See More
	              </a>
	            </div>
	          </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/settings/org-settings/activity-log.blade.php ENDPATH**/ ?>