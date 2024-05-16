<?php $__env->startSection('title', 'Daily Conversion Rates'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
  <?php echo $__env->make('_partials.tables.styles.header-dark', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header-actions'); ?>
  <div class="col-auto ms-auto">
    <div class="btn-list">
      <?php echo $__env->make('_partials.forms.search', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <a data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"
        href="#" class="btn btn-primary store-record">
          <i class="ti ti-plus icon"></i>
        New
      </a>
      <?php echo $__env->make('_partials.drop-actions', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
  <div id="tag_container">
    <?php echo $__env->make('core.conversion-rates.table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
</div>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('offcanvas'); ?>
<div class="offcanvas offcanvas-end" tabindex="-1" id="entity-add" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-map me-1"></i><span id="form-title">Add Conversion Rare</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
    <div class="offcanvas-body">

      <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" >
      <?php echo csrf_field(); ?>
      <?php echo method_field('PATCH'); ?>
      <div class="row">
        <div class="form-group mb-3">
          <div class="form-label required">Base Currency</div>
          <div class="form-control"><?php echo e($primaryCurrency->name); ?></div>
          <?php echo $__env->make('_partials.validation', [
            'invalid' => 'Select Base Currency'
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
        <div class="form-group mb-3">
          <div class="form-label">Target Currency</div>
          <div class="form-control"><?php echo e($secondaryCurrency->name); ?></div>

          <?php echo $__env->make('_partials.validation', [
            'invalid' => 'Select Target Currency'
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
        <div class="mb-3">
          <label class="form-label required">Conversion Date</label>
          <input type="date" id="conversion_date" class="form-control" name="date" value="<?php echo e(date('Y-m-d')); ?>">
          <?php echo $__env->make('_partials.validation', [
            'invalid' => 'select conversion date..'
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
        <div class="mb-3">
          <label class="form-label required">Amount</label>
          <input type="text" id="maskedAmount" step="0.01" class="maskedInput form-control" name="" placeholder="0.00" value="0.00" data-hidden-input="amount_fieldx" required>
          <input type="hidden" id="amount_fieldx" name="amount" />
          <?php echo $__env->make('_partials.validation', [
            'invalid' => 'enter amount..'
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
        <div class="mb-3">
          <label class="form-label">Remarks</label>
          <textarea class="form-control" id="remarks" name="remarks" placeholder="Write remarks" rows="3"></textarea>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please write remarks..
          </div>
        </div>
      </div>
    </div>
    <div class="offcanvas-footer">
      <button id="form-submit-btn" class="btn btn-primary float-end" type="submit">
        Save
      </button>
    </div>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
<?php echo $__env->make('_partials.modals.batch-delete', ['url' => route('portal.conversion-rates.batchDelete')], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete', ['entity' => 'Conversion Rate'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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
<script type="text/javascript">

$("#base_currency_id").select2({
  dropdownAutoWidth: true,
  width: '100%',
  placeholder: "Select base currency",
});

$("#target_currency_id").select2({
  dropdownAutoWidth: true,
  width: '100%',
  placeholder: "Select target currency",
});
</script>
<script>
  $(document).on('click', '.store-record', function () {
    var url = route('portal.conversion-rates.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Conversion Rate');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');

    //Clears out the whole inputs in the form
    $(':input','#offcanvas-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>

<script>
  $(document).on('click', '.update-record', function () {
    var mod_id = $(this).data('id');
    var offcanvas = $('#offcanvas-form');
    $('#form-title').text('Edit Conversion Rate');
    offcanvas.attr('action', route('portal.conversion-rates.update', mod_id));
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('portal.conversion-rates.edit', mod_id), function (data) {
      offcanvas.find('#conversion_date').val(data.conversion_rate.date);
      offcanvas.find('#remarks').val(data.conversion_rate.remarks);
      offcanvas.find('#amount_fieldx').val(data.conversion_rate.amount);
      offcanvas.find('#maskedAmount').val(data.conversion_rate.amount);
    });
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/organization/conversion-rates/index.blade.php ENDPATH**/ ?>