@extends('_layouts.portal')

@section('title', 'Sales Orders')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/dropdown-tree.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
@endsection

@section('page-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/category-tagging.css') }}">
  @include('_partials.table-header-dark')
  <style type="text/css">
  	.hiddenRow {
	  	padding: 0 !important;
		}
	  .accordion-body {
	  	padding: 1rem;
	  }
	
  </style>
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.search-form')
	      <a href="{{-- {{ route('portal.sales-orders.create') }} --}}" class="btn btn-primary store-record">
	        <i class="ti ti-plus icon"></i>
	        New Sales Order
	      </a>
      @include('_partials.drop-actions')
    </div>
  </div>     
@endsection

@section('content')
	<div class="container-fluid">
		<div class="row">
			<div id="queries-stat-totals" class="d-flex justify-content-center row mb-4 px-5">
		    <div class="col-sm-6 col-lg-2">
	        <a href="#" class="card card-sm border-0 p-0">
	          <div class="card-body p-2">
	            <div class="row align-items-center">
	              <div class="col text-center">
	                <div class="subheader">Total Sales Orders</div>
	                <div class="fw-bold fs-2">14</div> 
	              </div>
	            </div>
	          </div>
	        </a>
	      </div>
		    <div class="col-sm-6 col-lg-2">
	        <a href="#" class="card card-sm border-0 p-0">
	          <div class="card-body p-2">
	            <div class="row align-items-center">
	              <div class="col text-center">
	                <div class="subheader">Total Tagged{{--  Sales Orders --}}</div>
	                <div class="fw-bold fs-2">4</div> 
	              </div>
	            </div>
	          </div>
	        </a>
	      </div>	
		    <div class="col-sm-6 col-lg-2">
	        <a href="#" class="card card-sm border-0 p-0">
	          <div class="card-body p-2">
	            <div class="row align-items-center">
	              <div class="col text-center">
	                <div class="subheader">Total Untagged{{--  Sales Orders --}}</div>
	                <div class="fw-bold fs-2">12</div> 
	              </div>
	            </div>
	          </div>
	        </a>
	      </div>
		    <div class="col-sm-6 col-lg-2">
	        <a href="#" class="card card-sm border-0 p-0">
	          <div class="card-body p-2">
	            <div class="row align-items-center">
	              <div class="col text-center">
	                <div class="subheader">Total Line Items</div>
	                <div class="fw-bold fs-2">70</div> 
	              </div>
	            </div>
	          </div>
	        </a>
	      </div>
		    <div class="col-sm-6 col-lg-2">
	        <a href="#" class="card card-sm border-0 p-0">
	          <div class="card-body p-2">
	            <div class="row align-items-center">
	              <div class="col text-center">
	                <div class="subheader">Total Tagged{{--  Line Items --}}</div>
	                <div class="fw-bold fs-2">58</div> 
	              </div>
	            </div>
	          </div>
	        </a>
	      </div>
		    <div class="col-sm-6 col-lg-2">
	        <a href="#" class="card card-sm border-0 p-0">
	          <div class="card-body p-2">
	            <div class="row align-items-center">
	              <div class="col text-center">
	                <div class="subheader">Total Untagged{{--  Line Items --}}</div>
	                <div class="fw-bold fs-2">14</div> 
	              </div>
	            </div>
	          </div>
	        </a>
	      </div>
	    </div>
      <div class="d-flex col-auto mb-3">
      	<div class="d-inline me-2">
	      	<select id="tags-input" name="tags[]" multiple="multiple">
					  <option value="00">All Untagged</option>
					  <option value="01">Card</option>
					  <option value="02">Cash</option>
					  <option value="03">Gift Cards</option>
					  <option value="04">Online Sales</option>
					</select>
				</div>
      	<form class="d-inline me-2">
      		<input type="text" id="justAnInputBox1" placeholder="Tags" autocomplete="off"/>
      	</form>
        <a href="#" class="btn btn-outline-primary">
          Open items
        </a>
      </div>
	
      <div class="card px-0 mb-3">
			  <div class="table-responsive">
			    <table id="tbl-mainHeader" class="table card-table table-vcenter text-nowrap datatable">
			      <thead>
			        <tr>
			        	<th class="dtheader"></th>
			          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all invoices"></th>
			          <th class="dtheader">ID</th>
			          <th class="dtheader">Invoice Date</th>
			          <th class="dtheader">Project/Client</th>
			          <th class="dtheader">Payee</th>
			          <th class="dtheader pe-2" style="width:5rem">Total</th>
			          <th class="dtheader text-center" style="width:8rem">Tags</th>
			        </tr>
			      </thead>
			      <tbody id="invoice-1"> 
				        <tr data-bs-toggle="collapse" data-bs-target="#demo1" class="accordion-item">
				        	<td class="w-1">
	      						<a href="#"><i class="ti ti-chevron-up icon"></i></a>
	    						</td>
				          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
				          </td>
				          <td class="text-primary"><a href="">230117000001</a></td>
				          <td>Jul 03, 2022</td>
				          <td>Supplier 1</td>
				          <td>Scarlet Snow Reyes</td>
				          <td class="text-end pe-3">₱ 270.00{{-- 200,000,000,000,000,000,000,000.00 --}}</td>
				          <td class="text-center">
				            <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sales</span>

				            <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sample</span>

				            <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Tag</span>
				          </td>
				        </tr>
				        <tr>
				        	<td colspan="12" class="hiddenRow">
					        	<div class="accordion-collapse collapse" id="demo1">
						        	<table id="tbl-subdetails" class="table accordion-body">
						        		<thead>
						        			<tr>
						        				<th></th>
							        			<th>Item</th>
							        			<th>Desc</th>
							        			<th>Quantity</th>
							        			<th>Unit Cost</th>
						        				<th>Amount</th>
						        				<th>{{-- Tags --}}</th>
						        			</tr>
						        		</thead>
						        		<tbody class="subdetails">
						        			<tr>
					          				<td class="checkbox-row" style="width:10px">
					          					<input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
					          				</td>
						        				<td>Line Item 1</td>
						        				<td>This is just a sample description</td>
						        				<td>2</td>
						        				<td>50.00</td>
						        				<td>100.00</td>
						        				<td><span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sales</span></td>
						        			</tr>
						        			<tr>
					          				<td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
					          				</td>
						        				<td>Line Item 1</td>
						        				<td>This is just a sample description</td>
						        				<td>1</td>
						        				<td>110.00</td>
						        				<td>110.00</td>
						        				<td></td>
						        			</tr>
						        			<tr>
									          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
									          </td>
						        				<td>Line Item 1</td>
						        				<td>This is just a sample description</td>
						        				<td>3</td>
						        				<td>20.00</td>
						        				<td>60.00</td>
						        				<td></td>
						        			</tr>
						        		</tbody>
						        	</table>
						        </div>
						      </td>
				        </tr>
				    </tbody>
				    <tbody id="invoice-2">
			        <tr data-bs-toggle="collapse" data-bs-target="#demo2" class="accordion-item">
			        	<td class="w-1">
      						<a href="#"><i class="ti ti-chevron-up icon"></i></a>
    						</td>
			          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
			          </td>
			          <td class="text-primary"><a href="">230117000001</a></td>
			          <td>Jul 03, 2022</td>
			          <td>Supplier 1</td>
			          <td>Scarlet Snow Reyes</td>
			          <td class="text-end pe-3">₱270.00</td>
			          <td class="text-center">
			            <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sales</span>

			            <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sample</span>

			            <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Tag</span>
			          </td>
			        </tr>
			        <tr>
			        	<td colspan="12" class="hiddenRow">
			        	<div class="accordion-collapse collapse" id="demo2">
				        	<table class="table accordion-body">
				        		<thead>
				        			<tr>
				        				<th></th>
					        			<th>Item</th>
					        			<th>Desc</th>
					        			<th>Quantity</th>
					        			<th>Unit Cost</th>
				        				<th style="width:5rem">Amount</th>
				        				<th style="width:8rem">{{-- Tags --}}</th>
				        			</tr>
				        		</thead>
				        		<tbody>
				        			<tr>
				        				<td>Line Item 1</td>
				        				<td>This is just a sample description</td>
				        				<td>2</td>
				        				<td>50.00</td>
				        				<td>100.00</td>
				        				<td><span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sales</span></td>
				        			</tr>
				        			<tr>
				        				<td>Line Item 1</td>
				        				<td>This is just a sample description</td>
				        				<td>1</td>
				        				<td>110.00</td>
				        				<td>110.00</td>
				        				<td></td>
				        			</tr>
				        			<tr>
				        				<td>Line Item 1</td>
				        				<td>This is just a sample description</td>
				        				<td>3</td>
				        				<td>20.00</td>
				        				<td>60.00</td>
				        				<td></td>
				        			</tr>
				        		</tbody>
				        	</table>
				        </div></td>
			        </tr>
			        {{-- <tr>
			          <td colspan="13" class="text-center">
			            <div class="empty">
			              <div class="mb-3">
			                <i class="ti ti-mood-sad icon" style="font-size: 3rem"></i>
			              </div>
			              <p class="empty-title">No results found</p>
			              <p class="empty-subtitle text-muted">
			                Try adjusting your search or filter to find what you're looking for.
			              </p>
			            </div>
			          </td>
			        </tr> --}}
			      </tbody>
				    <tbody id="invoice-3">
			        <tr data-bs-toggle="collapse" data-bs-target="#demo3" class="accordion-item">
			        	<td class="w-1">
      						<a href="#"><i class="ti ti-chevron-up icon"></i></a>
    						</td>
			          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="">
			          </td>
			          <td class="text-primary"><a href="">230117000001</a></td>
			          <td>Jul 03, 2022</td>
			          <td>Supplier 1</td>
			          <td>Scarlet Snow Reyes</td>
			          <td class="text-end pe-3">₱270.00</td>
			          <td class="text-center">
			            <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sales</span>

			            <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sample</span>

			            <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Tag</span>
			          </td>
			        </tr>
			        <tr>
			        	<td colspan="12" class="hiddenRow">
			        	<div class="accordion-collapse collapse" id="demo3">
				        	<table class="table accordion-body">
				        		<thead>
				        			<tr>
				        				<th></th>
					        			<th>Item</th>
					        			<th>Desc</th>
					        			<th>Quantity</th>
					        			<th>Unit Cost</th>
				        				<th style="width:5rem">Amount</th>
				        				<th style="width:8rem">{{-- Tags --}}</th>
				        			</tr>
				        		</thead>
				        		<tbody>
				        			<tr>
				        				<td>Line Item 1</td>
				        				<td>This is just a sample description</td>
				        				<td>2</td>
				        				<td>50.00</td>
				        				<td>100.00</td>
				        				<td><span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sales</span></td>
				        			</tr>
				        			<tr>
				        				<td>Line Item 1</td>
				        				<td>This is just a sample description</td>
				        				<td>1</td>
				        				<td>110.00</td>
				        				<td>110.00</td>
				        				<td></td>
				        			</tr>
				        			<tr>
				        				<td>Line Item 1</td>
				        				<td>This is just a sample description</td>
				        				<td>3</td>
				        				<td>20.00</td>
				        				<td>60.00</td>
				        				<td></td>
				        			</tr>
				        		</tbody>
				        	</table>
				        </div></td>
			        </tr>
			        {{-- <tr>
			          <td colspan="13" class="text-center">
			            <div class="empty">
			              <div class="mb-3">
			                <i class="ti ti-mood-sad icon" style="font-size: 3rem"></i>
			              </div>
			              <p class="empty-title">No results found</p>
			              <p class="empty-subtitle text-muted">
			                Try adjusting your search or filter to find what you're looking for.
			              </p>
			            </div>
			          </td>
			        </tr> --}}
			      </tbody>
			    </table>
		    </div>
		   {{--  <div class="px-3">
		      
		    </div> --}}
			</div>	
		</div>
	</div>
