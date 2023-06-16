@extends('_layouts.portal')

@section('title', 'Cash Position Report')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/tabs.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">

<style type="text/css">
  .table thead tr th {
    background: #f4f7fb;
    color: #206bc4;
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
    background: #fff;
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
    background: #edf2fa;
    border-top: 1px solid #ccd6e6;
    color: #206bc4;
    z-index:4;
  }
  th.vheader-label,
  th:first-child[data-column='bank-account'] {
    position: -webkit-sticky;
    position: sticky;
    left: 0;
    z-index: 2;
    border-right: 1px solid #ccd6e6;
    color: #206bc4;
    font-weight: normal;
    background: #fafbfc;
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
</style>
@endsection

@section('content')
<div class="container-fluid">
  <div class="row">

  <!-- ========================================================================
      // == WIDGET STATS AREA START
      // ======================================================================== -->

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
                  ₱4,086,219.34 <span class="text-muted fs-4">PHP</span>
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
                <div class="h2 mb-0 me-2">7</div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-auto mb-3">
          <div class="card border-0">
            <div class="card-body">
              <div class="subheader text-center">With Pending Bank Update</div>
              <div class="text-center">
                <div class="h2 mb-0 me-2">4</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  <!-- ========================================================================
      // == WIDGET STATS AREA END
      // ======================================================================== -->

    <div class="cash-pos-tabs">
      <ul class="nav nav-tabs-primary tabs-line" data-bs-toggle="tabs">
        <li class="nav-item ">
          <a href="#tab-summary" onclick="loadTable()" class="nav-link nav-link-title active" data-bs-toggle="tab">
            Cash Position Summary
          </a>
        </li>
        <li class="nav-item">
          <a href="#tab-per-bank" onclick="SwitchPerBank()" class="nav-link nav-link-title" data-bs-toggle="tab">
            Cash Position (Per Bank)
          </a>
        </li>
        <li class="nav-item">
          <a href="#tab-conso" onclick="Consolidate()" class="nav-link nav-link-title" data-bs-toggle="tab">
            Cash Position (Consolidated)
          </a>
        </li>
      </ul>

      <div class="tab-content">
        <div class="tab-pane active show" id="tab-summary">
          @include('portal.reports.cash-position.summary')
        </div>
        <div class="tab-pane" id="tab-per-bank">
          @include('portal.reports.cash-position.per-bank')
        </div>
        <div class="tab-pane" id="tab-conso">
          @include('portal.reports.cash-position.consolidated')
        </div>
      </div>
    </div>
  </div>
</div>
<input type="hidden" id="activeReportType">
@endsection

@section('vendor-scripts')
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script src="{{asset('doi/js/vendors/dropdown-hover.js')}}"></script>
<script src="{{ asset('doi/js/vendors/sweet-alert2/sweetalert2.min.js')}}"></script>
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
@endsection

@section('page-scripts')
<script src="{{ asset('doi/js/scripts/interface/plugins/sweet-alert2.js')}}"></script>
<script src="{{asset('doi/js/scripts/forms/select2.js')}}"></script>
<script type="text/javascript">
  $(document).on('click', '#filter-btn', function () {
    $("#filter-zone").toggle();
  });
</script>
{{-- <script type="text/javascript">
  $(document).ready(function() {
    var table = $('#main-table-day');
    var scrollWidth = table.get(0).scrollWidth;
    table.scrollLeft(scrollWidth);
  });
</script> --}}

<script type="text/javascript">
  loadTable(null);

  function tablerswitch(viewType){
    switchActiveBtn();
    $('#activeReportType').val(viewType);
    loadTable(viewType);
  }

  function switchActiveBtn(){
    var badgeBtns = $('.badge-btn');
    badgeBtns.click(function() {
      badgeBtns.removeClass('bg-blue');
      badgeBtns.addClass('bg-blue-lt');
      $(this).closest('span').removeClass('bg-blue-lt');
      $(this).closest('span').addClass('bg-blue');
    });
  }

  function loadTable(viewType) {
    if (viewType === undefined || viewType === null) {
      viewType = 'daily';
    }
    console.log(viewType);
    $('#loader').show();
    $.ajax({
      url: '/portal/reports/cash-positions-' + viewType,
      type: 'GET',
      success: function(response) {
        $('#loader').hide();
        $('#main-table-report').empty();
        $('#main-table-report').html(response.html);
        console.log('table updated');
      },
      error: function(xhr, status, error) {
        $('#loader').hide();
        console.log(xhr.responseText);
      }
    });
  }

  function SwitchPerBank()
  {
    $.ajax({
      url: '/portal/reports/cash-positions-perbank',
      type: 'GET',
      success: function(response) {
        $('#loader').hide();
        $('#main-table-perbank-report').empty();
        $('#main-table-perbank-report').html(response.html);
      },
      error: function(xhr, status, error) {
        $('#loader').hide();
        console.log(xhr.responseText);
      }
    });
  }

  // SwitchPerBank(null);
  // function tablerswitchPerBank(viewType){
  //   switchActiveBtn();
  //   $('#activeReportType').val(viewType);
  //   SwitchPerBank(viewType);
  // }

  // function SwitchPerBank(viewType)
  // {
  //   $.ajax({
  //     url: '/portal/reports/cash-positions-perbank-' + viewType,
  //     type: 'GET',
  //     success: function(response) {
  //       $('#loader').hide();
  //       $('#main-table-perbank-report').empty();
  //       $('#main-table-perbank-report').html(response.html);
  //     },
  //     error: function(xhr, status, error) {
  //       $('#loader').hide();
  //       console.log(xhr.responseText);
  //     }
  //   });
  // }

  function Consolidate()
  {
    SwitchAllBank();
    SwitchPhpBank();
    SwitchUsdBank();
  }

  function SwitchAllBank()
  {
    $.ajax({
      url: '/portal/reports/cash-positions-allbank',
      type: 'GET',
      success: function(response) {
        $('#loader').hide();
        $('#main-table-allbank-report').empty();
        $('#main-table-allbank-report').html(response.html);
      },
      error: function(xhr, status, error) {
        $('#loader').hide();
        console.log(xhr.responseText);
      }
    });
  }
  function SwitchPhpBank()
  {
    $.ajax({
      url: '/portal/reports/cash-positions-phpbank',
      type: 'GET',
      success: function(response) {
        $('#loader').hide();
        $('#main-table-phpbank-report').empty();
        $('#main-table-phpbank-report').html(response.html);
      },
      error: function(xhr, status, error) {
        $('#loader').hide();
        console.log(xhr.responseText);
      }
    });
  }

  function SwitchUsdBank()
  {
    $.ajax({
      url: '/portal/reports/cash-positions-usdbank',
      type: 'GET',
      success: function(response) {
        $('#loader').hide();
        $('#main-table-usdbank-report').empty();
        $('#main-table-usdbank-report').html(response.html);
      },
      error: function(xhr, status, error) {
        $('#loader').hide();
        console.log(xhr.responseText);
      }
    });
  }
</script>
@endsection
