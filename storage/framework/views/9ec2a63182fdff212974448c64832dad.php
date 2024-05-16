<section id="company-header">
  <div class="row mb-0">
    <div id="company-identity" class="col-xs-6 d-flex align-items-center my-2 pe-5">
      <?php if($organization->logo): ?>
        <img id="print-logo" class="client-logo" src="<?php echo e(getSftpFile($organization->logo)); ?>">
      <?php else: ?>
        <span id="company-name"><?php echo e($organization->name); ?></span>
      <?php endif; ?>
    </div>
    <div id="company-info" class="col-xs-6 my-2">
      <?php if($organization->profile): ?>
      <?php if($organization->profile->tin): ?>
      <div>TIN: <strong><?php echo e($organization->profile->tin); ?></strong></div>
      <?php endif; ?>
      <div><?php echo e($organization->profile->website); ?></div>
      <div><?php echo e($organization->profile->email); ?></div>
      <div><?php echo e($organization->profile->telephone); ?></div>
      <?php endif; ?>
    </div>
    <div id="company-address" class="col-xs-6 my-2">
      <?php if($organization->primary): ?>
        <?php echo $organization->primary->form_address; ?>

      <?php else: ?>
        
      <?php endif; ?>
    </div>
  </div>
</section>
<hr class="mt-0">
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/displays/org-info.blade.php ENDPATH**/ ?>