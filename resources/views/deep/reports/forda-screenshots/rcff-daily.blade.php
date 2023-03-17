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

@section('header-actions')
  <div class="col-auto ms-auto">
  	<div id="rcff-report" class="btn-list">
	      <div class="input-group mb-2">
	        <span class="input-group-text">
	          <span class="subheader">Period:</span>
	        </span>
	        <select class="form-select">
            <option value="1">Daily</option>
            <option value="2">Weekly</option>
            <option value="3">Monthly</option>
            <option value="4">Quarterly</option>
            <option value="5">Yearly</option>
          </select>
	      </div>
	      <div class="input-icon">
          <span class="input-icon-addon">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="4" y="5" width="16" height="16" rx="2" /><line x1="16" y1="3" x2="16" y2="7" /><line x1="8" y1="3" x2="8" y2="7" /><line x1="4" y1="11" x2="20" y2="11" /><line x1="11" y1="15" x2="12" y2="15" /><line x1="12" y1="15" x2="12" y2="18" /></svg>
          </span>
	      	<input type="text" name="reportDate" class="form-control pull-right" value="Mar 09, 2023" />
        </div>
	      <a href="#" class="btn btn-outline-info mb-2">
	      	<i class="ti ti-report icon"></i> Generate
	    	</a>
    		<button onclick="docprint();" class="btn btn-primary"><i class="ti ti-printer icon"></i><span>Print</span></button>
  	</div>
  </div>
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
				    	<h3 class="report-title">Cash Position Report &<br /> Rolling Cash Flow Forecast (Daily)</h3>
				    	<span class="report-date-title mb-3">As of March 09 - March 15, 2023</span>
				    </div>

				    <section id="cash-pos-report" class="mt-5">
				    	<h3>1. Cash Position Report</h3>
			    		<div class="row justify-content-center">
			    			<div class="col-auto">
				    			<div class="mt-3 mb-2 text-muted"><i>All figures in PHP unless stated</i></div>

								<!----------------- !! One Entry Sample Instance Start !! --------------

									Notes: The 'one-entry' class is essential to be included in the <table> element for a one entry (one column result) instance. Kindly do not forget to include it, oki? Thanks alot and thank you very much. And I thank you. Thank you. Thanks. :D


								  <table id="tbl-cash-pos" class="tbl-rcff one-entry table-responsive table-vcenter text-nowrap w-auto">
								    <thead>
								      <tr>
								        <th></th>
								        <th>Bank Ending Balances</th>
								      </tr>
								    </thead>
								    <tbody>
								      <tr>        
								        <th>AUB USD ***5508 (Disbursing Account)</th>
								        <td>6,541,029,122.05</td>
								      </tr>
								      <tr>
								        <th>BPI PHP ***8193 (Checking Account)</th>
								        <td>930,431,009.02</td>
								      </tr>
								      <tr>            
								        <th>BDO PHP ***4404 (Savings Account)</th>
								        <td>189,990,200.00</td>
								      </tr>
								      <tr>
								        <th>BPI PHP ***9227 (Checking Account)</th>
								        <td>12,019,126.55</td>
								      </tr>
								      <tr>        
								        <th>Metrobank PHP ***1987 (Savings Account)</th>
								        <td>2,960,234.00</td>
								      </tr>
								    </tbody>

								    <tbody class="summary">
								      <tr class="grand-total">      
								        <th>Total</th>
								        <td>7,676,429,691.62</td>
								      </tr>
								    </tbody>
								  </table>

								----------------- !! One Entry Sample Instance End !! -------------->

								  <table id="tbl-cash-pos" class="tbl-rcff table-responsive table-vcenter" style="width:100%;">
								    <thead>
								      <tr>
								        <th></th>
								        <th>Mar 03</th>
								        <th>Mar 06</th>
								        <th>Mar 07</th>
								        <th>Mar 08</th>
								        <th>Mar 09</th>
								      </tr>
								    </thead>
								    <tbody>
								      <tr>        
								        <th>AUB USD ***5508 (Disbursing Account)</th>
								        <td>5,540,000,000.00</td>
								        <td>6,545,000,000.00</td>
								        <td>6,580,000,000.00</td>
								        <td>6,590,000,000.00</td>
								        <td>6,535,929,691.62</td>
								      </tr>
								      <tr>
								        <th>BPI PHP ***8193 (Checking Account)</th>
								        <td>940,000,000.00</td>
								        <td>970,000,000.00</td>
								        <td>970,000,000.00</td>
								        <td>980,000,000.00</td>
								        <td>940,000,000.00</td>
								      </tr>
								      <tr>            
								        <th>BDO PHP ***4404 (Savings Account)</th>
								        <td>191,000,000.00</td>
								        <td>195,000,000.00</td>
								        <td>199,000,000.00</td>
								        <td>200,000,000.00</td>
								        <td>186,000,000.00</td>
								      </tr>
								      <tr>
								        <th>BPI PHP ***9227 (Checking Account)</th>
								        <td>13,000,000.00</td>
								        <td>13,000,000.00</td>
								        <td>16,000,000.00</td>
								        <td>17,000,000.00</td>
								        <td>12,000,000.00</td>
								      </tr>
								      <tr>        
								        <th>Metrobank PHP ***1987 (Savings Account)</th>
								        <td>2,100,000.00</td>
								        <td>2,200,000.00</td>
								        <td>2,600,000.00</td>
								        <td>3,000,000.00</td>
								        <td>2,500,000.00</td>
								      </tr>
								    </tbody>

								    <tbody class="summary">
								      <tr class="grand-total">      
								        <th>Total</th>
											  <td>6,686,100,000.00</td>
											  <td>7,725,200,000.00</td>
											  <td>7,767,600,000.00</td>
											  <td>7,790,000,000.00</td>
											  <td>7,678,389,691.62</td>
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
								        <th>Mar 09</th>
								        <th>Mar 10</th>
								        <th>Mar 13</th>
								        <th>Mar 14</th>
								        <th>Mar 15</th>	
								    </thead>
								    <tbody>
								      <tr>        
								        <th>Cash Position/<i>Running Balance</i></th>
			              		<td>7,678,389,691.62</td>
			              		<td>7,904,489,007.09</td>
			              		<td>7,882,271,761.61</td>
			              		<td>7,787,474,528.98</td>
			              		<td>7,603,988,958.40</td>
								      </tr>
								      <tr class="sublabel pb-0">
								      	<th colspan="2" class="pb-0"><span class="small pb-0"><i>Expected Additions to Cash</i></span></td>
								      </tr>
								      <tr>            
								       	<th>Invoice Collections (Schedule 1)</th>
			              		<td>337,850,893.01</td>
			              		<td>387,444,008.01</td>
			              		<td>390,180,392.50</td>
			              		<td>391,234,110.12</td>
			              		<td>394,009,200.67</td>
								      </tr>
								      <tr>         
								       	<th>Other Inflows (Schedule 2)</th>
			              		<td>45,239,111.49</td>
			              		<td>51,009,122.50</td>
			              		<td>51,070,110.30</td>
			              		<td>57,009,233.59</td>
			              		<td>59,324,909.21</td>
								      </tr>
								      <tr class="sub-total">
								       	<th>Expected Available Cash</th>
			              		<td>8,059,519,696.12</td>
			              		<td>8,342,942,137.60</td>
			              		<td>8,323,522,264.41</td>
			              		<td>8,240,808,638.86</td>
			              		<td>8,057,323,068.28</td>
								      </tr>
								      <tr class="sublabel pb-0">
								      	<th colspan="2" class="pb-0"><span class="small pb-0"><i>Anticipated Subtractions to Cash</i></span></td>
								      </tr>
								      <tr>          
								       	<th>Disbursements (Schedule 3)</th>
			              		<td>(24,960,234.00)</td>
			              		<td>(29,780,300.00)</td>
			              		<td>(34,876,970.45)</td>
			              		<td>(45,474,002.34)</td>
			              		<td>(49,342,123.12)</td>
								      <tr>          
								       	<th>Budget Allocations (Schedule 4)</th>
			              		<td>(130,070,455.03)</td>
			              		<td>(490,450,675.99)</td>
			              		<td>(501,170,764.98)</td>
			              		<td>(591,345,678.12)</td>
			              		<td>(790,123,643.84)</td>
								      </tr>
								    </tbody>

								    <tbody class="summary">
								      <tr class="grand-total">
								        <th>
								        	Rolling Cash Flow Forecast <span class="text-green">Surplus </span>/<span class="text-pink"> (Deficit)</span>
								        </th>
								        <td><span class="text-green">7,904,489,007.09</span></td>
								        <td><span class="text-green">7,882,271,761.61</span></td>	
								        <td><span class="text-green">7,787,474,528.98</span></td>
								        <td><span class="text-green">7,603,988,958.40</span></td>
								        <td><span class="text-green">7,217,857,301.32</span></td>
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
			              	<span class="date">Feb 8, 2023</span>
			              	<div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">26 Days Past Due</a></div>
			              </td>
			              <td>200,000,000.00</td>
			            </tr>
			            <tr>            
			              <td>Customer 2</td>
			              <td>Alyssa De Guzman</td>
			              <td>INV#0000002</td>
			              <td>Inspection</td>
			              <td class="py-0">
			              	<span class="date">Feb 8, 2023</span>
			              	<div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">26 Days Past Due</a></div>
			              </td>
			              <td>50,000,000.00</td>
			            </tr>
			            <tr>
			              <td>Customer 3</td>
			              <td>Serbiano Rosales</td>
			              <td>INV#0000003</td>
			              <td>Troubleshooting</td>
			              <td class="py-0">
			              	<span class="date">Feb 15, 2023</span>
			              	<div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">21 Days Past Due</a></div>
			              </td>
			              <td>100,000,000.67</td>
			            </tr>
			            <tr>
			              <td>Customer 4</td>
			              <td>Jane Alanis Smith</td>
			              <td>INV#0000004</td>
			              <td>Replacement of Parts</td>
			              <td class="py-0">
			              	<span class="date">Feb 15, 2023</span>
			              	<div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">21 Days Past Due</a></div>
			              </td>
			              <td>30,009,200.00</td>
			            </tr>
			            <tr>        
			              <td>Customer 5</td>
			              <td>Bid Bernabe</td>
			              <td>INV#0000005</td>
			              <td>Cleaning</td>
			              <td><span class="date">Mar 09, 2023</span></td>
			              <td>10,000,000.00</td>
			            </tr>
			            <tr>        
			              <td>Customer 6</td>
			              <td>Conrad Sembrandt</td>
			              <td>INV#0000006</td>
			              <td>Inverter</td>
			              <td><span class="date">Mar 09, 2023</span></td>
			              <td>4,000,000.00</td>
			            </tr>
			      <!------------------------- !! EMPTY STATE TABLE ROW START !! ---------------------->
			            {{-- <tr>            
			              <td colspan="6" class="no-entries text-muted">No entries to show</td>
			            </tr> --}}
			      <!--------------------------- EMPTY STATE TABLE ROW END ------------------------->
			          </tbody>
			        </table>
			        <div class="row ps-1 pe-2">
			        	<div class="grand-total offset-8 col-4 d-flex">
			        		<div>Total</div>
			        		<div class="ms-auto">394,009,200.67</div>
			        	</div>
			        </div>
						</section>

			    	<section id="sched-otherInf" class="scheds">
				    	<h3 class="mb-3">Schedule 2: Expected Other Inflows</h3>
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
			              <td><span class="date">Mar 09, 2023</span></td>
			              <td>40,000,000.00</td>
	            			</td>
			            </tr>
			            <tr>            
			              <td>Customer 1</td>
			              <td>Karen Isante</td>
			              <td>Investment Interests</td>
			              <td>Quarterly Interests Payout</td>
			              <td><span class="date">Mar 09, 2023</span></td>
			              <td>15,000,000.00</td>
			            </tr>
			            <tr>
			              <td>Customer 2</td>
			              <td>Summer Romulo</td>
			              <td>Dividends Income</td>
			              <td>Annual Shares</td>
			              <td><span class="date">Mar 09, 2023</span></td>
			              <td>4,324,909.21</td>
			            </tr>
			          </tbody>
			        </table>
			        <div class="row ps-1 pe-2">
			        	<div class="grand-total offset-8 col-4 d-flex">
			        		<div>Total</div>
			        		<div class="ms-auto">59,324,909.21</div>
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
			              	<span class="date">Feb 9, 2023</span>
			              	<div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">26 Days Past Due</a></div>
			              </td>
			              <td>10,000,000.00</td>
	            			</td>
			            </tr>
			            <tr>            
			              <td>Supplier 2</td>
			              <td>Alyssa De Guzman</td>
			              <td>PRF#0000001</td>
			              <td>Equipment and Maintenance Costs</td>
			              <td><span class="date">Mar 09, 2023</span></td>
			              <td>25,000,000.00</td>
			            </tr>
			            <tr>
			              <td>Supplier 3</td>
			              <td>Serbiano Rosales</td>
			              <td>PRF#0000003</td>
			              <td>Insurance Premiums</td>
			              <td><span class="date">Mar 09, 2023</span></td>
			              <td>5,000,000.00</td>
			            </tr>
			            <tr>
			              <td>Supplier 4</td>
			              <td>Jane Alanis Smith</td>
			              <td>PRF#0000004</td>
			              <td>Macbook</td>
			              <td><span class="date">Mar 09, 2023</span></td>
			              <td>4,000,000.00</td>
			            </tr>
			            <tr>        
			              <td>Supplier 5</td>
			              <td>Bid Bernabe</td>
			              <td>PRF#0000005</td>
			              <td>Insurance Premiums</td>
			              <td><span class="date">Mar 09, 2023</span></td>
			              <td>3,000,000.00</td>
			            </tr>
			            <tr>        
			              <td>Supplier 6</td>
			              <td>Conrad Sembrandt</td>
			              <td>PRF#0000006</td>
			              <td>Ethyl Alcohol Purchase</td>
			              <td><span class="date">Mar 09, 2023</span></td>
			              <td>2,000,000.00</td>
			            </tr>
			            <tr>        
			              <td>Supplier 6</td>
			              <td>Conrad Sembrandt</td>
			              <td>PRF#0000006</td>
			              <td>Paper One Bond Paper Purchase</td>
			              <td><span class="date">Mar 09, 2023</span></td>
			              <td>342,123.12</td>
			            </tr>
			          </tbody>
			        </table>
			        <div class="row ps-1 pe-2">
			        	<div class="grand-total offset-8 col-4 d-flex">
			        		<div>Total</div>
			        		<div class="ms-auto">49,342,123.12</div>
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
			              <td><span class="date">Mar 09, 2023</span></td>
			              <td>456,789,012.00</td>
			            </tr>
			            <tr>
			              <td>Supplier 7</td>
			              <td>John Smith</td>
			              <td>Toyota Coaster</td>
			              <td>Transportation Upgrades</td>
			              <td><span class="date">Mar 09, 2023</span></td>
			              <td>209,877,842.84</td>
			            </tr>
			            <tr>
			              <td>Supplier 8</td>
			              <td>Jane Doe</td>
			              <td>New Office Lease</td>
			              <td>New branch in Quezon City</td>
			              <td><span class="date">Mar 09, 2023</span></td>
			              <td>123,456,789.00</td>
			            </tr>
			          </tbody>
			        </table>
			        <div class="row ps-1 pe-2">
			        	<div class="grand-total offset-8 col-4 d-flex">
			        		<div>Total</div>
			        		<div class="ms-auto">790,123,643.84</div>
			        	</div>
			        </div>
				    </section>
			    </div>
			  </div>
			</div>
			{{-- <div class="col-lg-3 no-print">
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
			</div> --}}
		</div>
	</div>
@endsection

@section('vendor-scripts')
	<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
@endsection

@section('page-scripts')
<script>
	$('input[name="reportDate"]').daterangepicker({
    singleDatePicker: true,
    showDropdowns: true,
    locale: { format: 'MMM D, YYYY' }
  });
</script>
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