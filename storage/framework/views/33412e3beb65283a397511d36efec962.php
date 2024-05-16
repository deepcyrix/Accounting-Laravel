<!-- <div class="offcanvas offcanvas-end" tabindex="-1" id="history-add" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-file-plus me-1"></i><span id="form-title">Add Collection History</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
    <div class="offcanvas-body">
      <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PATCH'); ?>
        <div class="row">
          <input type="hidden" name="cipher" value="<?php echo e($cipher); ?>">
          <input type="hidden" name="inv_type" value="<?php echo e($module); ?>">
          <input type="hidden" id="balance" value="<?php echo e($invoice->total ?? 0); ?>">
          <input type="hidden" id="ptd" value="0.00">
          <div class="mb-3">
            <label class="form-label required">Date</label>
            <input type="date" id="idate" class="form-control <?php $__errorArgs = ['date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="date" value="<?php echo e(date('Y-m-d')); ?>" required>
            <?php echo $__env->make('_partials.validation', [
              'invalid' => 'enter start date'
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>
          <div class="mb-3">
            <label class="form-label required">Amount</label>
            <input class="maskedInput form-control" id="amount-entered" data-hidden-input="collectionAmt" placeholder="0.00" min="0" />
            <input type="hidden" id="collectionAmt" name="amount" required />
            <?php echo $__env->make('_partials.validation', [
              'invalid' => 'enter amount'
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>
          <div class="mb-3">
            <label class="form-label required">Collection Type</label>
            <select name="type" class="form-control" required>
              <option value="" selected disabled>Select type</option>
              <option value="cash">Cash</option>
              <option value="others">Others</option>
            </select>
            <?php echo $__env->make('_partials.validation', [
              'invalid' => 'select collection type'
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>
          <div class="mb-3">
            <label class="form-label required">Reference ID</label>
            <input type="text" class="form-control" name="reference" placeholder="Reference ID" required>
            <?php echo $__env->make('_partials.validation', [
              'invalid' => 'enter reference'
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>
          <div class="mb-3">
            <label class="form-label">Remarks</label>
            <textarea class="form-control" name="remarks" rows="2" placeholder="Remarks"></textarea>
            <?php echo $__env->make('_partials.validation', [
              'invalid' => 'write remarks..'
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>
        </div>
    </div>
    <div class="offcanvas-footer">
      <p>
        <b>Amount to Apply:</b>
        <input type="text" name="amount_paid" class="form-control" id="amount-inp" readonly>
      </p>
      <p>
        
        <b>Overpayment:</b>
        <input type="text" name="credit" id="credit-inp" class="form-control" readonly>
      </p>
      <button id="form-submit-btn" class="btn btn-primary float-end" type="submit">
        SAVE
      </button>
    </div>
  </form>
</div> -->
<style>
  .data-field{
    content: " ";
    display: flex;
    justify-content: left;
    align-items: center;
    width:282px;
    height: 36px;
    border-radius: 4px;
    border: 1px solid var(--tblr-primary);;
    position: relative;
    margin-bottom: 1em;
  }

  .data-field span{
    margin-left: 1em;
    margin-top: 0.5em;
    font-weight: normal;
  }
  .data-field-amount::before{
   content: "Amount to Apply";
   height: 20px;
   background: var(--tblr-primary);
   border-radius: 5px;
   color: white;
   position: absolute;
   top: -10px;
   left: 10px;
   padding: 0px 5px;
  }
  .data-field-credit::before{
   content: "Amount to Credit";
   height: 20px;
   background: var(--tblr-primary);
   border-radius: 5px;
   color: white;
   position: absolute;
   top: -10px;
   left: 10px;
   padding: 0px 5px;
  }
</style>
<div class="modal modal-right fade" id="history-add" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title">Add Collection History</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
        <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
          <?php echo csrf_field(); ?>
          <?php echo method_field('PATCH'); ?>
          <div class="row">
            <input type="hidden" name="cipher" value="<?php echo e($cipher); ?>">
            <input type="hidden" name="inv_type" value="<?php echo e($module); ?>">
            <input type="hidden" id="balance" value="<?php echo e($invoice->total ?? 0); ?>">
            <input type="hidden" id="ptd" value="0.00">
            <div class="mb-3">
              <label class="form-label required">Date</label>
              <input type="date" id="idate" class="form-control <?php $__errorArgs = ['date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="date" value="<?php echo e(date('Y-m-d')); ?>" required>
              <?php echo $__env->make('_partials.validation', [
                'invalid' => 'enter start date'
              ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <div class="mb-3">
              <label class="form-label required">Amount</label>
              <input class="maskedInput form-control" id="amount-entered" data-hidden-input="collectionAmt" placeholder="0.00" min="0" />
              <input type="hidden" id="collectionAmt" name="amount" required />
              <?php echo $__env->make('_partials.validation', [
                'invalid' => 'enter amount'
              ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <div class="mb-3">
              <label class="form-label required">Collection Type</label>
              <select name="type" class="form-control" required>
                <option value="" selected disabled>Select type</option>
                <option value="cash">Cash</option>
                <option value="others">Others</option>
              </select>
              <?php echo $__env->make('_partials.validation', [
                'invalid' => 'select collection type'
              ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <div class="mb-3">
              <label class="form-label required">Reference ID</label>
              <input type="text" class="form-control" name="reference" placeholder="Reference ID" required>
              <?php echo $__env->make('_partials.validation', [
                'invalid' => 'enter reference'
              ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <div class="mb-3">
              <label class="form-label">Remarks</label>
              <textarea class="form-control" name="remarks" rows="2" placeholder="Remarks"></textarea>
              <?php echo $__env->make('_partials.validation', [
                'invalid' => 'write remarks..'
              ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <div class="d-flex flex-column">
            <input type="hidden" name="amount_paid" class="form-control" id="amount-inp" readonly>
            <div class="data-field data-field-amount me-2">
              <span id="amount-inp-dis" class="maskedInput"></span>
            </div>
            <input type="hidden" name="credit" id="credit-inp" class="form-control" readonly>
            <div class="data-field data-field-credit">
              <span id="credit-inp-dis"></span>
            </div>
          </div>
          <!-- <p>
            
            <b>Overpayment:</b>
            <input type="text" name="credit" id="credit-inp" class="form-control" readonly>
          </p> -->
          <button class="btn ms-auto" data-bs-dismiss="modal" aria-label="Close">
            Cancel
          </button>
          <button id="form-submit-btn" class="btn btn-primary me-auto" type="submit">
            Save
          </button>
        </div>
        </form>
      </div>
    </div>
</div>


<?php $__env->startPush('scripts'); ?>
<script>
  function convertToFloat(value) {
    // Replace commas with an empty string and parse as a float
    return parseFloat(value.replace(/,/g, ''));
  }
  function formatNumber(value) {
    var parts = value.toString().split('.');
    parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    return parts.join('.');
  }
    
  $(document).ready(function() {
    
    $('#amount-entered').on('input', function() {
      var enteredValue = convertToFloat($(this).val());
      var maskedNumberValue = $(this).val();

      
      var balanceLeft = parseFloat($('#balance').val());
      var ptd = parseFloat($('#ptd').val());
      var overall = enteredValue + ptd;

      var amount = enteredValue;
      var credit = 0; // Initialize credit to zero

      // Check if enteredValue exceeds balanceLeft
      if (overall > balanceLeft) {
          amount = balanceLeft - ptd;
          credit = overall - balanceLeft; // Calculate credit if the entered value exceeds the balance
      }
      if (maskedNumberValue !== '') {
        var inputValue = maskedNumberValue.replace(/[^\d.]/g, '');
        var formattedValue = formatNumber(inputValue);
        var formattedCredit = formatNumber(credit.toFixed(2))

        $("#amount-inp-dis").text(formattedValue)
        $('#credit-inp-dis').text(formattedCredit)
      }

      if(isNaN(amount)){
        amount = 0.00;
      }

      $('#amount-inp').val(amount);
      
      $('#credit-inp').val(credit.toFixed(2));
      
    });
  });
</script>
<script>

</script>
<?php $__env->stopPush(); ?>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/offcanvas/collection-form.blade.php ENDPATH**/ ?>