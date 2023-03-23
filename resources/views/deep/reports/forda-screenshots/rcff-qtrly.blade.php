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
	<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/rcff-reports.css') }}">

@endsection

@section('content')
	<div id="rcff-report" class="container-fluid">
	  <div class="row mt-2 px-2">
	  	<div id="form-printable" class="col-lg-12">
			  <div class="card pb-0 mb-3">  
			    <div class="report-header">
			    	<img src="{{ asset('doi/assets/branding/doi-wave/top-cut.png') }}" alt="doi-reports-header">
			    </div>
			    <div class="card-body my-4 mx-3">
				    <div class="report-header-details mt-5">
				    	<img src="{{ asset('doi/assets/branding/solarnrg-logo.jpg') }}" height="60px"/>
				    	<h3 class="report-title">Cash Position Report &<br /> Rolling Cash Flow Forecast (Quarterly)</h3>
				    	<span class="report-date-title mb-3">As of March 23 - December 29, 2023</span>
				    </div>

				    <section id="cash-pos-report" class="mt-4">
				    	<h3>1. Cash Position Report</h3>

			    		<div class="row justify-content-center">
			    			<div class="col-auto">
				    			<div class="mt-3 mb-2 text-muted"><i>All figures in PHP unless stated</i></div>
								  <table id="tbl-cash-pos" class="tbl-rcff table-responsive table-vcenter" style="width:100%">
								    <thead>
								      <tr>
								        <th>2022</th>
								        <th>Qtr 1</th>
								        <th>Qtr 2</th>
								        <th>Qtr 3</th>
								        <th>Qtr 4</th>
								      </tr>
								    </thead>
								    <tbody>
								      <tr>        
								        <th>AUB USD ***5508 (Disbursing Account)</th>
								        <td>2,000,000,000.00</td>
								        <td>1,300,000,000.00</td>
								        <td>1,000,000,000.00</td>
								        <td>800,000,000.00</td>
								      </tr>
								      <tr>
								        <th>BPI PHP ***8193 (Checking Account)</th>
								        <td>1,600,000,000.00</td>
								        <td>1,100,000,000.002</td>
								        <td>500,000,000.00</td>
								        <td>450,000,000.00</td>
								      </tr>
								      <tr>            
								        <th>BDO PHP ***4404 (Savings Account)</th>
								        <td>1,400,000,000.00</td>
								        <td>1,000,000,000.00</td>
								        <td>200,000,000.00</td>
								        <td>314,264,911.14</td>
								      </tr>
								      <tr>
								        <th>BPI PHP ***9227 (Checking Account)</th>
								        <td>1,200,429,600.00</td>
								        <td>1,000,000,000.00</td>
								        <td>100,000,000.00</td>
								        <td>200,000,000.00</td>
								      </tr>
								      <tr>        
								        <th>Metrobank PHP ***1987 (Savings Account)</th>
								        <td>300,000,000.00</td>
								        <td>276,429,691.62</td>
								        <td>100,200,000.90</td>
								        <td>1,000,000.00</td>
								      </tr>
								    </tbody>

								    <tbody class="summary">
								      <tr class="grand-total">      
								        <th>Total</th>
								        <td>6,500,429,600.00</td>
								        <td>4,676,429,691.62</td>
								        <td>1,900,200,000.90</td>
								        <td>1,714,264,911.14</td>
								        {{-- <td>7,676,429,691.62</td> --}}
								      </tr>
								    </tbody>
								  </table>
								</div>
							</div>
				    </section>
				    <div class="pagebreak"></div>
				    <section id="rolling-cff-report" class="mt-5">
				    	<h3>2. Rolling Cash Flow Forecast Surplus/(Deficit)</h3>

			    		<div class="row justify-content-center">
			    			<div class="col-auto">
				    			<div class="mt-3 mb-2 text-muted"><i>All figures in PHP unless stated</i></div>
								  <table id="tbl-rolling-cf" class="tbl-rcff table-responsive table-vcenter">
								    <thead>
								      <tr>
								        <th></th>
								        <th>Qtr 1</th>
								        <th>Qtr 2</th>
								        <th>Qtr 3</th>
								        <th>Qtr 4</th>
								      </tr>
								    </thead>
								    <tbody>
								      <tr>        
								        <th>Cash Position/<i>Running Balance</i></th>
			              		<td>1,714,264,911.14</td>
			              		<td>(11,331.63)</td>
			              		<td>101,934,026.75</td>
			              		<td>186,402,818.44</td>
								      </tr>
								      <tr class="sublabel pb-0">
								      	<th colspan="2" class="pb-0"><span class="small pb-0"><i>Expected Additions to Cash</i></span></td>
								      </tr>
								      <tr>            
								       	<th>Invoice Collections (Schedule 1)</th>
			              		<td>500,320,750.34</td>
			              		<td>232,750,893.01</td>
			              		<td>198,100,000.00</td>
			              		<td>750,893.01</td>
								      </tr>
								      <tr>         
								       	<th>Other Inflows (Schedule 2)</th>
			              		<td>71,034,432.54</td>
			              		<td>120,825,120.50</td>
			              		<td>98,000,200.00</td>
			              		<td>239,111.49</td>
								      </tr>
								      <tr class="sub-total">
								       	<th>Expected Available Cash</th>
			              		<td>2,285,620,094.02</td>
			              		<td>353,564,681.88</td>
			              		<td>398,034,226.75</td>
			              		<td>187,392,822.94</td>
								      </tr>
								      <tr class="sublabel pb-0">
								      	<th colspan="2" class="pb-0"><span class="small pb-0"><i>Anticipated Subtractions to Cash</i></span></td>
								      </tr>
								      <tr>          
								       	<th>Disbursements (Schedule 3)</th>
			              		<td>(1,964,561,425.65)</td>
			              		<td>(250,560,200.10)</td>
			              		<td>(210,560,200.10)</td>
			              		<td>(10,685,121.45)</td>
								      </tr>
								      <tr>          
								       	<th>Budget Allocations (Schedule 4)</th>
			              		<td>(321,070,000.00)</td>
			              		<td>(1,070,455.03)</td>
			              		<td>(1,071,208.21)</td>
			              		<td>(1,073,101.00)</td>
								      </tr>
								    </tbody>

								    <tbody class="summary">
								      <tr class="grand-total">
								        <th>
								        	Rolling Cash Flow Forecast <span class="text-green">Surplus </span>/<span class="text-pink"> (Deficit)</span>
								        </th>
								        <td><span class="text-pink">(11,331.63)</span></td>
								        <td><span class="text-green">101,934,026.75</span></td>
								        <td><span class="text-green">186,402,818.44</span></td>
								        <td><span class="text-green">175,634,600.49</span></td>
								      </tr>
								    </tbody>
								  </table>
								</div>
							</div>
			    	</section>
					 	<div class="pagebreak"></div>
			    	<section id="sched-expInf" class="scheds mt-5">
			    		<div class="mb-3 text-muted"><i>All figures in PHP unless stated</i></div>
				    	<h3 class="mb-3">Schedule 1: Expected Invoice Collections</h3>
			        <table id="tbl-expInf" class="table tbl-sched table-vcenter mb-0" style="width:100%">
			          <thead>
			            <tr>
			              <th>Project/Client Name</th>
			              <th>Payee</th>
			              <th>INV#</th>
			              <th>Desc/Purpose</th>
			              <th>Collection Due Date</th>
			              <th>Amount</th>
			            </tr>
			          </thead>
			          <tbody>
			            <tr>        
			              <td>Customer 1</td>
			              <td>Juan Dela Cruz</td>
			              <td>INV#0000001</td>
			              <td>Solar Panel</td>
			              <td class="py-0">
			              	<span class="date">Feb 15, 2023</span>
			              	<div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">26 Days Past Due</a></div>
			              </td>
			              <td>75,893.01</td>
	            			</td>
			            </tr>
			            <tr>            
			              <td>Customer 2</td>
			              <td>Alyssa De Guzman</td>
			              <td>INV#0000002</td>
			              <td>Inspection</td>
			              <td class="py-0">
			              	<span class="date">Feb 15, 2023</span>
			              	<div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">26 Days Past Due</a></div>
			              </td>
			              <td>75,000.00</td>
			            </tr>
			            <tr>
			              <td>Customer 3</td>
			              <td>Serbiano Rosales</td>
			              <td>INV#0000003</td>
			              <td>Troubleshooting</td>
			              <td class="py-0">
			              	<span class="date">Feb 27, 2023</span>
			              	<div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">18 Days Past Due</a></div>
			              </td>
			              <td>250,000.00</td>
			            </tr>
			            <tr>
			              <td>Customer 4</td>
			              <td>Jane Alanis Smith</td>
			              <td>INV#0000004</td>
			              <td>Replacement of Parts</td>
			              <td class="py-0">
			              	<span class="date">Feb 27, 2023</span>
			              	<div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">18 Days Past Due</a></div>
			              </td>
			              <td>200,000.00</td>
			            </tr>
			            <tr>        
			              <td>Customer 5</td>
			              <td>Bid Bernabe</td>
			              <td>INV#0000005</td>
			              <td>Cleaning</td>
			              <td><span class="date">Mar 23, 2023</span></td>
			              <td>100,000.00</td>
			            </tr>
			            <tr>        
			              <td>Customer 6</td>
			              <td>Conrad Sembrandt</td>
			              <td>INV#0000006</td>
			              <td>Inverter</td>
			              <td><span class="date">Mar 23, 2023</span></td>
			              <td>50,000.00</td>
			            </tr>
			          </tbody>
			        </table>
			        <div class="row ps-1 pe-2">
			        	<div class="grand-total offset-8 col-4 d-flex">
			        		<div>Total</div>
			        		<div class="ms-auto">750,893.01</div>
			        	</div>
			        </div>
						</section>

			    	<section id="sched-otherInf" class="scheds">
				    	<h3 class="my-3">Schedule 2: Expected Other Inflows</h3>
			        <table id="tbl-exp-otherInf" class="table tbl-sched table-vcenter mb-0" style="width:100%">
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
			              <td>Customer 1</td>
			              <td>IAX Integration Corp.</td>
			              <td>Loans Receivables</td>
			              <td>AVC Loans Due Date</td>
			              <td><span class="date">Mar 23, 2023</span></td>
			              <td>99,111.49</td>
	            			</td>
			            </tr>
			            <tr>            
			              <td>Customer 1</td>
			              <td>Karen Isante</td>
			              <td>Investment Interests</td>
			              <td>Quarterly Interests Payout</td>
			              <td><span class="date">Jun 13, 2023</span></td>
			              <td>90,000.00</td>
			            </tr>
			            <tr>
			              <td>Customer 2</td>
			              <td>Summer Romulo</td>
			              <td>Dividends Income</td>
			              <td>Annual Shares</td>
			              <td><span class="date">Aug 18, 2023</span></td>
			              <td>50,000.00</td>
			            </tr>
			          </tbody>
			        </table>
			        <div class="row ps-1 pe-2">
			        	<div class="grand-total offset-8 col-4 d-flex">
			        		<div>Total</div>
			        		<div class="ms-auto">239,111.49</div>
			        	</div>
			        </div>
				    </section>

			    	<section id="sched-anticipatedDisb" class="scheds">
				    	<h3 class="mb-3">Schedule 3: Anticipated Disbursements</h3>
			        <table id="tbl-anticipated-disb" class="table tbl-sched table-vcenter mb-0" style="width:100%">
			          <thead>
			            <tr>
			              <th>Project/Client Name</th>
			              <th>Payee</th>
			              <th>PRF#</th>
			              <th>Desc/Purpose</th>
			              <th>Required Payment Date</th>
			              <th>Amount</th>
			            </tr>
			          </thead>
			          <tbody>
			            <tr>        
			              <td>Supplier 1</td>
			              <td>Juan Dela Cruz</td>
			              <td>PRF#0000001</td>
			              <td>Marketing Expenses</td>
			              <td class="py-0">
			              	<span class="date">Feb 15, 2023</span>
			              	<div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">26 Days Past Due</a></div>
			              </td>
			              <td>685,121.45</td>
	            			</td>
			            </tr>
			            <tr>            
			              <td>Supplier 2</td>
			              <td>Alyssa De Guzman</td>
			              <td>PRF#0000001</td>
			              <td>Equipment and Maintenance Costs</td>
			              <td><span class="date">Mar 24, 2023</span></td>
			              <td>3,000,000.00</td>
			            </tr>
			            <tr>
			              <td>Supplier 3</td>
			              <td>Serbiano Rosales</td>
			              <td>PRF#0000003</td>
			              <td>Insurance Premiums</td>
			              <td><span class="date">Mar 24, 2023</span></td>
			              <td>2,000,000.00</td>
			            </tr>
			            <tr>
			              <td>Supplier 4</td>
			              <td>Jane Alanis Smith</td>
			              <td>PRF#0000004</td>
			              <td>Macbook</td>
			              <td><span class="date">Mar 24, 2023</span></td>
			              <td>2,000,000.00</td>
			            </tr>
			            <tr>        
			              <td>Supplier 5</td>
			              <td>Bid Bernabe</td>
			              <td>PRF#0000005</td>
			              <td>Insurance Premiums</td>
			              <td><span class="date">Mar 28, 2023</span></td>
			              <td>1,000,000.00</td>
			            </tr>
			            <tr>        
			              <td>Supplier 6</td>
			              <td>Conrad Sembrandt</td>
			              <td>PRF#0000006</td>
			              <td>Ethyl Alcohol Purchase</td>
			              <td><span class="date">Mar 28, 2023</span></td>
			              <td>500,000.00</td>
			            </tr>
			            <tr>        
			              <td>Supplier 6</td>
			              <td>Conrad Sembrandt</td>
			              <td>PRF#0000006</td>
			              <td>Paper One Bond Paper Purchase</td>
			              <td><span class="date">Mar 30, 2023</span></td>
			              <td>500,000.00</td>
			            </tr>
			          </tbody>
			        </table>
			        <div class="row ps-1 pe-2">
			        	<div class="grand-total offset-8 col-4 d-flex">
			        		<div>Total</div>
			        		<div class="ms-auto">10,685,121.45</div>
			        	</div>
			        </div>
				    </section>

			    	<section id="sched-anticipatedBudgetAlloc" class="scheds">
			    		<h3 class="mb-3">Schedule 4: Anticipated Budget Allocations</h3>
			        <table id="tbl-anticipated-budgAlloc" class="table tbl-sched table-vcenter mb-0" style="width:100%">
			          <thead>
			            <tr>
			            	<th>Project/Client Name</th>
			              <th>Payee</th>
			              <th>Particulars</th>
			              <th>Desc/Purpose</th>
			              <th>Approximate Date</th>
			              <th>Amount</th>
			            </tr>
			          </thead>
			          <tbody>
			            <tr>            
			              <td>Supplier 6</td>
			              <td>Acme Industries</td>
			              <td>Macbook PRO</td>
			              <td>Workstation Upgrade for Managers</td>
			              <td><span class="date">Apr 09, 2023</span></td>
			              <td>200,000.00</td>
			            </tr>
			            <tr>
			              <td>Supplier 7</td>
			              <td>John Smith</td>
			              <td>Toyota Coaster</td>
			              <td>Transportation Upgrades</td>
			              <td><span class="date">Sep 21, 2023</span></td>
			              <td>800,000.00</td>
			            </tr>
			            <tr>
			              <td>Supplier 8</td>
			              <td>Jane Doe</td>
			              <td>New Office Lease</td>
			              <td>New branch in Quezon City</td>
			              <td><span class="date">Dec 19, 2023</span></td>
			              <td>73,101.00</td>
			            </tr>
			          </tbody>
			        </table>
			        <div class="row ps-1 pe-2">
			        	<div class="grand-total offset-8 col-4 d-flex">
			        		<div>Total</div>
			        		<div class="ms-auto">1,073,101.00</div>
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