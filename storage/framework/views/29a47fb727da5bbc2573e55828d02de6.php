<?php $__env->startSection('title', 'Sales Order Details'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/timeline.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/buttons.css')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/pages/sales-order.css')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/pages/inflows/forms.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/doc-headers.css')); ?>">
<style>
  .alert-container .alert{
    width: 100%;
  }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-md-12 col-lg-9 mb-3">
        <!-- statuses -->
        <div class="row">
          <div class="col-12 text-center px-2">
            <?php echo $__env->make('_partials.steps', ['statuses' => $statuses, 'model' => $order], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>
        </div>
        <!-- /statuses -->
        <div id="salesorder-doc" class="doc-preview card border-0 mb-3">
          <div id="form-printable" class="card-body">
            <?php echo $__env->make('_partials.displays.org-info', ['organization' => $organization], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <section id="doc-header">
              <div class="d-flex justify-content-between">
                <?php echo $__env->make('_partials.displays.customer-info', ['customer' => $order->customer], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <div class="invoice-info px-4" style="margin-top:-6px;">
                  <span class="fw-bold form-title">SALES ORDER</span>
                  <div class="mb-2">
                    <span class="me-1">ID:</span>
                    <span id="form-control-no"><strong><?php echo e($order->code); ?></strong></span>
                  </div>
                  <div class="mb-2">
                    <span class="me-1">Date Issued:</span>
                    <span class="fw-semibold"><?php echo e(date('M d, Y', strtotime($order->date))); ?></span>
                  </div>

                  <div class="mb-2">
                    <span class="me-1">Project:</span>
                    <span class="fw-semibold"><?php echo e($order->project?->name); ?></span>
                  </div>
                  <div class="mb-2">
                    <span class="me-1">Status:</span>
                    <span class="fw-semibold"><?php echo e($order->currentStatus()->name); ?></span>
                  </div>
                </div>
              </div>
            </section>

            <?php if($order->salesOrderItems()->count() > 0): ?>
            <section id="doc-items" class="pt-4">
              <div class="table-responsive px-2">
                <table id="doc-items-list" class="table border-top">
                  <thead>
                    <tr>
                      <th>Item</th>
                      <th>Description</th>
                      <th class="text-center">Qty</th>
                      <th class="text-center">Unit Price</th>
                      <th class="text-center">Amount</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $__currentLoopData = $order->salesOrderItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $soi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <?php if($soi->itemBreakdowns()->count() > 0): ?>
                      <tr>
                        <td class="fw-bold"><?php echo e($soi->item); ?></td>
                        <td>
                          <div class="main-item fw-bold"><?php echo e($soi->description); ?></div>
                          <?php $__currentLoopData = $soi->itemBreakdowns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <div class="sub-item"><?php echo e($sb->description); ?></div>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </td>
                        <td class="text-center">
                          <div class="main-item fw-bold"><?php echo e(decToWhole($soi->qty)); ?> <?php echo e($soi->unit_type); ?></div>
                          <?php $__currentLoopData = $soi->itemBreakdowns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <div class="sub-item"><?php echo e($sb->qty); ?></div>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </td>
                        <td class="text-center"><?php echo e(monefy($soi->unit_cost, getDocSymbol($soi))); ?></td>
                        <td class="text-end"><?php echo e(monefy($soi->amount, getDocSymbol($soi))); ?></td>
                      </tr>
                      <?php else: ?>
                        <tr>
                          <td class="fw-bold"><?php echo e($soi->item); ?></td>
                          <td><?php echo e($soi->description ?? '-'); ?></td>
                          <td class="text-center"><?php echo e(decToWhole($soi->qty)); ?> <?php echo e($soi->unit_type); ?></td>
                          <td class="text-center"><?php echo e(monefy($soi->unit_cost, getDocSymbol($soi))); ?></td>
                          <td class="text-end"><?php echo e(monefy($soi->amount, getDocSymbol($soi))); ?></td>
                        </tr>
                      <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </tbody>
                </table>
              </div>
            </section>
            <?php endif; ?>

            <section id="payment-info">
              <div class="d-flex justify-content-between">
                
                <div id="total-breakdown" class="ms-auto pt-4 px-2">
                  <table id="breakdowns" class="ms-auto text-end ps-5 mb-5">
                    <tbody>
                      <tr id="total-1">
                        <td>Total Amount:</td>
                        <td><?php echo e(monefy($order->amount, $order->moneyable?->symbol)); ?></span></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </section>
            <div class="row d-flex justify-content-center text-center">
              <?php echo $__env->make('_partials.signatories.show-page', ['entry' => $order], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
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
        <div class="row">
          <div class="col-md-6 col-lg-12">
            <?php switch($order->currentStatus()->name):
              case ('Draft'): ?>
                <?php echo $__env->make('_particles.inflows-cta.so-draft', [
                  'order' => $order,
                  'cipher' => $cipher,
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php break; ?>
              <?php case ('Sent to client'): ?>
                <?php if($order->hasFormFile()): ?>
                  <div class="card border-0 mb-3">
                    <div class="card-body row m-1">
                      <form action="<?php echo e(route(userside(). '.sales-orders.approve', $cipher)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="d-grid gap-2">
                          <button type="submit" id="approve-entry-btn" class="btn btn-success mb-1"><i class="ti ti-file-like icon"></i>Mark as Approved by Client</button>
                        </div>
                      </form>
                    </div>
                  </div>
                <?php else: ?>
                  <?php echo $__env->make('_partials.forms.file-upload', [
                    'url' => route(userside(). '.sales-orders.upload', $cipher),
                    'entity' => 'Sales Order',
                    'approveUrl' => route(userside(). '.sales-orders.approve', $cipher),
                  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php endif; ?>
                <?php break; ?>
              <?php case ('Approved by client'): ?>
                <?php echo $__env->make('_partials.forms.invoice-create', [
                  'url' => route(userside(). '.sales-invoices.create'),
                  'entity' => 'Sales Invoice',
                  'cipher' => $cipher
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php break; ?>
              <?php case ('With sales invoice'): ?>
                <div class="card border-0 mb-3">
                  <div class="card-body row m-1">
                    <form action="<?php echo e(route(userside(). '.sales-orders.fulfill', $cipher)); ?>" method="POST">
                      <?php echo csrf_field(); ?>
                      <div class="d-grid gap-2">
                        <button type="submit" id="fulfill-entry-btn" class="btn btn-success mb-1"><i class="ti ti-file-like icon"></i>Mark as fulfilled</button>
                      </div>
                    </form>
                  </div>
                </div>
                <?php break; ?>
              <?php default: ?>
                <?php break; ?>
            <?php endswitch; ?>
          </div>

          <?php if($order->invoice): ?>
          <div class="col-md-6 col-lg-12">
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <div class="col-12">
                  <div class="fs-3">Related Sales Invoice No.:</div>
                  <div class="fs-3"><a id="related-inv-link" href="<?php echo e(route(userside(). '.sales-invoices.show', encrypt($order->invoice->code))); ?>"><i class="ti ti-external-link me-1"></i><?php echo e($order->invoice->code); ?></a><br>
                    < <?php echo e($order->invoice?->customer?->entry ?? '-'); ?> >: <?php echo e(monefy($order->invoice->balance, getDocSymbol($order->invoice))); ?>

                  </div>
                </div>
              </div>
            </div>
          </div>
          <?php endif; ?>

          <div class="col-md-6 col-lg-12">
            <?php if($order->currentStatus()->name == 'done'): ?>
              <?php if (isset($component)) { $__componentOriginal9534a13e183cad385a2d484e61daad3d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9534a13e183cad385a2d484e61daad3d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cardBorder.done','data' => ['url' => ''.e(route(userside(). '.sales-orders.submit', encrypt($order->code))).'','message' => 'Attach File']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cardBorder.done'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['url' => ''.e(route(userside(). '.sales-orders.submit', encrypt($order->code))).'','message' => 'Attach File']); ?>
               <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9534a13e183cad385a2d484e61daad3d)): ?>
<?php $attributes = $__attributesOriginal9534a13e183cad385a2d484e61daad3d; ?>
<?php unset($__attributesOriginal9534a13e183cad385a2d484e61daad3d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9534a13e183cad385a2d484e61daad3d)): ?>
<?php $component = $__componentOriginal9534a13e183cad385a2d484e61daad3d; ?>
<?php unset($__componentOriginal9534a13e183cad385a2d484e61daad3d); ?>
<?php endif; ?>
            <?php endif; ?>

            <?php echo $__env->make('_partials.multiple-uploads', [
              'folder' => 'Inflows',
              'model' => $order
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('print sales-orders')): ?>
              <?php echo $__env->make('_particles.print-doc', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>
            <?php echo $__env->make('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Sales Order'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
  <script src="<?php echo e(asset('doi/js/scripts/functions/doc-loadprint.js')); ?>"></script>
  <script src="<?php echo e(asset('doi/js/scripts/functions/doc-dynamic-text.js')); ?>"></script>
  <?php echo $__env->make('_partials.modals.delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <script>
    $('#form-submit-btn').click(function() {
      document.getElementById('entityUploadForm').dispatchEvent(new Event('submit'));
    });
  </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/inflows/sales-orders/show.blade.php ENDPATH**/ ?>