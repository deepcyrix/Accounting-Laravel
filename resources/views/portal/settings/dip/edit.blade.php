@extends('_layouts.portal')

@section('title', 'DIP Settings > Edit')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/dropdown-tree.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/js/vendors/jstree/jstree.css') }}">
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset('doi/css/styles/interface/components/tabs.css') }}">
<link rel="stylesheet" href="{{ asset('doi/prime/css/cashflow-categories.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<style>
	.dip-vEdit {
		font-size: 0.85rem;
		/*font-weight: 400;*/
		margin-bottom: -1.1rem;
	}
</style>
@endsection

@section('header-actions')
 	<!--div class="col-auto ms-auto{{--  me-5 pe-4 --}}">
    <div class="btn-list">
      <a class="btn btn-muted px-5">
        Draft
      </a>
    </div>
  </div-->  
@endsection

@section('content')
  <div class="container-fluid"> 

    <div class="dip-form-creation row">

      <div class="col-lg-9 col-md-8">

		  	<div class="search-categories border rounded-2 pt-3 px-3 pb-2 mb-3">
		      <span class="input-icon">
		        <input id="tree-search" type="text" class="form-control" placeholder="Search tree items...">
		        <span class="input-icon-addon me-3">
		          <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="10" cy="10" r="7" /><line x1="21" y1="21" x2="15" y2="15" /></svg>
		        </span>
		      </span>
		      <div class="search-conditions ms-2 mt-1">
		        <label class="form-check form-check-inline">
		          <input id="search-contains" class="form-check-input" type="radio" name="search-cond" checked>
		          <span class="form-check-label">Contains</span>
		        </label>
		        <label class="form-check form-check-inline">
		          <input id="search-exactmatch" class="form-check-input" type="radio" name="search-cond">
		          <span class="form-check-label">Exact Match</span>
		        </label>
		      </div>
		    </div>

        <div class="card mb-3">
          <div class="card-body p-3">
            {{-- <a id="add-main" href="" class="btn mb-3">
              <i class="ti ti-plus me-1"></i> Add Main
            </a> --}}
            <div class="d-flex justify-content-end" style="margin-bottom:-1rem;z-index:999!important">
	            <a id="edit-tree" href="" class="btn btn-outline-primary" style="margin-bottom:-1rem;z-index:999!important">
	              <i class="ti ti-pencil me-1"></i> Edit
	            </a>
	          </div>
            <div id="tree-cfinflows-categories" class="clean-tree" style="z-index:5"></div>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4">
        <div class="card mb-3">
          <div class="card-body">
          	<a href="#" class="dip-vEdit d-flex justify-content-end">Edit</a>
            <form>
              <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" class="form-control" name="example-text-input" placeholder="Enter name" value="Cash Inflow" readonly>
              </div>
              <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="example-textarea-input" rows="6" placeholder="Enter description" readonly>Cash inflow describes all of the income that is brought to your business through its activities– any strategy to bring profits into the business.</textarea>
              </div>
            </form>
          </div>
        </div>

        <div class="card mb-3">
          <div class="card-body">
          	<a href="#" class="dip-vEdit d-flex justify-content-end">Edit</a>
            <h4>Applied in Module:</h4>
            {{-- <form>
              <input type="text" id="justAnInputBox1" placeholder="Select" autocomplete="off"/>
            </form> --}}
            <!--div class="module-badges mt-3">
            	<div class="badge-group">
	              <span class="badge bg-blue text-capitalize fw-normal fs-6 mb-2">Inflows</span>
	              <span class="badge bg-azure text-capitalize fw-normal fs-6 mb-2">Sales Orders</span>
	              <span class="badge bg-azure text-capitalize fw-normal fs-6 mb-2">Invoices</span>
	              <span class="badge bg-azure text-capitalize fw-normal fs-6 mb-2">Acknowledgement Receipts</span>
	            </div>
	            {{-- <div class="badge-group">
	             	<span class="badge bg-indigo text-capitalize fw-normal fs-6 mb-2">Outflows</span>
                <span class="badge bg-purple text-capitalize fw-normal fs-6 mb-2">Payment Requests</span>
                <span class="badge bg-purple text-capitalize fw-normal fs-6 mb-2">Project Cash Advances</span>
                <span class="badge bg-purple text-capitalize fw-normal fs-6 mb-2">Cash Vouchers</span>
                <span class="badge bg-purple text-capitalize fw-normal fs-6 mb-2">Check Vouchers</span>
                <span class="badge bg-purple text-capitalize fw-normal fs-6 mb-2">Petty Cash Vouches</span>
	            </div>
	            <div class="badge-group">
                <span class="badge bg-green text-capitalize fw-normal fs-6 me-1 mb-2">Reports</span>
                <span class="badge bg-lime text-capitalize fw-normal fs-6 mb-2">Sample</span>
	            </div> --}}
            </div-->

            <div id="module-tree" class="my-3">
              <ul>
                <li class="jstree-open">
                  Inflows
                  <ul data-jstree='{"icon" : "ti ti-folder"}'>
                    <li data-jstree='{"icon" : "ti ti-folder"}'>
                      Sales Order
                    </li>
                    <li data-jstree='{"icon" : "ti ti-folder"}'>
                      Invoices
                    </li>
                    <li data-jstree='{"icon" : "ti ti-folder"}'>
                      Acknowledgement Receipts
                    </li>
                  </ul>
                </li>
              </ul>
            </div>
          </div>
        </div>

        <div class="card mb-3">
          <div class="card-body">
            <h4>Activity Log</h4>
              <div class="row g-0">
                <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
                  <div class="w-100 d-flex sh-1"></div>
                  <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                    <div class="bg-blue sw-1 sh-1 rounded-xl position-relative"></div>
                  </div>
                  <div class="w-100 d-flex h-100 justify-content-center position-relative">
                    <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                  </div>
                </div>
                <div class="col mb-3">
                  <div class="h-100">
                    <div class="d-flex flex-column justify-content-start">
                      <div class="d-flex flex-column">
                        {{-- <a href="#" class="heading stretched-link">DIP Created</a> --}}
                        <div class="text-alternate"><strong>Pam Esquivel</strong> created a DIP entry "Cash Inflow"</div>
                        <div class="text-muted mt-1">Nov 24, 2022 - 4:03PM</div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row g-0">
                <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
                  <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                    <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                  </div>
                  <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                    <div class="bg-blue sw-1 sh-1 rounded-xl position-relative"></div>
                  </div>
                  <div class="w-100 d-flex h-100 justify-content-center position-relative">
                    <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                  </div>
                </div>
                <div class="col mb-3">
                  <div class="h-100">
                    <div class="d-flex flex-column justify-content-start">
                      <div class="d-flex flex-column">
                        {{-- <a href="#" class="heading stretched-link">Donut Biscuit Chocolate Cake</a> --}}
                        <div class="text-alternate"><strong>Rovelyn Magsayo</strong> added "Online sales"</div>
                        <div class="text-muted mt-1">Nov 24, 2022 - 5:55PM</div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row g-0">
                <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
                  <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                    <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                  </div>
                  <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                    <div class="bg-blue sw-1 sh-1 rounded-xl position-relative"></div>
                  </div>
                  <div class="w-100 d-flex h-100 justify-content-center position-relative">
                    <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                  </div>
                </div>
                <div class="col mb-3">
                  <div class="h-100">
                    <div class="d-flex flex-column justify-content-start">
                      <div class="d-flex flex-column">
                        {{-- <a href="#" class="heading stretched-link">Donut Biscuit Chocolate Cake</a> --}}
                        <div class="text-alternate"><strong>Charity Ann Prudente</strong> added a description</div>
                        <div class="text-muted mt-1">Nov 24, 2022 - 6:01PM</div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row g-0">
                <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
                  <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                    <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                  </div>
                  <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                    <div class="bg-blue sw-1 sh-1 rounded-xl position-relative"></div>
                  </div>
                  <div class="w-100 d-flex h-100 justify-content-center position-relative">
                    <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                  </div>
                </div>
                <div class="col mb-3">
                  <div class="h-100">
                    <div class="d-flex flex-column justify-content-start">
                      <div class="d-flex flex-column">
                        {{-- <a href="#" class="heading stretched-link">Donut Biscuit Chocolate Cake</a> --}}
                        <div class="text-alternate"><strong>Ricky Dela Cruz</strong> deleted "Mvktab"</div>
                        <div class="text-muted mt-1">Nov 24, 2022 - 6:03PM</div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row g-0">
                <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
                  <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                    <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                  </div>
                  <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                    <div class="bg-blue sw-1 sh-1 rounded-xl position-relative"></div>
                  </div>
                  <div class="w-100 d-flex h-100 justify-content-center position-relative"></div>
                </div>
                <div class="col">
                  <div class="h-100">
                    <div class="d-flex flex-column justify-content-start">
                      <div class="d-flex flex-column">
                        {{-- <a href="#" class="heading stretched-link pt-0">Danish Tootsie Roll Dessert</a> --}}
                        <div class="text-alternate"><strong>John Robert Catalan</strong> moved "Bank"</div>
                        <div class="text-muted mt-1">Nov 24, 2022 - 6:14PM</div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
          </div>
        </div>
      </div>

    </div>
  </div>
@endsection



@section('vendor-scripts')
  <script src="{{ asset('doi/js/vendors/jstree/jstree.js') }}"> 	
  </script><script src="{{ asset('doi/js/scripts/forms/dropdown-tree.js') }}"></script>
@endsection

@section('page-scripts')
  <script src="{{ asset('doi/js/scripts/interface/plugins/cashflow-categories.js') }}"></script>

  <script type="text/javascript">
  	// $(function () {
    	// var moduleTree = $('#tree-cfinflows-categories');
    	// moduleTree.jstree();
  	// });
  	$(function () { 
  		$('#module-tree').jstree({
  			core: {
	        themes: {
	        	// 'name': 'proton',
	          'responsive': true,
	          'icons': false
	        }
	      },
	      // plugins: [
	      //   'wholerow',
       //  	'checkbox'
	      // ],
  		}); 
  	});

  	// if (basicTree.length) {
   //  basicTree.jstree({
   //    core: {
   //      themes: {
   //        name: theme
   //      }
   //    }
   //  });
  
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