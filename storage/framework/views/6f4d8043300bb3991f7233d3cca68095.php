<div id="ewt-status-widget" class="d-flex justify-content-center row mb-2">
  <h3>EWT Statuses</h3>
  <?php $__currentLoopData = $ewtStatuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <div class="col-sm-12 mb-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col text-center">
            <div class="subheader"><?php echo e(ucfirst($status['status'])); ?></div>
            <div class="fw-bold fs-2"><i class="ti ti-cash me-1"></i><?php echo e(monefy($status['total_ewt_amount'], getCurrencySymbol())); ?></div>
          </div>
        </div>
      </div>
    </a>
  </div><br/>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/widgets/ewt_status_widget.blade.php ENDPATH**/ ?>