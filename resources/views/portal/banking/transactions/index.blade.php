@extends('_layouts.portal')

@section('title', 'Bank Transactions')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css">
<link href="https://cdn.datatables.net/rowgroup/1.0.2/css/rowGroup.dataTables.min.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="https://unpkg.com/@tabler/core@1.0.0-beta10/dist/css/tabler-flags.min.css">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/vendors/dropzone/dropzone.min.css')}}">
<link rel="stylesheet" href="{{ asset('doi/css/styles/interface/plugins/sweetalert2.min.css')}}">
<link rel="stylesheet" href="extensions/fixed-columns/bootstrap-table-fixed-columns.css">
<script src="extensions/fixed-columns/bootstrap-table-fixed-columns.js"></script>
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<style type="text/css">
  th:last-child, td:last-child {
    padding-right: 0 !important;
    width: 60px;
  }
  table#dt-bank-trans tbody tr:hover,
  #dt-bank-trans tr:hover > .dtfc-fixed-left {
    background-color: #f0f6fc; !important;
    z-index: 555;
  }
  table#dt-bank-trans tr.group-start > td {
    padding-top: 0.6rem !important;
    padding-bottom: 0.6rem !important;
  }
  table#dt-bank-trans tr:not(.group-start) > td {
    padding-top: 0.5rem !important;
    padding-bottom: 0.5rem !important;
  }
  td.bordered {
    /*border-right: 0.1rem solid #a4d2f7;#a5d2f8;*/
    border-right: 0.1rem solid #d9e7f3;
  }
  th.dtfc-fixed-left:last-child {
    border-right: 1px solid red !important;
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
  #dt-bank-trans .dtfc-fixed-left {
    z-index: 5;
    background-color: #fff;
  }
  a.file-attach {
    text-decoration: none;
    font-size: 1rem;
  }
  td.bank-desc {
    width: 20px !important;
    z-index: 999;
  }
