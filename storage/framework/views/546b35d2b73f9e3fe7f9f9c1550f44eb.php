


<div id="ca-widgets" class="row">
  <?php $__currentLoopData = $layouts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $layout): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php echo $__env->make('widgets.abstract_widget', ['item' => $layout], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/widgets/project_cash_advances.blade.php ENDPATH**/ ?>