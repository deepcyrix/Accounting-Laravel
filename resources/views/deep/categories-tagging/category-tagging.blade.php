@extends('_layouts.deep')

@section('title', 'Invoices Tagging')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/dropdown-tree.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
@endsection

@section('page-styles')

	<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/category-tagging.css') }}">
	<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/dropdowns.css') }}">
	<style type="text/css">
		.comboTreeDropDownContainer {
		  width: 20rem !important;
		}
		.comboTreeArrowBtn {
			display: none;
		}
		.comboTreeInputBox { 
			border-top-right-radius: 0;
  		border-bottom-right-radius: 0;
  		width: 20rem;
		}
		tr.row-spacer td {
			/*font-size: 0.0rem;*/
			padding: 4px;
		}
		tr.parent-row {
	    background-color: #fff;
	  }
	  tr.collapsible-row {
	    /*background-color: lightgrey;*/
	    background-color: #fff;
	  }
	  /*.sub-rows {
	  	box-shadow: rgba(136, 165, 191, 0.48) 6px 2px 16px 0px, rgba(255, 255, 255, 0.8) -6px -2px 16px 0px;
	  }*/
	  tr:not(.collapsible-row):hover {
	  	background-color: #eef4f8;
	  }
	  tr:not(.collapsible-row):has(input.form-check-input:checked) {  
	  	background-color: #d5eaf8;
		}
		.btn-prompt {
			cursor: pointer;
		}

		.remove-tag {
			cursor: pointer;
		}
		span.category-tag {		
			padding: 2px 12px;
			/*padding: 0.25em 1.2em;*/
		}
		span.category-tag:hover {
			background-color: var(--tblr-primary);
			color: #fff !important;
			padding: 2px 19px 2px 5px;
			border-color: var(--tblr-primary);
		}
		.category-tag {
      position: relative;
      display: inline-block;
    }

    .category-tag:hover i {
      opacity: 1;
      transform: translateX(0);
    }

    .category-tag i {
      opacity: 0;
      transition: all 0.2s ease-in-out;
      position: absolute;
      top: 0;
      right: 0;
      padding: 2px;
      height: 100%;
      background-color: var(--tblr-red);
      color: white;
      transform: translateX(100%);
      cursor: pointer;
    }
	.parent-row.active:nth-child(4n+3) span.badge.category-tag,
	.collapsible-row.active:nth-child(4n+4) span.badge.category-tag {				
		color: #4299e1 !important;
		border-color: #4299e1 !important;
	}
	.parent-row.active:nth-child(4n+3) span.badge.category-tag:hover,
	.collapsible-row.active:nth-child(4n+4) span.badge.category-tag:hover {
		background-color: #4299e1 !important;				
		color: #fff !important;
	}


	.parent-row.active:nth-child(4n+3) span.badge.category-tag:hover,
	.collapsible-row.active:nth-child(4n+4) span.badge.category-tag:hover {
		background-color: #4299e1 !important;				
		color: #fff !important;
	}
    /*.category-tag i:hover {
      background-color: white;
      color: red;
    }*/
    /*.badge {
        position: relative;
        display: inline-block;
        padding-right: 20px; /* add some padding to the right for the X icon *
    }
    .badge:hover:after {
        content: '\eb55';
        position: absolute;
        top: 0;
        right: 0;
        padding: 5px;
        background-color: red;
        color: white;
        transition: all 0.2s ease-in-out; /* add smooth transition animation *
   
    .badge:hover:after:hover {
        background-color: white;
        color: red;
        cursor: pointer;
    }*/

		/*#tag-select {
			display: none;
		}*/
		/*.tag-input-group {
			display: none;
		}*/
		/* if the input dropdown tree is converted to a button */
		/*.comboTreeInputBox {
			border: 1px solid var(--tblr-primary) !important;
		}*/
	</style>
@endsection

