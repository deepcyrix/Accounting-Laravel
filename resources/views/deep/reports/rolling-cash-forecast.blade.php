@extends('_layouts.deep')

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
		section#cash-pos-report .col-auto .report-totals {
			padding-right: 0.5rem;
		}
		.table thead th {
			/*background-color: #f1f2f3;*/
			/*background-color: #e3eff7;*/
			background-color: #f0f5f8;
			color: #006099;
		}
		.vheader-label {
			padding-left: 2.5rem;
			font-weight: 500;
		}
		.report-totals .t-label,
		.report-totals .t-amount {
			padding: 0.6rem 2rem;
			/*background-color: #f1f9fd;*/
		}
		table#tbl-cash-pos tbody th,
		table#tbl-rolling-cff tbody th {
			padding-left: 2.5rem;
			padding-right: 2.5rem;
			/*padding-right: 22rem;*/
			font-weight: 400;
			min-width: 600px !important;
		}
		table#tbl-cash-pos tbody td,
		table#tbl-rolling-cff tbody td[data-column='rcf-totals'] {
			background-color: #f8fbfd;
			/*padding-left: 3rem;*/
			padding-left: 1.9rem;
			padding-right: 1.9rem;
			text-align: right;
			min-width: 180px !important;
		}
		table#tbl-cash-pos thead tr th,
		table#tbl-rolling-cff thead tr th {
			background: #fff;
			border-bottom: 2px solid #e4e9ee;
		}
		table#tbl-rolling-cff tbody.summary tr#rolling-cash > th,
		table#tbl-rolling-cff tbody.summary tr#rolling-cash > td {
			border-top: 1px solid #b1b6be !important;
			border-bottom: 1px solid #b1b6be !important;
		}
		table.schedules tbody td span.date {
			padding-left: 0.4rem;
			/*padding-left: 0.9rem;*/
		}
		table.schedules tbody.summary > tr{
			border-bottom: transparent !important;
		}
		table.schedules tbody.summary > tr > td.lbl-sch-totals,
		table.schedules tbody.summary > tr > td.sch-totals {
			/*background-color: #e3edf3;*/
			background-color: #f0f5f8;
			border-top: 2px double #006099/*#b1b6be*/ !important;
			padding-top: 0.4rem;
			padding-bottom: 0.4rem;
		}
		.align-amounts {
			text-align: right !important;
		}
		.prep-by {
			padding-top: 11rem;
		}

		@media print {
		  div.pagebreak { page-break-after: always; }
		}
	</style>
@endsection

