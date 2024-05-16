<?php $__env->startSection('title', 'Project Cash Advance Details'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/timeline.css')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/pages/inflows/forms.css')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/pages/outflows.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/doc-headers.css')); ?>">
<style>
  .alert-container .alert{
    width: 100%;
  }
</style>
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
            <?php echo $__env->make('_partials.displays.activity-steps', ['steps' => $steps, 'model' => $advanceEntry], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
        </div>
        <!-- /statuses -->
        <div id="outflows-doc" class="doc-preview card border-0 mb-3">
          <div id="form-printable" class="card-body">
              <?php echo $__env->make('_partials.displays.org-info', ['organization' => $organization], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <section id="doc-title">
              <h1 class="text-center">PROJECT CASH ADVANCE FORM</h1>
              <div id="doc-id" class="text-center mb-3">
                <strong>PCALF No. <u><?php echo e($advanceEntry->code); ?></u></strong>
                </div>
            </section>

            <section id="calf-body" class="outflow-body px-5 mb-3">
              <div class="table-responsive px-2">
                <table id="tbl-info" class="table-vcenter w-100">
                      <tbody>
                    <tr class="row">
                      <td class="col-3"><label class="form-label mb-0">Project Name:</label></td>
                      <td class="col"><?php echo e($advanceEntry->project?->name); ?></td>
                        </tr>
                    <tr class="row">
                      <td class="col-3"><label class="form-label mb-0">Requested By:</label></td>
                      <td class="col"><?php echo e($advanceEntry->requestor); ?></td>
                        </tr>
                    <tr class="row">
                      <td class="col-3"><label class="form-label mb-0">Request Date:</label></td>
                      <td class="col"><?php echo e(date('M d, Y', strtotime($advanceEntry->request_date))); ?></td>
                        </tr>
                    <tr class="row">
                      <td class="col-3"><label class="form-label mb-0">Purpose of Request:</label></td>
                      <td class="col"><?php echo e($advanceEntry->purpose); ?></td>
                        </tr>
                    <tr class="row">
                      <td class="col-3"><label class="form-label mb-0">Budget Amount:</label></td>
                      <td class="col"><?php echo e(monefy($advanceEntry->budget_amt, getDocSymbol($advanceEntry))); ?></td>
                        </tr>
                        <?php if($advanceEntry->actual_amt > 0): ?>
                    <tr class="row">
                      <td class="col-3"><label class="form-label mb-0">Actual Amount:</label></td>
                      <td class="col"><?php echo e(monefy($advanceEntry->actual_amt, getDocSymbol($advanceEntry))); ?></td>
                          </tr>
                    <tr class="row">
                      <td class="col-3"><label class="form-label mb-0">(Over)/Under:</label></td>
                      <td class="col">
                              <?php if($advanceEntry->variance_value < 0): ?>
                                <span class="text-danger"><i class="ti ti-arrow-narrow-up me-1"></i>(<?php echo e(monefy(abs($advanceEntry->variance_value), getDocSymbol($advanceEntry))); ?>) For Reimbursement</span>
                              <?php elseif($advanceEntry->variance_value > 0): ?>
                                <span class="text-success"><i class="ti ti-arrow-narrow-down me-1"></i>(<?php echo e(monefy(abs($advanceEntry->variance_value), getDocSymbol($advanceEntry))); ?>) For Return</span>
                              <?php else: ?>
                                -
                              <?php endif; ?>
                            </td>
                          </tr>
                        <?php endif; ?>
                      </tbody>
                    </table>
                  </div>
            </section>

            <?php if($advanceEntry->liquidations()->count() > 0 && $advanceEntry->status != 'liquidated'): ?>
              <section id="doc-title">
                <h1 class="text-center">BUDGET BREAKDOWN</h1>
              </section>

              <section id="prf-body" class="outflow-body px-5">
            <div class="card-table table-responsive px-2">
                  <table class="table-bordered table-vcenter w-100">
                    <thead>
                      <tr>
                        <th class="p-2">ID</th>
                        <th class="p-2">Budget Item</th>
                        <th class="p-2 text-center">Budget Amount</th>
                        <th class="p-2">Purpose</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php $__empty_1 = true; $__currentLoopData = $advanceEntry->liquidations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                      <tr>
                        <td class="p-2">SD<?php echo e($lq->code); ?></td>
                        <td class="p-2"><?php echo e($lq->budget_item); ?></td>
                        <td class="p-2 text-center"><?php echo e(monefy($lq->budget_amt, getDocSymbol($lq))); ?></td>
                        <td class="p-2"><?php echo e($lq->purpose); ?></td>
                      </tr>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                      <tr><td colspan="4" class="text-center">No budget breakdown</td></tr>
                      <?php endif; ?>
                    </tbody>
                  </table>
                </div>
              </section>
            <?php endif; ?>

            <section class="outflow-body px-5 mt-3">
              <?php if($advanceEntry->actual_amt > 0): ?>
              <div id="liquidation-form">
                <div class="row mt-3">
                  <div class="col-3">
                  </div>
                  <div class="col-6 text-center">
                    <h1 style="font-weight:800">LIQUIDATION BREAKDOWN</h1>
                  </div>
                  <div class="col-3">
                  </div>
                </div>
                <div class="row mb-3">
                  <div class="col-1"></div>
                  <div class="col-10">
                    <div class="card-table table-responsive">
                      <table class="table table-bordered table-vcenter" style="border-color:black;">
                        <tbody>

                        </tbody>
                      </table>
                    </div>
                  </div>
                  <div class="col-1"></div>
                </div>
                <div class="row mb-3">
                  <div class="col-1"></div>
                  <div class="col-10">
                    <div class="card-table table-responsive">
                      <ol>
                        <?php $__currentLoopData = $advanceEntry->liquidations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li>
                          <strong>Budget Item:</strong> <?php echo e($lq->budget_item); ?><br>
                          <strong>Purpose:</strong> <?php echo e($lq->purpose); ?><br>
                          <strong>Supplier:</strong> <?php echo e($lq->supplier); ?><br>
                          <strong>Date:</strong> <?php echo e(date('d-m-Y', strtotime($lq->date))); ?><br>
                          <strong>Budget Amount:</strong> <?php echo e(monefy($lq->budget_amt, getDocSymbol($lq))); ?><br>
                          <strong>Actual Amount:</strong> <?php echo e(monefy($lq->actual_amt, getDocSymbol($lq))); ?><br>
                          <strong>(Over)/Under Budget:</strong>
                          <?php if($lq->variance_value < 0): ?>
                            <span class="text-danger"><i class="ti ti-arrow-narrow-up me-1"></i>(<?php echo e(monefy(abs($lq->variance_value), getDocSymbol($lq))); ?>)</span>
                          <?php elseif($lq->variance_value > 0): ?>
                            <span class="text-success"><i class="ti ti-arrow-narrow-down me-1"></i>(<?php echo e(monefy(abs($lq->variance_value), getDocSymbol($lq))); ?>)</span>
                          <?php else: ?>
                            -
                          <?php endif; ?>
                          <br>
                          <strong>Ref No:</strong> <?php echo e($lq->ref_no); ?><br>
                            <strong>SD ID:</strong> SD<?php echo e($lq->code); ?><br>
                        </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                      </ol>
                    </div>
                  </div>
                  <div class="col-1"></div>
                </div>
                  <?php if($advanceEntry->reimbursement || $advanceEntry->cashReturn): ?>
                  <div class="row mt-3 pagebreak">
                    <div class="col-3">
                    </div>
                    <div class="col-6 text-center">
                      <h1 style="font-weight:800">CALF VALIDATION</h1>
                    </div>
                    <div class="col-3">
                    </div>
                  </div>
                  <div class="row mt-3 mb-3">
                    <div class="col-1"></div>
                    <div class="col-10">
                      <dl class="row mt-2">
                        <?php if($advanceEntry->variance_value < 0): ?>
                          <dt class="col-sm-4 trline">Cash Reimbursed</dt>
                          <dd class="col-sm-8"><?php echo e(monefy($advanceEntry->reimbursement?->cash_reimbursed, getDocSymbol($advanceEntry->reimbursement))); ?></dd>
                          <dt class="col-sm-4 trline">Reimbursed By</dt>
                          <dd class="col-sm-8"><?php echo e($advanceEntry->reimbursement?->reimbursed_by); ?></dd>
                          <dt class="col-sm-4 trline">Reimbursed Date</dt>
                          <dd class="col-sm-8"><?php echo e(date('M d, Y', strtotime($advanceEntry->reimbursement?->reimbursed_date))); ?></dd>
                          <dt class="col-sm-4 trline">Variance</dt>
                          <dd class="col-sm-8"><?php echo e(monefy(abs($advanceEntry->reimbursement?->variance_value), getDocSymbol($advanceEntry->reimbursement))); ?></dd>
                        <?php else: ?>
                          <dt class="col-sm-4 trline">Cash Returned</dt>
                          <dd class="col-sm-8"><?php echo e(monefy($advanceEntry->cashReturn?->cash_returned, getDocSymbol($advanceEntry->cashReturn))); ?></dd>
                          <dt class="col-sm-4 trline">Received By</dt>
                          <dd class="col-sm-8"><?php echo e($advanceEntry->cashReturn->received_by); ?></dd>
                          <dt class="col-sm-4 trline">Cash Returned Date</dt>
                          <dd class="col-sm-8"><?php echo e(date('M d, Y', strtotime($advanceEntry->cashReturn->returned_date))); ?></dd>
                          <dt class="col-sm-4 trline">Variance</dt>
                          <dd class="col-sm-8"><?php echo e(monefy(abs($advanceEntry->cashReturn?->variance_value), getDocSymbol($advanceEntry->cashReturn))); ?></dd>
                        <?php endif; ?>
                      </dl>
                    </div>
                    <div class="col-1"></div>
                  </div>
                  <?php endif; ?>
                  <div class="row mt-3 pagebreak">
                    <div class="col-3">
                    </div>
                    <div class="col-6 text-center">
                      <h1 style="font-weight:800">LIQUIDATION ATTACHMENTS</h1>
                    </div>
                    <div class="col-3">
                    </div>
                  </div>
                  <div class="row mt-3 mb-3">
                    <div class="col-1"></div>
                    <div class="col-10">
                    <?php $__currentLoopData = $advanceEntry->liquidations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <?php if(!is_null($lq->attachments()->count() > 0)): ?>
                      <h3>
                        <?php echo e($advanceEntry->code); ?>.<?php echo e($advanceEntry->liquidations()->count() > 0? 'LQ'.$advanceEntry->code:''); ?>.SD<?php echo e($lq->code); ?>

                        <small class="no-print">
                          <a class="me-1 repd-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-replacepd" data-uuid="<?php echo e($lq->attachments()->first()?->uuid); ?>"><i class="ti ti-refresh text-danger" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Reupload"></i>
                          </a>
                          <a class="me-1 rename-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#atmt-rename" data-url="<?php echo e(route('portal.media-files.rename', $lq->attachments()->first()?->uuid)); ?>" data-filename="<?php echo e($lq->attachments()->first()?->name); ?>"><i class="ti ti-edit text-danger" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rename Filename"></i>
                          </a>
                        </small>
                      </h3>
                        <?php $__currentLoopData = $lq->attachments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $atmt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <?php
                            $extension = pathinfo($atmt->attachment, PATHINFO_EXTENSION);
                            $isImage = in_array($extension, ['jpeg', 'jpg', 'png', 'gif']);
                            $isDocument = in_array($extension, ['pdf', 'doc', 'docx']);
                          ?>
                          <form action="<?php echo e(route('portal.media-files.replacepd', $atmt->uuid)); ?>" method="POST" enctype="multipart/form-data" id="replacementpd-form-<?php echo e($atmt->uuid); ?>" style="display:none;">
                            <?php echo csrf_field(); ?>
                            <input type="file" name="replacementFile" accept=".docx, .pdf, .png, .jpg" id="file-inputpd-<?php echo e($atmt->uuid); ?>" style="display: none;" required>
                            <input type="hidden" name="modelFolder" value="Outflows">
                            <input type="hidden" name="modelClass" value="<?php echo e(class_basename($lq)); ?>">
                            <input type="hidden" name="modelCode" value="<?php echo e(encrypt($lq->code)); ?>">
                          </form>
                          <?php if($isImage): ?>
                            <div class="item">
                              <a href="<?php echo e(route('portal.media-files.retrieve', $atmt->uuid)); ?>" class="imageLink">
                                <i class="ti ti-external-link icon me-1"></i>View <?php echo e($atmt->name); ?>

                              </a>
                              <img class="image" src="<?php echo e(route('portal.media-files.retrieveImg', $atmt->uuid)); ?>" style="display: none;" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="<?php echo e($atmt->name); ?>">
                          </div>
                          <?php elseif($isDocument): ?>
                            <a href="<?php echo e(route('portal.media-files.retrieve', $atmt->uuid)); ?>">
                              <i class="ti ti-external-link icon me-1"></i>View <?php echo e($atmt->name); ?>

                            </a>
                          <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                      <?php endif; ?>
                      <?php if(!$loop->last): ?>
                      <hr class="mb-3 mt-1">
                      <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <div class="col-1"></div>
                  </div>
                </div>
              <?php endif; ?>
            </section>
            <?php echo $__env->make('_partials.signatories.show-page', ['entry' => $advanceEntry], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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
          <?php if($advanceEntry->status == 'draft'): ?>
            <?php echo $__env->make('_particles.outflows-cta.pca-draft', ['side' => 'portal'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          <?php endif; ?>

        <?php if($advanceEntry->liquidations()->whereNotNull('actual_amt')->count() > 0): ?>
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <label class="form-label">For CALF Closing Requirements</label>
                <?php echo $__env->make('_partials.displays.span-check', ['log' => 'Payment Request exists'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php if($advanceEntry->reimbursement || $advanceEntry->cashReturn || $advanceEntry->variance_value == 0): ?>
                  <?php echo $__env->make('_partials.displays.span-check', ['log' => 'Cash Return/Reimbursement exists'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php else: ?>
                  <?php echo $__env->make('_partials.displays.span-x', ['log' => 'Cash Return/Reimbursement does not exist'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php endif; ?>
              </div>
            </div>
          <?php endif; ?>

          <?php if($advanceEntry->status == 'liquidated' && $advanceEntry->paymentRequest && $advanceEntry->paymentRequest->status == 'Closed' && $advanceEntry->liquidations->whereNotNull('actual_amt')->count() > 0): ?>
            <?php if($advanceEntry->reimbursement || $advanceEntry->cashReturn || $advanceEntry->variance_value == 0): ?>
              <?php echo $__env->make('_partials.forms.approve-entry', [
              'url' => route('portal.project-cash-advances.approve', $cipher)
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              <?php endif; ?>
            <?php else: ?>
              <?php if($advanceEntry->status == 'uploaded'): ?>
                <div class="card border-0 mb-3">
                  <div class="card-body row m-1">
                    <label class="form-label">For Liquidation Requirements</label>
                    <?php if($advanceEntry->paymentRequest): ?>
                      <?php echo $__env->make('_partials.displays.span-check', ['log' => 'Payment Request exists'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      <?php if($advanceEntry->paymentRequest->status != 'Closed'): ?>
                        <?php echo $__env->make('_partials.displays.span-x', ['log' => 'Payment Request is not yet closed'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        <?php echo $__env->make('_particles.outflows-cta.ca-switcher', ['ca' => $advanceEntry], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      <?php else: ?>
                        <?php echo $__env->make('_partials.displays.span-check', ['log' => 'Payment Request is closed'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        <?php echo $__env->make('_particles.outflows-cta.ca-switcher', ['ca' => $advanceEntry], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      <?php endif; ?>
                    <?php else: ?>
                      <?php echo $__env->make('_partials.displays.span-x', ['log' => 'Payment Request does not exist'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <?php endif; ?>
                  </div>
                </div>
              <?php endif; ?>
            <?php endif; ?>

            <?php if($advanceEntry->payment_request_id): ?>
              <?php echo $__env->make('_particles.related-prf', [
                'side' => 'portal',
                'pr' => $advanceEntry->paymentRequest
              ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php else: ?>
              <?php if($advanceEntry->status == 'uploaded'): ?>
                <?php echo $__env->make('_partials.forms.prf-create', [
                  'side' => 'portal',
                  'entry' => $advanceEntry,
                  'model_type' => encrypt("ProjectCashAdvance")
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              <?php endif; ?>
            <?php endif; ?>

            <?php if($advanceEntry->status == 'submitted'): ?>
              <?php echo $__env->make('_partials.forms.file-upload', [
                'url' => route('portal.project-cash-advances.upload', $cipher),
                'entity' => 'Project Cash Advance'
              ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>

            <?php if($advanceEntry->liquidations()->whereNotNull('actual_amt')->count() > 0): ?>
              <?php echo $__env->make('_partials.forms.cash-end', ['ca' => $advanceEntry, 'type' => 'pca' , 'side' => 'portal'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>

            <?php if($advanceEntry->status == 'uploaded'): ?>
                <?php if($advanceEntry->paymentRequest && $advanceEntry->paymentRequest->status == 'Closed'): ?>
                  <div class="card border-0 mb-3">
                    <div class="card-body row m-1">
                      <div class="d-grid gap-2">
                        <a id="attach-liquidation-link" href="<?php echo e(route('portal.project-cash-advances.liquidize', $cipher)); ?>" class="btn btn-outline-primary mb-1"><i class="ti ti-layout-grid-add icon"></i> <span><?php echo e($advanceEntry->status == 'liquidated'? 'Edit':'Attach'); ?> Liquidation</span>
                        </a>
                      </div>
                    </div>
                  </div>
                <?php endif; ?>
            <?php endif; ?>

            <?php echo $__env->make('_partials.multiple-uploads', [
              'folder' => 'Outflows',
              'model' => $advanceEntry
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('print project-cash-advances')): ?>
              <?php echo $__env->make('_particles.print-doc', ['tgi' => true], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>
        <?php echo $__env->make('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Project Cash Advance'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
      </div>
  </div>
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

  <script>
    $('#form-submit-btn').click(function() {
      document.getElementById('entityUploadForm').dispatchEvent(new Event('submit'));
    });
  </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/outflows/project-cash-advances/show.blade.php ENDPATH**/ ?>