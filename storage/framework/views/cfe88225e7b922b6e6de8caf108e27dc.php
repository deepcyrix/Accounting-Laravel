<div class="col-12 mb-3 filter-zone" style="display:none">
  <div class="card">
    <form action="" method="GET">
    <?php echo csrf_field(); ?>
      <div class="card-body px-3">
        <div class="row">
          <div class="col">
            <div class="form-floating">
              <select class="form-select filter-select" name="filter_bank_account" id="floatingSelect" aria-label="Select Bank Account">
                <option>--</option>
                <?php $__currentLoopData = $bankAccounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bankAcct): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option><?php echo e($bankAcct->bank_filter); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
              <label for="floating-input">Bank Account</label>
            </div>
          </div>
          <div class="col">
            <div class="form-floating">
              <select class="form-select filter-select" name="filter_bank_account" id="floatingSelect" aria-label="Select Bank Account">
                <option>--</option>
                <?php $__currentLoopData = $banks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bank): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option><?php echo e($bank->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </select>
              <label for="floating-input">Bank</label>
            </div>
          </div>
          <div class="col">
            <div class="form-floating mb-3">
              <select class="form-select select2" name="filter_year" id="floatingSelect" aria-label="Select Year">
                <option>--</option>
                <option>EUR</option>
                <option>PHP</option>
                <option>USD</option>
                <option>YEN</option>
              </select>
              <label for="floating-input">Bank Account Currency</label>
            </div>
          </div>
          <div class="col">
            <div class="form-floating mb-3">
              <select class="form-select select2" name="filter_year" id="floatingSelect" aria-label="Select Year">
                <option>--</option>
                <option>Australia</option>
                <option>Philippines</option>
                <option>Japan</option>
                <option>USA</option>
              </select>
              <label for="floating-input">Bank Country</label>
            </div>
          </div>
          <div class="col">
            <div class="form-floating mb-3">
              <select class="form-select select2" name="filter_year" id="floatingSelect" aria-label="Select Year">
                <option>--</option>
                <option>2022</option>
                <option>2021</option>
              </select>
              <label for="floating-input">Year</label>
            </div>
          </div>
          <div class="col-2">
            <div class="form-floating mb-3">
              <input type="text" name="daterange" class="form-control daterange" id="floating-input" autocomplete="off">
              <label for="floating-input">Bank Date</label>
            </div>
          </div>
          <div class="col">
            <div class="my-2">
              <label class="form-check form-switch">
                <input class="form-check-input" type="checkbox">
                <span class="form-check-label">Unconfirmed Ending Balance</span>
              </label>
            </div>
          </div>
        </div>
        <div class="row align-items-center">
          <div class="col">
            <h3><i class="ti ti-filter"></i> Cash Position Filter</h3>
          </div>
          <div class="col-auto">
            <button type="reset" class="btn btn-secondary">
              Reset
            </button>
            <button type="submit" class="btn btn-primary">
              Generate
            </button>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/cashpo-filter.blade.php ENDPATH**/ ?>