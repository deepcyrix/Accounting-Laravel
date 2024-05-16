<?php $__env->startSection('title', 'View Progress Billing Invoice'); ?>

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
      <div id="serviceInvoice-doc" class="doc-preview card border-0 mb-3">
        <div id="form-printable" class="card-body">
          <?php echo $__env->make('_partials.displays.org-info', ['organization' => $organization], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          <section id="doc-header">
            <div class="d-flex justify-content-between">
              <?php echo $__env->make('_partials.displays.customer-info', ['customer' => $invoice->customer], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              <div class="invoice-info px-4" style="margin-top:-6px;">
                <span class="fw-bold form-title-pbi">PROGRESS BILLING <br> INVOICE</span>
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

                <div class="mb-2">
                  <span class="me-1">Project:</span>
                  <span class="fw-semibold"><?php echo e($invoice->project?->name); ?></span>
                </div>

              </div>
            </div>
          </section>

          <section id="doc-items" class="pt-4">
            <div class="table-responsive px-2">
              <table id="doc-items-list" class="table border-top">
                <thead>
                  <tr>
                    <th class="dtheader">Item</th>
                    <th class="dtheader">Description</th>
                    <th class="dtheader text-end">PROJECT CONTRACT AMOUNT</th>
                    <th class="text-center dtheader">Percentage</th>
                    
                    <th class="text-end dtheader">Amount</th>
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
                      <td class="text-end">
                        <?php echo e(monefy($invoice->project?->amount, getDocSymbol($invoice->project))); ?>

                      </td>
                      <?php if($invi->itemBreakdowns()->count() > 0): ?>
                        <td class="text-center">
                          <div class="main-item"><?php echo e($invi->qty); ?> <?php echo e($invi->unit_type); ?></div>
                          <?php $__currentLoopData = $invi->itemBreakdowns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <div class="sub-item"><?php echo e($sb->qty); ?></div>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </td>
                      <?php else: ?>
                        <td class="text-center"><?php echo e($invi->qty); ?>%</td>
                      <?php endif; ?>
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
                      <td><?php echo e(monefy($invoice->subtotal - $invoice->discount, getDocSymbol($invoice))); ?></td>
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
                      <td>Total Amount Due for Non withholding Tax Agent:</td>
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
                    
                    
                    

                    <hr>
                    <tr>
                      <td>Paid to Date:</td>
                      <td><?php echo e(monefy($invoice->ptd ?? 0, getDocSymbol($invoice))); ?></td>
                    </tr>
                    <tr>
                      <td>Outstanding Balance:</td>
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
              <?php echo $__env->make('_particles.inflows-cta.progress-billing-draft', [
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
                        <a data-bs-toggle="modal" data-bs-target="#history-add"
                          href="#" class="btn btn-primary store-record"
                          data-ptd="<?php echo e($ptd_new); ?>">
                            <i class="ti ti-file-plus icon"></i>
                          Add Collection History
                        </a>
                      </div>
                    </form>
                  </div>
                </div>
              <?php else: ?>
                <?php echo $__env->make('_partials.forms.file-upload', [
                  'url' => route('portal.progress-billing-invoices.upload', $cipher),
                  'entity' => 'Progress Billing Invoice'
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              <?php endif; ?>
              <?php break; ?>
            <?php case ('Partially collected'): ?>
              <div class="card border-0 mb-3">
                <div class="card-body row m-1">
                  <form action="<?php echo e(route('portal.collection-histories.store', $cipher)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="d-grid gap-2">
                      <a data-bs-toggle="modal" data-bs-target="#history-add"
                        href="#" class="btn btn-primary store-record"
                        data-ptd="<?php echo e($ptd_new); ?>">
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
        <?php if($project): ?>
        <?php $__currentLoopData = $project?->invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoicex): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php $__currentLoopData = $invoicex->invoiceItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
              $sum = $item->sum('qty');
            ?>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
        <?php if(isset($sum) && $sum != 100): ?>
          <?php if($invoicex->currentStatus()->name != 'Draft'): ?>
          <div class="col-md-6 col-lg-12">
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <a href="<?php echo e(route('portal.progress-billing-invoices.createDuplicate', $cipher)); ?>" class="btn btn-primary">
                  Create Progress billing
                </a>
                <p class="text-muted form-text">
                  Create here another invoice for the next phase of the progress billing
                </p>
              </div>
            </div>
          </div>
          <?php endif; ?>
        <?php endif; ?>

        <div class="col-md-6 col-lg-12">
          <?php echo $__env->make('_partials.multiple-uploads', [
            'folder' => 'Inflows',
            'model' => $invoice
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('print progress-billing-invoices')): ?>
            <?php echo $__env->make('_particles.print-doc', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          <?php endif; ?>
          <?php echo $__env->make('_partials.displays.collection-log', ['histories' => $invoice->histories], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          <?php echo $__env->make('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Progress Billing Invoice'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('offcanvas'); ?>
<?php echo $__env->make('_partials.offcanvas.collection-form', [
  'module' => 'progress-billing-invoices'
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
  $(document).on('change','#termSelect', function(){
    var term = $(this).val();
    var project_amount = <?php echo e($invoice->project?->amount); ?>;
    var value = project_amount * term /100;

    $('#subtotal').val(value);
  });
</script>
<script>
  $(document).on('click', '.store-record', function () {
    var url = route('portal.collection-histories.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('New Collection History');

    offcanvas.attr('action', url);
    offcanvas.find('input[id=ptd]').val($(this).data('ptd'));
    offcanvas.find('input[name=_method]').val('POST');

    $(':input','#offcanvas-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/inflows/progress-billing-invoices/show.blade.php ENDPATH**/ ?>