<?php $__env->startSection('title', $title); ?>

<?php $__env->startSection('vendor-styles'); ?>
	<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
	<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/forms/date-range-picker.css')); ?>" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
	<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/tabs.css')); ?>">
	<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/buttons.css')); ?>">
	<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/rcff-reports.css')); ?>">
	<?php echo $__env->make('reports.aging-report.ar-layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
	<style>
	.alert-container .alert{
		width: 448px;
	}
	</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header-actions'); ?>
  <div class="col-auto ms-auto">
  	<form>
  		<div id="rcff-report" class="btn-list">
	      <div class="input-group mb-2">
	        <span class="input-group-text">
	          <span class="subheader">Period:</span>
	        </span>
	        <select id="select-period" name="rcf_type" class="form-select">
	        	<?php
					    $options = [
					        ['value' => '', 'label' => 'Daily'],
					        ['value' => 'weekly', 'label' => 'Weekly'],
					        ['value' => 'monthly', 'label' => 'Monthly'],
					        ['value' => 'quarterly', 'label' => 'Quarterly'],
					        ['value' => 'yearly', 'label' => 'Yearly'],
					    ];
						?>
						<?php $__currentLoopData = $options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
					    <option value="<?php echo e($option['value']); ?>" <?php echo e(request()->rcf_type == $option['value'] ? 'selected' : ''); ?>>
					      <?php echo e($option['label']); ?>

					    </option>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
			</select>
	      </div>
	      <div class="input-icon">
			<span class="input-icon-addon">
				<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="4" y="5" width="16" height="16" rx="2" /><line x1="16" y1="3" x2="16" y2="7" /><line x1="8" y1="3" x2="8" y2="7" /><line x1="4" y1="11" x2="20" y2="11" /><line x1="11" y1="15" x2="12" y2="15" /><line x1="12" y1="15" x2="12" y2="18" /></svg>
			</span>
			<input id="report-date" type="text" name="reportDate" class="form-control pull-right" value="<?php echo e(request()->reportDate?? date('M d, Y')); ?>" />
		  </div>
	      <button type="submit" id="generate-btn" class="btn btn-outline-info mb-2">
	      	<i class="ti ti-report icon"></i> Generate
		  </button>
			<button type="button" onclick="exportToExcel()" class="btn btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Export table to excel">
				<i class="ti ti-file-analytics icon"></i> Export
			</button>
			<button type="button" id="doc-printer-view-btn" class="btn btn-primary"><i class="ti ti-printer icon"></i><span>Print View</span></button>
			<button type="button" id="doc-table-view-btn" class="btn btn-primary d-none"><i class="ti ti-table icon"></i><span>Table View</span></button>
			<button type="button" id="doc-printer-btn" class="btn btn-primary d-none"><i class="ti ti-printer icon"></i><span>Print</span></button>
		</div>
  	</form>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div id="rcff-reportt" class="container-fluid d-none">
	<div class="row mt-2 px-2">
		<div id="form-printable" class="col-lg-12">
			<div class="card pb-0 mb-3">
				<div class="report-header-print">
					<img src="<?php echo e(asset('doi/assets/branding/doi-wave/top-cut.png')); ?>" alt="doi-reports-header">
				</div>
				<div class="card-body-print my-4 mx-3">
					<div class="report-header-print-details mt-5">
						<img class="print-logo" id="client_logo" src="<?php echo e(getSftpFile($organization->logo)); ?>" height="60px" />
						<h3 class="report-title-print">Cash Position Report &<br /> Rolling Cash Flow Forecast (<?php echo e(request()->rcf_type? ucfirst(request()->rcf_type):'Daily'); ?>)</h3>
						<span class="report-date-title-print mb-3">
							As of <?php echo e(request()->rcf_type ? date('M d, Y', strtotime(reset($rangeBefore))) : date('M d, Y', strtotime(end($rangeBefore)))); ?> -
							<?php echo e(request()->reportDate ? date('M d, Y', strtotime(request()->reportDate)) : date('M d, Y')); ?>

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
										<tr class="grand-total-print">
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
											<?php sort($rangeBefore) ?>
											<?php $__currentLoopData = $rangeBefore; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
												<th><?php echo e(aesDate($date, request()->rcf_type)); ?></th>
											<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
										</tr>
									</thead>
									<tbody>
										<?php $__currentLoopData = $bankBalances->pluck('bank_account_id')->unique(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
											<?php
												$ba = App\Models\Banking\BankAccount::find($bb);
											?>
										<?php if(!$ba): ?>
										<?php continue; ?>
										<?php endif; ?>
										<tr>
											<th><?php echo e($ba->bank_filter); ?></th>
											<?php $__currentLoopData = $rangeBefore; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
												<td class="text-end">
												 
													<?php echo e(decimy($ba->balances()->where('date','<=', $date)->latest('date')->first()? $ba->balances()->where('date','<=', $date)->latest('date')->first()->balance : 0)); ?>

												</td>
											<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
										</tr>
										<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
									</tbody>

									<tbody class="summary">
										<tr class="grand-total-print">
											<th>Total</th>
											<?php $__currentLoopData = $rangeBefore; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
												<?php
													$balanceSum = 0;
													foreach ($bankAccounts as $account){
														$balanceSum += $account->balances()->where('date','<=', $date)->latest('date')->first()?->balance;
													}
												?>
												<td class="text-end"><?php echo e(decimy($balanceSum)); ?></td>
											<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
					</section>

					<div class="pagebreak-print"></div>

					<section id="rolling-cff-report" class="mt-5">
						<h3>2. Rolling Cash Flow Forecast Surplus/(Deficit)</h3>
						<div class="row justify-content-center">
							<div class="col-auto">
								<div class="mt-3 mb-2 text-muted"><i>All figures in PHP unless stated</i></div>

									<table id="tbl-rolling-cf-print" class="tbl-rcff table-responsive table-vcenter">
										<thead>
											<tr>
												<th></th>
												<?php sort($rangeFromNow) ?>
												<?php $__currentLoopData = $rangeFromNow; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
													<th><?php echo e(aesDate($date, request()->rcf_type)); ?></th>
												<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
											</tr>
										</thead>
										<tbody>
											<tr>
												<th>Cash Position/<i>Running Balance</i></th>
												<td><?php echo e(decimy($rollingCash1[0])); ?></td>
												<td><?php echo e(decimy($rollingCash2[0])); ?></td>
												<td><?php echo e(decimy($rollingCash3[0])); ?></td>
												<td><?php echo e(decimy($rollingCash4[0])); ?></td>
												<td><?php echo e(decimy($rollingCash5[0])); ?></td>
											</tr>
											<tr class="sublabel-print pb-0">
												<th colspan="2" class="pb-0"><span class="small pb-0"><i>Expected Additions to Cash</i></span></th>
											</tr>
											<tr>
												<th>Invoice Collections (Schedule 1)</th>
												<?php $__currentLoopData = $invoiceTotals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoiceTotal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
													<td><?php echo e(decimy($invoiceTotal)); ?></td>
												<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
											</tr>
											<tr>
												<th>Other Inflows (Schedule 2)</th>
												<?php $__currentLoopData = $otherInflowTotals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $otherInflowTotal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
													<td><?php echo e(decimy($otherInflowTotal)); ?></td>
												<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
											</tr>
											<tr class="sub-total-print">
												<th>Expected Available Cash</th>
												<td><?php echo e(decimy($rollingCash1[1])); ?></td>
												<td><?php echo e(decimy($rollingCash2[1])); ?></td>
												<td><?php echo e(decimy($rollingCash3[1])); ?></td>
												<td><?php echo e(decimy($rollingCash4[1])); ?></td>
												<td><?php echo e(decimy($rollingCash5[1])); ?></td>
											</tr>
											<tr class="sublabel-print pb-0">
												<th colspan="2" class="pb-0"><span class="small pb-0"><i>Anticipated Subtractions to Cash</i></span></th>
											</tr>
											<tr>
											<th>Disbursements (Schedule 3)</th>
												<?php $__currentLoopData = $paymentRequestTotals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paymentRequestTotal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
													<td>(<?php echo e(decimy($paymentRequestTotal)); ?>)</td>
												<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
											<tr>
												<th>Budget Allocations (Schedule 4)</th>
												<?php $__currentLoopData = $budgetAllocationTotals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $budgetAllocationTotal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
												<td>(<?php echo e(decimy($budgetAllocationTotal)); ?>)</td>
												<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
											</tr>
											<tr class="sub-total-print">
												<th>Expected Disbursements</th>
												<td>(<?php echo e(decimy($rollingCash1[3])); ?>)</td>
												<td>(<?php echo e(decimy($rollingCash2[3])); ?>)</td>
												<td>(<?php echo e(decimy($rollingCash3[3])); ?>)</td>
												<td>(<?php echo e(decimy($rollingCash4[3])); ?>)</td>
												<td>(<?php echo e(decimy($rollingCash5[3])); ?>)</td>
											</tr>
										</tbody>
										<tbody class="summary">
											<tr class="grand-total-print">
												<th>
													Rolling Cash Flow Forecast <span class="text-green">Surplus </span>/<span class="text-pink"> (Deficit)</span>
												</th>
												<td>
													<span class="text-<?php echo e($rollingCash1[2] > 0? 'green':'pink'); ?>">
														<?php echo e(decimy($rollingCash1[2])); ?>

													</span>
												</td>
												<td>
													<span class="text-<?php echo e($rollingCash2[2] > 0? 'green':'pink'); ?>">
														<?php echo e(decimy($rollingCash2[2])); ?>

													</span>
												</td>
												<td>
													<span class="text-<?php echo e($rollingCash3[2] > 0? 'green':'pink'); ?>">
														<?php echo e(decimy($rollingCash3[2])); ?>

													</span>
												</td>
												<td>
													<span class="text-<?php echo e($rollingCash4[2] > 0? 'green':'pink'); ?>">
														<?php echo e(decimy($rollingCash4[2])); ?>

													</span>
												</td>
												<td>
													<span class="text-<?php echo e($rollingCash5[2] > 0? 'green':'pink'); ?>">
														<?php echo e(decimy($rollingCash5[2])); ?>

													</span>
												</td>
											</tr>
										</tbody>
										
										<tbody class="summary pt-3 mt-3">
											<tr class="sublabel-print pb-0">
												<th colspan="2" class="pb-0"><span class="small pb-0"><i>Less</i></span></th>
											</tr>
											<tr>
												<th>VAT Collection Reserves</th>
												<td>(<?php echo e(decimy($rollingCash1[4])); ?>)</td>
												<td>(<?php echo e(decimy($rollingCash2[4])); ?>)</td>
												<td>(<?php echo e(decimy($rollingCash3[4])); ?>)</td>
												<td>(<?php echo e(decimy($rollingCash4[4])); ?>)</td>
												<td>(<?php echo e(decimy($rollingCash5[4])); ?>)</td>
											</tr>
											<tr class="grand-total-print">
												<th>Funds Available for Working Capital</th>
												<td>
													<span class="text-<?php echo e($rollingCash1[5] > 0? 'green':'pink'); ?>">
														<?php echo e(decimy($rollingCash1[5])); ?>

													</span>
												</td>
												<td>
													<span class="text-<?php echo e($rollingCash1[5] > 0? 'green':'pink'); ?>">
														<?php echo e(decimy($rollingCash2[5])); ?>

													</span>
												</td>
												<td>
													<span class="text-<?php echo e($rollingCash1[5] > 0? 'green':'pink'); ?>">
														<?php echo e(decimy($rollingCash3[5])); ?>

													</span>
												</td>
												<td>
													<span class="text-<?php echo e($rollingCash1[5] > 0? 'green':'pink'); ?>">
														<?php echo e(decimy($rollingCash4[5])); ?>

													</span>
												</td>
												<td>
													<span class="text-<?php echo e($rollingCash1[5] > 0? 'green':'pink'); ?>">
														<?php echo e(decimy($rollingCash5[5])); ?>

													</span>
												</td>
											</tr>
										</tbody>
									</table>
								</div>
							</div>
					</section>
					<div class="pagebreak-print"></div>
					<section id="sched-expInf" class="scheds-print mt-5">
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
								<?php $__empty_1 = true; $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
								<tr>
									<td><?php echo e($invoice->project?->name); ?></td>
									<td><?php echo e($invoice->customer?->entry); ?></td>
									<td><?php echo e($invoice->code); ?></td>
									<td><?php echo e($invoice->invoiceItems->first()?->description); ?></td>
									<td><?php echo e(ucfirst($invoice->category)); ?></td>
									<td class="py-0">
									<span class="date"><?php echo e(date('M d, Y', strtotime($invoice->due_date))); ?></span>
									<?php if(isPastDue($invoice->due_date, request()->reportDate ?? date('Y-m-d'))): ?>
									<div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2"><?php echo e(daysPastDue($invoice->due_date, request()->reportDate ?? date('Y-m-d'))); ?> Days Past Due</a></div>
									<?php endif; ?>
									</td>
									<td><?php echo e(decimy($invoice->total)); ?></td>
								</tr>
								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
								<tr>
									<td colspan="7" class="no-entries-print text-muted text-center">No entries to show</td>
								</tr>
								<?php endif; ?>
							</tbody>
						</table>
						<div class="row ps-1 pe-2">
							<div class="grand-total-print offset-8 col-4 d-flex">
								<div>Total</div>
								<div class="ms-auto"><?php echo e(decimy($invoices->sum('total'))); ?></div>
							</div>
						</div>
					</section>

					<section id="sched-otherInf" class="scheds-print">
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
						<?php $__empty_1 = true; $__currentLoopData = $otherInflows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $othInflow): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
							<tr>
								<td><?php echo e($othInflow->project?->name); ?></td>
								<td><?php echo e($othInflow->customer?->entry); ?></td>
								<td>
									<ul style="list-style-type: circle;">
										<?php $__currentLoopData = $othInflow->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ai): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
											<li><?php echo e($ai->inflow_item); ?></li>
										<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
									</ul>
								</td>
								<td><?php echo e($othInflow->description); ?></td>
								<td>
								<span class="date"><?php echo e(date('M d, Y', strtotime($othInflow->expected_date))); ?></span>
								<?php if(isPastDue($othInflow->expected_date, request()->reportDate ?? date('Y-m-d'))): ?>
									<div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2"><?php echo e(daysPastDue($othInflow->expected_date, request()->reportDate ?? date('Y-m-d'))); ?> Days Past Due</a></div>
								<?php endif; ?>
								</td>
								<td><?php echo e(decimy($othInflow->total_expected_amt)); ?></td>
								</td>
							</tr>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
						<tr>
							<td colspan="6" class="no-entries-print text-muted text-center">No entries to show</td>
						</tr>
						<?php endif; ?>
						</tbody>
					</table>
					<div class="row ps-1 pe-2">
						<div class="grand-total-print offset-8 col-4 d-flex">
							<div>Total</div>
							<div class="ms-auto"><?php echo e(decimy($otherInflows->sum('total_expected_amt'))); ?></div>
						</div>
					</div>
					</section>

					<section id="sched-anticipatedDisb" class="scheds-print">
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
								<?php $__empty_1 = true; $__currentLoopData = $paymentRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
								<tr>
									<td><?php echo e($pr->project?->name); ?></td>
									<td><?php echo e($pr->payee?->entry); ?></td>
									<td><?php echo e($pr->code); ?></td>
									<td><?php echo e($pr->purpose); ?></td>
									<td class="py-0">
										<span class="date"><?php echo e(date('M d, Y', strtotime($pr->req_payment_date))); ?></span>
										<?php if(isPastDue($pr->req_payment_date, request()->reportDate ?? date('Y-m-d'))): ?>
										<div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2"><?php echo e(daysPastDue($pr->req_payment_date, request()->reportDate ?? date('Y-m-d'))); ?> Days Past Due</a></div>
										<?php endif; ?>
									</td>
									<td><?php echo e(decimy($pr->total_amt)); ?></td>
								</tr>
								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
								<tr>
									<td colspan="6" class="no-entries-print text-muted text-center">No entries to show</td>
								</tr>
								<?php endif; ?>
							</tbody>
						</table>
						<div class="row ps-1 pe-2">
							<div class="grand-total-print offset-8 col-4 d-flex">
								<div>Total</div>
								<div class="ms-auto"><?php echo e(decimy($paymentRequests->sum('total_amt'))); ?></div>
							</div>
						</div>
					</section>

					<section id="sched-anticipatedBudgetAlloc" class="scheds-print">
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
								<?php $__empty_1 = true; $__currentLoopData = $budgetAllocations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ba): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
								<tr>
									<td><?php echo e($ba->project?->name); ?></td>
									<td><?php echo e($ba->payee?->entry); ?></td>
									
									<td>
									<ul style="list-style-type: circle;">
									<?php $__currentLoopData = $ba->allocationItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ai): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
										<li><?php echo e($ai->allocation_item); ?></li>
									<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
									</ul>
									</td>
									<td><?php echo e($ba->purpose); ?></td>
									<td>
									<span class="date"><?php echo e(date('M d, Y', strtotime($ba->approx_date))); ?></span>
									<?php if(isPastDue($ba->approx_date, request()->reportDate ?? date('Y-m-d'))): ?>
										<div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2"><?php echo e(daysPastDue($ba->approx_date, request()->reportDate ?? date('Y-m-d'))); ?> Days Past Due</a></div>
									<?php endif; ?>
								</td>
									<td><?php echo e(decimy($ba->total_amt)); ?></td>
								</tr>
								<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
								<tr>
									<td colspan="6" class="no-entries-print text-muted text-center">No entries to show</td>
								</tr>
								<?php endif; ?>
							</tbody>
						</table>
						<div class="row ps-1 pe-2">
							<div class="grand-total-print offset-8 col-4 d-flex">
								<div>Total</div>
								<div class="ms-auto"><?php echo e(decimy($budgetAllocations->sum('total_amt'))); ?></div>
							</div>
						</div>
					</section>
				</div>
			</div>
		</div>
	</div>
