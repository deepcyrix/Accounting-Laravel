@extends('_layouts.'.userside())

@section('title', $title)

@section('vendor-styles')
	<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
	<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
@endsection

@section('page-styles')
	<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/tabs.css') }}">
	<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
	<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/rcff-reports.css') }}">
  @include('reports.aging-report.ar-layout')
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
  	<form>
  		<div id="rcff-report" class="btn-list">
	      <div class="input-group mb-2">
	        <span class="input-group-text">
	          <span class="subheader">Period:</span>
	        </span>
	        <select id="select-period" name="rcf_type" class="form-select">
	        	@php
					    $options = [
					        ['value' => '', 'label' => 'Daily'],
					        ['value' => 'weekly', 'label' => 'Weekly'],
					        ['value' => 'monthly', 'label' => 'Monthly'],
					        ['value' => 'quarterly', 'label' => 'Quarterly'],
					        ['value' => 'yearly', 'label' => 'Yearly'],
					    ];
						@endphp
						@foreach ($options as $option)
					    <option value="{{ $option['value'] }}" {{ request()->rcf_type == $option['value'] ? 'selected' : '' }}>
					      {{ $option['label'] }}
					    </option>
						@endforeach
          </select>
	      </div>
	      <div class="input-icon">
          <span class="input-icon-addon">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="4" y="5" width="16" height="16" rx="2" /><line x1="16" y1="3" x2="16" y2="7" /><line x1="8" y1="3" x2="8" y2="7" /><line x1="4" y1="11" x2="20" y2="11" /><line x1="11" y1="15" x2="12" y2="15" /><line x1="12" y1="15" x2="12" y2="18" /></svg>
          </span>
	      	<input id="report-date" type="text" name="reportDate" class="form-control pull-right" value="{{ request()->reportDate?? date('M d, Y') }}" />
        </div>
	      <button type="submit" id="generate-btn" class="btn btn-outline-info mb-2">
	      	<i class="ti ti-report icon"></i> Generate
	    	</button>
        <button type="button" id="doc-printer-view-btn" class="btn btn-primary"><i class="ti ti-printer icon"></i><span>Print View</span></button>
    		<button id="doc-printer-btn" class="btn btn-primary d-none"><i class="ti ti-printer icon"></i><span>Print</span></button>
  		</div>
  	</form>
  </div>
@endsection

