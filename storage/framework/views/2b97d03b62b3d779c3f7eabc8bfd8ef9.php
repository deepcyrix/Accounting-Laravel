
  


<div class="row" id="ca-widgets">
  <?php $__currentLoopData = $layouts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $layout): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php echo $__env->make('widgets.abstract_widget', ['item' => $layout], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
  function setMargin(target, width) {
    $(target).css({
      "margin-right": width,
      "margin-left": width
    })
  }

  $(document).ready(function(){
    $(window).resize(function () {
      if($(window).width() <= 992) {
        setMargin('#ca-widgets', '0em');
      } else {
        setMargin('#ca-widgets', '15em');
      }
    })

    if($(window).width() <= 992) {
      setMargin('#ca-widgets', '0em');
    } else {
      setMargin('#ca-widgets', '15em');
    }
  })
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/widgets/bank_account.blade.php ENDPATH**/ ?>