@section('content')
	<div class="container-fluid">
		<div class="row row-cards">
	  <div class="d-flex col-auto">
		  <div class="d-inline me-1">
		    <form>
		    	<button id="tag-default" class="btn btn-outline-muted" disabled>
	          Tag <span class="ps-2"><i class="ti ti-chevron-right"></i></span>
	        </button>
	    	</form>
	    </div>
	    <div class="d-inline me-1">
	    	<div id="tag-select" class="input-group d-none">
	    		<input type="text" id="invoice-tree" placeholder="Tag" autocomplete="off"/>
          <button id="apply-tag" type="button" class="btn btn-primary">Apply</button>
        </div>
	    </div>
	    <div class="d-inline me-1">
		    <a href="#" id="btn-settings" class="btn btn-outline-primary" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Go to DIP Settings">
	        <i class="ti ti-settings ico"></i>
	      </a>
	    </div>
	    <div class="d-inline me-1">
		    <a href="#" id="btn-expandAll" class="btn btn-outline-primary" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Expand Rows">
	        <i class="ti ti-chevron-down ico"></i>{{-- Expand Rows --}}
	      </a>
		    <a href="#" id="btn-closeAll" class="btn btn-outline-primary" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Close Rows">
	        <i class="ti ti-chevron-up ico"></i>{{-- Close Rows --}}
	      </a>
	    </div>
	    <div class="d-inline me-1">
		    <a href="#" id="" class="btn btn-outline-primary" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Undo Recent">
	        <i class="ti ti-arrow-back-up ico"></i>
	      </a>
	    </div>
	    <div class="d-inline me-1">
		    <a href="#" id="btn-uncheckAll" class="btn btn-outline-primary" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Uncheck All Items">
	        <i class="ti ti-list-details ico"></i>
	      </a>
	    </div>
    </div>
    <div class="col-12">
      <div {{-- class="card" --}}>
        <div class="table-responsive">
          <table id="tbl-tagmode" class="table table-vcenter {{-- card-table --}}">
            <thead class="main-header">
              <tr>
              	<th></th>
              	<th class="w-1"><input class="form-check-input m-0 align-middle checkAllMain" type="checkbox" aria-label="Select all invoices" data-bs-toggle="tooltip" data-bs-placement="top" title="Check all main"></th>
			          <th>ID</th>
			          <th>Status</th>
			          <th>Invoice Date</th>
			          <th>Project/Client</th>
			          <th>Payee</th>
			          <th>Total</th>
			          <th>Tags</th>
              </tr>
            </thead>
            <tbody> 
            	{{-- <tr class="row-spacer"><td colspan="12"></td></tr> --}}
            	<div id="invoice-id1">
				        <tr class="parent-row">
				        	<td style="width:1rem">
		    						<a href="#" class="toggle-button"><i class="ti ti-chevron-up icon"></i></a>
		  						</td>
				          <td><input class="form-check-input m-0 align-middle mainCheckbox" type="checkbox" aria-label="Select row" value="">
				          </td>
				          <td class="text-primary"><a href="">230117000001</a></td>
				          <td>
				          	<span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sent</span>
				          </td>
				          <td>Jul 03, 2022</td>
				          <td>Supplier 1</td>
				          <td>Scarlet Snow Reyes</td>
				          <td class="total-amount">₱ 270.00</td>
				          <td class="text-center">
				          	{{-- <a class="tag" href="#" data-bs-toggle="modal" data-bs-target="#modal-confirm-remove"><span class="badge badge-outline text-primary text-capitalize fw-normal fs-6 mt-1" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Remove tag">Sales</span></a> --}}
				          {{-- 	<a class="btn-prompt" data-bs-toggle="modal" data-bs-target="#modal-confirm-remove"><span class="category-tag badge badge-outline text-primary text-capitalize fw-normal fs-6 mt-1" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Remove tag">Sales <i class="ti ti-x"></i></span></a>
				          	<a class="btn-prompt" data-bs-toggle="modal" data-bs-target="#modal-confirm-remove"><span class="category-tag badge badge-outline text-primary text-capitalize fw-normal fs-6 mt-1" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Remove tag">Sample long content <i class="ti ti-x"></i></span></a>
				          	<a class="btn-prompt" data-bs-toggle="modal" data-bs-target="#modal-confirm-remove"><span class="category-tag badge badge-outline text-primary text-capitalize fw-normal fs-6 mt-1" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Remove tag">Just another sample long content <i class="ti ti-x"></i></span></a> --}}
				          	<a class="remove-tag" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Remove tag"><span class="category-tag badge badge-outline text-primary text-capitalize fw-normal fs-6 mt-1" data-bs-toggle="modal" data-bs-target="#modal-confirm-remove">Sales <i class="ti ti-x"></i></span></a>
				          	<a class="remove-tag" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Remove tag"><span class="category-tag badge badge-outline text-primary text-capitalize fw-normal fs-6 mt-1" data-bs-toggle="modal" data-bs-target="#modal-confirm-remove">Sample <i class="ti ti-x"></i></span></a>
				          </td>
				        </tr>
				        <tr class="collapsible-row">
				        	<td colspan="12"> 
					        	<div class="row-content">	
					        		<div class="sub-rows card">
		          					<div class="table-responsive">
								        	<table id="tbl-subdetails" class="table table-vcenter card-table">
								        		<thead>
								        			<tr>
								        				<th class="w-1"><input class="form-check-input m-0 align-middle checkAllSubitems" type="checkbox" aria-label="Select all invoice items" data-bs-toggle="tooltip" data-bs-placement="top" title="Check all sub-items"></th>
									        			<th>Item</th>
									        			<th>Desc</th>
									        			<th>Quantity</th>
									        			<th>Unit Cost</th>
								        				<th>Amount</th>
								        				<th></th>
								        			</tr>
								        		</thead>
								        		<tbody class="subdetails">
								        			<tr>
							          				<td class="checkbox-row">
							          					<input class="form-check-input m-0 align-middle subCheckbox" type="checkbox" aria-label="Select row" value="">
							          				</td>
								        				<td>Line Item 1</td>
								        				<td>This is just a sample description</td>
								        				<td class="quantity">2</td>
								        				<td class="unit-cost">50.00</td>
								        				<td class="item-amount">100.00</td>
								        				<td>
								        					<a class="remove-tag" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Remove tag"><span class="category-tag badge badge-outline text-primary text-capitalize fw-normal fs-6 mt-1" data-bs-toggle="modal" data-bs-target="#modal-confirm-remove">Sales <i class="ti ti-x"></i></span></a>
											          	<a class="remove-tag" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Remove tag"><span class="category-tag badge badge-outline text-primary text-capitalize fw-normal fs-6 mt-1" data-bs-toggle="modal" data-bs-target="#modal-confirm-remove">Sample <i class="ti ti-x"></i></span></a>
											          </td>
								        			</tr>
								        			<tr>
							          				<td><input class="form-check-input m-0 align-middle subCheckbox" type="checkbox" aria-label="Select row" value="">
							          				</td>
								        				<td>Line Item 1</td>
								        				<td>This is just a sample description</td>
								        				<td class="quantity">1</td>
								        				<td class="unit-cost">110.00</td>
								        				<td class="item-amount">110.00</td>
								        				<td>
								        					<a class="remove-tag" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Remove tag"><span class="category-tag badge badge-outline text-primary text-capitalize fw-normal fs-6 mt-1" data-bs-toggle="modal" data-bs-target="#modal-confirm-remove">Sales <i class="ti ti-x"></i></span></a>
											          	<a class="remove-tag" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Remove tag"><span class="category-tag badge badge-outline text-primary text-capitalize fw-normal fs-6 mt-1" data-bs-toggle="modal" data-bs-target="#modal-confirm-remove">Sample <i class="ti ti-x"></i></span></a></td>
								        			</tr>
								        			<tr>
											          <td><input class="form-check-input m-0 align-middle subCheckbox" type="checkbox" aria-label="Select row" value="">
											          </td>
								        				<td>Line Item 1</td>
								        				<td>This is just a sample description</td>
								        				<td class="quantity">3</td>
								        				<td class="unit-cost">20.00</td>
								        				<td class="item-amount">60.00</td>
								        				<td>
								        					<a class="remove-tag" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Remove tag"><span class="category-tag badge badge-outline text-primary text-capitalize fw-normal fs-6 mt-1" data-bs-toggle="modal" data-bs-target="#modal-confirm-remove">Sales <i class="ti ti-x"></i></span></a>
											          	<a class="remove-tag" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Remove tag"><span class="category-tag badge badge-outline text-primary text-capitalize fw-normal fs-6 mt-1" data-bs-toggle="modal" data-bs-target="#modal-confirm-remove">Sample <i class="ti ti-x"></i></span></a></td>
								        			</tr>
								        		</tbody>
								        	</table>
								        </div>
								      </div>
								    </div>
						      </td>
				        </tr>
				      </div>
            	{{-- <tr class="row-spacer"><td colspan="12"></td></tr> --}}
				      <div id="invoice-id2">
						    <tr class="parent-row">
						    	<td style="width:1rem">
										<a href="#" class="toggle-button"><i class="ti ti-chevron-up icon"></i></a>
									</td>
						      <td><input class="form-check-input m-0 align-middle mainCheckbox" type="checkbox" aria-label="Select row" value="">
						      </td>
						      <td class="text-primary"><a href="">230117000002</a></td>
						      <td>
						      	<span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sent</span>
						      </td>
						      <td>Jul 03, 2022</td>
						      <td>Supplier 1</td>
						      <td>Scarlet Snow Reyes</td>
						      <td class="total-amount">₱ 270.00</td>
						      <td class="text-center">
	        					<a class="remove-tag" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Remove tag"><span class="category-tag badge badge-outline text-primary text-capitalize fw-normal fs-6 mt-1" data-bs-toggle="modal" data-bs-target="#modal-confirm-remove">Sales <i class="ti ti-x"></i></span></a>
				          	<a class="remove-tag" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Remove tag"><span class="category-tag badge badge-outline text-primary text-capitalize fw-normal fs-6 mt-1" data-bs-toggle="modal" data-bs-target="#modal-confirm-remove">Sample <i class="ti ti-x"></i></span></a></td>
						    </tr>
						    <tr class="collapsible-row">
						    	<td colspan="12"> 
						      	<div class="row-content">	
						      		<div class="sub-rows card">
						  					<div class="table-responsive">
								        	<table id="tbl-subdetails" class="table table-vcenter card-table">
								        		<thead>
								        			<tr>
								        				<th class="w-1"><input class="form-check-input m-0 align-middle checkAllSubitems" type="checkbox" aria-label="Select all invoices"></th>
									        			<th>Item</th>
									        			<th>Desc</th>
									        			<th>Quantity</th>
									        			<th>Unit Cost</th>
								        				<th>Amount</th>
								        				<th></th>
								        			</tr>
								        		</thead>
								        		<tbody class="subdetails">
								        			<tr>
							          				<td class="checkbox-row" style="width:10px">
							          					<input class="form-check-input m-0 align-middle subCheckbox" type="checkbox" aria-label="Select row" value="">
							          				</td>
								        				<td>Line Item 1</td>
								        				<td>This is just a sample description</td>
								        				<td class="quantity">2</td>
								        				<td class="unit-cost">50.00</td>
								        				<td class="item-amount">100.00</td>
								        				<td>
								        					<a class="remove-tag" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Remove tag"><span class="category-tag badge badge-outline text-primary text-capitalize fw-normal fs-6 mt-1" data-bs-toggle="modal" data-bs-target="#modal-confirm-remove">Sales <i class="ti ti-x"></i></span></a>
											          	<a class="remove-tag" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Remove tag"><span class="category-tag badge badge-outline text-primary text-capitalize fw-normal fs-6 mt-1" data-bs-toggle="modal" data-bs-target="#modal-confirm-remove">Sample <i class="ti ti-x"></i></span></a></td>
								        			</tr>
								        			<tr>
							          				<td><input class="form-check-input m-0 align-middle subCheckbox" type="checkbox" aria-label="Select row" value="">
							          				</td>
								        				<td>Line Item 1</td>
								        				<td>This is just a sample description</td>
								        				<td class="quantity">1</td>
								        				<td class="unit-cost">110.00</td>
								        				<td class="item-amount">110.00</td>
								        				<td></td>
								        			</tr>
								        			<tr>
											          <td><input class="form-check-input m-0 align-middle subCheckbox" type="checkbox" aria-label="Select row" value="">
											          </td>
								        				<td>Line Item 1</td>
								        				<td>This is just a sample description</td>
								        				<td class="quantity">3</td>
								        				<td class="unit-cost">20.00</td>
								        				<td class="item-amount">60.00</td>
								        				<td>
								        					<a class="remove-tag" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Remove tag"><span class="category-tag badge badge-outline {{-- text-azure --}} text-capitalize fw-normal fs-6 mt-1" data-bs-toggle="modal" data-bs-target="#modal-confirm-remove">Sales <i class="ti ti-x"></i></span></a>
											          	<a class="remove-tag" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Remove tag"><span class="category-tag badge badge-outline {{-- text-azure --}} text-capitalize fw-normal fs-6 mt-1" data-bs-toggle="modal" data-bs-target="#modal-confirm-remove">Sample <i class="ti ti-x"></i></span></a></td>
								        			</tr>
								        		</tbody>
								        	</table>
								        </div>
								      </div>
								    </div>
						      </td>
						    </tr>
						  </div>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('modals')

{{-- Confirm removal of tags modal --}}
  <div class="modal modal-blur fade" id="modal-confirm-remove" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-danger"></div>
        <div class="modal-body text-center py-4">
          <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
          <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
          <h3>Are you sure?</h3>
          <div class="text-muted">Do you really want to remove this tag?</div>
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col">
              	<a href="#" class="btn w-100" data-bs-dismiss="modal">
                  Cancel
                </a>
              </div>
              <div class="col">
              	<a id="btn-confirmed-remove" href="#" class="btn btn-danger w-100" data-bs-dismiss="modal">
                  Remove this tag
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('vendor-scripts')
  <script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
  <script src="{{ asset('doi/js/scripts/forms/dropdown-tree.js') }}"></script>
  <script src="{{asset('doi/js/vendors/dropdown-hover.js')}}"></script>
@endsection

@section('page-scripts')
  <script src="{{ asset ('doi/js/scripts/interface/components/dropdowns/bootstrap-submenu.js')}}"></script>
  <script src="{{ asset ('doi/js/scripts/interface/components/dropdowns/dropdowns.js')}}"></script>
	<script src="{{ asset('doi/js/scripts/forms/select2.js')}}"></script>
<script>
	// $("#select-key-person").select2({
 //      placeholder: "Select Key Person",
 //      templateResult: formatResult,
 //      templateSelection: formatSelect,
 //      dropdownAutoWidth: true,
 //      allowClear: true,
 //      width: '100%'
 //  });
  $(document).ready(function() {

    $('#tags-input').select2({
    	placeholder: "Filter",
    	// templateResult: formatResult,
	    // templateSelection: formatSelect,
	    // dropdownAutoWidth: true,
	    allowClear: true,
	    width: '100%'
    });
	});
</script>

<script type="text/javascript">

  var InvoiceJSONData = [
    {
      id: 1,
      title: 'Sales',
      subs: [
        {
          id: 10,
          title: 'Revenue Source',
          subs: [
          	{
		          id: 101,
		          title: 'Commercial Sales'
		        }, 
		        {
		          id: 102,
		          title: 'Community Sales'
		        }, 
		        {
		          id: 103,
		          title: 'Energy Storage Sales'
		        }, 
		        {
		          id: 104,
		          title: 'Service Sales'
		        }, 
          	{
          		id:105,
          		title: 'Solar Project Development Sales'
          	}, 
		        {
		          id: 106,
		          title: 'Residential Sales'
		        }
          ]
        }, 
        {
          id: 11,
          title: 'Project Type',
          subs: [
          	{
		          id: 101,
		          title: 'Rooftop Solar'
		        }, 
		        {
		          id: 102,
		          title: 'Ground-mounted Solar'
		        }, 
		        {
		          id: 103,
		          title: 'Solar Carports'
		        }
		      ]
        }, {
          id: 12,
          title: 'Sales Channel',
          subs: [
          	{
		          id: 101,
		          title: 'Direct Sales'
		        }, 
		        {
		          id: 102,
		          title: 'Online Sales'
		        }, 
		        {
		          id: 103,
		          title: 'Third-party Distributors'
		        }
		      ]
        }
      ]
    }
  ];

  jQuery(document).ready(function($) { 	
      
    invoiceTree = $('#invoice-tree').comboTree({
      source : InvoiceJSONData,
      isMultiple: true,
      cascadeSelect: true,
      collapse: false
    });

    invoiceTree.setSource(InvoiceJSONData);

  });

</script>

{{-- For toggle collapse of rows --}}

{{-- // code for development testing
	// parentRow.css('background-color', 'yellow');
	// collapsibleRow.css('background-color', 'green'); --}}
<script type="text/javascript">
	$('.toggle-button').click(function() {
		const parentRow = $(this).closest('tr.parent-row');
		const collapsibleRow = parentRow.next('tr.collapsible-row');

		collapsibleRow.toggleClass('active')
		parentRow.toggleClass('active');

		$(this).toggleClass('collapsed');
		const icon = $(this).find('i');
	  if ($(this).hasClass('collapsed')) {
	    icon.removeClass('ti-chevron-up').addClass('ti-chevron-down');
	  } else {
	    icon.removeClass('ti-chevron-down').addClass('ti-chevron-up');
	  }
	});

	$('#btn-expandAll').click(function() {
	  $('tr.parent-row').addClass('active');
	  $('tr.collapsible-row').addClass('active');
	  $('.toggle-button').removeClass('collapsed');
	  $('.toggle-button i').removeClass('ti-chevron-up').addClass('ti-chevron-down');
	});

	$('#btn-closeAll').click(function() {
	  $('tr.parent-row').removeClass('active');
	  $('tr.collapsible-row').removeClass('active');
	  $('.toggle-button').addClass('collapsed');
	  $('.toggle-button i').removeClass('ti-chevron-down').addClass('ti-chevron-up');
	});
  $('#btn-uncheckAll').click(function() {
    $('#tbl-tagmode input[type="checkbox"]').prop('checked', false);
	  $('#tag-default').prop('disabled', true);
    $('#tag-default').removeClass('d-none');
    $('#tag-select').addClass('d-none');
	});

</script>

{{-- For enabling and disabling the tag input text when rows are selected --}}
<script>
  $(document).ready(function() {
	  // Add event listener for form-check-input checkboxes
	  $('.form-check-input').change(function() {
	    if ($('.form-check-input:checked').length > 0) {
	      // Enable the tag button if at least one checkbox is checked
	      $('#tag-default').prop('disabled', false);
	      $('#tag-default').addClass('d-none');
	      $('#tag-select').removeClass('d-none');
	    } else {
	      // Disable the tag button if no checkboxes are checked
	      $('#tag-default').prop('disabled', true);
	      $('#tag-default').removeClass('d-none');
	      $('#tag-select').addClass('d-none');
	    }
	  });
	});
</script>


{{-- For select all button of main rows and subtable rows --}}
<script type="text/javascript">
	// Select all main rows
	$(".checkAllMain").click(function() {
    $(".mainCheckbox").prop("checked", this.checked);
  });
  // Select all sub table rows
   $(".checkAllSubitems").click(function() {
    $(this).closest('#tbl-subdetails').find(".subCheckbox").prop("checked", this.checked);
  });
</script>


{{-- For applying category tags --}}
<script type="text/javascript">

function addTagsToRow(checkbox) {
  // Get input value
  var inputVal = $('#invoice-tree').val();

  // Split input value into an array of tags
  var tags = inputVal.split(',');

  // Get row element
  var row = checkbox.closest('tr');

  // Get existing tags for the row
  var existingTags = row.find('.badge').map(function() {
    return $(this).text().trim();
  }).get();

  // Add new tags to row (only unique ones)
  for (var i = 0; i < tags.length; i++) {
    var tag = tags[i].trim();
    if (tag.length > 0 && existingTags.indexOf(tag) == -1) {
      // row.find('td:last-child').append('<span class="remove-tag badge badge-outline text-info text-capitalize fw-normal fs-6 mb-1 me-1" data-bs-toggle="modal" data-bs-target="#modal-confirm-remove">' + tag + '</span>');
      row.find('td:last-child').append('<a class="remove-tag" data-bs-toggle="tooltip" data-bs-placement="bottom" title data-bs-original-title="Remove tag"><span class="category-tag badge badge-outline text-primary text-capitalize fw-normal fs-6 mt-1 me-1" data-bs-toggle="modal" data-bs-target="#modal-confirm-remove">' + tag + '<i class="ti ti-x"></i></span></a>');
    }
  }
}


// function removeTag(checkbox) {
//   // Get row element
//   var row = checkbox.closest('tr');

//   // Remove tags from row
//   row.find('.tag').remove();
// }

function applyTags() {
  // Get selected checkboxes
  var checkboxes = $('input[type="checkbox"]:checked');

  // Apply tags to selected rows
  checkboxes.each(function() {
    addTagsToRow($(this));
  });
}


$(document).ready(function() {
  // Add click listener to checkboxes
  // $('input[type="checkbox"]').click(function() {
  //   if ($(this).is(':checked')) {
  //     // Checkbox is checked, add tags to row
  //     addTagsToRow($(this));
  //   } else {
  //     // Checkbox is unchecked, remove tags from row
  //     removeTagsFromRow($(this));
  //   }
  // });

  $('input[type="checkbox"]').click(function() {
    $(this).is(':checked').addTagsToRow($(this));
  });

  // Add click listener to apply button
  $('#apply-tag').click(function() {
    applyTags();
  });

  // Remove tag
  // $('#btn-confirmed-remove').click(function() {
  //   removeTag();
  // });
});

$('a.remove-tag').on('click', function() {
  // Store a reference to the clicked badge
  var $tag = $(this);
  // Handle clicks on the confirm button
  $('#btn-confirmed-remove').on('click', function() {
    // Remove the clicked badge from the DOM
    $tag.remove();
  });
});
</script>

{{-- <script>
	var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
  var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl)
  })
</script> --}}

@endsection

