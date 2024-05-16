<form>
  <?php echo csrf_field(); ?>
  <div class="d-flex my-3">
    <div class="col-auto">
      <div id="select-view" class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Select View:</span>
        </span>
        <select class="sel-view tblr-input-round w-sel-view" name="perspective">
          <?php
            $perspectives = [
              'p1' => 'Inflow & Outflow',
              'p2' => 'Excluding VAT',
              'p3' => 'with Cash Balance Beginning & Ending'
            ];
            $selected = request()->perspective;
          ?>

          <?php $__currentLoopData = $perspectives; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($key); ?>" <?php echo e($selected == $key ? 'selected' : ''); ?>><?php echo e($value); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
    </div>
    <div class="col-auto ps-2">
      <div id="select-view" class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Bank Balance:</span>
        </span>
        <select class="sel-view tblr-input-round w-sel-bank" name="bank_options">
          <?php
            $perspectives = [
              'includeUnconfirmed' => 'Include Unconfirmed Balance',
              'onlyConfirmed' => 'Confirmed Balance Only'
            ];
            $selected = request()->bank_options;
          ?>

          <?php $__currentLoopData = $perspectives; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($key); ?>" <?php echo e($selected == $key ? 'selected' : ''); ?>><?php echo e($value); ?></option>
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
            $selectedPeriod = request()->input('period');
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
<div id="rcff-report-table" class="row">
  <div class="col-lg-12">
    <?php switch(request()->perspective):
      case ('p2'): ?>
        <div class="pb-2"><h3 class="fw-normal">Cash Flow Summary (Excluding VAT)</h3></div>
        <div class="card mb-4">
          <div class="table-responsive">
            <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
              <thead style="background-color: white">
                <tr class="text-end">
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
                    <th class="dtheader"><?php echo e(date($headerFormats[$period] ?? 'M d', strtotime($date))); ?></th>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
              </thead>
              <tbody class="text-end">
                <tr>
                  <th class="text-primary text-start fw-normal"> Actual Invoice Collections</th>
                  <?php $__currentLoopData = $dateRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <td><?php echo e(numReport($ch[$date])); ?></td>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
                <tr>
                  <th class="text-primary text-start fw-normal">Actual Other Inflows</th>
                  <?php $__currentLoopData = $dateRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <td><?php echo e(numReport($ot[$date])); ?></td>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
                <tr class="sub-total-print" style="border-top: 2px solid #8cb3cc;">
                  <th class="text-primary text-start">Actual Cash Inflows</th>
                  <?php $__currentLoopData = $dateRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <td><?php echo e(numReport($totalCash[$date])); ?></td>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <tr class="sublabel text-start">
                  <th colspan="12" class="pb-1"><span class="fw-normal text-muted small"><i>Less</i></span></th>
                </tr>
                <tr>
                  <th class="text-primary text-start">Actual Disbursements</th>
                  <?php $__currentLoopData = $dateRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($disbursements[$date] > 0): ?>
                    <td>(<?php echo e(numReport($disbursements[$date])); ?>)</td>
                    <?php else: ?>
                    <td>0</td>
                    <?php endif; ?>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
                <tr>
                  <th class="text-primary text-start">VAT Collections</th>
                  <?php $__currentLoopData = $dateRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($vr[$date] > 0): ?>
                    <td>(<?php echo e(numReport($vr[$date])); ?>)</td>
                    <?php else: ?>
                    <td>0</td>
                    <?php endif; ?>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
              </tbody>
              <tfoot class="ar-totals-footer text-end">
                <tr>
                  <th class="subheader text-start py-2" style="font-size:0.95em">
                    Net Cash Flow Available for Working Capital <br />
                    <span class="text-green">Increase </span>/<span class="text-pink"> Decrease</span>
                  </th>
                  <?php $__currentLoopData = $dateRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                      $currentNet = $net[$date];
                      $previousNet = $index > 0 ? $net[$dateRanges[$index - 1]] : null;
                      $isPositive = $currentNet > 0;
                      $isIncrease = $index == 0 || ($index > 0 && $currentNet > $previousNet) || ($index > 0 && $currentNet == $previousNet);
                      $textClass = $isPositive ? ($isIncrease ? 'text-green' : 'text-pink') : 'text-yellow';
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
      <?php break; ?>
      <?php case ('p3'): ?>
        <div><h3 class="fw-normal">Cash Flow Summary (with Cash Balance Beginning & Ending)</h3></div>
        <div class="card mb-4">
          <div class="table-responsive">
            <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
              <thead style="background-color: white">
                <tr class="text-end">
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
                    <th class="dtheader"><?php echo e(date($headerFormats[$period] ?? 'M d', strtotime($date))); ?></th>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
              </thead>
              <tbody class="text-end">
                <tr class="text-primary fw-500">
                  <th class="text-start">Cash Balance Beginning</i></th>
                  <?php $__currentLoopData = $dateRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <td><?php echo e(numReport($beginnings[$date])); ?></td>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
                <tr class="sublabel text-start">
                  <th colspan="8" class="pb-1"><span class="fw-normal text-muted small"><i>Additions to Cash</i></span></th>
                </tr>
                <tr>
                  <th class="text-primary text-start fw-normal"> Actual Invoice Collections</th>
                  <?php $__currentLoopData = $dateRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <td><?php echo e(numReport($ch[$date])); ?></td>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
                <tr>
                  <th class="text-primary text-start fw-normal">Actual Other Inflows</th>
                  <?php $__currentLoopData = $dateRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <td><?php echo e(numReport($ot[$date])); ?></td>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
                <tr class="sub-total-print" style="border-top: 2px solid #8cb3cc;">
                  <th class="text-primary text-start">Actual Cash Inflows</th>
                  <?php $__currentLoopData = $dateRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <td><?php echo e(numReport($totalCash[$date])); ?></td>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <tr class="sublabel text-start">
                  <th colspan="12" class="pb-1"><span class="fw-normal text-muted small pb-0"><i>Less</i></span></th>
                </tr>
                <tr>
                  <th class="text-primary text-start">Actual Disbursements</th>
                  <?php $__currentLoopData = $dateRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($disbursements[$date] > 0): ?>
                    <td>(<?php echo e(numReport($disbursements[$date])); ?>)</td>
                    <?php else: ?>
                    <td>0</td>
                    <?php endif; ?>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
                </tr>
              </tbody>
              <tbody class="text-end">
                <tr>
                  <th class="subheader fs-5 text-start">
                    Net Cash Flow <span class="text-green">Increase </span>/<span class="text-pink"> Decrease</span>
                  </th>
                  <?php $__currentLoopData = $dateRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                      $currentNet = $net[$date];
                      $previousNet = $index > 0 ? $net[$dateRanges[$index - 1]] : null;
                      $isPositive = $currentNet > 0;
                      $isIncrease = $index == 0 || ($index > 0 && $currentNet > $previousNet) || ($index > 0 && $currentNet == $previousNet);
                      $textClass = $isPositive ? ($isIncrease ? 'text-green' : 'text-pink') : 'text-yellow';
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
              </tbody>
              <tfoot>
                <tr class="text-primary fw-500">
                  <th class="text-start">Cash Balance Ending</i></th>
                  <?php $__currentLoopData = $dateRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <td class="text-end"><?php echo e(numReport($endings[$date])); ?></td>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
      <?php break; ?>
      <?php default: ?>
        <div class="d-flex mb-3">
          <h3 class="fw-normal">Cash Flow Summary (Inflow & Outflow)</h3>
        </div>
        <div class="card mb-4">
          <div class="table-responsive">
            <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
              <thead style="background-color: white">
                <tr class="text-end">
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
                  <th class="text-primary text-start fw-normal"> Actual Invoice Collections</th>
                  <?php $__currentLoopData = $dateRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <td><?php echo e(numReport($ch[$date])); ?></td>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
                <tr>
                  <th class="text-primary text-start fw-normal">Actual Other Inflows</th>
                  <?php $__currentLoopData = $dateRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <td><?php echo e(numReport($ot[$date])); ?></td>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
                <tr class="sub-total-print" style="border-top: 2px solid #8cb3cc;">
                  <th class="text-primary text-start">Actual Cash Inflows</th>
                  <?php $__currentLoopData = $dateRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <td><?php echo e(numReport($totalCash[$date])); ?></td>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <tr class="sublabel text-start">
                  <th colspan="12" class="pb-1"><span class="fw-normal text-muted small pb-0"><i>Less</i></span></th>
                </tr>
                <tr>
                  <th class="text-primary text-start">Actual Disbursements</th>
                  <?php $__currentLoopData = $dateRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($disbursements[$date] > 0): ?>
                    <td>(<?php echo e(numReport($disbursements[$date])); ?>)</td>
                    <?php else: ?>
                    <td>0</td>
                    <?php endif; ?>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
                </tr>
              </tbody>
              <tfoot class="ar-totals-footer text-end">
                <tr>
                  <th class="subheader fs-5 text-start">
                    Net Cash Flow <span class="text-green">Increase </span>/<span class="text-pink"> Decrease</span>
                  </th>
                  <?php $__currentLoopData = $dateRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                      $currentNet = $net[$date];
                      $previousNet = $index > 0 ? $net[$dateRanges[$index - 1]] : null;
                      $isPositive = $currentNet > 0;
                      $isIncrease = $index == 0 || ($index > 0 && $currentNet > $previousNet) || ($index > 0 && $currentNet == $previousNet);
                      $textClass = $isPositive ? ($isIncrease ? 'text-green' : 'text-pink') : 'text-yellow';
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
      <?php break; ?>
    <?php endswitch; ?>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/reports/cashflow-summary/conso.blade.php ENDPATH**/ ?>