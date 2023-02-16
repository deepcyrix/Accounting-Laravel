@extends('_layouts.portal')

@section('title', 'Cash Position Report')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css">
<link href="https://cdn.datatables.net/rowgroup/1.0.2/css/rowGroup.dataTables.min.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="https://unpkg.com/@tabler/core@1.0.0-beta10/dist/css/tabler-flags.min.css">
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/tabs.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<style type="text/css">

  /*td:hover::before { 
    background-color: #eee;
    content: '';  
    height: 100%;
    left: -5000px;
    position: absolute;  
    top: 0;
    width: 10000px;   
    z-index: -2;        
  }
  td:hover::after { 
    background-color: #ffa;
    content: '';  
    height: 10000px;    
    left: 0;
    position: absolute;  
    top: -5000px;
    width: 100%;
    z-index: -1;        
  }*/
	.table thead tr th {
		background: #f4f7fb; 
		color: #206bc4;
	}
  /*.table-scroll tr:hover,*/   
  /*.table-scroll td:hover {  
    background: #edf2fa;
    color: #000;*/
    /*font-weight: 500;*/
  /*}*/
  .table-scroll {
    position: relative;
    width:100%;
    z-index: 1;
    border: 1px solid #dbe4f1;
    border-radius: 4px;
    /*padding-bottom: 0 !important;
    margin-bottom: 0 !important;*/
    /*margin: auto;*/
    overflow: auto;
    /*max-height: 90vh;*/
    max-height: 88vh;
  }
  .table-scroll table {
    width: 100%;
    /*min-width: 1280px;*/
    /*margin: auto;*/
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
    /*padding: 5px 10px;*/
    /*border: 1px solid #000;*/
    background: #fff;
    vertical-align: top;
    padding: 0.6rem 1.3rem;
    /*padding-left: 1.3rem;
    padding-right: 1.3rem;*/
  }
  .table-scroll thead th {
    /*background: #c6dbec;*/
    /*color: #fff;*/
    position: -webkit-sticky;
    position: sticky;
    top: 0;
    border-bottom: 1px solid #ccd6e6;
    text-align: center;
    font-size: 0.7rem;
  }
  /* safari and ios need the tfoot itself to be position:sticky also */
  .table-scroll tfoot,
  .table-scroll tfoot th,
  .table-scroll tfoot td {
    position: -webkit-sticky;
    position: sticky;
    /*bottom: 0 !important;*/
    background: #edf2fa;
    /*background: #f0f6fc;*/
    border-top: 1px solid #ccd6e6;
    /*color: #fff;*/
    color: #206bc4;
    /*color: #2a364d;*/
    z-index:4;
  }
  th:first-child {
    position: -webkit-sticky;
    position: sticky;
    left: 0;
    z-index: 2;
    border-right: 1px solid #ccd6e6;
    color: #206bc4;
    font-weight: normal;
    /*color: var(--tblr-primary);*/
    background: #fafbfc;
  }
  thead th:first-child,
  tfoot th:first-child {
    z-index: 5;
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
                <div class="subheader {{-- ms-1 --}} me-4">Current Overall Cash Balance</div>
                <div class="ms-auto lh-1">
                	<span class="text-muted ms-4 {{-- me-1 --}}">As of Oct. 17, 2022 - 10:49PM (PH)</span>
                </div>
              </div>
              <div class="text-center">
                <span class="h1 mb-0 me-2">
                  ₱4,086,219.34 <span class="text-muted fs-3">PHP</span>
                </span>
                <span class="text-green d-inline-flex align-items-center lh-1">
                  8%
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><polyline points="3 17 9 11 13 15 21 7"></polyline><polyline points="14 7 21 7 21 14"></polyline></svg>
                </span>
              </div>
            </div>
          </div>
        </div>

        {{-- <div class="col-auto mb-3">
          <div class="card">
            <div class="card-body">
              <div class="subheader text-center {{-- mx-2 -}}">Estimated Cash Balance After Released Checks</div>
              <div class="text-center">
                <span class="h1 mb-0 me-2">
                  ₱345,985,541,009,831.09 <span class="text-muted fs-3">PHP</span>
                </span>
                <span class="text-red d-inline-flex align-items-center lh-1">
                  4%
                 <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-trending-down" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                     <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                     <polyline points="3 7 9 13 13 9 21 17"></polyline>
                     <polyline points="21 10 21 17 14 17"></polyline>
                  </svg>
                </span>
              </div>
            </div>
          </div>
        </div> --}}

        {{-- <div class="col-auto mb-3">
          <div class="card">
            <div class="card-body">
              <div class="subheader text-center {{-- mx-2 --}">Available Cash/Cash Requirement</div>
              <div class="text-center">
                <span class="h1 mb-0 me-2">
                  ₱345,985,541,009,831.09 <span class="text-muted fs-3">PHP</span>
                </span>
                <span class="text-red d-inline-flex align-items-center lh-1">
                  4%
                 <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-trending-down" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                     <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                     <polyline points="3 7 9 13 13 9 21 17"></polyline>
                     <polyline points="21 10 21 17 14 17"></polyline>
                  </svg>
                </span>
              </div>
            </div>
          </div>
        </div> --}}

        <div class="col-auto mb-3">
          <div class="card border-0">
            <div class="card-body">
              <div class="subheader text-center">Total Bank Accounts</div>
              <div class="text-center">
                <div class="h1 mb-0 me-2">7</div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-auto mb-3">
          <div class="card border-0">
            <div class="card-body">
              <div class="subheader text-center {{-- mx-2 --}}">Unconfirmed Bank Ending Balance</div>
              <div class="text-center">
                <div class="h1 mb-0 me-2">4</div>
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
        {{-- <li class="nav-item ">
          <a href="#tab-view-all" class="nav-link nav-link-title active" data-bs-toggle="tab">View All</a>
        </li> --}}
        <li class="nav-item ">
          <a href="#tab-summary" class="nav-link nav-link-title active" data-bs-toggle="tab">
            Cash Position Summary
          </a>
        </li>
        <li class="nav-item">
          <a href="#tab-per-bank" class="nav-link nav-link-title" data-bs-toggle="tab">
            Cash Position (Per Bank)
          </a>
        </li>
        <li class="nav-item">
          <a href="#tab-conso" class="nav-link nav-link-title" data-bs-toggle="tab">
            Cash Position (Consolidated)
          </a>
        </li>
        <li class="nav-item">
          <a href="#tab-avail-cashpos" class="nav-link nav-link-title" data-bs-toggle="tab">
            Available Cash Position
          </a>
        </li>
      </ul>

      <div class="tab-content">
        {{-- <div class="tab-pane active show" id="tab-view-all">
          @include('portal.reports.cash-pos-views.view-all')
        </div> --}}
        <div class="tab-pane active show" id="tab-summary">
          @include('portal.reports.cash-position.summary')
        </div>
        <div class="tab-pane" id="tab-per-bank">
          @include('portal.reports.cash-position.per-bank')
        </div>
        <div class="tab-pane" id="tab-conso">
          @include('portal.reports.cash-position.consolidated')
        </div>
        <div class="tab-pane" id="tab-avail-cashpos">
          @include('portal.reports.cash-position.available-cashpos')
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('offcanvas')
<div class="modal modal-blur fade" id="batch-delete" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <form id="batch-approve-form" action="{{-- {{ route('portal.bank-trans.batchDelete') }} --}}" method="POST" enctype="multipart/form-data">
    @csrf
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-danger"></div>
        <div class="modal-body text-center py-4">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
          <h3>Are you sure?</h3>
          <div class="text-muted">Do you really want to remove <span class="idLength"></span> files? What you've done cannot be undone.</div>
          <input type="hidden" name="bulkids" id="bulkids" required>
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                  Cancel
                </a></div>
              <div class="col"><button type="submit" class="btn btn-danger w-100" data-bs-dismiss="modal">
                  <i class="ti ti-trash me-1"></i>Delete <span class="idLength mx-1"></span> items
                </button></div>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>

<div class="offcanvas offcanvas-end" tabindex="-1" id="addBankTrans" aria-labelledby="addBankTransLabel">
  <div class="offcanvas-header">
    <h2 class="offcanvas-title" id="addBankTransLabel">Add Bank Transaction</h2>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <div>
      <div class="mb-3">
        <label class="form-label">Bank Code</label>
        <input type="text" class="form-control" name="bank_code" placeholder="Bank Code" value="BDO4335PHP0000015" disabled="">
      </div>
      <div class="mb-3">
        <label class="form-label required">Transaction Date</label>
        <div class="row mx-1">
          <select type="text" class="form-select col me-2" placeholder="Select a date" id="select-users" value="">
            <option value="1">January</option>
            <option value="2">February</option>
            <option value="3">March</option>
            <option value="4">April</option>
          </select>
           <select type="text" class="form-select col me-2" placeholder="Select a date" id="select-users" value="">
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
          </select>
           <select type="text" class="form-select col" placeholder="Select a date" id="select-users" value="">
            <option value="1">2022</option>
            <option value="2">2021</option>
            <option value="3">2020</option>
            <option value="4">2019</option>
          </select>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label required">Description</label>
         <textarea class="form-control" name="desc" rows="2" placeholder="Description"></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Withdrawal</label>
        <input type="number" class="form-control" name="withdrawal" placeholder="Withdrawal">
      </div>
      <div class="mb-3">
        <label class="form-label">Deposit</label>
        <input type="number" class="form-control" name="deposit" placeholder="Deposit">
      </div>
      <div class="mb-3">
        <label class="form-label required">Balance</label>
        <input type="number" class="form-control" name="balance" placeholder="Balance">
      </div>
      <div class="mb-3">
        <label class="form-label">Remarks</label>
         <textarea class="form-control" name="remarks" rows="2" placeholder="Remarks"></textarea>
      </div>
      <div class="mb-5">
        <label class="form-check form-switch">
          <input class="form-check-input" type="checkbox">
          <span class="form-check-label">Set as Ending Balance</span>
        </label>
      </div>
    </div>
    <div class="d-flex align-items-end my-3">
      <a href="#" class="btn btn-primary me-2">
        Save
      </a>
      <a href="#" class="btn btn-light me-2">
        Cancel
      </a>
    </div>
  </div>
</div>

<div class="modal modal-blur fade" id="modal-confirm-beb" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-success"></div>
      <div class="modal-body text-center py-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-green icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9" /><path d="M9 12l2 2l4 -4" /></svg>
        <h3>Are you sure you want to confirm bank ending balance?</h3>
        <div class="text-muted">Kindly check and confirm all entries before closing this bank date transactions.</div>
      </div>
      <div class="modal-footer">
        <div class="w-100">
          <div class="row">
            <div class="col-auto"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                Cancel
              </a></div>
            <div class="col"><a href="#" class="btn btn-success w-100" data-bs-dismiss="modal">
              Yes, I confirm all entries
              </a></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal modal-blur fade" id="modal-undo-confirm" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-warning"></div>
      <div class="modal-body text-center py-4">
       <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-warning icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
          <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
          <path d="M12 9v2m0 4v.01"></path>
          <path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75"></path>
        </svg>
        <h3>Are you sure you want to undo confirmation of bank ending balance?</h3>
      </div>
      <div class="modal-footer">
        <div class="w-100">
          <div class="row">
            <div class="col-auto"><a href="#" class="btn" data-bs-dismiss="modal">
                Cancel
              </a></div>
            <div class="col"><a href="#" class="btn btn-warning w-100" data-bs-dismiss="modal">
              Yes, undo confirmation
              </a></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection

@section('vendor-scripts')
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script src="{{asset('doi/js/vendors/dropdown-hover.js')}}"></script>
<script src="{{ asset('doi/js/vendors/sweet-alert2/sweetalert2.min.js')}}"></script>
<script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/rowgroup/1.0.2/js/dataTables.rowGroup.min.js"></script>
<script src="https://cdn.datatables.net/fixedcolumns/4.1.0/js/dataTables.fixedColumns.min.js"></script>
<script src="//cdn.datatables.net/plug-ins/1.12.1/sorting/natural.js"></script>
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
@endsection

@section('page-scripts')
<script src="{{ asset('doi/js/scripts/interface/plugins/sweet-alert2.js')}}"></script>
<script src="{{asset('doi/js/scripts/forms/select2.js')}}"></script>
{{-- <script type="text/javascript">
  $('select[name="filter_year"]').select2();
  $('select[name="filter_bank_account"]').select2();
</script> --}}
<script type="text/javascript">
  $(function() {
    @if(emptyFlag(request()->daterange))
      momentStart = moment().startOf('month');
      momentEnd = moment().endOf('month');
    @else
      momentStart = moment('{{ session()->get('startdate') }}').format('MM/DD/YYYY hh:mm:ss');
      momentEnd = moment('{{ session()->get('enddate') }}').format('MM/DD/YYYY hh:mm:ss');
    @endif
    $('.daterange').daterangepicker({
      ranges: {
        'Today': [moment(), moment()],
        'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
        'Last 7 Days': [moment().subtract(6, 'days'), moment()],
        'Last 30 Days': [moment().subtract(29, 'days'), moment()],
        'This Month': [moment().startOf('month'), moment().endOf('month')],
        'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
      },
      alwaysShowCalendars: true,
      startDate: moment(momentStart, "MM/DD/YYYY hh:mm:ss"),
      endDate: moment(momentEnd, "MM/DD/YYYY hh:mm:ss")
    },
    function(start, end, label) {
      console.log('New date range selected: ' + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD') + ' (predefined range: ' + label + ')');
    });
  });
</script>
<script type="text/javascript">
  $(document).on('click', '#filter-btn', function () {
    $("#filter-zone").toggle();
  });
</script>

<script>
$(document).ready(function () {
  $('#dt-cp').DataTable( {
  	dom: '<"row"<"col-12 col-md-4 d-flex justify-content-start"l<"ms-1 filtre">><"col-12 col-md-2"><"col-12 col-md-6 d-flex justify-content-end"<"me-1"f><"toolbar">>>t<"row"<"col-12 col-md-6"i><"col-12 col-md-6"p>>',
    columnDefs: [{
      title: 'My column title',
      targets: 0
    }],
    scrollY: "300px",
    scrollX: true,
    scrollCollapse: true,
    paging: false,
    fixedColumns: {
      left: 1
    },
    language: {
      sLengthMenu: '_MENU_',
      search: '',
      searchPlaceholder: 'Search..',
      emptyTable: 
        `<div class="empty">
            <div class="mb-4">
              <img src="{{ asset('assets/illustrations/undraw_quitting_time_dm8t.svg') }}" height="128" alt="">
            </div>
            <p class="empty-title">No data found</p>
            <p class="empty-subtitle text-muted">
              Click on <span class="text-primary"><i class="ti ti-plus"></i> Create</span> button to add Bank Transactions.
            </p>
          </div>`,
    },
    lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]]
  });
});
</script>
<script>
$(document).ready( function () {
  var table = $('').DataTable( {
     //  processing: true,
     //  serverSide: true,
     //  ajax: 'asset('doi/json/dt-ra.json'',
    ajax: {
      url: '{{ asset('doi/json/bank-trans.json') }}',
      dataType: "json",
      },
      order: [[2, 'asc']],
      columns: [
        { "data": "id" },
        { "data": "bank_code" },
        { "data": "trans_date" },
        { "data": "desc" },
        { "data": "withdrawal" },
        { "data": "deposit" },
        { "data": "balance" },
        { "data": "remarks" },
        { "data": "reference_id" },
        { "data": "created_at" },
        { "data": "id" }
      ],
      scrollX: true,
      scrollCollapse: true,
      fixedColumns: {
        left: 1,
        right: 1
      },
      rowGroup: {
        startRender: function ( rows, group ) {
          return $('<tr>')
            // ========================================================================
            // == Empty Upload and For confirmation
            // ========================================================================
            .append( `<td colspan="10" style="background-color:#d9e7f3;">
                        <div class="d-flex">
                          <div class="text-blue">` +group+ `</div>
                          <label id="upload-bs" class="ms-auto">
                            <input id="input-upload-bs" type="file" style="display:none" />
                            <a id="upload_link" class="text-muted">
                              <i class="ti ti-upload"></i>  Upload Bank Statement
                            </a>
                          </label>
                          <div class="mx-3">
                            <a href="" id="confirm-beb" class="text-yellow" data-bs-toggle="modal" data-bs-target="#modal-confirm-beb">
                              <i class="ti ti-circle-dashed"></i>  Confirm BEB
                            </a>
                          </div>
                        </div>
                      </td>` )
            // ========================================================================
            // == Confirmed BEB and Attached Bank Statement State
            // ========================================================================

            // .append( `<td colspan="10" style="background-color:#d9e7f3;color:var(--tblr-blue);">
            //             <div class="d-flex">
            //               <div>` +group+ `</div>
            //               <div class="ms-auto">
            //                 <a id="view-bs">
            //                   <i class="ti ti-file-invoice"></i>  View Bank Statement
            //                 </a>
            //               </div>
            //               <div class="mx-3">
            //                 <a href="" id="confirm-beb" target="_blank" class="text-green" data-bs-toggle="modal" data-bs-target="#modal-undo-confirm">
            //                   <i class="ti ti-circle-check"></i>  Confirmed BEB
            //                 </a>
            //               </div>
            //             </div>
            //           </td>` )
            .append( '</tr>' );
        },
        dataSrc: 'trans_date'
      },
      dom: '<"row"<"col-12 col-md-4 d-flex justify-content-start"l<"ms-1 filtre">><"col-12 col-md-2"><"col-12 col-md-6 d-flex justify-content-end"<"me-1"f><"toolbar">>>t<"row"<"col-12 col-md-6"i><"col-12 col-md-6"p>>',
      pageLength: 50,
      columnDefs: [
        {
          targets: 0,
          orderable: false, 
          searchable: false,
          checkboxes: true,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input">';
          },
          checkboxes: {
            selectAllRender: '<input type="checkbox" class="form-check-input">'
          }
        },
        {
          targets: 1,
          render: function (data, type, full, meta) {
            return '<a href="#">' + data + '</a>';
          }
        },
        {
          targets: 6,
          render: function(data, type, full, meta) {
            // if(ending_bal != null) {
              return '<td style="background-color:#a5d2f8;">' + data + '</td>';
            // }
          }
        },
        { orderable: false, targets: [3,4,5,6,7,8] },
        { className: 'dt-body-right bordered', targets: [4,5,6] },
        { className: 'bordered', targets: [3] },
        { visible: false, targets: [8,9] },
        {
          // Actions
          targets: -1,
          searchable: false,
          title: 'Actions',
          orderable: false,
          render: function (data, type, full, meta) {
            return (
              `<span class="text-nowrap"><a class="me-1 edit-record" href=""
               data-id="' + full['code'] + '"><i class="ti ti-edit"></i></a>
              <a class="delete-record me-1" href="javascript:void(0);" data-id="full['id'] '"><i class="ti ti-trash"></i></a></span>
              <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover"><i class="ti ti-dots-vertical"></i></a>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href=""><i class="ti ti-eye me-1"></i>View Details</a></li>
                    <li class="mt-0 mb-0">
                      <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item" href="javascript:void(0);"><i class="ti ti-file-symlink me-1"></i>View PRF</a></li>
                    <li><a class="dropdown-item" href="javascript:void(0);"><i class="ti ti-file-report me-1"></i>View Liquidation</a></li>
                    <li>
                      <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item" href="javascript:void(0);">Separated link</a></li>
                  </ul>`
            );
          }
        }
      ],
      language: {
        sLengthMenu: '_MENU_',
        search: '',
        searchPlaceholder: 'Search..',
        emptyTable: 
          `<div class="empty">
              <div class="mb-4">
                <img src="{{ asset('assets/illustrations/undraw_quitting_time_dm8t.svg') }}" height="128" alt="">
              </div>
              <p class="empty-title">No data found</p>
              <p class="empty-subtitle text-muted">
                Click on <span class="text-primary"><i class="ti ti-plus"></i> Create</span> button to add Bank Transactions.
              </p>
            </div>`,
      },
      lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]]
    });
    var filtre = `
    <ul class="list-inline mb-0">
      <li class="list-inline-item mx-0">
          <button type="button" class="btn btn-outline-primary" id="filter-btn">
            <i class="ti ti-filter icon me-0"></i>
          </button>
      </li>
      <li class="list-inline-item mx-0">
        <a class="btn btn-outline-primary" href="{{-- route('portal.reports.calf-xlsx') --}}">
          <i class="ti ti-database-export me-1"></i> Export
        </a>
      </li>
    </ul>
    `;
    var tool = `
    <ul class="list-inline mb-0">
      <li class="list-inline-item mx-0">
          <div class="dropdown">
            <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
              <i class="ti ti-command me-1"></i> Bulk Actions
            </button>
            <div class="dropdown-menu dropdown-menu-end">
                <a class="dropdown-item" data-bs-target="#bulk-delete" data-bs-toggle="modal">
                  <i class="ti ti-trash me-2"></i> Delete Selected
                </a>
                <a
                    class="dropdown-item"
                    data-bs-target="#bulk-export"
                    data-bs-toggle="modal"
                    id="export_btn"
                    >
                    <i class="ti ti-file-export me-2"></i> Export as xlxs
                </a>
                <a
                    class="dropdown-item"
                    data-bs-target="#bulk-export-to-pdf"
                    data-bs-toggle="modal"
                    id="export_to_pdf_btn"
                    >
                    <i class="ti ti-file-export me-2"></i> Export as PDF
                </a>
            </div>
            </siv>
        </li>
    </ul>`;
    $("div.toolbar").html(tool);
    $("div.filtre").html(filtre);
    $('div.dataTables_filter input').removeClass('form-control-sm');
    $('div.dataTables_length select').removeClass('form-control-sm form-select-sm');
    $('div.dataTables_filter').addClass('dtables-length');
});
</script>
<script type="text/javascript">
  $(function(){
    $("#upload_link").on('click', function(e){
        e.preventDefault();
        $("#upload_bs:hidden").trigger('click');
    });
  });
</script>
<script type="text/javascript">
$("td.form-check-input").click(function () {
    $('.selected').removeClass('selected');
    $(this).find("td").addClass("selected");
});
$('.checkAll').change(function(e){
    $(".form-check-input").prop("checked", this.checked);
});
</script>
@endsection

