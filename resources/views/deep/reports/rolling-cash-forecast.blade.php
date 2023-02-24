@extends('_layouts.portal')

@section('title', 'Rolling Cash Flow Forecast')

@section('vendor-styles')

	<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
	<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
@endsection

@section('page-styles')
	<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/tabs.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
	<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
	<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
	<style>
		/*table.cash-pos-report {
			margin: auto;
		}*/
		section#cash-pos-report .col-auto .report-totals {
			padding-right: 0.5rem;
		}
		.table thead th {
			background-color: #f1f2f3;
			/*border-bottom: 1px double #b1b6be;*/
			/*border-bottom: 3px double #b1b6be;*/
		}
		.vheader-label {
			/*text-align: right;*/
			padding-left: 2.5rem;
		}
		.report-totals .t-label,
		.report-totals .t-amount {
			padding: 0.6rem 2rem;
			background-color: #f1f9fd;
		}
		table#tbl-cash-pos th[data-column='bank-account'],
		table#tbl-rolling-cff th.vheader-label {
			padding-left: 2.5rem;
			padding-right: 22rem;
			font-weight: 400;
		}
		table#tbl-cash-pos td[data-column='bank-amount'],
		table#tbl-rolling-cff td[data-column='rcf-totals'] {
			background-color: #f8fbfd;
			padding-left: 3rem;
			padding-right: 1.9rem;
			text-align: right;
		}
		table#tbl-cash-pos thead tr th,
		table#tbl-rolling-cff thead tr th {
			background: #fff;
			border-bottom: 2px solid #e4e9ee;
		}
		/*table#tbl-rolling-cff tbody tr#expected-cash {
			background-color: #f8fbfd;
		}*/
		/*table#tbl-rolling-cff tbody tr#expected-cash > th,
		table#tbl-rolling-cff tbody tr#expected-cash > td {
			border-top: 1px solid #b1b6be !important;
			border-bottom: 1px solid #b1b6be !important;
		}*/
		table#tbl-rolling-cff tfoot tr#rolling-cash > th,
		table#tbl-rolling-cff tfoot tr#rolling-cash > td {
			border-top: 1px solid #b1b6be !important;
			border-bottom: 1px solid #b1b6be !important;
		}
		table.schedules tfoot > tr{
			border-bottom: transparent !important;
		}
		table.schedules tfoot > tr > td.lbl-sch-totals,
		table.schedules tfoot > tr > td.sch-totals {
			background-color: #f1f2f3;
			border-top: 2px double #b1b6be !important;
			padding-top: 0.4rem;
			padding-bottom: 0.4rem;
		}
		.align-amounts {
			text-align: right !important;
		}
	</style>
@endsection

