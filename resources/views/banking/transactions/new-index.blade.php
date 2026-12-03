@extends('_layouts.portal')

@section('title', 'Bank Transactions')


@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/tabs.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
<style>
	#bank-views .nav-link.active { background: #fff !important }
	.checked-recon {
		background: var(--tblr-teal);
		padding: 2px 3px 0px 3px;
		border-radius: 20px;
	} 
	.checked-recon > i {
		font-size: 1.11em;
		color: white;
		font-weight: 800;
	}
	.fs-autogen { font-size: 1.12em; }
	.icon-copy {
		font-size:1.3em;
		font-weight: 200 !important;
	}
	#mdl-banktrans-info .list-group-item {
		background: transparent !important;
	}
	.fixed-footer {
	  position: sticky;
	  bottom: 0;
	  background-color: #fff; /* Match the modal's background */
	  z-index: 10; /* Ensure it stays above scrolling content */
	  border-top: 2px solid #ddd;
	}
</style>
@endsection

@section('header-actions')
  <div class="col-auto ms-auto mb-0">
    <div class="btn-list">
      <a data-bs-toggle="modal" data-bs-target="#entity-export" class="btn btn-outline-primary mx-1">Export</a>
      <a data-bs-toggle="modal" data-bs-target="#entity-import" class="btn btn-outline-primary mx-1">Import</a>
      <div class="dropdown mx-1">
        <button class="btn btn-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
          <i class="ti ti-plus icon"></i> Add Transaction
        </button>
        <div class="dropdown-menu dropdown-menu-end">
          <a href="#" class="dropdown-item store-record" data-bs-toggle="modal" data-bs-target="#addBankTrans"
            onclick="toggleDeposit()"
            {{-- onclick="Livewire.dispatch('toggleDeposit')" --}}
          >
            <i class="ti ti-code-plus fs-2 me-2"></i> Deposit
            {{-- Old #addBankTrans modal is included in the modal section of this page but commented out. Kindly watch out for the notes indicated in that modal --}}
          </a>
          <a href="#" class="dropdown-item store-record" data-bs-toggle="modal" data-bs-target="#addBankTrans"
            onclick="toggleWithdrawal()"
            {{-- onclick="Livewire.dispatch('toggleWithdrawal')" --}}
            >
            <i class="ti ti-code-minus fs-2 me-2"></i> Withdrawal
            {{-- Old #addBankTrans modal is included in the modal section of this page but commented out. Kindly watch out for the notes indicated in that modal --}}
          </a>
        </div>
      </div>
      <span data-bs-toggle="modal" data-bs-target="#mdl-bs-files">
        <a id="btn-showBankStmts"  class="btn btn-outline-primary" data-bs-toggle="tooltip" data-bs-placement="top" title="Show Bank Statement Files">
          <i class="ti ti-paperclip icon mx-0"></i>
        </a>
      </span>

      @canAny(['delete bank-transactions'])
        @include('_partials.drop-actions', [
          // 'xlxs' => '#entity-export'
        ])
      @endcan

      <a class="btn btn-outline-primary" data-bs-toggle="offcanvas" href="#filtercanvas" role="button" aria-controls="offcanvasEnd"><i class="ti ti-filter icon mx-0"></i>
      </a>
      <a id="archive-btn" href="{{ route(userside().'.bank-transactions.archives', encrypt($bankAcct->id)) }}" class="btn btn-outline-primary" data-bs-toggle="tooltip" data-bs-placement="left" title="Go to Archived List">
        <i class="ti ti-archive icon mx-0"></i>
      </a>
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
		<div class="row d-flex align-items-end mb-3">
			<h4 class="col text-muted mb-0">Unreconciled Inflows & Outflows:</h4>
			<div class="col row d-flex justify-content-end align-items-center">
				<label class="col-auto subheader text-end">Select Bank Account: </label>
				<div class="col-6">
	        <form id="select-bank-account-form" action="" method="GET">
	          @csrf
	          <select id="select-bank-acc" class="tblr-input-round" name="bank-account">
	            @foreach($bankAccounts as $acct)
	              <option data-filter="{{$acct->bank_filter}}" value="{{ encrypt($acct->id) }}" {{ $acct->id == $bankAcct->id? 'selected':'' }}>
	                {{ $acct->bank_filter }}
	              </option>
	            @endforeach
	          </select>
	        </form>
	      </div>
	    </div>
	  </div>
    {{-- @widget('bank_transaction') --}}


    @include('_partials.alert-filter', ['allowedQueryParams' => [
      ['display' => 'Search', 'paramName' => 'search'],
      ['display' => 'Transaction Type',      'paramName' => 'transaction_type'],
      ['display' => 'Recon Status',      'paramName' => 'recon_status'],
      ['display' => 'Date Range',  'paramName' => 'daterange'],
      ['display' => 'Transaction Minimum Amount',      'paramName' => 'trans-amt-min'],
      ['display' => 'Transaction Maximum Amount',      'paramName' => 'trans-amt-max'],
      ['display' => 'With Remarks',      'paramName' => 'with_remarks'],
      ['display' => 'Balance Variance',  'paramName' => 'variance_only'],
      // ['display' => 'With Conversion',      'paramName' => 'with_conversion'],
      ['display' => 'With Source Document',      'paramName' => 'with_sourceDoce'],
      ['display' => 'Journal Entry Status',  'paramName' => 'has_journal_entry']
    ]])

    @if ($varianceCount > 0)
      <div class="alert alert-important bg-red-lt d-flex align-items-center" role="status">
        <i class="ti ti-alert-triangle text-red me-2 fs-2"></i>
        <div class="flex-fill">
          <strong>{{ $varianceCount }} {{ $varianceCount === 1 ? 'transaction has' : 'transactions have' }} a balance variance.</strong>
          <span>Variance is the saved balance minus the expected balance, checked to the cent.</span>
        </div>
        @if (request()->boolean('variance_only'))
          <a class="btn btn-sm btn-outline-danger ms-2" href="{{ request()->fullUrlWithoutQuery('variance_only') }}">Clear variance filter</a>
        @else
          <a class="btn btn-sm btn-danger ms-2" href="{{ request()->fullUrlWithQuery(['variance_only' => 1]) }}">Show variances</a>
        @endif
      </div>
    @elseif (request()->boolean('variance_only'))
      <div class="alert alert-important bg-teal-lt" role="status">
        No balance variances match the current filters.
      </div>
    @endif

		<div class="row mb-2">
			<ul id="bank-views" class="col nav nav-tabs px-1 pt-1" data-bs-toggle="tabs">
				<li class="nav-item ">
					{{-- <a href="#tab-all-tranx" class="nav-link active" data-bs-toggle="tab">All Transactions</a> --}}
          <a href="{{ request()->fullUrlWithQuery(['tab' => 'allTransactions']) }}"
            class="nav-link {{ request()->get('tab') !== 'unreconciledTransactions' ? 'active' : '' }}"
          >
            All Transactions
          </a>
				</li>
				<li class="nav-item">
					{{-- <a href="#tab-unrecon-tranx" class="nav-link" data-bs-toggle="tab">Unreconciled Transactions<span class="badge badge-pill badge-link bg-yellow ms-2">4</span></a> --}}
          <a href="{{ request()->fullUrlWithQuery(['tab' => 'unreconciledTransactions']) }}"
            class="nav-link {{ request()->get('tab') === 'unreconciledTransactions' ? 'active' : '' }}"
          >
            Unreconciled Transactions
            <span class="badge badge-pill badge-link bg-yellow ms-2">
              {{ $unreconciledTransactionCount }}
            </span>
          </a>
        </li>
			</ul>
			<div class="col-auto d-flex align-items-end pe-0">
        {{-- @include('_partials.forms.search') --}}
        <form id="search-model" class="m-0"
          >
        <div class="input-icon">
          <input type="text" id="indexSearch" class="form-control" name="search" placeholder="Search" style="height: 30px" 
            value="{{ request()->merge(request()->input())->search ?? '' }}"
          >
          <span class="input-icon-addon">
            <i class="ti ti-search icon"></i>
          </span>
        </div>
        </form>
      </div>
			<div class="col-auto d-flex align-items-end pe-0">
				{{-- <button class="btn btn-sm-new-variation btn-outline-primary" type="button"  data-bs-toggle="modal" data-bs-target="#mdl-recon-multiple">
	        <i class="ti ti-list-check icon me-1"></i>Recon Multiple
	      </button> --}}
	    </div>
			<div class="col-auto d-flex align-items-end">
				{{-- Show All Button: To show all the table columns --}}
				<button id="btn-showall" class="btn btn-sm-new-variation btn-outline-primary" type="button"data-bs-toggle="tooltip" data-bs-placement="left" title="" data-bs-original-title="Show All Columns"><i class="ti ti-table icon me-1"></i>Show All
	      </button>
				{{-- Show Default Button: Toggle back to default table view with limited columns --}}
				<button id="btn-showdefault" class="btn btn-sm-new-variation btn-primary d-none" type="button"data-bs-toggle="tooltip" data-bs-placement="left" title="" data-bs-original-title="Show Default Table"><i class="ti ti-table icon me-1"></i>Show Default
	      </button>
	    </div>
		</div>
		<div class="tab-content">
      @if (request()->get('tab') !== 'unreconciledTransactions')
        @include('banking.transactions.table-all')
      @else
        @include('banking.transactions.table-unrecon')
      @endif

		</div>
	</div>
@endsection

@section('modals')
@include('_partials.modals.batch-delete', ['url' => route(userside() . '.bank-transactions.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Bank Transaction'])

{{-- Record Opening Balance Modal Start  --}}
	<div class="modal fade mt-5" id="mdl-openbal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Record Opening Balance</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

    	{{--=================== FORM START ===================--}}
      	<form>
		        	<div class="mb-3">
	              <label class="form-label required">Opening Balance Date</label>
	              <input type="text" class="form-control" name="openbal_date" id="openbal-date" required>
							</div>
		        	<div class="mb-3">
	              <label class="form-label required">Opening Balance Amount</label>
	              <input type="text" class="form-control" name="openbal_amt" id="openbal-amt" required>
							</div>
	        </div>
	        <div class="modal-footer">
	          <button type="button" class="btn" data-bs-dismiss="modal">Cancel</button>
	          <button type="submit" class="btn btn-primary">Save</button>
	        </div>
      	</form>
    	{{--=================== FORM END ===================--}}
      </div>
    </div>
  </div>
{{-- Record Opening Balance Modal End --}}

{{-- Import Modal Start  --}}
 	<div class="modal modal-blur fade" id="entity-import" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div>
		  <form action="{{ route(userside(). '.bank-transactions.import') }}" method="POST" enctype="multipart/form-data">
		    @csrf
		    <div class="modal-content">
		      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		      <div class="modal-status bg-primary"></div>
		      <div class="modal-body text-center py-3">
		      <h3 class="text-start mt-1">Import to Bank : <span class="text-blue">{{ $bankAcct->bank_filter }}</span></h4>
		        <div class="modal-body py-0 mt-3">
		          <!-- import guides -->
		          <h4 class="text-start">Import Guidelines:</h4>
		          <div class="d-flex flex-column">
		          <div class="d-flex guide-1 text-start">
		              <span class="me-1">1.</span>
		              <span>Please ensure that the bank account specified for the import is accurate. Confirm the details before initiating the import process to avoid any discrepancies.</span>
		            </div>
		            <div class="d-flex guide-1 text-start mt-3">
		              <span class="me-1">2.</span>
		              <span>Ensure that your import file adheres to the correct format. To assist you, you may download our sample import file for comparison or directly input your data into the provided template.</span>
		            </div>
		            <div class="d-flex guide-1 text-start mt-3">
		              <span class="me-1">3.</span>
		              <span>Balances are calculated automatically from the account's opening balance and each transaction's withdrawal or deposit, in transaction-date order. Do not include a Balance column.</span>
		            </div>
		          </div>
		          <!-- download template -->
		          <a class="btn btn-primary w-50 my-3" href="{{ asset('doi/import-templates/Sample-Bank-Transaction-Template.xlsx') }}" download="Sample-Bank-Transaction-Template.xlsx">Download Template</a>
		          <!-- <button class="btn btn-primary w-50 my-3"></button> -->
		          <div class="alert alert-important bg-warning-lt">
		            <div class="d-flex">
		              <div class="me-1">
		              <i class="ti ti-alert-triangle icon text-yellow"></i>

		              </div>
		              <div class="text-start text-muted">
		                Note: If the import file is in incorrect format, it may result in data corruption or processing errors, leading to inaccurate information in your account.
		              </div>
		            </div>
		          </div>
		          <!-- input fileupload -->
		          <div class="input-group custom-file-button  py-3 px-5">
		            <label class="input-group-text" for="inputGroupFile"><i class="ti ti-cloud-upload icon"></i></label>
		            <input type="file" name="importFile" class="form-control rounded-end" accept=".xls, .xlsx">
		            <input type="hidden" name="bank_account_id" value="{{ encrypt($bankAcct->id) }}">
		            <small class="text-muted form-text text-center w-100">Please upload a file less than 30 MB. Supported File Formats: XLS, XLSX</small>
		          </div>

		          <div class="alert alert-important bg-blue-lt">
		            <div class="d-flex flex-column mt-1">
		              <div class="d-flex guide-1 text-start text-muted">
		                <div class="d-flex me-1">
		                  <i class="ti ti-info-circle icon text-blue"></i>
		                </div>
		                <div class="d-flex flex-column">
		                  <span class="alert-title">Tips:</span>
		                  <div class="d-flex mt-2">
		                    <span class="me-2 fw-500">1.</span>
		                    <span class="fw-500">File Format Conversion:</span>
		                  </div>
		                  <div class="d-flex">
		                    <span class="ms-3">If your files are in different formats, consider using online or offline converters to convert them into the accepted file format.</span>
		                  </div>
		                  <div class="d-flex mt-1">
		                    <span class="me-1 fw-500">2.</span>
		                    <span class="fw-500">Data Consistency:</span>
		                  </div>
		                  <div class="d-flex">
		                    <span class="ms-3">Ensure that the data in your import file is consistent and follows the required conventions. Inconsistent or improperly formatted data may lead to import errors.</span>
		                  </div>
		                  <div class="d-flex mt-1">
		                    <span class="me-1 fw-500">3.</span>
		                    <span class="fw-500">Column Headings Accuracy:</span>
		                  </div>
		                  <div class="d-flex">
		                    <span class="ms-3">Double-check the accuracy of column headings in your file. Accurate column headings help in seamless mapping and prevent misinterpretation of data during the import process.</span>
		                  </div>
		                  <div class="d-flex mt-1">
		                    <span class="me-1 fw-500">4.</span>
		                    <span class="fw-500">Remove Unnecessary Information:</span>
		                  </div>
		                  <div class="d-flex">
		                    <span class="ms-3">Prior to uploading, remove any unnecessary or redundant information from your file. This streamlines the import process and reduces the risk of errors.</span>
		                  </div>
		                  <div class="d-flex mt-1">
		                    <span class="me-1 fw-500">5.</span>
		                    <span class="fw-500">Backup Your Data:</span>
		                  </div>
		                  <div class="d-flex">
		                    <span class="ms-3">Before initiating the import, consider creating a backup of your data. This precautionary step ensures that you can revert to the previous state in case of unexpected issues.</span>
		                  </div>
		                </div>
		              </div>
		            </div>
		          </div>
		        </div>
		      </div>
		      <div class="modal-footer">
		        <div class="w-100">
		          <div class="row">
		            <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
		                Cancel
		              </a></div>
		            <div class="col">
		              <button type="submit" class="btn btn-primary w-100">
		                <i class="ti ti-file-import me-1"></i> Import
		              </button>
		            </div>
		            {{-- <div class="col">
		              <button type="submit" class="btn btn-primary w-100"
		              @if($importError || $importFinished || $importing) disabled @endif>
		                <i class="ti ti-file-import me-1"></i> Import
		              </button>
		              @if($importing && !$importFinished && !$importError)
		                <div class="text-info" wire:poll="importStatus">Importing...please wait.</div>
		              @endif
		              @if ($importError)
		                <div class="text-warning">
		                  Finished importing.
		                </div>
		              @endif
		              @if($importFinished)
		                <div class="text-success">
		                  Finished importing.All rows successfully imported
		                </div>
		              @endif
		            </div> --}}
		          </div>
		        </div>
		      </div>
		    </div>
		  </form>

		</div>
    </div>
  </div>
{{-- Import Modal End --}}

{{-- Export Modal Start --}}
  @include('_partials.modals.export', ['url' => route(userside(). '.bank-transactions.export', array_merge(request()->all()))])
{{-- Export Modal End --}}

{{-- Manual Entry Modal Start  --}}
  @livewire('banking.transaction-form', [$bankAcct])
{{-- Manual Entry Modal End  --}}

{{-- Bank Transaction Info Modal Start  --}}
	<div class="modal modal-right large fade" id="mdl-banktrans-info" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
        	<div>
        		<h5 class="modal-title" id="addBankTransLabel">Bank Transaction Details</h5>
		      	<div>
              {{-- ADB *****3844 Savings Account --}}
              {{ $bankAcct->bank_filter }}
            </div>
		      </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-0">
          @livewire('banking.transaction-details-header', ['bankAcct' => $bankAcct])
	      </div>
      </div>
    </div>
  </div>
{{-- Bank Transaction Info Modal End  --}}


{{-- Bank Statement Files Modal Start --}}
  <div class="modal fade scroll-out" id="mdl-bs-files" tabindex="-1" role="dialog" aria-labelledby="bankStatementFilesModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable long">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="overlayScrollLongLabel">Bank Statement Attachments</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="scroll-track-visible">
            <div class="row d-flex align-items-center mb-3">
              @livewire('banking.bank-statement-modal.modal', [$bankAcct])
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
{{-- Bank Statement File Modal End --}}


@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="filtercanvas" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel">Bank Transaction Filter</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
  {{--=================== FORM START ===================--}}
  <form action="{{ route( userside() .'.bank-transactions.index', encrypt($bankAcct->id)) }}" method="GET">
  	@csrf
	  	<div class="alert alert-important bg-warning-lt alert-dismissible" role="alert">
	      <div class="d-flex">
	        <div class="text-warning me-2">
	          <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-alert-triangle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
	            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
	            <path d="M12 9v2m0 4v.01"></path>
	            <path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75"></path>
	          </svg>
	        </div>
	        <div>
	          <div class="text-muted"><b>Note:</b> Variances are calculated against the preceding transaction in the account's full history, before list filters or pagination are applied.</div>
	          <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
	        </div>
	      </div>
	    </div>
	    <div class="form-floating mb-3">
	      <input type="text" name="daterange" class="form-control floating-daterange" id="floating-input" autocomplete="off">
	      <label for="floating-input">Date Range</label>
	    </div>
	    <div class="mb-3">
	      <label class="form-label">Transaction Type</label>
	      <select id="" name="transaction_type" class="form-select">
	        <option value="" {{ request()->get('transaction_type') === null ? 'selected' : '' }}>All</option>
	        <option value="deposit"
          {{ request()->get('transaction_type') === 'deposit' ? 'selected' : '' }}>
            Deposit
          </option>
	        <option value="withdrawal"
          {{ request()->get('transaction_type') === 'withdrawal' ? 'selected' : '' }}>
            Withdrawal
          </option>
	      </select>
	    </div>
	    <div class="mb-3">
	      <label class="form-label">Transaction Amount</label>
	      <div class="row px-2">
	      	<div class="col">
			      <label class="text-muted fs-5">Min</label>
	      		<input type="text" id="trans-amt-min" name="trans-amt-min" class="form-control maskedInput" value="{{ request()->get('trans-amt-min') }}">
	      	</div>
	      	<div class="col">
			      <label class="text-muted fs-5">Max</label>
	      		<input type="text" id="trans-amt-max" name="trans-amt-max" class="form-control maskedInput" value="{{ request()->get('trans-amt-max') }}">
	      	</div>
			  </div>
	    </div>
	    {{-- <div class="mb-3">
	      <label class="form-label">Description</label>
	  		<input id="" type="text" name="bank_desc" class="form-control">
	  	</div>
	    <div class="mb-3">
	      <label class="form-label">Reference ID</label>
	  		<input id="" type="text" name="bank_ref" class="form-control">
	  	</div>
	    <div class="mb-3">
	      <label class="form-label">Remarks</label>
	  		<input id="" type="text" name="bank_remarks" class="form-control">
	  	</div> --}}
	    <div class="mb-3">
	      <label class="form-label">Recon Status</label>
	      <select id="" name="recon_status" class="form-select">
	        <option value="" {{ request()->get('recon_status') === null ? 'selected' : '' }}>All</option>
	        <option value="reconciled"
          {{ request()->get('recon_status') === 'reconciled' ? 'selected' : '' }}>
            Reconciled
          </option>
	        <option value="unreconciled"
          {{ request()->get('recon_status') === 'unreconciled' ? 'selected' : '' }}>
            Unreconciled
          </option>
	      </select>
	    </div>
      <div class="mb-3">
        <label class="form-check">
          <input class="form-check-input" type="checkbox" name="variance_only" value="1" @checked(request()->boolean('variance_only'))>
          <span class="form-check-label fw-bold text-danger">Show only balance variances</span>
        </label>
        <small class="form-hint">Find transactions where the saved running balance differs from the expected balance by at least 0.01.</small>
      </div>
      <div class="my-2">
        <label for="journalEntryFilter" class="form-label">Journal Entry Status</label>
        <select name="has_journal_entry" class="form-select" id="journalEntryFilter">
          <option value="">All Documents</option>
          <option value="with journal entry" @selected('with journal entry' == request('has_journal_entry'))>With Journal Entry</option>
          <option value="without journal entry" @selected('without journal entry' == request('has_journal_entry'))>Without Journal Entry</option>
        </select>
      </div>
	    <hr />
	    <div class="mb-3">
	      <div class="form-label">With Remarks</div>
	      <div class="ps-3">
	        <label class="form-check form-check-inline">
	          <input class="form-check-input" type="radio" name="with_remarks" value="yes"
			      {{ request()->get('with_remarks') !== null ? 'checked' : '' }}>
	          <span class="form-check-label">Yes</span>
	        </label>
	        <label class="form-check form-check-inline">
	          <input class="form-check-input" type="radio" name="with_remarks" value=""
			      {{ request()->get('with_remarks') === null ? 'checked' : '' }}>
	          <span class="form-check-label">None</span>
	        </label>
	      </div>
	    </div>
	    {{-- <div class="mb-3">
	      <div class="form-label">With Conversion Rate</div>
	      <div class="ps-3">
	        <label class="form-check form-check-inline">
	          <input class="form-check-input" type="radio" name="with_conversion"
			      {{ request()->get('with_conversion') !== null ? 'checked' : '' }}>
	          <span class="form-check-label">Yes</span>
	        </label>
	        <label class="form-check form-check-inline">
	          <input class="form-check-input" type="radio" name="with_conversion" value=""
			      {{ request()->get('with_conversion') === null ? 'checked' : '' }}>
	          <span class="form-check-label">None</span>
	        </label>
	      </div>
	    </div> --}}
	    <div class="mb-3">
	      <div class="form-label">With Source Document</div>
	      <div class="ps-3">
	        </label>
	        <label class="form-check form-check-inline">
	          <input class="form-check-input" type="radio" name="with_sourceDoc" value="yes"
			      {{ request()->get('with_sourceDoc') !== null ? 'checked' : '' }}>
	          <span class="form-check-label">Yes</span>
	        </label>
	        <label class="form-check form-check-inline">
	          <input class="form-check-input" type="radio" name="with_sourceDoc" value=""
			      {{ request()->get('with_sourceDoc') === null ? 'checked' : '' }}>
	          <span class="form-check-label">None</span>
	        </label>
	      </div>
	    </div>
  	</div>
	  <div class="offcanvas-footer border-top">
	  	<div>
	      <button class="btn btn-outline-pink" type="reset" data-bs-dismiss="offcanvas">
	          Dismiss
	      </button>
	      <button class="btn btn-outline-muted" type="reset">
	        <i class="ti ti-reload me-1"></i> Reset
	      </button>
	      <button class="btn btn-primary float-end" type="submit" data-bs-dismiss="offcanvas">
	          Generate
	      </button>
	    </div>
	</form>
  {{--=================== FORM END ===================--}}
  </div>

</div>
@endsection

@section('vendor-scripts')
  <script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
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
  @include('_partials.validation-js')
  @include('_partials.checkbox-js')
  {{-- @include('_partials.tables.ajax-table-js') --}}
  @include('_partials.modals.batch-delete-js')
  @include('_partials.modals.delete-js')
  @include('_partials.jshelpers.currency-format-js')
  @include('_partials.forms.search-js')
  @include('_partials.amount-masking-js')
	<script>
		{{-- These scripts help with coding with modals, just change the ids name to the modal id you are working on so it will automatically open on page reload :) kindly delete once done developing --}}
	  $(document).ready(function() {
	      // $('#mdl-banktrans-info').modal('show');
      	// $('a[href="#tab-recon"]').tab('show'); //this targets and automatically opens the nav-tab you are working on
	      // $('#filtercanvas').offcanvas('show');
	  });
	</script>
	<script>
		// Select2 Bank Account dropdown initialization
    $("#select-bank-acc").select2({
  		dropdownAutoWidth: true,
    	width: '100%'
    });
    $('#select-bank-acc').on('change', function (data) {
      var cipher = $('#select-bank-acc').find(":selected").val();
      $('#select-bank-account-form').attr('action', route('{{ userside() }}' + '.bank-transactions.index', cipher))
      $('#select-bank-account-form').submit()
    })
  </script>
	<script type="text/javascript">
		// Toggling of Show All/Show Default Views
		$(document).ready(function() {
	    $('#btn-showall').click(function() {
        $('.show-all').removeClass('d-none');
      	$('td[colspan]').attr('colspan', 18);
        $('#btn-showdefault').removeClass('d-none');
        $('#btn-showall').addClass('d-none');
	    });

	    $('#btn-showdefault').click(function() {
        $('.show-all').addClass('d-none');
        $('td[colspan]').attr('colspan', 10);
        $('#btn-showall').removeClass('d-none');
	        $('#btn-showdefault').addClass('d-none');
	    });
		});
	</script>

<script type="text/javascript">
	// Date Range
  $(function() {
    @if(emptyFlag(request()->daterange))
      momentStart = moment().subtract(3, 'months').endOf('month');
      momentEnd = moment().endOf('month');
    @else
      momentStart = moment('{{ request()->get('startDate') }}').format('MM/DD/YYYY hh:mm:ss');
      momentEnd = moment('{{ request()->get('endDate') }}').format('MM/DD/YYYY hh:mm:ss');
    @endif
    $('.floating-daterange').daterangepicker({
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
      endDate: moment(momentEnd, "MM/DD/YYYY hh:mm:ss"),
      maxSpan: {
        "days": 730
      },
    },
    function(start, end, label) {
      // add functions here to retrieve start and end dates
    });
  });
</script>
<script>
  function initializePopovers() {
      var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
      var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
          return new bootstrap.Popover(popoverTriggerEl);
      });
  }

  document.addEventListener('DOMContentLoaded', function () {
      initializePopovers(); // Initialize on page load
  });

  document.addEventListener('livewire:load', function () {
      initializePopovers(); // Initialize after Livewire loads
  });

  document.addEventListener('livewire:update', function () {
      initializePopovers(); // Reinitialize after Livewire updates
  });
</script>
@endsection
