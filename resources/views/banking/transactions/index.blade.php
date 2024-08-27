@extends('_layouts.'.userside())

@section('title', 'Bank Transactions')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css">
<link href="https://cdn.datatables.net/rowgroup/1.0.2/css/rowGroup.dataTables.min.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="https://unpkg.com/@tabler/core@1.0.0-beta10/dist/css/tabler-flags.min.css">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/vendors/dropzone/dropzone.min.css')}}">
<link rel="stylesheet" href="{{ asset('doi/css/styles/interface/plugins/sweetalert2.min.css')}}">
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
  .fw-500{
   font-weight: 500;
  }
  .import-details-wrapper{
    max-height: 200px;
    height: 200px;
    overflow-y: scroll;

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
                  <input type="hidden" name="rec_bank_account" id="rec_bank_account" value="{{ $bankAcct->id }}">
                  <select class="form-select filter-select" name="bank_account_id" id="sel_bank_account" aria-label="Select Bank Account">
                    <option value="" selected disabled>--</option>
                    @foreach($bankAccounts as $acct)
                    <option data-filter="{{$acct->bank_filter}}" value="{{ encrypt($acct->id) }}" {{ $acct->id == $bankAcct->id? 'selected':'' }}>{{ $acct->bank_filter }}</option>
                    @endforeach
                  </select>
                  <label for="sel_bank_account">Bank Account</label>
                </div>
              </div>
              <div class="col-2 me-0">
                <div class="form-floating">
                  <select class="form-select select2" name="year" id="sel_year" aria-label="Select Year">
                    <option>--</option>
                    <option value="2026" @selected($year == 2026)>2026</option>
                    <option value="2025" @selected($year == 2025)>2025</option>
                    <option value="2024" @selected($year == 2024)>2024</option>
                    <option value="2023" @selected($year == 2023)>2023</option>
                    <option value="2022" @selected($year == 2022)>2022</option>
                    <option value="2021" @selected($year == 2021)>2021</option>
                    <option value="2020" @selected($year == 2020)>2020</option>
                    <option value="2019" @selected($year == 2019)>2019</option>
                    <option value="2018" @selected($year == 2018)>2018</option>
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
  <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
  @include('_partials.error-alert')
  @include('_partials.warning-alert')
  @include('_partials.danger-alert')
  @include('_partials.info-alert')
</div>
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
              @if($bankAcct->latestEntry->status == 'confirmed')
                <span class="text-blue">Confirmed Balance:</span>
              @else
                <span class="text-blue">{{ $bankAcct->balances()->count() > 1? 'Running': 'Beginning' }} Balance:</span>
              @endif
              <span class="text-azure">{{ date('F j, Y', strtotime($acctDate)) }}</span>
              <a class="fs-3 edit-bal" id="view-balance-history" data-bs-toggle="modal" data-bs-target="#balance-history"><i class="ti ti-list-search" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="View Account Balance History"></i></a>
            </div>
            <div id="beg_bal" class="fs-3 ms-auto me-2">
              {{ $bankAcct->currency->symbol }}
              <span id="current_bal">{{ format2dec($acctBalance) }}
              </span>
            </div>
            {{-- @if($bankAcct->beginning_entry)
              <a class="fs-3 me-1 edit-bal" href="" data-bs-toggle="modal" data-bs-target="{{ $bankAcct->balances()->count() > 1? '#modal-editcb' : '#modal-editbb'}}">
                <i class="ti ti-edit" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Edit Latest Running Balance"></i>
              </a>
            @else
              <a class="fs-3 me-1 edit-bal" href="" data-bs-toggle="modal" data-bs-target="#modal-editbb">
                <i class="ti ti-edit" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Edit Beginning Balance"></i>
              </a>
            @endif --}}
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
    <div class="col-sm-12 mb-3">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6">
              <div class="d-flex mb-1">
                <div class="dropdown me-1">
                  <a name="perPage" href="#" class="btn dropdown-toggle" data-bs-toggle="dropdown">Per page {{ request('perPage', '20') }}</a>
                  <div class="dropdown-menu">
                    <a class="dropdown-item" href="{{ appendQueryParams(['perPage' => '10']) }}" @selected(request('perPage', 20) == 10)>10</a>
                    <a class="dropdown-item" href="{{ appendQueryParams(['perPage' => '20']) }}" @selected(request('perPage', 20) == 20)>20</a>
                    <a class="dropdown-item" href="{{ appendQueryParams(['perPage' => '50']) }}" @selected(request('perPage', 20) == 50)>50</a>
                    <a class="dropdown-item" href="{{ appendQueryParams(['perPage' => '100']) }}" @selected(request('perPage', 20) == 100)>100</a>
                  </div>
                </div>
                <button type="button" class="btn btn-outline-primary mx-1" id="filter-btn">
                  <i class="ti ti-filter icon me-0"></i>
                </button>
                @can('export bank-transactions')
                  <a data-bs-toggle="modal" data-bs-target="#entity-export" class="btn btn-outline-primary mx-1">
                    <i class="ti ti-database-export me-1"></i> Export
                  </a>
                @endcan
                @can('import bank-transactions')
                  <a data-bs-toggle="modal" data-bs-target="#entity-import" class="btn btn-outline-primary mx-1">
                    <i class="ti ti-database-import me-1"></i> Import
                  </a>
                @endcan
              </div>
            </div>
            <div class="col">
              <div class="d-flex justify-content-lg-end mb-1">
                {{-- @include('_partials.forms.search', ['retains_query' => true]) --}}

                {{-- START OF SEARCH COMPONENT --}}
                <div class="search-categories">
                  <form id="search-model" >
                    <span class="input-icon">
                      @foreach (request()->query() as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                      @endforeach
                      <input id="indexSearch" type="text" class="form-control" placeholder="Search…" name="search" value="{{ request()->search ?? '' }}">
                      <span class="input-icon-addon me-3">
                        <!-- Download SVG icon from http://tabler-icons.io/i/search -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="10" cy="10" r="7" /><line x1="21" y1="21" x2="15" y2="15" /></svg>
                      </span>
                    </span>
                  </form>
                </div>
                {{-- END OF SEARCH COMPONENT --}}
                @can('create bank-transactions')
                <div class="dropdown mx-1">
                  <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
                    <i class="ti ti-plus me-1"></i> Create Entry
                  </button>
                  <div class="dropdown-menu dropdown-menu-end">
                    <a href="#" class="dropdown-item store-record" data-bs-toggle="modal" data-bs-target="#addBankTrans" onclick="toggleDeposit()">
                      <i class="ti ti-chart-arrows-vertical me-2"></i> Deposit
                    </a>
                    <a href="#" class="dropdown-item store-record" data-bs-toggle="modal" data-bs-target="#addBankTrans" onclick="toggleWithdrawal()">
                      <i class="ti ti-chart-arrows me-2"></i> Withdrawal
                    </a>
                  </div>
                </div>
                @endcan
                @canany(['export bank-transactions', 'batch-delete bank-transactions'])
                <div class="dropdown mx-1">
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
                      data-id="{{ $bankAcct->id }}"
                      id="datePeriod_btn"
                      >
                      <i class="ti ti-calendar-plus me-2"></i> Upload by Date Period
                    </a>
                    {{-- <a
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
                    </a> --}}
                  </div>
                </div>
                @endcan
              </div>
            </div>
          </div>
          @include('banking.transactions.table')
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('modals')
  <div class="modal modal-right large fade" id="addBankTrans" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="addBankTransLabel">Add Bank Transaction</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="" class="needs-validation" novalidate id="update-form" method="POST" enctype="multipart/form-data">
            <div class="modal-body">
              @csrf
              @method('PATCH')
              <input type="hidden" name="bank_account_id" id="account_id" value="{{ $bankAcct->id }}">
              <div>
                <input type="hidden" name="txntype" id="txntype">
                <div class="mb-3">
                  <label class="form-label">Bank Code</label>
                  <h4 class="bank_filter">{{ $bankAcct->bank_filter }}</h4>
                </div>
                <div class="mb-3">
                  <label class="form-label required">Transaction Date</label>
                  <div class="row mx-1">
                      <input type="date" class="form-control
                      @error('date') is-invalid @enderror"
                      name="date"
                      id="date"
                      required value="{{ date('Y-m-d') }}"
                      data-bind='value: date'>
                      @include('_partials.validation', [
                        'invalid' => 'enter date'
                      ])
                  </div>
                </div>
                <div class="mb-3">
                  <label class="form-label required">Description</label>
                  <textarea class="form-control" id="description-field" name="desc" rows="2" placeholder="Description" required></textarea>
                  @include('_partials.validation', [
                    'invalid' => 'enter description'
                  ])
                </div>
                <div class="mb-3" id="withdrawal-div" style="display: none;">
                  <label class="form-label required">Withdrawal</label>
                  <input type="text" id="withdrawal-field" step="0.01" data-bind='value: withdrawal' class="maskedInput form-control" placeholder="Withdrawal" data-hidden-input="amount_withdrawal" required>
                  <input type="hidden" id="amount_withdrawal" name="withdrawal" />
                  @include('_partials.validation', [
                    'invalid' => 'enter amount to withdraw'
                  ])
                </div>
                <div class="mb-3" id="deposit-div" style="display: none;">
                  <label class="form-label required">Deposit</label>
                  <input type="text" id="deposit-field" step="0.01" data-bind='value: deposit' class="maskedInput form-control" placeholder="Deposit" data-hidden-input="amount_deposit" required>
                  <input type="hidden" id="amount_deposit" name="deposit" />
                  @include('_partials.validation', [
                    'invalid' => 'enter amount to deposit'
                  ])
                </div>
                <div class="mb-3">
                  <label class="form-label required">Balance</label>
                  <input type="text" step="0.01" id="balance-field" class="maskedInput form-control" placeholder="Balance" data-hidden-input="amount_balance" required>
                  <input type="hidden" id="amount_balance" name="balance" data-bind='value: balance' />
                  @include('_partials.validation', [
                    'invalid' => 'enter balance'
                  ])
                </div>
                <div class="mb-3">
                  <label class="form-label">Related Document Type</label>
                  <select class="form-select" id="related-select" name="transaction_type">
                    <option value="">Choose...</option>
                    <option value="Invoice">Invoice</option>
                    <option value="OtherInflow">OtherInflow</option>
                    <option value="PaymentRequest">Payment Request</option>
                    <option value="BudgetAllocation">Budget Allocation</option>
                  </select>
                  @include('_partials.validation', [
                    'invalid' => 'select related module type'
                  ])
                </div>
                <div class="mb-3">
                  <label class="form-label">Related Document No.</label>
                  <select class="form-select select-code" id="related-code" name="transaction_code">
                  </select>
                  @include('_partials.validation', [
                    'invalid' => 'select related module no.'
                  ])
                </div>
                <div class="mb-3">
                  <label class="form-label">Remarks</label>
                  <textarea class="form-control" id="remarks-field" name="remarks" rows="2" placeholder="Remarks"></textarea>
                </div>
                <div class="mb-3">
                  <label class="form-label">Reference ID</label>
                  <input type="text" class="form-control" id="reference-field" name="reference" placeholder="Reference ID">
                </div>
                <div class="mb-3">
                  <label class="form-label">Source Document</label>
                    <input type="file" class="form-control" name="source_doc[]" multiple max="5" accept="image/png, image/jpeg, .pdf">
                </div>
                <div class="mb-3">
                  <label class="form-label">VAT Input</label>
                  <input type="text" step="0.01" id="vat-in-dis" class="maskedInput form-control" placeholder="VAT Input" data-hidden-input="vat_input">
                  <input type="hidden" id="vat_input" name="vat_input" />
                </div>
                <div class="mb-3">
                  <label class="form-label">VAT Output</label>
                  <input type="text" step="0.01" id="vat-out-dis" class="maskedInput form-control" placeholder="VAT Output" data-hidden-input="vat_output">
                  <input type="hidden" id="vat_output" name="vat_output" />
                </div>
                @if($acct->isForeign())
                <div class="mb-5">
                  <label class="form-label">Conversion Rate</label>
                  <input type="text" step="0.01" id="conversion-rate-field" class="maskedInput form-control" placeholder="Conversion Rate" data-hidden-input="conversion_rate">
                  <input type="hidden" id="conversion_rate" name="conversion_rate" />
                  @include('_partials.validation', [
                    'invalid' => 'enter conversion rate'
                  ])
                </div>
                @endif
              </div>
              <div class="modal-footer p-0">
                <button type="button" class="btn btn-light flex-grow-1 me-2"  data-bs-dismiss="modal">
                  Cancel
                </button>
                <button type="submit" class="btn btn-primary flex-grow-1">
                  Save
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
  </div>
  @include('_partials.modals.batch-delete', ['url' => route(userside(). '.bank-transactions.batchDelete')])
  @include('_partials.modals.delete', ['entity' => 'Bank Transaction'])

  <div class="modal modal-blur fade" id="entity-import" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      @livewire('b-t-import')
    </div>
  </div>

  <div class="modal modal-blur fade" id="entity-export" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
      <form id="batch-import-form" action="{{ route(userside(). '.bank-transactions.export') }}" method="POST" enctype="multipart/form-data">
      @csrf
        <div class="modal-content">
          @livewire('b-t-export')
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
            <form id="modal-confirm-form" class="needs-validation" novalidate
              action="{{ route(userside(). '.bank-accounts.confirm') }}"
              method="POST">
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
            <form id="modal-unconfirm-form" action="{{ route(userside(). '.bank-accounts.unconfirm') }}" method="POST">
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

  {{-- <div class="modal modal-blur fade" id="balance-history" tabindex="-1" role="dialog" aria-hidden="true">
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
  </div> --}}

  <div class="modal modal-blur fade" id="balance-history" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="balance-history">
      @livewire('bank-balance', ['bankAccountId' => $bankAcct->id])
    </div>
  </div>

  <div class="modal modal-blur fade" id="bs-files-list" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="bs-files-list">
      @livewire('bank-statement', ['bankAccountId' => $bankAcct->id])
    </div>
  </div>

  <div class="modal modal-blur fade" id="modal-editbb" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Set Beginning Balance</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="{{ route(userside(). '.bank-accounts.updateBeginning') }}" method="POST">
          @csrf
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Bank Code</label>
              <input type="hidden" name="bank_account_id" value="{{ encrypt($bankAcct->id) }}">
              <h4 class="bank_filter">{{ $bankAcct->bank_filter }}</h4>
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
              <label class="form-label required">Balance ({{ $bankAcct->currency->iso_code }})</label>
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
        <form action="{{ route(userside(). '.bank-accounts.updateCurrent') }}" method="POST">
          @csrf
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Bank Code</label>
              <input type="hidden" name="bank_account_id" value="{{ encrypt($bankAcct->id) }}">
              <h4 class="bank_filter">{{ $bankAcct->bank_filter }}</h4>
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
              <label class="form-label required">Balance ({{ $bankAcct->currency->iso_code }})</label>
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

  <div class="modal modal-blur fade" id="entity-activity-logs" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="entity-activity-logs">
      <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Activity Log</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="scroll-track-visible ms-3">
            @livewire('activity-log.activity-logs')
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
  <script src="https://cdn.datatables.net/plug-ins/1.12.1/sorting/natural.js"></script>
  <script src="{{asset('doi/js/vendors/dropzone/dropzone.min.js')}}"></script>

@endsection

@section('page-scripts')
  @include('_partials.calendar-js')
  <script src="{{ asset('doi/js/scripts/interface/plugins/sweet-alert2.js')}}"></script>
  @include('_partials.validation-js')
  @include('_partials.checkbox-js')
  @include('_partials.modals.batch-delete-js')
  @include('_partials.modals.delete-js')
  @include('_partials.jshelpers.currency-format-js')
  @include('_partials.forms.search-js')
  @include('_partials.amount-masking-js')
  <script>
    $(document).ready(function() {
      $(".banksel").select2({
        placeholder: "Select Bank",
        dropdownAutoWidth: true,
        allowClear: true,
        width: '100%',
        dropdownParent: $('#addBankTrans')
      });
  });
  </script>
  <script type="text/javascript">
    $(document).on('click', '#filter-btn', function () {
      $("#filter-zone").toggle();
    });
  </script>

  <script>
    $(document).ready(function() {
      $('#related-code').select2({
          placeholder: "Select a related document number",
          dropdownAutoWidth: true,
          allowClear: true,
          width: '100%',
          dropdownParent: $('#addBankTrans')
      });

      $('#related-select').on('change', function() {
          var transactionType = $(this).val();
          var url = '';

          switch(transactionType) {
            case 'Invoice':
                url = '{{ route("invoices.pluck") }}';
                break;
            case 'OtherInflow':
                url = '{{ route("other-inflows.pluck") }}';
                break;
            case 'PaymentRequest':
                url = '{{ route("payment-requests.pluck") }}';
                break;
            case 'BudgetAllocation':
                url = '{{ route("budget-allocations.pluck") }}';
                break;
            default:
                url = '';
          }

          if (url !== '') {
            $.ajax({
                url: url,
                type: 'GET',
                success: function(data) {
                  var $select = $('#related-code');
                  $select.empty();
                  $select.append('<option></option>'); // Add placeholder option
                  $.each(data, function(key, value) {
                      $select.append('<option value="' + value.id + '">' + value.text + '</option>');
                  });
                  // Trigger select2 to refresh options
                  $select.trigger('change');

                    // If editing, set the value of related-code
                    if (window.editingData) {
                      $('#related-code').val(window.editingData.transactionable_code).trigger('change');
                      window.editingData = null; // Clear the data once used
                  }
                },
                error: function(xhr, status, error) {
                  console.error('AJAX Error: ', status, error);
                }
            });
          } else {
            var $select = $('#related-code');
            $select.empty();
            $select.append('<option></option>'); // Add placeholder option
            $select.trigger('change'); // Refresh select2 options
          }
      });
    });
  </script>

  <script>
    $(document).ready(function() {
        $('#related-select').change(function() {
            var relatedCode = $('#related-code');
            if ($(this).val()) {
                relatedCode.attr('required', 'required');
            } else {
                relatedCode.removeAttr('required');
            }
        });
    });
  </script>

  <script>
  $('#sel_bank_account').on('change', function (data) {
    var cipher = $('#sel_bank_account').find(":selected").val();
    $('#selform').attr('action', route('{{ userside() }}' + '.bank-transactions.index', cipher))
    $('#selform').submit()
  })

  $('#sel_year').on('change', function (data) {
    var cipher = $('#sel_bank_account').find(":selected").val();
    var year = $('#sel_year').find(":selected").val();
    var actionUrl = route('{{ userside() }}' + '.bank-transactions.index', cipher) + '?year=' + year;

    if(year < moment().year()) {
      $('<input>').attr({
        type: 'hidden',
        name: 'startDate',
        value: year + '-1-1'
      }).appendTo('#selform');

      $('<input>').attr({
        type: 'hidden',
        name: 'endDate',
        value: year + '-12-31'
      }).appendTo('#selform');
    }

    $('#selform').attr('action', actionUrl)
    $('#selform').submit()
  })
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

        $.get(route('{{ userside() }}' + '.bank-transactions.fetchDayTransactions', [bankAccount, bebdate]), function (data) {
          const transactions = data.transactions;
          $('#bebdate_label').text('Transaction Date: ' + data.transactions[0].formattedDate);
          const selectElement = document.getElementById("transactionDropdown");
          selectElement.innerHTML = '';
          transactions.forEach(transaction => {
            const option = document.createElement("option");
            var formatter = new Intl.NumberFormat('en-US', {
              style: 'decimal',
              minimumFractionDigits: 2,
              maximumFractionDigits: 2,
            });
            option.value = transaction.code;
            option.text = `${transaction.code}: ` + data.currency + `` + formatter.format(transaction.balance);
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

  <script type="text/javascript">
    function toggleWithdrawal(){
      $('#withdrawal-div').show();
      $('#deposit-div').hide();
      $('#addBankTransLabel').text('Add Withdrawal Transaction');
      $('#txntype').val('withdrawal');
      $("#withdrawal-field").prop('required',true);
      $("#deposit-field").prop('required',false);

      var optionsWithdraw = [
        { value: '', text: 'Select Module' },
        { value: 'PaymentRequest', text: 'Payment Request' },
        { value: 'BudgetAllocation', text: 'Budget Allocation' },
      ];

      function populateSelect(options) {
        var $select = $('#related-select');
        $select.empty();
        $.each(options, function(index, option) {
            $select.append($('<option></option>').attr('value', option.value).text(option.text));
        });
      }
      populateSelect(optionsWithdraw);
    }

    function toggleDeposit(){
      $('#withdrawal-div').hide();
      $('#deposit-div').show();
      $('#addBankTransLabel').text('Add Deposit Transaction');
      $('#txntype').val('deposit');
      $("#withdrawal-field").prop('required',false);
      $("#deposit-field").prop('required',true);

      var optionsDeposit = [
        { value: '', text: 'Select Module' },
        { value: 'Invoice', text: 'Invoice' },
        { value: 'OtherInflow', text: 'Other Inflow' },
      ];

      function populateSelect(options) {
        var $select = $('#related-select');
        $select.empty();
        $.each(options, function(index, option) {
            $select.append($('<option></option>').attr('value', option.value).text(option.text));
        });
      }
      populateSelect(optionsDeposit);
    }
  </script>
  <script>
    $(document).on('click', '.store-record', function () {
      var url = route('portal.bank-transactions.store');
      $('input[name="_method"]').val('POST'); //Remove PATCH method
      $('#update-form').attr('action',url);
      $('#date').attr('readonly',false);

      //Clears out the whole inputs in the form
      $(':input','#update-form')
        .not(':button, :submit, :reset, :hidden')
        .val('')
        .prop('checked', false)
        .prop('selected', false);

      $("#description-field").val('');
      $("#remarks-field").val('');
      $("#reference-field").val('');

      $('#deposit-field').val('').trigger('input');
      $('#withdrawal-field').val('').trigger('input');
      $('#amount_withdrawal').val('');
      $('#balance-field').val(null);
      $('#vat-in-dis').val(null).trigger('input');
      $('#vat-out-dis').val(null).trigger('input');
      $('#amount_deposit').val('');
      $('#amount_balance').val('');
      $('#related-select').val('').trigger('change');
      $('#related-code').val('').trigger('change');
      $('#conversion-rate-field').val('{{ $conversionRate }}').trigger('input');
    });
  </script>

  <script>
    var globalId;
    $(document).on('click', '.edit-record', function () {
      globalId = $(this).data('id');
      var url = route('{{ userside() }}' + '.bank-transactions.update',globalId);
      $('#update-form').attr('action',url);
      $('#update-form').find('input[name=_method]').val('PATCH');
      $('#date').attr('readonly',true);
      //Fetch the json data
      $.get(route('{{ userside() }}' + '.bank-transactions.edit', globalId), function (data) {
        $('input[name="date"]').val(data.formattedDate).trigger('input');
        $('textarea[name="desc"]').val(data.desc);

        // $('#balance-field').val(data.balance);
        // updateMaskedInput($('#balance-field'));
        $('textarea[name="remarks"]').val(data.remarks);
        $('#vat-in-dis').val(data.vat_input).trigger('input');
        $('#vat-out-dis').val(data.vat_output).trigger('input');
        $('input[name="reference"]').val(data.reference);
        $.get(route('conversion.fetch', data.formattedDate), function (data) {
            $('#conversion-rate-field').val(data.rate).trigger('input');
        });
        if(data.withdrawal){
          toggleWithdrawal();
          $('#withdrawal-field').val(data.withdrawal).trigger('input');
          $('#addBankTransLabel').text('Edit Withdrawal Transaction');
          $('#deposit-field').val('');
        }
        if(data.deposit){
          toggleDeposit();
          $('#deposit-field').val(data.deposit).trigger('input');
          $('#addBankTransLabel').text('Edit Deposit Transaction');
          $('#withdrawal-field').val('');
        }
        if(data.module_name){
          window.editingData = data;
          $('#related-select').val(data.module_name).trigger('change');
          // $('#related-code').val(data.transactionable_code).trigger('change');
        } else {
          $('#related-select').val('');
          $('#related-code').val('').trigger('change');
        }
      })
    });
  </script>

  <script type="text/javascript">
    $(document).on('click', '#modal-confirm-btn', function () {
      $.ajax({
        url: $('#modal-confirm-form').attr('action'),
        type: 'POST',
        data: {
          _token: '{{ csrf_token() }}',
          beb_date: $('#beb_date').val(),
          bank_account_id: $('#bank_account_idx').val(),
          trans_code: $('#transactionDropdown').val()
        },
        success: function(response) {
          $('#modal-confirm-beb').modal('hide');
          if(response.type == 'success') {
            window.location.reload();
            let alert = document.getElementById("alert-success")
            alert.classList.remove("d-none");
            document.getElementById("success-msg").innerHTML = response.msg + ',' + 'Success!'
            setTimeout(function() {
              alert.classList.add('fade-out');
            }, 1100);
          } else {
            flashAlert(`${response.msg}, 'Error!'`);
          }
        },
        error: function(jqXHR, textStatus, errorThrown) {
          flashAlert(`Error with confirming bank ending balance.., 'Error!'`);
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
          _token: '{{ csrf_token() }}',
          beb_date: $('#beb_datex').val(),
          bank_account_id: $('#bank_account_idxx').val()
        },
        success: function(response) {
          $('#modal-unconfirm-beb').modal('hide');
          window.location.reload();
          let alert = document.getElementById("alert-success")
          alert.classList.remove("d-none");
          document.getElementById("success-msg").innerHTML = response.msg + ','+'Success!'
          setTimeout(function() {
            alert.classList.add('fade-out');
          }, 1100);
        },
        error: function(jqXHR, textStatus, errorThrown) {
          flashAlert(`Error with removing bank ending balance.., 'Error!'`);
        }
      });
    });
  </script>
  <script>
    $(document).on('click','#uploadBank',function(e){
      $('#cipher_code').val($(this).data('id'));
      $('#group_date').val($(this).data('group'));
      $('#group_datex').html($(this).data('group'));
      let bank_id = $('#cipher_code').val();
      myDropzone.options.url = route('{{ userside() }}' + '.bank-transactions.uploadStatement', bank_id);
    });
  </script>
  <script>
    $(document).on('click','#datePeriod_btn',function(e){
      $('.cipher_code').val($(this).data('id'));
      let bank_id = $('.cipher_code').val();
      myDropzone2.options.url = route('{{ userSide() }}' + '.bank-transactions.multipleUpload', bank_id);
    });
  </script>

  <script>
    var ViewModel = function() {
      var self = this;
      this.date = ko.observable();
      this.previousBalance = ko.observable();
      this.date.subscribe(function (dateData) {
        var bank_account_id = $('#account_id').val();
        if (dateData) {
          $.ajax({
            url: route('previousBalance.fetch', {id:bank_account_id ,date:dateData,code:globalId}),
            method: 'GET',
            dataType: 'json',
            success: function (data) {
              if(data.transaction){
                // previousBalance = data.transaction.balance;
                if(data.type){
                  self.previousBalance(data.transaction.previousBalance)
                }
                else{
                  self.previousBalance(data.transaction.balance)
                }
              }
            },
            error: function (error) {
              console.error(error);
            }
          });

          $.ajax({
            url: route('conversion.fetch', {date: dateData}),
            method: 'GET',
            dataType: 'json',
            success: function (data) {
              if(data.rate) {
                $('#conversion-rate-field').val(data.rate).trigger('input');
              } else {
                $('#conversion-rate-field').val('').trigger('input');
              }
            },
            error: function (error) {
              console.error(error);
            }
          })
        }
      });

      this.withdrawal = ko.observable();
      this.deposit = ko.observable();

      $(document).on('click', '.store-record', function () {
        self.date('{{ date('Y-m-d') }}');
        self.withdrawal(null);
        self.deposit(null);
        $('#balance-field').val(null).trigger('input');
      });

      $(document).on('click', '.edit-record', function () {
        $.get(route('{{ userside() }}' + '.bank-transactions.edit', globalId), function (data) {
          //Withdraw
          self.withdrawal(data.withdrawal);
          $('#withdrawal-field').val(data.withdrawal).trigger('input');

          //deposit
          self.deposit(data.deposit);
          $('#deposit-field').val(data.deposit).trigger('input');

          self.previousBalance(data.previousBalance)
        });
      });

      this.balance = ko.pureComputed(function() {
        // Parse input values to numbers or default to 0 if they are non-numeric or empty
        var withdrawalValue = parseFloat((this.withdrawal() || '0').replace(/,/g, ''));
        var depositValue = parseFloat((this.deposit() || '0').replace(/,/g, ''));
        var type = $('#txntype').val();

        // Perform the arithmetic operation
        var balance = (self.previousBalance() - withdrawalValue + depositValue).toFixed(2);
        if(balance < 0 && type == 'withdrawal'){
          var errorToast = `
          <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" >
                <div class="d-flex">
                <div class="me-1">
                    <i class="ti ti-alert-circle icon"></i>
                </div>
                <div id="error-msg" class="error-msg">
                  Your withdrawal amount exceeds your balance
                </div>
                </div>
                <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
          `;
          $('#alert-con').append(errorToast);
          $('#balance-field').val(null).trigger('input');
          return null;
        }
        //Display balance value
        $('#balance-field').val(balance).trigger('input');
        return balance;
      }, this);
    };

    ko.applyBindings(new ViewModel());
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
      acceptedFiles: 'application/pdf,image/png,image/jpeg',
      init: function(){
        var dzClosure = this;
        //every upload of file will create a form
        this.on("addedfile", file => {
          if(file.size > (1024 * 1024 * 5)) // not more than 5mb and will remove the files
          {
            $('#uploadFile').modal('hide');
            var errorToast = `
            <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" >
                  <div class="d-flex">
                  <div class="me-1">
                      <i class="ti ti-alert-circle icon"></i>
                  </div>
                  <div id="error-msg" class="error-msg">
                    Please upload less than 5MB
                  </div>
                  </div>
                  <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
              </div>
            `;
            $('#alert-con').append(errorToast);
            this.removeAllFiles(true);
          }
        });
        $(".submit-all").click(function (e) {
          e.preventDefault();
          dzClosure.processQueue();
        });
        this.on('maxfilesexceeded',file=>{
          $('#uploadFile').modal('hide');
          var errorToast = `
          <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" >
              <div class="d-flex">
              <div class="me-1">
                <i class="ti ti-alert-circle icon"></i>
              </div>
              <div id="error-msg" class="error-msg">
                Max File to upload Exceeded only 1 file only please
              </div>
              </div>
              <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
          </div>
          `;
          $('#alert-con').append(errorToast);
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
          window.location.reload();
          let alert = document.getElementById("alert-success")
          alert.classList.remove("d-none");
          document.getElementById("success-msg").innerHTML = 'Successfully Uploaded Bank Statement'
          setTimeout(function() {
            alert.classList.add('fade-out');
          }, 1100);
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

        });
      }
    };
    //let id = $('#cipher_code').val();
    var myDropzone = new Dropzone("div#myDropzone", myDropzoneOptions);
    var myDropzone2 = new Dropzone("div#myDropzone2", myDropzoneOptions);

    Dropzone.autoDiscover = false;
  </script>

  <script>
    $(function () {
      // Get the start date from the request or use the first day of the current month
      let momentStart = '{{ request()->get("startDate") }}';
      if (!momentStart) {
          momentStart = moment().startOf('month').format('YYYY-MM-DD');
      }

      // Get the end date from the request or use today's date
      let momentEnd = '{{ request()->get("endDate") }}';
      if (!momentEnd) {
          momentEnd = moment().endOf('month').format('YYYY-MM-DD');
      }

      // $('#sel_txn_daterange').daterangepicker();
      $('#sel_txn_daterange').daterangepicker({
        startDate: moment(momentStart, "YYYY-MM-DD"),
        endDate: moment(momentEnd, "YYYY-MM-DD")
      }, function (start, end, label) {
        var newParameter1 = 'startDate';
        var parameterValue1 = start.format('YYYY-MM-DD');


        var newParameter2 = 'endDate';
        var parameterValue2 = end.format('YYYY-MM-DD');

        $('<input>').attr({
          type: 'hidden',
          name: 'startDate',
          value: parameterValue1
        }).appendTo('#selform');

        $('<input>').attr({
          type: 'hidden',
          name: 'endDate',
          value: parameterValue2
        }).appendTo('#selform');

        $('#selform').submit()
      })
    })
  </script>
@endsection
