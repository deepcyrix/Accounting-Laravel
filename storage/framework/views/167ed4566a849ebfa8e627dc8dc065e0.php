<?php $__env->startSection('title', 'Cash Position Report'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/tabs.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/buttons.css')); ?>">

<style type="text/css">
  .table thead tr th {
    background: white;
    color: #2487c8;
  }
  .table-scroll {
    position: relative;
    width:100%;
    z-index: 1;
    border: 1px solid #dbe4f1;
    border-radius: 4px;
    overflow: auto;
    max-height: 88vh;
  }
  .table-scroll table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    white-space: nowrap;
  }
  .table-wrap {
    position: relative;
  }
  .table-scroll td {
    text-align: right;
  }
  .table-scroll th,
  .table-scroll td {
    background: white;
    vertical-align: top;
    padding: 0.6rem 1.3rem;
  }
  .table-scroll thead th {
    position: -webkit-sticky;
    position: sticky;
    top: 0;
    border-bottom: 1px solid #ccd6e6;
    text-align: center;
    font-size: 0.7rem;
  }
  .table-scroll tfoot,
  .table-scroll tfoot th,
  .table-scroll tfoot td {
    position: -webkit-sticky;
    position: sticky;
    background: #fbfeff;
    border-top: 1px solid #ccd6e6;
    /* color: #206bc4; */
    z-index:4;
  }
  th.vheader-label,
  th:first-child[data-column='bank-account'] {
    position: -webkit-sticky;
    position: sticky;
    left: 0;
    z-index: 2;
    border-right: 0px solid #ccd6e6;
    color: #2487c8;
    font-weight: normal;
    background: white;
    box-shadow: rgba(17, 17, 26, 0.1) 1px 0px 5px;
  }
  th.vheader-label {
    vertical-align: bottom;
  }
  thead th.vheader-label,
  tfoot th.vheader-label {
    z-index: 500;
    font-weight: 700;
    text-align: right;
  }
  tfoot td.total{
    border-top: 2px solid #8cb3cc/*#5db5f1*/ ;
    border-bottom: 4px double var(--tblr-primary);
  }
  table tr.tfooter td.total {
    border-top: 2px solid #8cb3cc;
    border-bottom: 4px double var(--tblr-primary);
    background: #fbfeff;
}
  .filter-badge-btn {
    background-color: #ccd6e6;
    color: var(--tblr-blue);
    font-size: 0.75rem;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 3px;
    margin: 2px 5px 8px 5px;
  }
  .filter-badge-btn:hover {
    background-color: var(--tblr-blue);
  }
  .filter-badge-btn:hover > a {
    color: #ebeff9;
    text-decoration: none !important;
  }
  .badge-btn:hover {
    background-color: var(--tblr-blue) !important;
  }
  .badge-btn:hover > a {
    color: #fff;
    text-decoration: none !important;
  }
  th.year-header:not(:last-child),
  .month-view th:nth-child(12):not(:last-child),
  .month-view td:nth-child(13):not(:last-child),
  .quarter-view th:nth-child(4):not(:last-child),
  .quarter-view td:nth-child(5):not(:last-child),
  .annual-view th:not(:last-child),
  .annual-view td:not(:last-child) {
    border-right: 1px solid #ccd6e6;
  }


  .alert-container .alert{
    width: 448px;
    margin-bottom: 0px;
  }

