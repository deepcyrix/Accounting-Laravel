<?php $__env->startSection('title', auser()->organization?->name . ' Currency Settings'); ?>

<?php $__env->startSection('page-styles'); ?>
<style>
  .alert-container .alert{
    width: 448px;
    margin-bottom: 0px;
  }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header-actions'); ?>
<div class="col-auto ms-auto">
  <div class="alert-container p-0" id="alert-con" >
    <?php echo $__env->make('_partials.error-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_partials.warning-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_partials.danger-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_partials.info-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
  <div class="card">
    <div class="row g-0">
      <div class="col-3 d-md-block border-end">
        <?php echo $__env->make('portal.organization._partials.sidemenu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
      <div class="col d-flex flex-column">
        <div class="card-body">
          <div class="mb-4">
            <h2 class="mt-1">Currency Settings</h2>
            <p>All information here will be shown in your Organization's Currency settings</p>
          </div>
          <div class="px-3">
            <form class="row g-3 mb-3 needs-validation" novalidate action="<?php echo e(route('portal.organization.bank-settings.update')); ?>" method="POST">
              <?php echo csrf_field(); ?>
              <?php echo method_field('PATCH'); ?>
              <div class="row px-3">
                <div class="col-6 form-group mb-2">
                  <div class="form-label required">Primary Currency</div>
                  <select class="form-select" name="currency_id" id="currency_id" <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update organizations')): ?> disabled <?php endif; ?>>
                    <option selected disabled>Select Primary Currency</option>
                    <?php $__currentLoopData = $currencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $currency): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <?php
                        $selectedPrimary = auser()->organization?->currency_id == $currency->id
                          ?? $currency->id == old('currency_id')
                          ?? $currency->id == 111 //PHP
                      ?>
                      <option value="<?php echo e($currency->id); ?>" <?php echo e($selectedPrimary? 'selected':''); ?>>
                        <?php echo e($currency->iso_code); ?> <?php echo e($currency->name); ?>

                      </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
                  <?php echo $__env->make('_partials.validation', [
                    'invalid' => 'Select Primary Currency'
                  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
                <div class="col-6 form-group mb-2">
                  <div class="form-label">Secondary Currency</div>
                  <select class="form-select" name="other_currency_id" id="secondary_currency_id" <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update organizations')): ?> disabled <?php endif; ?>>
                    <option selected disabled>Select Secondary Currency</option>
                    <?php $__currentLoopData = $currencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $currency): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <?php
                        $selectedSecondary = auser()->organization?->other_currency_id == $currency->id
                          ?? $currency->id == old('other_currency_id')
                          ?? $currency->id == 111 //PHP
                      ?>
                      <option value="<?php echo e($currency->id); ?>" <?php echo e($selectedSecondary? 'selected':''); ?>>
                        <?php echo e($currency->iso_code); ?> <?php echo e($currency->name); ?>

                      </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
                  <p class="text-muted form-text mb-0">
                    <a href="<?php echo e(route('portal.conversion-rates.index')); ?>" target="_blank" id="project-create">Click Here</a> to manage conversion rates.
                  </p>
                  <?php echo $__env->make('_partials.validation', [
                    'invalid' => 'Select Secondary Currency'
                  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
                
              </div>
              <div class="col-12 col-md-12 px-3">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update organizations')): ?>
                <div class="bg-transparent mt-auto">
                  <div class="btn-list justify-content-end">
                    <input type="submit" value="Update" class="btn btn-primary">
                  </div>
                </div>
                <?php endif; ?>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<script type="text/javascript">
  $("#currency_id").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select primary currency",
  });
  $("#secondary_currency_id").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select secondary currency",
  });
  $("#third_currency_id").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select third currency",
  });
  $("#fourth_currency_id").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select fourth currency",
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/organization/bank-settings.blade.php ENDPATH**/ ?>