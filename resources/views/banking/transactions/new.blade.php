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
	/*.match-multiple*/ .list-group-item {
		background: transparent !important;
	}
	/*.match-multiple .list-group-item:hover {
		background: #eff3f9 !important;
	}*/
	.modal-backdrop {
    opacity: 0.5 !important; /* Slightly transparent background */
}

.modal-open {
    overflow: hidden; /* Prevent scrolling of the background */
}


</style>
@endsection

@section('header-actions')
  <div class="col-auto ms-auto mb-0">
    <div class="btn-list">
      <a data-bs-toggle="modal" data-bs-target="#entity-import" class="btn btn-outline-primary mx-1">Import</a>
      <div class="dropdown mx-1">
        <button class="btn btn-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
          <i class="ti ti-plus icon"></i> Add Transaction
        </button>
        <div class="dropdown-menu dropdown-menu-end">
          <a href="#" class="dropdown-item store-record" data-bs-toggle="modal" data-bs-target="#addBankTrans" onclick="toggleDeposit()">
            <i class="ti ti-code-plus fs-2 me-2"></i> Deposit
            {{-- Add here deposit modal --}}
          </a>
          <a href="#" class="dropdown-item store-record" data-bs-toggle="modal" data-bs-target="#addBankTrans" onclick="toggleWithdrawal()">
            <i class="ti ti-code-minus fs-2 me-2"></i> Withdrawal
            {{-- Add here withdrawal modal --}}
          </a>
        </div>
      </div>
      <a id="btn-showBankStmts"  class="btn btn-outline-primary" data-bs-toggle="tooltip" data-bs-placement="top" title="Show Bank Statement Files">
        <i class="ti ti-paperclip icon mx-0"></i>
      </a> 
      <a class="btn btn-outline-primary" data-bs-toggle="offcanvas" href="#filtercanvas" role="button" aria-controls="offcanvasEnd"><i class="ti ti-filter icon mx-0"></i>
      </a>   
      <a id="archive-btn" href="{{ route('portal.sales-invoices.archives') }}" class="btn btn-outline-primary" data-bs-toggle="tooltip" data-bs-placement="left" title="Go to Archived List">
        <i class="ti ti-archive icon mx-0"></i>
      </a>
    </div>
  </div>
@endsection

