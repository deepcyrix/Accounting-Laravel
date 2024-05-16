<?php $__env->startSection('title', 'Verify Email'); ?>

<?php $__env->startSection('content'); ?>
<div class="page page-center">
  <div class="container-narrow">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card border-0">
          <div class="card-body">
            <div class="text-center">
              <img src="<?php echo e(asset('doi/assets/illustrations/verify-email3.png')); ?>" width="250">
            </div>
            <h2 class="text-center mt-2"><?php echo e(__('Verify Your Email Address')); ?></h2>
            
            <?php if(session('resent')): ?>
                <div class="alert alert-success" role="alert">
                    <?php echo e(__('A fresh verification link has been sent to your email address.')); ?>

                </div>
            <?php endif; ?>
            
            <div class="text-center mx-2">
            <?php echo e(__('Before proceeding, please check your email for a verification link.')); ?>

            <?php echo e(__('If you did not receive the email')); ?>,
            <form class="d-inline" method="POST" action="<?php echo e(route('verification.send')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-link p-0 m-0 align-baseline"><?php echo e(__('click here to request another')); ?></button>.
            </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('_layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/auth/verify.blade.php ENDPATH**/ ?>