</div>

<div id="rcff-report-table" class="container-fluid d-flex flex-column">
	<div class="alert-container d-flex justify-content-end p-0" id="alert-con">
		<?php echo $__env->make('_partials.error-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
		<?php echo $__env->make('_partials.warning-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
		<?php echo $__env->make('_partials.danger-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
		<?php echo $__env->make('_partials.info-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
	</div>
  <h3 class="fw-normal">1. Cash Position Report</h3>
  <!-- CASH POSITION -->
  <div class="card mb-3 bg-white">
    <div class="table-responsive">
      <table id="tbl-cash-pos" class="table card-table table-vcenter text-nowrap">
        <thead>
          <tr>
            <th class="dtheader"></th>
        		<?php sort($rangeBefore) ?>
            <?php $__currentLoopData = $rangeBefore; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <th class="dtheader text-end"><?php echo e(aesDate($date, request()->rcf_type)); ?></th>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tr>
        </thead>
        <tbody>
        <?php $__currentLoopData = $bankBalances->pluck('bank_account_id')->unique(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php
            $ba = App\Models\Banking\BankAccount::find($bb);
          ?>
          <?php if(!$ba): ?>
            <?php continue; ?>
          <?php endif; ?>
          <tr>
            <th class="text-primary fw-normal">
              <a target="_blank" href="<?php echo e(route(userside(). '.bank-transactions.index', encrypt($ba->id))); ?>"><?php echo e($ba->bank_filter); ?>

              </a>
            </th>
            <?php $__currentLoopData = $rangeBefore; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <td class="text-end">
              <?php echo e(decimy($ba->balances()->where('date','<=', $date)->latest('date')->first()? $ba->balances()->where('date','<=', $date)->latest('date')->first()->balance : 0)); ?>

              </td>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
        <tfoot class="ar-totals-footer text-end">
          <tr class="">
            <td class="subheader fs-5 text-end">
                <span class="pe-4">Total</span>
            </td>
            <?php $__currentLoopData = $rangeBefore; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php
                $balanceSum = 0;
                foreach ($bankAccounts as $account){
                  $balanceSum += $account->balances()->where('date','<=', $date)->latest('date')->first()?->balance;
                }
              ?>
              <td class="text-end ar-total">
                <?php echo e(decimy($balanceSum)); ?>

              </td>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
            <?php sort($rangeFromNow) ?>
            <?php $__currentLoopData = $rangeFromNow; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <th class="dtheader text-end"><?php echo e(aesDate($date, request()->rcf_type)); ?></th>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tr>
        </thead>
        <tbody>
          <tr>
            <th class="text-primary">Cash Position/<i>Running Balance</i></th>
            <td class="text-end"><?php echo e(decimy($rollingCash1[0])); ?></td>
            <td class="text-end"><?php echo e(decimy($rollingCash2[0])); ?></td>
            <td class="text-end"><?php echo e(decimy($rollingCash3[0])); ?></td>
            <td class="text-end"><?php echo e(decimy($rollingCash4[0])); ?></td>
            <td class="text-end"><?php echo e(decimy($rollingCash5[0])); ?></td>
          </tr>
          <tr class="sublabel">
            <th colspan="6"><span class="fw-normal text-muted small pb-0"><i>Expected Additions to Cash</i></span></th>
          </tr>
          <tr>
            <th class="text-primary">Invoice Collections (Schedule 1)</th>
            <?php $__currentLoopData = $invoiceTotals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoiceTotal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <td class="text-end"><?php echo e(decimy($invoiceTotal)); ?></td>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tr>
          <tr>
            <th class="text-primary">Other Inflows (Schedule 2)</th>
            <?php $__currentLoopData = $otherInflowTotals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $otherInflowTotal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <td class="text-end"><?php echo e(decimy($otherInflowTotal)); ?></td>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tr>
          <tr class="sub-total-print" style="border-top: 2px solid #8cb3cc;">
            <th class="text-primary">Expected Available Cash</th>
            <td class="text-end ar-total"><?php echo e(decimy($rollingCash1[1])); ?></td>
            <td class="text-end ar-total"><?php echo e(decimy($rollingCash2[1])); ?></td>
            <td class="text-end ar-total"><?php echo e(decimy($rollingCash3[1])); ?></td>
            <td class="text-end ar-total"><?php echo e(decimy($rollingCash4[1])); ?></td>
            <td class="text-end ar-total"><?php echo e(decimy($rollingCash5[1])); ?></td>
          </tr>
          <tr class="sublabel">
            <th colspan="12"><span class="fw-normal text-muted small pb-0"><i>Anticipated Subtractions to Cash</i></span></th>
          </tr>
          <tr>
            <th class="text-primary">Disbursements (Schedule 3)</th>
            <?php $__currentLoopData = $paymentRequestTotals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paymentRequestTotal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <td class="text-end">(<?php echo e(decimy($paymentRequestTotal)); ?>)</td>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tr>
          <tr>
            <th class="text-primary">Budget Allocations (Schedule 4)</th>
            <?php $__currentLoopData = $budgetAllocationTotals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $budgetAllocationTotal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <td class="text-end">(<?php echo e(decimy($budgetAllocationTotal)); ?>)</td>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tr>
          <tr class="sub-total-print" style="border-top: 2px solid #8cb3cc/*#5db5f1*/;">
            <th class="text-primary">Expected Disbursements</th>
            <td class="text-end">(<?php echo e(decimy($rollingCash1[3])); ?>)</td>
            <td class="text-end">(<?php echo e(decimy($rollingCash2[3])); ?>)</td>
            <td class="text-end">(<?php echo e(decimy($rollingCash3[3])); ?>)</td>
            <td class="text-end">(<?php echo e(decimy($rollingCash4[3])); ?>)</td>
            <td class="text-end">(<?php echo e(decimy($rollingCash5[3])); ?>)</td>
          </tr>
        </tbody>
        <tfoot class="ar-totals-footer text-end">
          <tr>
            <th class="subheader fs-5 text-start">
              Rolling Cash Flow Forecast <span class="text-green">Surplus </span>/<span class="text-pink"> (Deficit)</span>
            </th>
            <td class="ar-total">
              <span class="text-<?php echo e($rollingCash1[2] > 0? 'green':'pink'); ?>">
                <?php echo e(decimy($rollingCash1[2])); ?>

              </span>
            </td>
            <td class="ar-total">
              <span class="text-<?php echo e($rollingCash2[2] > 0? 'green':'pink'); ?>">
                <?php echo e(decimy($rollingCash2[2])); ?>

              </span>
            </td>
            <td class="ar-total">
              <span class="text-<?php echo e($rollingCash3[2] > 0? 'green':'pink'); ?>">
                <?php echo e(decimy($rollingCash3[2])); ?>

              </span>
            </td>
            <td class="ar-total">
              <span class="text-<?php echo e($rollingCash4[2] > 0? 'green':'pink'); ?>">
                <?php echo e(decimy($rollingCash4[2])); ?>

              </span>
            </td>
            <td class="ar-total">
              <span class="text-<?php echo e($rollingCash5[2] > 0? 'green':'pink'); ?>">
                <?php echo e(decimy($rollingCash5[2])); ?>

              </span>
            </td>
          </tr>
          

          
          <tr class="sublabel text-start">
            <th colspan="12"><span class="fw-normal text-muted small pb-0"><i>Less</i></span></th>
          </tr>
          <tr>
            <th class="text-primary text-start">VAT Collection Reserves</th>
            <td>(<?php echo e(decimy($rollingCash1[4])); ?>)</td>
            <td>(<?php echo e(decimy($rollingCash2[4])); ?>)</td>
            <td>(<?php echo e(decimy($rollingCash3[4])); ?>)</td>
            <td>(<?php echo e(decimy($rollingCash4[4])); ?>)</td>
            <td>(<?php echo e(decimy($rollingCash5[4])); ?>)</td>
          </tr>
          <tr>
            <th class="subheader fs-5 text-start">Funds Available for Working Capital</th>
            <td class="ar-total">
              <span class="text-<?php echo e($rollingCash1[5] > 0? 'green':'pink'); ?>">
                <?php echo e(decimy($rollingCash1[5])); ?>

              </span>
            </td>
            <td class="ar-total">
              <span class="text-<?php echo e($rollingCash2[5] > 0? 'green':'pink'); ?>">
                <?php echo e(decimy($rollingCash2[5])); ?>

              </span>
            </td>
            <td class="ar-total">
              <span class="text-<?php echo e($rollingCash3[5] > 0? 'green':'pink'); ?>">
                <?php echo e(decimy($rollingCash3[5])); ?>

              </span>
            </td>
            <td class="ar-total">
              <span class="text-<?php echo e($rollingCash4[5] > 0? 'green':'pink'); ?>">
                <?php echo e(decimy($rollingCash4[5])); ?>

              </span>
            </td>
            <td class="ar-total">
              <span class="text-<?php echo e($rollingCash5[5] > 0? 'green':'pink'); ?>">
                <?php echo e(decimy($rollingCash5[5])); ?>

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
        <?php $__empty_1 = true; $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr>
            <td ><?php echo e($invoice->project?->name); ?></td>
            <td><?php echo e($invoice->customer?->entry); ?></td>
            <td><?php echo e($invoice->code); ?></td>
            <td><?php echo e($invoice->invoiceItems->first()?->description); ?></td>
            <td><?php echo e(ucfirst($invoice->category)); ?></td>
            <td class="py-0">
              <span class="date"><?php echo e(date('M d, Y', strtotime($invoice->due_date))); ?></span>
              <?php if(isPastDue($invoice->due_date, request()->reportDate ?? date('Y-m-d'))): ?>
              <div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2"><?php echo e(daysPastDue($invoice->due_date, request()->reportDate ?? date('Y-m-d'))); ?> Days Past Due</a></div>
              <?php endif; ?>
            </td>
            <td class="text-end"><?php echo e(decimy($invoice->total)); ?></td>
          </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr>
            <td colspan="7" class="no-entries-print text-muted text-center">No entries to show</td>
          </tr>
        <?php endif; ?>
        </tbody>
        <tfoot class="ar-totals-footer text-end">
          <tr>
            <td colspan="5" class="subheader fs-5 text-end"><span class="pe-4">Total </span></td>
            <td colspan="2" class="ar-total"><?php echo e(decimy($invoices->sum('total'))); ?></td>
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
        <?php $__empty_1 = true; $__currentLoopData = $otherInflows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $othInflow): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr>
            <td><?php echo e($othInflow->project?->name); ?></td>
            <td><?php echo e($othInflow->customer?->entry); ?></td>
            <td>
			<ul style="list-style-type: circle;">
				<?php $__currentLoopData = $othInflow->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ai): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
					<li><?php echo e($ai->inflow_item); ?></li>
				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
			</ul>
		  </td>
            <td><?php echo e($othInflow->description); ?></td>
            <td>
              <span class="date"><?php echo e(date('M d, Y', strtotime($othInflow->expected_date))); ?></span>
              <?php if(isPastDue($othInflow->expected_date, request()->reportDate ?? date('Y-m-d'))): ?>
                <div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2"><?php echo e(daysPastDue($othInflow->expected_date, request()->reportDate ?? date('Y-m-d'))); ?> Days Past Due</a></div>
              <?php endif; ?>
            </td>
            <td class="text-end"><?php echo e(decimy($othInflow->total_expected_amt)); ?></td>
          </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr>
            <td colspan="6" class="no-entries-print text-muted text-center">No entries to show</td>
          </tr>
        <?php endif; ?>
        </tbody>
        <tfoot class="ar-totals-footer text-end">
          <tr>
            <td colspan="4" class="subheader fs-5 text-end"><span class="pe-4">Total </span></td>
            <td colspan="2" class="ar-total ms-auto"><?php echo e(decimy($otherInflows->sum('total_expected_amt'))); ?></td>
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
        <?php $__empty_1 = true; $__currentLoopData = $paymentRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><?php echo e($pr->project?->name); ?></td>
          <td><?php echo e($pr->payee?->entry); ?></td>
          <td><?php echo e($pr->code); ?></td>
          <td><?php echo e($pr->purpose); ?></td>
          <td class="py-0">
            <span class="date"><?php echo e(date('M d, Y', strtotime($pr->req_payment_date))); ?></span>
            <?php if(isPastDue($pr->req_payment_date, request()->reportDate ?? date('Y-m-d'))): ?>
            <div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2"><?php echo e(daysPastDue($pr->req_payment_date, request()->reportDate ?? date('Y-m-d'))); ?> Days Past Due</a></div>
            <?php endif; ?>
          </td>
          <td class="text-end"><?php echo e(decimy($pr->total_amt)); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
          <td colspan="6" class="no-entries-print text-muted text-center">No entries to show</td>
        </tr>
        <?php endif; ?>
        </tbody>
        <tfoot class="ar-totals-footer text-end">
          <tr>
            <td colspan="4" class="subheader fs-5 text-end"><span class="pe-4">Total </span></td>
            <td colspan="2"class="ar-total ms-auto"><?php echo e(decimy($paymentRequests->sum('total_amt'))); ?></td>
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
        <?php $__empty_1 = true; $__currentLoopData = $budgetAllocations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ba): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><?php echo e($ba->project?->name); ?></td>
          <td><?php echo e($ba->payee?->entry); ?></td>
          <td>
            <ul style="list-style-type: circle;">
            <?php $__currentLoopData = $ba->allocationItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ai): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <li><?php echo e($ai->allocation_item); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
          </td>
          <td><?php echo e($ba->purpose); ?></td>
          <td>
						<span class="date"><?php echo e(date('M d, Y', strtotime($ba->approx_date))); ?></span>
						<?php if(isPastDue($ba->approx_date, request()->reportDate ?? date('Y-m-d'))): ?>
              <div class="d-flex"><a href="#" class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6 mb-2"><?php echo e(daysPastDue($ba->approx_date, request()->reportDate ?? date('Y-m-d'))); ?> Days Past Due</a></div>
            <?php endif; ?>
					</td>
          <td class="text-end"><?php echo e(decimy($ba->total_amt)); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
          <td colspan="6" class="no-entries-print text-muted text-center">No entries to show</td>
        </tr>
        <?php endif; ?>
        </tbody>
        <tfoot class="ar-totals-footer text-end">
          <tr>
            <td colspan="4" class="subheader fs-5 text-end"><span class="pe-4">Total</span></td>
            <td colspan="2" class="ar-total ms-auto"><?php echo e(decimy($budgetAllocations->sum('total_amt'))); ?></td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<script>
	$('input[name="reportDate"]').daterangepicker({
    singleDatePicker: true,
    showDropdowns: true,
    locale: { format: 'MMM D, YYYY' }
  });
</script>
<?php echo $__env->make('_particles.print-doc-js', ['entity' => 'Rolling Cash Forecast'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<script>
$("#doc-printer-view-btn").click(function(){
  $("#doc-printer-btn").removeClass("d-none")
  $("#rcff-reportt").removeClass("d-none")
  $("#doc-table-view-btn").removeClass("d-none")
  $("#doc-printer-view-btn").addClass("d-none")
  $("#rcff-report-table").addClass("d-none")
})
$("#doc-table-view-btn").click(function(){
  $("#doc-printer-btn").addClass("d-none")
  $("#rcff-reportt").addClass("d-none")
  $("#doc-table-view-btn").addClass("d-none")
  $("#doc-printer-view-btn").removeClass("d-none")
  $("#rcff-report-table").removeClass("d-none")
})
</script>

<script>
  function isParentHidden(element) {
    if (!element.parentElement) return false;
    if (element.parentElement.classList.contains('d-none')) return true;
    return isParentHidden(element.parentElement);
  }

  function exportToExcel() {
    const tables = document.querySelectorAll('table');
    const wb = XLSX.utils.book_new();
    let sheetIndex = 1;

    tables.forEach((table) => {
      if (!isParentHidden(table)) {
        const ws = XLSX.utils.table_to_sheet(table);
        XLSX.utils.book_append_sheet(wb, ws, 'Table ' + sheetIndex);
        sheetIndex++;
      }
    });

    XLSX.writeFile(wb, 'quick_export_rolling_cash.xlsx');
  }
  </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.'.userside(), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/reports/rolling-cash/index.blade.php ENDPATH**/ ?>