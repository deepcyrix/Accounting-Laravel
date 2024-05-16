<div class="row">
  <div class="col-9">
    <div class="card card-lg">
      <div class="card-body p-3">
        <div class="row mb-3" id="review-table">
          <div class="col-3">
          </div>
          <div class="col-6 text-center">
            <h1 style="font-weight:800">DOCUMENT REVIEW</h1>
          </div>
          <div class="col-3">
          </div>
          <div class="col-1"></div>
          <div class="col-10">
            <div class="card-table table-responsive">
              <table class="table table-vcenter" style="border-color:black;">
                <tbody>
                  <tr>
                    <td class="col-12 lqitem-repeater m-0 pb-0 pt-2">
                      <div data-repeater-list="exp_item_group">
                        <?php $__currentLoopData = $pr->projectCashAdvance->liquidations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="row repeater-field" data-repeater-item>
                          <input type="hidden" name="pri_id" value="<?php echo e($lq->id); ?>">
                          <div class="col-md-12 col-12">
                            <div class="row mb-1">
                              <div class="col-3">
                                <div class="form-floating mb-3">
                                  <input type="text" class="form-control expense_code" name="expense_code" value="SD<?php echo e($lq->code); ?>" autocomplete="off" readonly>
                                  <label for="expense_code">SD Code <?php if (isset($component)) { $__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed = $component; } ?>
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
                                </div>
                              </div>
                              <div class="col-5">
                                <div class="form-floating mb-3">
                                  <input type="text" class="form-control expense_item" name="expense_item" value="<?php echo e($lq->budget_item); ?>" autocomplete="off" readonly>
                                  <label for="expense_item">Budget Item <?php if (isset($component)) { $__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed = $component; } ?>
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
                                </div>
                              </div>
                              <div class="col-4">
                                <div class="form-floating input-icon mb-3">
                                  <span class="input-icon-addon mt-3" style="width:10px;">
                                      &#8369;
                                    </span>
                                  <input type="number" class="form-control expense_amt" name="expense_amt" value="<?php echo e($lq->budget_amt); ?>" autocomplete="off" readonly>
                                  <label for="expense_amt">Expense Amount <?php if (isset($component)) { $__componentOriginal34e5f3c31cd1d8fe124afc50386b51ed = $component; } ?>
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
                                </div>
                              </div>
                            </div>
                            <div class="row">
                              <div class="col-4">
                                <div class="form-floating mb-3">
                                  <span><strong>Purpose:</strong> <?php echo e(ucfirst($lq->purpose)); ?></span>
                                </div>
                              </div>
                              <div class="col-4">
                                <div class="form-floating mb-3">
                                  <span><strong>Input Tax Type:</strong> <?php echo e(inputTaxType($lq->input_tax_type)); ?></span>
                                </div>
                              </div>
                              <div class="col-4">
                                <div class="form-floating mb-3">
                                  <span><strong>Input Tax:</strong> <?php echo e(monefy($lq->input_tax)); ?></span>
                                </div>
                              </div>
                            </div>
                          </div>
                          <?php if(!$loop->last): ?>
                          <hr class="mb-2 mt-0">
                          <?php endif; ?>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <div class="col-1"></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-3">
    <div class="card">
      <div class="card-body">
        <div class="invoice-calculations">
          <strong class="mb-1">Purchases on Current Transactions</strong>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Capital Goods Not Exceeding 1M</span>
            <span class="fw-semibold ms-5 text-end"><?php echo e(monefy($pr->paymentBreakdown->cgne)); ?></span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Capital Goods Exceeding 1M</span>
            <span class="fw-semibold ms-5 text-end"><?php echo e(monefy($pr->paymentBreakdown->cge)); ?></span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Domestic Purchases of Goods</span>
            <span class="fw-semibold ms-5 text-end"><?php echo e(monefy($pr->paymentBreakdown->dpg)); ?></span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Importation of Goods</span>
            <span class="fw-semibold ms-5 text-end"><?php echo e(monefy($pr->paymentBreakdown->ig)); ?></span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Domestic Purchase of Services</span>
            <span class="fw-semibold ms-5 text-end"><?php echo e(monefy($pr->paymentBreakdown->dps)); ?></span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Services Rendered by Non-Residents</span>
            <span class="fw-semibold ms-5 text-end"><?php echo e(monefy($pr->paymentBreakdown->srn)); ?></span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Others</span>
            <span class="fw-semibold ms-5 text-end"><?php echo e(monefy($pr->paymentBreakdown->oth)); ?></span>
          </div>
          <hr class="mb-3 mt-3" />
          <div class="d-flex justify-content-between mb-3">
            <span class="w-px-100"><strong>Total Purchases</strong></span>
            <span style="border-bottom-style: double;" class="fw-semibold ms-5 text-end"><?php echo e(monefy($pr->paymentBreakdown->total_purchases)); ?></span>
          </div>
          <strong class="mb-1">Input Tax on Current Transactions</strong>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Capital Goods Not Exceeding 1M</span>
            <span class="fw-semibold ms-5 text-end"><?php echo e(monefy($pr->paymentBreakdown->cgne_it)); ?></span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Capital Goods Exceeding 1M</span>
            <span class="fw-semibold ms-5 text-end"><?php echo e(monefy($pr->paymentBreakdown->cge_it)); ?></span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Domestic Purchases of Goods</span>
            <span class="fw-semibold ms-5 text-end"><?php echo e(monefy($pr->paymentBreakdown->dpg_it)); ?></span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Importation of Goods</span>
            <span class="fw-semibold ms-5 text-end"><?php echo e(monefy($pr->paymentBreakdown->ig_it)); ?></span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Domestic Purchase of Services</span>
            <span class="fw-semibold ms-5 text-end"><?php echo e(monefy($pr->paymentBreakdown->dps_it)); ?></span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Services Rendered by Non-Residents</span>
            <span class="fw-semibold ms-5 text-end"><?php echo e(monefy($pr->paymentBreakdown->srn_it)); ?></span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="w-px-100">Others</span>
            <span class="fw-semibold ms-5 text-end"><?php echo e(monefy($pr->paymentBreakdown->oth_it)); ?></span>
          </div>
          <hr class="mb-3 mt-3" />
          <div class="d-flex justify-content-between mb-3">
            <span class="w-px-100"><strong>Total Input Tax</strong></span>
            <span style="border-bottom-style: double;" class="fw-semibold ms-5 text-end"><?php echo e(monefy($pr->paymentBreakdown->total_taxes)); ?></span>
          </div>
          <div class="d-flex justify-content-between mb-3">
            <span class="w-px-100"><strong>Grand Total Purchases</strong></span>
            <span style="border-bottom-style: double;" class="fw-semibold ms-5 text-end"><?php echo e(monefy($pr->paymentBreakdown->grand_total)); ?></span>
          </div>
          <?php if($pr->tax_code_id): ?>
          <div class="d-flex justify-content-end mb-2">
            <div class="d-inline">Less: Withholding Tax, if applicable (ATC Code: <strong><?php echo e($pr->taxCode->atc_entry); ?></strong>)</div>
            <span style="border-bottom-style: double;" class="fw-semibold ms-5 text-end"><?php echo e(monefy($pr->paymentBreakdown->ewt_amt)); ?></span>
          </div>
          <hr class="mb-3 mt-3" />
          <div class="d-flex justify-content-between">
            <span class="w-px-100"><strong>Total Amount Purchase After Withholding Tax</strong></span>
            <span style="border-bottom-style: double;" class="fw-semibold ms-5 text-end"><?php echo e(monefy($pr->paymentBreakdown->total_lewt_amt)); ?></span>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/outflows/payment-requests/reviews/pca-details.blade.php ENDPATH**/ ?>