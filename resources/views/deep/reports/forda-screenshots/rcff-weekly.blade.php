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
	<div id="rcff-report" class="container-xl">
	  <div class="row px-2">
	  	<div id="form-printable" class="col-lg-12">
			  <div class="card pb-0 mb-3">  
			    <div class="report-header">
			    	<img src="{{ asset('doi/assets/branding/doi-wave/top-cut.png') }}" alt="doi-reports-header">
			    </div>
			    <div class="card-body my-4 mx-3">
			    	{{-- <div class="d-flex">
			    		<div>
					    	<h2 class="mb-0">SolarNRG Philippines</h2>
					    	<h3 class="mt-1 mb-0">Rolling Cash Flow Forecast Daily Report</h3>
					    	<span class="fs-4 mb-3" style="color:#76839e">As of February 15, 2023</span>
					    </div>
				    	<div class="ms-auto">
				    		<img src="{{ asset('doi/assets/branding/solarnrg-logo.jpg') }}" height="60px"/>
				    	</div>
				    </div> --}}
				    <div class="report-header-details mt-5">
				    	<img src="{{ asset('doi/assets/branding/solarnrg-logo.jpg') }}" height="60px"/>
				    	<h3 class="mt-1 mb-0">Rolling Cash Flow Forecast Daily Report</h3>
				    	<span class="fs-4 mb-3" style="color:#76839e">As of February 15, 2023</span>
				    	{{-- <div class="row">
					    	<div class="col-md-4">
					    		<h2 class="mb-0">SolarNRG Philippines</h2>
						    	<h3 class="mt-1 mb-0">Rolling Cash Flow Forecast Daily Report</h3>
						    	<span class="fs-4 mb-3" style="color:#76839e">As of February 15, 2023</span>
					    	</div>
					    	<div class="col d-flex">
					    		<div class="mx-auto">
					    			<img src="{{ asset('doi/assets/branding/solarnrg-logo.jpg') }}" height="60px"/>
					    		</div>
					    	</div>
				    		<div class="col"></div>
				    	</div> --}}
				    </div>

				    <section id="cash-pos-report" class="mt-5">
				    	<h3>1. Cash Position Report</h3>

			    		<div class="row justify-content-center">
			    			<div class="col-auto">
				    			<div class="mt-3 mb-2 text-muted"><i>All figures in PHP unless stated</i></div>
									<div id="table-scroll" class="table-scroll">
									  <table id="tbl-cash-pos" class="tbl-rcff table-responsive table-vcenter text-nowrap w-auto">
									    <thead>
									      <tr>
									        <th></th>
									        <th>Feb 27</th>
									        <th>Feb 28</th>
									        <th>Mar 01</th>
									        <th>Mar 02</th>
									        <th>Mar 03</th>
									      </tr>
									    </thead>
									    <tbody>
									      <tr>        
									        <th>AUB USD ***5508 (Disbursing Account)</th>
									        <td>6,541,029,122.05</td>
									        <td>6,541,029,122.05</td>
									        <td>6,541,029,122.05</td>
									        <td>6,541,029,122.05</td>
									        <td>6,541,029,122.05</td>
									      </tr>
									      <tr>
									        <th>BPI PHP ***8193 (Checking Account)</th>
									        <td>930,431,009.02</td>
									        <td>930,431,009.02</td>
									        <td>930,431,009.02</td>
									        <td>930,431,009.02</td>
									        <td>930,431,009.02</td>
									      </tr>
									      <tr>            
									        <th>BDO PHP ***4404 (Savings Account)</th>
									        <td>189,990,200.00</td>
									        <td>189,990,200.00</td>
									        <td>189,990,200.00</td>
									        <td>189,990,200.00</td>
									        <td>189,990,200.00</td>
									      </tr>
									      <tr>
									        <th>BPI PHP ***9227 (Checking Account)</th>
									        <td>12,019,126.55</td>
									        <td>12,019,126.55</td>
									        <td>12,019,126.55</td>
									        <td>12,019,126.55</td>
									        <td>12,019,126.55</td>
									      </tr>
									      <tr>        
									        <th>Metrobank PHP ***1987 (Savings Account)</th>
									        <td>2,960,234.00</td>
									        <td>2,960,234.00</td>
									        <td>2,960,234.00</td>
									        <td>2,960,234.00</td>
									        <td>2,960,234.00</td>
									      </tr>
									    </tbody>

									    <tbody class="summary">
									      <tr class="grand-total">      
									        <th>Total</th>
									        <td>7,676,429,691.62</td>
									        <td>7,676,429,691.62</td>
									        <td>7,676,429,691.62</td>
									        <td>7,676,429,691.62</td>
									        <td>7,676,429,691.62</td>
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
									  <table id="tbl-rolling-cf" class="tbl-rcff table-responsive table-vcenter text-nowrap w-auto">
									    <thead>
									      <tr>
									        <th></th>
									        <th>Feb 27</th>
									        <th>Feb 28</th>
									        <th>Mar 01</th>
									        <th>Mar 02</th>
									        <th>Mar 03</th>{{-- 
									        <th>Mar 04</th>
									        <th>Mar 05</th>
									        <th>Mar 06</th> --}}
									      </tr>
									    </thead>
									    <tbody>
									      <tr>        
									        <th>Cash Position</th>
				              		<td>7,676,429,691.62</td>
				              		<td>7,676,429,691.62</td>
				              		<td>7,676,429,691.62</td>
				              		<td>7,676,429,691.62</td>
				              		<td>7,676,429,691.62</td>{{-- 
				              		<td>7,676,429,691.62</td>
				              		<td>7,676,429,691.62</td>
				              		<td>7,676,429,691.62</td> --}}
									      </tr>
									      <tr class="sublabel pb-0">
									      	<th colspan="2" class="pb-0"><span class="small pb-0"><i>Expected Additions to Cash</i></span></td>
									      </tr>
									      <tr>            
									       	<th>Invoice Collections (Schedule 1)</th>
				              		<td>337,850,893.01</td>
				              		<td>337,850,893.01</td>
				              		<td>337,850,893.01</td>
				              		<td>337,850,893.01</td>
				              		<td>337,850,893.01</td>{{-- 
				              		<td>337,850,893.01</td>
				              		<td>337,850,893.01</td>
				              		<td>337,850,893.01</td> --}}
									      </tr>
									      <tr>         
									       	<th>Other Inflows (Schedule 2)</th>
				              		<td>45,239,111.49</td>
				              		<td>45,239,111.49</td>
				              		<td>45,239,111.49</td>
				              		<td>45,239,111.49</td>
				              		<td>45,239,111.49</td>
									      </tr>
									      <tr class="sub-total">
									       	<th>Expected Available Cash</th>
				              		<td>8,059,519,696.12</td>
				              		<td>8,059,519,696.12</td>
				              		<td>8,059,519,696.12</td>
				              		<td>8,059,519,696.12</td>
				              		<td>8,059,519,696.12</td>
									      </tr>
									      <tr class="sublabel pb-0">
									      	<th colspan="2" class="pb-0"><span class="small pb-0"><i>Anticipated Subtractions to Cash</i></span></td>
									      </tr>
									      <tr>          
									       	<th>Disbursements (Schedule 3)</th>
				              		<td>(24,960,234.00)</td>
				              		<td>(24,960,234.00)</td>
				              		<td>(24,960,234.00)</td>
				              		<td>(24,960,234.00)</td>
				              		<td>(24,960,234.00)</td>
									      </tr>
									      <tr>          
									       	<th>Budget Allocations (Schedule 4)</th>
				              		<td>(130,070,455.03)</td>
				              		<td>(130,070,455.03)</td>
				              		<td>(130,070,455.03)</td>
				              		<td>(130,070,455.03)</td>
				              		<td>(130,070,455.03)</td>
									      </tr>
									    </tbody>

									    <tbody class="summary">
									      <tr class="grand-total">
									        <th>
									        	Rolling Cash Flow Forecast <span class="text-green fw-bold">Surplus </span>/<span class="text-pink"> (Deficit)</span>
									        </th>
									        <td><span class="text-green">7,904,489,007.09</span></td>
									        <td><span class="text-green">7,904,489,007.09</span></td>
									        <td><span class="text-green">7,904,489,007.09</span></td>
									        <td><span class="text-green">7,904,489,007.09</span></td>
									        <td><span class="text-green">7,904,489,007.09</span></td>
									      </tr>
									    </tbody>
									  </table>

									  {{-- <table id="tbl-rcf-weekly" class="tbl-finance table table-responsive table-vcenter table-bordered">
									    <thead>
									      <tr>
									        <th></th>
									        <th class="text-center">Feb 20</th>
									        <th class="text-center">Feb 21</th>
									        <th class="text-center">Feb 22</th>
									        <th class="text-center">Feb 23</th>
									        <th class="text-center">Feb 24</th>
									        <th class="text-center">Feb 25</th>
									        <th class="text-center">Feb 26</th>
									      </tr>
									    </thead>
									    <tbody>
									      <tr>        
									        <th class="vheader-label">Cash Position/<i>(Running Balance)</i></th>
				              		<td data-column="rcf-totals">7,676,429,691.62</td>
				              		<td data-column="rcf-totals"><i>7,904,489,007.09</i></td>
				              		<td data-column="rcf-totals">7,882,271,761.61</td>
				              		<td data-column="rcf-totals">7,787,474,528.98</td>
				              		<td data-column="rcf-totals">7,603,988,958.40</td>
				              		<td data-column="rcf-totals">7,217,857,301.32</td>
				              		<td data-column="rcf-totals">6,356,568,072.40</td>
									      </tr>
									      <tr>            
									       	<th class="vheader-label">Expected Inflows (Schedule 1)</th>
				              		<td data-column="rcf-totals">337,850,893.01</td>
				              		<td data-column="rcf-totals">387,444,008.01</td>
				              		<td data-column="rcf-totals">390,180,392.50</td>
				              		<td data-column="rcf-totals">391,234,110.12</td>
				              		<td data-column="rcf-totals">394,009,200.67</td>
				              		<td data-column="rcf-totals">394,801,677.90</td>
				              		<td data-column="rcf-totals">394,920,030.44</td>
									      </tr>
									      <tr>         
									       	<th class="vheader-label">Other Expected Inflows (Schedule 2)</th>
				              		<td data-column="rcf-totals">45,239,111.49</td>
				              		<td data-column="rcf-totals">51,009,122.50</td>
				              		<td data-column="rcf-totals">51,070,110.30</td>
				              		<td data-column="rcf-totals">57,009,233.59</td>
				              		<td data-column="rcf-totals">59,324,909.21</td>
				              		<td data-column="rcf-totals">61,221,890.21</td>
				              		<td data-column="rcf-totals">67,156,862.35</td>
									      </tr>
									      <tr id="expected-cash">         
									       	<th class="vheader-label fw-bold">Expected Available Cash</th>
				              		<td data-column="rcf-totals" class="fw-bold">8,059,519,696.12</td>
				              		<td data-column="rcf-totals" class="fw-bold">8,342,942,137.60</td>
				              		<td data-column="rcf-totals" class="fw-bold">8,323,522,264.41</td>
				              		<td data-column="rcf-totals" class="fw-bold">8,240,808,638.86</td>
				              		<td data-column="rcf-totals" class="fw-bold">8,057,323,068.28</td>
				              		<td data-column="rcf-totals" class="fw-bold">7,673,880,869.43</td>
				              		<td data-column="rcf-totals" class="fw-bold">6,818,644,965.15</td>
									      </tr>
									      <tr>          
									       	<th class="vheader-label">Anticipated Disbursements (Schedule 3)</th>
				              		<td data-column="rcf-totals">(24,960,234.00)</td>
				              		<td data-column="rcf-totals">(29,780,300.00)</td>
				              		<td data-column="rcf-totals">(34,876,970.45)</td>
				              		<td data-column="rcf-totals">(45,474,002.34)</td>
				              		<td data-column="rcf-totals">(49,342,123.12)</td>
				              		<td data-column="rcf-totals">(83,242,342.00)</td>
				              		<td data-column="rcf-totals">(85,404,235.55)</td>
									      </tr>
									      <tr>          
									       	<th class="vheader-label">Budget Allocations (Schedule 4)</th>
				              		<td data-column="rcf-totals">(130,070,455.03)</td>
				              		<td data-column="rcf-totals">(490,450,675.99)</td>
				              		<td data-column="rcf-totals">(501,170,764.98)</td>
				              		<td data-column="rcf-totals">(591,345,678.12)</td>
				              		<td data-column="rcf-totals">(790,123,643.84)</td>
				              		<td data-column="rcf-totals">(1,234,070,455.03)</td>
				              		<td data-column="rcf-totals">(1,010,124,563.03)</td>
									      </tr>
									    </tbody>

									    <tbody class="summary">
									      <tr>        
									        <th id="rolling-cash fw-bold" class="vheader-label fw-bold pe-4">Rolling Cash Flow Forecast <span class="text-green fw-bold">Surplus </span>/<span class="text-pink fw-bold"> (Deficit)</span></th>
									        <td data-column="rcf-totals"><span class="text-green fw-bold">7,904,489,007.09</span></td>
									        <td data-column="rcf-totals"><span class="text-green fw-bold">7,882,271,761.61</span></td>	
									        <td data-column="rcf-totals"><span class="text-green fw-bold">7,787,474,528.98</span></td>
									        <td data-column="rcf-totals"><span class="text-green fw-bold">7,603,988,958.40</span></td>
									        <td data-column="rcf-totals"><span class="text-green fw-bold">7,217,857,301.32</span></td>
									        <td data-column="rcf-totals"><span class="text-green fw-bold">6,356,568,072.40</span></td>
									        <td data-column="rcf-totals"><span class="text-green fw-bold">5,723,116,166.57</span></td>
									      </tr>
									    </tbody>
									  </table>

									  <table id="tbl-rcf-monthly" class="tbl-finance table table-responsive table-vcenter table-bordered w-100">
									    <thead class="w-auto">
									      <tr>
									        <th></th>
									        <th class="text-center">Jan</th>
									        <th class="text-center">Feb</th>
									        <th class="text-center">Mar</th>
									      </tr>
									    </thead>
									    <tbody>
									      <tr>        
									        <th class="vheader-label">Cash Position</th>
				              		<td data-column="rcf-totals">3,032,453,643.34</td>
				              		<td data-column="rcf-totals">2,408,047,287.54</td>
				              		<td data-column="rcf-totals">1,714,264,911.14</td>
									      </tr>
									      <tr>            
									       	<th class="vheader-label">Expected Inflows (Schedule 1)</th>
				              		<td data-column="rcf-totals">401,122,094.35</td>
				              		<td data-column="rcf-totals">394,920,030.44</td>
				              		<td data-column="rcf-totals">500,320,750.34</td>
									      </tr>
									      <tr>         
									       	<th class="vheader-label">Other Expected Inflows (Schedule 2)</th>
				              		<td data-column="rcf-totals">70,000,348.43</td>
				              		<td data-column="rcf-totals">67,156,862.35</td>
				              		<td data-column="rcf-totals">71,034,432.54</td>
									      </tr>
									      <tr id="expected-cash">         
									       	<th class="vheader-label fw-bold">Expected Available Cash</th>
				              		<td data-column="rcf-totals" class="fw-bold">3,503,576,086.12</td>
				              		<td data-column="rcf-totals" class="fw-bold">2,870,124,180.33</td>
				              		<td data-column="rcf-totals" class="fw-bold">2,285,620,094.02</td>
									      </tr>
									      <tr>          
									       	<th class="vheader-label">Anticipated Disbursements (Schedule 3)</th>
				              		<td data-column="rcf-totals">(85,404,235.55)</td>
				              		<td data-column="rcf-totals">(85,404,235.55)</td>
				              		<td data-column="rcf-totals">(1,964,561,425.65)</td>
									      </tr>
									      <tr>          
									       	<th class="vheader-label">Budget Allocations (Schedule 4)</th>
				              		<td data-column="rcf-totals">(1,010,124,563.03)</td>
				              		<td data-column="rcf-totals">(1,070,455,033.64</td>
				              		<td data-column="rcf-totals">(321,070,000.00)</td>
									      </tr>
									    </tbody>

									    <tbody class="summary">
									      <tr>        
									        <th id="rolling-cash fw-bold" class="vheader-label fw-bold pe-4">Rolling Cash Flow Forecast <span class="text-green fw-bold">Surplus </span>/<span class="text-pink fw-bold"> (Deficit)</span></th>
									        <td data-column="rcf-totals"><span class="text-green fw-bold">2,408,047,287.54</span></td>
									        <td data-column="rcf-totals"><span class="text-green fw-bold">1,714,264,911.14</span></td>
									        <td data-column="rcf-totals"><span class="text-pink fw-bold">(11,331.63)</span></td>
									      </tr>
									    </tbody>
									  </table>

									  <table id="tbl-rcf-qtrly" class="tbl-finance table table-responsive table-vcenter table-bordered w-100">
									    <thead class="w-auto">
									      <tr>
									        <th></th>
									        <th class="text-center">Qtr 1</th>
									        <th class="text-center">Qtr 2</th>
									        <th class="text-center">Qtr 3</th>
									        <th class="text-center">Qtr 4</th>
									      </tr>
									    </thead>
									    <tbody>
									      <tr>        
									        <th class="vheader-label">Cash Position</th>
				              		<td data-column="rcf-totals">1,714,264,911.14</td>
				              		<td data-column="rcf-totals">(11,331.63)</td>
				              		<td data-column="rcf-totals">101,934,026.75</td>
				              		<td data-column="rcf-totals">(3,998,306,077.76)</td>
									      </tr>
									      <tr>            
									       	<th class="vheader-label">Expected Inflows (Schedule 1)</th>
				              		<td data-column="rcf-totals">500,320,750.34</td>
				              		<td data-column="rcf-totals">232,750,893.01</td>
				              		<td data-column="rcf-totals">950,893.01</td>
				              		<td data-column="rcf-totals">750,893.01</td>
									      </tr>
									      <tr>         
									       	<th class="vheader-label">Other Expected Inflows (Schedule 2)</th>
				              		<td data-column="rcf-totals">71,034,432.54</td>
				              		<td data-column="rcf-totals">120,825,120.50</td>
				              		<td data-column="rcf-totals">500,212.80</td>
				              		<td data-column="rcf-totals">239,111.49</td>
									      </tr>
									      <tr id="expected-cash">         
									       	<th class="vheader-label fw-bold">Expected Available Cash</th>
				              		<td data-column="rcf-totals" class="fw-bold">2,285,620,094.02</td>
				              		<td data-column="rcf-totals" class="fw-bold">353,564,681.88</td>
				              		<td data-column="rcf-totals" class="fw-bold">(1,996,614,867.44)</td>
				              		<td data-column="rcf-totals" class="fw-bold">(3,997,316,073.26)</td>
									      </tr>
									      <tr>          
									       	<th class="vheader-label">Anticipated Disbursements (Schedule 3)</th>
				              		<td data-column="rcf-totals">(1,964,561,425.65)</td>
				              		<td data-column="rcf-totals">(250,560,200.10)</td>
				              		<td data-column="rcf-totals">(2,000,620,002.11)</td>
				              		<td data-column="rcf-totals">(2,000,685,121.45)</td>
									      </tr>
									      <tr>          
									       	<th class="vheader-label">Budget Allocations (Schedule 4)</th>
				              		<td data-column="rcf-totals">(321,070,000.00)</td>
				              		<td data-column="rcf-totals">(1,070,455.03)</td>
				              		<td data-column="rcf-totals">(1,071,208.21)</td>
				              		<td data-column="rcf-totals">(1,073,101.00)</td>
									      </tr>
									    </tbody>

									    <tbody class="summary">
									      <tr>        
									        <th id="rolling-cash fw-bold" class="vheader-label fw-bold pe-4">Rolling Cash Flow Forecast <span class="text-green fw-bold">Surplus </span>/<span class="text-pink fw-bold"> (Deficit)</span></th>
									        <td data-column="rcf-totals"><span class="text-pink fw-bold">(11,331.63)</span></td>
									        <td data-column="rcf-totals"><span class="text-green fw-bold">101,934,026.75</span></td>
									        <td data-column="rcf-totals"><span class="text-green fw-bold">3,934,026.75</span></td>
									        <td data-column="rcf-totals"><span class="text-pink fw-bold">(1,995,557,850.81)</span></td>
									      </tr>
									    </tbody>
									  </table>

									  <table id="tbl-rcf-yearly" class="tbl-finance table table-responsive table-vcenter table-bordered w-100">
									    <thead class="w-auto">
									      <tr>
									        <th></th>
									        <th class="text-center">2022</th>
									        <th class="text-center">2023</th>
									        <th class="text-center">2024</th>
									        <th class="text-center">2025</th>
									        <th class="text-center">2026</th>
									      </tr>
									    </thead>
									    <tbody>
									      <tr>        
									        <th class="vheader-label">Cash Position</th>
				              		<td data-column="rcf-totals">(7,999,246,862.94)</td>
				              		<td data-column="rcf-totals">(3,998,306,077.76)</td>
				              		<td data-column="rcf-totals">(1,995,557,850.81)</td>
				              		<td data-column="rcf-totals">(3,706,940,197.89)</td>
				              		<td data-column="rcf-totals">(3,704,175,300.13)</td>
									      </tr>
									      <tr>            
									       	<th class="vheader-label">Expected Inflows (Schedule 1)</th>
				              		<td data-column="rcf-totals">650,900.99</td>
				              		<td data-column="rcf-totals">750,893.01</td>
				              		<td data-column="rcf-totals">2,830,404.04</td>
				              		<td data-column="rcf-totals">234,007.03</td>
				              		<td data-column="rcf-totals">0</td>
									      </tr>
									      <tr>         
									       	<th class="vheader-label">Other Expected Inflows (Schedule 2)</th>
				              		<td data-column="rcf-totals">500,303.88</td>
				              		<td data-column="rcf-totals">239,111.49</td>
				              		<td data-column="rcf-totals">30,900,155.90</td>
				              		<td data-column="rcf-totals">500,201.70</td>
				              		<td data-column="rcf-totals">0</td>
									      </tr>
									      <tr id="expected-cash">         
									       	<th class="vheader-label fw-bold">Expected Available Cash</th>
				              		<td data-column="rcf-totals" class="fw-bold">2,019,126.55</td>
				              		<td data-column="rcf-totals" class="fw-bold">(3,997,316,073.26)</td>
				              		<td data-column="rcf-totals" class="fw-bold">(1,961,827,290.87)</td>
				              		<td data-column="rcf-totals" class="fw-bold">(3,706,205,989.16)</td>
				              		<td data-column="rcf-totals" class="fw-bold">(3,704,175,300.13)</td>
									      </tr>
									      <tr>          
									       	<th class="vheader-label">Anticipated Disbursements (Schedule 3)</th>
				              		<td data-column="rcf-totals">(4,000,033,990.00)</td>
				              		<td data-column="rcf-totals">(2,000,685,121.45)</td>
				              		<td data-column="rcf-totals">(1,744,112,002.00)</td>
				              		<td data-column="rcf-totals">(960,234.00)</td>
				              		<td data-column="rcf-totals">(2,343,903.44)</td>
									      </tr>
									      <tr>          
									       	<th class="vheader-label">Budget Allocations (Schedule 4)</th>
				              		<td data-column="rcf-totals">(2,058,000.05)</td>
				              		<td data-column="rcf-totals">(1,073,101.00)</td>
				              		<td data-column="rcf-totals">(1,000,905.02)</td>
				              		<td data-column="rcf-totals">(1,070,455.03)</td>
				              		<td data-column="rcf-totals">(4,009,234.234)</td>
									      </tr>
									    </tbody>

									    <tbody class="summary">
									      <tr>        
									        <th id="rolling-cash fw-bold" class="vheader-label fw-bold pe-4">Rolling Cash Flow Forecast <span class="text-green fw-bold">Surplus </span>/<span class="text-pink fw-bold"> (Deficit)</span></th>
									        <td data-column="rcf-totals"><span class="text-pink fw-bold">(3,998,306,077.76)</span></td>
									        <td data-column="rcf-totals"><span class="text-pink fw-bold">(1,995,557,850.81)</span></td>
									        <td data-column="rcf-totals"><span class="text-pink fw-bold">(3,706,940,197.89)</span></td>
									        <td data-column="rcf-totals"><span class="text-pink fw-bold">(3,704,175,300.13)</span></td>
									        <td data-column="rcf-totals"><span class="text-pink fw-bold">(3,710,528,437.80)</span></td>
									      </tr>
									    </tbody>
									  </table> --}}
									</div>
								</div>
							</div>
			    	</section>

			    	
				    {{-- <div class="report-footer">
				    	<img src="{{ asset('doi/assets/branding/doi-wave/bottom-compressed.png') }}" alt="doi-reports-footer">
				    </div> --}}
			    </div>
			  </div>
			  <div class="pagebreak"></div>
			  <div class="card pb-0 mb-3">  
			    <div class="card-body my-4 mx-3">
			    	<div class="mb-3 text-muted"><i>All figures in PHP unless stated</i></div>
			    	<section class="mb-4">
				    	<h3 class="mb-3">Schedule 1: Expected Inflows</h3>
				      <div id="table-scroll" class="table-scroll">
				        <table class="table tbl-sched table-vcenter" style="width:100%">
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
				              <td class="text-wrap">Solar Panel</td>
				              <td class="py-1">
				              	<span class="date">Feb 8, 2023</span>
				              	<div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">7 Days Past Due</a></div>
				              </td>
				              <td class="align-amounts">159,900,122.07</td>
		            			</td>
				            </tr>
				            <tr>            
				              <td>Customer 2</td>
				              <td>Alyssa De Guzman</td>
				              <td>INV#0000002</td>
				              <td class="text-wrap">Inspection</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">34,55,122.07</td>
				            </tr>
				            <tr>
				              <td>Customer 3</td>
				              <td>Serbiano Rosales</td>
				              <td>INV#0000003</td>
				              <td class="text-wrap">Troubleshooting</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">122,055,094.21</td>
				            </tr>
				            <tr>
				              <td>Customer 4</td>
				              <td>Jane Alanis Smith</td>
				              <td>INV#0000004</td>
				              <td class="text-wrap">Replacement of Parts</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">131,000,001.12</td>
				            </tr>
				            <tr>        
				              <td>Customer 5</td>
				              <td>Bid Bernabe</td>
				              <td>INV#0000005</td>
				              <td class="text-wrap">Cleaning</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">58,233,324.03</td>
				            </tr>
				            <tr>        
				              <td>Customer 6</td>
				              <td>Conrad Sembrandt</td>
				              <td>INV#0000006</td>
				              <td class="text-wrap">Inverter</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">23,255,122.07</td>
				            </tr>
				          </tbody>
				          <tbody class="summary">
				            <tr class="grand-total">        
				              <td colspan="4"></td>  
				              <td>Total</td>
				              <td>337,850,893.01</td>
				            </tr>
				          </tbody>
				        </table>
				      </div>
						</section>

			    	<section class="mb-4">
				    	<h3 class="my-3">Schedule 2: Other Expected Inflows</h3>
				      <div id="table-scroll" class="table-scroll">
				        <table class="table tbl-sched table-vcenter" style="width:100%">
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
				              <td class="text-wrap">Loans Receivables</td>
				              <td>AVC Loans Due Date</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">15,001,213.00</td>
		            			</td>
				            </tr>
				            <tr>            
				              <td>Customer 1</td>
				              <td>Karen Isante</td>
				              <td class="text-wrap">Investment Interests</td>
				              <td>Quarterly Interests Payout</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">25,155,122.07</td>
				            </tr>
				            <tr>
				              <td>Customer 2</td>
				              <td>Summer Romulo</td>
				              <td class="text-wrap">Dividends Income</td>
				              <td>Annual Shares</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">5,021,253.12</td>
				            </tr>
				          </tbody>
				          <tbody class="summary">
				          	<tr class="grand-total">        
				              <td colspan="4"></td>  
				              <td>Total</td>
				              <td>45,239,111.49</td>
				            </tr>
				          </tbody>
				        </table>
				      </div>
				    </section>

			    	<section class="mb-4">
				    	<h3 class="mb-3">Schedule 3: Expected Outflows</h3>
				      <div id="table-scroll" class="table-scroll">
				        <table class="table tbl-sched table-vcenter" style="width:100%">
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
				              <td>Supplier 1</td>
				              <td>Juan Dela Cruz</td>
				              <td>PRF#0000001</td>
				              <td class="text-wrap">Marketing Expenses</td>
				              <td>
				              	<span class="date">Feb 9, 2023</span>
				              	<div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">8 Days Past Due</a></div>
				              </td>
				              <td class="align-amounts">7,234,076.00</td>
		            			</td>
				            </tr>
				            <tr>            
				              <td>Supplier 2</td>
				              <td>Alyssa De Guzman</td>
				              <td>PRF#0000001</td>
				              <td class="text-wrap">Equipment and Maintenance Costs</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">5,234,092.90</td>
				            </tr>
				            <tr>
				              <td>Supplier 3</td>
				              <td>Serbiano Rosales</td>
				              <td>PRF#0000003</td>
				              <td class="text-wrap">Insurance Premiums</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">4,034,989.54</td>
				            </tr>
				            <tr>
				              <td>Supplier 4</td>
				              <td>Jane Alanis Smith</td>
				              <td>PRF#0000004</td>
				              <td class="text-wrap">Macbook</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">4,003,900.23</td>
				            </tr>
				            <tr>        
				              <td>Supplier 5</td>
				              <td>Bid Bernabe</td>
				              <td>PRF#0000005</td>
				              <td class="text-wrap">Insurance Premiums</td>
				              <td><span class="date">Feb 15, 2023</span>3</td>
				              <td class="align-amounts">2,983,234.88</td>
				            </tr>
				            <tr>        
				              <td>Supplier 6</td>
				              <td>Conrad Sembrandt</td>
				              <td>PRF#0000006</td>
				              <td class="text-wrap">Ethyl Alcohol Purchase</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">603,970.23</td>
				            </tr>
				          </tbody>
				          <tbody class="summary">
				          	<tr class="grand-total">        
				              <td colspan="4"></td>  
				              <td>Total</td>
				              <td>24,960,234.00</td>
				            </tr>
				          </tbody>
				        </table>
				      </div>
				    </section>

			    	<section class="mb-4">
			    		<h3 class="mb-3">Schedule 4: Expected Budget Allocations</h3>
				      <div id="table-scroll" class="table-scroll">
				        <table class="table tbl-sched table-vcenter" style="width:100%">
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
				              <td>Supplier 6</td>
				              <td>Acme Industries</td>
				              <td>Macbook PRO</td>
				              <td class="text-wrap">Workstation Upgrade for Managers</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">45,234,122.15</td>
				            </tr>
				            <tr>
				              <td>Supplier 7</td>
				              <td>John Smith</td>
				              <td>Toyota Coaster</td>
				              <td class="text-wrap">Transportation Upgrades</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">55,760,134.17</td>
				            </tr>
				            <tr>
				              <td>Supplier 8</td>
				              <td>Jane Doe</td>
				              <td>New Office Lease</td>
				              <td class="text-wrap">New branch in Quezon City</td>
				              <td><span class="date">Feb 15, 2023</span></td>
				              <td class="align-amounts">30,126,525,123.04</td>
				            </tr>
				          </tbody>
				          <tbody class="summary">
				          	<tr class="grand-total">        
				              <td colspan="4"></td>  
				              <td>Total</td>
				              <td>130,070,455.03</td>
				            </tr>
				          </tbody>
				        </table>
				      </div>
				    </section>
			    </div>
			    <div id="report-footer">
			    	<img src="{{ asset('doi/assets/branding/doi-wave/bottom-compressed.png') }}" alt="doi-reports-footer">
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