@section('content')
	<div class="container-fluid">
		<div class="row d-flex align-items-end mb-3">
			<h4 class="col text-muted mb-0">Unreconciled Inflows & Outflows:</h4>
			<div class="col-3">
	      <select id="select-bank-acc" class="tblr-input-round" name="bank-account">
	        <option value="1">ADB *****3844 Savings Account</option>
	        <option value="2">BPI *****3849 Savings Account</option>
	        <option value="3">BPI *****6444 Savings Account</option>
	        <option value="4">PSB *****0000 Checking Account</option>
	      </select>
	    </div>
	  </div>
		<div class="row pt-0 mt-0">
			<div class="col-sm-6 col-lg-2 mb-2" id="card-widget">
			  <a href="#" target="_blank" class="card-link card card-sm border-0 p-0">
			    <div class="card-body p-2">
			      <div class="row align-items-center">
			        <div class="col-auto">
			          <span class="avatar avatar-xs fs-3 bg-teal-lt"><i class="ti ti-file-dollar"></i></span>
			        </div>
			        <div class="col ps-1">
			          <div class="subheader">Sales Invoice</div>
			          <div class="fw-bold fs-4">153,020,000.00</div>
			          <div class="text-muted fs-5">120 entries</div>
			        </div>
			      </div>
			    </div>
			  </a>
			</div>
			<div class="col-sm-6 col-lg-2 mb-2" id="card-widget">
			  <a href="#" target="_blank" class="card-link card card-sm border-0 p-0">
			    <div class="card-body p-2">
			      <div class="row align-items-center">
			        <div class="col-auto">
			          <span class="avatar avatar-xs fs-3 bg-teal-lt"><i class="ti ti-heart-handshake"></i></span>
			        </div>
			        <div class="col ps-1">
			          <div class="subheader">Service Invoice</div>
			          <div class="fw-bold fs-4">153,020,000.00</div>
			          <div class="text-muted fs-5">120 entries</div>
			        </div>
			      </div>
			    </div>
			  </a>
			</div>
			<div class="col-sm-6 col-lg-2 mb-2" id="card-widget">
			  <a href="#" target="_blank" class="card-link card card-sm border-0 p-0">
			    <div class="card-body p-2">
			      <div class="row align-items-center">
			        <div class="col-auto">
			          <span class="avatar avatar-xs fs-3 bg-teal-lt"><i class="ti ti-file-time"></i></span>
			        </div>
			        <div class="col ps-1">
			          <div class="subheader">Progress Billing</div>
			          <div class="fw-bold fs-4">153,020,000.00</div>
			          <div class="text-muted fs-5">120 entries</div>
			        </div>
			      </div>
			    </div>
			  </a>
			</div>
			<div class="col-sm-6 col-lg-2 mb-2" id="card-widget">
			  <a href="#" target="_blank" class="card-link card card-sm border-0 p-0">
			    <div class="card-body p-2">
			      <div class="row align-items-center">
			        <div class="col-auto">
			          <span class="avatar avatar-xs fs-3 bg-teal-lt"><i class="ti ti-file-info"></i></span>
			        </div>
			        <div class="col ps-1">
			          <div class="subheader">Other Inflow</div>
			          <div class="fw-bold fs-4">153,020,000.00</div>
			          <div class="text-muted fs-5">120 entries</div>
			        </div>
			      </div>
			    </div>
			  </a>
			</div>
			<div class="col-sm-6 col-lg-2 mb-2" id="card-widget">
			  <a href="#" target="_blank" class="card-link card card-sm border-0 p-0">
			    <div class="card-body p-2">
			      <div class="row align-items-center">
			        <div class="col-auto">
			          <span class="avatar avatar-xs fs-3 bg-pink-lt"><i class="ti ti-file-like"></i></span>
			        </div>
			        <div class="col ps-1">
			          <div class="subheader">Payment Request</div>
			          <div class="fw-bold fs-4">153,020,000.00</div>
			          <div class="text-muted fs-5">120 entries</div>
			        </div>
			      </div>
			    </div>
			  </a>
			</div>

			<div class="col-sm-6 col-lg-2 mb-2" id="card-widget">
			  <a href="#" target="_blank" class="card-link card card-sm border-0 p-0">
			    <div class="card-body p-2">
			      <div class="row align-items-center">
			        <div class="col-auto">
			          <span class="avatar avatar-xs fs-3 bg-pink-lt"><i class="ti ti-file-report"></i></span>
			        </div>
			        <div class="col ps-1">
			          <div class="subheader">Budget Allocation</div>
			          <div class="fw-bold fs-4">153,020,000.00</div>
			          <div class="text-muted fs-5">120 entries</div>
			        </div>
			      </div>
			    </div>
			  </a>
			</div>
		</div>
		<div class="row mb-2">
			<ul id="bank-views" class="col nav nav-tabs px-1 pt-1" data-bs-toggle="tabs">
				<li class="nav-item ">
					<a href="#tab-all-tranx" class="nav-link active" data-bs-toggle="tab">All Transactions</a>
				</li>
				<li class="nav-item">
					<a href="#tab-unrecon-tranx" class="nav-link" data-bs-toggle="tab">Unreconciled Transactions<span class="badge badge-pill badge-link bg-yellow ms-2">4</span></a>
				</li>
			</ul>
			<div class="col-auto d-flex align-items-end pe-0">
        <div class="input-icon">
          <input type="text" class="form-control" placeholder="Search" style="height: 30px">
          <span class="input-icon-addon">
            <i class="ti ti-search icon"></i>
          </span>
        </div>
      </div>
			<div class="col-auto d-flex align-items-end pe-0">
				<button class="btn btn-sm-new-variation btn-outline-primary" type="button">
	        <i class="ti ti-list-check icon me-1"></i>Recon Multiple
	      </button>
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
			<div class="tab-pane active" id="tab-all-tranx">
	      <div class="card mb-3">
					<div class="table-responsive">
				    <table class="table table-vcenter card-table text-nowrap">
				      <thead>
						      <tr>
						        <th id="checksort-rem" class="show-default bg-white text-primary w-1">
						          <input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record">
						        </th>
						        <th class="show-all d-none bg-white text-primary">Bank Code</th>
						        <th class="show-default bg-white text-primary">Date</th>
						        <th class="show-default bg-white text-primary">Description</th>
						        <th class="show-default bg-white text-primary">Reference ID</th>
						        <th class="show-default text-end bg-white text-primary ">Withdrawal</th>
						        <th class="show-default text-end bg-white text-primary ">Deposit</th>
						        <th class="show-default text-end bg-white text-primary ">Running Balance</th>
						        <th class="show-default bg-white text-primary">Remarks</th>
						        <th class="show-default bg-white text-primary">Data Source</th>
						        <th class="show-default bg-white text-primary">Recon Status</th>
						        <th class="show-all d-none text-end bg-white text-primary ">VAT Input</th>
						        <th class="show-all d-none text-end bg-white text-primary ">VAT Output</th>
						        <th class="show-all d-none text-end bg-white text-primary ">Conversion Rate</th>
						        <th class="show-all d-none bg-white text-primary bg-white text-primary ">Source Docs</th>
						        <th class="show-all d-none bg-white text-primary ">Added At</th>
						        <th class="show-all d-none bg-white text-primary ">Added By</th>
						        <th class="show-all d-none bg-white text-primary " class="text-end">Action</th>
						      </tr>
					    </thead>
					    <tbody id="entitybody">
					    	<tr>
					    		<td class="show-default"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record"></td>
					    		<td class="show-all d-none"><a href="">QCRB3901USD0000007</a></td>
					    		<td class="show-default">Sep 25, 2024</td>
					    		<td class="show-default"><a class="cursor-pointer" data-bs-toggle="modal" data-bs-target="#mdl-banktrans-info">Woodworks Repair</a></td>
					    		<td class="show-default">PC110002302-123211</td>
					    		<td class="show-default text-end">10,000.00</td>
					    		<td class="show-default"></td>
					    		<td class="show-default text-end">108,000,000.00</td>
					    		<td class="show-default">Partial payment for WOODPAL</td>
					    		<td class="show-default">Manual Input</td>
					    		<td class="show-default"><a href="#" class="unrecon-entry-link text-yellow fw-500">Unreconciled</a></td>
					    		<td class="show-all d-none text-end">1,000.00</td>
					    		<td class="show-all d-none  text-end"></td>
					    		<td class="show-all d-none  text-end">USD 62.09</td>
					    		<td class="show-all d-none ">
					    			<a href="#" class="badge badge-link bg-muted-lt text-decoration-none fw-normal fs-4">	
					    				<i class="ti ti-paperclip"></i> 2
					    			</a>
					    		</td>
					    		<td class="show-all d-none ">Mar 2, 2024 02:13 AM</td>
					    		<td class="show-all d-none ">Cyrix Joshua Corpuz</td>
					    		<td class="show-all d-none ">
					    			<span class="text-nowrap">
				              <a class="me-1 edit-record ">
				                <i class="ti ti-edit"></i>
				              </a>
				              <a class="delete-record me-1 text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url=""><i class="ti ti-trash"></i></a>
				              <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
					              <i class="ti ti-dots-vertical"></i>
					            </a>
				            </span>
				          </td>
					    	</tr>
					    	<tr>
					    		<td class="show-default"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record"></td>
					    		<td class="show-all d-none"><a href="">QCRB3901USD0000006</a></td>
					    		<td class="show-default">Sep 25, 2024</td>
					    		<td class="show-default"><a class="cursor-pointer" data-bs-toggle="modal" data-bs-target="#mdl-banktrans-info">Ridgeway Bank</a></td>
					    		<td class="show-default"></td>
					    		<td class="show-default text-end">2,000,000.00</td>
					    		<td class="show-default"></td>
					    		<td class="show-default text-end">8,000,000.00</td>
					    		<td class="show-default">Partial Payment Only</td>
					    		<td class="show-default">Imported</td>
					    		<td class="show-default"><a href="#" class="{{-- unrecon-entry-link --}} text-yellow fw-500" data-bs-toggle="modal" data-bs-target="#mdl-recon">Unreconciled</a></td>
					    		<td class="show-all d-none text-end">10,000.00</td>
					    		<td class="show-all d-none text-end"></td>
					    		<td class="show-all d-none text-end"></td>
					    		<td class="show-all d-none text-end"></td>
					    		<td class="show-all d-none">Mar 2, 2024 02:13 AM</td>
					    		<td class="show-all d-none text-end">Pamela Reichelle Dignadice</td>
					    		<td class="show-all d-none">
					    			<span class="text-nowrap">
				              <a class="me-1 edit-record ">
				                <i class="ti ti-edit"></i>
				              </a>
				              <a class="delete-record me-1 text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url=""><i class="ti ti-trash"></i></a>
				              <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
					              <i class="ti ti-dots-vertical"></i>
					            </a>
				            </span>
				          </td>
					    	</tr>
					    	<tr>
					    		<td class="show-default"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record"></td>
					    		<td class="show-all d-none"><a href="">QCRB3901USD0000005</a></td>
					    		<td class="show-default">Sep 24, 2024</td>
					    		<td class="show-default"><a class="cursor-pointer" data-bs-toggle="modal" data-bs-target="#mdl-banktrans-info">7-Eleven</a></td>
					    		<td class="show-default"></td>
					    		<td class="show-default text-end">1,045.00</td>
					    		<td class="show-default"></td>
					    		<td class="show-default text-end">8,000,000.00</td>
					    		<td class="show-default"></td>
					    		<td class="show-default">Imported</td>
					    		<td class="show-default"><a href="#" class="unrecon-entry-link text-yellow fw-500">Unreconciled</a></td>
					    		<td class="show-all d-none text-end">10,000.00</td>
					    		<td class="show-all d-none text-end"></td>
					    		<td class="show-all d-none text-end"></td>
					    		<td class="show-all d-none">
					    			<a href="#" class="badge badge-link bg-muted-lt text-decoration-none fw-normal fs-4">	
					    				<i class="ti ti-paperclip"></i> 1
					    			</a>
					    		</td>
					    		<td class="show-all d-none">Mar 2, 2024 02:13 AM</td>
					    		<td class="show-all d-none">Axllan Benedick Nuevo</td>
					    		<td class="show-all d-none">
					    			<span class="text-nowrap">
				              <a class="me-1 edit-record ">
				                <i class="ti ti-edit"></i>
				              </a>
				              <a class="delete-record me-1 text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url=""><i class="ti ti-trash"></i></a>
				              <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
					              <i class="ti ti-dots-vertical"></i>
					            </a>
				            </span>
				          </td>
					    	</tr>
					    	<tr>
					    		<td class="show-default"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record"></td>
					    		<td class="show-all d-none"><a href="">QCRB3901USD0000004</a></td>
					    		<td class="show-default">Sep 24, 2024</td>
					    		<td class="show-default"><a class="cursor-pointer" data-bs-toggle="modal" data-bs-target="#mdl-banktrans-info">Payment: Truxton Property Management</a></td>
					    		<td class="show-default"></td>
					    		<td class="show-default text-end"></td>
					    		<td class="show-default text-end">1,509,000.00</td>
					    		<td class="show-default text-end">8,000,000.00</td>
					    		<td class="show-default" class="show-default"></td>
					    		<td class="show-default">Imported</td>
					    		<td class="show-default"><a href="#" class="unrecon-entry-link text-yellow fw-500">Unreconciled</a></td>
					    		<td class="show-all d-none text-end"></td>
					    		<td class="show-all d-none text-end">10,509.00</td>
					    		<td class="show-all d-none text-end"></td>
					    		<td class="show-all d-none">
					    			<a href="#" class="badge badge-link bg-muted-lt text-decoration-none fw-normal fs-4">	
					    				<i class="ti ti-paperclip"></i> 1
					    			</a></td>
					    		<td class="show-all d-none">Mar 2, 2024 02:13 AM</td>
					    		<td class="show-all d-none">Bethy Mae Badiola</td>
					    		<td class="show-all d-none">
					    			<span class="text-nowrap">
				              <a class="me-1 edit-record ">
				                <i class="ti ti-edit"></i>
				              </a>
				              <a class="delete-record me-1 text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url=""><i class="ti ti-trash"></i></a>
				              <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
					              <i class="ti ti-dots-vertical"></i>
					            </a>
				            </span>
				          </td>
					    	</tr>
					    	<tr>
					    		<td class="show-default"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record"></td>
					    		<td class="show-all d-none"><a href="">QCRB3901USD0000003</a></td>
					    		<td class="show-default">Sep 24, 2024</td>
					    		<td class="show-default"><a class="cursor-pointer" data-bs-toggle="modal" data-bs-target="#mdl-banktrans-info">Payment: Hamilton Smith Ltd</a></td>
					    		<td class="show-default"></td>
					    		<td class="text-end"></td>
					    		<td class="text-end">509,000.00</td>
					    		<td class="show-default text-end">8,000,000.00</td>
					    		<td class="show-default"></td>
					    		<td class="show-default">Imported</td>
					    		<td class="show-default"><a href="#" class="recon-entry-link text-green fw-500">Reconciled</a></td>
					    		<td class="show-all d-none text-end">10,000.00</td>
					    		<td class="show-all d-none text-end"></td>
					    		<td class="show-all d-none text-end"></td>
					    		<td class="show-all d-none text-end"></td>
					    		<td class="show-all d-none">Mar 2, 2024 02:13 AM</td>
					    		<td class="show-all d-none">Harley Tecson</td>
					    		<td class="show-all d-none">
					    			<span class="text-nowrap">
				              <a class="me-1 edit-record ">
				                <i class="ti ti-edit"></i>
				              </a>
				              <a class="delete-record me-1 text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url=""><i class="ti ti-trash"></i></a>
				              <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
					              <i class="ti ti-dots-vertical"></i>
					            </a>
				            </span>
				          </td>
					    	</tr>
					    	<tr>
					    		<td class="show-default"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record"></td>
					    		<td class="show-all d-none"><a href="">QCRB3901USD0000002</a></td>
					    		<td class="show-default">Sep 23, 2024</td>
					    		<td class="show-default"><a class="cursor-pointer" data-bs-toggle="modal" data-bs-target="#mdl-banktrans-info">Withdraw amount</a></td>
					    		<td class="show-default"></td>
					    		<td class="text-end">2,000,000.00</td>
					    		<td class="show-default"></td>
					    		<td class="show-default text-end">8,000,000.00</td>
					    		<td class="show-default"></td>
					    		<td class="show-default">Imported</td>
					    		<td class="show-default"><a href="#" class="recon-entry-link text-green fw-500">Reconciled</a></td>
					    		<td class="show-all d-none text-end">10,000.00</td>
					    		<td class="show-all d-none text-end"></td>
					    		<td class="show-all d-none text-end"></td>
					    		<td class="show-all d-none text-end"></td>
					    		<td class="show-all d-none">Mar 2, 2024 02:13 AM</td>
					    		<td class="show-all d-none">Mira Jhontana Reyes</td>
					    		<td class="show-all d-none">
					    			<span class="text-nowrap">
				              <a class="me-1 edit-record ">
				                <i class="ti ti-edit"></i>
				              </a>
				              <a class="delete-record me-1 text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url=""><i class="ti ti-trash"></i></a>
				              <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
					              <i class="ti ti-dots-vertical"></i>
					            </a>
				            </span>
				          </td>
					    	</tr>
					    	<tr>
					    		<td class="show-default"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record"></td>
					    		<td class="show-all d-none"><a href="">QCRB3901USD0000001</a></td>
					    		<td class="show-default">Sep 23, 2024</td>
					    		<td class="show-default">Opening Balance:</td>
					    		<td class="show-default"></td>
					    		<td class="show-default"></td>
					    		<td class="show-default"></td>
					    		<td class="show-default text-end">10,000,000.00</td>
					    		<td class="show-default"></td>
					    		<td class="show-default"></td>
					    		<td class="show-default"></td>
					    		<td class="show-all d-none text-end">10,000.00</td>
					    		<td class="show-all d-none text-end"></td>
					    		<td class="show-all d-none text-end"></td>
					    		<td class="show-all d-none text-end"></td>
					    		<td class="show-all d-none">Mar 2, 2024 02:13 AM</td>
					    		<td class="show-all d-none">Pamela-Ruth Esquivel</td>
					    		<td class="show-all d-none">
					    			<span class="text-nowrap">
				              <a class="me-1 edit-record ">
				                <i class="ti ti-edit"></i>
				              </a>
				              <a class="delete-record me-1 text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url=""><i class="ti ti-trash"></i></a>
				              <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
					              <i class="ti ti-dots-vertical"></i>
					            </a>
				            </span>
				          </td>
					    	</tr>
					    </tbody>
				    </table>
				  </div>
				  <div class="card-footer d-flex align-items-center py-1 bg-transparent">
	          <p class="m-0 text-muted fs-5">Showing <span>1</span> to <span>8</span> of <span>16</span> entries</p>
	          <ul class="pagination m-0 ms-auto">
	            <li class="page-item disabled">
	              <a class="page-link" href="#" tabindex="-1" aria-disabled="true">
	                <i class="ti ti-chevron-left icon"></i>
	              </a>
	            </li>
	            <li class="page-item"><a class="page-link" href="#">1</a></li>
	            <li class="page-item active"><a class="page-link" href="#">2</a></li>
	            <li class="page-item"><a class="page-link" href="#">3</a></li>
	            <li class="page-item"><a class="page-link" href="#">4</a></li>
	            <li class="page-item"><a class="page-link" href="#">5</a></li>
	            <li class="page-item">
	              <a class="page-link" href="#">
	                <i class="ti ti-chevron-right icon"></i>
	              </a>
	            </li>
	          </ul>
	        </div>
				</div>

				{{-- Empty Table with Record Opening Balance Start --}}
	      <!--div class="card mb-3">
					<div class="table-responsive">
				    <table class="table table-vcenter card-table text-nowrap">
				      <thead>
					      <tr>
					        <th id="checksort-rem" class="show-default bg-white text-primary w-1">
					          <input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record">
					        </th>
					        <th class="show-all d-none bg-white text-primary">Bank Code</th>
					        <th class="show-default bg-white text-primary">Date</th>
					        <th class="show-default bg-white text-primary">Description</th>
					        <th class="show-default bg-white text-primary">Reference ID</th>
					        <th class="show-default text-end bg-white text-primary ">Withdrawal</th>
					        <th class="show-default text-end bg-white text-primary ">Deposit</th>
					        <th class="show-default text-end bg-white text-primary ">Running Balance</th>
					        <th class="show-default bg-white text-primary">Remarks</th>
					        <th class="show-default bg-white text-primary">Data Source</th>
					        <th class="show-default bg-white text-primary">Recon Status</th>
					        <th class="show-all d-none text-end bg-white text-primary ">VAT Input</th>
					        <th class="show-all d-none text-end bg-white text-primary ">VAT Output</th>
					        <th class="show-all d-none text-end bg-white text-primary ">Conversion Rate</th>
					        <th class="show-all d-none bg-white text-primary bg-white text-primary ">Source Docs</th>
					        <th class="show-all d-none bg-white text-primary ">Added At</th>
					        <th class="show-all d-none bg-white text-primary ">Added By</th>
					        <th class="show-all d-none bg-white text-primary " class="text-end">Action</th>
					      </tr>
					    </thead>
					    <tbody id="entitybody">
					    	<tr>
				          <td colspan="10" class="text-center">
				          	<div class="empty">
										  <div class="mb-4">
										    <img src="{{ asset('doi/assets/illustrations/No data-amico.svg') }}" height="128" alt="">
										  </div>
										  <p class="empty-title text-muted fs-3">No entries found</p>
										  <p class="empty-subtitle text-muted">
										    Set-up an Opening Balance first before adding bank transactions.
										  </p>
					            <div class="empty-action">
						            <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#mdl-openbal">
						              Record Opening Balance
						            </a>
						          </div>
										</div>
				          </td>
				        </tr>
					    </tbody>
				    </table>
				  </div>
				</div-->
				{{-- Empty Table with Record Opening Balance End --}}
			</div>
			<div class="tab-pane" id="tab-unrecon-tranx">		
				<div class="row pt-0 mt-0 ps-2">
					<div class="col-sm-6 col-lg-2 mb-2" id="card-widget">
					  <a href="#" class="card-link card card-sm border-0 p-0">
					    <div class="card-body p-2">
					      <div class="row align-items-center">
					        <div class="col-auto">
					          <span class="avatar avatar-xs fs-3 bg-primary-lt"><i class="ti ti-building-bank"></i></span>
					        </div>
					        <div class="col ps-1">
					          <div class="subheader">Bank Running Balance</div>
					          <div class="fw-bold fs-4">306,040,000.00</div>
					        </div>
					      </div>
					    </div>
					  </a>
					</div>	
					<div class="col-sm-6 col-lg-2 mb-2" id="card-widget">
					  <a href="#" class="card-link card card-sm border-0 p-0">
					    <div class="card-body p-2">
					      <div class="row align-items-center">
					        <div class="col-auto">
					          <span class="avatar avatar-xs fs-3 bg-teal-lt"><i class="ti ti-file-import"></i></span>
					        </div>
					        <div class="col ps-1">
					          <div class="subheader">Bank Inflows</div>
					          <div class="fw-bold fs-4">153,020,000.00</div>
					        </div>
					      </div>
					    </div>
					  </a>
					</div>	
					<div class="col-sm-6 col-lg-2 mb-2" id="card-widget">
					  <a href="#" class="card-link card card-sm border-0 p-0">
					    <div class="card-body p-2">
					      <div class="row align-items-center">
					        <div class="col-auto">
					          <span class="avatar avatar-xs fs-3 bg-pink-lt"><i class="ti ti-file-export"></i></span>
					        </div>
					        <div class="col ps-1">
					          <div class="subheader">Bank Outflows</div>
					          <div class="fw-bold fs-4">153,020,000.00</div>
					        </div>
					      </div>
					    </div>
					  </a>
					</div>	
				</div>
	      <div class="card mb-3">
					<div class="table-responsive">
				    <table class="table table-vcenter card-table text-nowrap">
				      <thead>
					      <tr>
					        <th id="checksort-rem" class="show-default bg-white text-primary w-1">
					          <input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record">
					        </th>
					        <th class="show-all d-none bg-white text-primary">Bank Code</th>
					        <th class="show-default bg-white text-primary">Date</th>
					        <th class="show-default bg-white text-primary">Description</th>
					        <th class="show-default bg-white text-primary">Reference ID</th>
					        <th class="show-default text-end bg-white text-primary ">Withdrawal</th>
					        <th class="show-default text-end bg-white text-primary ">Deposit</th>
					        <th class="show-default text-end bg-white text-primary ">Running Balance</th>
					        <th class="show-default bg-white text-primary">Remarks</th>
					        <th class="show-default bg-white text-primary">Data Source</th>
					        <th class="show-default bg-white text-primary">Recon Status</th>
					        <th class="show-all d-none text-end bg-white text-primary ">VAT Input</th>
					        <th class="show-all d-none text-end bg-white text-primary ">VAT Output</th>
					        <th class="show-all d-none text-end bg-white text-primary ">Conversion Rate</th>
					        <th class="show-all d-none bg-white text-primary bg-white text-primary ">Source Docs</th>
					        <th class="show-all d-none bg-white text-primary ">Added At</th>
					        <th class="show-all d-none bg-white text-primary ">Added By</th>
					        <th class="show-all d-none bg-white text-primary " class="text-end">Action</th>
					      </tr>
					    </thead>
					    <tbody id="entitybody">
					    	<tr>
					    		<td class="show-default"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record"></td>
					    		<td class="show-all d-none"><a href="">QCRB3901USD0000007</a></td>
					    		<td class="show-default">Sep 25, 2024</td>
					    		<td class="show-default"><a class="cursor-pointer" data-bs-toggle="modal" data-bs-target="#mdl-banktrans-info">Woodworks Repair</a></td>
					    		<td class="show-default">PC110002302-123211</td>
					    		<td class="show-default text-end">10,000.00</td>
					    		<td class="show-default"></td>
					    		<td class="show-default text-end">108,000,000.00</td>
					    		<td class="show-default">Partial payment for WOODPAL</td>
					    		<td class="show-default">Manual Input</td>
					    		<td class="show-default"><a href="#" class="text-yellow fw-500" data-bs-toggle="modal" data-bs-target="#mdl-recon">Unreconciled</a></td>
					    		<td class="show-all d-none text-end">1,000.00</td>
					    		<td class="show-all d-none  text-end"></td>
					    		<td class="show-all d-none  text-end">USD 62.09</td>
					    		<td class="show-all d-none ">
					    			<a href="#" class="badge badge-link bg-muted-lt text-decoration-none fw-normal fs-4">	
					    				<i class="ti ti-paperclip"></i> 2
					    			</a>
					    		</td>
					    		<td class="show-all d-none ">Mar 2, 2024 02:13 AM</td>
					    		<td class="show-all d-none ">Cyrix Joshua Corpuz</td>
					    		<td class="show-all d-none ">
					    			<span class="text-nowrap">
				              <a class="me-1 edit-record ">
				                <i class="ti ti-edit"></i>
				              </a>
				              <a class="delete-record me-1 text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url=""><i class="ti ti-trash"></i></a>
				              <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
					              <i class="ti ti-dots-vertical"></i>
					            </a>
				            </span>
				          </td>
					    	</tr>
					    	<tr>
					    		<td class="show-default"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record"></td>
					    		<td class="show-all d-none"><a href="">QCRB3901USD0000006</a></td>
					    		<td class="show-default">Sep 25, 2024</td>
					    		<td class="show-default"><a class="cursor-pointer" data-bs-toggle="modal" data-bs-target="#mdl-banktrans-info">Ridgeway Bank</a></td>
					    		<td class="show-default"></td>
					    		<td class="show-default text-end">2,000,000.00</td>
					    		<td class="show-default"></td>
					    		<td class="show-default text-end">8,000,000.00</td>
					    		<td class="show-default">Partial Payment Only</td>
					    		<td class="show-default">Imported</td>
					    		<td class="show-default"><span class="text-yellow fw-500">Unreconciled</span></td>
					    		<td class="show-all d-none text-end">10,000.00</td>
					    		<td class="show-all d-none text-end"></td>
					    		<td class="show-all d-none text-end"></td>
					    		<td class="show-all d-none text-end"></td>
					    		<td class="show-all d-none">Mar 2, 2024 02:13 AM</td>
					    		<td class="show-all d-none text-end">Pamela Reichelle Dignadice</td>
					    		<td class="show-all d-none">
					    			<span class="text-nowrap">
				              <a class="me-1 edit-record ">
				                <i class="ti ti-edit"></i>
				              </a>
				              <a class="delete-record me-1 text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url=""><i class="ti ti-trash"></i></a>
				              <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
					              <i class="ti ti-dots-vertical"></i>
					            </a>
				            </span>
				          </td>
					    	</tr>
					    	<tr>
					    		<td class="show-default"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record"></td>
					    		<td class="show-all d-none"><a href="">QCRB3901USD0000005</a></td>
					    		<td class="show-default">Sep 24, 2024</td>
					    		<td class="show-default"><a class="cursor-pointer" data-bs-toggle="modal" data-bs-target="#mdl-banktrans-info">7-Eleven</a></td>
					    		<td class="show-default"></td>
					    		<td class="show-default text-end">1,045.00</td>
					    		<td class="show-default"></td>
					    		<td class="show-default text-end">8,000,000.00</td>
					    		<td class="show-default"></td>
					    		<td class="show-default">Imported</td>
					    		<td class="show-default"><span class="text-yellow fw-500">Unreconciled</span></td>
					    		<td class="show-all d-none text-end">10,000.00</td>
					    		<td class="show-all d-none text-end"></td>
					    		<td class="show-all d-none text-end"></td>
					    		<td class="show-all d-none">
					    			<a href="#" class="badge badge-link bg-muted-lt text-decoration-none fw-normal fs-4">	
					    				<i class="ti ti-paperclip"></i> 1
					    			</a>
					    		</td>
					    		<td class="show-all d-none">Mar 2, 2024 02:13 AM</td>
					    		<td class="show-all d-none">Axllan Benedick Nuevo</td>
					    		<td class="show-all d-none">
					    			<span class="text-nowrap">
				              <a class="me-1 edit-record ">
				                <i class="ti ti-edit"></i>
				              </a>
				              <a class="delete-record me-1 text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url=""><i class="ti ti-trash"></i></a>
				              <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
					              <i class="ti ti-dots-vertical"></i>
					            </a>
				            </span>
				          </td>
					    	</tr>
					    	<tr>
					    		<td class="show-default"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record"></td>
					    		<td class="show-all d-none"><a href="">QCRB3901USD0000004</a></td>
					    		<td class="show-default">Sep 24, 2024</td>
					    		<td class="show-default"><a class="cursor-pointer" data-bs-toggle="modal" data-bs-target="#mdl-banktrans-info">Payment: Truxton Property Management</a></td>
					    		<td class="show-default"></td>
					    		<td class="show-default text-end"></td>
					    		<td class="show-default text-end">1,509,000.00</td>
					    		<td class="show-default text-end">8,000,000.00</td>
					    		<td class="show-default" class="show-default"></td>
					    		<td class="show-default">Imported</td>
					    		<td class="show-default"><span class="text-yellow fw-500">Unreconciled</span></td>
					    		<td class="show-all d-none text-end"></td>
					    		<td class="show-all d-none text-end">10,509.00</td>
					    		<td class="show-all d-none text-end"></td>
					    		<td class="show-all d-none">
					    			<a href="#" class="badge badge-link bg-muted-lt text-decoration-none fw-normal fs-4">	
					    				<i class="ti ti-paperclip"></i> 1
					    			</a></td>
					    		<td class="show-all d-none">Mar 2, 2024 02:13 AM</td>
					    		<td class="show-all d-none">Bethy Mae Badiola</td>
					    		<td class="show-all d-none">
					    			<span class="text-nowrap">
				              <a class="me-1 edit-record ">
				                <i class="ti ti-edit"></i>
				              </a>
				              <a class="delete-record me-1 text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url=""><i class="ti ti-trash"></i></a>
				              <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
					              <i class="ti ti-dots-vertical"></i>
					            </a>
				            </span>
				          </td>
					    	</tr>
					    </tbody>
				    </table>
				  </div>
				</div>
			</div>
		</div>
	</div>
