<?php if($invoice->private_notes): ?>
<div class="card mt-3">
	<div class="card-body">
  	<div id="private-notes" class="row no-print">
	  	<div class="col-12">
        <div class="mb-2">
          <label class="form-label fw-semibold">Private Notes:</label>
          <?php echo e($invoice->private_notes ?? ''); ?>

        </div>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/displays/private-notes.blade.php ENDPATH**/ ?>