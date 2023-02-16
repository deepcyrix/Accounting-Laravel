@extends('_layouts.deep')

@section('title', 'Bank Transactions')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css">
<link href="https://cdn.datatables.net/rowgroup/1.0.2/css/rowGroup.dataTables.min.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="https://unpkg.com/@tabler/core@1.0.0-beta10/dist/css/tabler-flags.min.css">
@endsection

@section('page-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<style type="text/css">
  th:last-child, td:last-child {
    padding-right: 0 !important;
    width: 60px;
  }
  table.datatable tbody tr:hover,
  .dtfc-fixed-left tbody tr:hover {
    /*background-color: #e3eefc;*/  
    background-color: #f0f6fc;
  }
  table#dt-bank-transactions tr.group-start > td {
    padding-top: 0.6rem !important;
    padding-bottom: 0.6rem !important;
  }
  table#dt-bank-transactions tr:not(.group-start) > td {
    padding-top: 0.5rem !important;
    padding-bottom: 0.5rem !important;
  }
  td.bordered {
    /*border-right: 0.1rem solid #a4d2f7;#a5d2f8;*/
    border-right: 0.1rem solid #d9e7f3;
  }
  input.text-line {
    border-top-style: hidden;
    border-right-style: hidden;
    border-left-style: hidden;
    border-bottom-style: groove;
    background-color: transparent;
    outline: none !important;
    /*border-radius: 0;*/
  }
  input.text-line:focus {
    border-color: none;
    box-shadow: none;
  }
    /* Chrome, Safari, Edge, Opera */
  input::-webkit-outer-spin-button,
  input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }

  /* Firefox */
  input[type=number] {
    -moz-appearance: textfield;
  }
  #upload-bs, #view-bs {
    cursor: pointer;
  }
  #input-upload-bs {
    display:none;
  }
  #beg_bal {
    font-weight: 500;
  }
  .select2-selection__rendered {
    line-height: 5 !important;
  }
  .select2-container .select2-selection--single {
    height: calc(3.5rem + 2px) !important;
  }
  .select2-selection__arrow {
    height: calc(3.5rem + 2px) !important;
  }
  .ending_bal {
    background-color: #d9e7f3;
  }
  #dt-bank-transactions .dtfc-fixed-left {
    z-index: 5 !important;
    background:  #fff;
  }
</style>
@endsection

