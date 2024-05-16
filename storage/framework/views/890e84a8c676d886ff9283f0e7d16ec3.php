<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="d-grid gap-2">
        <?php if($removeDraft ?? true): ?>
          <button
            id="<?php echo e($draftId ?? 'draft-btn'); ?>"
            class="btn btn-outline-secondary"
            <?php if($hasKnockout ?? false): ?>
              data-bind='click: draftForm'
            <?php endif; ?>
            <?php if($disabledDraft ?? false): echo 'disabled'; endif; ?>
            data-cy="draft-btn"
          >
            <i class="ti ti-vocabulary icon"></i>
            <?php echo e($draftText ?? 'Save as Draft'); ?>

          </button>
        <?php endif; ?>
        <?php if($removeSubmit ?? true): ?>
          <button
            id="<?php echo e($submitId ?? 'submit-btn'); ?>"
            class="btn btn-outline-primary"
            <?php if($hasKnockout ?? false): ?>
              data-bind='click: submitForm'
            <?php endif; ?>
            <?php if($disabledSubmit ?? false): echo 'disabled'; endif; ?>
            data-cy="submit-btn"
          >
            <i class="ti ti-<?php echo e($submitIcon ?? 'send'); ?> icon"></i>
            <?php echo e($submitText ??  'Mark as Sent to Client'); ?>

          </button>
        <?php endif; ?>
        
      </div>
    </div>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/form-group-buttons.blade.php ENDPATH**/ ?>