</style>
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      <div class="col-12 mb-3" id="filter-zone">
        <form id="selform" action="" method="GET">
        @csrf
            <div class="row">
              <div class="col-5 me-0">
                <div class="form-floating">
                  <input type="hidden" name="rec_bank_account" id="rec_bank_account" value="{{ $latestAcct->id }}">
                  <select class="form-select filter-select" name="bank_account_id" id="sel_bank_account" aria-label="Select Bank Account">
                    <option value="" selected disabled>--</option>
                    @foreach($bankAccounts as $bankAcct)
                    <option data-filter="{{$bankAcct->bank_filter}}" value="{{ $bankAcct->id }}" {{ $latestAcct->id == $bankAcct->id? 'selected':'' }}>{{ $bankAcct->bank_filter }}</option>
                    @endforeach
                  </select>
                  <label for="sel_bank_account">Bank Account</label>
                </div>
              </div>
              <div class="col-2 me-0">
                <div class="form-floating">
                  <select class="form-select select2" name="year" id="sel_year" aria-label="Select Year">
                    <option>--</option>
                    <option value="2026" {{ $year == 2026? 'selected':'' }}>2026</option>
                    <option value="2025" {{ $year == 2025? 'selected':'' }}>2025</option>
                    <option value="2024" {{ $year == 2024? 'selected':'' }}>2024</option>
                    <option value="2023" {{ $year == 2023? 'selected':'' }}>2023</option>
                    <option value="2022" {{ $year == 2022? 'selected':'' }}>2022</option>
                    <option value="2021" {{ $year == 2021? 'selected':'' }}>2021</option>
                    <option value="2020" {{ $year == 2020? 'selected':'' }}>2020</option>
                    <option value="2019" {{ $year == 2019? 'selected':'' }}>2019</option>
                    <option value="2018" {{ $year == 2018? 'selected':'' }}>2018</option>
                  </select>
                  <label for="sel_year">Year</label>
                </div>
              </div>
              <div class="col-5">
                <div class="form-floating">
                  <input type="text" name="sel_txn_daterange" class="form-control daterange" id="sel_txn_daterange" autocomplete="off">
                  <label for="sel_txn_daterange">Transaction Date</label>
                </div>
              </div>
            </div>
        </form>
    </div>
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  <div class="row">

   <!-- ========================================================================
      // ==
      // == TO INPUT BEGINNING BAL
      // ==
      // ======================================================================== -->

    {{-- <div class="dip-link col-md-6 mb-3 d-flex align-items-stretch">
      <div class="card dip-item w-100">
        <div class="card-body d-flex flex-column">
          <div class="d-flex align-items-center">
            <div class="text-primary fw-bold me-5" style="font-size: 0.89rem">Beginning Balance: </div>
            <div class="fs-3 ms-auto me-2 w-50">
              <input type="number" class="form-control text-line" name="beg_bal" placeholder="Add Bank Beginning Balance">
            </div>
            <a href="#" class="btn btn-primary btn-pill">
             Save
            </a>
          </div>
        </div>
      </div>
    </div> --}}

    <!-- ========================================================================
      // == END
      // ======================================================================== -->


   <!-- ========================================================================
      // ==
      // == WITH BEGINNING BAL
      // ==
      // ======================================================================== -->
    <div class="dip-link col-md-6 mb-3 d-flex align-items-stretch">
      <div class="card dip-item w-100">
        <div class="card-body d-flex flex-column">
          <div class="my-2 d-flex align-items-center">
            <div class="fw-bold" style="font-size: 0.89rem">
              @if($latestAcct->latestEntry->status == 'confirmed')
                <span class="text-blue">Confirmed Balance:</span>
              @else
                <span class="text-blue">{{ $latestAcct->balances()->count() > 1? 'Running': 'Beginning' }} Balance:</span>
              @endif
              <span class="text-azure">{{ date('F j, Y', strtotime($acctDate)) }}</span>
              <a class="fs-3 edit-bal" id="view-balance-history" data-bs-toggle="modal" data-bs-target="#balance-history"><i class="ti ti-list-search" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="View Account Balance History"></i></a>
            </div>
            <div id="beg_bal" class="fs-3 ms-auto me-2">
              {{ $latestAcct->currency->symbol }}
              <span id="current_bal">{{ format2dec($acctBalance) }}
              </span>
            </div>
            @if($latestAcct->beginning_entry)
              <a class="fs-3 me-1 edit-bal" href="" data-bs-toggle="modal" data-bs-target="{{ $latestAcct->balances()->count() > 1? '#modal-editcb' : '#modal-editbb'}}">
                <i class="ti ti-edit" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Edit Latest Running Balance"></i>
              </a>
            @else
              <a class="fs-3 me-1 edit-bal" href="" data-bs-toggle="modal" data-bs-target="#modal-editbb">
                <i class="ti ti-edit" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Edit Beginning Balance"></i>
              </a>
            @endif
          </div>
        </div>
      </div>
    </div>
    <!-- ========================================================================
      // == END
      // ======================================================================== -->

    <div class="dip-link col-md-6 mb-3 d-flex align-items-stretch">
      <div class="card dip-item w-100">
        <div class="card-body d-flex flex-column">
          <div class="my-2 d-flex align-items-center">
            <a href="" id="view-bs-files" class="text-blue fw-bold my-auto" data-bs-toggle="modal" data-bs-target="#bs-files-list" style="font-size: 0.89rem">
              <i class="ti ti-eye me-2"></i>View All Bank Statement Attachments
            </a>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col">
        <div class="d-flex">
          <div class="dropdown mx-1">
            <a href="#" class="btn dropdown-toggle" data-bs-toggle="dropdown">Per page</a>
            <div class="dropdown-menu">
              <a class="dropdown-item" href="#">20</a>
              <a class="dropdown-item" href="#">50</a>
              <a class="dropdown-item" href="#">100</a>
            </div>
          </div>
          <button type="button" class="btn btn-outline-primary mx-1" id="filter-btn">
            <i class="ti ti-filter icon me-0"></i>
          </button>
          @can('export banktransactions')
            <a class="btn btn-outline-primary mx-1" href="{{ route('portal.reports.transactions-xlsx') }}">
              <i class="ti ti-database-export me-1"></i> Export
            </a>
          @endcan
          @can('import banktransactions')
            <a data-bs-toggle="modal" data-bs-target="#entity-import" class="btn btn-outline-primary mx-1">
              <i class="ti ti-database-import me-1"></i> Import
            </a>
          @endcan
          @can('export banktransactions')
          <div class="dropdown mx-1">
            <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
              <i class="ti ti-plus me-1"></i> Create Entry
            </button>
            <div class="dropdown-menu dropdown-menu-end">
              <a class="dropdown-item store-record  " data-bs-toggle="offcanvas" href="#addBankTrans" onclick="toggleDeposit()" role="button" aria-controls="#addBankTrans">
                <i class="ti ti-chart-arrows-vertical me-2"></i> Deposit
              </a>
              <a class="dropdown-item store-record" data-bs-toggle="offcanvas" href="#addBankTrans" onclick="toggleWithdrawal()" role="button" aria-controls="#addBankTrans" id="withdrawal-link">
                <i class="ti ti-chart-arrows me-2"></i> Withdrawal
              </a>
            </div>
          </div>
          @endcan
        </div>
      </div>
      <div class="col">
        <div class="d-flex flex-row-reverse">
          @canany(['export banktransactions', 'batch-delete banktransactions'])
          <div class="dropdown">
            <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
              <i class="ti ti-command me-1"></i> Bulk Actions
            </button>
            <div class="dropdown-menu dropdown-menu-end">
              <a class="dropdown-item" data-bs-target="#batch-delete" data-bs-toggle="modal">
                <i class="ti ti-trash me-2"></i> Delete Selected
              </a>
              <a
                class="dropdown-item"
                data-bs-target="#datePeriod"
                data-bs-toggle="modal"
                data-id="`+ bankAcctId +`"
                id="datePeriod_btn"
                >
                <i class="ti ti-calendar-plus me-2"></i> Upload by Date Period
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
          </div>
          @endcan
        </div>
      </div>
    </div>


    <div class="col-sm-12 mb-3">
      <div class="card">
        <div class="card-body">
          {{-- <table id="dt-bank-trans" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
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
                <th style="background: #fff; color: #206bc4;">Source <br/ >Docs</th>
                <th style="background: #fff; color: #206bc4;">VAT Input</th>
                <th style="background: #fff; color: #206bc4;">VAT Output</th>
                <th style="background: #fff; color: #206bc4;">Created At</th>
                <th style="background: #fff; color: #206bc4;"></th>
              </tr>
            </thead>
            <tbody id="entitybody">
            </tbody>
          </table> --}}
          @include('portal.banking.transactions.table')
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="addBankTrans" aria-labelledby="addBankTransLabel">
  <div class="offcanvas-header">
    <h2 class="offcanvas-title" id="addBankTransLabel">Add Bank Transaction</h2>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <form action="" id="update-form" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PATCH')
      <input type="hidden" name="bank_account_id" value="{{ $latestAcct->id }}">
    <div>
      <input type="hidden" name="txntype" id="txntype">
      <div class="mb-3">
        <label class="form-label">Bank Code</label>
        <h4 class="bank_filter">{{ $latestAcct->bank_filter }}</h4>
      </div>
      <div class="mb-3">
        <label class="form-label required">Transaction Date</label>
        <div class="row mx-1">
            <input type="date" class="form-control
            @error('date') is-invalid @enderror"
            name="date"
            id="date"
            required value="{{ date('Y-m-d') }}">
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label required">Description</label>
         <textarea class="form-control" name="desc" rows="2" placeholder="Description"></textarea>
      </div>
      <div class="mb-3" id="withdrawal-div" style="display: none;">
        <label class="form-label required">Withdrawal</label>
        <input type="number" id="withdrawal-field" step="0.01" class="form-control" name="withdrawal" placeholder="Withdrawal">
      </div>
      <div class="mb-3" id="deposit-div" style="display: none;">
        <label class="form-label required">Deposit</label>
        <input type="number" id="deposit-field" step="0.01" class="form-control" name="deposit" placeholder="Deposit">
      </div>
      <div class="mb-3">
        <label class="form-label required">Balance</label>
        <input type="number" step="0.01" id="balance" class="form-control" name="balance" placeholder="Balance">
      </div>
      <div class="mb-3">
        <label class="form-label">Remarks</label>
         <textarea class="form-control" name="remarks" rows="2" placeholder="Remarks"></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Reference ID</label>
        <input type="text" class="form-control" name="reference" placeholder="Reference ID">
      </div>
      <div class="mb-3">
        <label class="form-label">Source Document</label>
          <input type="file" class="form-control" name="source_doc[]" multiple max="5">
      </div>
      <div class="mb-3">
        <label class="form-label">VAT Input</label>
        <input type="number" step="0.01" class="form-control" name="vat_input" placeholder="VAT Input">
      </div>
      <div class="mb-5">
        <label class="form-label">VAT Output</label>
        <input type="number" step="0.01" class="form-control" name="vat_output" placeholder="VAT Output">
      </div>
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
@endsection

