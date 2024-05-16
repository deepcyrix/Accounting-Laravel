<form id="all-projects-form">
  <?php echo csrf_field(); ?>
  <div class="d-flex my-3">
    
    <div class="col-auto">
      <div id="sel-view-allp" class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Date View:</span>
        </span>
        <select class="sel-view tblr-input-round w-sel-view-allp" name="date_view">
          <option value="1">As of Date</option>
          <option value="2">Custom Date Range</option>
        </select>
      </div>
    </div>
    
    <div class="col-auto ps-2">
      <div id="as-of-date" class="input-icon range-date">
        <span class="input-icon-addon">
         <i class="ti ti-calendar"></i>
        </span>
        <input type="text" name="report_date" class="form-control" value="<?php echo e(request()->report_date ?? date('m/d/Y')); ?>"/>
      </div>
    </div>
    
    <div class="col-auto">
      <div id="custom-date-range" class="input-icon range-date" style="display: none;">
        <span class="input-icon-addon">
         <i class="ti ti-calendar"></i>
        </span>
        <input type="text" name="period_range" class="form-control" value="<?php echo e(request()->period_range); ?>" />
      </div>
    </div>
  </div>
</form>
<h3 class="fw-normal mt-3 mb-3">Cash Flow Summary (All Projects - As of <?php echo e(date('F d, Y', strtotime($endDate))); ?>)</h3>
<div class="card mt-3 mb-4">
  <div class="table-responsive">
    <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap table-bordered" data-sortable>
      <thead style="background-color: white">
        <tr class="text-end">
          <th class="dtheader text-start cursor-pointer">Projects <i class="ti ti-arrows-sort"></i></th>
          <th class="dtheader cursor-pointer">Actual Invoice Collections <i class="ti ti-arrows-sort"></i> <br><span class="text-muted fw-normal fw-4 text-lowercase">a</span></th>
          <th class="dtheader cursor-pointer">Actual Other Inflows <i class="ti ti-arrows-sort"></i> <br><span class="text-muted fw-normal fw-4 text-lowercase">b</span></th>
          <th class="dtheader cursor-pointer">Actual Cash Inflows <i class="ti ti-arrows-sort"></i> <br><span class="text-muted fw-normal fw-4 text-lowercase">c = a + b </span></th>
          <th class="dtheader cursor-pointer">Actual Disbursements <i class="ti ti-arrows-sort"></i> <br><span class="text-muted fw-normal fw-4 text-lowercase">d</span></th>
          <th id="grand-total" class="dtheader cursor-pointer">Net Cash Flow <i class="ti ti-arrows-sort"></i><span class="ms-1 text-green">+</span>/<span class="text-pink">(-)</span><!--br><span class="text-green">Positive</span>/<span class="text-pink">(Negative)</span--><br><span class="text-muted fw-normal fw-4 text-lowercase">Net Cash Flow = c - d </span></th>
      </thead>
      <tbody class="text-end">
        <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
          <th class="text-primary text-start fw-normal"><?php echo e($project->name); ?></th>
          <td data-value="<?php echo e($ch[$project->id]); ?>">
            <?php echo e(numReport($ch[$project->id])); ?>

            <div class="text-primary fs-6">
              <?php echo e($sumColl > 0? decimalToPercent($ch[$project->id] / $sumColl) : 0); ?>

            </div>
          </td>
          <td data-value="<?php echo e($ot[$project->id]); ?>">
            <?php echo e(numReport($ot[$project->id])); ?>

            <div class="text-primary fs-6">
              <?php echo e($sumOth > 0 ? decimalToPercent($ot[$project->id] / $sumOth) : decimalToPercent(0)); ?>

            </div>
          </td>
          <td data-value="<?php echo e($totalCash[$project->id]); ?>">
            <?php echo e(numReport($totalCash[$project->id])); ?>

            <div class="text-primary fs-6">
              <?php echo e($sumCash > 0 ? decimalToPercent($totalCash[$project->id] / $sumCash) : decimalToPercent(0)); ?>

            </div>
          </td>
          <td data-value="<?php echo e($disbursements[$project->id]); ?>">
            <?php if($disbursements[$project->id] > 0): ?>
              (<?php echo e(numReport($disbursements[$project->id])); ?>)
            <?php else: ?>
            0
            <?php endif; ?>
            <div class="text-primary fs-6">
              <?php echo e($sumDisb > 0 ? decimalToPercent($disbursements[$project->id] / $sumDisb) : decimalToPercent(0)); ?>

            </div>
          </td>
          <td id="grand-total" class="text-end" data-value="<?php echo e($net[$project->id]); ?>">
            <div class="ar-total-amt text-<?php echo e(repColor($net[$project->id])); ?>">
              <?php if($net[$project->id] > 0): ?>
                <?php echo e(numReport($net[$project->id])); ?>

              <?php else: ?>
                <?php if($net[$project->id] == 0): ?>
                  0
                <?php else: ?>
                  (<?php echo e(numReport(abs($net[$project->id]))); ?>)
                <?php endif; ?>
              <?php endif; ?>
            </div>
            <div class="text-primary fs-6 fw-bold">
              <?php echo e($sumNet > 0 ? decimalToPercent($net[$project->id] / $sumNet) : decimalToPercent(0)); ?>

            </div>
          </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tbody>
      <tfoot class="ar-totals-footer text-end">
        <tr>
          <th class="subheader fs-5">
           TOTAL <span class="text-green">Positive </span>/<span class="text-pink"> (Negative)</span>
          </th>
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-<?php echo e(repColor($sumColl)); ?>"><?php echo e(numReport($sumColl)); ?></div>
            <div class="text-primary fs-6">
              <?php echo e($sumColl > 0 ? decimalToPercent($sumColl / $sumColl) : decimalToPercent(0)); ?>

            </div>
          </td>
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-<?php echo e(repColor($sumOth)); ?>"><?php echo e(numReport($sumOth)); ?></div>
            <div class="text-primary fs-6">
              <?php echo e($sumOth > 0 ? decimalToPercent($sumOth / $sumOth) : decimalToPercent(0)); ?>

            </div>
          </td>
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-<?php echo e(repColor($sumCash)); ?>"><?php echo e(numReport($sumCash)); ?></div>
            <div class="text-primary fs-6">
              <?php echo e($sumCash > 0 ? decimalToPercent($sumCash / $sumCash) : decimalToPercent(0)); ?>

            </div>
          </td>
          <td class="ar-total fw-bold">
            <div class="ar-total-amt text-<?php echo e(repColor($sumDisb)); ?>"><?php echo e(numReport($sumDisb)); ?></div>
            <div class="text-primary fs-6">
              <?php echo e($sumDisb > 0 ? decimalToPercent($sumDisb / $sumDisb) : decimalToPercent(0)); ?>

            </div>
          </td>
          <td id="grand-total" class="ar-total fw-bold">
            <div class="ar-total-amt text-<?php echo e(repColor($sumNet)); ?>">
              <?php if($sumNet > 0): ?>
                <?php echo e(numReport($sumNet)); ?>

              <?php else: ?>
                <?php echo e($sumNet == 0? '0': '('. numReport(abs($sumNet)) .')'); ?>

              <?php endif; ?>
            </div>
            <div class="text-primary fs-6">
              <?php echo e($sumNet > 0 ? decimalToPercent($sumNet / $sumNet) : decimalToPercent(0)); ?>

            </div>
          </td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('doi/js/scripts/interface/plugins/sortable.min.js')); ?>"></script>
<script>
  $(document).ready(function(){
    $('#grand-total').click();
    $('input[name="report_date"]').on('change', function(){
        $('#all-projects-form').submit();
    });
    $('input[name="period_range"]').on('change', function(){
        $('#all-projects-form').submit();
    });
  });
</script>

<script>
  /* Shows and Hides the date fields based on selected option*/
  $(document).ready(function() {
    $('#sel-view-allp').on('select2:select', function(e) {
      var selectedValue = e.params.data.id;
      $('#as-of-date').toggle(selectedValue == '1');
      $('#custom-date-range').toggle(selectedValue == '2');
    });
    $('#sel-view-allp').trigger('select2:select');
  });
</script>


<?php $__env->stopPush(); ?>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/reports/cashflow-summary/all-projects.blade.php ENDPATH**/ ?>