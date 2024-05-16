<?php $__env->startSection('title', 'Bank Accounts'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
  <?php echo $__env->make('_partials.tables.styles.header-dark', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<style>
  .alert-container .alert{
    width: 448px;
  }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header-actions'); ?>
  <div class="col-auto ms-auto">
    <div class="btn-list">
      <?php echo $__env->make('_partials.forms.search', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create bank-accounts')): ?>
        <a href="#" class="btn btn-primary store-record" data-bs-toggle="modal" data-bs-target="#entity-add">
          <i class="ti ti-plus me-1 icon"></i>
          New
        </a>
      <?php endif; ?>
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['batch-delete bank-accounts', 'export bank-accounts'])): ?>
        <?php echo $__env->make('_partials.drop-actions', ['xlxs' => '#entity-export'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php endif; ?>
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
  <?php echo app('arrilot.widget')->run('bank_account'); ?>
  <?php echo $__env->make('_partials.alert-filter', ['allowedQueryParams' => [
    ['display' => 'Status',      'paramName' => 'status'],
  ]], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <div id="tag_container">
    <?php echo $__env->make('banking.accounts.table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('offcanvas'); ?>
<div class="modal modal-right fade" id="entity-add" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><span id="form-title">Add Bank Account</span></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="" class="needs-validation" id="modal-form" novalidate method="POST" enctype="multipart/form-data">
          <div class="modal-body">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>
            <div class="row">
              <div class="mb-3">
                <label class="form-label required">Bank</label>
                <select class="basic form-select" name="bank_id" id="bank_id" required>
                  <option selected></option>
                  <?php $__currentLoopData = $banks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bank): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($bank->id); ?>"><?php echo e($bank->name); ?></option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php echo $__env->make('_partials.validation', [
                  'invalid' => 'select bank'
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              </div>
              <div class="mb-3">
                <label class="form-label required">Account Number</label>
                <input type="text" minlength="10" maxlength="12" pattern="\d{10,12}" class="form-control" name="account_number" placeholder="Enter account number" id="account_number" required>
                <?php echo $__env->make('_partials.validation', [
                  'invalid' => 'enter account number'
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              </div>
              <div class="mb-3">
                <label class="form-label">Routing Number</label>
                <input type="text" minlength="9" maxlength="10" pattern="\d{9,10}" class="form-control" name="routing_number" placeholder="Enter routing number" id="routing_number">
                <?php echo $__env->make('_partials.validation', [
                  'invalid' => 'enter routing number'
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              </div>
              <div class="mb-3">
                <label class="form-label required">Account Label</label>
                <input type="text" class="form-control" maxlength="20" name="label" placeholder="Enter account label" id="account_label" required>
                <?php echo $__env->make('_partials.validation', [
                  'invalid' => 'enter account label'
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              </div>
              <div class="col-12">
                <div class="mb-3">
                  <label class="form-label required">Account Type</label>
                  <select class="basic form-select" name="account_type_id" id="account_type_id" required>
                    <option value="" selected disabled>Select account type</option>
                    <?php $__currentLoopData = $accountTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($type->id); ?>">
                        <?php echo e($type->name); ?>

                      </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
                  <?php echo $__env->make('_partials.validation', [
                    'invalid' => 'select account type'
                  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
              </div>
              <div class="col-12">
                <div class="mb-3">
                  <label class="form-label required">Currency</label>
                  <select class="basic form-select" name="currency_id" id="currency_id" required>
                    <option value="" selected disabled>Select currency</option>
                    <?php $__currentLoopData = $currencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $currency): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($currency->id); ?>" <?php echo e($currency->iso_code == 'PHP'? 'selected':''); ?> data-iso_code="<?php echo e($currency->iso_code); ?>">
                        <?php echo e($currency->name); ?> (<?php echo e($currency->iso_code); ?>)
                      </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
                  <?php echo $__env->make('_partials.validation', [
                    'invalid' => 'select currency'
                  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
              </div>
              <div class="col-12">
                <div class="mb-3">
                  <label class="form-label">Balance Date</label>
                  <input type="date" id="bb_date" class="form-control" name="date" value="<?php echo e(date('Y-m-d')); ?>">
                  <?php echo $__env->make('_partials.validation', [
                    'invalid' => 'select balance date'
                  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
                <div class="mb-3">
                  <label class="form-label" id="bb-label">Opening Balance</label>
                  <input type="text" id="bb_balance" step="0.01" class="maskedInput form-control" name="" placeholder="Balance" value="0.00" data-hidden-input="amount_fieldx">
                  <input type="hidden" id="amount_fieldx" name="balance" />
                  <?php echo $__env->make('_partials.validation', [
                    'invalid' => 'enter beginning balance'
                  ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button class="btn flex-grow-1 ms-auto">
              Cancel
            </button>
            <button id="form-submit-btn" class="btn btn-primary flex-grow-1 me-auto" type="submit">
              Save
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
<?php echo $__env->make('_partials.modals.batch-delete', ['url' => route(userside() . '.bank-accounts.batchDelete')], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete', ['entity' => 'Bank'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.export', ['url' => route(userside(). '.bank-accounts.export')], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.checkbox-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.tables.ajax-table-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.forms.search-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.batch-delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.amount-masking-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<script>
  $(document).on('change', '#currency_id', function () {
    var selectedCurrency = $(this).val();
    var selectedOption = $(this).find('option:selected');
    var isoCode = selectedOption.data('iso_code') || 'PHP';
    $('#bb-label').text('Opening Balance (' + isoCode + ')');
  });
</script>
<script>
  $(".basic").select2({
    placeholder: "Select",
    dropdownAutoWidth: true,
    allowClear: true,
    width: '100%',
    dropdownParent: $('#entity-add')
  });
</script>

<script>
  $(document).on('click', '.store-record', function () {
    var url = route('<?php echo e(userside()); ?>' + '.bank-accounts.store');
    var offcanvas = $('#modal-form');

    $('#form-title').text('Add Bank Account');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');
    offcanvas.find('#bank_id').val('').trigger('change');
    offcanvas.find('#account_number').val('');
    offcanvas.find('#routing_number').val('');
    offcanvas.find('#account_label').val('');
    offcanvas.find('#account_type_id').val('').trigger('change');
    offcanvas.find('#currency_id').val('').trigger('change');
    offcanvas.find('#bb_date').val('<?php echo e(date('Y-m-d')); ?>');
    offcanvas.find('#bb_balance').val('');

    $(':input','#modal-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>

<script>
  $(document).on('click', '.update-record', function () {
    var mod_id = $(this).data('id');
    var offcanvas = $('#modal-form');
    var url = route('<?php echo e(userside()); ?>' + '.bank-accounts.update', mod_id);

    $('#form-title').text('Edit Bank Account');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('<?php echo e(userside()); ?>' + '.bank-accounts.edit', mod_id), function (data) {
      offcanvas.find('#bank_id').val(data[0].bank_id).trigger('change');
      offcanvas.find('#account_number').val(data[1]);
      offcanvas.find('#routing_number').val(data[0].routing_number);
      offcanvas.find('#account_label').val(data[0].label);
      offcanvas.find('#account_type_id').val(data[0].account_type_id).trigger('change');
      offcanvas.find('#currency_id').val(data[0].currency_id).trigger('change');
      offcanvas.find('#bb_date').val(data[3]);
      offcanvas.find('#bb_balance').val(data[2]);
      offcanvas.find('#form-submit-btn').text('Update');
    });
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.'.userside(), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/banking/accounts/index.blade.php ENDPATH**/ ?>