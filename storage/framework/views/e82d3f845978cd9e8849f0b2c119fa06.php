<?php $__env->startSection('title', $organization->name. ' Aging Report'); ?>

<?php $__env->startSection('page-styles'); ?>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/forms/repeater.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/buttons.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/doc-headers.css')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/pages/inflows/forms.css')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/pages/outflows.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/tabs.css')); ?>">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/forms/date-range-picker.css')); ?>" />
<style>
  .alert-container .alert{
    width: 448px;
  }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header-actions'); ?>
<div class="d-flex col-auto ms-auto align-items-center">
  <div class="ps-2 d-flex align-items-center">
    <form action="<?php echo e(route(userside(). '.aging-reports.statement')); ?>" method="GET">
      <div class="row p-0">
        <div class="col">
         <select name="customer" id="" class="form-select calfselect">
            <option selected disabled>-- Select Customer --</option>
            <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($customer->id); ?>" <?php echo e(session()->get('customer') == $customer->id ? 'selected' : ''); ?>><?php echo e($customer?->entry); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
        <div class="col">
          <input type="text" name="datesx" class="form-control pull-right" value="" />
        </div>
        <div class="col-auto px-0 m-0">
          <button type="submit" class="btn btn-outline-info">
            <i class="ti ti-report icon"></i> Generate
          </button>
        </div>
      </div>
    </form>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