@endsection

@section('modals')


{{-- Alert Mismatch Modal: Modal for alerting users for Mismatch Balances in Reconciliation --}}
	<div class="modal modal-blur fade" id="mdl-recon-mismatch" tabindex="-1" role="dialog" aria-hidden="true">
	  <div class="modal-dialog {{-- modal-sm --}} modal-dialog-centered" role="document">
	    <div class="modal-content">
	      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
	      <div class="modal-status bg-danger"></div>
	      <div class="modal-body text-center py-4">
	        <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
	        <h3>Warning: The amounts you are trying to reconcile do not match.</h3>
	        <div class="text-muted">
						<p>Please review the discrepancy and ensure the transactions are correctly matched before proceeding.</p>
						<p><b>Note:</b> Reconciliation cannot be completed until the discrepancies are resolved.</p>
					</div>
	      </div>
	      <div class="modal-footer">
	        <div class="w-100">
	          <div class="row">
	            <div class="col"><a href="#" class="btn w-100" data-bs-toggle="modal" data-bs-target="#mdl-banktrans-info">
                Go Back
              </a>
	            </div>
	            <div class="col"><a id="btn-confirmed-cancelrecon" href="#" class="btn btn-danger w-100" data-bs-dismiss="modal">Cancel Reconciliation</a>
	            </div>
	          </div>
	        </div>
	      </div>
	    </div>
	  </div>
	</div>
{{-- Alert Mismatch Modal End --}}

	<div class="modal modal-right large fade" id="mdl-banktrans-info"{{--  data-bs-backdrop="static" data-bs-keyboard="false" --}} tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
        	<div>
        		<h5 class="modal-title" id="addBankTransLabel">Bank Transaction Details</h5>
		      	<div>ADB *****3844 Savings Account</div>
		      </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-0">
	        <ul class="nav nav-tabs-primary tabs-line px-2" data-bs-toggle="tabs">
						<li class="nav-item ">
							<a href="#tab-tranx" class="nav-link active" data-bs-toggle="tab">Transaction Details </a>
						</li>
						<li class="nav-item">
							<a href="#tab-recon" class="nav-link" data-bs-toggle="tab">Recon Details</a>
						</li>
						<li class="nav-item">
							<a href="#tab-logs" class="nav-link" data-bs-toggle="tab">Activity Logs</a>
						</li>
					</ul>
					<div class="card-body p-0">
						<div class="tab-content">
							<div class="tab-pane active show p-3 bg-white" id="tab-tranx">
								<div class="d-flex align-items-center border-bottom mb-3">
									<h4 class="card-title">Bank Transaction Entry</h4>
									<div class="ms-auto mb-3">
		              	<button id="edit-bank-entry" class="btn btn-sm-new-variation px-2 me-1" type="button">
		                  <i class="ti ti-edit fs-4 me-1 pe-0"></i> Edit
		                </button>
		              	<button id="btn-delete-bankentry" class="btn btn-sm-new-variation btn-danger px-2" type="button">
		                  <i class="ti ti-trash fs-4 me-1 pe-0"></i> Delete
		                </button>
		              	<button id="" class="cancel-edit btn btn-sm-new-variation px-2 me-1 d-none" type="button">Cancel Edit</button>
		              	<button id="btn-save-bankentry" class="btn btn-sm-new-variation btn-primary px-2 me-1 d-none" type="button">
		                  <i class="ti ti-check fs-4 me-1 pe-0"></i> Save
		                </button>
		              </div>
		            </div>
			          <form>
			            <div class="form-group mb-3 row d-flex align-items-center">
			              <label class="form-label col-5 col-form-label">Bank Transaction Code</label>
			              <div class="col">
											<div class="fs-3 text-primary">
												BPI3849PHP0005678 
												<a class="link-secondary cursor-pointer text-decoration-none ps-2" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
	                      	<i class="ti ti-files fs-3"></i>
	                      </a>
	                    </div>
			              </div>
			            </div>
			            <div class="form-group mb-3 row">
			              <label class="form-label col-3 col-form-label required">Transaction Date</label>
			              <div class="col">
		                  <div class="input-group input-group-flat">
		                    <input type="text" id="transaction-date" class="form-control editable-field" value="Sep 24, 2024" readonly>
		                    <span class="input-group-text">
		                      <a class="copy-button link-secondary cursor-pointer text-decoration-none" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
		                      	<i class="ti ti-files fs-3"></i>
		                      </a>
		                    </span>
		                  </div>
			              </div>
			            </div>
			            <div class="form-group mb-3 row">
			              <label class="form-label col-3 col-form-label required">Description</label>
			              <div class="col">
		                  <div class="input-group input-group-flat">
		                  	<textarea class="form-control editable-field" id="remarks-field" name="remarks" rows="2" placeholder="Remarks" readonly>Sample Desription</textarea>
		                    <span class="input-group-text">
		                      <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
		                      	<i class="ti ti-files fs-3"></i>
		                      </a>
		                    </span>
		                  </div>
			              </div>
			            </div>
			            <div class="form-group mb-3 row">
			              <label class="form-label col-3 col-form-label">Reference ID</label>
			              <div class="col">
		                  <div class="input-group input-group-flat">
			                	<input type="text" class="form-control editable-field" placeholder="Reference ID" readonly>
		                    <span class="input-group-text">
		                      <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
		                      	<i class="ti ti-files fs-3"></i>
		                      </a>
		                    </span>
		                  </div>
			              </div>
			            </div>
			            <div class="form-group mb-3 row">
			            	{{-- !! Note: !! If withdrawal, use this label please :) --}}
			              <label class="text-pink form-label col-3 col-form-label required">Withdrawal</label>
			            	{{-- !! Note: !! If deposit, use this label please. Commented code line below :) --}}
			              {{-- <label class="text-green form-label col-3 col-form-label required">Deposit</label> --}}
			              <div class="col">
		                  <div class="input-group input-group-flat">
			                	<input type="text" class="form-control editable-field" placeholder="Withdrawal" readonly>
		                    <span class="input-group-text">
		                      <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
		                      	<i class="ti ti-files fs-3"></i>
		                      </a>
		                    </span>
		                  </div>
			              </div>
			            </div>
			            <div class="form-group mb-3 row">
			              <label class="form-label col-3 col-form-label required">Running Balance</label>
			              <div class="col">
		                  <div class="input-group input-group-flat">
			                	<input type="text" class="form-control editable-field" placeholder="Running Balance"readonly> 
		                    <span class="input-group-text">
		                      <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
		                      	<i class="ti ti-files fs-3"></i>
		                      </a>
		                    </span>
		                  </div>
			              </div>
			            </div>
			            <div class="form-group mb-3 row">
			              <label class="form-label col-3 col-form-label">Remarks</label>
			              <div class="col">
		                  <div class="input-group input-group-flat">
			                	<textarea class="form-control editable-field" id="remarks-field" name="remarks" rows="2" placeholder="Remarks" readonly>Sample remarks here Sample remarks here</textarea>
		                    <span class="input-group-text">
		                      <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
		                      	<i class="ti ti-files fs-3"></i>
		                      </a>
		                    </span>
		                  </div>
			              </div>
			            </div>
			            <div class="form-group mb-3 row d-flex align-items-center">
			              <label class="form-label col-3 col-form-label">Data Source</label>
			              <div class="col">
											<div class="fs-autogen">Manual Input</div>
			              </div>
			            </div>
			            <div class="form-group mb-3 row d-flex align-items-center">
			              <label class="form-label col-3 col-form-label">Recon Status</label>
			              <div class="col">
											<div class="fs-autogen text-yellow fw-500">Unreconciled</div>
			              </div>
			            </div>
			            <div class="form-group mb-3 row">
			              <label class="form-label col-3 col-form-label">VAT Input</label>
			              <div class="col">
		                  <div class="input-group input-group-flat">
				                <input type="text" step="0.01" id="vat-in-dis" class="maskedInput form-control editable-field" placeholder="VAT Input" data-hidden-input="vat_input" value="1200" readonly>
						            <input type="hidden" id="vat_input" name="vat_input"/>
		                    <span class="input-group-text">
		                      <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
		                      	<i class="ti ti-files fs-3"></i>
		                      </a>
		                    </span>
		                  </div>
			              </div>
			            </div>
			            <div class="form-group mb-3 row">
			              <label class="form-label col-3 col-form-label">VAT Output</label>
			              <div class="col">
		                  <div class="input-group input-group-flat">
				              	<input type="text" step="0.01" id="vat-out-dis" class="maskedInput form-control editable-field" placeholder="VAT Output" data-hidden-input="vat_output" readonly>
						            <input type="hidden" id="vat_output" name="vat_output" />
		                    <span class="input-group-text">
		                      <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
		                      	<i class="ti ti-files fs-3"></i>
		                      </a>
		                    </span>
		                  </div>
					          </div>
			            </div>
			            <div class="form-group mb-3 row">
			              <label class="form-label col-3 col-form-label">Conversion Rate</label>
			              <div class="col">
		                  <div class="input-group input-group-flat">
			                	<input type="text" class="form-control editable-field" placeholder="Conversion Rate" readonly>
		                    <span class="input-group-text">
		                      <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
		                      	<i class="ti ti-files fs-3"></i>
		                      </a>
		                    </span>
		                  </div>
			              </div>
			            </div>
			            <div class="form-group mb-3 row d-flex align-items-center">
			              <label class="form-label col-3 col-form-label">Added At</label>
			              <div class="col">
											<div class="fs-autogen">Feb 16, 2024 04:17 PM</div>
			              </div>
			            </div>
			            <div class="form-group mb-3 row d-flex align-items-center">
			              <label class="form-label col-3 col-form-label">Added By</label>
			              <div class="col">
											<div class="fs-autogen">Mira Reyes</div>
			              </div>
			            </div>
									<hr />
									<div class="sourcedoc-section mb-4">
										<h4>Source Document</h4>
										{{-- Attachment file entry start --}}
										<div class="row d-flex align-items-center mb-3">
										  <div id="view-file-section" class="col-9 ms-3 p-0">
										  	<a id="source-doc" href="#" class="card-link card card-sm">
											    <div class="card-body bg-primary-lt p-2">
											      <div class="row align-items-center">
											        <div class="col-auto">
											          <span class="avatar avatar-sm bg-primary-lt"><i class="ti ti-paperclip icon"></i></span>
											        </div>
											        <div class="d-flex col ps-1">
											          <div class="">
												          <div class="fw-bold text-muted fs-4">Bank Statement</div>
												          <div class="text-primary fs-5">some_sample_filename.pdf</div>
												        </div>
											        </div>
											      </div>
											    </div>
											  </a>
											</div>
										  <div class="col-auto d-none" id="btn-remove-file">
										  	<a class="btn btn-outline-google btn-icon border-0 cursor-pointer" aria-label="remove-file" title="Remove File" data-bs-toggle="tooltip" data-bs-placement="top">
			                  	<i class="ti ti-trash icon"></i>
			                	</a>
			                </div>
											<div id="file-upload-section" class="col-9 ms-2 pe-0 d-none">
												<input type="file" class="form-control" />
											</div>
										</div>
										{{-- Attachment file entry end --}}
				            <div class="form-group mb-3 row">
				              <label class="form-label col-3 col-form-label">Statement Date</label>
				              <div class="col">
			                  <div class="input-group input-group-flat">
				               	 	<input type="text" class="form-control editable-field" placeholder="Statement Date" readonly>
			                    <span class="input-group-text">
			                      <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
			                      	<i class="ti ti-files fs-3"></i>
			                      </a>
			                    </span>
			                  </div>
				              </div>
				            </div>
				            <div class="form-group mb-3 row">
				              <label class="form-label col-3 col-form-label">Reference</label>
				              <div class="col">
			                  <div class="input-group input-group-flat">
				                	<input type="text" class="form-control editable-field" placeholder="Reference" readonly>
			                    <span class="input-group-text">
			                      <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
			                      	<i class="ti ti-files fs-3"></i>
			                      </a>
			                    </span>
			                  </div>
				              </div>
				            </div>
				            <div class="form-group mb-3 row">
				              <label class="form-label col-3 col-form-label">Description</label>
				              <div class="col">
			                  <div class="input-group input-group-flat">
				                	<textarea class="form-control editable-field" id="remarks-field" name="remarks" rows="2" placeholder="Remarks" readonly>Sample Description</textarea>
			                    <span class="input-group-text">
			                      <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
			                      	<i class="ti ti-files fs-3"></i>
			                      </a>
			                    </span>
		                  	</div>
				              </div>
				            </div>
				            <div class="form-group mb-3 row">
				              <label class="form-label col-3 col-form-label">Remarks</label>
				              <div class="col">
			                  <div class="input-group input-group-flat">
				                	<textarea class="form-control editable-field" id="remarks-field" name="remarks" rows="2" placeholder="Remarks" readonly>Sample remarks here Sample remarks here</textarea>
			                    <span class="input-group-text">
			                      <a class="copy-button link-secondary text-decoration-none cursor-pointer" title="Copy" data-bs-toggle="tooltip" data-bs-placement="top">
			                      	<i class="ti ti-files fs-3"></i>
			                      </a>
			                    </span>
			                  </div>
				              </div>
				            </div>
				          </div>
				          <div id="edit-buttons" class="modal-footer mb-3 d-none">
				            <a class="cancel-edit btn flex-grow-1 ms-auto">Cancel Edit</a>
				            <button id="form-submit-btn" class="btn btn-primary flex-grow-1 me-auto" type="submit">Save</button>
		          		</div>
			          </form>
							</div>
							<div class="tab-pane" id="tab-recon">
								<div id="view-recon-section" class="px-3 m-1">
									<div class="d-flex align-item-center pt-2 {{-- px-3 m-1 --}}">
										<h4 class="card-title">Reconciled Transactions</h4>
										<div class="ms-auto">
			              	<button id="btn-edit-bankrecon" class="btn btn-sm-new-variation btn-outline-primary px-2" type="button">
			                  <i class="ti ti-edit fs-4 me-1 pe-0"></i> Edit
			                </button>
			              </div>
			            </div>
			            <div class="card bg-green-lt mb-3">
					          <div class="card-body py-1">
					          	<div class="d-flex align-items-center">
					          		<div>
							          	<div class="text-muted fs-6">Bank Recon ID:</div>
							          	<div id="id-bank-recon">
							          		<a class="fs-3 text-teal fw-500">PNB0958J00001</a>
							          		<span class=""></span>
							          	</div>
							          </div>
							          <div class="ms-auto"><a href="#" class="text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Copy"><i class="ti ti-copy icon"></i></a></div>
						          </div>
					          </div>
					        </div>
				          <div section="recon-stats" class="d-flex">
				          	<div class="badge badge-pill bg-green d-inline-flex align-items-center mr-2 mb-2">
			                <i class="ti ti-circle-check icon me-2"></i>
			                <span>Reconciled</span>
			              </div>
			              <div class="ms-auto fs-3">
			              	Amount: <span class="text-green fw-bold">₱ 10,000.00</span>
			              </div>
				          </div>
									<div class="list-group-item mb-3">
				            <div class="row">
				              <div class="col text-truncate">
				                <span class="text-body d-block fw-500 fs-3"><a href="#" target="_blank" class="text-teal">PR240322000001</a> - ₱10,000.00</span>
				                <div class="text-muted text-truncate mt-n1">Project: Truxton Property Management</div>
				                <div class="text-muted text-truncate mt-n1">Purpose: Scaffolding</div>
				              </div>
				            </div>
				          </div>
								</div>
								<div id="edit-recon-section" class="d-none">
									<div class="d-flex align-item-center pt-2 px-3 m-1">
										<h4 class="card-title">Edit Reconciliation</h4>
										<div class="ms-auto">
			              	<button class="btn-cancel-bankrecon btn btn-sm-new-variation btn-outline-red px-2 me-1" type="button">
		                  <i class="ti ti-x fs-4 me-1 pe-0"></i>Cancel Edit</button>
		              		<button class="btn-submit-bankrecon btn btn-sm-new-variation btn-primary px-2" type="button">
		                  <i class="ti ti-check fs-4 me-1 pe-0"></i>Confirm</button>
			              </div>
			            </div>

					        <div class="bankdetails-section bg-yellow-lt p-3 border-bottom">
					        	<h4 class="fw-500 text-black">Bank Transaction for Reconciliation</h4>
					        	<div class="list-group-item bg-yellow-lt">
					            <div class="row">
					              <div class="col text-truncate">
					              	<div class="d-flex">
					                	<div class="text-body d-block fw-500 fs-3"><span class="text-yellow">Withdrawal Amount</span> - ₱10,000.00 <a href="#" class="text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Copy Amount"><i class="ti ti-copy"></i></a></div>
					                	<div class="ms-auto text-muted">Sep 23 2024</div>
					                </div>
					                <div class="text-muted text-truncate mt-n1">Reference ID: <span class="badge badge-pill bg-dark-lt fw-normal fs-5">11023</span> <a href="#" class="text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Copy Reference ID"><i class="ti ti-copy"></i></a></div>
					                <div class="text-muted text-truncate mt-n1">Description: Woodworks Repair <a href="#" class="text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Copy Description"><i class="ti ti-copy"></i></a></div>
					                <div class="text-muted text-truncate mt-n1">Remarks: Partial Payment Only <a href="#" class="text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Copy Remarks"><i class="ti ti-copy"></i></a></div>
					              </div>
					            </div>
					          </div>
					        </div>
					        <div id="reconciled-section" class="bg-green-lt p-3 border-bottom border-success border-2 border-green">
					        	<h4 class="fw-500 text-black">Reconciled Entries</h4>
					        	<div id="no-entry-marker" class="list-group-item bg-teal-lt">
					            <div class="row text-center text-muted">
					            	<div class="fw-bold">No entries reconciled yet. </div>
					            	<div><u>Match</u> or <u>Select</u> from the items below to reconcile this transaction.</div>
					            </div>
					          </div>
					        	<!--div class="list-group-item bg-teal-lt">
					            <div class="row">
					            	<div id="recon-check-marker" class="col-auto d-flex align-items-center">
					            		<span class="checked-recon"><i class="ti ti-check"></i></span>
					            	</div>
					            	<div class="col text-truncate">
					                <span href="#" class="text-body d-block fw-500 fs-3"><a href="#" class="text-teal">PR240322000001</a> - ₱10,000.00</span>
					                <div class="text-muted text-truncate mt-n1">Project: Truxton Property Management</div>
					                <div class="text-muted text-truncate mt-n1">Customer: Scarlet Reyes</div>
					                <div class="text-muted text-truncate mt-n1">Purpose: Scaffolding</div>
					              </div>
					              <div class="col-auto align-self-center">
					              	<button class="btn btn-sm-new-variation btn-muted" type="button">
					                  Remove
					                </button>
					              </div>
					            </div>
					          </div-->
					        </div>
					        <div id="possible-exact-section" class="border-bottom border-primary border-1">
					        	<div class="accordion bg-primary-lt">
						          <div class="accordion-item rounded-0">
						            <h2 class="accordion-header" id="heading-1">
						              <button class="accordion-button " type="button" data-bs-toggle="collapse" data-bs-target="#collapse-1" aria-expanded="true">
						                <h4 class="text-black fw-500 mb-0">Possible Exact Matches</h4>
						                <div class="col-auto align-self-center ms-2">
				                      <span class="form-help" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="Select the exact match if available." data-bs-html="true" data-bs-trigger="hover focus">?</span>
				                    </div>
						              </button>
						            </h2>
						            <div id="collapse-1" class="accordion-collapse collapse show" data-bs-parent="#accordion-example">
						              <div class="accordion-body pt-0">
						               	<div class="search-categories mb-3">
														  <form id="search-model" >
														    <span class="input-icon">
														      <input id="indexSearch" type="text" class="form-control form-control" placeholder="Search" name="search" value="{{ request()->search ?? '' }}">
														      <span class="input-icon-addon me-3">
														        <i class="ti ti-search icon"></i>
														      </span>
														    </span>
														  </form>
														</div>
									        	<div class="list-group-item exact-match border-top">
									            <div class="row">
									            	<div id="recon-check-marker"></div>
									              <div class="col text-truncate">
									                <span href="#" class="text-body d-block fw-500 fs-3"><a href="#" target="_blank" id="recon-doc-id">BA240315000052</a> - ₱10,000.00</span>
									                <div class="text-muted text-truncate mt-n1">Project: Scarlett</div>
									                <div class="text-muted text-truncate mt-n1">Purpose: Employee's Bonuses</div>
									              </div>
									              <div class="col-auto align-self-center">
									              	<button class="btn btn-sm-new-variation btn-match btn-primary" type="button">
									                  Match
									                </button>
									              </div>
									            </div>
									          </div>
						              </div>
						            </div>
						          </div>
						        </div>
					        </div>
					        <div id="match-multiple-section" class="p-3">
					        	<div class="d-flex align-items-center mb-3">
					        		<h4 class="fw-500 mb-0">Match Multiple Transactions</h4>
				              <div class="col-auto ms-2">
				                <span class="form-help" data-bs-toggle="popover" data-bs-placement="top"
				                data-bs-content="Multiple transactions can be selected to match the transaction amount."
				                data-bs-html="true" data-bs-trigger="hover focus">?</span>
				              </div>
						        	<div class="ms-auto">
						        		<div class="search-categories">
												  <form id="search-model" >
												    <span class="input-icon">
												      <input id="indexSearch" type="text" class="form-control form-control" placeholder="Search" name="search" value="{{ request()->search ?? '' }}">
												      <span class="input-icon-addon me-3">
												        <i class="ti ti-search icon"></i>
												      </span>
												    </span>
												  </form>
												</div>
						        	</div>
						        </div>
					          <div class="list-group-item multiple-match border-top">
					            <div class="row">
					            	<div id="recon-check-marker"></div>
					              <div class="col text-truncate">
					                <span href="#" class="text-body d-block fw-500 fs-3"><a href="#" target="_blank" id="recon-doc-id">PR240322000003</a> - ₱2,000.00</span>
					                <div class="text-muted text-truncate mt-n1">Project: PR1J</div>
					                <div class="text-muted text-truncate mt-n1">Vendor: Scarlet Reyes</div>
					                <div class="text-muted text-truncate mt-n1">Purpose: Sample purpose stated here</div>
					              </div>
					              <div class="col-auto align-self-center">
					              	<button class="btn btn-sm-new-variation btn-outline-primary btn-select" type="button">
					                  Select
					                </button>
					              </div>
					            </div>
					          </div>
					          <div class="list-group-item multiple-match border-top">
					            <div class="row">
					            	<div id="recon-check-marker"></div>
					              <div class="col text-truncate">
					                <span href="#" class="text-body d-block fw-500 fs-3"><a href="#" target="_blank" id="recon-doc-id">PR240322000004</a> - ₱3,000.00</span>
					                <div class="text-muted text-truncate mt-n1">Project: PR1J</div>
					                <div class="text-muted text-truncate mt-n1">Vendor: Scarlet Reyes</div>
					                <div class="text-muted text-truncate mt-n1">Purpose: Sample purpose stated here</div>
					              </div>
					              <div class="col-auto align-self-center">
					              	<button class="btn btn-sm-new-variation btn-outline-primary btn-select" type="button">
					                  Select
					                </button>
					              </div>
					            </div>
					          </div>
					          <div class="list-group-item multiple-match border-top">
					            <div class="row">
					            	<div id="recon-check-marker"></div>
					              <div class="col text-truncate">
					                <span href="#" class="text-body d-block fw-500 fs-3"><a href="#" target="_blank" id="recon-doc-id">PR240322000005</a> - ₱5,000.00</span>
					                <div class="text-muted text-truncate mt-n1">Project: PR1J</div>
					                <div class="text-muted text-truncate mt-n1">Vendor: Scarlet Reyes</div>
					                <div class="text-muted text-truncate mt-n1">Purpose: Sample purpose stated here</div>
					              </div>
					              <div class="col-auto align-self-center">
					              	<button class="btn btn-sm-new-variation btn-outline-primary btn-select" type="button">
					                  Select
					                </button>
					              </div>
					            </div>
					          </div>
					        </div>

				          <div id="recon-editbtn-section" class="modal-footer mb-3 d-none">
				            <a class="btn-cancel-bankrecon btn btn-outline-red flex-grow-1 ms-auto">Cancel Edit</a>
				            <button id="form-submit-btn" class="btn btn-primary flex-grow-1 me-auto" type="submit">Save</button>
		          		</div>
								</div>
							</div>
							<div class="tab-pane p-3" id="tab-logs">
								<h4 class="card-title">Activity Logs</h4>
								{{-- Insert here activity logs  --}}
							</div>
						</div>
					</div>
	      </div>
        <div id="edit-recon-buttons" class="modal-footer border-top pt-2 d-none">
          <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Confirm Recon</button>
          <button type="button" class="btn btn-red btn-cancel-bankrecon">Cancel</button>
          <div class="ms-auto fs-3">
          	Pending: <span class="text-green fw-bold">₱ 0.00</span>
          </div>
          <!--div class="ms-auto fs-3">
          	Pending: <span class="text-orange fw-bold">₱ 10,000.00</span>
          </div-->
        </div>
      </div>
    </div>
  </div>

