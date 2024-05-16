<div class="card mt-3">
	<div class="card-body">
  	<div id="private-notes" class="row no-print">
	  	<div class="col-12">
        <div class="mb-2">
          <label for="private_notes" class="form-label fw-semibold">Private Notes:</label>
          <textarea data-cy="private_notes" class="form-control" form="invoice-form" name="private_notes" rows="2" id="private-notes" placeholder="Invoice private notes..." ><?php if(isset($invoice)): ?><?php echo e($invoice->private_notes); ?><?php else: ?><?php echo e(old('private_notes')); ?><?php endif; ?></textarea>
        </div>
      </div>
    </div>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/forms/fields/private-notes.blade.php ENDPATH**/ ?>