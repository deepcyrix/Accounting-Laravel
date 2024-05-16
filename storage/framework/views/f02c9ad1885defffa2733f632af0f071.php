<?php $__env->startSection('title', 'New Project Cash Advance'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/forms/repeater.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/buttons.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/doc-headers.css')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/pages/inflows/forms.css')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/pages/outflows.css')); ?>">
<?php echo $__env->make('_partials.solarform-style', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <div class="row">
          <div class="card card-lg">
            <form id="ca-form" class="needs-validation" novalidate action="<?php echo e(route('deep.project-cash-advances.store')); ?>" method="POST" enctype="multipart/form-data">
              <?php echo csrf_field(); ?>
              <div class="card-body p-3">
                <?php echo $__env->make('_partials.displays.org-info', ['organization' => $organization], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <section id="doc-title">
                  <h1 class="text-center">PROJECT CASH ADVANCE FORM</h1>
                  <div id="doc-id" class="text-center mb-3">
                    <strong>PCALF No.
                      <span class="text-muted fs-4"><<<span> Auto <span>>></span>
                    </strong>
                  </div>
                </section>
                <div class="row mb-3">
                  <div class="col-1"></div>
                  <div class="col-10">
                    <div class="card-table table-responsive">
                      <table class="table table-bordered table-vcenter" style="border-color: black;">
                        <tbody>
                          <tr>
                            <td class="col-3 trlabel no-bb ps-2">Project Name:<?php if (isset($component)) { $__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.req','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('req'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed)): ?>
<?php $attributes = $__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed; ?>
<?php unset($__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed)): ?>
<?php $component = $__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed; ?>
<?php unset($__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed); ?>
<?php endif; ?></td>
                            <td class="col-9 p-1 no-bb">
                              <?php echo $__env->make('_partials.forms.fields.projects-dropdown', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                              <?php echo $__env->make('_partials.validation', [
                                'invalid' => 'enter project name'
                              ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                            </td>
                          </tr>
                          <tr>
                            <td class="col-3 trlabel no-bb ps-2">Requested By:<?php if (isset($component)) { $__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.req','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('req'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed)): ?>
<?php $attributes = $__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed; ?>
<?php unset($__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed)): ?>
<?php $component = $__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed; ?>
<?php unset($__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed); ?>
<?php endif; ?></td>
                            <td class="col-9 p-1 no-bb">
                              <input type="text" class="form-control <?php $__errorArgs = ['requestor'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="requestor" value="<?php echo e(old('requestor')); ?>"  placeholder="Enter requestor name.." required>
                              <?php echo $__env->make('_partials.validation', [
                                'invalid' => 'enter requestor name'
                              ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                            </td>
                          </tr>
                          <tr>
                            <td class="col-3 trlabel ps-2 no-bb">Request Date:<?php if (isset($component)) { $__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.req','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('req'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed)): ?>
<?php $attributes = $__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed; ?>
<?php unset($__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed)): ?>
<?php $component = $__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed; ?>
<?php unset($__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed); ?>
<?php endif; ?></td>
                            <td class="col-9 p-1 no-bb">
                              <input type="date" class="form-control <?php $__errorArgs = ['request_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="request_date"  required value="<?php echo e(date('Y-m-d')); ?>">
                              <?php echo $__env->make('_partials.validation', [
                                'invalid' => 'enter date of the request'
                              ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                            </td>
                          </tr>
                          <tr>
                            <td class="col-3 trlabel ps-2 no-bb">Purpose:<?php if (isset($component)) { $__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.req','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('req'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed)): ?>
<?php $attributes = $__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed; ?>
<?php unset($__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed)): ?>
<?php $component = $__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed; ?>
<?php unset($__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed); ?>
<?php endif; ?></td>
                            <td class="col-9 p-1 no-bb">
                              <input type="text" class="form-control <?php $__errorArgs = ['purpose'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="purpose" value="<?php echo e(old('purpose')); ?>"  placeholder="Enter purpose.." required>
                              <?php echo $__env->make('_partials.validation', [
                                'invalid' => 'enter purpose of your request'
                              ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                            </td>
                          </tr>
                          <tr>
                            <td class="col-3 trlabel ps-2 no-bb">Budget Breakdown:<?php if (isset($component)) { $__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.req','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('req'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed)): ?>
<?php $attributes = $__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed; ?>
<?php unset($__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed)): ?>
<?php $component = $__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed; ?>
<?php unset($__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed); ?>
<?php endif; ?><br><i class="trnorm">(as estimated)</i></td>
                            <td class="col-9 repeater m-0 pb-0 pt-1 no-bb">
                              <div data-repeater-list="lq_item_group">
                                <div class="row">
                                  <div class="col-12 mb-1">
                                    <button class="btn btn-sm-new-variation btn-outline-primary" type="button" data-repeater-create><i class="ti ti-code-plus"></i>Add Budget Item</button>
                                  </div>
                                </div>
                                <div class="row mb-1" data-repeater-item>
                                  <div class="col-md-11 col-11">
                                    <div class="row">
                                      <div class="col-4">
                                        <div class="form-floating mb-1">
                                          <input type="text" class="form-control lq_budget_item <?php $__errorArgs = ['lq_budget_item'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="lq_budget_item" autocomplete="off" required>
                                          <label for="lq_budget_item">Budget Item <?php if (isset($component)) { $__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.req','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('req'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed)): ?>
<?php $attributes = $__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed; ?>
<?php unset($__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed)): ?>
<?php $component = $__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed; ?>
<?php unset($__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed); ?>
<?php endif; ?></label>
                                          <?php echo $__env->make('_partials.validation', [
                                            'invalid' => 'enter buget item'
                                          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                        </div>
                                      </div>
                                      <div class="col-4">
                                        <div class="form-floating input-icon mb-1">
                                          <span class="input-icon-addon mt-3" style="width:10px;">
                                            <?php echo e(getCurrencySymbol()); ?>

                                          </span>
                                          <input type="text" class="maskedInput form-control lq_budget_amtx" data-hidden-input="lq_budget_amt1" value="0.00" autocomplete="off" required/>
                                          <input type="hidden" id="lq_budget_amt1" name="lq_budget_amt" class="lq_budget_amt" />
                                          <label for="lq_budget_amt">Budget Amount <?php if (isset($component)) { $__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.req','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('req'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed)): ?>
<?php $attributes = $__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed; ?>
<?php unset($__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed)): ?>
<?php $component = $__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed; ?>
<?php unset($__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed); ?>
<?php endif; ?></label>
                                          <?php echo $__env->make('_partials.validation', [
                                            'invalid' => 'enter budget amount'
                                          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                        </div>
                                      </div>
                                      <div class="col-4">
                                        <div class="form-floating mb-1">
                                          <input type="text" class="form-control lq_purpose <?php $__errorArgs = ['lq_purpose'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="lq_purpose" autocomplete="off" required>
                                          <label for="lq_purpose">Purpose <?php if (isset($component)) { $__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.req','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('req'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed)): ?>
<?php $attributes = $__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed; ?>
<?php unset($__attributesOriginal34e5f3c31cd1d8fe124afc50386b51ed); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed)): ?>
<?php $component = $__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed; ?>
<?php unset($__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed); ?>
<?php endif; ?></label>
                                          <?php echo $__env->make('_partials.validation', [
                                            'invalid' => 'enter purpose'
                                          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="py-2 ps-2 col-md-1 col-1">
                                    <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" data-bs-toggle="modal" data-bs-target="#pr-item-delete-modal" data-repeater-delete>
                                      <i class="ti ti-trash text-decoration-none icon"></i>
                                    </button>
                                  </div>
                                </div>
                              </div>
                              <div class="mt-1 mb-1">
                                <input type="hidden" name="budget_amt" id="budget_amt" value="0.00" required>
                                  <strong>Total Budget Amount:</strong>
                                  <strong id="total_amt_breakdown">0.00</strong>
                                </div>
                            </td>
                          </tr>
                          <input type="hidden" name="liquidation_flag" value="1" id="liquidation_flag">
                          <input type="hidden" name="status" value="draft" id="ca_status">
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <div class="col-1"></div>
                </div>
                <?php echo $__env->make('_partials.signatories.create-page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              </div>
            </form>
          </div>
        </div>
      </div>

      <div class="col-lg-3">

        <?php echo $__env->make('_partials.form-group-buttons', [
          'submitText' => 'Save for Printing',
          'submitIcon' => 'printer'
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
    </div>
  </div>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
  <?php echo $__env->make('_partials.modals.confirm', [
    'modalId' => 'modal-remove-repeater-item',
    'modalTitle' => 'You are about to remove this signatory',
    'subline' => 'Are you sure you want to remove this item?',
    'submitBtnId' => 'remove-signatory',
    'submitBtnLabel' => 'Remove Signatory',
    'center' => false
  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php echo $__env->make('_partials.modals.confirm', [
    'modalId' => 'modal-confirm',
    'modalTitle' => 'Your changes are not yet saved',
    'subline' => 'Are you sure you want to exit without saving your changes?',
    'submitBtnId' => 'exit-nosave',
    'submitBtnLabel' => 'Exit without saving',
    'center' => true
  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php echo $__env->make('_partials.modals.project-create', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="//cdnjs.cloudflare.com/ajax/libs/numeral.js/2.0.6/numeral.min.js"></script>
  <script src="<?php echo e(asset('doi/js/vendors/jquery.repeater.min.js')); ?>"></script>
  <?php echo $__env->make('_partials.modals.project-create-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.jshelpers.strings', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.signatories.create-page-js', [
  'module' => 'project-cash-advances'
], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.jshelpers.currency-format-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.amount-masking-repeater-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<script type="text/javascript">
  if ($(".repeater").length) {
    $(".repeater").repeater({
      isFirstItemUndeletable: true,
      show: function () {
        $(this).slideDown();
      },
      hide: function(deleteElement) {
      Swal.fire({
          title: "Are you sure to delete this item?",
          text: "You will not able to revert this",
          icon: "question",
          showCancelButton: true,
          confirmButtonText: "Yes, delete it!",
          cancelButtonText: "No, revert it!",
          reverseButtons: true,
          }).then(function(result) {
          if (result.value) {
            deleteElement();
            $( ".lq_budget_amt" ).trigger( "change" );
          } else if (result.dismiss === "cancel") {
          }
      });
      }
    });
  }
</script>
<script type="text/javascript">
  var totalText = $('#total_amt_breakdown');
  var totalinp = $('#budget_amt');
  var repeater = $(".repeater");
  //Iterate through each repeater Textbox and add change event handler
  repeater.on("change", ".lq_budget_amtx", function () {
    var total = 0;
    var formatter = new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'PHP',
    });
    repeater.find(".lq_budget_amt").each(function () {
      if (!isNaN(this.value) && this.value.length != 0) {
        total += parseFloat(this.value);
      }
    });
    totalinp.val(parseFloat(total));
    totalText.html('<span class="text-success me-1">' + formatCurrency(total) + '</span><i class="ti ti-checks text-success"></i>');
  });
</script>
<script type="text/javascript" defer>
  $('#reset-btn').click(function(event) {
    event.preventDefault();
    toastr.success('Form Reset!', 'Success!', { "progressBar": true });
    document.getElementById('ca-form').reset()
  });
  $('#draft-btn').click(function() {
    var budg_amt = parseFloat($('#budget_amt').val());
    if(budg_amt > 0){
      $('#ca_status').val('draft');
      document.getElementById('ca-form').dispatchEvent(new Event('submit'));
    } else {
      toastr.error('Budget amount should be greater than zero.', { "progressBar": true, positionClass: 'toast-top-center' });
    }
  });
  $('#submit-btn').click(function() {
    var budg_amt = parseFloat($('#budget_amt').val());
    if(budg_amt > 0){
      $('#ca_status').val('submitted');
      document.getElementById('ca-form').dispatchEvent(new Event('submit'));
    } else {
      toastr.error('Budget amount should be greater than zero.', { "progressBar": true, positionClass: 'toast-top-center' });
    }
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.deep', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/outflows/project-cash-advances/create.blade.php ENDPATH**/ ?>