{{-- Record Opening Balance Modal Start  --}}
	<div class="modal fade" id="mdl-openbal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Record Opening Balance</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
        	<form>
	        	<div class="mb-3">
              <label class="form-label required">Opening Balance Date</label>
              <input type="text" class="form-control" name="openbal_date" id="openbal-date" required>
						</div>
	        	<div class="mb-3">
              <label class="form-label required">Opening Balance Amount</label>
              <input type="text" class="form-control" name="openbal_amt" id="openbal-amt" required>
						</div>
					</form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-primary">Save</button>
        </div>
      </div>
    </div>
  </div>
	<div class="modal modal-blur fade" id="mdl-openbalx" tabindex="-1" role="dialog" aria-hidden="true">
	  <div class="modal-dialog modal-dialog-centered" role="document">
	    <div class="modal-content">
	      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
	      <div class="modal-body">
	      	<form>
	        	<div class="mb-3">
              <label class="form-label required">Opening Balance Date</label>
              <input type="text" class="form-control" name="openbal_date" id="openbal-date" required>
						</div>
					</form>
	      </div>
	      <div class="modal-footer">
	        <div class="w-100">
	          <div class="row">
	            <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
	                Go Back
	              </a>
	            </div>
	            <div class="col"><a href="#" class="btn btn-danger w-100" data-bs-dismiss="modal">
	                Cancel Reconciliation
	              </a></div>
	          </div>
	        </div>
	      </div>
	    </div>
	  </div>
	</div>
{{-- Record Opening Balance Modal End --}}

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
	        	{{-- One file entry code block start --}}
						  <div id="bs-item" class="col-9 ms-3 mb-2 p-0">
						  	<a id="bs-file" href="#" target="_blank" class="card-link card card-sm">
							    <div class="card-body p-2">
							      <div class="row align-items-center">
							        <div class="col-auto">
							          <span class="avatar avatar-sm bg-primary-lt"><i class="ti ti-paperclip icon"></i></span>
							        </div>
							        <div class="d-flex col ps-1">
							          <div class="">
								          <div class="fw-bold text-muted fs-4">Sep 25, 2024</div>
								          <div class="text-primary fs-5">some_sample_filename.pdf</div>
								          <div class="text-muted fs-6 mt-1">This is a sample description</div>
								        </div>
							        </div>
							      </div>
							    </div>
							  </a>
							</div>
	        	{{-- One file entry code block start --}}
	        	{{-- One file entry code block start --}}
						  <div id="bs-item" class="col-9 ms-3 mb-2 p-0">
						  	<a id="bs-file" href="#" target="_blank" class="card-link card card-sm">
							    <div class="card-body p-2">
							      <div class="row align-items-center">
							        <div class="col-auto">
							          <span class="avatar avatar-sm bg-primary-lt"><i class="ti ti-paperclip icon"></i></span>
							        </div>
							        <div class="d-flex col ps-1">
							          <div class="">
								          <div class="fw-bold text-muted fs-4">Sep 25, 2024</div>
								          <div class="text-primary fs-5">some_sample_filename.pdf</div>
								          <div class="text-muted fs-6 mt-1">This is a sample description</div>
								        </div>
							        </div>
							      </div>
							    </div>
							  </a>
							</div>
	        	{{-- One file entry code block start --}}
	        	{{-- One file entry code block start --}}
						  <div id="bs-item" class="col-9 ms-3 mb-2 p-0">
						  	<a id="bs-file" href="#" target="_blank" class="card-link card card-sm">
							    <div class="card-body p-2">
							      <div class="row align-items-center">
							        <div class="col-auto">
							          <span class="avatar avatar-sm bg-primary-lt"><i class="ti ti-paperclip icon"></i></span>
							        </div>
							        <div class="d-flex col ps-1">
							          <div class="">
								          <div class="fw-bold text-muted fs-4">Sep 25, 2024</div>
								          <div class="text-primary fs-5">some_sample_filename.pdf</div>
								          <div class="text-muted fs-6 mt-1">This is a sample description</div>
								        </div>
							        </div>
							      </div>
							    </div>
							  </a>
							</div>
	        	{{-- One file entry code block start --}}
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

	<div class="modal fade" id="mdl-bs-filesX" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Bank Statement Attachments</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
        	<div class="row d-flex align-items-center mb-3">
					  <div id="bs-item" class="col-9 ms-3 mb-2 p-0">
					  	<a id="bs-file" href="#" class="card-link card card-sm">
						    <div class="card-body p-2">
						      <div class="row align-items-center">
						        <div class="col-auto">
						          <span class="avatar avatar-sm bg-primary-lt"><i class="ti ti-paperclip icon"></i></span>
						        </div>
						        <div class="d-flex col ps-1">
						          <div class="">
							          <div class="fw-bold text-muted fs-4">Sep 25, 2024</div>
							          <div class="text-primary fs-5">some_sample_filename.pdf</div>
							          <div class="text-muted fs-6 mt-1">This is a sample description</div>
							        </div>
						        </div>
						      </div>
						    </div>
						  </a>
						</div>
					  <div id="bs-item" class="col-9 ms-3 mb-2 p-0">
					  	<a id="bs-file" href="#" class="card-link card card-sm">
						    <div class="card-body p-2">
						      <div class="row align-items-center">
						        <div class="col-auto">
						          <span class="avatar avatar-sm bg-primary-lt"><i class="ti ti-paperclip icon"></i></span>
						        </div>
						        <div class="d-flex col ps-1">
						          <div class="">
							          <div class="fw-bold text-muted fs-4">Sep 25, 2024</div>
							          <div class="text-primary fs-5">some_sample_filename.pdf</div>
							          <div class="text-muted fs-6 mt-1">This is a sample description</div>
							        </div>
						        </div>
						      </div>
						    </div>
						  </a>
						</div>
					  <div id="bs-item" class="col-9 ms-3 mb-2 p-0">
					  	<a id="bs-file" href="#" class="card-link card card-sm">
						    <div class="card-body p-2">
						      <div class="row align-items-center">
						        <div class="col-auto">
						          <span class="avatar avatar-sm bg-primary-lt"><i class="ti ti-paperclip icon"></i></span>
						        </div>
						        <div class="d-flex col ps-1">
						          <div class="">
							          <div class="fw-bold text-muted fs-4">Sep 25, 2024</div>
							          <div class="text-primary fs-5">some_sample_filename.pdf</div>
							          <div class="text-muted fs-6 mt-1">This is a sample description</div>
							        </div>
						        </div>
						      </div>
						    </div>
						  </a>
						</div>
					  <div id="bs-item" class="col-9 ms-3 mb-2 p-0">
					  	<a id="bs-file" href="#" class="card-link card card-sm">
						    <div class="card-body p-2">
						      <div class="row align-items-center">
						        <div class="col-auto">
						          <span class="avatar avatar-sm bg-primary-lt"><i class="ti ti-paperclip icon"></i></span>
						        </div>
						        <div class="d-flex col ps-1">
						          <div class="">
							          <div class="fw-bold text-muted fs-4">Sep 25, 2024</div>
							          <div class="text-primary fs-5">some_sample_filename.pdf</div>
							          <div class="text-muted fs-6 mt-1">This is a sample description</div>
							        </div>
						        </div>
						      </div>
						    </div>
						  </a>
						</div>
					</div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn{{--  btn-secondary --}}" data-bs-dismiss="modal">Close</button>
          {{-- <button type="button" class="btn btn-primary">Understood</button> --}}
        </div>
      </div>
    </div>
  </div>


