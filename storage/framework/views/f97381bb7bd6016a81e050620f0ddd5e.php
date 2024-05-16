<?php $__env->startSection('title', 'Security Policy'); ?>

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
                  <h1 class="m-0">Security Policy</h1>
                </div>
              </div>

              <p>
                <?php echo e(env('APP_NAME')); ?> is committed to protecting the privacy and security of the personal information collected and processed through our cash flow management system. This Data Privacy Policy outlines how we handle and safeguard your data:
              </p>
              <h2>Data Security Measures:</h2>
              <p>We employ industry-standard physical, technical, and administrative safeguards to protect your data against unauthorized access, disclosure, alteration, or destruction. These measures include, but are not limited to, encryption, access controls, firewalls, and regular security audits.</p>
              <h2>Employee Access:</h2>
              <p>Access to your data is granted only to authorized personnel on a need-to-know basis. We provide ongoing training and awareness programs to our employees regarding data security best practices.</p>
              <h2>Third-Party Services:</h2>
              <p>If we utilize third-party services for data storage, processing, or transmission, we carefully select reputable providers who maintain adequate security measures and adhere to industry standards.</p>
              <h2>Incident Response:</h2>
              <p>In the event of a data breach or security incident, we have established procedures to promptly respond, investigate, and mitigate the impact. We will notify you and relevant authorities as required by applicable laws.</p>
              <h2>User Responsibilities:</h2>
              <p>While we take reasonable steps to secure your data, it is essential for you to maintain the security of your account credentials and promptly report any suspicious activity or potential vulnerabilities to us.</p>
              <h2>Updates to the Policy:</h2>
              <p>We may update this Security Policy as necessary to reflect changes in our security practices or to address emerging threats. We will provide notice of any material changes and seek your consent if required.</p>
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

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/pages/policies/security-policy.blade.php ENDPATH**/ ?>