<div>
  <div id="sales-invoice-widgets" class="row mb-0">
    <?php $__currentLoopData = $layouts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $layout): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php echo $__env->make('widgets.abstract_widget', [
      'item' => $layout,
      'url' => ($layout['header'] != 'Total Entries') ? route(userside() . '.sales-orders.index') . '?search=' . $layout['header'] : null
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/widgets/sales_orders.blade.php ENDPATH**/ ?>