@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="filtercanvas" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel">Bank Transaction Filter</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
  	<form action="{{-- {{ $route }} --}}" method="GET">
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
          {{-- <h4 class="alert-title">Uh oh, something went wrong</h4> --}}
          <div class="text-muted"><b>Note:</b> Running balance displayed may be inaccurate due to filters. View unfiltered entries for accuracy.</div>
          <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
      </div>
    </div>
	    <div class="form-floating mb-3">
	      <input type="text" name="daterange" class="form-control floating-daterange" id="floating-input" autocomplete="off">
	      <label for="floating-input">Date Range</label>
	    </div>
	    <div class="mb-3">
	      <label for="statusSort" class="form-label">Transaction Type</label>
	      <select name="status" class="form-select" id="statusSort">
	        <option value="all">All</option>
	        <option value="deposit">Deposit</option>
	        <option value="withdrawal">Withdrawal</option>
	      </select>
	    </div>
	    <div class="mb-3">
	      <label class="form-label">Transaction Amount</label>
	      <div class="row px-2">
	      	<div class="col">
			      <label class="text-muted fs-5">Min</label>
	      		<input id="" type="text" name="trans-amt-min" class="form-control">
	      	</div>
	      	<div class="col">
			      <label class="text-muted fs-5">Max</label>
	      		<input id="" type="text" name="trans-amt-max" class="form-control">
	      	</div>
			  </div>
	    </div>
	    <div class="mb-3">
	      <label class="form-label">Description</label>
	  		<input id="" type="text" name="bank_desc" class="form-control">
	  	</div>
	    <div class="mb-3">
	      <label class="form-label">Reference ID</label>
	  		<input id="" type="text" name="bank_desc" class="form-control">
	  	</div>
	    <div class="mb-3">
	      <label class="form-label">Remarks</label>
	  		<input id="" type="text" name="bank_remarks" class="form-control">
	  	</div>
	    <div class="mb-3">
	      <label for="statusSort" class="form-label">Data Source</label>
	      <select name="status" class="form-select" id="statusSort">
	        <option value="all">All</option>
	        <option value="deposit">Import</option>
	        <option value="withdrawal">Manual Input</option>
	      </select>
	    </div>
	    <div class="mb-3">
	      <label for="statusSort" class="form-label">Recon Status</label>
	      <select name="status" class="form-select" id="statusSort">
	        <option value="all">All</option>
	        <option value="deposit">Reconciled</option>
	        <option value="withdrawal">Unreconciled</option>
	      </select>
	    </div>
	    <hr />
	    <div class="mb-3">
	      <div class="form-label">With Remarks</div>
	      <div class="ps-3">
	        <label class="form-check form-check-inline">
	          <input class="form-check-input" type="radio" name="with_remarks">
	          <span class="form-check-label">Yes</span>
	        </label>
	        <label class="form-check form-check-inline">
	          <input class="form-check-input" type="radio" name="with_remarks">
	          <span class="form-check-label">None</span>
	        </label>
	      </div>
	    </div>
	    <div class="mb-3">
	      <div class="form-label">With VAT Input</div>
	      <div class="ps-3">
	        <label class="form-check form-check-inline">
	          <input class="form-check-input" type="radio" name="with_remarks">
	          <span class="form-check-label">Yes</span>
	        </label>
	        <label class="form-check form-check-inline">
	          <input class="form-check-input" type="radio" name="with_remarks">
	          <span class="form-check-label">None</span>
	        </label>
	      </div>
	    </div>
	    <div class="mb-3">
	      <div class="form-label">With VAT Output</div>
	      <div class="ps-3">
	        <label class="form-check form-check-inline">
	          <input class="form-check-input" type="radio" name="with_remarks">
	          <span class="form-check-label">Yes</span>
	        </label>
	        <label class="form-check form-check-inline">
	          <input class="form-check-input" type="radio" name="with_remarks">
	          <span class="form-check-label">None</span>
	        </label>
	      </div>
	    </div>
	    <div class="mb-3">
	      <div class="form-label">With Conversion Rate</div>
	      <div class="ps-3">
	        <label class="form-check form-check-inline">
	          <input class="form-check-input" type="radio" name="with_remarks">
	          <span class="form-check-label">Yes</span>
	        </label>
	        <label class="form-check form-check-inline">
	          <input class="form-check-input" type="radio" name="with_remarks">
	          <span class="form-check-label">None</span>
	        </label>
	      </div>
	    </div>
	    <div class="mb-3">
	      <div class="form-label">With Source Document</div>
	      <div class="ps-3">
	        </label>
	        <label class="form-check form-check-inline">
	          <input class="form-check-input" type="radio" name="with_remarks">
	          <span class="form-check-label">Yes</span>
	        </label>
	        <label class="form-check form-check-inline">
	          <input class="form-check-input" type="radio" name="with_remarks">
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
  </div>

