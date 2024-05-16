<form>
  <div class="d-flex my-3">
    <div class="col-auto">
      <div id="select-project" class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Project:</span>
        </span>
        <select class="sel-project tblr-input-round" name="project">
          
          <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $projectx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($projectx->code); ?>" <?php echo e($projectx->code == request()->project? 'selected': ($loop->first ? 'selected' : '')); ?>>
              <?php echo e($projectx->name); ?>

            </option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
    </div>
    <div class="col-auto ps-2">
      <div id="select-view" class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Select View:</span>
        </span>
        <select class="sel-view tblr-input-round w-sel-view-pp" name="perspective">
          
          <?php
              $perspectives = ['p1' => 'Inflow & Outflow'];
              $selected = request()->perspective;
          ?>

          <?php $__currentLoopData = $perspectives; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($key); ?>" <?php echo e($selected == $key ? 'selected' : ''); ?>>
              <?php echo e($value); ?>

            </option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
    </div>
    <div class="col-auto ps-2">
      <div class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Period:</span>
        </span>
        <select id="select-period" name="period" class="form-select">
          <?php
              $periods = ['Daily', 'Weekly', 'Monthly', 'Quarterly', 'Annually'];
              $selectedPeriod = request()->period;
          ?>

          <?php $__currentLoopData = $periods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $periodx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option <?php echo e($selectedPeriod == $periodx ? 'selected' : ''); ?>><?php echo e($periodx); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
    </div>
    <div class="col-auto ps-2">
      <div class="input-icon range-date">
        <span class="input-icon-addon">
         <i class="ti ti-calendar"></i>
        </span>
        <input type="text" name="period_range" class="form-control" value="<?php echo e(request()->period_range); ?>" />
      </div>
    </div>
    <div class="col-auto ps-2">
      <button type="submit" id="generate-btn" class="btn btn-outline-info mb-2">
        <i class="ti ti-report icon"></i> Generate
      </button>
    </div>
  </div>
</form>
<h3 class="fw-normal mb-3">Cash Flow Summary (Per Project)</h3>
<div id="rcff-report-table">
  <h3 class="project-label"><?php echo e($project->name); ?></h3>
  <div class="card mb-4 ps-0">
    <div class="table-responsive">
      <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
        <thead style="background-color: white">
          <tr class="text-end py-1">
            <th class="dtheader"></th>
            <?php
              $headerFormats = [
                'daily' => 'M d',
                'weekly' => 'M d',
                'monthly' => 'M Y',
                'quarterly' => 'M Y',
                'annually' => 'Y'
            ];
            ?>
            <?php $__currentLoopData = $dateRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <th class="dtheader"><?php echo e(date($headerFormats[$period], strtotime($date))); ?></th>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tr>
        </thead>
        <tbody class="text-end">
          <tr>
            <th class="text-start fw-normal ps-4"><a href="#sched-1">Actual Invoice Collections (Schedule 1)</a></th>
            <?php $__currentLoopData = $dateRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <td><?php echo e(numReport($ch[$date])); ?></td>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tr>
          <tr>
            <th class="text-start fw-normal ps-4"><a href="#sched-2">Actual Other Inflows (Schedule 2)</a></th>
            <?php $__currentLoopData = $dateRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <td><?php echo e(numReport($ot[$date])); ?></td>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tr>
          <tr class="sub-total-print" style="border-top: 2px solid #8cb3cc;">
            <th class="text-primary text-start ps-4">Actual Cash Inflows</th>
            <?php $__currentLoopData = $dateRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <td><?php echo e(numReport($totalCash[$date])); ?></td>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tr>
          <tr class="sublabel text-start">
            <th colspan="12" class="pb-1 ps-4"><span class="fw-normal text-muted small"><i>Less</i></span></th>
          </tr>
          <tr>
            <th class="text-primary text-start ps-4"><a href="#sched-3">Actual Disbursements (Schedule 3)</a></th>
            <?php $__currentLoopData = $dateRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php if($disbursements[$date] > 0): ?>
              <td>(<?php echo e(numReport($disbursements[$date])); ?>)</td>
              <?php else: ?>
              <td>0</td>
              <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tr>
          
        </tbody>
        <tfoot class="ar-totals-footer fw-bolds-footer text-end">
          <tr>
            <th class="subheader fs-5 text-start ps-4">
              Net Cash Flow <span class="text-green">Positive </span>/<span class="text-pink"> (Negative)</span>
            </th>
            <?php $__currentLoopData = $dateRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php
                $currentNet = $net[$date];
                $previousNet = $index > 0 ? $net[$dateRanges[$index - 1]] : null;
                $isPositive = $currentNet > 0;
                $isIncrease = $index == 0 || ($index > 0 && $currentNet > $previousNet);
                $textClass = $isPositive ? ($isPositive ? 'text-green' : 'text-pink') : 'text-yellow';
              ?>

              <td class="ar-total fw-bold">
                <span class="<?php echo e($textClass); ?>">
                  <?php if($isPositive): ?>
                    <?php echo e($isPositive ? numReport($currentNet) : '(' . numReport($currentNet) . ')'); ?>

                  <?php else: ?>
                    <?php echo e(numReport($currentNet)); ?>

                  <?php endif; ?>
                </span>
              </td>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>