@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="col-12 mb-3" id="filter-zone">
      <div class="card">
        <form action="{{-- {{ route('deep.bank-transactions') }} --}}" method="GET">
        @csrf
          <div class="card-body px-3">
            <div class="row">
              <div class="col-4">
                <div class="form-floating">
                  <select class="form-select filter-select" name="filter_bank_account" id="filter_bank_id" aria-label="Select Bank Account">
                    <option value="" selected disabled>--</option>
                    @foreach($bankAccounts as $bankAcct)
                    <option>{{ $bankAcct->bank_filter }}</option>
                    @endforeach
                  </select>
                  <label for="filter_bank_id">Bank Account</label>
                </div>
              </div>
              <div class="col-4">
                <div class="form-floating mb-3">
                  <select class="form-select select2" name="filter_year" id="filter_year" aria-label="Select Year">
                    <option>--</option>
                    <option>2022</option>
                    <option>2021</option>
                  </select>
                  <label for="filter_year">Year</label>
                </div>
              </div>
              <div class="col-4">
                <div class="form-floating mb-3">
                  <input type="text" name="daterange" class="form-control daterange" id="filter_date" autocomplete="off">
                  <label for="filter_date">Transaction Date</label>
                </div>
              </div>
            </div>
            <div class="row align-items-center">
              <div class="col">
                <h3><i class="ti ti-filter"></i> Bank Transaction Filter</h3>
              </div>
              <div class="col-auto">
                <button type="reset" class="btn btn-secondary">
                  Reset
                </button>
                <button type="submit" class="btn btn-primary">
                  Generate
                </button>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>

   <!-- ========================================================================
      // ==
      // == TO INPUT BEGINNING BAL
      // ==
      // ======================================================================== -->

    <div class="col-6 mb-3">
      <div class="card">
        <div class="card-body d-flex">
          <div class="d-flex text-primary fw-bold my-2 me-5" style="font-size: 0.89rem">Beginning Balance: </div>
          <div class="fs-3 ms-auto me-2 w-50">
            <input type="number" class="form-control text-line" name="beg_bal" placeholder="Add Bank Beginning Balance">
          </div>
          <a href="#" class="btn btn-primary btn-pill">
           Save
          </a>
        </div>
      </div>
    </div>

    <!-- ========================================================================
      // == END
      // ======================================================================== -->


   <!-- ========================================================================
      // ==
      // == WITH BEGINNING BAL
      // ==
      // ======================================================================== -->

   {{--  <div class="col-6 mb-3">
      <div class="card">
        <div class="card-body d-flex">
          <div class="text-primary fs-3 fw-bold me-5">Beginning Balance: </div>
          <div id="beg_bal" class="fs-3 ms-auto me-2">{{monefy(33728.94)}}</div>
          <a class="fs-3 edit-bal" href=""><i class="ti ti-edit"></i></a>
        </div>
      </div>
    </div> --}}

    <!-- ========================================================================
      // == END
      // ======================================================================== -->

    <div class="col-6 mb-3">
      <div class="card">
        <div class="card-body d-flex">
          <div class="text-primary fw-bold my-2 me-5" style="font-size: 0.89rem">
            <a href="" id="view-bs-files" data-bs-toggle="modal" data-bs-target="#bs-files-list">
              <i class="ti ti-eye me-2"></i>View All Bank Statement Attachments
            </a>
          </div>
        </div>
      </div>
    </div>

    <div class="col-sm-12 mb-3">
      <div class="card">
        <div class="card-body">
          <table id="dt-bank-transactions" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
            <thead>
              <tr>
                <th id="checksort-rem" class="w-1" style="background: #fff; color: #206bc4;">
                  <input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record">
                </th>
                <th style="background: #fff; color: #206bc4;">Bank Code</th>
                <th style="background: #fff; color: #206bc4;">Trans Date</th>
                <th style="background: #fff; color: #206bc4;">Description</th>
                <th style="background: #fff; color: #206bc4;">Withdrawal</th>
                <th style="background: #fff; color: #206bc4;">Deposit</th>
                <th style="background: #fff; color: #206bc4;">Balance</th>
                <th style="background: #fff; color: #206bc4;">Remarks</th>
                <th style="background: #fff; color: #206bc4;">Reference ID</th>
                <th style="background: #fff; color: #206bc4;">Source Docs</th>
                <th style="background: #fff; color: #206bc4;">VAT Input</th>
                <th style="background: #fff; color: #206bc4;">VAT Output</th>
                {{-- <th style="background: #fff; color: #206bc4;">Tags</th> --}}
                <th style="background: #fff; color: #206bc4;">Created At</th>
                <th style="background: #fff; color: #206bc4;"></th>
              </tr>
            </thead>
            <tbody id="entitybody">
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <!-- Left Side End -->
  </div>
</div>
@endsection