@section('content')
	<div class="container-fluid">
	  <div class="row px-2">
	  	<div class="col-lg-9">
			  <div class="card pb-0 mb-3">  
			    <div class="card-body my-4 mx-3">
			    	<div class="d-flex">
			    		<div>
					    	<h2 class="mb-0">SolarNRG Philippines</h2>
					    	<h3 class="mt-1 mb-0">Rolling Cash Flow Forecast Daily Report</h3>
					    	<span class="text-muted fs-4 mb-3">As of February 15, 2023</span>
					    </div>
				    	<div class="ms-auto">
				    		<img src="{{ asset('doi/assets/branding/solarnrg-logo.jpg') }}" height="60px"/>
				    	</div>
				    </div>

				    <section id="cash-pos-report" class="mt-4">
				    	<h3>1. Cash Position Report</h3>

			    		<div class="row justify-content-center">
			    			<div class="col-auto">
				    			<div class="mt-3 mb-2 text-muted"><i>All figures in PHP unless stated</i></div>
									<div id="table-scroll" class="table-scroll">
									  <table id="tbl-cash-pos" class="table table-responsive table-vcenter text-nowrap {{-- table-hover --}} table-bordered w-auto">
									    <thead>
									      <tr>
									        <th></th>
									        <th class="text-center">Bank Ending Balances</th>
									      </tr>
									    </thead>
									    <tbody>
									      <tr>        
									        <th data-column="bank-account">{{-- <a href="{{ route('portal.bank-trans.index') }}" target="_blank"> --}}AUB USD ***5508 (Disbursing Account){{-- </a> --}}</th>
									        <td data-column="bank-amount">3,456,541,029,122.05</td>
									      </tr>
									      <tr>            
									        <th data-column="bank-account">{{-- <a href="{{ route('portal.bank-trans.index') }}" target="_blank"> --}}BDO PHP ***4404 (Savings Account){{-- </a> --}}</th>
									        <td data-column="bank-amount">750,893.01</td>
									      </tr>
									      <tr>
									        <th data-column="bank-account">{{-- <a href="{{ route('portal.bank-trans.index') }}" target="_blank"> --}}BPI PHP ***8193 (Checking Account)</a></th>
									        <td data-column="bank-amount">239,111.49</td>
									      </tr>
									      <tr>
									        <th data-column="bank-account">{{-- <a href="{{ route('portal.bank-trans.index') }}" target="_blank"> --}}BPI PHP ***9227 (Checking Account){{-- </a> --}}</th>
									        <td data-column="bank-amount">2,019,126.55</td>
									      </tr>
									      <tr>        
									        <th data-column="bank-account">{{-- <a href="{{ route('portal.bank-trans.index') }}" target="_blank"> --}}Metrobank PHP ***1987 (Savings Account){{-- </a> --}}</th>
									        <td data-column="bank-amount">960,234.00</td>
									      </tr>
									    </tbody>

									    <tfoot>
									      <tr class="fw-bold">        
									        <th class="vheader-label text-end pe-4">Total</th>
									        <td data-column="bank-amount">1,029,122.05</td>
									      </tr>
									    </tfoot>
									  </table>
									  {{-- <div class="report-totals row d-flex">
									  	<h4 class="ps-4 mb-0 offset-7 col-2 t-label">Total</h4>
									  	<div class="col-3 t-amount text-end">1,029,122.05</div>
									  </div> --}}
									</div>
								</div>
							</div>
				    </section>

				    <section id="rolling-cff-report" class="mt-4">
				    	<h3>2. Rolling Cash Flow Forecast Surplus (Deficit)</h3>

			    		<div class="row justify-content-center">
			    			<div class="col-auto">
				    			<div class="mt-3 mb-2 text-muted"><i>All figures in PHP unless stated</i></div>
									<div id="table-scroll" class="table-scroll">
									  <table id="tbl-rolling-cff" class="table table-responsive table-vcenter text-nowrap table-bordered w-auto">
									    <thead>
									      <tr>
									        <th></th>
									        <th class="text-center">Totals</th>
									      </tr>
									    </thead>
									    <tbody>
									      <tr>        
									        <th class="vheader-label">Cash Position</th>
				              		<td data-column="rcf-totals">1,029,122.05</td>
									      </tr>
									      <tr>            
									       	<th class="vheader-label">Expected Inflows (Schedule 1)</th>
				              		<td data-column="rcf-totals">750,893.01</td>
									      </tr>
									      <tr>         
									       	<th class="vheader-label">Other Expected Inflows (Schedule 2)</th>
				              		<td data-column="rcf-totals">239,111.49</td>
									      </tr>
									      <tr id="expected-cash">         
									       	<th class="vheader-label">Expected Available Cash</th>
				              		<td data-column="rcf-totals">2,019,126.55</td>
									      </tr>
									      <tr>          
									       	<th class="vheader-label">Expected Outflows (Schedule 3)</th>
				              		<td data-column="rcf-totals">(960,234.00)</td>
									      </tr>
									      <tr>          
									       	<th class="vheader-label">Expected Budget Allocations (Schedule 4)</th>
				              		<td data-column="rcf-totals">(1,070,455.03)</td>
									      </tr>
									    </tbody>

									    <tfoot>
									      <tr>        
									        <th id="rolling-cash fw-bold" class="vheader-label fw-bold pe-4">Rolling Cash Flow Forecast <span class="text-green fw-bold">Surplus </span>/<span class="text-pink fw-bold"> (Deficit)</span></th>
									        <td data-column="rcf-totals"><span class="text-pink fw-bold">(11,562.48)</span></td>
									      </tr>
									    </tfoot>
									  </table>
									</div>
								</div>
							</div>
			    	</section>
			    </div>
			  </div>
			  <div class="card pb-0 mb-3">  
			    <div class="card-body my-4 mx-3">
			    	<div class="mb-3 text-muted"><i>All figures in PHP unless stated</i></div>
			    	<section class="mb-4">
				    	<h3 class="mb-3">Schedule 1: Expected Inflows</h3>
				      <div id="table-scroll" class="table-scroll">
				        <table class="table schedules{{--  table-responsive card-table table-vcenter text-nowrap zero-configuration hover --}}" style="width:100%">
				          <thead>
				            <tr>
				              <th data-column="bank-date">Project/Client Name</th>
				              <th data-column="bank-date">Payee</th>
				              <th data-column="bank-date">INV#</th>
				              <th data-column="bank-date">Desc/Purpose</th>
				              <th data-column="bank-date">Collection Due Date</th>
				              <th data-column="bank-date">Amount</th>
				            </tr>
				          </thead>
				          <tbody>
				            <tr>        
				              <td data-column="bank-ending">San Miguel Corporation</td>
				              <td data-column="bank-ending">Juan Dela Cruz</td>
				              <td data-column="bank-ending">INV#0000001</td>
				              <td class="text-wrap">Solar Panel</td>
				              <td data-column="bank-ending" class="py-1 {{-- text-center --}}">
				              	Feb 8, 2023
				              	<div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 {{-- ms-1  --}}mb-2">7 Days Past Due</a></div>
				              </td>
				              <td class="align-amounts">55,122.07</td>
		            			</td>
				            </tr>
				            <tr>            
				              <td data-column="bank-ending">San Miguel Corporation</td>
				              <td data-column="bank-ending">Alyssa De Guzman</td>
				              <td data-column="bank-ending">INV#0000002</td>
				              <td class="text-wrap">Inspection</td>
				              <td data-column="bank-ending">Feb 15, 2023</td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				            <tr>
				              <td data-column="bank-ending">San Miguel Corporation</td>
				              <td data-column="bank-ending">Serbiano Rosales</td>
				              <td data-column="bank-ending">INV#0000003</td>
				              <td class="text-wrap">Troubleshooting</td>
				              <td data-column="bank-ending">Feb 15, 2023</td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				            <tr>
				              <td data-column="bank-ending">Del Monte Foods, Inc.</td>
				              <td data-column="bank-ending">Jane Alanis Smith</td>
				              <td data-column="bank-ending">INV#0000004</td>
				              <td class="text-wrap">Replacement of Parts</td>
				              <td data-column="bank-ending">Feb 15, 2023</td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				            <tr>        
				              <td data-column="bank-ending">Nutri-Asia Inc</td>
				              <td data-column="bank-ending">Bid Bernabe</td>
				              <td data-column="bank-ending">INV#0000005</td>
				              <td class="text-wrap">Cleaning</td>
				              <td data-column="bank-ending">Feb 15, 2023</td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				            <tr>        
				              <td data-column="bank-ending">P&G Philippines</td>
				              <td data-column="bank-ending">Conrad Sembrandt</td>
				              <td data-column="bank-ending">INV#0000006</td>
				              <td class="text-wrap">Inverter</td>
				              <td data-column="bank-ending">Feb 15, 2023</td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				          </tbody>
				          <tfoot>
				            <tr class="fw-bold">        
				              <td></td>      
				              <td></td>      
				              <td></td>      
				              <td></td>
				              <td class="lbl-sch-totals ps-3">Total</td>
				              <td class="sch-totals align-amounts"><span class="text-green">750,893.01</span></td>
				            </tr>
				          </tfoot>
				        </table>
				      </div>
						</section>

			    	<section class="mb-4">
				    	<h3 class="my-3">Schedule 2: Other Expected Inflows</h3>
				      <div id="table-scroll" class="table-scroll">
				        <table class="table schedules{{--  table-responsive card-table table-vcenter text-nowrap zero-configuration hover --}}" style="width:100%">
				          <thead>
				            <tr>
				              <th data-column="bank-date">Project/Client Name</th>
				              <th data-column="bank-date">Payee</th>
				              <th data-column="bank-date">Particulars</th>
				              <th data-column="bank-date">Desc/Purpose</th>
				              <th data-column="bank-date">Approximate Due Date</th>
				              <th data-column="bank-date">Amount</th>
				            </tr>
				          </thead>
				          <tbody>
				            <tr>        
				              <td data-column="bank-ending">Contigo Integrated</td>
				              <td data-column="bank-ending">IAX Integration Corp.</td>
				              <td class="text-wrap">Loan Repayment</td>
				              <td data-column="bank-ending">AVC Loans Due Date</td>
				              <td data-column="bank-ending">Feb 15, 2023</td>
				              <td class="align-amounts">55,122.07</td>
		            			</td>
				            </tr>
				            <tr>            
				              <td data-column="bank-ending">ABC Industries</td>
				              <td data-column="bank-ending">Karen Isante</td>
				              <td class="text-wrap">Investment Interests</td>
				              <td data-column="bank-ending">Quarterly Interests Payout</td>
				              <td data-column="bank-ending">Feb 15, 2023</td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				            <tr>
				              <td data-column="bank-ending">Asia Libraries</td>
				              <td data-column="bank-ending">Summer Romulo</td>
				              <td class="text-wrap">Dividends</td>
				              <td data-column="bank-ending">Annual Shares</td>
				              <td data-column="bank-ending">Feb 15, 2023</td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				          </tbody>
				          <tfoot>
				            <tr class="fw-bold">             
				              <td></td>      
				              <td></td>      
				              <td></td>      
				              <td></td>
				              <td class="lbl-sch-totals ps-3">Total</td>
				              <td class="sch-totals align-amounts"><span class="text-green">239,111.49</span></td>
				            </tr>
				          </tfoot>
				        </table>
				      </div>
				    </section>

			    	<section class="mb-4">
				    	<h3 class="mb-3">Schedule 3: Expected Outflows</h3>
				      <div id="table-scroll" class="table-scroll">
				        <table class="table schedules{{--  table-responsive card-table table-vcenter text-nowrap zero-configuration hover --}}" style="width:100%">
				          <thead>
				            <tr>
				              <th data-column="bank-date">Project/Client Name</th>
				              <th data-column="bank-date">Payee</th>
				              <th data-column="bank-date">PRF#</th>
				              <th class="text-wrap">Desc/Purpose</th>
				              <th data-column="bank-date">Required Payment Date</th>
				              <th class="align-amounts">Amount</th>
				            </tr>
				          </thead>
				          <tbody>
				            <tr>        
				              <td data-column="bank-ending">San Miguel Corporation</td>
				              <td data-column="bank-ending">Juan Dela Cruz</td>
				              <td data-column="bank-ending">PRF#0000001</td>
				              <td class="text-wrap">Marketing Expenses</td>
				              <td data-column="bank-ending">Feb 15, 2023</td>
				              <td class="align-amounts">55,122.07</td>
		            			</td>
				            </tr>
				            <tr>            
				              <td data-column="bank-ending">San Miguel Corporation</td>
				              <td data-column="bank-ending">Alyssa De Guzman</td>
				              <td data-column="bank-ending">PRF#0000001</td>
				              <td class="text-wrap">Equipment and Maintenance Costs</td>
				              <td data-column="bank-ending">Feb 15, 2023</td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				            <tr>
				              <td data-column="bank-ending">San Miguel Corporation</td>
				              <td data-column="bank-ending">Serbiano Rosales</td>
				              <td data-column="bank-ending">PRF#0000003</td>
				              <td class="text-wrap">Insurance Premiums</td>
				              <td data-column="bank-ending">Feb 15, 2023</td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				            <tr>
				              <td data-column="bank-ending">Del Monte Foods, Inc.</td>
				              <td data-column="bank-ending">Jane Alanis Smith</td>
				              <td data-column="bank-ending">PRF#0000004</td>
				              <td class="text-wrap">Macbook</td>
				              <td data-column="bank-ending">Feb 15, 2023</td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				            <tr>        
				              <td data-column="bank-ending">Nutri-Asia Inc</td>
				              <td data-column="bank-ending">Bid Bernabe</td>
				              <td data-column="bank-ending">PRF#0000005</td>
				              <td class="text-wrap">Insurance Premiums</td>
				              <td data-column="bank-ending">Feb 15, 2023</td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				            <tr>        
				              <td data-column="bank-ending">P&G Philippines</td>
				              <td data-column="bank-ending">Conrad Sembrandt</td>
				              <td data-column="bank-ending">PRF#0000006</td>
				              <td class="text-wrap">Ethyl Alcohol Purchase</td>
				              <td data-column="bank-ending">Feb 15, 2023</td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				          </tbody>
				          <tfoot>
				            <tr class="fw-bold">                  
				              <td></td>      
				              <td></td>      
				              <td></td>      
				              <td></td>
				              <td class="lbl-sch-totals ps-3">Total</td>
				              <td class="sch-totals align-amounts"><span class="text-pink">(960,234.00)</span></td>
				            </tr>
				          </tfoot>
				        </table>
				      </div>
				    </section>

			    	<section class="mb-4">
			    		<h3 class="mb-3">Schedule 4: Expected Budget Allocations</h3>
				      <div id="table-scroll" class="table-scroll">
				        <table class="table schedules{{--  table-responsive card-table table-vcenter text-nowrap zero-configuration hover --}}" style="width:100%">
				          <thead>
				            <tr>
				            	<th data-column="bank-date">Project/Client Name</th>
				              <th data-column="bank-date">Payee</th>
				              <th data-column="bank-date">Particulars</th>
				              <th>Desc/Purpose</th>
				              <th data-column="bank-date">Approximate Date</th>
				              <th class="align-amounts">Amount</th>
				            </tr>
				          </thead>
				          <tbody>
				            <tr>        
				              <td data-column="bank-ending">SolarNRG</td>
				              <td data-column="bank-ending">SolarNRG</td>
				              <td data-column="bank-ending">Macbook Air</td>
				              <td class="text-wrap">Workstation Upgrade for Team Leads</td>
				              <td data-column="bank-ending">Jan 23, 2023</td>
				              <td class="align-amounts">55,122.07</td>
		            			</td>
				            </tr>
				            <tr>            
				              <td data-column="bank-ending">SolarNRG</td>
				              <td data-column="bank-ending">SolarNRG</td>
				              <td data-column="bank-ending">Macbook PRO</td>
				              <td class="text-wrap">Workstation Upgrade for Managers</td>
				              <td data-column="bank-ending">Jan 23, 2023</td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				            <tr>
				              <td data-column="bank-ending">DeepOffice, Inc.</td>
				              <td data-column="bank-ending">SolarNRG</td>
				              <td data-column="bank-ending">Toyota Coaster</td>
				              <td class="text-wrap">Transportation Upgrades</td>
				              <td data-column="bank-ending">Jan 23, 2023</td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				            <tr>
				              <td data-column="bank-ending">DeepOffice, Inc.</td>
				              <td data-column="bank-ending">SolarNRG</td>
				              <td data-column="bank-ending">New Office Lease</td>
				              <td class="text-wrap">New branch in Quezon City</td>
				              <td data-column="bank-ending">Jan 23, 2023</td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				          </tbody>
				          <tfoot>
				            <tr class="fw-bold">                        
				              <td></td>      
				              <td></td>      
				              <td></td>      
				              <td></td>
				              <td class="lbl-sch-totals ps-3">Total</td>
				              <td class="sch-totals align-amounts"><span class="text-pink">(1,070,455.03)</span></td>
				            </tr>
				          </tfoot>
				        </table>
				      </div>
				    </section>
			    </div>
			  </div>
			</div>
			<div class="col-lg-3">
				<div class="card pb-0 mb-3">
					<div class="card-body">
						<div class="form-group mb-4">
							<label class="form-label">Select date:</label>
	          	<input type="text" name="birthday" class="form-control pull-right" value="10/24/1984" />
	          </div>
          	<a href="#" class="btn btn-outline-info w-100 mb-2">
              Preview
            </a>
          	<a href="#" class="btn btn-outline-primary w-100 mb-3">
              Generate PDF Report
            </a>
					</div>
				</div>
			</div>
	  </div>
	</div>
@endsection



