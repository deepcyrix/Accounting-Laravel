<?php $__env->startSection('title', 'Data Retention Policy'); ?>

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
                  <h1 class="m-0">Data Retention Policy</h1>
                </div>
              </div>
              <p>
                Our Data Retention Policy outlines how long we retain your data within our cash flow management system:
              </p>
              <h2>Data Retention Period:</h2>
              <p>We retain your personal information only for as long as necessary to fulfill the purposes outlined in our Data Privacy Policy, or as required by applicable laws and regulations.</p>
              <h2>Storage and Deletion:</h2>
              <p>Once your data is no longer needed, we will securely delete or anonymize it to prevent unauthorized access or use.</p>
              <h2>Backup and Recovery:</h2>
              <p>We may retain backup copies of your data for a limited period to ensure business continuity and disaster recovery. These backups are subject to appropriate security measures to protect your data.</p>
              <h2>User Requests:</h2>
              <p>If you wish to have your data deleted or require information about the retention period for specific data, please contact our Data Protection Officer as provided in the Data Privacy Policy.</p>
              <h2>Legal Obligations:</h2>
              <p>In certain cases, we may be required to retain your data for longer periods due to legal obligations or government regulations.</p>
              <h2>Updates to the Policy:</h2>
              <p>We may update this Data Retention Policy from time to time. We will provide notice of any material changes and seek your consent if required by applicable laws.</p>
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

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/pages/policies/data-retention-policy.blade.php ENDPATH**/ ?>