</style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('header-actions'); ?>
  <div class="col-auto ms-auto">
    <div class="alert-container d-flex justify-content-end p-0 m-0" id="alert-con">
      <?php echo $__env->make('_partials.error-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php echo $__env->make('_partials.warning-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php echo $__env->make('_partials.danger-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php echo $__env->make('_partials.info-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
    <div class="btn-list">
      <a data-bs-toggle="modal" href="#modal-confirm-beb" role="button"
        href="#" class="btn btn-outline-info">
        <i class="ti ti-refresh-alert icon" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Fetch latest bank balances.."></i>
          Sync
        </a>
      <button onclick="exportToExcel()" class="btn btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Export table to excel">
        <i class="ti ti-file-analytics icon"></i> Export
      </button>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
<div class="modal modal-blur fade" id="modal-confirm-beb" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-success"></div>
      <div class="modal-body text-center py-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-green icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9" /><path d="M9 12l2 2l4 -4" /></svg>
        <h3>Are you sure you want to sync date balances?</h3>
        <div class="text-muted">Proceeding will generate bank balance entries for all accounts up to the most recent day.</div>
      </div>
      <div class="modal-footer">
        <div class="w-100">
          <form id="modal-confirm-form" class="needs-validation" novalidate action="<?php echo e(route(userside(). '.cash-positions.sync')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="row">
              <div class="col-auto">
                <a href="#" class="btn w-100" data-bs-dismiss="modal">
                  Cancel
                </a>
             </div>
              <div class="col">
                <button type="submit" id="modal-confirm-btn" class="btn btn-success w-100">
                Yes, create entries
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
  <div class="row">

  <!-- ========================================================================
      // == WIDGET STATS AREA START
      // ======================================================================== -->

      

  <!-- ========================================================================
      // == WIDGET STATS AREA END
      // ======================================================================== -->

    <div class="cash-pos-tabs">
      <ul class="nav nav-tabs-primary tabs-line" data-bs-toggle="tabs">
        <li class="nav-item ">
          <a href="#tab-summary" id="tab-summary-id" onclick="tablerswitch('daily', 'summary')" class="nav-link nav-link-title active" data-bs-toggle="tab">
            Cash Position Summary
          </a>
        </li>
        <li class="nav-item">
          <a href="#tab-per-bank" id="tab-per-bank-id" onclick="tablerswitch('daily', 'perbank')" class="nav-link nav-link-title" data-bs-toggle="tab">
            Cash Position (Per Bank)
          </a>
        </li>
        <li class="nav-item">
          <a href="#tab-conso" id="tab-conso-id" onclick="tablerswitch('daily', 'consolidated')" class="nav-link nav-link-title" data-bs-toggle="tab">
            Cash Position (Consolidated)
          </a>
        </li>
      </ul>

      <div class="tab-content">
        <div class="tab-pane active show" id="tab-summary">
          <?php echo $__env->make('reports.cash-position.summary', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
        <div class="tab-pane" id="tab-per-bank">
          <?php echo $__env->make('reports.cash-position.per-bank', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
        <div class="tab-pane" id="tab-conso">
          <?php echo $__env->make('reports.cash-position.consolidated', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
      </div>
    </div>
  </div>
</div>
<input type="hidden" id="activeFrequencyType">
<input type="hidden" id="activeTabType">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script src="<?php echo e(asset('doi/js/vendors/dropdown-hover.js')); ?>"></script>
<script src="<?php echo e(asset('doi/js/vendors/sweet-alert2/sweetalert2.min.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<script src="<?php echo e(asset('doi/js/scripts/interface/plugins/sweet-alert2.js')); ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script>
<script type="text/javascript">
  $(document).on('click', '#filter-btn', function () {
    $(".filter-zone").toggle();
  });
</script>

<script>
  function exportToExcel() {
    // const table = document.getElementById('main-table-report');
    // const wb = XLSX.utils.table_to_book(table);
    // XLSX.writeFile(wb, 'cash-position.xlsx');
    const tables = document.querySelectorAll('table');
    const wb = XLSX.utils.book_new();

    tables.forEach((table, index) => {
      const ws = XLSX.utils.table_to_sheet(table);
      XLSX.utils.book_append_sheet(wb, ws, 'Table ' + (index + 1));
    });

    XLSX.writeFile(wb, 'quick_export_cashposition.xlsx');
  }
</script>

<script type="text/javascript">
    var lastFrequencyType = localStorage.getItem('lastFrequencyType') || 'daily';
    var lastTabType = localStorage.getItem('lastTabType') || 'summary';

    //temp: apply only retention for summary report
    if(lastTabType == 'perbank' || lastTabType == 'consolidated') {
      tablerswitch('daily', 'summary');
    } else {
      tablerswitch(lastFrequencyType, lastTabType);
    }

  function tablerswitch(frequencyType, tabType) {

    let tabsetup = {
      'summary': 'tab-summary-id',
      'perbank': 'tab-per-bank-id',
      'consolidated': 'tab-conso-id'
    };
    handleTabClick(tabsetup[tabType]);

    $('#activeFrequencyType').val(frequencyType);
    $('#activeTabType').val(tabType);

    localStorage.setItem('lastFrequencyType', frequencyType);
    localStorage.setItem('lastTabType', tabType);

    let setFrequencybtn_summary = 'summary'
    let setFrequencybtn_perbank = 'perbank'
    let setFrequencybtn_consolidated = 'consolidated'

    if(tabType == 'perbank') {
      simulateButtonClick(frequencyType,setFrequencybtn_perbank);
      SwitchPerBank(frequencyType);
    }
    else if(tabType == 'consolidated'){
      simulateButtonClick(frequencyType,setFrequencybtn_consolidated);
      loadTable(frequencyType, tabType);
    }
    else {
      simulateButtonClick(frequencyType);
      loadTable(frequencyType, tabType);
    }
  }


  function simulateButtonClick(frequencyType, ativeSetBtn) {
    var buttons = {
      'daily': 'daily-btn',
      'weekly': 'weekly-btn',
      'monthly': 'monthly-btn',
      'quarterly': 'quarterly-btn',
      'yearly': 'yearly-btn'
    };
    var buttonsPerbank = {
      'daily': 'perbank-daily-btn',
      'weekly': 'perbank-weekly-btn',
      'monthly': 'perbank-monthly-btn',
      'quarterly': 'perbank-quarterly-btn',
      'yearly': 'perbank-yearly-btn'
    };
    var buttonsConsolidated = {
      'daily': 'consolidated-daily-btn',
      'weekly': 'consolidated-weekly-btn',
      'monthly': 'consolidated-monthly-btn',
      'quarterly': 'consolidated-quarterly-btn',
      'yearly': 'consolidated-yearly-btn'
    }
    if(ativeSetBtn === 'perbank'){
      var activeButtonId = buttonsPerbank[frequencyType];
      switchActiveBtn(activeButtonId);
    }
    else if(ativeSetBtn === 'consolidated'){
      var activeButtonId = buttonsConsolidated[frequencyType];
      switchActiveBtn(activeButtonId);
    }
    else{
      var activeButtonId = buttons[frequencyType];
      switchActiveBtn(activeButtonId);
    }

  }

  function handleTabClick(tabId) {
    var tabs = document.querySelectorAll('.nav-link.nav-link-title');
    tabs.forEach(function(item) {
      item.classList.remove('active');
    });

    var clickedTab = document.getElementById(tabId);
    clickedTab.classList.add('active');
  }

  function switchActiveBtn(activebtn) {
    $('#daily-btn, #weekly-btn, #monthly-btn, #quarterly-btn, #yearly-btn').removeClass('bg-blue').addClass('bg-blue-lt');
    $('#perbank-daily-btn, #perbank-weekly-btn, #perbank-monthly-btn, #perbank-quarterly-btn, #perbank-yearly-btn').removeClass('bg-blue').addClass('bg-blue-lt');
    $('#consolidated-daily-btn, #consolidated-weekly-btn, #consolidated-monthly-btn, #consolidated-quarterly-btn, #consolidated-yearly-btn').removeClass('bg-blue').addClass('bg-blue-lt');
    $('#' + activebtn).removeClass('bg-blue-lt').addClass('bg-blue');
  }

  function loadTable(frequencyType, tabType) {
    if (frequencyType === undefined || frequencyType === null) {
      frequencyType = 'daily';
    }
    if (tabType === undefined || tabType === null) {
      tabType = 'summary';
    }
    var urlPush = '';
    var tableID = '#main-table-report';
    if (tabType == 'summary'){
      urlPush = '/' + '<?php echo e(userside()); ?>' + '/reports/cash-positions-' + frequencyType;
      tableID = '#main-table-report';
    } else if (tabType == 'perbank'){

      urlPush = '/' + '<?php echo e(userside()); ?>' + '/reports/cash-positions-perbank-' + frequencyType;
      tableID = '#main-table-perbank-report';
    } else {
      urlPush = '/' + '<?php echo e(userside()); ?>' + '/reports/cash-positions-consolidated-' + frequencyType;
    }
    $('#main-table-day').hide();
    $('#loader').show();
      if(tabType != 'consolidated'){
          $.ajax({
            url: urlPush,
            type: 'GET',
            success: function(response) {
              $('#loader').hide();
              if (tabType == 'summary'){
                $('#main-table-day').show();
                $('#main-table-report').empty();
                $('#main-table-report').html(response.html);
              } else {
                $('#main-table-perbank-report').empty();
                $('#main-table-perbank-report').html(response.html);
              }
              $('#loader').hide();
            },
            error: function(xhr, status, error) {
              $('#loader').hide();
            }
          });
      } else {
        SwitchAllBank(frequencyType);
        SwitchPhpBank(frequencyType);
        SwitchUsdBank(frequencyType);
      }
  }

  function SwitchPerBank(frequencyType) {
    // Hide all elements with class .main-table before making the AJAX request
    $('.main-table').hide();
    $('.loader-per').show();
    $.ajax({
      url: '/' + '<?php echo e(userside()); ?>' + '/reports/cash-positions-perbank-' + frequencyType,
      type: 'GET',
      success: function(response) {
        var bankAccountId = $(this).data('bank-account-id');
        $('#loader').hide();
        $('.bank-card[data-bank-account-id]').each(function() {
          $('.loader-per[data-bank-account-id="' + bankAccountId + '"]').hide();
          $('.main-table[data-bank-account-id="' + bankAccountId + '"]').show();
        });
        $('#main-table-perbank-report').empty();
        $('#main-table-perbank-report').html(response.html);
      },
      error: function(xhr, status, error) {
        $('#loader').hide();
      }
    });
  }



  function SwitchAllBank(frequencyType)
  {
    $.ajax({
      url: '/' + '<?php echo e(userside()); ?>' + '/reports/cash-positions-allbank-' + frequencyType,
      type: 'GET',
      success: function(response) {
        $('#main-table-allbank-report').empty();
        $('#main-table-allbank-report').html(response.html);
      },
      error: function(xhr, status, error) {
        $('#loader').hide();
      }
    });
  }

  function SwitchPhpBank(frequencyType)
  {
        $('.main-table-allbank').hide();
        $('#loader').show();
        $('#loader-per').show();
    $.ajax({
      url: '/' + '<?php echo e(userside()); ?>' + '/reports/cash-positions-phpbank-' + frequencyType,
      type: 'GET',
      success: function(response) {
        $('#loader').hide();
        $('#loader-per').hide();
        $('.main-table-allbank').show();
        $('#main-table-phpbank-report').empty();
        $('#main-table-phpbank-report').html(response.html);
      },
      error: function(xhr, status, error) {
        $('#loader').hide();
      }
    });
  }

  function SwitchUsdBank(frequencyType)
  {
    $.ajax({
      url: '/' + '<?php echo e(userside()); ?>' + '/reports/cash-positions-usdbank-' + frequencyType,
      type: 'GET',
      success: function(response) {
        $('#loader').hide();
        $('#loader-per').hide();
        $('.main-table-allbank').show();
        $('#main-table-usdbank-report').empty();
        $('#main-table-usdbank-report').html(response.html);
      },
      error: function(xhr, status, error) {
        $('#loader').hide();
      }
    });
  }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.'.userside(), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/reports/cash-position/index.blade.php ENDPATH**/ ?>