@section('content')
	<div class="container-fluid">
	  <div class="row px-2">
	  	<div id="form-printable" class="col-lg-9">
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

				    <section id="cash-pos-report" class="mt-5">
				    	<h3>1. Cash Position Report</h3>

			    		<div class="row justify-content-center">
			    			<div class="col-auto">
				    			<div class="mt-3 mb-2 text-muted"><i>All figures in PHP unless stated</i></div>
									<div id="table-scroll" class="table-scroll">
									  <table id="tbl-cash-pos" class="daily table table-responsive table-vcenter text-nowrap table-bordered w-auto">
									    <thead>
									      <tr>
									        <th></th>
									        <th class="text-center">Bank Ending Balances</th>
									      </tr>
									    </thead>
									    <tbody>
									      <tr>        
									        <th>AUB USD ***5508 (Disbursing Account)</th>
									        <td>6,541,029,122.05</td>
									      </tr>
									      <tr>            
									        <th>BDO PHP ***4404 (Savings Account)</th>
									        <td>750,893.01</td>
									      </tr>
									      <tr>
									        <th>BPI PHP ***8193 (Checking Account)</th>
									        <td>239,111.49</td>
									      </tr>
									      <tr>
									        <th>PI PHP ***9227 (Checking Account)</th>
									        <td>2,019,126.55</td>
									      </tr>
									      <tr>        
									        <th>Metrobank PHP ***1987 (Savings Account)</th>
									        <td>960,234.00</td>
									      </tr>
									    </tbody>

									    <tbody class="summary">
									      <tr class="fw-bold">        
									        <th class="vheader-label text-end pe-4 fw-bold">Total</th>
									        <td>1,029,122.05</td>
									      </tr>
									    </tbody>
									  </table>
									</div>
								</div>
							</div>
				    </section>
				    <div class="pagebreak"></div>
				    <section id="rolling-cff-report" class="mt-4">
				    	<h3>2. Rolling Cash Flow Forecast Surplus/(Deficit)</h3>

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
									       	<th class="vheader-label fw-bold">Expected Available Cash</th>
				              		<td data-column="rcf-totals" class="fw-bold">2,019,126.55</td>
									      </tr>
									      <tr>          
									       	<th class="vheader-label">Anticipated Disbursements (Schedule 3)</th>
				              		<td data-column="rcf-totals">(960,234.00)</td>
									      </tr>
									      <tr>          
									       	<th class="vheader-label">Budget Allocations (Schedule 4)</th>
				              		<td data-column="rcf-totals">(1,070,455.03)</td>
									      </tr>
									    </tbody>

									    <tbody class="summary">
									      <tr>        
									        <th id="rolling-cash fw-bold" class="vheader-label fw-bold pe-4">Rolling Cash Flow Forecast <span class="text-green fw-bold">Surplus </span>/<span class="text-pink fw-bold"> (Deficit)</span></th>
									        <td data-column="rcf-totals"><span class="text-pink fw-bold">(11,562.48)</span></td>
									      </tr>
									    </tbody>
									  </table>
									</div>
								</div>
							</div>
			    	</section>
			    </div>
			  </div>
			  <div class="pagebreak"></div>
			  <div class="card pb-0 mb-3">  
			    <div class="card-body my-4 mx-3">
			    	<div class="mb-3 text-muted"><i>All figures in PHP unless stated</i></div>
			    	<section class="mb-4">
				    	<h3 class="mb-3">Schedule 1: Expected Inflows</h3>
				      <div id="table-scroll" class="table-scroll">
				        <table class="table schedules table-vcenter" style="width:100%">
				          <thead>
				            <tr>
				              <th >Project/Client Name</th>
				              <th>Payee</th>
				              <th>INV#</th>
				              <th>Desc/Purpose</th>
				              <th>Collection Due Date</th>
				              <th>Amount</th>
				            </tr>
				          </thead>
				          <tbody>
				            <tr>        
				              <td>San Miguel Corporation</td>
				              <td>Juan Dela Cruz</td>
				              <td>INV#0000001</td>
				              <td class="text-wrap">Solar Panel</td>
				              <td class="py-1">
				              	<span class="date">Feb 8, 2023</span>
				              	<div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">7 Days Past Due</a></div>
				              </td>
				              <td class="align-amounts">55,122.07</td>
		            			</td>
				            </tr>
				            <tr>            
				              <td>San Miguel Corporation</td>
				              <td>Alyssa De Guzman</td>
				              <td>INV#0000002</td>
				              <td class="text-wrap">Inspection</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				            <tr>
				              <td>San Miguel Corporation</td>
				              <td>Serbiano Rosales</td>
				              <td>INV#0000003</td>
				              <td class="text-wrap">Troubleshooting</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				            <tr>
				              <td>Del Monte Foods, Inc.</td>
				              <td>Jane Alanis Smith</td>
				              <td>INV#0000004</td>
				              <td class="text-wrap">Replacement of Parts</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				            <tr>        
				              <td>Nutri-Asia Inc</td>
				              <td>Bid Bernabe</td>
				              <td>INV#0000005</td>
				              <td class="text-wrap">Cleaning</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				            <tr>        
				              <td>P&G Philippines</td>
				              <td>Conrad Sembrandt</td>
				              <td>INV#0000006</td>
				              <td class="text-wrap">Inverter</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				          </tbody>
				          <tbody class="summary">
				            <tr class="fw-bold">        
				              <td></td>      
				              <td></td>      
				              <td></td>      
				              <td></td>
				              <td class="lbl-sch-totals ps-3">Total</td>
				              <td class="sch-totals align-amounts">750,893.01</td>
				            </tr>
				          </tbody>
				        </table>
				      </div>
						</section>

			    	<section class="mb-4">
				    	<h3 class="my-3">Schedule 2: Other Expected Inflows</h3>
				      <div id="table-scroll" class="table-scroll">
				        <table class="table schedules table-vcenter" style="width:100%">
				          <thead>
				            <tr>
				              <th>Project/Client Name</th>
				              <th>Payee</th>
				              <th>Particulars</th>
				              <th>Desc/Purpose</th>
				              <th>Approximate Due Date</th>
				              <th>Amount</th>
				            </tr>
				          </thead>
				          <tbody>
				            <tr>        
				              <td>Contigo Integrated</td>
				              <td>IAX Integration Corp.</td>
				              <td class="text-wrap">Loan Repayment</td>
				              <td>AVC Loans Due Date</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">55,122.07</td>
		            			</td>
				            </tr>
				            <tr>            
				              <td>ABC Industries</td>
				              <td>Karen Isante</td>
				              <td class="text-wrap">Investment Interests</td>
				              <td>Quarterly Interests Payout</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				            <tr>
				              <td>Asia Libraries</td>
				              <td>Summer Romulo</td>
				              <td class="text-wrap">Dividends</td>
				              <td>Annual Shares</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				          </tbody>
				          <tbody class="summary">
				            <tr class="fw-bold">             
				              <td></td>      
				              <td></td>      
				              <td></td>      
				              <td></td>
				              <td class="lbl-sch-totals ps-3">Total</td>
				              <td class="sch-totals align-amounts">239,111.49</td>
				            </tr>
				          </tbody>
				        </table>
				      </div>
				    </section>

			    	<section class="mb-4">
				    	<h3 class="mb-3">Schedule 3: Expected Outflows</h3>
				      <div id="table-scroll" class="table-scroll">
				        <table class="table schedules table-vcenter" style="width:100%">
				          <thead>
				            <tr>
				              <th>Project/Client Name</th>
				              <th>Payee</th>
				              <th>PRF#</th>
				              <th class="text-wrap">Desc/Purpose</th>
				              <th>Required Payment Date</th>
				              <th class="align-amounts">Amount</th>
				            </tr>
				          </thead>
				          <tbody>
				            <tr>        
				              <td>San Miguel Corporation</td>
				              <td>Juan Dela Cruz</td>
				              <td>PRF#0000001</td>
				              <td class="text-wrap">Marketing Expenses</td>
				              <td>
				              	<span class="date">Feb 9, 2023</span>
				              	<div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">8 Days Past Due</a></div>
				              </td>
				              <td class="align-amounts">55,122.07</td>
		            			</td>
				            </tr>
				            <tr>            
				              <td>San Miguel Corporation</td>
				              <td>Alyssa De Guzman</td>
				              <td>PRF#0000001</td>
				              <td class="text-wrap">Equipment and Maintenance Costs</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				            <tr>
				              <td>San Miguel Corporation</td>
				              <td>Serbiano Rosales</td>
				              <td>PRF#0000003</td>
				              <td class="text-wrap">Insurance Premiums</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				            <tr>
				              <td>Del Monte Foods, Inc.</td>
				              <td>Jane Alanis Smith</td>
				              <td>PRF#0000004</td>
				              <td class="text-wrap">Macbook</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				            <tr>        
				              <td>Nutri-Asia Inc</td>
				              <td>Bid Bernabe</td>
				              <td>PRF#0000005</td>
				              <td class="text-wrap">Insurance Premiums</td>
				              <td><span class="date">Feb 15, 2023</span>3</td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				            <tr>        
				              <td>P&G Philippines</td>
				              <td>Conrad Sembrandt</td>
				              <td>PRF#0000006</td>
				              <td class="text-wrap">Ethyl Alcohol Purchase</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				          </tbody>
				          <tbody class="summary">
				            <tr class="fw-bold">                  
				              <td colspan="4"></td>  
				              <td class="lbl-sch-totals ps-3">Total</td>
				              <td class="sch-totals align-amounts">960,234.00</td>
				            </tr>
				          </tbody>
				        </table>
				      </div>
				    </section>

			    	<section class="mb-4">
			    		<h3 class="mb-3">Schedule 4: Expected Budget Allocations</h3>
				      <div id="table-scroll" class="table-scroll">
				        <table class="table schedules table-vcenter" style="width:100%">
				          <thead>
				            <tr>
				            	<th>Project/Client Name</th>
				              <th>Payee</th>
				              <th>Particulars</th>
				              <th>Desc/Purpose</th>
				              <th>Approximate Date</th>
				              <th class="align-amounts">Amount</th>
				            </tr>
				          </thead>
				          <tbody>
				            <tr>        
				              <td>SolarNRG</td>
				              <td>SolarNRG</td>
				              <td>Macbook Air</td>
				              <td class="text-wrap">Workstation Upgrade for Team Leads sample for text-wrapping class</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">55,122.07</td>
		            			</td>
				            </tr>
				            <tr>            
				              <td>SolarNRG</td>
				              <td>SolarNRG</td>
				              <td>Macbook PRO</td>
				              <td class="text-wrap">Workstation Upgrade for Managers</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				            <tr>
				              <td>DeepOffice, Inc.</td>
				              <td>SolarNRG</td>
				              <td>Toyota Coaster</td>
				              <td class="text-wrap">Transportation Upgrades</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				            <tr>
				              <td>DeepOffice, Inc.</td>
				              <td>SolarNRG</td>
				              <td>New Office Lease</td>
				              <td class="text-wrap">New branch in Quezon City</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">55,122.07</td>
				            </tr>
				          </tbody>
				          <tbody class="summary">
				            <tr class="fw-bold">                        
				              <td></td>      
				              <td></td>      
				              <td></td>      
				              <td></td>
				              <td class="lbl-sch-totals ps-3">Total</td>
				              <td class="sch-totals align-amounts">1,070,455.03</td>
				            </tr>
				          </tbody>
				        </table>
				      </div>
				    </section>
				    <section class="prep-by">
				    	<div class="row">
				    		<div class="offset-9 col-3">
						    	<div class="fs-4 mb-2">Prepared By:</div>
						    	<img src="{{ asset('doi/assets/branding/doi-logo.png') }}" height="27px"/>
				    		</div>
				    	</div>
				    </section>
			    </div>
			  </div>
			</div>
			<div class="col-lg-3 no-print">
				<div class="card pb-0 mb-3 border-0">
					<div class="card-body">
						<div class="form-group mb-4">
							<label class="form-label">Select date:</label>
	          	 <div id="reportrange" class="form-control pull-left" >
		            <i class="fa fa-calendar"></i>&nbsp;
		            <span></span> <i class="fa fa-caret-down"></i>
		          </div>
	          </div>
	          <a href="#" class="btn btn-outline-info w-100 mb-2">
              <i class="ti ti-report icon"></i> Generate Report
            </a>
            <button onclick="docprint();" class="btn btn-primary w-100"><i class="ti ti-printer icon"></i> <span>Print Document</span></button>
					</div>
				</div>
			</div>
	  </div>
	</div>
@endsection

@section('vendor-scripts')
	<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
	<script type="text/javascript" src="{{ asset('doi/js/scripts/forms/date-range-picker.js') }}"></script>
@endsection

@section('page-scripts')
<script type="text/javascript">
  function docprint(){
    $("#form-printable").print({
      addGlobalStyles : true,
      stylesheet : null,
      rejectWindow : true,
      noPrintSelector : ".no-print",
      iframe : true,
      append : null,
      prepend : null,
      title: '',
    });
  }
</script>
@endsection