<div class="alert-container d-flex justify-content-end p-0" id="alert-con">
  <?php echo $__env->make('_partials.error-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php echo $__env->make('_partials.warning-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php echo $__env->make('_partials.danger-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php echo $__env->make('_partials.info-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</div>
  <div class="aging-report-tabs">
    <ul class="nav nav-tabs-primary tabs-line mb-3">
      <li class="nav-item ">
        <a href="<?php echo e(route(userside(). '.aging-reports.detailedReport')); ?>" class="nav-link nav-link-title">
          Detailed
        </a>
      </li>
      <li class="nav-item">
        <a href="<?php echo e(route(userside(). '.aging-reports.perCustomer')); ?>" class="nav-link nav-link-title">
          Per Customer
        </a>
      </li>
      <li class="nav-item">
        <a href="<?php echo e(route(userside(). '.aging-reports.statement')); ?>" class="nav-link nav-link-title active">
          Statement of Account
        </a>
      </li>
    </ul>
  </div>

  <h3 class="fw-normal mb-2">Statement of Account Aging Report</h3>
  <?php if(!request()->customer): ?>
  <div class="default-state">
    <div class="empty">
      <div class="mb-4">
        <img src="<?php echo e(asset('doi/assets/illustrations/No data-amico.svg')); ?>" height="128" alt="">
      </div>
      <p class="empty-title text-muted fs-3">Search Customer..</p>
      <p class="empty-subtitle text-muted">
        Select a customer to generate report
      </p>
    </div>
  </div>
  <?php endif; ?>
  <div class="row">
    <div class="col-md-12 col-lg-9 mb-3">
      <?php if(isset($person)): ?>
        <div id="salesinvoice-doc" class="doc-preview card border-1 mb-3">
          <div id="form-printable" class="card-body">
            <?php echo $__env->make('_partials.displays.org-info', ['organization' => $organization], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <section id="invoice-header">
              <div class="d-flex justify-content-between">
                <div class="invoice-to px-4">
                  
                  <p id="customer-name" class="fw-bold fs-3 mb-1"><?php echo e($person?->entry); ?></p>
                  <?php if($person->activeAddress()): ?>
                  <div class="mb-1">
                    <span class="me-1">Address:</span>
                    <span id="customer-address1"  class="fw-semibold">
                      
                        <?php echo $person->activeAddress()->entry; ?>

                      
                    </span>
                    
                  </div>
                  <?php endif; ?>
                  <?php if($person->tin): ?>
                  <div class="mb-1">
                     <span class="me-1">TIN:</span>
                     <span id="customer-tin"><?php echo e($person->tin); ?></span>
                  </div>
                  <?php endif; ?>
                  <?php if($person->email): ?>
                  <div class="mb-1">
                     <span class="me-1">Email:</span>
                     <span id="customer-email"><?php echo e($person->email); ?></span>
                  </div>
                  <?php endif; ?>
                  <?php if($person->contact_num): ?>
                  <div class="mb-1">
                     <span class="me-1">Contact:</span>
                     <span id="customer-contact"><?php echo e($person->contact_num); ?></span>
                  </div>
                  <?php endif; ?>
                </div>
                <div class="invoice-info px-4" style="margin-top:-6px;">                  <p id="form-control-no" class="subtitle fw-bold mb-2"><?php echo e($statement?->code); ?></p>
                  <div class="mb-2">
                    <span class="me-1">Date Issued:</span>
                    <span class="fw-semibold">
                      <?php echo e(\Carbon\Carbon::now()->format('M d, Y')); ?>

                    </span>
                  </div>
                  <div class="mb-2">
                    <span class="me-1">Billing Period:</span>
                    <span class="fw-semibold">
                      <?php echo e($startdate->format('M d, Y')); ?> - <?php echo e($enddate->format('M d, Y')); ?>

                    </span>
                  </div>
                </div>
              </div>
            </section>

            <section id="doc-items">
              <h1 class="text-center fw-bold mt-3 mb-0">STATEMENT OF ACCOUNT</h1>
              <hr class="mt-1" />
              <div class="table-responsive px-2">
                <table id="doc-items-list" class="table border-top">
                  <thead>
                    <tr>
                      <th>INV ID</th>
                      <th>Invoice Date</th>
                      <th>Due Date</th>
                      <th class="text-end">Invoice Amount</th>
                      <th class="text-end">Payment Received</th>
                      <th class="text-end">Outstanding</th>
                      <th class="text-center">Days Overdue</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $__currentLoopData = $person->invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <?php $__currentLoopData = $invoice->invoiceItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <tr>
                        <td><?php echo e($invoice->code); ?></td>
                        <td><?php echo e(date('M d, Y', strtotime($invoice->inv_date))); ?></td>
                        <td><?php echo e(date('M d, Y', strtotime($invoice->due_date))); ?></td>
                        <td class="text-end">
                          
                          <?php echo e(numReport($invoice->total)); ?>

                        </td>
                        <td class="text-end"><?php echo e(numReport($invoice->ptd)); ?></td>
                        <td class="text-end"><?php echo e(numReport($invoice->balance)); ?></td>
                        <td class="text-center">
                          <?php echo e(isPastDue($invoice->due_date, request()->reportDate?? date('Y-m-d')) ? daysPastDue($invoice->due_date, request()->reportDate?? date('Y-m-d')) : 0); ?>

                        </td>
                      </tr>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </tbody>
                  <tfooter>
                    <tr id="total-1">
                      <td class="text-end py-2" colspan="3">TOTAL</td>
                      <td class="text-end py-2">
                        
                        <?php echo e(numReport($person->invoices->sum('total'))); ?>

                      </td>
                      <td class="text-end py-2">
                        <?php echo e(numReport($person->invoices->sum('ptd'))); ?>

                      </td>
                      <td class="text-end py-2">
                        <?php echo e(numReport($person->invoices->sum('balance'))); ?>

                      </td>
                      <td></td>
                    </tr>
                  </tfooter>
                </table>
              </div>
            </section>

            <section id="payment-info" class="pt-4">
              <div class="row py-sm-3 px-3">
                <div class="col-md-7 col-print-7 mb-md-0 mb-1">
                  <div class="mb-3 pe-4">
                    
                  </div>
                </div>
                <div class="col-md-5 col-print-5 d-flex justify-content-end">
                  <table id="breakdowns" class="table text-end ps-5 mb-5">
                    <tbody>
                      <tr class="bg-muted-lt"><td class="text-center subheader fs-5" colspan="2">Billing Summary:</td></tr>
                      <tr>
                        <td>Invoice Amount:</td>
                        <td><?php echo e(numReport($person->invoices->sum('total'))); ?></td>
                      </tr>
                      <tr>
                        <td>Payment Received:</td>
                        <td><?php echo e(numReport($person->invoices->sum('ptd'))); ?></td>
                      </tr>
                      <tr id="total-1">
                        <td>Outstanding:</td>
                        <td><?php echo e(numReport($person->invoices->sum('balance'))); ?></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </section>
          </div>
        </div>
      <?php endif; ?>
    </div>
    <div class="col-md-12 col-lg-3">
<div class="alert-container d-flex justify-content-end p-0 m-0" id="alert-con">
    <?php echo $__env->make('_partials.error-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_partials.warning-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_partials.danger-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_partials.info-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
      <?php if(isset($person)): ?>
        <?php echo $__env->make('_particles.print-doc', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<script src="<?php echo e(asset('doi/js/scripts/functions/doc-loadprint.js')); ?>"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?php echo e(asset('doi/js/vendors/jquery.repeater.min.js')); ?>"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script type="text/javascript" src="<?php echo e(asset('doi/js/scripts/forms/date-range-picker.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<script type="text/javascript">
  $(".calfselect").select2({
    dropdownAutoWidth: true,
    width: '100%'
  });
</script>
<script>
  momentStart = moment('<?php echo e($startdate); ?>').format('MM/DD/YYYY hh:mm:ss');
  momentEnd = moment('<?php echo e($enddate); ?>').format('MM/DD/YYYY hh:mm:ss');
  $('input[name="datesx"]').daterangepicker({
    startDate: moment(momentStart, "MM/DD/YYYY hh:mm:ss"),
    endDate: moment(momentEnd, "MM/DD/YYYY hh:mm:ss")
  });
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('_layouts.'.userside(), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/reports/aging-report/statement/index.blade.php ENDPATH**/ ?>