@section('modals')
@include('_partials.modals.batch-delete', ['url' => route('portal.bank-transactions.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Bank Transaction'])

<div class="modal modal-blur fade" id="entity-import" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <form id="batch-import-form" action="{{ route('portal.bank-transactions.import') }}" method="POST" enctype="multipart/form-data">
    @csrf
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-primary"></div>
        <div class="modal-body text-center py-4">
          <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
          <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-primary icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
            <path d="M14 3v4a1 1 0 0 0 1 1h4"></path>
            <path d="M5 13v-8a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2h-5.5m-9.5 -2h7m-3 -3l3 3l-3 3"></path>
         </svg>
          <h3>Import a xlsx format file.</h3>
          <div class="modal-body">
            <div class="input-group custom-file-button">
              <label class="input-group-text" for="inputGroupFile"><i class="ti ti-cloud-upload icon"></i></label>
              <input type="file" class="form-control" name="importfile" id="inputGroupFile">
              <input type="hidden" name="bank_account_id" value="{{ vaultin($latestAcct->id) }}">
            </div>
            <small class="text-muted form-text">Please upload file less than 25 MB.</small>
        </div>
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                  Cancel
                </a></div>
              <div class="col"><button type="submit" class="btn btn-primary w-100" data-bs-dismiss="modal">
                  <i class="ti ti-file-import me-1"></i> Upload
                </button></div>
            </div>
          </div>
        </div>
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
          <form id="modal-confirm-form" class="needs-validation" novalidate action="{{ route('portal.bank-accounts.confirm') }}" method="POST">
            @csrf
            <input type="hidden" name="beb_date" id="beb_date">
            <input type="hidden" name="bank_account_id" id="bank_account_idx">
            <div class="mb-3">
              <label class="form-label required" id="bebdate_label">Transactions for </label>
              <select class="form-control" name="trans_code" id="transactionDropdown" required>
                <option value="" disabled>Select</option>
              </select>
              <div class="valid-feedback">
                Looks good!
              </div>
              <div class="invalid-feedback">
                Please select transaction entry
              </div>
            </div>
            <div class="row">
              <div class="col-auto">
                <a href="#" class="btn w-100" data-bs-dismiss="modal">
                  Cancel
                </a>
             </div>
              <div class="col">
                <button type="button" id="modal-confirm-btn" class="btn btn-success w-100">
                Yes, I confirm all entries
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal modal-blur fade" id="modal-unconfirm-beb" tabindex="-1" role="dialog" aria-hidden="true">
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
          <form id="modal-unconfirm-form" action="{{ route('portal.bank-accounts.unconfirm') }}" method="POST">
            @csrf
            <input type="hidden" name="beb_date" id="beb_datex">
            <input type="hidden" name="bank_account_id" id="bank_account_idxx">
            <div class="row">
              <div class="col-auto">
                <a href="#" class="btn" data-bs-dismiss="modal">
                  Cancel
                </a>
              </div>
              <div class="col">
                <button type="button" id="modal-unconfirm-btn" class="btn btn-success w-100">
                  Yes, undo confirmation
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal modal-blur fade" id="balance-history" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable" role="balance-history">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Balance History</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="text-center none" id="loader">
          <div class="spinner-grow text-blue" role="status"></div>
        </div>
        <div class="scroll-track-visible ms-3" id="balance-history-list">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn" data-bs-dismiss="modal">Close</button>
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
        <div class="text-center none" id="loader2">
          <div class="spinner-grow text-blue" role="status"></div>
        </div>
        <div class="scroll-track-visible ms-3" id="bank-statement-list">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<div class="modal modal-blur fade" id="modal-editbb" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Set Beginning Balance</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('portal.bank-accounts.updateBeginning') }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Bank Code</label>
            <input type="hidden" name="bank_account_id" value="{{ vaultin($latestAcct->id) }}">
            <h4 class="bank_filter">{{ $latestAcct->bank_filter }}</h4>
          </div>
          <div class="mb-3">
            <label class="form-label required">Balance Date</label>
            <div class="row mx-1">
                <input type="date" class="form-control
                @error('date') is-invalid @enderror"
                name="date" required value="{{ $acctDate }}">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label required">Balance ({{ $latestAcct->currency->iso_code }})</label>
            <input type="number" id="modal-bb-balance" step="0.01" class="form-control" name="balance" placeholder="Balance" value="{{ $acctBalance }}">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn me-auto" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal modal-blur fade" id="modal-editcb" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Set Current Balance</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('portal.bank-accounts.updateCurrent') }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Bank Code</label>
            <input type="hidden" name="bank_account_id" value="{{ vaultin($latestAcct->id) }}">
            <h4 class="bank_filter">{{ $latestAcct->bank_filter }}</h4>
          </div>
          <div class="mb-3">
            <label class="form-label required">Balance Date</label>
            <div class="row mx-1">
                <input type="date" class="form-control
                @error('date') is-invalid @enderror"
                name="date" required value="{{ $acctDate }}">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label required">Balance ({{ $latestAcct->currency->iso_code }})</label>
            <input type="number" id="modal-bb-balance" step="0.01" class="form-control" name="balance" placeholder="Balance" value="{{ $acctBalance }}">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn me-auto" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Upload Bank Statement -->