</div>
@endsection

@section('vendor-scripts')
  <script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
@endsection

@section('page-scripts')
	<script>
	  $(document).ready(function() {
	      // $('#mdl-banktrans-info').modal('show');
      	// $('a[href="#tab-recon"]').tab('show');
	      // $('#filtercanvas').offcanvas('show');
	  });
	</script>
	<script>
    $("#select-bank-acc").select2({
  		dropdownAutoWidth: true,
    	width: '100%'
    });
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
		// Toggling of View & Edit States of Bank Transaction Info
		$(document).ready(function() {
		  // Handle the Edit Button click
		  $('#edit-bank-entry').on('click', function() {
		    // Toggle Transaction Date Input (from readonly to editable)
		    $('.editable-field').prop('readonly', false); // Make input editable

		    // Hide the Copy Button in Edit Mode
		    $('.copy-button').addClass('d-none');

		    // Show the Remove File Button (Initially Hidden)
		    $('#btn-remove-file').removeClass('d-none');

		    // Show the Save/Cancel Buttons
		    $('#edit-buttons').removeClass('d-none');

		    // Hide the Edit Button itself
		    $(this).addClass('d-none');
		    $('.cancel-edit').removeClass('d-none');
		    $('#btn-delete-bankentry').addClass('d-none');
		    $('#btn-save-bankentry').removeClass('d-none');
		  });

		  // Handle the Cancel Button click
		  $('.cancel-edit').on('click', function() {
		    // Revert Transaction Date to Readonly
		    $('.editable-field').prop('readonly', true); // Make input readonly again

		    // Show the Copy Button in View Mode
		    $('.copy-button').removeClass('d-none');

		    // Hide the Remove File Button
		    $('#btn-remove-file').addClass('d-none');

		    // Show the Source Document Section
		    $('#view-file-section').removeClass('d-none');

		    // Hide the File Upload Section
		    $('#file-upload-section').addClass('d-none');

		    // Hide the Save/Cancel Buttons
		    $('#edit-buttons').addClass('d-none');

		    // Show the Edit Button again
		    $('#edit-bank-entry').removeClass('d-none');
		    $('.cancel-edit').addClass('d-none');
		    $('#btn-delete-bankentry').removeClass('d-none');
		    $('#btn-save-bankentry').addClass('d-none');
		  });

		  // Handle the Remove File Button click
		  $('#btn-remove-file a').on('click', function(e) {
		    e.preventDefault();
		    // Hide the Source Document Section
		    $('#view-file-section').addClass('d-none');

		    // Show the File Upload Section
		    $('#file-upload-section').removeClass('d-none');

		    $('#btn-remove-file').addClass('d-none');
		  });
		});
	</script>
	<script type="text/javascript">
		// Toggling of View & Edit States of Bank Reconciliation
		$(document).ready(function() {
		  // Handle the Edit Button click
		  $('#btn-edit-bankrecon').on('click', function() {
		    // Hide the Edit Button itself
		    // $(this).addClass('d-none');
		    // $('.btn-cancel-bankrecon').removeClass('d-none');
		    // $('.btn-submit-bankrecon').removeClass('d-none');
		    // $('#edit-recon-section').removeClass('d-none');
		    // $('#recon-editbtn-section').removeClass('d-none');
		    // $('#done-recon-section').addClass('d-none');
		    $('#edit-recon-section').removeClass('d-none');
		    $('#view-recon-section').addClass('d-none');
		    $('#edit-recon-buttons').removeClass('d-none');

		  });

		  // Handle the Cancel Button click
		  $('.btn-cancel-bankrecon').on('click', function() {

        $('#mdl-recon-mismatch').modal('show');
        $('#mdl-banktrans-info').modal('hide');
		    // Show the Edit Button again
		    // $('#btn-edit-bankrecon').removeClass('d-none');
		    // $('.btn-cancel-bankrecon').addClass('d-none');
		    // $('.btn-submit-bankrecon').addClass('d-none');
		    // $('#edit-recon-section').addClass('d-none');
		    // $('#done-recon-section').removeClass('d-none');
		  });

		  $('#btn-confirmed-cancelrecon').on('click', function() {
		  	location.reload(); 
		  });

		  $('.unrecon-entry-link').on('click', function() {
        $('#mdl-banktrans-info').modal('show');
		    $('#edit-recon-section').removeClass('d-none');
		    $('#view-recon-section').addClass('d-none');
      	$('a[href="#tab-recon"]').tab('show');
      });

		  $('.recon-entry-link').on('click', function() {
        $('#mdl-banktrans-info').modal('show');
		    $('#edit-recon-section').addClass('d-none');
		    $('#view-recon-section').removeClass('d-none');
      	$('a[href="#tab-recon"]').tab('show');
      });
		});
	</script>
