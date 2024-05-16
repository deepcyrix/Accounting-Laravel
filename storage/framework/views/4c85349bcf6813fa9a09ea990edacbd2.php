<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <div class="col-12">
      <div class="d-grid gap-2">
        <a href="<?php echo e(route(userside() .'.sales-orders.edit', $cipher)); ?>" class="btn btn-outline-primary mb-1"><i class="ti ti-edit icon"></i> <span>Edit Sales Order</span></a>
      </div>
    </div>
    <hr class="mt-0 mb-1">
    <form action="<?php echo e(route(userside() .'.sales-orders.submit', $cipher)); ?>" method="POST">
      <?php echo csrf_field(); ?>
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-success mb-1"><i class="ti ti-send icon"></i> <span>Mark Sent to Client</span></button>
      </div>
    </form>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_particles/inflows-cta/so-draft.blade.php ENDPATH**/ ?>