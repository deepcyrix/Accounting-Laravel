<?php $__env->startSection('title', "Cash Flow Summary"); ?>

<?php $__env->startSection('vendor-styles'); ?>
	<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
  <link href="<?php echo e(asset('doi/css/styles/forms/form-elements.css')); ?>" rel="stylesheet"/>
	<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/forms/date-range-picker.css')); ?>" />
  <link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/forms/select2/select2-first-style.css')); ?>">
  <link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/forms/select2/select2-second-style.css')); ?>">
  <link href="<?php echo e(asset('css/tabler-vendors.min.css')); ?>" rel="stylesheet"/>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
  <link href="<?php echo e(asset('doi/css/styles/forms/form-elements.css')); ?>" rel="stylesheet"/>
	<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/tabs.css')); ?>">
	<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/buttons.css')); ?>">
	<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/rcff-reports.css')); ?>">
	<?php echo $__env->make('reports.aging-report.ar-layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
	<style>
	.alert-container .alert{
		width: 448px;
	}
  .text-primary-dark { color: #153265; }
  .text-primary-light { color: #5ab6f0; }
  .project-label {
    color: #15598f !important;
  }
  th.project-label {
    text-align: left;
    background-color: #e3effb !important;
    text-transform: none !important;
    color: #15598f !important;
    border-bottom: 2px double var(--tblr-primary);
  }
  #select-project .select2-selection,
  #select-view .select2-selection {
    border-top-left-radius: 0 !important;
    border-bottom-left-radius: 0 !important;
  }
  .w-sel-view {width: 290px}
  .w-sel-bank {width: 235px}
  .sel-project {width: 300px}
  .range-date {width: 240px}
  .w-sel-view-allp {width: 180px}
  .w-sel-view-pp {width: 150px}
	</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header-actions'); ?>
  <div class="col-auto ms-auto">
  	<form>
  		<div id="rcff-report" class="btn-list">
			<button type="button" onclick="exportToExcel()" class="btn btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Export table to excel">
				<i class="ti ti-file-analytics icon"></i> Export
			</button>
			
		</div>
  	</form>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
  <div class="row">
    <div class="cash-pos-tabs">
      <?php echo $__env->make('reports.cashflow-summary._partials.tabmenu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
  </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
  <script src="<?php echo e(asset('doi/js/vendors/select2.full.min.js')); ?>"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script>
  <script src="<?php echo e(asset('libs/litepicker/dist/litepicker.js')); ?>"></script>
  <script src="<?php echo e(asset ('doi/js/scripts/forms/form-elements.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<script type="text/javascript">
  // Select2 initializations
  $('.sel-view').select2();
  $('.sel-project').select2();
</script>
<script>
  // Date Range initialization
  var periodRange = '<?php echo e(request()->period_range); ?>';
  var startDate = periodRange ? moment(periodRange.split(' - ')[0]) :  moment().subtract(6, 'day');
  var endDate = periodRange ? moment(periodRange.split(' - ')[1]) : moment();

  $('input[name="period_range"]').daterangepicker({
    startDate: startDate,
    endDate: endDate
  });
  $('input[name="report_date"]').daterangepicker({
    singleDatePicker: true,
    showDropdowns: true,
    minYear: 1901,
    maxYear: parseInt(moment().format('YYYY'),10)
  });

</script>
<script>
	$('input[name="reportDate"]').daterangepicker({
    singleDatePicker: true,
    showDropdowns: true,
    locale: { format: 'MMM D, YYYY' }
  });
</script>
<?php echo $__env->make('_particles.print-doc-js', ['entity' => 'Rolling Cash Forecast'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<script>
$("#doc-printer-view-btn").click(function(){
  $("#doc-printer-btn").removeClass("d-none")
  $("#rcff-reportt").removeClass("d-none")
  $("#doc-table-view-btn").removeClass("d-none")
  $("#doc-printer-view-btn").addClass("d-none")
  $("#rcff-report-table").addClass("d-none")
})
$("#doc-table-view-btn").click(function(){
  $("#doc-printer-btn").addClass("d-none")
  $("#rcff-reportt").addClass("d-none")
  $("#doc-table-view-btn").addClass("d-none")
  $("#doc-printer-view-btn").removeClass("d-none")
  $("#rcff-report-table").removeClass("d-none")
})
</script>

<script>
  function isParentHidden(element) {
    if (!element.parentElement) return false;
    if (element.parentElement.classList.contains('d-none')) return true;
    return isParentHidden(element.parentElement);
  }

  function exportToExcel() {
    const tables = document.querySelectorAll('table');
    const wb = XLSX.utils.book_new();
    let sheetIndex = 1;

    tables.forEach((table) => {
      if (!isParentHidden(table)) {
        const ws = XLSX.utils.table_to_sheet(table);
        XLSX.utils.book_append_sheet(wb, ws, 'Table ' + sheetIndex);
        sheetIndex++;
      }
    });

    XLSX.writeFile(wb, 'quick_export_rolling_cash.xlsx');
  }
  </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.'.userside(), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/reports/cashflow-summary/index.blade.php ENDPATH**/ ?>