<!--script>
	$(document).ready(function () {
    // When the "Match" or "Select" button is clicked
    $('.btn-primary, .btn-outline-primary').on('click', function () {
        // Find the closest list-group-item (this contains the entry details)
        var entry = $(this).closest('.list-group-item');

        // Clone the entry and find the specific button to change it to "Remove"
        var clonedEntry = entry.clone();
        clonedEntry.find('button').removeClass('btn-primary btn-outline-primary').addClass('btn-muted').text('Remove');

        // Move the cloned entry to the "Reconciled Entries" section
        $('.reconciled-section .list-group-item:last').after(clonedEntry);

        // Remove the entry from the current section
        entry.remove();
    });

    // When the "Remove" button is clicked
    $(document).on('click', '.btn-muted', function () {
        // Find the closest list-group-item (this contains the entry details)
        var entry = $(this).closest('.list-group-item');

        // Clone the entry and find the specific button to change it back to "Match" or "Select"
        var clonedEntry = entry.clone();
        clonedEntry.find('button').removeClass('btn-muted').addClass('btn-outline-primary').text('Select');

        // Append the cloned entry back to the "Match Multiple Transactions" or "Possible Exact Matches"
        if (clonedEntry.find('a').text().startsWith('PR')) {
            $('.match-multiple .list-group-item:last').after(clonedEntry);
        } else {
            $('.possible-match .list-group-item:last').after(clonedEntry);
        }

        // Remove the entry from the "Reconciled Entries" section
        entry.remove();
    });
	});

</script-->
<!--script>
  $(document).ready(function () {
    // When the Match or Select button is clicked
    $('.btn-primary, .btn-outline-primary').click(function () {
      // Get the parent list item (the entry to be moved)
      var entry = $(this).closest('.list-group-item');

      // Add the check icon and change the text to 'text-teal'
      if (!entry.find('.checked-recon').length) {
        entry.find('.col-auto').first().prepend('<span class="checked-recon"><i class="ti ti-check"></i></span>');
      }
      entry.find('#doc-id').addClass('text-teal');

      // Move it to the Reconciled Entries section
      entry.find('.btn-primary, .btn-outline-primary').replaceWith('<button class="btn btn-sm-new-variation btn-muted" type="button">Remove</button>'); // Change button to "Remove"
      
      $('#reconciled-section').append(entry); // Append the entry to Reconciled Entries

      // Re-bind the Remove button functionality for newly appended item
      rebindRemoveButton();
    });

    // Function to handle Remove button click
    function rebindRemoveButton() {
      $('.btn-muted').off('click').on('click', function () {
        // Get the parent list item (the entry to be moved)
        var entry = $(this).closest('.list-group-item');

        // Remove the check icon and revert the text to 'text-primary'
        entry.find('.checked-recon').remove();
        entry.find('#doc-id').removeClass('text-teal').addClass('text-primary');

        // Determine where the entry originally came from (Exact Matches or Multiple Transactions)
        if (entry.hasClass('exact-match')) {
          entry.find('.btn-muted').replaceWith('<button class="btn btn-sm-new-variation btn-primary" type="button">Match</button>'); // Change the button to "Match"
          $('#possible-exact-section .accordion-body').append(entry); // Move it back to Exact Matches
        } else if (entry.hasClass('multiple-match')) {
          entry.find('.btn-muted').replaceWith('<button class="btn btn-sm-new-variation btn-outline-primary" type="button">Select</button>'); // Change the button to "Select"
          $('#match-multiple-section').append(entry); // Move it back to Multiple Transactions
        }

        // Re-bind the Match/Select buttons after moving back
        rebindMatchSelectButtons();
      });
    }

    // Function to re-bind Match and Select buttons after moving back
    function rebindMatchSelectButtons() {
      $('.btn-primary, .btn-outline-primary').off('click').on('click', function () {
        var entry = $(this).closest('.list-group-item');

        // Add the check icon and change the text to 'text-teal'
        if (!entry.find('.checked-recon').length) {
          entry.find('.col-auto').first().prepend('<span class="checked-recon"><i class="ti ti-check"></i></span>');
        }
        entry.find('#doc-id').removeClass('text-primary').addClass('text-teal');

        // Move it to the Reconciled Entries section
        entry.find('.btn-primary, .btn-outline-primary').replaceWith('<button class="btn btn-sm-new-variation btn-muted" type="button">Remove</button>'); // Change button to "Remove"
        
        $('#reconciled-section').append(entry); // Append to Reconciled Entries

        // Re-bind the Remove button functionality for newly appended item
        rebindRemoveButton();
      });
    }

    // Initial binding for Remove button in the Reconciled section
    rebindRemoveButton();
  });
</script-->
<!--script>
  $(document).ready(function () {
    // When the Match or Select button is clicked
    $('.btn-primary, .btn-outline-primary').click(function () {
      // Get the parent list item (the entry to be moved)
      var entry = $(this).closest('.list-group-item');

      // Add the check icon and change the text to 'text-teal'
      if (!entry.find('.checkmark-container i').length) {
        entry.find('.checkmark-container').html('<i class="ti ti-check"></i>');
      }
      entry.find('#doc-id a').removeClass('text-primary').addClass('text-teal'); // Fix for the text color toggle

      // Move it to the Reconciled Entries section
      entry.find('.btn-primary, .btn-outline-primary').replaceWith('<button class="btn btn-sm-new-variation btn-muted" type="button">Remove</button>'); // Change button to "Remove"
      
      $('#reconciled-section').append(entry); // Append the entry to Reconciled Entries

      // Re-bind the Remove button functionality for newly appended item
      rebindRemoveButton();
    });

    // Function to handle Remove button click
    function rebindRemoveButton() {
      $('.btn-muted').off('click').on('click', function () {
        // Get the parent list item (the entry to be moved)
        var entry = $(this).closest('.list-group-item');

        // Remove the check icon and revert the text to 'text-primary'
        entry.find('.checkmark-container').empty(); // Remove checkmark
        entry.find('#doc-id a').removeClass('text-teal').addClass('text-primary'); // Fix for the text color toggle

        // Determine where the entry originally came from (Exact Matches or Multiple Transactions)
        if (entry.hasClass('exact-match')) {
          entry.find('.btn-muted').replaceWith('<button class="btn btn-sm-new-variation btn-primary" type="button">Match</button>'); // Change the button to "Match"
          $('#possible-exact-section .accordion-body').append(entry); // Move it back to Exact Matches
        } else if (entry.hasClass('multiple-match')) {
          entry.find('.btn-muted').replaceWith('<button class="btn btn-sm-new-variation btn-outline-primary" type="button">Select</button>'); // Change the button to "Select"
          $('#match-multiple-section').append(entry); // Move it back to Multiple Transactions
        }

        // Re-bind the Match/Select buttons after moving back
        rebindMatchSelectButtons();
      });
    }

    // Function to re-bind Match and Select buttons after moving back
    function rebindMatchSelectButtons() {
      $('.btn-primary, .btn-outline-primary').off('click').on('click', function () {
        var entry = $(this).closest('.list-group-item');

        // Add the check icon and change the text to 'text-teal'
        if (!entry.find('.checkmark-container i').length) {
          entry.find('.checkmark-container').html('<i class="ti ti-check"></i>');
        }
        entry.find('#doc-id a').removeClass('text-primary').addClass('text-teal'); // Fix for the text color toggle

        // Move it to the Reconciled Entries section
        entry.find('.btn-primary, .btn-outline-primary').replaceWith('<button class="btn btn-sm-new-variation btn-muted" type="button">Remove</button>'); // Change button to "Remove"
        
        $('#reconciled-section').append(entry); // Append to Reconciled Entries

        // Re-bind the Remove button functionality for newly appended item
        rebindRemoveButton();
      });
    }

    // Initial binding for Remove button in the Reconciled section
    rebindRemoveButton();
  });
</script-->

