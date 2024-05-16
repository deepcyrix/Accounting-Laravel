<?php $__env->startSection('title', 'Cookie Policy'); ?>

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
                  <h1 class="m-0">Cookie Policy</h1>
                </div>
              </div>
              <p>
                Our cash flow management system uses cookies to enhance your user experience and collect certain information. This Cookie Policy outlines how we use cookies:
              </p>
              <h2>What are Cookies:</h2>
              <p>Cookies are small text files stored on your device when you access our cash flow management system. They help us recognize your preferences, improve system performance, and provide personalized features.</p>
              <h2>Types of Cookies:</h2>
              <p>We may use session cookies, which are temporary and expire when you close your browser, or persistent cookies, which remain on your device for a longer period. We may also utilize first-party cookies or third-party cookies for analytics and tracking purposes.</p>
              <h2>Cookie Control:</h2>
              <p>You have the option to accept or decline cookies. Most web browsers automatically accept cookies, but you can usually modify your browser settings to decline cookies if you prefer. However, please note that disabling cookies may limit certain functionalities of our cash flow management system.</p>
              <h2>Third-Party Cookies:</h2>
              <p>Our system may include third-party services that utilize cookies. These third parties have their own cookie policies, and we recommend reviewing their respective policies for more information.</p>
              <h2>Updates to the Policy:</h2>
              <p>We may update this Cookie Policy as necessary to reflect changes in our practices or applicable laws. We will provide notice of any significant changes and seek your consent if required.</p>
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

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/pages/policies/cookie-policy.blade.php ENDPATH**/ ?>