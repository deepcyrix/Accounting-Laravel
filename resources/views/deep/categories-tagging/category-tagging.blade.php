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
          <button type="button" class="btn btn-primary">Apply</button>
        </div>
	    </div>
	    <div class="d-inline me-1">
		    <a href="#" id="btn-toggle-rows" class="btn btn-outline-primary" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Expand Rows">
	        <i class="ti ti-chevron-down ico"></i>{{-- Expand Rows --}}
	      </a>
		    <a href="#" class="btn btn-outline-primary" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Close Rows">
	        <i class="ti ti-chevron-up ico"></i>{{-- Close Rows --}}
	      </a>
	    </div>
	    <div class="d-inline me-1">
		    <a href="#" id="" class="btn btn-outline-primary" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Undo Recent">
	        <i class="ti ti-arrow-back-up ico"></i>
	      </a>
	    </div>
    </div>
    <div class="col-12">
      <div class="card">
        <div class="table-responsive">
          <table id="tbl-tagmode" class="table table-vcenter card-table">
            <thead class="main-header">
              <tr>
              	<th></th>
              	<th class="w-1"><input class="form-check-input m-0 align-middle checkAllMain" type="checkbox" aria-label="Select all invoices"></th>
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
            	<div id="invoice-id1">
				        <tr class="parent-row">
				        	<td style="width:1rem">
		    						<a href="#" class="toggle-button"><i class="ti ti-chevron-up icon"></i></a>
		  						</td>
				          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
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
				            <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">Online Sales</span>
				        </tr>
				        <tr class="collapsible-row">
				        	<td colspan="12"> 
					        	<div class="row-content">	
					        		<div class="card">
		          					<div class="table-responsive">
								        	<table id="tbl-subdetails" class="table table-vcenter card-table">
								        		<thead>
								        			<tr>
								        				<th class="w-1"><input class="form-check-input m-0 align-middle checkAllSubitems" type="checkbox" aria-label="Select all invoice items"></th>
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
							          					<input class="form-check-input {{-- m-0 align-middle --}}" type="checkbox" aria-label="Select row" value="">
							          				</td>
								        				<td>Line Item 1</td>
								        				<td>This is just a sample description</td>
								        				<td class="quantity">2</td>
								        				<td class="unit-cost">50.00</td>
								        				<td class="item-amount">100.00</td>
								        				<td><span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sales</span></td>
								        			</tr>
								        			<tr>
							          				<td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
							          				</td>
								        				<td>Line Item 1</td>
								        				<td>This is just a sample description</td>
								        				<td class="quantity">1</td>
								        				<td class="unit-cost">110.00</td>
								        				<td class="item-amount">110.00</td>
								        				<td></td>
								        			</tr>
								        			<tr>
											          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
											          </td>
								        				<td>Line Item 1</td>
								        				<td>This is just a sample description</td>
								        				<td class="quantity">3</td>
								        				<td class="unit-cost">20.00</td>
								        				<td class="item-amount">60.00</td>
								        				<td></td>
								        			</tr>
								        		</tbody>
								        	</table>
								        </div>
								      </div>
								    </div>
						      </td>
				        </tr>
				      </div>
				      <div id="invoice-id2">
						    <tr class="parent-row">
						    	<td style="width:1rem">
										<a href="#" class="toggle-button"><i class="ti ti-chevron-up icon"></i></a>
									</td>
						      <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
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
						        <span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">Sales</span>
						      </td>
						    </tr>
						    <tr class="collapsible-row">
						    	<td colspan="12"> 
						      	<div class="row-content">	
						      		<div class="card">
						  					<div class="table-responsive">
								        	<table id="tbl-subdetails" class="table table-vcenter card-table">
								        		<thead>
								        			<tr>
								        				<th class="w-1"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all invoices"></th>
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
							          					<input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
							          				</td>
								        				<td>Line Item 1</td>
								        				<td>This is just a sample description</td>
								        				<td class="quantity">2</td>
								        				<td class="unit-cost">50.00</td>
								        				<td class="item-amount">100.00</td>
								        				<td><span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">Sales</span></td>
								        			</tr>
								        			<tr>
							          				<td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
							          				</td>
								        				<td>Line Item 1</td>
								        				<td>This is just a sample description</td>
								        				<td class="quantity">1</td>
								        				<td class="unit-cost">110.00</td>
								        				<td class="item-amount">110.00</td>
								        				<td></td>
								        			</tr>
								        			<tr>
											          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
											          </td>
								        				<td>Line Item 1</td>
								        				<td>This is just a sample description</td>
								        				<td class="quantity">3</td>
								        				<td class="unit-cost">20.00</td>
								        				<td class="item-amount">60.00</td>
								        				<td></td>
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


	
	<!--div id="invoice-id3">
    <tr class="parent-row">
    	<td style="width:1rem">
				<a href="#" class="toggle-button"><i class="ti ti-chevron-up icon"></i></a>
			</td>
      <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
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
        <span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">Sales</span>
      </td>
    </tr>
    <tr class="collapsible-row">
    	<td colspan="12"> 
      	<div class="row-content">	
      		<div class="card">
  					<div class="table-responsive">
		        	<table id="tbl-subdetails" class="table table-vcenter card-table">
		        		<thead>
		        			<tr>
		        				<th></th>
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
	          					<input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
	          				</td>
		        				<td>Line Item 1</td>
		        				<td>This is just a sample description</td>
		        				<td class="quantity">2</td>
		        				<td class="unit-cost">50.00</td>
		        				<td class="item-amount">100.00</td>
		        				<td><span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sales</span></td>
		        			</tr>
		        			<tr>
	          				<td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
	          				</td>
		        				<td>Line Item 1</td>
		        				<td>This is just a sample description</td>
		        				<td class="quantity">1</td>
		        				<td class="unit-cost">110.00</td>
		        				<td class="item-amount">110.00</td>
		        				<td></td>
		        			</tr>
		        			<tr>
					          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
					          </td>
		        				<td>Line Item 1</td>
		        				<td>This is just a sample description</td>
		        				<td class="quantity">3</td>
		        				<td class="unit-cost">20.00</td>
		        				<td class="item-amount">60.00</td>
		        				<td></td>
		        			</tr>
		        		</tbody>
		        	</table>
		        </div>
		      </div>
		    </div>
      </td>
    </tr>
  </div-->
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

  	// $('[data-toggle="tooltip"]').tooltip(); 

  // 	$('#demo1').on('show.bs.collapse', function () {
		//   $('#invoice-1').css('border-left', '3px solid #206bc4');
		// });

  // 	$('#demo1').on('hide.bs.collapse', function () {
		//   $('#invoice-1').css('border-left', 'none');
		// });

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

  // comboTree1 = $('#justAnInputBox').comboTree({
      //   source : SampleJSONData,
      //   isMultiple: true,
      //   cascadeSelect: false,
      //   collapse: true,
      //   selectableLastNode: true,
      //   withSelectAll: true
      // });


      // comboTree2 = $('#justAnotherInputBox').comboTree({
      //   source : SampleJSONData,
      //   isMultiple: false
      // });
</script>

<script type="text/javascript">
	$('.toggle-button').click(function() {

	}
</script>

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

		// code for development testing
		// parentRow.css('background-color', 'yellow');
		// collapsibleRow.css('background-color', 'green');
	});
</script>

<script>
   $(document).ready(function() {
	  // Add event listener for form-check-input checkboxes
	  $('.form-check-input').change(function() {
	    if ($('.form-check-input:checked').length > 0) {
	      // Enable the tag button if at least one checkbox is checked
	      // $('#tag-default').prop('disabled', false);
	      $('#tag-default').addClass('d-none');
	      $('#tag-select').removeClass('d-none');
	    } else {
	      // Disable the tag button if no checkboxes are checked
	      // $('#tag-default').prop('disabled', true);
	      $('#tag-default').removeClass('d-none');
	      $('#tag-select').addClass('d-none');
	    }
	  });
	});
</script>
@endsection
