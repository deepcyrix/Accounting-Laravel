<?php $__env->startSection('title', $organization->name. ' Aging Report'); ?>

<?php $__env->startSection('page-styles'); ?>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/tabs.css')); ?>">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/forms/date-range-picker.css')); ?>" />
<?php echo $__env->make('reports.aging-report.ar-layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<style>
  .alert-container .alert{
    width: 448px;
  }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header-actions'); ?>
<div class="d-flex col-auto ms-auto align-items-center">
  <div><?php echo $__env->make('_partials.forms.search', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></div>
  <form class="d-flex d-inline">
    <div class="ps-2">
     <div class="input-icon">
      <span class="input-icon-addon">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="4" y="5" width="16" height="16" rx="2" /><line x1="16" y1="3" x2="16" y2="7" /><line x1="8" y1="3" x2="8" y2="7" /><line x1="4" y1="11" x2="20" y2="11" /><line x1="11" y1="15" x2="12" y2="15" /><line x1="12" y1="15" x2="12" y2="18" /></svg>
      </span>
      <input id="report-date" type="text" name="reportDate" class="form-control pull-right" value="<?php echo e(request()->reportDate?? date('M d, Y')); ?>" />
      </div>
    </div>
    <div class="ps-2">
      <button type="submit" id="generate-btn" class="btn btn-outline-info">
        <i class="ti ti-report icon"></i> Generate
      </button>
    </div>
    <div class="ps-2">
      <button id="btn-print" class="btn btn-outline-primary">
        <span id="button-text">
          <i class="ti ti-printer icon"></i>
          Print Document
        </span>
        <div id="spinner" class="spinner-border text-white text-center" role="status" style="display: none;"></div>
      </button>
    </div>
  </form>
  <div class="ps-2">
    <button onclick="exportToExcel()" class="btn btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Export table to excel">
      <i class="ti ti-file-analytics icon"></i> Export
    </button>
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
        <a href="<?php echo e(route(userside(). '.aging-reports.perCustomer')); ?>" class="nav-link nav-link-title active">
          Per Customer
        </a>
      </li>
      <li class="nav-item">
        <a href="<?php echo e(route(userside(). '.aging-reports.statement')); ?>" class="nav-link nav-link-title">
          Statement of Account
        </a>
      </li>
    </ul>
  </div>

  <h3 class="fw-normal mb-2">Per Customer Aging Report</h3>
  <div id="tag_container">
    <?php echo $__env->make('reports.aging-report.per-customer.table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<script src="<?php echo e(asset('doi/js/scripts/functions/doc-loadprint.js')); ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<script>
	$('input[name="reportDate"]').daterangepicker({
    singleDatePicker: true,
    showDropdowns: true,
    locale: { format: 'MMM D, YYYY' }
  });

  document.addEventListener("DOMContentLoaded", function() {
  // Get the table and rows
  var table = document.getElementById("ar-per-cust");
  var tbody = table.querySelector("tbody");
  var rows = Array.from(tbody.querySelectorAll("tr"));

  // Sort the rows based on the total amount
  rows.sort(function(a, b) {
    var totalA = parseFloat(a.querySelector(".ar-total-amt").textContent.replace(/[^0-9.-]+/g, ""));
    var totalB = parseFloat(b.querySelector(".ar-total-amt").textContent.replace(/[^0-9.-]+/g, ""));
    return totalB - totalA; // Sort in descending order
  });

  // Remove existing rows from the table
  rows.forEach(function(row) {
    tbody.removeChild(row);
  });

  // Append the sorted rows back to the table
  rows.forEach(function(row) {
    tbody.appendChild(row);
  });
});

</script>
<script>
  function exportToExcel() {
    const tables = document.querySelectorAll('table');
    const wb = XLSX.utils.book_new();

    tables.forEach((table, index) => {
      const ws = XLSX.utils.table_to_sheet(table);
      XLSX.utils.book_append_sheet(wb, ws, 'Table ' + (index + 1));
    });

    XLSX.writeFile(wb, 'quick_export_per_customer_aging.xlsx');
  }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.'.userside(), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/reports/aging-report/per-customer/index.blade.php ENDPATH**/ ?>