@section('content')
	<div id="rcff-reportt" class="container-fluid d-none">
	  <div class="row mt-2 px-2">
	  	<div id="form-printable" class="col-lg-12">
			  <div class="card pb-0 mb-3">
			    <div class="report-header">
			    	<img src="{{ asset('doi/assets/branding/doi-wave/top-cut.png') }}" alt="doi-reports-header">
			    </div>
			    <div class="card-body my-4 mx-3">

				    <div class="report-header-details mt-5">
				    	<img class="print-logo" id="client_logo" src="{{ getSftpFile($organization->logo) }}" height="60px" />
				    	<h3 class="report-title">Cash Position Report &<br /> Rolling Cash Flow Forecast ({{ request()->rcf_type? ucfirst(request()->rcf_type):'Daily' }})</h3>
				    	<span class="report-date-title mb-3">
							As of {{ request()->rcf_type ? date('M d, Y', strtotime(reset($rangeBefore))) : date('M d, Y', strtotime(end($rangeBefore))) }} -
							{{ request()->reportDate ? date('M d, Y', strtotime(request()->reportDate)) : date('M d, Y') }}
						</span>
				    </div>

				    <section id="cash-pos-report" class="mt-4">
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
								        {{-- @foreach($bankBalances->pluck('date')->unique() as $date) --}}
										@php sort($rangeBefore) @endphp
										@foreach($rangeBefore as $date)
           								<th>{{ aesDate($date, request()->rcf_type) }}</th>
           							@endforeach
								      </tr>
								    </thead>
								    <tbody>
								    	@foreach($bankBalances->pluck('bank_account_id')->unique() as $bb)
								    	@php
									    	$ba = App\Models\Banking\BankAccount::find($bb);
									    @endphp
                      @if(!$ba)
                        @continue
                      @endif
										<tr>
											<th>{{ $ba->bank_filter }}</th>
											{{-- @foreach($bankBalances->pluck('date')->unique() as $date) --}}
											@foreach($rangeBefore as $date)
												{{-- <td class="text-end">
													{{ decimy($bankBalances->where('bank_account_id', $ba->id)->where('date','>=', $date)->first()? $bankBalances->where('bank_account_id', $ba->id)->where('date','<', $date)->first()->balance : 0) }}
												</td> --}}
												<td class="text-end">

												{{-- other currency start
												!!! Note: this will only show on USD Bank Accounts. Arigathanks!!! --}}
													{{-- <div class="text-muted fs-5">$1,723.32</div> --}}
												{{-- other currency end --}}
													{{ decimy($ba->balances()->where('date','<=', $date)->where('status','confirmed')->latest('date')->first()? $ba->balances()->where('date','<=', $date)->where('status','confirmed')->latest('date')->first()->balance : 0) }}
												</td>
												{{-- <td class="text-end"{{ decimy($lastEntryBalance ? $lastEntryBalance->balance : 0) }}></td> --}}
											@endforeach
										</tr>
							        @endforeach
								    </tbody>

								    <tbody class="summary">
								      <tr class="grand-total">
								        <th>Total</th>
								        {{-- @foreach($bankBalances->pluck('date')->unique() as $date) --}}
											@foreach($rangeBefore as $date)
												@php
													$balanceSum = 0;
													foreach ($bankAccounts as $account){
														$balanceSum += $account->balances()->where('date','<=', $date)->where('status','confirmed')->latest('date')->first()?->balance;
													}
												@endphp
								        		{{-- <td class="text-end">{{ decimy($ba->balances()->where('date','<=', $date)->sum('balance')) }}</td> --}}
												<td class="text-end">
													{{ decimy($balanceSum) }}</td>
												</td>
											@endforeach
								        {{-- @endforeach --}}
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
										@php sort($rangeFromNow) @endphp
								        @foreach($rangeFromNow as $date)
           								<th>{{ aesDate($date, request()->rcf_type) }}</th>
           							@endforeach
								    </thead>
								    <tbody>
								      <tr>
								        <th>Cash Position/<i>Running Balance</i></th>
			              		<td>
			              		{{ decimy($rollingCash1[0]) }}</td>
			              		<td>{{ decimy($rollingCash2[0]) }}</td>
			              		<td>{{ decimy($rollingCash3[0]) }}</td>
			              		<td>{{ decimy($rollingCash4[0]) }}</td>
			              		<td>{{ decimy($rollingCash5[0]) }}</td>
								      </tr>
								      <tr class="sublabel pb-0">
								      	<th colspan="2" class="pb-0"><span class="small pb-0"><i>Expected Additions to Cash</i></span></td>
								      </tr>
								      <tr>
								       	<th>Invoice Collections (Schedule 1)</th>
								       	@foreach($invoiceTotals as $invoiceTotal)
			              		<td>{{ decimy($invoiceTotal) }}</td>
			              		@endforeach
								      </tr>
								      <tr>
								       	<th>Other Inflows (Schedule 2)</th>
								       	@foreach($otherInflowTotals as $otherInflowTotal)
			              		<td>{{ decimy($otherInflowTotal) }}</td>
			              		@endforeach
								      </tr>
								      <tr class="sub-total">
								       	<th>Expected Available Cash</th>
								       	<td>{{ decimy($rollingCash1[1]) }}</td>
								       	<td>{{ decimy($rollingCash2[1]) }}</td>
								       	<td>{{ decimy($rollingCash3[1]) }}</td>
								       	<td>{{ decimy($rollingCash4[1]) }}</td>
								       	<td>{{ decimy($rollingCash5[1]) }}</td>
								      </tr>
								      <tr class="sublabel pb-0">
								      	<th colspan="2" class="pb-0"><span class="small pb-0"><i>Anticipated Subtractions to Cash</i></span></td>
								      </tr>
								      <tr>
								       	<th>Disbursements (Schedule 3)</th>
								       	@foreach($paymentRequestTotals as $paymentRequestTotal)
			              		<td>({{ decimy($paymentRequestTotal) }})</td>
			              		@endforeach
								      <tr>
								       	<th>Budget Allocations (Schedule 4)</th>
			              		@foreach($budgetAllocationTotals as $budgetAllocationTotal)
			              		<td>({{ decimy($budgetAllocationTotal) }})</td>
			              		@endforeach
								      </tr>
								      <tr class="sub-total">
								       	<th>Expected Disbursements</th>
								       	<td>({{ decimy($rollingCash1[3]) }})</td>
								       	<td>({{ decimy($rollingCash2[3]) }})</td>
								       	<td>({{ decimy($rollingCash3[3]) }})</td>
								       	<td>({{ decimy($rollingCash4[3]) }})</td>
								       	<td>({{ decimy($rollingCash5[3]) }})</td>
								      </tr>
								    </tbody>
								    <tbody class="summary">
								      <tr class="grand-total">
								        <th>
								        	Rolling Cash Flow Forecast <span class="text-green">Surplus </span>/<span class="text-pink"> (Deficit)</span>
								        </th>
								        <td>
								        	<span class="text-{{ $rollingCash1[2] > 0? 'green':'red' }}">
								        		{{ decimy($rollingCash1[2]) }}
								        	</span>
								        </td>
								        <td>
								        	<span class="text-{{ $rollingCash2[2] > 0? 'green':'red' }}">
								        		{{ decimy($rollingCash2[2]) }}
								        	</span>
								        </td>
								        <td>
								        	<span class="text-{{ $rollingCash3[2] > 0? 'green':'red' }}">
								        		{{ decimy($rollingCash3[2]) }}
								        	</span>
								        </td>
								        <td>
								        	<span class="text-{{ $rollingCash4[2] > 0? 'green':'red' }}">
								        		{{ decimy($rollingCash4[2]) }}
								        	</span>
								        </td>
								        <td>
								        	<span class="text-{{ $rollingCash5[2] > 0? 'green':'red' }}">
								        		{{ decimy($rollingCash5[2]) }}
								        	</span>
								        </td>
								      </tr>
								    </tbody>
								    <tbody><td class="pt-3 pb-1 bg-white"></td></tr></tbody>
								    <tbody class="summary pt-3 mt-3">
								      <tr>
								       	<th>VAT Collection Reserves</th>
								       	<td>({{ decimy($rollingCash1[3]) }})</td>
								       	<td>({{ decimy($rollingCash2[3]) }})</td>
								       	<td>({{ decimy($rollingCash3[3]) }})</td>
								       	<td>({{ decimy($rollingCash4[3]) }})</td>
								       	<td>({{ decimy($rollingCash5[3]) }})</td>
								      </tr>
								      <tr class="grand-total">
								        <th>Funds Available for Working Capital</th>
								        <td>
								        	<span class="text-{{ $rollingCash1[2] > 0? 'green':'red' }}">
								        		{{ decimy($rollingCash1[2]) }}
								        	</span>
								        </td>
								        <td>
								        	<span class="text-{{ $rollingCash2[2] > 0? 'green':'red' }}">
								        		{{ decimy($rollingCash2[2]) }}
								        	</span>
								        </td>
								        <td>
								        	<span class="text-{{ $rollingCash3[2] > 0? 'green':'red' }}">
								        		{{ decimy($rollingCash3[2]) }}
								        	</span>
								        </td>
								        <td>
								        	<span class="text-{{ $rollingCash4[2] > 0? 'green':'red' }}">
								        		{{ decimy($rollingCash4[2]) }}
								        	</span>
								        </td>
								        <td>
								        	<span class="text-{{ $rollingCash5[2] > 0? 'green':'red' }}">
								        		{{ decimy($rollingCash5[2]) }}
								        	</span>
								        </td>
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
			              <th>Customer</th>
			              <th>INV#</th>
			              <th>Desc/Purpose</th>
			              <th>Category</th>
			              <th>Collection Due Date</th>
			              <th>Amount</th>
			            </tr>
			          </thead>
			          <tbody>
			          	@forelse($invoices as $invoice)
			            <tr>
			              <td>{{ $invoice->project?->name }}</td>
			              <td>{{ $invoice->customer?->entry }}</td>
			              <td>{{ $invoice->code }}</td>
			              <td>{{ $invoice->invoiceItems->first()->description }}</td>
			              <td>{{ ucfirst($invoice->category) }}</td>
			              <td class="py-0">
			              	<span class="date">{{ date('M d, Y', strtotime($invoice->due_date)) }}</span>
			              	@if(isPastDue($invoice->due_date, date('Y-m-d')))
			              	<div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">{{ daysPastDue($invoice->due_date, date('Y-m-d')) }} Days Past Due</a></div>
			              	@endif
			              </td>
			              <td>{{ decimy($invoice->total) }}</td>
			            </tr>
			            @empty
			            <tr>
			              <td colspan="7" class="no-entries text-muted">No entries to show</td>
			            </tr>
			            @endforelse
			          </tbody>
			        </table>
			        <div class="row ps-1 pe-2">
			        	<div class="grand-total offset-8 col-4 d-flex">
			        		<div>Total</div>
			        		<div class="ms-auto">{{ decimy($invoices->sum('total')) }}</div>
			        	</div>
			        </div>
						</section>

			    	<section id="sched-otherInf" class="scheds">
				    	<h3 class="mb-3">Schedule 2: Expected Other Inflows</h3>
			        <table id="tbl-exp-otherInf" class="table tbl-sched table-vcenter mb-0" style="width:100%">
			          <thead>
			            <tr>
			              <th>Project/Client Name</th>
			              <th>Customer</th>
			              <th>Particulars</th>
			              <th>Desc/Purpose</th>
			              <th>Approximate Due Date</th>
			              <th>Amount</th>
			            </tr>
			          </thead>
			          <tbody>
			          	@forelse($otherInflows as $othInflow)
			            <tr>
			              <td>{{ $othInflow->project?->name }}</td>
			              <td>{{ $othInflow->customer?->entry }}</td>
			              <td>{{ $othInflow->notes }}</td>
			              <td>{{ $othInflow->description }}</td>
			              <td>
							<span class="date">{{ date('M d, Y', strtotime($othInflow->expected_date)) }}</span>
							@if(isPastDue($othInflow->expected_date, date('Y-m-d')))
			              		<div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">{{ daysPastDue($othInflow->expected_date, date('Y-m-d')) }} Days Past Due</a></div>
			              	@endif
						  </td>
			              <td>{{ decimy($othInflow->total_expected_amt) }}</td>
	            			</td>
			            </tr>
			            @empty
			            <tr>
			              <td colspan="6" class="no-entries text-muted">No entries to show</td>
			            </tr>
			            @endforelse
			          </tbody>
			        </table>
			        <div class="row ps-1 pe-2">
			        	<div class="grand-total offset-8 col-4 d-flex">
			        		<div>Total</div>
			        		<div class="ms-auto">{{ decimy($otherInflows->sum('total_expected_amt')) }}</div>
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
			          	@forelse($paymentRequests as $pr)
			            <tr>
			              <td>{{ $pr->project->name }}</td>
			              <td>{{ $pr->payee->entry }}</td>
			              <td>{{ $pr->code }}</td>
			              <td>{{ $pr->purpose }}</td>
			              <td class="py-0">
			              	<span class="date">{{ date('M d, Y', strtotime($pr->req_payment_date)) }}</span>
			              	@if(isPastDue($pr->req_payment_date, date('Y-m-d')))
			              	<div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">{{ daysPastDue($pr->req_payment_date, date('Y-m-d')) }} Days Past Due</a></div>
			              	@endif
			              </td>
			              <td>{{ decimy($pr->total_amt) }}</td>
	            			</td>
			            </tr>
			            @empty
			            <tr>
			              <td colspan="6" class="no-entries text-muted">No entries to show</td>
			            </tr>
			            @endforelse
			          </tbody>
			        </table>
			        <div class="row ps-1 pe-2">
			        	<div class="grand-total offset-8 col-4 d-flex">
			        		<div>Total</div>
			        		<div class="ms-auto">{{ decimy($paymentRequests->sum('total_amt')) }}</div>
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
			          	@forelse($budgetAllocations as $ba)
			            <tr>
			            	<td>{{ $ba->project->name }}</td>
			              <td>{{ $ba->payee->entry }}</td>
			              {{-- <td>{{ $ba->notes }}</td> --}}
			              <td>
			              	<ul>
			              	@foreach($ba->allocationItems as $ai)
			              		<li>{{ $ai->budget_item }}</li>
			              	@endforeach
			              	</ul>
			              </td>
			              <td>{{ $ba->purpose }}</td>
			              <td>
							<span class="date">{{ date('M d, Y', strtotime($ba->approx_date)) }}</span>
							@if(isPastDue($ba->approx_date, date('Y-m-d')))
			              		<div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">{{ daysPastDue($ba->approx_date, date('Y-m-d')) }} Days Past Due</a></div>
			              	@endif
						</td>
			              <td>{{ decimy($ba->total_amt) }}</td>
			            </tr>
			            @empty
			            <tr>
			              <td colspan="6" class="no-entries text-muted">No entries to show</td>
			            </tr>
			            @endforelse
			          </tbody>
			        </table>
			        <div class="row ps-1 pe-2">
			        	<div class="grand-total offset-8 col-4 d-flex">
			        		<div>Total</div>
			        		<div class="ms-auto">{{ decimy($budgetAllocations->sum('total_amt')) }}</div>
			        	</div>
			        </div>
				    </section>
			    </div>
			  </div>
			</div>
		</div>
	</div>
  <div id="rcff-report-table" class="container-fluid d-flex flex-column">
    <h3 class="fw-normal">1. Cash Position Report</h3>
    <!-- CASH POSITION -->
    <div class="card mb-3 bg-white">
      <div class="table-responsive">
          <table id="tbl-cash-pos" class="table card-table table-vcenter text-nowrap">
            <thead>
              <tr>
                <th class="dtheader"></th>
              @php sort($rangeBefore) @endphp
                  @foreach($rangeBefore as $date)
                        <th class="dtheader text-end">{{ aesDate($date, request()->rcf_type) }}</th>
                  @endforeach
              </tr>
            </thead>
            <tbody>
            @foreach($bankBalances->pluck('bank_account_id')->unique() as $bb)
              @php
                $ba = App\Models\Banking\BankAccount::find($bb);
              @endphp
              @if(!$ba)
                @continue
              @endif
              <tr>
                <th>{{ $ba->bank_filter }}</th>
                @foreach($rangeBefore as $date)
                  <td class="text-end">
                  {{ decimy($ba->balances()->where('date','<=', $date)->where('status','confirmed')->latest('date')->first()? $ba->balances()->where('date','<=', $date)->where('status','confirmed')->latest('date')->first()->balance : 0) }}
                  </td>
                @endforeach
              </tr>
            @endforeach
            </tbody>
            <tfoot class="ar-totals-footer text-end">
              <tr class="">
                <td class="subheader fs-5 text-end">
                    <span class="pe-4">Total</span>
                </td>
                @foreach($rangeBefore as $date)
                  @php
                    $balanceSum = 0;
                    foreach ($bankAccounts as $account){
                      $balanceSum += $account->balances()->where('date','<=', $date)->where('status','confirmed')->latest('date')->first()?->balance;
                    }
                  @endphp
                  <td class="text-end ar-total">
                    {{ decimy($balanceSum) }}</td>
                  </td>
                @endforeach
              </tr>
            </tfoot>
          </table>
      </div>
    </div>
    <!--  Rolling Cash Flow Forecast Surplus/(Deficit) -->
    <h3 class="fw-normal">2. Rolling Cash Flow Forecast Surplus/(Deficit)</h3>
    <div class="card mb-3">
      <div class="table-responsive">
        <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
          <thead style="background-color: white">
            <tr>
              <th class="dtheader"></th>
              @php sort($rangeFromNow) @endphp
              @foreach($rangeFromNow as $date)
                <th class="dtheader text-end">{{ aesDate($date, request()->rcf_type) }}</th>
              @endforeach
            </tr>
          </thead>
          <tbody>
            <tr>
              <th class="">Cash Position/<i>Running Balance</i></th>
              <td class="text-end">{{ decimy($rollingCash1[0]) }}</td>
              <td class="text-end">{{ decimy($rollingCash2[0]) }}</td>
              <td class="text-end">{{ decimy($rollingCash3[0]) }}</td>
              <td class="text-end">{{ decimy($rollingCash4[0]) }}</td>
              <td class="text-end">{{ decimy($rollingCash5[0]) }}</td>
            </tr>
            <tr class="sublabel">
              <th><span class="small pb-0"><i>Expected Additions to Cash</i></span></td>
            </tr>
            <tr>
              <th>Invoice Collections (Schedule 1)</th>
              @foreach($invoiceTotals as $invoiceTotal)
              <td class="text-end">{{ decimy($invoiceTotal) }}</td>
              @endforeach
            </tr>
            <tr>
              <th>Other Inflows (Schedule 2)</th>
              @foreach($otherInflowTotals as $otherInflowTotal)
              <td class="text-end">{{ decimy($otherInflowTotal) }}</td>
              @endforeach
            </tr>
            <tr class="sub-total" style="border-top: 2px solid #8cb3cc/*#5db5f1*/;">
              <th>Expected Available Cash</th>
              <td class="text-end ar-total">{{ decimy($rollingCash1[1]) }}</td>
              <td class="text-end ar-total">{{ decimy($rollingCash2[1]) }}</td>
              <td class="text-end ar-total">{{ decimy($rollingCash3[1]) }}</td>
              <td class="text-end ar-total">{{ decimy($rollingCash4[1]) }}</td>
              <td class="text-end ar-total">{{ decimy($rollingCash5[1]) }}</td>
            </tr>
            <tr class="sublabel">
              <th><span class="small pb-0"><i>Anticipated Subtractions to Cash</i></span></td>
            </tr>
            <tr>
              <th>Disbursements (Schedule 3)</th>
              @foreach($paymentRequestTotals as $paymentRequestTotal)
              <td class="text-end">({{ decimy($paymentRequestTotal) }})</td>
              @endforeach
            </tr>
            <tr>
              <th>Budget Allocations (Schedule 4)</th>
              @foreach($budgetAllocationTotals as $budgetAllocationTotal)
              <td class="text-end">({{ decimy($budgetAllocationTotal) }})</td>
              @endforeach
            </tr>
            <tr class="sub-total" style="border-top: 2px solid #8cb3cc/*#5db5f1*/;">
              <th>Expected Disbursements</th>
              <td class="text-end">({{ decimy($rollingCash1[3]) }})</td>
              <td class="text-end">({{ decimy($rollingCash2[3]) }})</td>
              <td class="text-end">({{ decimy($rollingCash3[3]) }})</td>
              <td class="text-end">({{ decimy($rollingCash4[3]) }})</td>
              <td class="text-end">({{ decimy($rollingCash5[3]) }})</td>
            </tr>
          </tbody>
          <tfoot class="ar-totals-footer text-end">
            <tr>
              <th class="subheader fs-5 text-start">
                Rolling Cash Flow Forecast <span class="text-green">Surplus </span>/<span class="text-pink"> (Deficit)</span>
              </th>
              <td class="ar-total">
                <span class="text-{{ $rollingCash1[2] > 0? 'green':'red' }}">
                  {{ decimy($rollingCash1[2]) }}
                </span>
              </td>
              <td class="ar-total">
                <span class="text-{{ $rollingCash2[2] > 0? 'green':'red' }}">
                  {{ decimy($rollingCash2[2]) }}
                </span>
              </td>
              <td class="ar-total">
                <span class="text-{{ $rollingCash3[2] > 0? 'green':'red' }}">
                  {{ decimy($rollingCash3[2]) }}
                </span>
              </td>
              <td class="ar-total">
                <span class="text-{{ $rollingCash4[2] > 0? 'green':'red' }}">
                  {{ decimy($rollingCash4[2]) }}
                </span>
              </td>
              <td class="ar-total">
                <span class="text-{{ $rollingCash5[2] > 0? 'green':'red' }}">
                  {{ decimy($rollingCash5[2]) }}
                </span>
              </td>
            </tr>
            <tr><td class="pt-3 pb-1 bg-white"></td></tr>
            <tr>
              <th class="text-start">VAT Collection Reserves</th>
              <td>({{ decimy($rollingCash1[3]) }})</td>
              <td>({{ decimy($rollingCash2[3]) }})</td>
              <td>({{ decimy($rollingCash3[3]) }})</td>
              <td>({{ decimy($rollingCash4[3]) }})</td>
              <td>({{ decimy($rollingCash5[3]) }})</td>
            </tr>
            <tr>
              <th class="subheader fs-5 text-start">Funds Available for Working Capital</th>
              <td class="ar-total">
                <span class="text-{{ $rollingCash1[2] > 0? 'green':'red' }}">
                  {{ decimy($rollingCash1[2]) }}
                </span>
              </td>
              <td class="ar-total">
                <span class="text-{{ $rollingCash2[2] > 0? 'green':'red' }}">
                  {{ decimy($rollingCash2[2]) }}
                </span>
              </td>
              <td class="ar-total">
                <span class="text-{{ $rollingCash3[2] > 0? 'green':'red' }}">
                  {{ decimy($rollingCash3[2]) }}
                </span>
              </td>
              <td class="ar-total">
                <span class="text-{{ $rollingCash4[2] > 0? 'green':'red' }}">
                  {{ decimy($rollingCash4[2]) }}
                </span>
              </td>
              <td class="ar-total">
                <span class="text-{{ $rollingCash5[2] > 0? 'green':'red' }}">
                  {{ decimy($rollingCash5[2]) }}
                </span>
              </td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
    <!-- Schedule 1: Expected Invoice Collections -->
    <h3 class="fw-normal">Schedule 1: Expected Invoice Collections</h3>
    <div class="card mb-3">
      <div class="table-responsive">
        <table id="tbl-expInf" class="table card-table table-vcenter">
          <thead>
            <tr>
              <th class="dtheader">Project/Client Name</th>
              <th class="dtheader">Customer</th>
              <th class="dtheader">INV#</th>
              <th class="dtheader">Desc/Purpose</th>
              <th class="dtheader">Category</th>
              <th class="dtheader">Collection Due Date</th>
              <th class="dtheader text-center">Amount</th>
            </tr>
          </thead>
          <tbody>
          @forelse($invoices as $invoice)
            <tr>
              <td >{{ $invoice->project?->name }}</td>
              <td>{{ $invoice->customer?->entry }}</td>
              <td>{{ $invoice->code }}</td>
              <td>{{ $invoice->invoiceItems->first()->description }}</td>
              <td>{{ ucfirst($invoice->category) }}</td>
              <td class="py-0">
                <span class="date">{{ date('M d, Y', strtotime($invoice->due_date)) }}</span>
                @if(isPastDue($invoice->due_date, date('Y-m-d')))
                <div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">{{ daysPastDue($invoice->due_date, date('Y-m-d')) }} Days Past Due</a></div>
                @endif
              </td>
              <td class="text-end">{{ decimy($invoice->total) }}</td>
            </tr>
            @empty
            <tr>
              <td colspan="7" class="no-entries text-muted">No entries to show</td>
            </tr>
          @endforelse
          </tbody>
          <tfoot class="ar-totals-footer text-end">
            <tr>
              <td colspan="5" class="subheader fs-5 text-end"><span class="pe-4">Total </span></td>
              <td colspan="2" class="ar-total">{{ decimy($invoices->sum('total')) }}</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
    <!-- Schedule 2: Expected Other Inflows -->
    <h3 class="fw-normal">Schedule 2: Expected Other Inflows</h3>
    <div class="card mb-3">
      <div class="table-responsive">
        <table id="tbl-exp-otherInf" class="table card-table vcenter">
          <thead>
            <tr>
              <th class="dtheader">Project/Client Name</th>
              <th class="dtheader">Customer</th>
              <th class="dtheader">Particulars</th>
              <th class="dtheader">Desc/Purpose</th>
              <th class="dtheader">Approximate Due Date</th>
              <th class="dtheader text-center">Amount</th>
            </tr>
          </thead>
          <tbody>
          @forelse($otherInflows as $othInflow)
            <tr>
              <td>{{ $othInflow->project?->name }}</td>
              <td>{{ $othInflow->customer?->entry }}</td>
              <td>{{ $othInflow->notes }}</td>
              <td>{{ $othInflow->description }}</td>
              <td>
                <span class="date">{{ date('M d, Y', strtotime($othInflow->expected_date)) }}</span>
                @if(isPastDue($othInflow->expected_date, date('Y-m-d')))
                  <div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">{{ daysPastDue($othInflow->expected_date, date('Y-m-d')) }} Days Past Due</a></div>
                @endif
              </td>
              <td class="text-end">{{ decimy($othInflow->total_expected_amt) }}</td>
            </tr>
            @empty
            <tr>
              <td colspan="6" class="no-entries text-muted">No entries to show</td>
            </tr>
          @endforelse
          </tbody>
          <tfoot class="ar-totals-footer text-end">
            <tr>
              <td colspan="4" class="subheader fs-5 text-end"><span class="pe-4">Total </span></td>
              <td colspan="2" class="ar-total ms-auto">{{ decimy($otherInflows->sum('total_expected_amt')) }}</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>

    <!-- Schedule 3: Anticipated Disbursements -->
    <h3 class="fw-normal">Schedule 3: Anticipated Disbursements</h3>
    <div class="card mb-3">
      <div class="table-responsive">
        <table class="table card-table vcenter">
          <thead>
            <tr>
              <th class="dtheader">Project/Client Name</th>
              <th class="dtheader">Payee</th>
              <th class="dtheader">PRF#</th>
              <th class="dtheader">Desc/Purpose</th>
              <th class="dtheader">Required Payment Date</th>
              <th class="dtheader text-center">Amount</th>
            </tr>
          </thead>
          <tbody>
          @forelse($paymentRequests as $pr)
          <tr>
            <td>{{ $pr->project->name }}</td>
            <td>{{ $pr->payee->entry }}</td>
            <td>{{ $pr->code }}</td>
            <td>{{ $pr->purpose }}</td>
            <td class="py-0">
              <span class="date">{{ date('M d, Y', strtotime($pr->req_payment_date)) }}</span>
              @if(isPastDue($pr->req_payment_date, date('Y-m-d')))
              <div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">{{ daysPastDue($pr->req_payment_date, date('Y-m-d')) }} Days Past Due</a></div>
              @endif
            </td>
            <td class="text-end">{{ decimy($pr->total_amt) }}</td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="no-entries text-muted">No entries to show</td>
          </tr>
          @endforelse
          </tbody>
          <tfoot class="ar-totals-footer text-end">
            <tr>
              <td colspan="4" class="subheader fs-5 text-end"><span class="pe-4">Total </span></td>
              <td colspan="2"class="ar-total ms-auto">{{ decimy($paymentRequests->sum('total_amt')) }}</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>

    <!-- Schedule 4: Anticipated Budget Allocations -->
    <h3 class="fw-normal">Schedule 4: Anticipated Budget Allocations</h3>
    <div class="card mb-3">
      <div class="table-responsive">
        <table class="table card-table vcenter">
          <thead>
            <tr>
              <th class="dtheader">Project/Client Name</th>
              <th class="dtheader">Payee</th>
              <th class="dtheader">Particulars</th>
              <th class="dtheader">Desc/Purpose</th>
              <th class="dtheader">Approximate Date</th>
              <th class="dtheader text-center">Amount</th>
            </tr>
          </thead>
          <tbody>
          @forelse($budgetAllocations as $ba)
          <tr>
            <td>{{ $ba->project->name }}</td>
            <td>{{ $ba->payee->entry }}</td>
            <td>
              <ul>
              @foreach($ba->allocationItems as $ai)
                <li>{{ $ai->budget_item }}</li>
              @endforeach
              </ul>
            </td>
            <td>{{ $ba->purpose }}</td>
            <td>
							<span class="date">{{ date('M d, Y', strtotime($ba->approx_date)) }}</span>
							@if(isPastDue($ba->approx_date, date('Y-m-d')))
                <div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2">{{ daysPastDue($ba->approx_date, date('Y-m-d')) }} Days Past Due</a></div>
              @endif
						</td>
            <td class="text-end">{{ decimy($ba->total_amt) }}</td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="no-entries text-muted">No entries to show</td>
          </tr>
          @endforelse
          </tbody>
          <tfoot class="ar-totals-footer text-end">
            <tr>
              <td colspan="4" class="subheader fs-5 text-end"><span class="pe-4">Total</span></td>
              <td colspan="2" class="ar-total ms-auto">{{ decimy($budgetAllocations->sum('total_amt')) }}</td>
            </tr>
          </tfoot>
        </table>
      </div>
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
@include('_particles.print-doc-js', ['entity' => 'Rolling Cash Forecast'])

<script>
$("#doc-printer-view-btn").click(function(){
  $("#doc-printer-btn").removeClass("d-none")
  $("#rcff-reportt").removeClass("d-none")
  $("#doc-printer-view-btn").addClass("d-none")
  $("#rcff-report-table").addClass("d-none")
})
</script>
@endsection
