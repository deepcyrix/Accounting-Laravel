<?php $__env->startSection('title', 'Confirm Password'); ?>

<?php $__env->startSection('content'); ?>
<div class="page page-center">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 mt-5">
            <div class="card border-0">
                <div class="card-body">
                    <div class="row">
                        <div class="col-5">
                            <img src="<?php echo e(asset('doi/images/illustrations/confirm.png')); ?>" class="img-fluid w-70 h-100 object-cover" alt="Confirm Password">
                        </div>
                        <div class="col-7">
                            <div class="row">
                                <div class="text-center mb-4">
                                  <?php echo $__env->make('_layouts.sections.branding.logo', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                                <div class="col-12 mb-0 pb-0">
                                    <h3><?php echo e(__('Confirm Password')); ?></h3>
                                    <?php echo e(__('Please confirm your password before continuing.')); ?>

                                    <form method="POST" action="<?php echo e(route('password.confirm')); ?>">
                                        <?php echo csrf_field(); ?>
                                        <div class="row d-flex justify-content-center mt-2">
                                            <div class="col-12 mb-3">
                                                <div class="input-block">
                                                    <input id="password" type="password" class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="password" required autocomplete="current-password">
                                                    <span class="text-field-placeholder">
                                                        <?php echo e(__('Password')); ?>

                                                    </span>
                                                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong><?php echo e($message); ?></strong>
                                                        </span>
                                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                </div>
                                            </div>
                                            <div class="col-12 d-flex mb-0 pb-0 row">
                                                <div class="col-6">
                                                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                                                        <?php echo e(__('Confirm Password')); ?>

                                                    </button>
                                                </div>
                                                <div class="col-6">
                                                    <?php if(Route::has('account.password-change')): ?>
                                                    <a class="btn btn-link" href="<?php echo e(route('account.password-change')); ?>">
                                                        <?php echo e(__('Change Your Password?')); ?>

                                                    </a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/auth/passwords/confirm.blade.php ENDPATH**/ ?>