<?php $__env->startSection('title', ' Overpayments'); ?>

<?php $__env->startSection('page-styles'); ?>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/tabs.css')); ?>">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/forms/date-range-picker.css')); ?>" />
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/modals.css')); ?>">
<?php echo $__env->make('reports.aging-report.ar-layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header-actions'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
  <h3 class="fw-normal mb-2">Customer Overpayments</h3>
  <div class="card mb-3">
    <div class="table-responsive">
      <table class="table  table-vcenter text-nowrap">
        <thead>
          <tr>
            <th class="dtheader ps-3"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('code','Invoice ID'));?></th>
            <th class="dtheader"><?php echo \Kyslik\ColumnSortable\SortableLink::render(array ('customer_id','Customer'));?></th>
            <th class="dtheader">Date Collected</th>
            <th class="dtheader text-end">Amount</th>
            <th class="dtheader text-center">Status</th>
            <th class="dtheader">Remarks</th>
            <th class="dtheader w-1 pe-3">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>231122000001</td>
            <td>Mira Reyes</td>
            <td>Jun 11, 2023</td>
            <td class="text-end">900000</td>
            <td class="text-center">
              <a class="badge badge-outline text-muted text-capitalize fw-normal fs-6 mb-2">Unapplied</a>
            </td>
            <td></td>
            <td class="text-center pe-3">
              <span class="text-nowrap">
                <a class="me-1 update-co" data-bs-toggle="modal" data-bs-target="#modal-edit-co" role="button"><i class="ti ti-edit"></i>
                </a>
              </span>
            </td>
          </tr>
          <tr>
            <td>231122000002</td>
            <td>Ricky Dela Cruz</td>
            <td>Aug 12, 2023</td>
            <td class="text-end">20000</td>
            <td class="text-center"><a href="#" class="badge badge-outline text-pink text-capitalize fw-normal fs-6 mb-2">Refund</a></td>
            <td></td>
            <td class="text-center pe-3">
              <span class="text-nowrap">
                <a class="me-1 update-co" data-bs-toggle="modal" data-bs-target="#modal-edit-co" role="button"><i class="ti ti-edit"></i>
                </a>
              </span></td>
          </tr>
          <tr>
            <td>231122000002</td>
            <td>Cyrix Joshua Corpuz</td>
            <td>Nov 25, 2023</td>
            <td class="text-end">1</td>
            <td class="text-center"><a href="#" class="badge badge-outline text-yellow bg-yellow-lt text-capitalize fw-normal fs-6 mb-2">Unclaimed</a></td>
            <td></td>
            <td class="text-center pe-3">
              <span class="text-nowrap">
                <a class="me-1 update-co" data-bs-toggle="modal" data-bs-target="#modal-edit-co" role="button"><i class="ti ti-edit"></i>
                </a>
              </span></td>
          </tr>
        </tbody>

        <tfoot id="ar-detailed" class="ar-totals-footer text-end">
          <tr>
            <td colspan="3" class="subheader fs-5 text-end"><span class="pe-4">T o t a l </span></td>
            <td class="ar-total">
              <div class="ar-total-amt">920001</div>
            </td>
            <td></td>
            <td></td>
          </tr>
        </tfoot>
      </table>
      </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
<!-- Update Customer Overpayments: Status && Remarks -->
  <div class="modal modal-right fade" id="modal-edit-co" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Overpayment Status</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Status</label>
              <select class="form-select">
                <option value="1">Unapplied</option>
                <option value="2">Refund</option>
                <option value="3">Unclaimed</option>
              </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Remarks</label>
            <textarea class="form-control" name="arc-remarks" rows="3" placeholder="Remarks"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary">Save changes</button>
        </div>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/reports/overpayments/customer.blade.php ENDPATH**/ ?>