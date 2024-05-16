<?php $__env->startSection('title', 'Data Privacy'); ?>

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
                  <h1 class="m-0">Data Privacy Policy</h1>
                </div>
              </div>

              <p>
                <?php echo e(env('APP_NAME')); ?> is committed to protecting the privacy and security of the personal information collected and processed through our cash flow management system. This Data Privacy Policy outlines how we handle and safeguard your data:
              </p>
              <h2>Information Collection:</h2>
              <p>We may collect personal information, including but not limited to names, contact details, and financial data, for the purpose of managing your cash flow effectively.</p>
              <h2>Data Usage:</h2>
              <p>The collected data is used solely for the operation and improvement of our cash flow management system. We do not share your personal information with third parties without your explicit consent, except as required by law.</p>
              <h2>Data Security:</h2>
              <p>We implement appropriate technical and organizational measures to protect your data against unauthorized access, alteration, disclosure, or destruction. However, please note that no security measure is entirely foolproof, and we cannot guarantee absolute data security.</p>
              <h2>Data Retention:</h2>
              <p>We retain your personal information only for as long as necessary to fulfill the purposes outlined in this policy, or as required by applicable laws and regulations.</p>
              <h2>User Rights:</h2>
              <p>You have the right to access, correct, and delete your personal information stored in our cash flow management system. You may also choose to opt-out of certain data collection and processing activities.</p>
              <h2>Cookie Usage:</h2>
              <p>Our system may use cookies and similar technologies to enhance user experience and collect usage information. Please refer to our Cookie Policy for detailed information on how we use cookies.</p>
              <h2>Third-Party Links:</h2>
              <p>Our cash flow management system may contain links to third-party websites or services. We are not responsible for their privacy practices or content. We encourage you to review the privacy policies of those third parties.</p>
              <h2>Updates to the Policy:</h2>
              <p>We may update this Data Privacy Policy from time to time. We will notify you of any material changes and seek your consent if required by applicable laws.</p>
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

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/pages/policies/data-privacy.blade.php ENDPATH**/ ?>