@endsection

@section('modals')
<div class="modal modal-blur fade" id="remove-tag" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-body">
        <div class="modal-title">Remove Tag?</div>
        <div>This tag will be removed from this transaction.</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Yes, remove tag</button>
      </div>
    </div>
  </div>
</div>
@endsection

@section('vendor-scripts')
  <script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
  <script src="{{ asset('doi/js/scripts/forms/dropdown-tree.js') }}"></script>
@endsection

@section('page-scripts')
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

  	$('#demo1').on('show.bs.collapse', function () {
		  $('#invoice-1').css('border-left', '3px solid #206bc4');
		});

  	$('#demo1').on('hide.bs.collapse', function () {
		  $('#invoice-1').css('border-left', 'none');
		});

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

    var SampleJSONData = [
        {
            id: 0,
            title: 'Horse'
        }, {
            id: 1,
            title: 'Birds',
            isSelectable: false,
            subs: [
                {
                    id: 10,
                    title: 'Pigeon',
                    isSelectable: false
                }, {
                    id: 11,
                    title: 'Parrot'
                }, {
                    id: 12,
                    title: 'Owl'
                }, {
                    id: 13,
                    title: 'Falcon'
                }
            ]
        }, {
            id: 2,
            title: 'Rabbit'
        }, {
            id: 3,
            title: 'Fox'
        }, {
            id: 5,
            title: 'Cats',
            subs: [
                {
                    id: 50,
                    title: 'Kitty'
                }, {
                    id: 51,
                    title: 'Bigs',
                    subs: [
                        {
                            id: 510,
                            title: 'Cheetah'
                        }, {
                            id: 511,
                            title: 'Jaguar'
                        }, {
                            id: 512,
                            title: 'Leopard'
                        }
                    ]
                }
            ]
        }, {
            id: 6,
            title: 'Fish'
        }
    ];
    var SampleJSONData2 = [
        {
            id: 1,
            title: 'Inflows',
        subs: [
          {
            id: 10,
            title: 'Sales Order'
          }, {
            id: 11,
            title: 'Invoices'
          }, {
            id: 12,
            title: 'Acknowledgement Receipts'
          }
        ]
        }, {
            id: 2,
            title: 'Outflows',
            subs: [
                {
                    id: 20,
                    title: 'Payment Requests'
                }, {
                    id: 21,
                    title: 'Cash Advances'
                }, {
                    id: 22,
                    title: 'Project Cash Advances'
                }
            ]
        }, {
            id: 2,
            title: 'Banking'
        }, {
            id: 3,
            title: 'Reports'
        }, {
            id: 4,
            title: 'Settings'
        }
    ];


    var comboTree1, comboTree2;

    jQuery(document).ready(function($) {

        comboTree1 = $('#justAnInputBox').comboTree({
          source : SampleJSONData,
          isMultiple: true,
          cascadeSelect: false,
          collapse: true,
          selectableLastNode: true,
          withSelectAll: true
        });
        
        comboTree3 = $('#justAnInputBox1').comboTree({
          source : SampleJSONData,
          isMultiple: true,
          cascadeSelect: true,
          collapse: false
        });

        comboTree3.setSource(SampleJSONData2);


        comboTree2 = $('#justAnotherInputBox').comboTree({
          source : SampleJSONData,
          isMultiple: false
        });
    });

  </script>
@endsection

