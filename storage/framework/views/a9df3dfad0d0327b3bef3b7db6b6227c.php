<?php
  $symbol = getCurrencySymbol();
?>
<style>
  .table-scroll {
    position: relative;
    width:100%;
    z-index: 1;
    overflow: auto;
    max-height: 88vh;
  }
  .table-scroll table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    white-space: nowrap;
  }
  thead th:nth-child(1),
  thead td:nth-child(1),
  tbody th:nth-child(1),
  tbody td:nth-child(1) {
    position: -webkit-sticky;
    position: sticky;
    left: 0;
    z-index: 10;
    border-right: 0px solid #ccd6e6;
    color: #2487c8 !important;
    font-weight: normal;
    background-color: white !important;
    box-shadow: rgba(17, 17, 26, 0.1) 1px 0px 5px;
    padding-right: 2em;
  }
</style>
<div class="card mb-3">
  <div class="table-scroll">
    <table class="table card-table table-responsive table-vcenter text-nowrap">
      <thead>
        <tr>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('code','ProjectID'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('name','Name'));?></th>
          <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('customer_id','Customer'));?></th>
          <th class="dtheader">Contract ID</th>
          <th class="dtheader">Contract Tax Type</th>
          <th class="dtheader">Contract Date</th>
          <th class="dtheader text-end">Unit Price ex.VAT</th>
          <th class="dtheader text-end">Unit Price VAT</th>
          <th class="dtheader text-end">Contract Price</th>
          <th class="dtheader text-end">Invoice Ex. of VAT</th>
          <th class="dtheader text-end">Invoice VAT</th>
          <th class="dtheader text-end">Invoice Amount</th>
          <th class="dtheader text-end">Collection</th>
          <th class="dtheader text-end">CWT(2%)</th>
          <th class="dtheader text-end">Amount Collected</th>
          <th class="dtheader text-end">Tax Credit Receivable</th>
          <th class="dtheader text-end">AR per Invoice <br />(billed, not yet collected)</th>
          <th class="dtheader text-end">Unbilled Amount Per Contract  <br />(for billing, not yet collected)</th>
          <th class="dtheader text-wrap">Expected Date of Collection</th>
          <th class="dtheader text-end">Percentage of  <br /> Completion</th>
          <th class="dtheader">Remarks</th>
          <th class="dtheader">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td class="text-primary">
            <a class="show-record" href="<?php echo e(route('portal.projects.show', encrypt($project?->code))); ?>">
              <?php echo e($project?->code); ?>

            </a>
          </td>
          <td class="text-start"><?php echo e(strtoupper($project?->name)); ?></td>
          <td class="text-start"><?php echo e(strtoupper($project?->customer?->entry)); ?></td>
          <td class="text-start"><?php echo e($project?->customer?->code); ?></td>
          <td><?php echo e(strtoupper($project?->tax_type ?? 'No info')); ?></td>
          <td>
            <?php echo e($project?->contract_date? date('M d, Y', strtotime($project?->contract_date)):'-'); ?>

          </td>
          <td class="text-end"><?php echo e(numReport($project?->exvat)); ?></td>
          <td class="text-end"><?php echo e(numReport($project?->vat)); ?></td>
          <td class="text-end"><?php echo e(numReport($project?->amount)); ?></td>
          <td class="text-end"><?php echo e(numReport($project?->invoices?->sum('subtotal_sales'))); ?></td>
          <td class="text-end"><?php echo e(numReport($project?->invoices?->sum('vat'))); ?></td>
          <td class="text-end"><?php echo e(numReport($project?->invoices?->sum('total'))); ?></td>
          <td class="text-end">
            <?php echo e(numReport($projectCollection[$project->id])); ?>

          </td>
          <td class="text-end">
            <?php echo e(numReport($projectCwt[$project->id])); ?>

          </td>
          <td class="text-end">
            <?php echo e(numReport($projectCollected[$project->id])); ?>

          </td>
          <td class="text-end"><?php echo e(numReport($projectTcr[$project->id])); ?></td>
          <td class="text-end">
            <?php echo e(numReport(floatval($project?->invoices?->sum('total')) - floatval($project?->invoices?->sum('ptd')))); ?>

          </td>
          <td class="text-end">
            <?php echo e(numReport($project->amount - $project?->invoices?->sum('total'))); ?>

          </td>
          <td>
            <?php echo e($project->arc ? date('M j, Y', strtotime($project->arc?->expected_date)) : ''); ?>

          </td>
          <td class="text-end"><?php echo e(numReport($projectPercent[$project->id])); ?>%</td>
          <td><?php echo e($project->arc?->remarks); ?></td>
          <td class="w-1 p-0 text-center">
            <span class="text-nowrap">
              <a class="me-1 update-record text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#modal-edit-arc" role="button"
              data-url="<?php echo e(route('portal.arcs.store', $project->id)); ?>"
              data-expected_date="<?php echo e($project->arc?->expected_date); ?>"
              data-remarks="<?php echo e($project->arc?->remarks); ?>"
              >
                <i class="ti ti-edit"></i>
              </a>
            </span>
          </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
          <td colspan="15" class="text-center">
            <?php echo $__env->make('_partials.empty-state', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
      <?php
        $totalSum = $projects->flatMap(function ($project) { return $project?->invoices->pluck('total'); })->sum();
        $totalPtd = $projects->flatMap(function ($project) { return $project?->invoices->pluck('ptd'); })->sum();
        $totalUnbilled = floatval($projects->sum('amount')) - floatval($projects->flatMap(function ($project) { return $project->invoices->pluck('total'); })->sum());
        $totalBilled = floatval($totalSum) - floatval($totalPtd);
      ?>
      <tfoot id="ar-detailed" class="ar-totals-footer text-end">
        <tr>
          <td colspan="6" class="subheader fs-5 text-end"><span class="pe-4">T o t a l </span></td>
          <td class="ar-total">
            <div class="ar-total-amt"><?php echo e(monefy($projects->sum('exvat'), $symbol)); ?></div>
          </td>
          <td class="ar-total"><div class="ar-total-amt"><?php echo e(monefy($projects->sum('vat'), $symbol)); ?></div></td>
          <td class="ar-total">
            <div class="ar-total-amt"><?php echo e(monefy($projects->sum('amount'), $symbol)); ?></div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">
              <?php echo e(monefy($projects->flatMap(function ($project) { return $project?->invoices->pluck('subtotal_sales'); })->sum(), $symbol)); ?>

            </div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">
              <?php echo e(monefy($projects->flatMap(function ($project) { return $project?->invoices->pluck('vat'); })->sum(), $symbol)); ?>

            </div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">
              <?php echo e(monefy($totalSum, $symbol)); ?>

            </div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt"><?php echo e(monefy(array_sum($projectCollection), $symbol)); ?></div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt"><?php echo e(monefy(array_sum($projectCwt), $symbol)); ?></div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt"><?php echo e(monefy(array_sum($projectCollected), $symbol)); ?></div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">
              <?php echo e(monefy(array_sum($projectTcr), $symbol)); ?>

            </div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">
              <?php echo e(monefy($totalBilled, $symbol)); ?>

            </div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">
              <?php echo e(monefy($totalUnbilled, $symbol)); ?>

            </div>
          </td>
          <td></td>
          <td></td>
        </tr>
      </tfoot>
    </table>
    </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/reports/arc-report/table.blade.php ENDPATH**/ ?>