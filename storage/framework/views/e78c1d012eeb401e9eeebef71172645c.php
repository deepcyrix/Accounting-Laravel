<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <?php echo $__env->make('_partials.cta.entity-edit', [
      'edit_url' => route(userside() .'.progress-billing-invoices.edit', $cipher),
      'entity' => 'Invoice'
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <hr class="mt-0 mb-1">
    <form action="<?php echo e(route(userside() .'.progress-billing-invoices.submit', $cipher)); ?>" method="POST">
      <?php echo csrf_field(); ?>
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-success mb-1"><i class="ti ti-send icon"></i> <span>Mark Sent to Client</span></button>
      </div>
    </form>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_particles/inflows-cta/progress-billing-draft.blade.php ENDPATH**/ ?>