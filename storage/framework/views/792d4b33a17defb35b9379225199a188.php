<div class="col-sm-12 mb-3">
  <div class="my-3">
    <h3>Cash Position Summary</h3>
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
      <span class="h3 badge badge-btn bg-blue" id="daily-btn">
        <a href="javascript:void(0);" onclick="tablerswitch('daily', 'summary')">Day</a>
      </span>
      <span class="h3 badge badge-btn bg-blue-lt" id="weekly-btn">
        <a href="javascript:void(0);" onclick="tablerswitch('weekly', 'summary')">Week</a>
      </span>
      <span class="h3 badge badge-btn bg-blue-lt" id="monthly-btn">
        <a href="javascript:void(0);" onclick="tablerswitch('monthly', 'summary')">Month</a>
      </span>
      <span class="h3 badge badge-btn bg-blue-lt" id="quarterly-btn">
        <a href="javascript:void(0);" onclick="tablerswitch('quarterly', 'summary')">Quarter</a>
      </span>
      <span class="h3 badge badge-btn bg-blue-lt" id="yearly-btn">
        <a href="javascript:void(0);" onclick="tablerswitch('yearly', 'summary')">Annual</a>
      </span>
    </div>
  </div>

  <div class="card pb-0 mb-0">
    <div class="card-body m-0">
      <div id="main-table-report" class="table-scroll">
        <div class="text-center none" id="loader">
          <div class="spinner-grow text-blue" role="status"></div><br>
          Loading..
        </div>
      </div>
      <div class="cash-pos-legend text-end my-2"><span class="text-yellow">*Pending Bank Update</span></div>
    </div>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/reports/cash-position/summary.blade.php ENDPATH**/ ?>