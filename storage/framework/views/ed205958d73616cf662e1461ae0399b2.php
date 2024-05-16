<div class="table-responsive">
  <table id="dt-bank-trans" class="table table-responsive table-nowrap card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
    <thead>
      <tr>
        <th id="checksort-rem" class="w-1" style="background: #fff; color: #206bc4;">
          <input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all record">
        </th>
        <th style="background: #fff; color: #206bc4;">Bank Code</th>
        <th style="background: #fff; color: #206bc4;">Trans Date</th>
        <th style="background: #fff; color: #206bc4;">Description</th>
        <th style="background: #fff; color: #206bc4;" class="text-end">Withdrawal</th>
        <th style="background: #fff; color: #206bc4;" class="text-end">Deposit</th>
        <th style="background: #fff; color: #206bc4;" class="text-end">Balance</th>
        
        <th style="background: #fff; color: #206bc4;" class="text-end">Variance</th>
        <th style="background: #fff; color: #206bc4;">Remarks</th>
        <th style="background: #fff; color: #206bc4;">Reference ID</th>
        <th style="background: #fff; color: #206bc4;">Source <br/ >Docs</th>
        <th style="background: #fff; color: #206bc4;" class="text-end">VAT Input</th>
        <th style="background: #fff; color: #206bc4;" class="text-end">VAT Output</th>
        <th style="background: #fff; color: #206bc4;">Created At</th>
        <th style="background: #fff; color: #206bc4;">Created By</th>
        <th style="background: #fff; color: #206bc4;" class="text-end">Action</th>
      </tr>
    </thead>
    <tbody id="entitybody">
      <tr>
        <td>
          <input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="0">
        </td>
        <td colspan="5"><span class="text-primary font-bold">Beginning Balance: </span></td>
        <td class="text-end"><?php echo e(numReport($bankAcct->balances()->beginning()->first()?->balance)); ?></td>
        <td colspan="7"></td>
      </tr>
      <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <td colspan="16" style="background-color: rgb(217, 231, 243); left: 0px; position: sticky;" class="dtfc-fixed-left">
          <div class="d-flex fw-bolder">
            <div><?php echo e($date); ?></div>
            <?php if($items->first()->hasBankStatementFile()): ?>
            <a href="<?php echo e(route(userside(). '.media-files.retrieve', $items->first()->hasBankStatementFile()->uuid)); ?>" id="view-bs" target="_blank" class="ms-auto">
              <i class="ti ti-file-invoice"></i>  View Bank Statement
            </a>
            <?php else: ?>
            <label id="upload-bs" class="ms-auto">
              <input id="input-upload-bs" type="file" style="display:none">
              <a data-id="<?php echo e($items->first()->bank_account_id); ?>" data-group="<?php echo e($items->first()->formattedDate); ?>" data-bs-toggle="modal" href="#uploadFile" role="button" class="text-muted" id="uploadBank">
                <i class="ti ti-upload"></i>  Upload Bank Statement
              </a>
            </label>
            <?php endif; ?>
            <?php if($items->first()->confirmedBeb()): ?>
            <div class="mx-3">
              <a href="#" data-beb_date="<?php echo e($items->first()->formattedDate); ?>" id="unconfirmed-beb" class="text-green" data-bs-toggle="modal" data-bs-target="#modal-unconfirm-beb">
              <i class="ti ti-circle-check"></i> Confirmed BEB
            </a>
            </div>
            <?php else: ?>
            <div class="mx-3">
              <a data-beb_date="<?php echo e($items->first()->formattedDate); ?>" id="confirm-beb" class="text-yellow" data-bs-toggle="modal" data-bs-target="#modal-confirm-beb">
                <i class="ti ti-circle-dashed"></i>  Confirm BEB
              </a>
            </div>
            <?php endif; ?>
          </div>
        </td>
        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
          <td>
            <input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="<?php echo e($item->id); ?>">
          </td>
          <td><a href="#"><?php echo e($item->code); ?></a></td>
          <td><?php echo e($item->formattedDate); ?></td>
          <td><?php echo e($item->desc); ?></td>
          <td class="text-end"><?php echo e(format2Dec($item->withdrawal)); ?></td>
          <td class="text-end"><?php echo e(format2Dec($item->deposit)); ?></td>
          <td class="text-end"><?php echo e(format2Dec($item->balance)); ?></td>
          <?php
            $cbalance = $item->previousBalance - $item->withdrawal + $item->deposit;
            $variance = $item->balance - $cbalance;
          ?>
          <td class="text-end text-danger"><?php echo e(format2Dec($variance)); ?></td>
          <td><?php echo e($item->remarks); ?></td>
          <td><?php echo e($item->reference); ?> </td>
          <?php if($item->hasSourceDoc()): ?>
          <td>
            <a href="<?php echo e(route(userside(). '.media-files.retrieve', $item->getUuidAttribute())); ?>" target="_blank">View</a>
          </td>
          <?php else: ?>
          <td> None </td>
          <?php endif; ?>
          <td class="text-end"><?php echo e(format2Dec($item->vat_input)); ?></td>
          <td class="text-end"><?php echo e(format2Dec($item->vat_output)); ?></td>
          <td><?php echo e(date('M j, Y h:i A', strtotime($item->created_at))); ?></td>
          <td><?php echo e($item->creator?->full_name); ?></td>
          <td class="text-end">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update bank-transactions')): ?>
            <span class="text-nowrap">
              <a class="me-1 edit-record text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#addBankTrans" data-id="<?php echo e($item->vaultInCode); ?>">
                <i class="ti ti-edit"></i>
              </a>
            </span>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('update bank-transactions')): ?>
            <span class="text-nowrap">
              <a class="me-1 edit-record disabled-tbl-action cursor-not-allowed">
                <i class="ti ti-edit"></i>
              </a>
            </span>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete bank-transactions')): ?>
            <a class="delete-record me-1 text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route(userside(). '.bank-transactions.destroy', $item->id)); ?>"><i class="ti ti-trash"></i></a></span>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->denies('delete bank-transactions')): ?>
            <a class="delete-record me-1 disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i></a></span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <tr>
        <td colspan="16" class="text-center" style="padding-top:0;">
          <?php echo $__env->make('_partials.empty-with-add', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </td>
      </tr>
      <?php endif; ?>
    </tbody>
  </table>
  <div class="px-3">
    <?php echo $transactions->render(); ?>

  </div>
  </div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/banking/transactions/table.blade.php ENDPATH**/ ?>