@section('offcanvas')
<div class="modal modal-blur fade" id="batch-delete" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <form id="batch-approve-form" action="{{-- {{ route('deep.bank-transactions.batchDelete') }} --}}" method="POST" enctype="multipart/form-data">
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
    <form action="" id="update-form" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PATCH')
      <input type="text" name="organization_id" value="{{ auser()->active_organization_id }}" hidden>
      <div>
        <div class="mb-3">
          <label class="form-label">Bank Code</label>
          {{-- <input type="text" class="form-control" name="bank_code"
          placeholder="Bank Code" value="BDO4335PHP0000015" readonly=""> --}}
          <select class="basic" name="bank_account_id" id="bank_account_id">
            @foreach($bankAccounts as $account)
              <option value="{{ $account->id }}">
                {{ $account->label }} <span class="text-muted">({{ $account->account_num }})</span>
              </option>
            @endforeach
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label required">Transaction Date</label>
          <div class="row mx-1">
            <input type="date" class="form-control
            @error('date') is-invalid @enderror" 
            name="date" 
            required value="{{ date('Y-m-d') }}">
            {{-- <select type="text" class="form-select col me-2" placeholder="Select a date" id="select-users" value="">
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
            </select> --}}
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
        {{-- <div class="mb-3">
          <label class="form-label">Reference ID</label>
          <input type="text" class="form-control" name="ref_id" placeholder="Reference ID">
        </div> --}}
        <div class="mb-3">
          <label class="form-label">Source Document</label>
          <input type="file" class="form-control" name="source_doc">
        </div>
        <div class="mb-3">
          <label class="form-label">VAT Input</label>
          <input type="number" class="form-control" name="vat_input" placeholder="VAT Input">
        </div>
        <div class="mb-5">
          <label class="form-label">VAT Output</label>
          <input type="number" class="form-control" name="vat_output" placeholder="VAT Output">
        </div>
        {{-- <div class="mb-5">
          <label class="form-check form-switch">
            <input class="form-check-input" type="checkbox">
            <span class="form-check-label">Set as Ending Balance</span>
          </label>
        </div> --}}
      </div>
      <div class="d-flex align-items-end my-3">
        <button type="submit" class="btn btn-primary me-2">
          Save
        </button>
        <a href="#" class="btn btn-light me-2"  data-bs-dismiss="modal">
          Cancel
        </a>
      </div>
    </form>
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

<div class="modal modal-blur fade" id="bs-files-list" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="bs-files-list">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Bank Statements Files</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <!-- ========================================================================
        // == EMPTY STATE - No files uploaded yet
        // ======================================================================== -->
          <div class="empty">
            <div class="mb-4">
              <img src="{{ asset('assets/illustrations/undraw_quitting_time_dm8t.svg') }}" height="128" alt="">
            </div>
            <p class="empty-title">No attachments found</p>
            <p class="empty-subtitle text-muted">
              No bank statement files are uploaded yet for this bank.
            </p>
          </div>
        <!-- ========================================================================
        // == END EMPTY STATE
        // ======================================================================== -->

        <!-- ========================================================================
        // == WITH FILES LIST
        // ======================================================================== -->       
        {{-- <div class="scroll-track-visible ms-3">      
          <div class="mb-2">
            <a href="" id="bs-file-item" target="_blank">
              <i class="ti ti-file-text me-2"></i>OCT_BDO-Bank-Statements
            </a>
          </div>
          <div class="mb-2">
            <a href="" id="bs-file-item" target="_blank">
              <i class="ti ti-file-text me-2"></i>NOV_BDO-Bank-Statements
            </a>
          </div>
          <div class="mb-2">
            <a href="" id="bs-file-item" target="_blank">
              <i class="ti ti-file-text me-2"></i>DEC_BDO-Bank-Statements
            </a>
          </div>
        </div> --}}
        <!-- ========================================================================
        // == END WITH FILES LIST
        // ======================================================================== -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
@endsection

@section('modals')
{{-- modal for delete --}}
<x-modal.delete id="delete-modal" form="delete-form">
</x-modal.delete>
{{-- end of modal for delete --}}
@endsection

@section('vendor-scripts')
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script src="{{asset('doi/js/vendors/dropdown-hover.js')}}"></script>
<script src="{{ asset('doi/js/vendors/sweet-alert2/sweetalert2.min.js')}}"></script>
<script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/rowgroup/1.0.2/js/dataTables.rowGroup.min.js"></script>
<script src="https://cdn.datatables.net/plug-ins/1.12.1/sorting/natural.js"></script>
<script src="https://cdn.datatables.net/fixedcolumns/4.2.1/js/dataTables.fixedColumns.min.js"></script>
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
@endsection

@section('page-scripts')
<script src="{{ asset('doi/js/scripts/interface/plugins/sweet-alert2.js')}}"></script>
<script src="{{asset('doi/js/scripts/forms/select2.js')}}"></script>
<script>
  $(document).ready(function() {
    $(".basic").select2({
      dropdownAutoWidth: true,
      width: '100%'
    });
  });
