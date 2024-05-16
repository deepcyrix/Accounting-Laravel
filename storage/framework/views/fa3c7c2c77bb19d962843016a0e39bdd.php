<div class="col-12">
  <div class="row d-flex justify-content-center">
    <div class="col-auto mb-4">
      <div class="card border-0">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="subheader me-4">Current Overall Cash in Bank Balance</div>
          </div>
          <div class="text-center">
            <span class="h2 mb-0 me-2">
              <?php echo e(monefy($balances, getCurrencySymbol())); ?> <span class="text-muted fs-4"><?php echo e(auser()->organization->currency?->iso_code ?? 'PHP'); ?></span>
            </span>
          </div>
        </div>
      </div>
    </div>

    <div class="col-auto mb-3">
      <div class="card border-0">
        <div class="card-body">
          <div class="subheader text-center">Total Bank Accounts</div>
          <div class="text-center">
            <div class="h2 mb-0 me-2"><?php echo e($bankAccounts_cnt); ?></div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-auto mb-3">
      <div class="card border-0">
        <div class="card-body">
          <div class="subheader text-center">With Pending Bank Update</div>
          <div class="text-center">
            <div class="h2 mb-0 me-2"><?php echo e($withoutConfirmed); ?></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/widgets/cash_position_widgets.blade.php ENDPATH**/ ?>