<!--script type="text/javascript">
	$(document).ready(function () {
    // Handle Match or Select button clicks
    $('.btn-primary, .btn-outline-primary').on('click', function () {
        let listItem = $(this).closest('.list-group-item');

        // Move the item to the Reconciled Entries section
        $('#reconciled-section').append(listItem);

        // Modify #recon-check-marker to add the checkmark icon
        let checkMarker = listItem.find('#recon-check-marker');
        checkMarker.addClass('col-auto d-flex align-items-center');
        checkMarker.html('<span class="checked-recon"><i class="ti ti-check"></i></span>');

        // Change text-primary to text-teal for the document ID
        let docId = listItem.find('#doc-id a');
        docId.removeClass('text-primary').addClass('text-teal');

        // Change button style from Match/Select to Remove
        $(this).removeClass('btn-primary btn-outline-primary').addClass('btn-muted').text('Remove');

        // Update click event to handle removal
        $(this).off('click').on('click', function () {
            handleRemove(listItem);
        });
    });

    // Handle Remove button click
    function handleRemove(listItem) {
        // Move the item back to its original section (either Exact Matches or Multiple Matches)
        if (listItem.hasClass('exact-match')) {
            $('#possible-exact-section .accordion-body').append(listItem);
        } else if (listItem.hasClass('multiple-match')) {
            $('#match-multiple-section').append(listItem);
        }

        // Remove the checkmark icon from #recon-check-marker
        let checkMarker = listItem.find('#recon-check-marker');
        checkMarker.removeClass('col-auto d-flex align-items-center');
        checkMarker.empty(); // Remove the checkmark content

        // Revert the text-teal back to text-primary for the document ID
        let docId = listItem.find('#doc-id a');
        docId.removeClass('text-teal').addClass('text-primary');

        // Change button style back to Match/Select
        let button = listItem.find('.btn-muted');
        if (listItem.hasClass('exact-match')) {
            button.removeClass('btn-muted').addClass('btn-primary').text('Match');
        } else if (listItem.hasClass('multiple-match')) {
            button.removeClass('btn-muted').addClass('btn-outline-primary').text('Select');
        }

        // Rebind the click event for the Match/Select button
        button.off('click').on('click', function () {
            let newListItem = $(this).closest('.list-group-item');
            $('#reconciled-section').append(newListItem);
            handleMatch(newListItem);
        });
    }

    // Handle Match/Select to Reconciled Entries
    function handleMatch(listItem) {
        // Modify #recon-check-marker to add the checkmark icon
        let checkMarker = listItem.find('#recon-check-marker');
        checkMarker.addClass('col-auto d-flex align-items-center');
        checkMarker.html('<span class="checked-recon"><i class="ti ti-check"></i></span>');

        // Change text-primary to text-teal for the document ID
        let docId = listItem.find('#doc-id a');
        docId.removeClass('text-primary').addClass('text-teal');

        // Change button style from Match/Select to Remove
        let button = listItem.find('.btn-primary, .btn-outline-primary');
        button.removeClass('btn-primary btn-outline-primary').addClass('btn-muted').text('Remove');

        // Update click event to handle removal
        button.off('click').on('click', function () {
            handleRemove(listItem);
        });
    }
});

</script-->
<script type="text/javascript">
$(document).ready(function () {
    // Show no-entry-marker initially
    $('#no-entry-marker').show();

    // Handle Match or Select button clicks
    $('.btn-match, .btn-select').on('click', function () {
        let listItem = $(this).closest('.list-group-item');

        // Move the item to the Reconciled Entries section
        $('#reconciled-section').append(listItem);

        // Modify #recon-check-marker to add the checkmark icon
        let checkMarker = listItem.find('#recon-check-marker');
        checkMarker.addClass('col-auto d-flex align-items-center');
        checkMarker.html('<span class="checked-recon"><i class="ti ti-check"></i></span>');

        // Change the #recon-doc-id text color to text-teal
        let docId = listItem.find('#recon-doc-id');
        docId.addClass('text-teal');

        // Change button style from Match/Select to Remove
        $(this).removeClass('btn-primary btn-outline-primary').addClass('btn-muted').text('Remove');

        // Update click event to handle removal
        $(this).off('click').on('click', function () {
            handleRemove(listItem);
        });

        // Hide no-entry-marker since we added an item
        checkReconciledEntries();
    });

    // Handle Remove button click
    function handleRemove(listItem) {
        // Move the item back to its original section (either Exact Matches or Multiple Matches)
        if (listItem.hasClass('exact-match')) {
            $('#possible-exact-section .accordion-body').append(listItem);
        } else if (listItem.hasClass('multiple-match')) {
            $('#match-multiple-section').append(listItem);
        }

        // Remove the checkmark icon from #recon-check-marker
        let checkMarker = listItem.find('#recon-check-marker');
        checkMarker.removeClass('col-auto d-flex align-items-center');
        checkMarker.empty(); // Remove the checkmark content

        // Revert the #recon-doc-id text color by removing text-teal class
        let docId = listItem.find('#recon-doc-id');
        docId.removeClass('text-teal');

        // Change button style back to Match/Select
        let button = listItem.find('.btn-muted');
        if (listItem.hasClass('exact-match')) {
            button.removeClass('btn-muted').addClass('btn-primary').text('Match');
        } else if (listItem.hasClass('multiple-match')) {
            button.removeClass('btn-muted').addClass('btn-outline-primary').text('Select');
        }

        // Rebind the click event for the Match/Select button
        button.off('click').on('click', function () {
            let newListItem = $(this).closest('.list-group-item');
            $('#reconciled-section').append(newListItem);
            handleMatch(newListItem);
        });

        // Check if the reconciled section is empty and show no-entry-marker if needed
        checkReconciledEntries();
    }

    // Handle Match/Select to Reconciled Entries
    function handleMatch(listItem) {
        // Modify #recon-check-marker to add the checkmark icon
        let checkMarker = listItem.find('#recon-check-marker');
        checkMarker.addClass('col-auto d-flex align-items-center');
        checkMarker.html('<span class="checked-recon"><i class="ti ti-check"></i></span>');

        // Change the #recon-doc-id text color to text-teal
        let docId = listItem.find('#recon-doc-id');
        docId.addClass('text-teal');

        // Change button style from Match/Select to Remove
        let button = listItem.find('.btn-primary, .btn-outline-primary');
        button.removeClass('btn-primary btn-outline-primary').addClass('btn-muted').text('Remove');

        // Update click event to handle removal
        button.off('click').on('click', function () {
            handleRemove(listItem);
        });

        // Hide no-entry-marker since we added an item
        checkReconciledEntries();
    }

    // Function to check if there are reconciled entries
    function checkReconciledEntries() {
        if ($('#reconciled-section .list-group-item').length > 1) {
            $('#no-entry-marker').hide();  // Hide marker if we have entries
        } else {
            $('#no-entry-marker').show();  // Show marker if no reconciled entries exist
        }
    }
});

</script>
<!--script type="text/javascript">
$(document).ready(function () {
    // Show no-entry-marker initially
    $('#no-entry-marker').show();

    // Handle Match button clicks
    $('.btn-match').on('click', function () {
        let listItem = $(this).closest('.list-group-item');

        // Move the item to the Reconciled Entries section
        $('#reconciled-section').append(listItem);

        // Modify #recon-check-marker to add the checkmark icon
        let checkMarker = listItem.find('#recon-check-marker');
        checkMarker.addClass('col-auto d-flex align-items-center');
        checkMarker.html('<span class="checked-recon"><i class="ti ti-check"></i></span>');

        // Change the #recon-doc-id text color to text-teal
        let docId = listItem.find('#recon-doc-id');
        docId.addClass('text-teal');

        // Change button style from Match to Remove
        $(this).removeClass('btn-primary').addClass('btn-muted btn-remove').text('Remove');

        // Update click event to handle removal
        $(this).off('click').on('click', function () {
            handleRemove(listItem);
        });

        // Hide no-entry-marker since we added an item
        checkReconciledEntries();
    });

    // Handle Select button clicks
    $('.btn-select').on('click', function () {
        let listItem = $(this).closest('.list-group-item');

        // Move the item to the Reconciled Entries section
        $('#reconciled-section').append(listItem);

        // Modify #recon-check-marker to add the checkmark icon
        let checkMarker = listItem.find('#recon-check-marker');
        checkMarker.addClass('col-auto d-flex align-items-center');
        checkMarker.html('<span class="checked-recon"><i class="ti ti-check"></i></span>');

        // Change the #recon-doc-id text color to text-teal
        let docId = listItem.find('#recon-doc-id');
        docId.addClass('text-teal');

        // Change button style from Select to Remove
        $(this).removeClass('btn-outline-primary').addClass('btn-muted btn-remove').text('Remove');

        // Update click event to handle removal
        $(this).off('click').on('click', function () {
            handleRemove(listItem);
        });

        // Hide no-entry-marker since we added an item
        checkReconciledEntries();
    });

    // Handle Remove button click
    function handleRemove(listItem) {
        // Move the item back to its original section (either Exact Matches or Multiple Matches)
        if (listItem.hasClass('exact-match')) {
            $('#possible-exact-section .accordion-body').append(listItem);
        } else if (listItem.hasClass('multiple-match')) {
            $('#match-multiple-section').append(listItem);
        }

        // Remove the checkmark icon from #recon-check-marker
        let checkMarker = listItem.find('#recon-check-marker');
        checkMarker.removeClass('col-auto d-flex align-items-center');
        checkMarker.empty(); // Remove the checkmark content

        // Revert the #recon-doc-id text color by removing text-teal class
        let docId = listItem.find('#recon-doc-id');
        docId.removeClass('text-teal');

        // Change button style back to Match/Select
        let button = listItem.find('.btn-remove');
        if (listItem.hasClass('exact-match')) {
            button.removeClass('btn-muted btn-remove').addClass('btn-primary').text('Match');
        } else if (listItem.hasClass('multiple-match')) {
            button.removeClass('btn-muted btn-remove').addClass('btn-outline-primary').text('Select');
        }

        // Rebind the click event for the Match/Select button
        button.off('click').on('click', function () {
            if ($(this).hasClass('btn-primary')) {
                $('.btn-match').trigger('click'); // Trigger match logic if it has btn-primary class
            } else if ($(this).hasClass('btn-outline-primary')) {
                $('.btn-select').trigger('click'); // Trigger select logic if it has btn-outline-primary class
            }
        });

        // Check if the reconciled section is empty and show no-entry-marker if needed
        checkReconciledEntries();
    }

    // Function to check if there are reconciled entries
    function checkReconciledEntries() {
        if ($('#reconciled-section .list-group-item').length > 0) {
            $('#no-entry-marker').hide();  // Hide marker if we have entries
        } else {
            $('#no-entry-marker').show();  // Show marker if no reconciled entries exist
        }
    }
});

</script-->
<script>
	$(document).ready(function () {
	  $('#btn-showBankStmts').on('click', function() {
      $('#mdl-bs-files').modal('show');
    });
  });
</script>
<script type="text/javascript">
  $(function() {
    @if(emptyFlag(request()->daterange))
      momentStart = moment().subtract(3, 'months').endOf('month');
      momentEnd = moment().endOf('month');
    @else
      momentStart = moment('{{ session()->get('startdate') }}').format('MM/DD/YYYY hh:mm:ss');
      momentEnd = moment('{{ session()->get('enddate') }}').format('MM/DD/YYYY hh:mm:ss');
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
      endDate: moment(momentEnd, "MM/DD/YYYY hh:mm:ss")
    },
    function(start, end, label) {
      // add functions here to retrieve start and end dates
    });
  });
</script>
<script>
	$(document).ready(function() {
    // Monitor tab switching
    $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
        var activeTab = $(e.target).attr('href'); // Get the active tab's href attribute

        // If switched to Recon Details tab, show footer
        if (activeTab === '#tab-recon') {
            if ($('#edit-recon-section').is(':visible')) { 
                // Only show the footer if in edit mode
                $('#edit-recon-buttons').removeClass('d-none');
            }
        } else {
            // For other tabs, hide the footer
            $('#edit-recon-buttons').addClass('d-none');
        }
    });
});

</script>
@endsection