</script>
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
$(document).ready( function () {
  var table = $('.zero-configuration').DataTable( {
     //  processing: true,
     //  serverSide: true,
     //  ajax: 'asset('doi/json/dt-ra.json'',
    ajax: {
      // url: '{{ asset('doi/json/bank-transactions.json') }}',
      url:"{{ route('deep.bank-transactions.fetch') }}",
      type:"POST",
      data:{_token:"{{ csrf_token() }}"},
      dataType: "json",
      },
      order: [[2, 'asc']],
      columns: [
        { "data": "id" },
        { "data": "code" },
        { "data": "date" },
        { "data": "desc" },
        { "data": "withdrawal" },
        { "data": "deposit" },
        { "data": "balance" },
        { "data": "remarks" },
        { "data": "bank_account_id" },
        { "data": "source_doc" },
        { "data": "vat_input" },
        { "data": "vat_output" },
        { "data": "created_at" },
        { "data": "id" }
      ],
      scrollX: true,
      fixedColumns: {
        left: 4
      },
      rowGroup: {
        startRender: function ( rows, group ) {
          return $('<tr>')
            // ========================================================================
            // ==
            // == Empty Upload and For confirmation
            // ==
            // ========================================================================
            .append( `<td colspan="14" style="background-color:#d9e7f3;">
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
            // ==
            // == Confirmed BEB and Attached Bank Statement State
            // ==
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
        dataSrc: 'date'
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
        {
          targets: 9,
          render: function(data, type, full, meta) {
              return '<a href="#">' + data + '</a>';
          }
        },
        { orderable: false, targets: [3,4,5,6,7,8] },
        { className: 'dt-body-right bordered', targets: [4,5,6,9,10,11] },
        { className: 'bordered', targets: [3] },
        // { visible: false, targets: [8,9] },
        {
          // Actions
          targets: -1,
          searchable: false,
          title: 'Actions',
          orderable: false,
          render: function (data, type, full, meta) {
            return (
              `<span class="text-nowrap">
                <a class="me-1 edit-record"data-bs-toggle="offcanvas" 
                  href="#addBankTrans" data-id="` + full['id'] + `"><i class="ti ti-edit"></i>
                </a>
                <a class="delete-record me-1" data-bs-target="#delete-modal" data-bs-toggle="modal"
                  href="javascript:void(0);" data-url="`+ route('deep.bank-transactions.destroy', full['id']) +`"><i class="ti ti-trash"></i></a>
              </span>
              <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover"><i class="ti ti-dots-vertical"></i>
              </a>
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
                <li><a class="dropdown-item" href="javascript:void(0);">Separated link</a>
                </li>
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
        <a class="btn btn-outline-primary" href="{{-- route('deep.reports.calf-xlsx') --}}">
          <i class="ti ti-database-export me-1"></i> Export
        </a>
      </li>
    </ul>
    `;
    var tool = `
    <ul class="list-inline mb-0">
        <li class="list-inline-item mx-0">
          <a class="btn btn-outline-primary store-record" data-bs-toggle="offcanvas" href="#addBankTrans" role="button" aria-controls="#addBankTrans">
            <i class="ti ti-plus"></i> Create
          </a>
        </li>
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
<script>
  $(document).on('click', '.store-record', function () {
    var url = route('deep.bank-transactions.store');
    $('input[name="_method"]').val('POST'); //Remove PATCH method
    $('#update-form').attr('action',url);

    //Clears out the whole inputs in the form
    $(':input','#update-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>

<script>
  $(document).on('click', '.edit-record', function () {
    var id = $(this).data('id');
    var url = route('deep.bank-transactions.update',id);
    $('#update-form').attr('action',url);
    //Fetch the json data
    $.get(route('deep.bank-transactions.edit', id), function (data) {
      $('input[name="date"]').val(data.formattedDate);
      $('textarea[name="desc"]').val(data.desc);
      $('input[name="withdrawal"]').val(data.withdrawal);
      $('input[name="deposit"]').val(data.deposit);
      $('input[name="balance"]').val(data.balance);
      $('textarea[name="remarks"]').val(data.remarks);
      $('input[name="vat_input"]').val(data.vat_input);
      $('input[name="vat_output"]').val(data.vat_output);
      $('#bank_account_id').val([data.bank_account_id]);
      $('#bank_account_id').trigger('change');
    });
  });
</script>
@endsection