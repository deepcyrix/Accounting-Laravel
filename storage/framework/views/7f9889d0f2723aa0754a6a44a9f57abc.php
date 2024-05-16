<?php $__env->startSection('title', 'Terms and Conditions'); ?>

<?php $__env->startSection('page-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('css/demo.min.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

	<div class="container-xl">
    <div class="row gx-lg-5">
      <?php echo $__env->make('pages.policies.doc-menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <div class="col-lg-9">
        <div class="card card-lg">
          <div class="card-body">
            <div class="markdown">
              <div>
                <div class="d-flex mb-3">
                  <h1 class="m-0">Terms of Service (Terms and Conditions)</h1>
                </div>
              </div>
              <p>
                Please note that the following Terms of Service govern your use of our cash flow management system. By accessing or using our system, you agree to comply with these terms:
              </p>

              <h2>Eligibility:</h2>
              <p>You must be of legal age and authorized to enter into binding agreements to use our cash flow management system. If you are accessing the system on behalf of an organization, you represent and warrant that you have the authority to bind that organization.</p>

              <h2>System Usage:</h2>
              <p>Our cash flow management system is provided on an "as-is" basis, and we do not guarantee its uninterrupted availability or error-free operation. You are responsible for maintaining the confidentiality of your account credentials and for all activities that occur under your account.</p>

              <h2>Prohibited Activities:</h2>
              <p>You agree not to use our system for any unlawful or unauthorized purposes. This includes, but is not limited to, unauthorized access, data manipulation, or any activity that may harm the system or other users.</p>

              <h2>Intellectual Property:</h2>
              <p>All intellectual property rights in our cash flow management system, including software, content, and trademarks, belong to DeepOffice Inc. You agree not to reproduce, modify, or distribute any copyrighted materials without our prior written consent.</p>

              <h2>Limitation of Liability:</h2>
              <p>We are not liable for any direct, indirect, incidental, consequential, or punitive damages arising from your use of the cash flow management system, including but not limited to financial losses or data breaches.</p>

              <h2>Termination:</h2>
              <p>We reserve the right to suspend or terminate your access to the cash flow management system at any time, for any reason, without prior notice.</p>

              <h2>Governing Law:</h2>
              <p>These Terms of Service shall be governed by and construed in accordance with the laws of Makati, Metro Manila, Philippines. Any disputes arising from these terms shall be subject to the exclusive jurisdiction of the courts in Makati, Metro Manila, Philippines.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<script src="<?php echo e(asset('js/demo.min.js')); ?>" defer></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/pages/policies/terms-conditions.blade.php ENDPATH**/ ?>