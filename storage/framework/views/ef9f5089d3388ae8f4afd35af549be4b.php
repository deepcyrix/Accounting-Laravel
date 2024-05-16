<?php $__env->startSection('title', 'View Sales Invoice'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/timeline.css')); ?>">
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
          <?php echo $__env->make('_partials.steps', ['statuses' => $statuses, 'model' => $invoice], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
      </div>
      <!-- /statuses -->
      <div id="salesinvoice-doc" class="doc-preview card border-0 mb-3">
        <div id="form-printable" class="card-body">
          <?php echo $__env->make('_partials.displays.org-info', ['organization' => $organization], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          <section id="doc-header">
            <div class="d-flex justify-content-between">
              <?php echo $__env->make('_partials.displays.customer-info', ['customer' => $invoice->customer], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              <div class="invoice-info px-4" style="margin-top:-6px;">
                <span class="fw-bold form-title">SALES INVOICE</span>
                <div class="mb-2">
                  <span class="me-1">ID:</span>
                  <span id="form-control-no"><strong><?php echo e($invoice->code); ?></strong></span>
                </div>
                <div class="mb-2">
                  <span class="me-1">Date Issued:</span>
                  <span class="fw-semibold"><?php echo e(date('M d, Y', strtotime($invoice->inv_date))); ?></span>
                </div>
                <div class="mb-2">
                  <span class="me-1">Date Due:</span>
                  <span class="fw-semibold"><?php echo e(date('M d, Y', strtotime($invoice->due_date))); ?></span>
                </div>

                <?php if($invoice->project): ?>
                <div class="mb-2">
                  <span class="me-1">Project:</span>
                  <span class="fw-semibold"><?php echo e($invoice->project?->name); ?></span>
                </div>
                <?php endif; ?>

              </div>
            </div>
          </section>

          <section id="doc-items" class="pt-4">
            <div class="table-responsive px-2">
              <table id="doc-items-list" class="table border-top">
                <thead>
                  <tr>
                    <th>Item</th>
                    <th>Description</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Unit Price</th>
                    <th class="text-end">Amount</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $__currentLoopData = $invoice->invoiceItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                      <td><?php echo e($invi->item); ?></td>
                      <?php if($invi->itemBreakdowns()->count() > 0): ?>
                        <td>
                          <div class="main-item fw-bold"><?php echo e($invi->description); ?></div>
                          <?php $__currentLoopData = $invi->itemBreakdowns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <div class="sub-item"><?php echo e($sb->description); ?></div>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </td>
                      <?php else: ?>
                        <td><?php echo e($invi->description); ?></td>
                      <?php endif; ?>
                      <?php if($invi->itemBreakdowns()->count() > 0): ?>
                        <td class="text-center">
                          <div class="main-item"><?php echo e(remDec($invi->qty)); ?></div>
                          <?php $__currentLoopData = $invi->itemBreakdowns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <div class="sub-item"><?php echo e($sb->qty); ?></div>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </td>
                      <?php else: ?>
                        <td class="text-center"><?php echo e(remDec($invi->qty)); ?></td>
                      <?php endif; ?>
                      <td class="text-end"><?php echo e(monefy($invi->unit_cost, getDocSymbol($invi))); ?></td>
                      <td class="text-end"><?php echo e(monefy($invi->subtotal, getDocSymbol($invi))); ?></td>
                    </tr>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
              </table>
            </div>
          </section>

          <section id="payment-info">
            <div class="d-flex justify-content-between">
              <div id="doc-notes" class="mt-5 ps-3 pe-4">
                <p>
                  <?php echo $__env->make('_partials.forms.fields.sanitized-tags', ['content' => $invoice->public_notes], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </p>
              </div>

              <div id="total-breakdown" class="ms-auto pt-4 px-2">
                <table id="breakdowns" class="table text-end ps-5 mb-5">
                  <tbody>
                    <tr>
                      <td>Subtotal Amount:</td>
                      <td><?php echo e(monefy($invoice->subtotal, getDocSymbol($invoice))); ?></td>
                    </tr>
                    <?php if($invoice->firstDiscount): ?>
                    <tr>
                      <td>Discount<?php echo e($invoice->firstDiscount->type == 'percent'? '('. numReport($invoice->firstDiscount->amount) .'%):':':'); ?></td>
                      <td class="text-red">-<?php echo e(monefy($invoice->discount, getDocSymbol($invoice))); ?></td>
                    </tr>
                    <tr>
                      <td><span class="w-px-100">Discounted Subtotal Amount:</span></td>
                      <td><?php echo e(monefy( $invoice->subtotal - $invoice->discount, getDocSymbol($invoice))); ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                      <td>VAT Sales:</td>
                      <td><?php echo e(monefy($invoice->vatable, getDocSymbol($invoice))); ?></td>
                    </tr>
                    <tr>
                      <td>VAT Zero-Rated:</td>
                      <td><?php echo e(monefy($invoice->vatz, getDocSymbol($invoice))); ?></td>
                    </tr>
                    <tr>
                      <td>VAT Exempt:</td>
                      <td><?php echo e(monefy($invoice->vatx, getDocSymbol($invoice))); ?></td>
                    </tr>
                    <tr>
                      <td>Subtotal Sales:</td>
                      <td><?php echo e(monefy($invoice->subtotal_sales, getDocSymbol($invoice))); ?></td>
                    </tr>
                    <tr>
                      <td>VAT:</td>
                      <td><?php echo e(monefy($invoice->vat, getDocSymbol($invoice))); ?></td>
                    </tr>
                    <tr id="total-1">
                      <td>Total Amount Due for Non withholding <br />Tax Agent:</td>
                      <td><?php echo e(monefy($invoice->total, getDocSymbol($invoice))); ?></td>
                    </tr>
                    <tr>
                      <?php if($invoice->tax_code_id): ?>
                      <td id="less-withholding-title">Less: Withholding Tax, If Withholding Agent (ATC Code: <strong><?php echo e($invoice->taxCode->atc_entry); ?>):</td>
                      <?php endif; ?>
                      <td><?php if($invoice->tax_code_id): ?><?php echo e(monefy($invoice->ewt, getDocSymbol($invoice))); ?><?php endif; ?></td>
                    </tr>
                    <?php if($invoice->tax_code_id): ?>
                    <tr id="total-2">
                      <td>Total Amount Due For Withholding Tax Agent:</td>
                      <td><?php echo e(monefy($invoice->total_lewt, getDocSymbol($invoice))); ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr><td class="pt-5"></td></tr>
                    <tr>
                        <td>Paid to Date:</td>
                      <td><?php echo e(monefy($invoice->ptd ?? 0, getDocSymbol($invoice))); ?></td>
                    </tr>
                    <tr>
                      <td>Balance:</td>
                      <td><?php echo e(monefy($invoice->balance ?? 0, getDocSymbol($invoice))); ?></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </section>
          <div class="row d-flex justify-content-center text-center">
            <?php echo $__env->make('_partials.signatories.show-page', ['entry' => $invoice], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>
        </div>
      </div>
      <?php echo $__env->make('_partials.displays.private-notes', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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
          <?php
            $ptd_new = $invoice->histories->sum('pivot.amount');
          ?>
          <?php switch($invoice->currentStatus()->name):
            case ('Draft'): ?>
              <?php echo $__env->make('_particles.inflows-cta.sales-draft', [
                'invoice' => $invoice,
                'cipher' => $cipher,
              ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              <?php break; ?>
            <?php case ('Sent to client'): ?>
              <?php if($invoice->hasFormFile()): ?>
                <div class="card border-0 mb-3">
                  <div class="card-body row m-1">
                    <form action="<?php echo e(route('portal.collection-histories.store', $cipher)); ?>" method="POST">
                      <?php echo csrf_field(); ?>
                      <div class="d-grid gap-2">
                        <!-- <a data-bs-toggle="offcanvas" href="#history-add" role="button" aria-controls="offcanvasEnd"
                          href="#" class="btn btn-primary store-record"
                          data-ptd="<?php echo e($ptd_new); ?>">
                            <i class="ti ti-file-plus icon"></i>
                          Add Collection History
                        </a> -->
                        <a href="#history-add" data-ptd="<?php echo e($ptd_new); ?>" class="btn btn-primary store-record" data-bs-toggle="modal" data-bs-target="#history-add">
                          <i class="ti ti-file-plus icon"></i>
                          Add Collection History
                        </a>
                      </div>
                    </form>
                  </div>
                </div>
              <?php else: ?>
                <?php echo $__env->make('_partials.forms.file-upload', [
                  'url' => route('portal.sales-invoices.upload', $cipher),
                  'entity' => 'Sales Invoice'
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              <?php endif; ?>
              <?php break; ?>
            <?php case ('Partially collected'): ?>
              <div class="card border-0 mb-3">
                <div class="card-body row m-1">
                  <form action="<?php echo e(route('portal.collection-histories.store', $cipher)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="d-grid gap-2">
                      <!-- <a data-bs-toggle="offcanvas" href="#history-add" role="button" aria-controls="offcanvasEnd"
                        href="#" class="btn btn-primary store-record"
                        data-ptd="<?php echo e($ptd_new); ?>">
                          <i class="ti ti-file-plus icon"></i>
                        Add Collection History
                      </a> -->
                      <a href="#history-add" data-ptd="<?php echo e($ptd_new); ?>" class="btn btn-primary store-record" data-bs-toggle="modal" data-bs-target="#history-add">
                        <i class="ti ti-file-plus icon"></i>
                        Add Collection History
                      </a>
                    </div>
                  </form>
                </div>
              </div>
              <?php break; ?>
            <?php case ('Fully collected'): ?>
              <?php if($invoice->tax_code_id): ?>
                <?php echo $__env->make('_partials.forms.file-upload', [
                    'url' => route('portal.sales-invoices.uploadCert', $cipher),
                    'entity' => 'Tax Certificate'
                  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              <?php else: ?>
              <?php endif; ?>
              <?php break; ?>
            <?php default: ?>
            <?php break; ?>
          <?php endswitch; ?>
        </div>

        
        <?php if($invoice->sales_order_id): ?>
        <div class="col-md-6 col-lg-12">
          <?php echo $__env->make('_particles.related-order', [
            'url' => route('portal.sales-orders.show', encrypt($invoice->salesOrder->code)),
            'order' => $invoice->salesOrder
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
        <?php endif; ?>

        <div class="col-md-6 col-lg-12">
        <?php echo $__env->make('_partials.multiple-uploads', [
          'folder' => 'Inflows',
          'model' => $invoice
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('print sales-invoices')): ?>
          <?php echo $__env->make('_particles.print-doc', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>
        <?php echo $__env->make('_partials.displays.collection-log', ['histories' => $invoice->histories], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Sales Invoice'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
    </div>
  </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('offcanvas'); ?>
<?php echo $__env->make('_partials.offcanvas.collection-form', [
  'module' => 'sales-invoices'
], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.amount-masking-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<script src="<?php echo e(asset('doi/js/scripts/functions/doc-loadprint.js')); ?>"></script>
<script src="<?php echo e(asset('doi/js/scripts/functions/doc-dynamic-text.js')); ?>"></script>
<script>
  $(document).on('click', '.store-record', function () {
    var url = route('portal.collection-histories.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('New Collection History');

    offcanvas.attr('action', url);
    offcanvas.find('input[id=ptd]').val($(this).data('ptd'));
    offcanvas.find('input[name=_method]').val('POST');``

    $(':input','#offcanvas-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/inflows/sales-invoices/show.blade.php ENDPATH**/ ?>