<?php $__env->startSection('title', 'Other Inflows'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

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
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create other-inflows')): ?>
      <?php echo $__env->make('_particles.oi-multi-new', ['side' => 'portal'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php endif; ?>
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['batch-delete other-inflows','export other-inflows'])): ?>
      <?php echo $__env->make('_partials.drop-actions', ['xlxs' => '#entity-export'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php endif; ?>
      <a class="btn btn-outline-primary" data-bs-toggle="offcanvas" href="#filtercanvas" role="button" aria-controls="offcanvasEnd"><i class="ti ti-filter icon mx-0"></i>
      </a>
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['delete other-inflows','restore other-inflows','permanent-delete other-inflows'])): ?>
      <a href="<?php echo e(route('portal.other-inflows.archives')); ?>" class="btn btn-outline-primary" id="archive-btn">
        <i class="ti ti-archive icon mx-0"></i>
      </a>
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
  <?php echo app('arrilot.widget')->run('other_inflow'); ?>
  <?php echo $__env->make('_partials.alert-filter', ['allowedQueryParams' => [
    ['display' => 'Status',      'paramName' => 'status'],
    ['display' => 'Date Range',  'paramName' => 'daterange']
  ]], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <div id="tag_container">
    <?php echo $__env->make('portal.inflows.other-inflows.table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
<?php echo $__env->make('_partials.modals.batch-delete', ['url' => route('portal.other-inflows.batchDelete')], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete', ['entity' => 'Other Inflow'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.export', ['url' => route(userside(). '.other-inflows.export')], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('offcanvas'); ?>
<div class="offcanvas offcanvas-end" tabindex="-1" id="filtercanvas" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel">Filter</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <?php echo $__env->make('components.side-filter', ['route' => route(userside(). '.other-inflows.index'), 'listedStatus' => $listedStatus], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<script src="<?php echo e(asset('doi/js/vendors/select2.full.min.js')); ?>"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
  <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
  <script type="text/javascript" src="<?php echo e(asset('doi/js/scripts/forms/date-range-picker.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.checkbox-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.tables.ajax-table-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.forms.search-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.batch-delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.calendar-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.copy-row-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<script>
  $("#freq-type").select2({
    placeholder: "Select Frequency",
    dropdownAutoWidth: true,
    width: '100%'
  });
</script>
<script>
  $(document).on('change', '#freq-type', function(){
    var frequency = $('#freq-type').val();
    if(frequency == 'onetime'){
      $('#expected-div').show();
      $('#period-div').hide();
      $("input[name='expected_date']").prop('required',true);
      $("input[name='range_date']").prop('required',false);
    } else {
      $('#expected-div').hide();
      $('#period-div').show();
      $("input[name='expected_date']").prop('required',false);
      $("input[name='range_date']").prop('required',true);
    }
  })
</script>
<script>
  $(document).on('click', '.store-record', function () {
    var url = route('portal.other-inflows.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Other Inflow');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');``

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
    var code = $(this).data('code');
    var offcanvas = $('#offcanvas-form');
    var url = route('portal.other-inflows.update', code);

    $('#form-title').text('Edit Other Inflow');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('portal.other-inflows.edit', mod_id), function (data) {
      offcanvas.find('#project_id').val(data.project_id).trigger('change');
      offcanvas.find('.customerselect').val(data.customer_id).trigger('change');
      offcanvas.find('textarea[name="description"]').val(data.description);
      offcanvas.find('input[name="expected_amt"]').val(data.expected_amt);
      offcanvas.find('input[name="actual_amt"]').val(data.actual_amt);
      offcanvas.find('textarea[name="notes"]').val(data.notes);
      offcanvas.find('#freq-type').val(data.frequency).trigger('change');
      if(data.frequency == 'onetime'){
        $('#expected-div').show();
        $('#period-div').hide();
        $("input[name='expected_date']").prop('required',true);
        $("input[name='range_date']").prop('required',false);
        offcanvas.find('input[name="expected_date"]').val(data.formattedExpDate);
      } else {
        $('#expected-div').hide();
        $('#period-div').show();
        $("input[name='expected_date']").prop('required',false);
        $("input[name='range_date']").prop('required',true);

        var startdate = new Date(data.start_date);
        var formattedStartDate = startdate.toLocaleDateString('en-US', {
          month: '2-digit',
          day: '2-digit',
          year: 'numeric'
        });

        var enddate = new Date(data.end_date);
        var formattedEndDate = enddate.toLocaleDateString('en-US', {
          month: '2-digit',
          day: '2-digit',
          year: 'numeric'
        });

        offcanvas.find('input[name="range_date"]').val(formattedStartDate + ' - ' + formattedEndDate);
      }
      offcanvas.find('#form-submit-btn').text('Update');
    });
  });
</script>
<script type="text/javascript">
  $("#project_id").select2({
    dropdownAutoWidth: true,
    width: '100%'
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/inflows/other-inflows/index.blade.php ENDPATH**/ ?>