<div class="modal fade scroll-out align-top" id="uploadFile" tabindex="-1" role="dialog" aria-labelledby="overlayInviteUsersLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable short">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="overlayInviteUsersLabel"><i class="ti ti-user-plus icon"></i> Upload Bank Statement</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="scroll-track-visible">
          <h4>Uploading on Date: <span id="group_datex"></span> </h4>
          <form class="needs-validation upload-file"
          id="upload-bank" novalidate action="" method="POST"
          enctype="multipart/form-data">
            <input type="text" name="code" id="cipher_code" hidden>
            <input type="text" name="group_date" id="group_date" hidden>
            <div class="row">
              <div class="col-12 mb-3">
                <label class="form-label required">Bank Statement File</label>
                <div class="dropzone" id="myDropzone"></div>
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Reference</label>
                  <input type="text" class="form-control" name="ref" id="mref" placeholder="Reference">
                  <div class="valid-feedback">
                    Looks good!
                  </div>
                  <div class="invalid-feedback">
                    Please enter reference
                  </div>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Description</label>
                  <input type="text" class="form-control" name="description" id="mdescription" placeholder="Description">
                  <div class="valid-feedback">
                    Looks good!
                  </div>
                  <div class="invalid-feedback">
                    Please enter description
                  </div>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Remarks</label>
                  <input type="text" class="form-control" name="remarks" id="mremarks" placeholder="Remarks">
                  <div class="valid-feedback">
                    Looks good!
                  </div>
                  <div class="invalid-feedback">
                    Please enter remarks
                  </div>
                </div>
              </div>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" id="submit-all" class="btn btn-primary submit-all">Upload</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- ===================================================================
  DATE PERIOD UPLOAD BANK STATEMENT
========================================================================-->

<div class="modal fade scroll-out align-top" id="datePeriod" tabindex="-1" role="dialog" aria-labelledby="overlayInviteUsersLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable short">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="overlayInviteUsersLabel"><i class="ti ti-user-plus icon"></i> Upload Bank Statement</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="scroll-track-visible">
          <form class="needs-validation upload-file"
          id="date-period-form" novalidate action="" method="POST"
          enctype="multipart/form-data">
            <input type="text" name="code" class="cipher_code" hidden>
            <div class="row">
              <div class="col-12 mb-3">
                <label class="form-label required">Bank Statement File</label>
                <div class="dropzone" id="myDropzone2"></div>
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Date</label>
                  <input type="text" name="group_date" class="form-control daterange" id="group_date2" autocomplete="off" required>
                  <div class="valid-feedback">
                    Looks good!
                  </div>
                  <div class="invalid-feedback">
                    Please enter date
                  </div>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Reference</label>
                  <input type="text" class="form-control" name="ref" id="mref2" placeholder="Reference">
                  <div class="valid-feedback">
                    Looks good!
                  </div>
                  <div class="invalid-feedback">
                    Please enter reference
                  </div>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Description</label>
                  <input type="text" class="form-control" name="description" id="mdescription2" placeholder="Description">
                  <div class="valid-feedback">
                    Looks good!
                  </div>
                  <div class="invalid-feedback">
                    Please enter description
                  </div>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Remarks</label>
                  <input type="text" class="form-control" name="remarks" id="mremarks2" placeholder="Remarks">
                  <div class="valid-feedback">
                    Looks good!
                  </div>
                  <div class="invalid-feedback">
                    Please enter remarks
                  </div>
                </div>
              </div>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" id="submit-all" class="btn btn-primary submit-all">Upload</button>
        </form>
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
<script src="https://cdn.datatables.net/plug-ins/1.12.1/sorting/natural.js"></script>
<script src="https://cdn.datatables.net/fixedcolumns/4.2.1/js/dataTables.fixedColumns.min.js"></script>
<script src="{{asset('doi/js/vendors/dropzone/dropzone.min.js')}}"></script>
<script src="extensions/fixed-columns/bootstrap-table-fixed-columns.js"></script>
@endsection

@section('page-scripts')
<script src="{{ asset('doi/js/scripts/interface/plugins/sweet-alert2.js')}}"></script>
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')
@include('_partials.jshelpers.currency-format-js')
<script>
  $(".banksel").select2({
    placeholder: "Select Bank",
    dropdownAutoWidth: true,
    allowClear: true,
    width: '100%',
    dropdownParent: $('#addBankTrans')
  });
</script>
@include('_partials.calendar-js')
<script type="text/javascript">
  $(document).on('click', '#filter-btn', function () {
    $("#filter-zone").toggle();
  });
</script>
<script>
$(document).ready(function(){
  xbank_account_id = $('#rec_bank_account').val();
  xyear = $('#sel_year').val();
  $('#dt-bank-trans').DataTable().destroy();
  load_table(xbank_account_id, xyear);
});

