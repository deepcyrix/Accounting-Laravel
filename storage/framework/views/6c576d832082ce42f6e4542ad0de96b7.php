<?php $__env->startSection('title', 'Payment Request Details'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/timeline.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/forms/repeater.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/buttons.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/doc-headers.css')); ?>">
<style>
  .alert-container .alert{
    width: 100%;
  }
</style>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/pages/inflows/forms.css')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/pages/outflows.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
  <?php echo $__env->make('_partials.modals.replacepd', ['entity' => 'Media File'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php echo $__env->make('_partials.modals.rename', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-4">
  <div class="row">
    <div class="col-md-12 col-lg-9 mb-3">
      <!-- statuses -->
      <div class="row">
        <div class="col-12 text-center px-2">
          
          <?php echo $__env->make('_partials.displays.activity-steps', ['steps' => $steps, 'model' => $pr, 'usingStatusFlags' => true], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
      </div>
      <!-- /statuses -->
      <div id="outflows-doc" class="doc-preview card border-0 mb-3">
        <div id="form-printable" class="card-body">
          <?php echo $__env->make('_partials.displays.org-info', ['organization' => $organization], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

          <section id="doc-title">
            <h1 class="text-center">PAYMENT REQUEST FORM</h1>
            <div id="doc-id" class="text-center mb-3"><strong>PRF No. <u><?php echo e($pr->code); ?></u></strong></div>
          </section>

          <section id="prf-body" class="outflow-body px-5">
            <div class="table-responsive px-2">
              <table id="tbl-info" class="table table-vcenter mb-3">
                <tbody>
                  <?php if($pr->type == 'ca' || $pr->type == 'pca'): ?>
                    <?php if($pr->type == 'ca' && $pr->cashAdvance): ?>
                      <tr class="row">
                        <td class="col-3"><label class="form-label mb-0">Related CALF Entry:</label></td>
                        <td class="col-9">
                          <input type="hidden" name="cash_advance_id" value="<?php echo e($pr->cashAdvance?->id); ?>">
                          <a id="cash-advance-link" href="<?php echo e(route('portal.cash-advances.show', encrypt($pr->cashAdvance?->code))); ?>"><i class="ti ti-external-link me-1"></i><?php echo e($pr->cashAdvance?->code); ?></a>
                        </td>
                      </tr>
                    <?php endif; ?>
                    <?php if($pr->type == 'ca' && !$pr->cashAdvance): ?>
                      <tr class="row">
                        <td class="col-3"><label class="form-label mb-0">Related CALF Entry:</label></td>
                        <td class="col-9">
                          <span class="text-danger">Missing</span>
                          <input type="hidden" name="cash_advance_id" value="<?php echo e($pr->cashAdvance?->id); ?>">
                          Link New Entry
                        </td>
                      </tr>
                    <?php endif; ?>
                    <?php if($pr->type == 'pca' && $pr->projectCashAdvance): ?>
                      <tr class="row">
                        <td class="col-3"><label class="form-label mb-0">Related PCALF Entry:</label></td>
                        <td class="col">
                          <input type="hidden" name="project_cash_advance_id" value="<?php echo e($pr->projectCashAdvance?->id); ?>">
                          <a id="cash-advance-link" href="<?php echo e(route('portal.project-cash-advances.show', encrypt($pr->projectCashAdvance?->code))); ?>"><i class="ti ti-external-link me-1"></i><?php echo e($pr->projectCashAdvance?->code); ?></a>
                        </td>
                      </tr>
                    <?php endif; ?>
                    <?php if($pr->type == 'pca' && !$pr->projectCashAdvance): ?>
                      <tr class="row">
                        <td class="col-3"><label class="form-label mb-0">Related PCALF Entry:</label></td>
                        <td class="col-9">
                          <span class="text-danger">Missing</span>
                          <input type="hidden" name="project_cash_advance_id" value="<?php echo e($pr->projectCashAdvance?->id); ?>">
                          Link New Entry
                        </td>
                      </tr>
                    <?php endif; ?>
                  <?php endif; ?>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Requested By:</label></td>
                    <td class="col"><?php echo e($pr->requestor); ?></td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Request Date:</label></td>
                    <td class="col"><?php echo e(date('M d, Y', strtotime($pr->request_date))); ?></td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Type of Request:</label></td>
                    <td class="col">
                      <div class="row form-group">
                        <div class="col-auto me-2">
                          <label class="form-check">
                            <input class="form-check-input" type="radio" id="caid" name="request_type" value="ca" <?php echo e($pr->type == 'ca'? 'checked':'disabled'); ?>>
                            <span for="caid" class="form-check-label">Cash Advance (For Liquidation)</span>
                          </label>
                          <label class="form-check mb-0">
                            <input class="form-check-input" type="radio" id="pcaid" name="request_type" value="pca" <?php echo e($pr->type == 'pca'? 'checked':'disabled'); ?>>
                            <span for="pcaid" class="form-check-label">Project Cash Advance (For Liquidation)</span>
                          </label>
                        </div>
                        <div class="col-6">
                          <label class="form-check">
                            <input class="form-check-input" type="radio" id="invp" name="request_type" value="ip" <?php echo e($pr->type == 'ip'? 'checked':'disabled'); ?>>
                            <span for="invp" class="form-check-label">Invoice Payment</span>
                          </label>
                          <label class="form-check mb-0">
                            <input class="form-check-input" type="radio" id="reid" name="request_type" value="re" <?php echo e($pr->type == 're'? 'checked':'disabled'); ?>>
                            <span for="reid" class="form-check-label">Reimbursement</span>
                          </label>
                        </div>
                      </div>
                    </td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Mode of Payment:</label></td>
                    <td class="col">
                      <div class="row form-group">
                        <div class="col-auto me-2">
                          <label class="form-check">
                            <input class="form-check-input" type="radio" id="chvid" name="mop" value="chv" <?php echo e($pr->mop == 'chv'? 'checked':'disabled'); ?>>
                            <span for="chvid" class="form-check-label">Check Payment</span>
                          </label>
                          <label class="form-check">
                            <input class="form-check-input" type="radio" id="cvid" name="mop" value="cav" <?php echo e($pr->mop == 'cav'? 'checked':'disabled'); ?>>
                            <span for="cvid" class="form-check-label">Cash Payment</span>
                          </label>
                          <label class="form-check mb-0">
                            <input class="form-check-input" type="radio" id="txvid" name="mop" value="txv" <?php echo e($pr->mop == 'txv'? 'checked':'disabled'); ?>>
                            <span for="txvid" class="form-check-label">Telex Voucher</span>
                          </label>
                        </div>
                        <div class="col">
                          <label class="form-check">
                            <input class="form-check-input" type="radio" id="pcvid" name="mop" value="pcv" <?php echo e($pr->mop == 'pcv'? 'checked':'disabled'); ?>>
                            <span for="pcvid" class="form-check-label">Petty Cash Voucher</span>
                          </label>
                          <label class="form-check">
                            <input class="form-check-input" type="radio" id="wtid" name="mop" value="wt" <?php echo e($pr->mop == 'wt'? 'checked':'disabled'); ?>>
                            <span for="wtid" class="form-check-label">Bank/Wire Transfer</span>
                          </label>
                        </div>
                      </div>
                    </td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Purpose of Request:</label></td>
                    <td class="col"><?php echo e($pr->purpose); ?></td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Required Payment Date:</label></td>
                    <td class="col"><?php echo e(date('M d, Y', strtotime($pr->req_payment_date))); ?></td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Payee Name:</label></td>
                    <td class="col"><?php echo e($pr->payee?->entry); ?></td>
                  </tr>
                  <tr class="row">
                    <?php switch($pr->type):
                      case ('ca'): ?>
                        <td class="col-3"><label class="form-label mb-0">Cash Advance Breakdown:</label>
                        </td>
                        <td class="col">
                          <div class="row px-3">
                            <table id="tbl-exp-breakdown" class="w-100">
                              <thead>
                                <tr>
                                  <th>SD ID</th>
                                  <th>Expense Item</th>
                                  <th>Purpose</th>
                                  <th>Amount</th>
                                </tr>
                              </thead>
                              <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $pr->cashAdvance->liquidations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                  <td>SD<?php echo e($lq->code); ?></td>
                                  <td><?php echo e($lq->budget_item); ?></td>
                                  <td><?php echo e($lq->purpose); ?></td>
                                  <td class="text-end"><?php echo e(monefy($lq->budget_amt, getDocSymbol($lq))); ?></td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="4" class="text-center">No expense breakdown</td></tr>
                                <?php endif; ?>
                              </tbody>
                            </table>
                            <div class="total-amt-req col-auto ms-auto pe-0 py-1">
                              <span class="pe-4">Total Amount Requested:</span>
                              <span id="prf-total-amt"><?php echo e(monefy($pr->cashAdvance?->budget_amt, getDocSymbol($pr->cashAdvance))); ?></span>
                            </div>
                          </div>
                        </td>
                        <?php break; ?>
                      <?php case ('pca'): ?>
                        <td class="col-3"><label class="form-label mb-0">Project Cash Advance Breakdown:</label>
                        </td>
                        <td class="col">
                          <div class="row px-3">
                            <table id="tbl-exp-breakdown" class="w-100">
                              <thead>
                                <tr>
                                  <th>SD ID</th>
                                  <th>Expense Item</th>
                                  <th>Purpose</th>
                                  <th>Amount</th>
                                </tr>
                              </thead>
                              <tbody>
                                <?php if($pr->projectCashAdvance): ?>
                                <?php $__empty_1 = true; $__currentLoopData = $pr->projectCashAdvance->liquidations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                  <td>SD<?php echo e($lq->code); ?></td>
                                  <td><?php echo e($lq->budget_item); ?></td>
                                  <td><?php echo e($lq->purpose); ?></td>
                                  <td class="text-end"><?php echo e(monefy($lq->budget_amt, getDocSymbol($lq))); ?></td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="4" class="text-center">No expense breakdown</td></tr>
                                <?php endif; ?>
                                <?php else: ?>
                                <tr><td colspan="4" class="text-center">Missing related Project Cash Advance</td></tr>
                                <?php endif; ?>
                              </tbody>
                            </table>
                            <div class="total-amt-req col-auto ms-auto pe-0 py-1">
                              <span class="pe-4">Total Amount Requested:</span>
                              <span id="prf-total-amt"><?php echo e(monefy($pr->projectCashAdvance?->budget_amt, getDocSymbol($pr->projectCashAdvance))); ?></span>
                            </div>
                          </div>
                        </td>
                        <?php break; ?>
                      <?php default: ?>
                        <td class="col-3"><label class="form-label mb-0">Expense Description and Breakdown:
                          (as applicable)</label>
                        </td>
                        <td class="col">
                          <div class="row px-3">
                            <table id="tbl-exp-breakdown" class="w-100">
                              <thead>
                                <tr>
                                  <th>SD ID</th>
                                  <th>Expense Item</th>
                                  <th>Purpose</th>
                                  <th>Amount</th>
                                </tr>
                              </thead>
                              <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $pr->paymentRequestItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                  <td>SD<?php echo e($pri->code); ?></td>
                                  <td><?php echo e($pri->name); ?></td>
                                  <td><?php echo e($pri->purpose); ?></td>
                                  <td class="text-end"><?php echo e(monefy($pri->amt, getDocSymbol($pri))); ?></td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="4" class="text-center">No expense breakdown</td></tr>
                                <?php endif; ?>
                              </tbody>
                            </table>
                            <div class="total-amt-req col-auto ms-auto pe-0 py-1">
                              <span class="pe-4">Total Amount Requested:</span>
                              <span id="prf-total-amt"><?php echo e(monefy($pr->total_amt, getDocSymbol($pr))); ?></span>
                            </div>
                          </div>
                        </td>
                        <?php break; ?>
                    <?php endswitch; ?>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">With BIR Form 2307?</label></td>
                    <td class="col">
                      <div class="row form-group">
                        <div class="col-auto me-4">
                          <?php if($pr->tax_code_id): ?>
                          <label class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" id="birform_yes" name="with_form" value="1" checked>
                            <span class="form-check-label">Yes</span>
                          </label>
                          <label class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" id="birform_no" name="with_form" disabled>
                            <span class="form-check-label">No</span>
                          </label>
                          <?php else: ?>
                          <label class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" id="birform_yes" name="with_form" disabled>
                            <span class="form-check-label">Yes</span>
                          </label>
                          <label class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" id="birform_no" name="with_form" value="1" checked>
                            <span class="form-check-label">No</span>
                          </label>
                          <?php endif; ?>
                        </div>
                        <?php if($pr->tax_code_id): ?>
                        <div class="col">
                          <div>ATC: <strong><?php echo e($pr->taxCode?->code); ?></strong></div>
                          <div>Tax Rate: <strong><?php echo e($pr->taxCode?->rate); ?></strong></div>
                        </div>
                        <?php endif; ?>
                      </div>
                    </td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Special Instructions:</label></td>
                    <td class="col"><?php echo e($pr->instructions); ?></td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Project/Client Name:</label></td>
                    <td class="col">
                      <?php if($pr->type == 'pca'): ?>
                        <?php echo e($pr->projectCashAdvance?->project?->name); ?>

                      <?php endif; ?>
                      <?php if($pr->project_id): ?>
                        <?php echo e($pr->project?->name); ?>

                      <?php endif; ?>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </section>

          <?php if($pr->paymentRequestItems()->count() > 0): ?>
            <div class="row mt-3 pagebreak">
              <div class="col-3">
              </div>
              <div class="col-6 text-center">
                <h1 style="font-weight:800">PRF ATTACHMENTS</h1>
              </div>
              <div class="col-3">
              </div>
            </div>
            <div class="row mt-3 mb-3">
              <div class="col-1"></div>
              <div class="col-10">
              <?php $__currentLoopData = $pr->paymentRequestItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pri): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(!is_null($pri->attachments)): ?>
                  <h3>PRF No. <?php echo e($pr->code); ?>.<?php echo e($pri->code); ?>

                    <small class="no-print">
                      <a class="me-1 repd-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-replacepd" data-uuid="<?php echo e($pri->attachments()->first()?->uuid); ?>"><i class="ti ti-refresh text-danger" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Reupload"></i>
                      </a>
                      <a class="me-1 rename-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#atmt-rename" data-url="<?php echo e(route('portal.media-files.rename', $pri->attachments()->first()?->uuid)); ?>" data-filename="<?php echo e($pri->attachments()->first()?->name); ?>"><i class="ti ti-edit text-danger" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rename Filename"></i>
                      </a>
                    </small>
                  </h3>
                  <?php
                    $extension = pathinfo($pri->attachments()->first()->attachment, PATHINFO_EXTENSION);
                    $isImage = in_array($extension, ['jpeg', 'jpg', 'png', 'gif']);
                    $isDocument = in_array($extension, ['pdf', 'doc', 'docx', 'txt']);
                  ?>
                  <form action="<?php echo e(route('portal.media-files.replacepd', $pri->attachments()->first()->uuid)); ?>" method="POST" enctype="multipart/form-data" id="replacementpd-form-<?php echo e($pri->attachments()->first()->uuid); ?>" style="display:none;">
                    <?php echo csrf_field(); ?>
                    <input type="file" name="replacementFile" accept=".docx, .pdf, .png, .jpg" id="file-inputpd-<?php echo e($pri->attachments()->first()->uuid); ?>" style="display: none;" required>
                    <input type="hidden" name="modelFolder" value="Outflows">
                    <input type="hidden" name="modelClass" value="<?php echo e(class_basename($pri)); ?>">
                    <input type="hidden" name="modelCode" value="<?php echo e(encrypt($pri->code)); ?>">
                  </form>
                  <?php if($isImage): ?>
                    <div class="item">
                      <a href="<?php echo e(route('portal.media-files.retrieve', $pri->attachments()->first()->uuid)); ?>" class="imageLink">
                        <i class="ti ti-external-link icon me-1"></i>View <?php echo e($pri->attachments()->first()->name); ?>

                      </a>
                      <img class="image" src="<?php echo e(route('portal.media-files.retrieveImg', $pri->attachments()->first()->uuid)); ?>" style="display: none;" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="<?php echo e($pri->attachments()->first()->name); ?>">
                  </div>
                  <?php elseif($isDocument): ?>
                    <a href="<?php echo e(route('portal.media-files.retrieve', $pri->attachments()->first()->uuid)); ?>">
                      <i class="ti ti-external-link icon me-1"></i>View <?php echo e($pri->attachments()->first()->name); ?>

                    </a>
                  <?php endif; ?>
                  <?php if(!$loop->last): ?>
                  <hr class="mb-3 mt-1">
                  <?php endif; ?>
                <?php endif; ?>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </div>
              <div class="col-1"></div>
            </div>
          <?php endif; ?>

          <?php if($pr->mop == 'wt' && $pr->hasWtFile()): ?>
            <div class="row mt-3">
              <div class="col-3">
              </div>
              <div class="col-6 text-center">
                <h1 style="font-weight:800">BANK/WIRE TRANSFER DOCUMENT</h1>
              </div>
              <div class="col-3">
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-1"></div>
              <div class="col-10">
                <img src="<?php echo e(route('portal.media-files.retrieve', $pr->wt_uuid)); ?>">
              </div>
              <div class="col-1"></div>
            </div>
          <?php endif; ?>
          <?php if($pr->type == 'ca' && $pr->cashAdvance): ?>
            <div class="row mb-3">
              <div class="col-1"></div>
              <div class="col-10">
                <?php if($pr->cashAdvance->status != 'liquidated'): ?>
                <?php else: ?>
                <div class="card-table table-responsive">
                  <table class="table table-bordered table-vcenter" style="border-color:black;">
                    <tbody>
                      <tr>
                        <td colspan="3" class="col-12 trhead" style="background-color: #e0dcdc;"><i>If Cash Advance, Liquidation Report must be submitted to Accounting for validation.</i></td>
                      </tr>
                      <tr>
                        <td class="col-3 trline ps-2">Liquidated Amount:</td>
                        <td class="col-3 p-1">
                          <div class="input-icon">
                            <?php echo e(monefy($pr->cashAdvance?->actual_amt, getDocSymbol($pr->cashAdvance))); ?>

                          </div>
                        </td>
                        <td class="col-3 trline">
                          Liquidation Date: <br><?php echo e(date('M d, Y', strtotime($pr->cashAdvance?->validated_date))); ?>

                        </td>
                      </tr>
                      <tr>
                        <td class="col-3 trline ps-2">Validated by:</td>
                        <td class="col-3 p-1">
                          <?php echo e($pr->cashAdvance?->validated_by); ?>

                        </td>
                        <td class="col-3 trline m-0 pb-0 pt-1">
                          Variance (Short)/Over:<br>
                          <?php echo e($pr->cashAdvance?->variance_value < 0 ? '('. monefy(abs($pr->cashAdvance?->variance_value), getDocSymbol($pr->cashAdvance)).')': monefy($pr->cashAdvance?->variance_value, getDocSymbol($pr->cashAdvance))); ?>

                        </td>
                      </tr>
                      <?php if($pr->cashAdvance->variance_value < 0): ?>
                        <tr>
                          <td class="col-3 trline ps-2">Cash reimbursed:</td>
                          <td class="col-3 p-1">
                            <?php echo e(monefy(abs($pr->cashAdvance?->variance_value), getDocSymbol($pr->cashAdvance))); ?>

                          </td>
                          <td class="col-3 trline m-0 pb-0 pt-1">Reimbursed by:<br><?php echo e($pr->cashAdvance?->validated_by); ?></td>
                        </tr>
                        <?php else: ?>
                        <tr>
                          <td class="col-3 trline ps-2">Cash returned:</td>
                          <td class="col-3 p-1">
                          </td>
                          <td class="col-3 trline m-0 pb-0 pt-1">Received by:</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                  </table>
                </div>
                <?php endif; ?>
              </div>
              <div class="col-1"></div>
            </div>
          <?php endif; ?>
          <?php echo $__env->make('_partials.signatories.show-page', ['entry' => $pr], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
      </div>
    </div>
    <div class="col-md-12 col-lg-3">
    <div class="alert-container d-flex justify-content-end p-0 m-0" id="alert-con">
      <?php echo $__env->make('_partials.error-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php echo $__env->make('_partials.warning-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php echo $__env->make('_partials.danger-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php echo $__env->make('_partials.info-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
      <div class="col-md-6 col-lg-12">
        <?php if($pr->currentStatus()->name == 'Draft'): ?>
          <?php echo $__env->make('_particles.cta-draft', [
            'edit_url' => route('portal.payment-requests.edit', $cipher),
            'submit_url' => route('portal.payment-requests.submit', $cipher),
            'entity' => 'Payment Request',
            'entry' => $pr
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>
        <?php if($pr->currentStatus()->name == 'Approved'): ?>
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <label class="form-label">For PRF Closing Requirements</label>
                <?php switch($pr->mop):
                  case ('cav'): ?>
                    <?php if($pr->cashVoucher): ?>
                      <?php echo $__env->make('_partials.displays.span-check', ['log' => 'Related Cash Voucher exists'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      <?php if($pr->cashVoucher?->status != 'uploaded'): ?>
                        <?php echo $__env->make('_partials.displays.span-check', ['log' => 'Related Cash Voucher is closed'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      <?php else: ?>
                        <?php echo $__env->make('_partials.displays.span-x', ['log' => 'Related Cash Voucher is not closed'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      <?php endif; ?>
                    <?php else: ?>
                      <?php echo $__env->make('_partials.displays.span-x', ['log' => 'Related Cash Voucher does not exist'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <?php endif; ?>
                    <?php break; ?>
                  <?php case ('chv'): ?>
                    <?php if($pr->checkVoucher): ?>
                      <?php echo $__env->make('_partials.displays.span-check', ['log' => 'Related Check Voucher exists'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      <?php if($pr->checkVoucher->status != 'approved'): ?>
                        <?php echo $__env->make('_partials.displays.span-x', ['log' => 'Related Check Voucher is not closed'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      <?php else: ?>
                        <?php echo $__env->make('_partials.displays.span-check', ['log' => 'Related Check Voucher is closed'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      <?php endif; ?>
                    <?php else: ?>
                      <?php echo $__env->make('_partials.displays.span-x', ['log' => 'Related Check Voucher does not exist'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <?php endif; ?>
                    <?php break; ?>
                  <?php case ('pcv'): ?>
                    <?php if($pr->pettyCashVoucher): ?>
                      <?php echo $__env->make('_partials.displays.span-check', ['log' => 'Related Petty Cash Voucher exists'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      <?php if($pr->pettyCashVoucher?->status != 'approved'): ?>
                        <?php echo $__env->make('_partials.displays.span-x', ['log' => 'Related Petty Cash Voucher is not closed'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      <?php else: ?>
                        <?php echo $__env->make('_partials.displays.span-check', ['log' => 'Related Petty Cash Voucher is closed'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      <?php endif; ?>
                    <?php else: ?>
                      <?php echo $__env->make('_partials.displays.span-x', ['log' => 'Related Petty Cash Voucher does not exist'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <?php endif; ?>
                    <?php break; ?>
                  <?php case ('txv'): ?>
                    <?php if($pr->telexVoucher): ?>
                      <?php echo $__env->make('_partials.displays.span-check', ['log' => 'Related Telex Voucher exists'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      <?php if($pr->telexVoucher->status != 'approved'): ?>
                        <?php echo $__env->make('_partials.displays.span-x', ['log' => 'Related Telex Voucher is not closed'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      <?php else: ?>
                        <?php echo $__env->make('_partials.displays.span-check', ['log' => 'Related TelexVoucher is closed'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      <?php endif; ?>
                    <?php else: ?>
                      <?php echo $__env->make('_partials.displays.span-x', ['log' => 'Related Telex Voucher does not exist'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <?php endif; ?>
                    <?php break; ?>
                  <?php case ('wt'): ?>
                    <?php if($pr->hasWtFile()): ?>
                      <?php echo $__env->make('_partials.displays.span-check', ['log' => 'Bank/Wire Transfer file exists'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <?php else: ?>
                      <?php echo $__env->make('_partials.displays.span-x', ['log' => 'Bank/Wire Transfer file not found'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <?php endif; ?>
                    <?php break; ?>
                <?php endswitch; ?>
            </div>
          </div>
        <?php endif; ?>

        <?php if($pr->currentStatus()->name == 'Approved' && $pr->hasApprovedVoucherFile()): ?>
          <?php echo $__env->make('_partials.forms.approve-entry', [
            'url' => route('portal.payment-requests.close', $cipher)
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>
        <?php if($pr->type == 'ca'): ?>
          <?php if($pr->cash_advance_id): ?>
            <?php echo $__env->make('_particles.related-ca', [
              'side' => 'portal',
              'ca' => $pr->cashAdvance
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          <?php endif; ?>
        <?php endif; ?>
        <?php if($pr->type == 'pca'): ?>
          <?php if($pr->project_cash_advance_id): ?>
            <?php echo $__env->make('_particles.related-pca', [
              'side' => 'portal',
              'pca' => $pr->projectCashAdvance
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          <?php else: ?>
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <div class="col-12">
                  <div class="fs-3">Related PCA No.:</div>
                  <div class="fs-3">
                    <span>Entry Missing</span>
                  </div>
                </div>
              </div>
            </div>
          <?php endif; ?>
        <?php endif; ?>
        <?php switch($pr->mop):
          case ('cav'): ?>
            <?php if($pr->cashVoucher): ?>
              <?php echo $__env->make('_particles.related-voucher', [
                'entity' => 'Cash Voucher',
                'url' => route('portal.cash-vouchers.show', encrypt($pr->cashVoucher->code)),
                'voucher' => $pr->cashVoucher
              ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php else: ?>
              <?php if($pr->currentStatus()->name == 'Approved'): ?>
                <?php echo $__env->make('_partials.forms.voucher-create', [
                  'entity' => 'Cash Voucher',
                  'url' => route('portal.cash-vouchers.create'),
                  'cipher' => $cipher
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              <?php endif; ?>
            <?php endif; ?>
            <?php break; ?>
          <?php case ('chv'): ?>
            <?php if($pr->checkVoucher): ?>
              <?php echo $__env->make('_particles.related-voucher', [
                'entity' => 'Check Voucher',
                'url' => route('portal.check-vouchers.show', encrypt($pr->checkVoucher->code)),
                'voucher' => $pr->checkVoucher
              ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php else: ?>
              <?php if($pr->currentStatus()->name == 'Approved'): ?>
                <?php echo $__env->make('_partials.forms.voucher-create', [
                  'entity' => 'Check Voucher',
                  'url' => route('portal.check-vouchers.create'),
                  'cipher' => $cipher
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              <?php endif; ?>
            <?php endif; ?>
            <?php break; ?>
          <?php case ('pcv'): ?>
            <?php if($pr->pettyCashVoucher): ?>
              <?php echo $__env->make('_particles.related-voucher', [
                'entity' => 'Petty Cash Voucher',
                'url' => route('portal.petty-cash-vouchers.show', encrypt($pr->pettyCashVoucher?->code)),
                'voucher' => $pr->pettyCashVoucher
              ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php else: ?>
              <?php if($pr->currentStatus()->name == 'Approved'): ?>
                <?php echo $__env->make('_partials.forms.voucher-create', [
                  'entity' => 'Petty Cash Voucher',
                  'url' => route('portal.petty-cash-vouchers.create'),
                  'cipher' => $cipher
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              <?php endif; ?>
            <?php endif; ?>
            <?php break; ?>
          <?php case ('txv'): ?>
            <?php if($pr->telexVoucher): ?>
              <?php echo $__env->make('_particles.related-voucher', [
                'entity' => 'Telex Voucher',
                'url' => route('portal.telex-vouchers.show', encrypt($pr->telexVoucher?->code)),
                'voucher' => $pr->telexVoucher
              ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php else: ?>
              <?php if($pr->currentStatus()->name == 'Approved'): ?>
                <?php echo $__env->make('_partials.forms.voucher-create', [
                  'entity' => 'Telex Voucher',
                  'url' => route('portal.telex-vouchers.create'),
                  'cipher' => $cipher
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              <?php endif; ?>
            <?php endif; ?>
            <?php break; ?>
          <?php case ('wt'): ?>
            <?php if($pr->currentStatus()->name == 'WT File Uploaded' && $pr->hasWtFile()): ?>
              <?php echo $__env->make('_partials.forms.approve-entry', ['url' => route('portal.payment-requests.close', $cipher)], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>
            <?php break; ?>
        <?php endswitch; ?>

        <?php if($pr->mop == 'wt' && $pr->currentStatus()->name == 'Approved' && !$pr->hasWtFile()): ?>
          <?php echo $__env->make('_partials.forms.file-upload', [
            'url' => route('portal.payment-requests.uploadwt', $cipher),
            'entity' => 'Bank/Wire Transfer Document'
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

        <?php if($pr->currentStatus()->name == 'For Printing'): ?>
          <?php echo $__env->make('_partials.forms.file-upload', [
            'url' => route('portal.payment-requests.upload', $cipher),
            'entity' => 'Payment Request'
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

        <?php if($pr->currentStatus()->name == 'Uploaded PDF'): ?>
          <?php echo $__env->make('_partials.forms.approve-status', [
            'url' => route('portal.payment-requests.approve', $cipher)
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

        <?php if($pr->currentStatus()->name == 'Document Reviewed' && $pr->tax_code_id && $pr->paymentBreakdown?->ewt_status == 'pending'): ?>
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <span><strong>Tax Code:</strong> <?php echo e($pr->taxCode?->atc_entry); ?></span>
              <span><strong>EWT Amount:</strong> <?php echo e(monefy($pr->paymentBreakdown?->ewt_amt, getDocSymbol($pr->paymentBreakdown))); ?></span>
              <form action="<?php echo e(route('portal.payment-requests.release', $cipher)); ?>" method="POST" enctype="multipart/form-data" id="entityUploadForm">
                <?php echo csrf_field(); ?>
                <div class="d-flex py-1 align-items-center">
                  <div class="flex-fill">
                    <div class="form-label required">Tax Certificate File</div>
                    <input type="file" name="entity_upload_file" id="file-uploader" class="form-control" required />
                    <span>Please upload file less than 5MB.</span>
                  </div>
                </div>
                <button id="form-submit-btn" class="btn btn-primary float-end" type="submit">UPLOAD</button>
              </form>
            </div>
          </div>
        <?php endif; ?>

        <?php if($pr->currentStatus()->name == 'Closed' && auser()->type == 'deepend'): ?>
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <label class="form-label">For Doc Review Requirements</label>
              <?php if($pr->paymentBreakdown): ?>
                <?php echo $__env->make('_partials.displays.span-check', ['log' => 'PRF VAT Breakdown exists'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php if($pr->paymentBreakdown?->ewt_status == 'pending'): ?>
                  <?php echo $__env->make('_partials.displays.span-check', ['log' => 'PRF Tax Certificate is on-hand'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php else: ?>
                  <?php echo $__env->make('_partials.displays.span-x', ['log' => 'PRF Tax Certificate is pending..'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php endif; ?>
              <?php else: ?>
                <?php echo $__env->make('_partials.displays.span-x', ['log' => 'PRF VAT Breakdown does not exists'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              <?php endif; ?>
            </div>
          </div>
        <?php endif; ?>

        <?php echo $__env->make('_partials.multiple-uploads', [
          'folder' => 'Outflows',
          'model' => $pr
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('print payment-requests')): ?>
        <?php echo $__env->make('_particles.print-doc', ['tgi' => true], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>
        <?php echo $__env->make('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Payment Request'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
    </div>
  </div>
  <?php if($pr->currentStatus()->name == 'Closed'): ?>
    <?php echo $__env->make('portal.outflows.payment-requests.review', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php endif; ?>
  <?php if($pr->currentStatus()->name == 'Document Reviewed'): ?>
    <?php echo $__env->make('portal.outflows.payment-requests.review-details', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php endif; ?>
  <?php if($pr->currentStatus()->name == 'EWT File Uploaded'): ?>
  <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <script src="<?php echo e(asset('doi/js/scripts/functions/doc-loadprint.js')); ?>"></script>
  <script src="<?php echo e(asset('doi/js/scripts/functions/doc-dynamic-text.js')); ?>"></script>
  <script>
    $(document).ready(function() {
      $('#entity-replacepd').on('show.bs.modal', function(e) {
        var link = $(e.relatedTarget),
          uuid = link.data('uuid'),
          modal = $(this);

          $('#replacepd-btn').on('click', function () {
            $('#file-inputpd-' + uuid).click();
          });

          $('#file-inputpd-' + uuid).on('change', function () {
              $('#replacementpd-form-' + uuid).submit();
          });
      });
    });
  </script>

  <script>
    $(document).ready(function() {
      $('#atmt-rename').on('show.bs.modal', function(e) {
        var link = $(e.relatedTarget),
          url = link.data('url'),
          modal = $(this);

          $('#rename-file-field').val(link.data('filename'));
          $('#atmt-rename-form').attr('action', url);
      });
    });
  </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/outflows/payment-requests/show.blade.php ENDPATH**/ ?>