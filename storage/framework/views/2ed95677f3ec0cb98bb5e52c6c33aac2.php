<?php $__env->startSection('title', 'New Acknowledgement Receipt'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/interface/plugins/sweetalert2.min.css')); ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/doc-headers.css')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/pages/inflows/forms.css')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/pages/outflows.css')); ?>">
<style>
  /* Chrome, Safari, Edge, Opera */
  input::-webkit-outer-spin-button,
  input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }
  /* Firefox */
  input[type=number] {
    -moz-appearance: textfield;
  }
  #doc-title h1 {
    font-weight: 800;
  }
  #ack-footer {
    border-top: 2px dotted grey;
    color: grey;
  }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <form class="needs-validation source-item py-sm-1" novalidate id="ar-form" action="<?php echo e(route('deep.acknowledgement-receipts.store')); ?>" method="POST" enctype="multipart/form-data">
          <?php echo csrf_field(); ?>
        <div class="card" id="form-printable">
          <div class="card-body px-4">
            <?php echo $__env->make('_partials.displays.org-info', ['organization' => $organization], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              <p align="center" style="margin:0 50px; ">&nbsp;</p>
              <section id="doc-title">
                <h1 class="text-center">ACKNOWLEDGEMENT RECEIPT</h1>
                <div id="doc-id" class="text-center mb-3">
                  <strong>AR No.
                    <span class="text-muted fs-4"><<<span> Auto <span>>></span>
                  </strong>
                </div>
              </section>
              <p align="center" style="margin:0 50px; ">&nbsp;</p>
              <p align="left" style="margin:0 50px; ">Received from <input type="text" name="received_from" placeholder="received from" class="form-control form-control-sm d-inline" style="width: 40%" required><?php echo $__env->make('_partials.validation', ['invalid' => 'enter where you received from',], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              the total amount of <span><input type="number" step="0.01" min="0" name="amount" data-bind='value: amount' placeholder="amount" class="form-control form-control-sm d-inline" style="width: 33%" required><?php echo $__env->make('_partials.validation', ['invalid' => 'enter amount'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></span> ( <span><select class="form-control form-control-sm d-inline" name="bank_id" style="width: 38%" required>
                <option selected value="" disabled>Select Bank...</option>
                <?php $__currentLoopData = $banks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bank): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <option value="<?php echo e($bank->id); ?>"><?php echo e($bank->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select><?php echo $__env->make('_partials.validation', ['invalid' => 'select your bank'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></span> <span><input type="text" name="branch" placeholder="bank branch" class="form-control form-control-sm d-inline" style="width: 32%" required><?php echo $__env->make('_partials.validation', ['invalid' => 'enter bank branch'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></span> <span># <input type="text" name="reference" placeholder="reference number" class="form-control form-control-sm d-inline" style="width: 25%" required><?php echo $__env->make('_partials.validation', ['invalid' => 'enter reference#'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></span>) received on <span><input type="date" name="received_date" value="<?php echo e(date('Y-m-d')); ?>" class="form-control form-control-sm d-inline" style="width: 15%" required><?php echo $__env->make('_partials.validation', ['invalid' => 'enter the date received on'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></span>representing the payment of: </p>
              <p align="left" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
              <p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:75px"> <input type="text" name="terms" placeholder="Write terms.." class="form-control form-control-sm d-inline" style="width: 80%" required> <?php echo $__env->make('_partials.validation', ['invalid' => 'enter term'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></p>
              <p align="left" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
              <p align="left" style="margin:0 50px; ">for <input type="text" name="purpose" placeholder="Write purpose.." class="form-control form-control-sm d-inline" style="width: 80%" required> <?php echo $__env->make('_partials.validation', ['invalid' => 'enter your purpose'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></p>
              <p align="left" style="margin:0 50px; ">&nbsp;</p>
              <p align="left" style="margin:0 50px; ">&nbsp;</p>
              <p align="left" style="margin:0 50px; ">Received by:</p>
              <p align="left" style="margin:0 50px; ">&nbsp;</p>
              <p align="left" style="margin:0 50px; ">_______________________</p>
              <p align="left" style="margin:0 50px; ">
                <input type="text" name="receiver" placeholder="receiver" class="form-control form-control-sm d-inline" style="width: 25%" required>
                <?php echo $__env->make('_partials.validation', ['invalid' => 'enter the receiver'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              </p>
              <p align="left" style="margin:0 50px; ">
                <input type="text" name="receiver_position" placeholder="position" class="form-control form-control-sm d-inline" style="width: 25%" required>
                <?php echo $__env->make('_partials.validation', ['invalid' => 'enter position'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              </p>
              <p align="left" style="margin:0 50px; ">&nbsp;</p>
              <p align="left" style="margin:20px 50px; ">Date Received: <input type="date" name="received_date" value="<?php echo e(date('Y-m-d')); ?>" class="form-control form-control-sm d-inline" style="width: 15%" required><?php echo $__env->make('_partials.validation', ['invalid' => 'enter the date received'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></p>
              <font face="Bookman Old Style" size="2">
                <p align="left" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
                <p align="left" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
              </font>
              <section id="ack-footer">
                <p class="pt-2"> Note: This Acknowledgement Receipt can be used as proof of payment. This document is not valid for claim of Input Taxes.</p>
              </section>
          </div>
          <div class="row d-flex justify-content-center text-center px-3">
            <?php echo $__env->make('_partials.signatories.create-page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>
        </div>
        </form>
      </div>

      <div class="col-lg-3">
        <?php echo $__env->make('_partials.form-group-buttons', ['hasKnockout' => true, 'removeDraft' => false, 'submitText' => 'Save'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="//cdnjs.cloudflare.com/ajax/libs/numeral.js/2.0.6/numeral.min.js"></script>
  <script src="<?php echo e(asset('doi/js/vendors/jquery.repeater.min.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.jshelpers.strings', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.signatories.create-page-js', [
  'module' => 'acknowledgement-receipts'
], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<script type="text/javascript">
var AckModel = function() {
    var self = this;
    self.amount = ko.observable();
    self.submitForm = function() {
      if(self.amount() > 0){
        document.getElementById('ar-form').dispatchEvent(new Event('submit'));
      } else {
var errorToast = `
      <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" style="width:448px">
            <div class="d-flex">
            <div class="me-1">
                <i class="ti ti-alert-circle icon"></i>
            </div>
            <div id="error-msg" class="error-msg">
              Invalid amount should be greater than zero.
            </div>
            </div>
            <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
      `;
     $('#alert-con').append(errorToast);       }
    }

    self.resetForm = function(){
          toastr.success('Form Reset!', 'Success!', { "progressBar": true });
      document.getElementById('ar-form').reset();
    }
};

ko.applyBindings(new AckModel());
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.deep', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/inflows/acknowledgement-receipts/create.blade.php ENDPATH**/ ?>