<!-- Schedule 1: Actual Invoice Collections -->
<div id="sched-1">
  <h3 class="fw-normal">Schedule 1: Actual Invoice Collections</h3>
  <div class="card mb-3">
    <div class="table-responsive">
      <table id="tbl-expInf" class="table card-table table-vcenter">
        <thead>
          <tr>
            
            <th class="dtheader">Customer</th>
            <th class="dtheader">INV#</th>
            <th class="dtheader">Desc/Purpose</th>
            <th class="dtheader">Category</th>
            <th class="dtheader">Collection Date</th>
            <th class="dtheader text-end">Amount</th>
          </tr>
        </thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php $__empty_2 = true; $__currentLoopData = $invoice->histories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $coll): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
              <tr>
                <td><?php echo e($invoice->customer?->entry); ?></td>
                <td>
                  <?php
                    $invlink = 'portal.sales-invoices.show';
                    if($invoice->category == 'service'){
                      $invlink = 'portal.service-invoices.show';
                    }
                    if($invoice->category == 'progress-billing'){
                      $invlink = 'portal.progress-billing-invoices.show';
                    }
                  ?>
                  <a class="show-record" href="<?php echo e(route($invlink,encrypt($invoice->code))); ?>"><?php echo e($invoice->code); ?></a>
                </td>
                <td><?php echo e($invoice->invoiceItems()->first()?->description); ?></td>
                <td><?php echo e(ucfirst($invoice->category)); ?></td>
                <td><?php echo e(date('M d, Y', strtotime($coll->date))); ?></td>
                <td class="text-end"><?php echo e(numReport($coll->amount)); ?></td>
              </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
              <tr>
                <td colspan="6" class="no-entries-print text-muted text-center">No entries to show</td>
              </tr>
            <?php endif; ?>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
              <td colspan="6" class="no-entries-print text-muted text-center">No entries to show</td>
            </tr>
          <?php endif; ?>
        </tbody>
        <tfoot class="ar-totals-footer text-end">
          <tr>
            <td colspan="5" class="subheader fs-5 text-end"><span class="pe-4">Total </span></td>
            <td colspan="2" class="ar-total fw-bold"><?php echo e(numReport(array_sum($ch))); ?></td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>

<!-- Schedule 1: Actual Invoice Collections (Excluding VAT) -->


  <!-- Schedule 2: Actual Other Inflows -->
<div id="sched-2">
  <h3 class="fw-normal">Schedule 2: Actual Other Inflows</h3>
  <div class="card mb-3">
    <div class="table-responsive">
      <table id="tbl-exp-otherInf" class="table card-table vcenter">
        <thead>
          <tr>
            
            <th class="dtheader">Customer</th>
            <th class="dtheader">Particulars</th>
            <th class="dtheader">Desc/Purpose</th>
            <th class="dtheader">Received Date</th>
            <th class="dtheader text-end">Amount</th>
          </tr>
        </thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $otherInflows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inflow): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr>
            <td><?php echo e($inflow->customer?->entry); ?></td>
            <td>
              <?php $__currentLoopData = $inflow->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php echo e($item->inflow_item); ?>

              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </td>
            <td><?php echo e($inflow->description); ?></td>
            <td><?php echo e(date('M d, Y', strtotime($inflow->received_date))); ?></td>
            <td class="text-end"><?php echo e(numReport($inflow->total_expected_amt)); ?></td>
          </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr>
            <td colspan="5" class="no-entries-print text-muted text-center">No entries to show</td>
          </tr>
          <?php endif; ?>
        </tbody>
        <tfoot class="ar-totals-footer text-end">
          <tr>
            <td colspan="4" class="subheader fs-5 text-end"><span class="pe-4">Total </span></td>
            <td colspan="2" class="ar-total fw-bold ms-auto"><?php echo e(numReport($otherInflows->sum('total_expected_amt'))); ?></td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>

  <!-- Schedule 3: Actual Disbursements -->
<div id="sched-3">
  <h3 class="fw-normal">Schedule 3: Actual Disbursements</h3>
  <div class="card mb-3">
    <div class="table-responsive">
      <table class="table card-table vcenter">
        <thead>
          <tr>
            
            <th class="dtheader">Payee</th>
            <th class="dtheader">PRF#</th>
            <th class="dtheader">Desc/Purpose</th>
            <th class="dtheader">Payment Date</th>
            <th class="dtheader text-end">Amount</th>
          </tr>
        </thead>
        <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $paymentRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr>
            <td><?php echo e($prf->payee?->entry); ?></td>
            <td><?php echo e($prf->code); ?></td>
            <td><?php echo e($prf->purpose); ?></td>
            <td><?php echo e(date('M d, Y', strtotime($prf->req_payment_date))); ?></td>
            <td class="text-end"><?php echo e(numReport($prf->total_amt)); ?></td>
          </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr>
            <td colspan="5" class="no-entries-print text-muted text-center">No entries to show</td>
          </tr>
          <?php endif; ?>
        </tbody>
        <tfoot class="ar-totals-footer text-end">
          <tr>
            <td colspan="4" class="subheader fs-5 text-end"><span class="pe-4">Total </span></td>
            <td colspan="2" class="ar-total fw-bold ms-auto"><?php echo e(numReport($paymentRequests->sum('total_amt'))); ?></td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/reports/cashflow-summary/per-project.blade.php ENDPATH**/ ?>