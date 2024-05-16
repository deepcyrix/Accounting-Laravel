<div class="col-sm-12">
  <div class="my-3">
    <h3>Cash Position (Per Bank)</h3>
  </div>

  

  <div class="d-flex d-inline">
    <div class="mb-3">
      
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('export cashpositions')): ?>
      <a class="btn btn-outline-primary" href="">
        <i class="ti ti-database-export me-1"></i> Export
      </a>
      <?php endif; ?>
    </div>
    <div class="ms-auto">
      <span class="h3 badge badge-btn bg-blue" id="perbank-daily-btn">
        <a href="javascript:void(0);" onclick="tablerswitch('daily', 'perbank')">Day</a>
      </span>
      <span class="h3 badge badge-btn bg-blue-lt" id="perbank-weekly-btn">
        <a href="javascript:void(0);" onclick="tablerswitch('weekly', 'perbank')">Week</a>
      </span>
      <span class="h3 badge badge-btn bg-blue-lt" id="perbank-monthly-btn">
        <a href="javascript:void(0);" onclick="tablerswitch('monthly', 'perbank')">Month</a>
      </span>
      <span class="h3 badge badge-btn bg-blue-lt" id="perbank-quarterly-btn">
        <a href="javascript:void(0);" onclick="tablerswitch('quarterly', 'perbank')">Quarter</a>
      </span>
      <span class="h3 badge badge-btn bg-blue-lt" id="perbank-yearly-btn">
        <a href="javascript:void(0);" onclick="tablerswitch('yearly', 'perbank')">Annual</a>
      </span>
    </div>
  </div>

  <div id="main-table-perbank-report">
    <div class="text-center none" id="loader">
      <div class="spinner-grow text-blue" role="status"></div><br>
      Loading..
    </div>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/reports/cash-position/per-bank.blade.php ENDPATH**/ ?>