function formatDate(dateString) {
  const dateParts = dateString.split('-');
  const year = dateParts[0].slice(-2);
  const month = getMonthName(parseInt(dateParts[1]));
  const day = dateParts[2];
  return `${day}-${month}-${year}`;
}

function getMonthName(month) {
  const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  return monthNames[month - 1];
}

function load_table(xbank_account_id, xyear) {
  var table = $('#dt-bank-trans').removeAttr('width').DataTable( {
    ajax: {
      url:"{{ route('portal.bank-transactions.fetch') }}",
      type:"POST",
      data:{
        _token:"{{ csrf_token() }}",
        xbank_account_id: xbank_account_id,
        xyear: xyear,
      },
      dataType: "json",
      },
      order: [[2, 'asc'], [1, 'asc']],
      columns: [
        { "data": "id" },
        { "data": "code" },
        { "data": "date" },
        { "data": "desc" },
        { "data": "withdrawal" },
        { "data": "deposit" },
        { "data": "balance" },
        { "data": "remarks" },
        { "data": "reference" },
        { "data": "source_doc" },
        { "data": "vat_input" },
        { "data": "vat_output" },
        { "data": "created_at" },
        { "data": "id" },
      ],
      scrollX: true,
      fixedColumns: {
        left: 4
      },
      // autoWidth: false,
      rowGroup: {
        startRender: function (rows, group) {
          var bankStatementAttached = false;
          var confirmedBEB = false;
          var bankAcctId = $('#sel_bank_account').val();
          var that_data = null;
          rows.every(function () {
            var data = this.data();
            that_data = data;
            if(data.with_bank_statement){
              bankStatementAttached = true;
            }

            if (data.confirmed_beb) {
              confirmedBEB = true;
            }
            return true;
          });

          var beforeConfirm = '<div class="mx-3">' +
                          '<a data-beb_date="' + group + '" id="confirm-beb" class="text-yellow" data-bs-toggle="modal" data-bs-target="#modal-confirm-beb">' +
                            '<i class="ti ti-circle-dashed"></i>  Confirm BEB' +
                          '</a>' +
                        '</div>';

          var afterConfirm = '<div class="mx-3">' +
                        '<a href="#" data-beb_date="' + group + '" id="unconfirmed-beb" target="_blank" class="text-green" data-bs-toggle="modal" data-bs-target="#modal-unconfirm-beb">' +
                          '<i class="ti ti-circle-check"></i>  Confirmed BEB' +
                        '</a>' +
                      '</div>';
          var formattedDate = formatDate(group);
          var html = '<tr><td colspan="14" style="background-color:#d9e7f3">' +
                      '<div class="d-flex">' +
                        '<div>' + formattedDate + '</div>';

          if (bankStatementAttached) {
            html += '<div class="ms-auto">' +
                  '<a href="'+ route('portal.media-files.retrieve', that_data.bank_statement_file.uuid) +'" id="view-bs" target="_blank">' +
                    '<i class="ti ti-file-invoice"></i>  View Bank Statement' +
                  '</a>' +
                '</div>';

            if (confirmedBEB) {
              html += afterConfirm;
            } else {
              html += beforeConfirm;
            }
          } else {
            html += '<label id="upload-bs" class="ms-auto">' +
                      '<input id="input-upload-bs" type="file" style="display:none" />' +
                      '<a data-id="'+ bankAcctId +'" data-group="' + group + '" data-bs-toggle="modal" href="#uploadFile" role="button" class="text-muted" id="uploadBank">' +
                        '<i class="ti ti-upload"></i>  Upload Bank Statement' +
                      '</a></label>';
              if (confirmedBEB) {
                html += afterConfirm;
              } else {
                html += beforeConfirm;
              }
          }
          html += '</div>';
          html += '</td></tr>';
          return $(html).get(0);
        },
        dataSrc: 'date',
        sort: true,
        endRender: false,
      },
      dom: '<"row"<"col-12 col-md-4 d-flex justify-content-start"l<"ms-1 filtre">><"col-12 col-md-2"><"col-12 col-md-6 d-flex justify-content-end"<"me-1"f><"toolbar">>>t<"row"<"col-12 col-md-6"i><"col-12 col-md-6"p>>',
      pageLength: 50,
      columnDefs: [
        // { width: 100, targets: 3 },
        {
          targets: 0,
          orderable: false,
          searchable: false,
          checkboxes: true,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" value="'+ data +'">';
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
            if(data == 'None'){
              return '-';
            }
              return `<td class="text-center">
                <a href="`+ route('portal.media-files.retrieve', data.uuid) +`" class="file-attach" target="_blank">
                  <i class="ti ti-file" data-bs-toggle="tooltip" data-bs-placement="top" title="`  + data + `"></i>
                </a>
              </td>`;
          }
        },
        { orderable: false, targets: [3,4,5,6,7,8] },
        { className: 'dt-body-right bordered', targets: [4,5,6,10,11] },
        { className: 'bordered text-wrap', targets: [3] },
        { className: 'text-center', targets: [9] },
        {
          // Actions
          targets: -1,
          searchable: false,
          title: 'Actions',
          orderable: false,
          render: function (data, type, full, meta) {
            return (
              `
              @can('update banktransactions')
              <span class="text-nowrap"><a class="me-1 edit-record" data-bs-toggle="offcanvas" href="#addBankTrans"
               data-id="` + full['vaultInCode'] + `"><i class="ti ti-edit"></i></a>
              @endcan
              @can('delete banktransactions')
              <a class="delete-record me-1" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="`+ route('portal.bank-transactions.destroy', full['id']) + `"><i class="ti ti-trash"></i></a></span>
              @endcan
              `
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
                Click on <span class="text-primary"><i class="ti ti-plus"></i> Create Entry</span> button to add Bank Transactions.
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
      @can('export banktransactions')
      <li class="list-inline-item mx-0">
        <a class="btn btn-outline-primary" href="`+ route('portal.reports.transactions-xlsx') +`">
          <i class="ti ti-database-export me-1"></i> Export
        </a>
      </li>
      @endcan
      @can('import banktransactions')
      <li class="list-inline-item mx-0">
        <a data-bs-toggle="modal" data-bs-target="#entity-import" class="btn btn-outline-primary">
          <i class="ti ti-database-import me-1"></i> Import
        </a>
      </li>
      @endcan
    </ul>
    `;
    var bankAcctId = $('#sel_bank_account').val();
    var currentBalance = $('#current_bal').text();
    var tool = `
    <ul class="list-inline mb-0">
      @can('export banktransactions')
        <li class="list-inline-item mx-0">
          <div class="dropdown">
            <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
              <i class="ti ti-plus me-1"></i> Create Entry
            </button>
            <div class="dropdown-menu dropdown-menu-end">
              <a class="dropdown-item store-record" data-bs-toggle="offcanvas" href="#addBankTrans" onclick="toggleDeposit()" role="button" aria-controls="#addBankTrans">
                <i class="ti ti-chart-arrows-vertical me-2"></i> Deposit
              </a>
              <a class="dropdown-item store-record" data-bs-toggle="offcanvas" href="#addBankTrans" onclick="toggleWithdrawal()" role="button" aria-controls="#addBankTrans" id="withdrawal-link">
                <i class="ti ti-chart-arrows me-2"></i> Withdrawal
              </a>
            </div>
          </div>
        </li>
      @endcan
      @canany(['export banktransactions', 'batch-delete banktransactions'])
        <li class="list-inline-item mx-0">
          <div class="dropdown">
            <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
              <i class="ti ti-command me-1"></i> Bulk Actions
            </button>
            <div class="dropdown-menu dropdown-menu-end">
              <a class="dropdown-item" data-bs-target="#batch-delete" data-bs-toggle="modal">
                <i class="ti ti-trash me-2"></i> Delete Selected
              </a>
              <a
                class="dropdown-item"
                data-bs-target="#datePeriod"
                data-bs-toggle="modal"
                data-id="`+ bankAcctId +`"
                id="datePeriod_btn"
                >
                <i class="ti ti-calendar-plus me-2"></i> Upload by Date Period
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
          </div>
        </li>
        @endcan
      </ul>`;
      // Check if the current balance is 0.00
      if (currentBalance == 0.00) {
        // Disable the withdrawal link
        $('#withdrawal-link').prop('disabled');
      }
      $("div.toolbar").html(tool);
      $("div.filtre").html(filtre);
      $('div.dataTables_filter input').removeClass('form-control-sm');
      $('div.dataTables_length select').removeClass('form-control-sm form-select-sm');
      $('div.dataTables_filter').addClass('dtables-length');
};
</script>
<script type="text/javascript">
$(document).on('change', '#sel_bank_account', function() {
    $('#rec_bank_account').val($('#sel_bank_account').val());
    xbank_account_id = $('#rec_bank_account').val();
    xyear = $('#sel_year').val();

    $('#dt-bank-trans').DataTable().destroy();
    load_table(xbank_account_id, xyear);
    $('input[name=bank_account_id]').val($('#sel_bank_account').val());

    //Change Bank Filter in create
    var dropdown = document.getElementById("sel_bank_account");
    var selectedOption = dropdown.options[dropdown.selectedIndex];
    var customAttributeValue = selectedOption.dataset.filter;
    $('.bank_filter').html(customAttributeValue);

    fetchActiveBalance(xbank_account_id);
});
$(document).on('change', '#sel_year', function() {
    $('#rec_bank_account').val($('#sel_bank_account').val());
    xbank_account_id = $('#rec_bank_account').val();
    xyear = $('#sel_year').val();

    $('#dt-bank-trans').DataTable().destroy();
    load_table(xbank_account_id, xyear);

    // hidden input in form
    $('input[name=bank_account_id]').val($('#sel_bank_account').val());

    //Change Bank Filter in create
    var dropdown = document.getElementById("sel_bank_account");
    var selectedOption = dropdown.options[dropdown.selectedIndex];
    var customAttributeValue = selectedOption.dataset.filter;
    $('.bank_filter').html(customAttributeValue);

    fetchActiveBalance(xbank_account_id);
});
</script>
<script type="text/javascript">
  function fetchActiveBalance(acct_id){
    $.get(route('portal.bank-accounts.fetchBalance', acct_id), function (data) {
      var formatter = new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: data[1].iso_code,
      });
      $('#modal-bb-balance').val(data[0]);
      $('#beg_bal').text(formatter.format(data[0]));
    });
  }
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
  $('#modal-confirm-beb').on('show.bs.modal', function(e) {
    var link = $(e.relatedTarget),
      bebdate = link.data('beb_date'),
      bankAccount = $('#rec_bank_account').val(),
      modal = $(this);
      modal.find('#beb_date').val(bebdate);
      modal.find('#bank_account_idx').val(bankAccount);

      $.get(route('portal.bank-transactions.fetchDayTransactions', [bankAccount, bebdate]), function (data) {
        const transactions = data.transactions;
        $('#bebdate_label').text('Transaction Date: ' + data.transactions[0].formattedDate);
        const selectElement = document.getElementById("transactionDropdown");
        selectElement.innerHTML = '';
        transactions.forEach(transaction => {
          const option = document.createElement("option");
          option.value = transaction.code;
          option.text = `${transaction.code}: ` + formatCurrency(transaction.balance, data.currency);
          selectElement.appendChild(option);
        });

        if (transactions.length > 0) {
          selectElement.selectedIndex = transactions.length - 1;
        }
      });
  });
</script>

<script type="text/javascript">
  $('#modal-unconfirm-beb').on('show.bs.modal', function(e) {
    var link = $(e.relatedTarget),
      bebdate = link.data('beb_date'),
      modal = $(this);
      modal.find('#beb_datex').val(bebdate);
      modal.find('#bank_account_idxx').val($('#rec_bank_account').val());
  });
</script>

<script>
  $(document).on('click', '.store-record', function () {
    var url = route('portal.bank-transactions.store');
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

<script type="text/javascript">
  $(document).on('click', '#modal-confirm-btn', function () {
    $.ajax({
      url: $('#modal-confirm-form').attr('action'),
      type: 'POST',
      data: {
        _token: $('meta[name="csrf-token"]').attr('content'),
        beb_date: $('#beb_date').val(),
        bank_account_id: $('#bank_account_idx').val(),
        trans_code: $('#transactionDropdown').val()
      },
      success: function(response) {
        $('#modal-confirm-beb').modal('hide');
        if(response.type == 'success') {
          toastr.success(response.msg, 'Success!', { "progressBar": true });
          $('#dt-bank-trans').DataTable().destroy();
          load_table($('#rec_bank_account').val(), $('#sel_year').val());
        } else {
          toastr.error(response.msg, 'Error!', { "progressBar": false });
        }
      },
      error: function(jqXHR, textStatus, errorThrown) {
        toastr.error('Error with confirming bank ending balance..', 'Error!', { "progressBar": false });
      }
    });
  });
</script>

<script type="text/javascript">
  $(document).on('click', '#modal-unconfirm-btn', function () {
    $.ajax({
      url: $('#modal-unconfirm-form').attr('action'),
      type: 'POST',
      data: {
        _token: $('meta[name="csrf-token"]').attr('content'),
        beb_date: $('#beb_datex').val(),
        bank_account_id: $('#bank_account_idxx').val()
      },
      success: function(response) {
        $('#modal-unconfirm-beb').modal('hide');
        toastr.success(response.msg, 'Success!', { "progressBar": true });
        $('#dt-bank-trans').DataTable().destroy();
        load_table($('#rec_bank_account').val(), $('#sel_year').val());
      },
      error: function(jqXHR, textStatus, errorThrown) {
        toastr.error('Error with removing bank ending balance..', 'Error!', { "progressBar": true });
      }
    });
  });
</script>

<script>
  $(document).on('click', '.edit-record', function () {
    var id = $(this).data('id');
    var url = route('portal.bank-transactions.update',id);
    $('#update-form').attr('action',url);
    $('#update-form').find('input[name=_method]').val('PATCH');
    //Fetch the json data
    $.get(route('portal.bank-transactions.edit', id), function (data) {
      $('input[name="date"]').val(data.formattedDate);
      $('textarea[name="desc"]').val(data.desc);


      $('input[name="balance"]').val(data.balance);
      $('textarea[name="remarks"]').val(data.remarks);
      $('input[name="vat_input"]').val(data.vat_input);
      $('input[name="vat_output"]').val(data.vat_output);
      $('input[name="reference"]').val(data.reference);
      if(data.withdrawal){
        toggleWithdrawal();
        $('input[name="withdrawal"]').val(data.withdrawal);
        $('#addBankTransLabel').text('Edit Withdrawal Transaction');
        $('input[name="deposit"]').val('');
      }
      if(data.deposit){
        toggleDeposit();
        $('input[name="deposit"]').val(data.deposit);
        $('#addBankTransLabel').text('Edit Deposit Transaction');
        $('input[name="withdrawal"]').val('');
      }
    });
  });
</script>
<script type="text/javascript">
  function toggleWithdrawal(){
    $('#withdrawal-div').show();
    $('#deposit-div').hide();
    $('#addBankTransLabel').text('Add Withdrawal Transaction');
    $('#txntype').val('withdrawal');
    $("#withdrawal-field").prop('required',true);
    $("#deposit-field").prop('required',false);
  }

  function toggleDeposit(){
    $('#withdrawal-div').hide();
    $('#deposit-div').show();
    $('#addBankTransLabel').text('Add Deposit Transaction');
    $('#txntype').val('deposit');
    $("#withdrawal-field").prop('required',false);
    $("#deposit-field").prop('required',true);
  }
</script>
<script>
  $(document).on('click','#uploadBank',function(e){
    $('#cipher_code').val($(this).data('id'));
    $('#group_date').val($(this).data('group'));
    $('#group_datex').html($(this).data('group'));
    let bank_id = $('#cipher_code').val();
    myDropzone.options.url = route('portal.bank-transactions.uploadStatement', bank_id);
  });
</script>
<script>
  $(document).on('click','#datePeriod_btn',function(e){
    $('.cipher_code').val($(this).data('id'));
    let bank_id = $('.cipher_code').val();
    myDropzone2.options.url = route('portal.bank-transactions.multipleUpload', bank_id);

  });
</script>
<script>
  var myDropzoneOptions = {
    url: "#", // This will be the url where the action attribute
    autoProcessQueue: false, // false for autoprocessQueue since it will be use along with the other data
    addRemoveLinks: true, // This include the remove button
    parallelUploads: 1,
    maxFiles: 1,
    maxFilesize: 5, // MB
    paramName: "entity_upload_file", // this will be the parameter name of the dropzone
    headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" }, // generate another csrf_token as this is another url
    init: function(){
      var dzClosure = this;
      //every upload of file will create a form
      this.on("addedfile", file => {
        if(file.size > (1024 * 1024 * 5)) // not more than 5mb and will remove the files
        {
          $('#uploadFile').modal('hide');
          Swal.fire({
            title: "Error Occured",
            text: "Please upload less than 5MB",
            icon: "error",
            confirmButtonText: "Ok, I Understand!",
            reverseButtons: true,
          });
          this.removeAllFiles(true);
        }
      });
      $(".submit-all").click(function (e) {
        e.preventDefault();
        dzClosure.processQueue();
      });
      this.on('maxfilesexceeded',file=>{
        $('#uploadFile').modal('hide');
        Swal.fire({
          title: "Error Occured",
          text: "Max File to upload Exceeded only 1 file only please",
          icon: "error",
          confirmButtonText: "Ok, I Understand!",
          reverseButtons: true,
        });
        //resets the dropzone
        this.removeAllFiles(true);
      });
      //Gets triggered when submitted.
      dzClosure.on('sending', function(file, xhr, formData){
        //this will be sent in controllers along with the file
        let ref = document.getElementById('mref').value;
        let description = document.getElementById('mdescription').value;
        let remarks = document.getElementById('mremarks').value;
        let group_date = document.getElementById('group_date').value;
        formData.append('ref', ref);
        formData.append('description', description);
        formData.append('remarks', remarks);
        formData.append('group_date', group_date);

        let ref2 = document.getElementById('mref2').value;
        let description2 = document.getElementById('mdescription2').value;
        let remarks2 = document.getElementById('mremarks2').value;
        let group_date2 = document.getElementById('group_date2').value;
        formData.append('ref2', ref2);
        formData.append('description2', description2);
        formData.append('remarks2', remarks2);
        formData.append('group_date2', group_date2);
      });
      this.on("success", function (file, response) {
        this.removeAllFiles(true);
        toastr.success('Successfully Uploaded Bank Statement', 'Success!', { "progressBar": true });
        $('#uploadFile').modal('hide');
        $(':input','#upload-bank')
        .not(':button, :submit, :reset, :hidden')
        .val('')
        .prop('checked', false)
        .prop('selected', false);

        $('#datePeriod').modal('hide');
        $(':input','#date-period-form')
        .not(':button, :submit, :reset, :hidden')
        .val('')
        .prop('checked', false)
        .prop('selected', false);

        xbank_account_id = $('#rec_bank_account').val();
        xyear = $('#sel_year').val();

        $('#dt-bank-trans').DataTable().destroy();
        load_table(xbank_account_id, xyear);
      });
    }
  };
  //let id = $('#cipher_code').val();
  var myDropzone = new Dropzone("div#myDropzone", myDropzoneOptions);
  var myDropzone2 = new Dropzone("div#myDropzone2", myDropzoneOptions);

  Dropzone.autoDiscover = false;
</script>

<script>
  $(document).on('click','#view-balance-history', function(e){
    e.preventDefault();
    bank_account_id = $('#rec_bank_account').val();
    var htmlList ='';
    $.ajax({
      url: route('portal.bank-transactions.fetchBalanceHistory'),
      type: "POST",
      data:{
        bank_account_id: bank_account_id,
      },
      dataType:"json",
      beforeSend: function ()
      {
        $('#loader').show();
        $('#balance-history-list')[0].innerHTML = '';
      },
      success: function (response) {
        if(response.grouped.length != 0){
          for (var key in response.grouped) {
            htmlList += `<div class="group group-start">
                          <h4>`+ key +`</h4>
                        </div>`
            response.grouped[key].forEach(function(item) {
              htmlList += `<div class="mb-1">
                            <span>` + formatCurrency(item.balance, item.currency) + `</span>(` + item.status + ` balance)
                          </div>`
            });
          }
          $('#balance-history-list')[0].innerHTML = htmlList;
        }
        else{
          $('#balance-history-list')[0].innerHTML =
                `<div class="empty">
                  <div class="mb-4">
                    <img src="{{ asset('assets/illustrations/undraw_quitting_time_dm8t.svg') }}" height="128" alt="">
                  </div>
                  <p class="empty-title">No history found</p>
                  <p class="empty-subtitle text-muted">
                    No bank balance history found on this account.
                  </p>
                </div>`;
        }
      },
      complete: function() {
        $('#loader').hide();
      },
      error: function(data) {
        console.log('Error');
      }
    });
  });
</script>

<script>
  $(document).on('click','#view-bs-files', function(e){
    e.preventDefault();
    bank_account_id = $('#rec_bank_account').val();
    var htmlList ='';
    $.ajax({
      url: route('portal.bank-transactions.fetchBankStatement'),
      type: "POST",
      data:{
        xyear: $('#sel_year').val(),
        bank_account_id: bank_account_id,
      },
      dataType:"json",
      beforeSend: function ()
      {
        $('#loader2').show();
        $('#bank-statement-list')[0].innerHTML = '';
      },
      success: function (response) {
        if(response.grouped.length != 0){
          for (var key in response.grouped) {
            htmlList += `<div class="group group-start">
                          <h4>`+ key +`</h4>
                        </div>`
            response.grouped[key].forEach(function(item) {
              url = route('portal.media-files.retrieve', item.uuid);
              htmlList += `<div class="mb-2">
                            <a href="`+ url +`" id="bs-file-item" target="_blank">
                              <i class="ti ti-file-text me-2"></i>
                              `+ item.filename +`
                            </a>
                          </div>`
            });
          }
          $('#bank-statement-list')[0].innerHTML = htmlList;
        }
        else{
          $('#bank-statement-list')[0].innerHTML =
                `<div class="empty">
                  <div class="mb-4">
                    <img src="{{ asset('assets/illustrations/undraw_quitting_time_dm8t.svg') }}" height="128" alt="">
                  </div>
                  <p class="empty-title">No attachments found</p>
                  <p class="empty-subtitle text-muted">
                    No bank statement files are uploaded yet for this bank.
                  </p>
                </div>`;
        }

      },
      complete: function ()
      {
        $('#loader2').hide();
      },
      error: function(data){
        console.log('Error');
      }
    });
  });
</script>
@endsection
