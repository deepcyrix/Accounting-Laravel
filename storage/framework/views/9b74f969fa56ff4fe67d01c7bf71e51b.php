<?php $__env->startSection('title', 'Manage Liquidation Items'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/timeline.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/forms/repeater.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/buttons.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/doc-headers.css')); ?>">
<style type="text/css">
  input::-webkit-outer-spin-button,
  input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }

  /* Firefox */
  input[type=number] {
    -moz-appearance: textfield;
  }
  /*input{}*/
  input {
    height:40px;
    /*padding: 0;*/
    margin-bottom: 2px;
    /*outline: 0;*/
    border-width: 1px;
    border-color: gray;
  }
  input:focus {
    border-color: #1ea1f1;
    border-width: 1px;
  }
  /*input {height:30px;border:0;outline:0;}
  input:focus {outline:none!important;}*/
  textarea {
    width: 314px;
    height: 100px;
  }
  .trlabel {
    text-align: left;
    font-weight: 800;
    font-size: 16px;
  }
  .trstrong {
    text-align: left;
    font-weight: 500;
    font-size: 15px;
  }
  .trline {
    text-align: left;
    font-weight: 500;
    font-size: 16px;
  }
  .trnorm {
    line-height: -10px;
    font-weight: 400;
  }
  .trhead {
    text-align: center;
    font-weight: 600;
    font-size: 16px;
  }
  .cb-custom{
    width: 18px !important;
    height: 18px !important;
    background-size: 18px !important;
    border-width: 4px !important;
    border-radius: 0px !important;
  }
  #organization_logo{
    max-width: 200px;
    width: auto;
    height: auto;
    max-height: 75px
  }
  .alert-container .alert{
    width: 100%;
  }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <!-- statuses -->
        <div class="row m-0 p-0">
          <div class="col-12 text-center">
          </div>
        </div>
        <!-- /statuses -->
        <div class="card card-lg">
          <div class="card-body p-3" id="form-printable">
            <?php echo $__env->make('_partials.displays.org-info', ['organization' => $organization], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <div class="row">
              <div class="col-3">
              </div>
              <div class="col-6 text-center">
                <h1 style="font-weight:800">CASH ADVANCE FORM</h1>
              </div>
              <div class="col-3">
              </div>
            </div>
            <div class="row">
              <div class="col-4">
              </div>
              <div class="col-4">
              </div>
              <div class="col-4 text-right">
                 <strong class="trlabel">CALF No. <?php echo e($advanceEntry->code); ?></strong>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-1"></div>
              <div class="col-10">
                <div class="card-table table-responsive">
                  <table class="table table-bordered table-vcenter" style="border-color:black;">
                    <tbody>
                      <tr>
                        <td class="col-4 trlabel ps-2">Requested By:</td>
                        <td class="col-8 p-1">
                          <?php echo e($advanceEntry->requestor); ?>

                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Request Date:</td>
                        <td class="col-8 p-1">
                          <?php echo e(date('M d, Y', strtotime($advanceEntry->request_date))); ?>

                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Purpose:</td>
                        <td class="col-8 p-1">
                          <?php echo e($advanceEntry->purpose); ?>

                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Budget Amount:</td>
                        <td class="col-8 p-1">
                          <?php echo e(monefy($advanceEntry->budget_amt, getDocSymbol($advanceEntry))); ?>

                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-1"></div>
            </div>

            <hr>
            <form id="lq-form" class="needs-validation" action="<?php echo e(route('portal.liquidations.store')); ?>" method="POST" enctype="multipart/form-data">
              <?php echo csrf_field(); ?>
              <input type="hidden" name="ca_code" value="<?php echo e($advanceEntry->code); ?>">
              <div class="row mb-3" id="liquidation-table">
                <div class="col-3">
                </div>
                <div class="col-6 text-center">
                  <h1 style="font-weight:800">LIQUIDATION FORM</h1>
                </div>
                <div class="col-3">
                </div>
                <div class="col-1"></div>
                <div class="col-10">
                  <div class="card-table table-responsive">
                    <table class="table table-bordered table-vcenter" style="border-color:black;">
                      <tbody>
                        <tr>
                          <td class="col-12 lqitem-repeater repeater m-0 pb-0 pt-1">
                            <div data-repeater-list="lq_item_group">
                              <div class="row mt-1 mb-1">
                                <div class="col-4 trlabel ps-2 pt-1">Liquidation Breakdown:</div>
                                <div class="col-8 mb-1">
                                  <button class="btn btn-sm-new-variation btn-outline-primary" type="button" data-repeater-create><i class="ti ti-code-plus me-1"></i>Add Liquidation Item</button>
                                </div>
                              </div>
                              <div class="row mb-1 template-row repeater" data-repeater-item style="display:none;">
                                <hr class="mb-1 mt-1">
                                <div class="col-md-11 col-11">
                                  <div class="row mb-1">
                                    <div class="col-3">
                                      <div class="form-floating mb-3">
                                        <input type="text" class="form-control lq_budget_item <?php $__errorArgs = ['lq_budget_item'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="lq_budget_item" autocomplete="off" required>
                                        <label for="lq_budget_item" class="form-label required">Budget Item</label>
                                        <?php $__errorArgs = ['lq_budget_item'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="invalid-feedback" role="alert">
                                              <strong><?php echo e($message); ?></strong>
                                            </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                    </div>
                                    <div class="col-6">
                                      <div class="form-floating mb-3">
                                        <input type="text" class="form-control lq_purpose <?php $__errorArgs = ['lq_purpose'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="lq_purpose" autocomplete="off" required>
                                        <label for="lq_purpose" class="form-label required">Purpose</label>
                                        <?php $__errorArgs = ['lq_purpose'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="invalid-feedback" role="alert">
                                              <strong><?php echo e($message); ?></strong>
                                            </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                    </div>
                                    <div class="col-3">
                                      <div class="form-floating mb-3">
                                        <input type="date" class="form-control lq_date <?php $__errorArgs = ['lq_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="lq_date" value="<?php echo e(date('Y-m-d')); ?>" autocomplete="off" required>
                                        <label for="lq_date" class="form-label required">Date</label>
                                        <?php $__errorArgs = ['lq_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="invalid-feedback" role="alert">
                                              <strong><?php echo e($message); ?></strong>
                                            </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="row">
                                    <div class="col-3">
                                      <div class="form-floating input-icon mb-3">
                                        <span class="input-icon-addon mt-3" style="width:10px;">
                                            <?php echo e(getCurrencySymbol()); ?>

                                          </span>
                                        <input type="text" class="maskedInput form-control lq_budget_amtx <?php $__errorArgs = ['lq_budget_amt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" data-hidden-input="lq_budget_amt" value="0.00" required>
                                        <input type="hidden" id="lq_budget_amt" name="lq_budget_amt" class="lq_budget_amt" />
                                        <label for="lq_budget_amt" class="form-label required">Budget Amount</label>
                                        <?php $__errorArgs = ['lq_budget_amt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="invalid-feedback" role="alert">
                                              <strong><?php echo e($message); ?></strong>
                                            </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                    </div>
                                    <div class="col-3">
                                      <div class="form-floating input-icon mb-3">
                                        <span class="input-icon-addon mt-3" style="width:10px;">
                                            <?php echo e(getCurrencySymbol()); ?>

                                          </span>
                                        <input type="text" class="maskedInput form-control lq_actual_amtx <?php $__errorArgs = ['lq_actual_amt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="0.00" data-hidden-input="lq_actual_amt" autocomplete="off" required>
                                        <input type="hidden" id="lq_actual_amt" name="lq_actual_amt" class="lq_actual_amt" />
                                        <label for="lq_actual_amt" class="form-label required">Actual Amount</label>
                                        <?php $__errorArgs = ['lq_actual_amt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="invalid-feedback" role="alert">
                                              <strong><?php echo e($message); ?></strong>
                                            </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                    </div>
                                    <div class="col-3">
                                      <div class="form-floating mb-3">
                                        <input type="text" class="form-control lq_supplier <?php $__errorArgs = ['lq_supplier'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="lq_supplier" autocomplete="off" required>
                                        <label for="lq_supplier" class="form-label required">Supplier</label>
                                        <?php $__errorArgs = ['lq_supplier'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="invalid-feedback" role="alert">
                                              <strong><?php echo e($message); ?></strong>
                                            </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                    </div>
                                    <div class="col-3">
                                      <div class="form-floating mb-3">
                                        <input type="text" class="form-control lq_ref <?php $__errorArgs = ['lq_ref'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="lq_ref" autocomplete="off" value="<?php echo e(old('lq_ref')); ?>" required>
                                        <label for="lq_ref" class="form-label required">Reference No.</label>
                                        <?php $__errorArgs = ['lq_ref'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="invalid-feedback" role="alert">
                                              <strong><?php echo e($message); ?></strong>
                                            </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                    </div>
                                    <div class="col-12">
                                      <div class="form-floating mb-3">
                                        <input type="file" class="form-control lq_attachment <?php $__errorArgs = ['lq_attachment'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="lq_attachment" autocomplete="off" accept="image/png, image/jpeg, .pdf" required>
                                        <label for="lq_attachment" class="form-label required">Attachment</label>
                                        <?php $__errorArgs = ['lq_attachment'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="invalid-feedback" role="alert">
                                              <strong><?php echo e($message); ?></strong>
                                            </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                                <div class="col-md-1 col-1">
                                  <button class="btn btn-icon btn-ghost-danger lq-item-delete" type="button" data-bs-toggle="modal" data-bs-target="#modal-repeater-delete" data-repeater-delete>
                                    <i class="ti ti-trash icon"></i>
                                  </button>
                                </div>
                              </div>
                              <?php $__empty_1 = true; $__currentLoopData = $advanceEntry->liquidations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                              <div class="row repeater" data-repeater-item>
                                <input type="hidden" name="lq_id" value="<?php echo e($lq->id); ?>">
                                <div class="col-md-11 col-11">
                                  <div class="row mb-1">
                                    <div class="col-3">
                                      <div class="form-floating mb-3">
                                        <input type="text" class="form-control lq_budget_item <?php $__errorArgs = ['lq_budget_item'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="lq_item_group[<?php echo e($loop->iteration); ?>][lq_budget_item]" value="<?php echo e($lq->budget_item); ?>" autocomplete="off" readonly>
                                        <label for="lq_budget_item" class="form-label required">Budget Item</label>
                                        <?php $__errorArgs = ['lq_budget_item'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="invalid-feedback" role="alert">
                                              <strong><?php echo e($message); ?></strong>
                                            </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                    </div>
                                    <div class="col-6">
                                      <div class="form-floating mb-3">
                                        <input type="text" class="form-control lq_purpose <?php $__errorArgs = ['lq_purpose'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="lq_item_group[<?php echo e($loop->iteration); ?>][lq_purpose]" value="<?php echo e($lq->purpose); ?>" autocomplete="off" readonly>
                                        <label for="lq_purpose" class="form-label required">Purpose</label>
                                        <?php $__errorArgs = ['lq_purpose'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="invalid-feedback" role="alert">
                                              <strong><?php echo e($message); ?></strong>
                                            </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                    </div>
                                    <div class="col-3">
                                      <div class="form-floating mb-3">
                                        <input type="date" class="form-control lq_date <?php $__errorArgs = ['lq_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="lq_item_group[<?php echo e($loop->iteration); ?>][lq_date]" value="<?php echo e(old("lq_item_group.{$loop->iteration}.lq_date", $lq->date ? date('Y-m-d', strtotime($lq->date)): date('Y-m-d'))); ?>" autocomplete="off" required>
                                        <label for="lq_date" class="form-label required">Date</label>
                                        <?php $__errorArgs = ['lq_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="invalid-feedback" role="alert">
                                              <strong><?php echo e($message); ?></strong>
                                            </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="row">
                                    <div class="col-3">
                                      <div class="form-floating input-icon mb-3">
                                        <span class="input-icon-addon mt-3" style="width:10px;">
                                            <?php echo e(getCurrencySymbol()); ?>

                                          </span>
                                        <input type="text" class="maskedInput form-control lq_budget_amtx <?php $__errorArgs = ['lq_budget_amt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" data-hidden-input="lq_budget_amt" value="<?php echo e($lq->budget_amt); ?>" autocomplete="off" readonly>
                                        <input type="hidden" id="lq_budget_amt" name="lq_item_group[<?php echo e($loop->iteration); ?>][lq_budget_amt]" class="lq_budget_amt" />
                                        <label for="lq_budget_amt" class="form-label required">Budget Amount</label>
                                        <?php $__errorArgs = ['lq_budget_amt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="invalid-feedback" role="alert">
                                              <strong><?php echo e($message); ?></strong>
                                            </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                    </div>
                                    <div class="col-3">
                                      <div class="form-floating input-icon mb-3">
                                        <span class="input-icon-addon mt-3" style="width:10px;">
                                            <?php echo e(getCurrencySymbol()); ?>

                                          </span>
                                        <input type="text" class="maskedInput form-control lq_actual_amtx <?php $__errorArgs = ['lq_actual_amt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" data-hidden-input="lq_actual_amt" value="<?php echo e(old("lq_item_group.{$loop->iteration}.lq_actual_amt", $lq->actual_amt ?? '0.00')); ?>" autocomplete="off">
                                        <input type="hidden" id="lq_actual_amt" name="lq_item_group[<?php echo e($loop->iteration); ?>][lq_actual_amt]" class="lq_actual_amt" />
                                        <label for="lq_actual_amt" class="form-label required">Actual Amount</label>
                                        <?php $__errorArgs = ['lq_actual_amt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="invalid-feedback" role="alert">
                                              <strong><?php echo e($message); ?></strong>
                                            </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                    </div>
                                    <div class="col-3">
                                      <div class="form-floating mb-3">
                                        <input type="text" class="form-control lq_supplier <?php $__errorArgs = ['lq_supplier'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="lq_item_group[<?php echo e($loop->iteration); ?>][lq_supplier]" value="<?php echo e(old("lq_item_group.{$loop->iteration}.lq_supplier", $lq->supplier)); ?>" autocomplete="off">
                                        <label for="lq_supplier" class="form-label required">Supplier</label>
                                        <?php $__errorArgs = ['lq_supplier'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="invalid-feedback" role="alert">
                                              <strong><?php echo e($message); ?></strong>
                                            </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                    </div>
                                    <div class="col-3">
                                      <div class="form-floating mb-3">
                                        <input type="text" class="form-control lq_ref <?php $__errorArgs = ['lq_ref'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="lq_item_group[<?php echo e($loop->iteration); ?>][lq_ref]" value="<?php echo e(old("lq_item_group.{$loop->iteration}.lq_ref", $lq->ref_no ?? '')); ?>" autocomplete="off">
                                        <label for="lq_ref" class="form-label required">Reference No.</label>
                                        <?php $__errorArgs = ['lq_ref'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="invalid-feedback" role="alert">
                                              <strong><?php echo e($message); ?></strong>
                                            </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                    </div>
                                    <div class="col-12">
                                      <?php if($lq->attachment != null): ?>
                                        <?php
                                          $arrFile = explode('/', $lq->attachment);
                                        ?>
                                        <small class="text-muted">Existing File: <?php echo e($arrFile[5]); ?>. <b>Upload below to replace file.</b></small>
                                      <?php endif; ?>
                                      <div class="form-floating mb-3">
                                        <input type="file" class="form-control lq_attachment <?php $__errorArgs = ['lq_attachment'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="lq_item_group[<?php echo e($loop->iteration); ?>][lq_attachment]" autocomplete="off" accept="image/png, image/jpeg, .pdf">
                                        <label for="lq_attachment" class="form-label required">Attachment</label>
                                        <?php $__errorArgs = ['lq_attachment'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="invalid-feedback" role="alert">
                                              <strong><?php echo e($message); ?></strong>
                                            </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                                <div class="col-md-1 col-1">
                                  <button class="btn btn-icon btn-ghost-danger lq-item-delete" type="button" data-bs-toggle="modal" data-bs-target="#modal-repeater-delete" data-repeater-delete>
                                    <i class="ti ti-trash icon"></i>
                                  </button>
                                </div>
                                <?php if(!$loop->last): ?>
                                <hr class="mb-1 mt-1">
                                <?php endif; ?>
                              </div>
                              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                              <div class="row mb-1 repeater" data-repeater-item>
                                <hr class="mb-1 mt-1">
                                <div class="col-md-11 col-11">
                                  <div class="row mb-1">
                                    <div class="col-3">
                                      <div class="form-floating mb-3">
                                        <input type="text" class="form-control lq_budget_item <?php $__errorArgs = ['lq_budget_item'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="lq_budget_item"autocomplete="off">
                                        <label for="lq_budget_item" class="form-label required">Budget Item</label>
                                        <?php $__errorArgs = ['lq_budget_item'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="invalid-feedback" role="alert">
                                              <strong><?php echo e($message); ?></strong>
                                            </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                    </div>
                                    <div class="col-6">
                                      <div class="form-floating mb-3">
                                        <input type="text" class="form-control lq_purpose <?php $__errorArgs = ['lq_purpose'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="lq_purpose" autocomplete="off">
                                        <label for="lq_purpose" class="form-label required">Purpose</label>
                                        <?php $__errorArgs = ['lq_purpose'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="invalid-feedback" role="alert">
                                              <strong><?php echo e($message); ?></strong>
                                            </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                    </div>
                                    <div class="col-3">
                                      <div class="form-floating mb-3">
                                        <input type="date" class="form-control lq_date <?php $__errorArgs = ['lq_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="lq_date" value="<?php echo e(date('Y-m-d')); ?>" autocomplete="off">
                                        <label for="lq_date" class="form-label required">Date</label>
                                        <?php $__errorArgs = ['lq_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="invalid-feedback" role="alert">
                                              <strong><?php echo e($message); ?></strong>
                                            </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="row">
                                    <div class="col-3">
                                      <div class="form-floating input-icon mb-3">
                                        <span class="input-icon-addon mt-3" style="width:10px;">
                                            <?php echo e(getCurrencySymbol()); ?>

                                          </span>
                                          <input type="text" class="maskedInput form-control lq_budget_amtx <?php $__errorArgs = ['lq_budget_amt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" data-hidden-input="lq_budget_amt" autocomplete="off">
                                          <input type="hidden" id="lq_budget_amt" name="lq_budget_amt" class="lq_budget_amt" />
                                        <label for="lq_budget_amt" class="form-label required">Budget Amount</label>
                                        <?php $__errorArgs = ['lq_budget_amt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="invalid-feedback" role="alert">
                                              <strong><?php echo e($message); ?></strong>
                                            </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                    </div>
                                    <div class="col-3">
                                      <div class="form-floating input-icon mb-3">
                                        <span class="input-icon-addon mt-3" style="width:10px;">
                                            <?php echo e(getCurrencySymbol()); ?>

                                          </span>
                                        <input type="text" class="maskedInput form-control lq_actual_amtx <?php $__errorArgs = ['lq_actual_amt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" data-hidden-input="lq_actual_amt" autocomplete="off">
                                        <input type="hidden" id="lq_actual_amt" name="lq_actual_amt" class="lq_actual_amt" />
                                        <label for="lq_actual_amt" class="form-label required">Actual Amount</label>
                                        <?php $__errorArgs = ['lq_actual_amt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="invalid-feedback" role="alert">
                                              <strong><?php echo e($message); ?></strong>
                                            </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                    </div>
                                    <div class="col-3">
                                      <div class="form-floating mb-3">
                                        <input type="text" class="form-control lq_supplier <?php $__errorArgs = ['lq_supplier'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="lq_supplier" autocomplete="off">
                                        <label for="lq_supplier" class="form-label required">Supplier</label>
                                        <?php $__errorArgs = ['lq_supplier'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="invalid-feedback" role="alert">
                                              <strong><?php echo e($message); ?></strong>
                                            </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                    </div>
                                    <div class="col-3">
                                      <div class="form-floating mb-3">
                                        <input type="text" class="form-control lq_ref <?php $__errorArgs = ['lq_ref'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="lq_ref" autocomplete="off">
                                        <label for="lq_ref" class="form-label required">Reference No.</label>
                                        <?php $__errorArgs = ['lq_ref'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="invalid-feedback" role="alert">
                                              <strong><?php echo e($message); ?></strong>
                                            </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                    </div>
                                    <div class="col-12">
                                      <div class="form-floating mb-3">
                                        <input type="file" class="form-control lq_attachment <?php $__errorArgs = ['lq_attachment'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="lq_attachment" autocomplete="off" accept="image/png, image/jpeg, .pdf">
                                        <label for="lq_attachment" class="form-label required">Attachment</label>
                                        <?php $__errorArgs = ['lq_attachment'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="invalid-feedback" role="alert">
                                              <strong><?php echo e($message); ?></strong>
                                            </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                                <div class="col-md-1 col-1">
                                  <button class="btn btn-icon btn-ghost-danger lq-item-delete" type="button" data-bs-toggle="modal" data-bs-target="#modal-repeater-delete" data-repeater-delete>
                                    <i class="ti ti-trash icon"></i>
                                  </button>
                                </div>
                              </div>
                              <?php endif; ?>
                            </div>
                            <div class="mt-1 mb-2">
                              <input type="hidden" name="ca_actual_amt" id="ca_actual_amt" value="<?php echo e($advanceEntry->actual_amt ?? 0); ?>">
                              <input type="hidden" name="ca_budget_amt" id="ca_budget_amt" value="<?php echo e($advanceEntry->budget_amt ?? 0); ?>">
                              
                              <strong>Total Budget Amount:</strong>
                              <strong id="ca_budget_breakdown"><span class="text-success me-1">&nbsp;<?php echo e(monefy($advanceEntry->liquidations()->count() > 0 ? $advanceEntry->budget_amt : 0, getDocSymbol($advanceEntry))); ?></span><i class="ti ti-checks text-success"></i></strong>
                              <strong>Total Actual Amount:</strong>
                              <strong id="ca_amt_breakdown"><span class="text-success me-1">&nbsp;<?php echo e(monefy($advanceEntry->actual_amt, getDocSymbol($advanceEntry))); ?></span><i class="ti ti-checks text-success"></i></strong>
                              <small id="ca_amt_msg"></small>
                            </div>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
                <div class="col-1"></div>
              </div>
            </form>
          </div>
        </div>
      </div>

      <div class="col-lg-3">
        <div class="alert-container d-flex justify-content-end p-0 m-0" id="alert-con">
          <?php echo $__env->make('_partials.error-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          <?php echo $__env->make('_partials.warning-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          <?php echo $__env->make('_partials.danger-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          <?php echo $__env->make('_partials.info-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
        <div class="card border-0 mb-3">
          <div class="card-body row m-1">
            <div class="col-12">
              <div class="d-grid gap-2">
                <button id="lq-submit" class="btn btn-primary">
                  <i class="ti ti-send icon"></i> Submit Liquidation</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
  <?php echo $__env->make('_partials.modals.repeater-delete', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?php echo e(asset('doi/js/vendors/jquery.repeater.min.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.amount-masking-repeater-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<script type="text/javascript">
  if ($(".lqitem-repeater").length) {
    $(".lqitem-repeater").repeater({
      isFirstItemUndeletable: false,
      show: function () {
        $(this).find(".lq_budget_amtx").val('0.00');
        $(this).slideDown();
      },
      hide: function(deleteElement) {
        document.getElementById('repeater-delete').addEventListener('click', function(){
          deleteElement();
          $(".lq_budget_amtx").trigger("change");
          $(".lq_actual_amtx").trigger("change");
        })
      }
    });
  }
</script>
<script type="text/javascript">
  var totalActualAmt = $('#ca_actual_amt');
  var totalText = $('#ca_amt_breakdown');
  var repeater = $(".lqitem-repeater");
  repeater.on("change", ".lq_actual_amtx", function () {
    var total = 0;
    var formatter = new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'PHP',
    });
    repeater.find(".lq_actual_amt").each(function () {
        if (!isNaN(this.value) && this.value.length != 0) {
          total += parseFloat(this.value);
        }
     });
    totalActualAmt.val(total);
    totalText.html('<span class="text-success me-1">' + formatter.format(total) + '</span><i class="ti ti-checks text-success"></i>');
    compareMsg();
  });
  repeater.on("change", ".lq_budget_amtx", function () {
    var budgetTotal = 0;
    var formatter = new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'PHP',
    });
    repeater.find(".lq_budget_amt").each(function () {
      if (!isNaN(this.value) && this.value.length != 0) {
        budgetTotal += parseFloat(this.value);
      }
    });
    $('#ca_budget_amt').val(budgetTotal);
    $('#ca_budget_breakdown').html('<span class="text-success me-1">' + formatter.format(budgetTotal) + '</span><i class="ti ti-checks text-success"></i>');
  });
</script>
  <script type="text/javascript" defer>
    $('#lq-reset').click(function(event) {
      event.preventDefault();
      let alert = document.getElementById("alert-success")
      alert.classList.remove("d-none");
      document.getElementById("success-msg").innerHTML = response.message;
      setTimeout(function() {
        alert.classList.add('fade-out');
      }, 1100);
      $("#lq-form")[0].reset();
    });

    $('#lq-submit').click(function() {
      var totalActual = parseFloat($('#ca_actual_amt').val());
      var totalBudget = <?php echo e($advanceEntry->budget_amt); ?>;
      var total = $('#ca_budget_amt').val();
      //remove repeater template row
      $('.lqitem-repeater [data-repeater-item]:first :input').prop('disabled', true);

      if(totalActual < 0){
        flashAlert('Budget amount must be greater than zero.');
      } else {
        $("#lq-form")[0].submit();
      }
    });
  </script>
  <script type="text/javascript">
    function compareMsg(){
      var formatter = new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'PHP',
      });
      var totalActualAmt = $('#ca_actual_amt').val();
      var totalBudget = <?php echo e($advanceEntry->budget_amt); ?>;
      var totalmsg = $('#ca_amt_msg');

      if(totalActualAmt == totalBudget){
        totalmsg.html('<strong>Liquidation breakdown</strong> matched with <strong>total budget amount</strong>.');
      } else {
        if(totalActualAmt > totalBudget){
          var xdiff1 = parseFloat(totalActualAmt) - parseFloat(totalBudget);
          totalmsg.html('Cash to <span class="text-danger">reimburse: ' + formatter.format(Math.abs(xdiff1)) + '</span>.');
        } else {
          var xdiff2 = parseFloat(totalActualAmt) - parseFloat(totalBudget);
          totalmsg.html('Cash to <span class="text-success">return: ' + formatter.format(Math.abs(xdiff2)) + '</span>.');
        }
      }
    }
  </script>
<?php if(old('lq_item_group')): ?>
  <script>
    function addLqForm(index, budget_item, purpose, date, formatted_budget_amount, budget_amount, formatted_actual_amount, actual_amount, supplier, reference_no) {
      return `
      <div class="row mb-1 repeater" data-repeater-item>
        <hr class="mb-1 mt-1">
        <div class="col-md-11 col-11">
          <div class="row mb-1">
            <div class="col-3">
              <div class="form-floating mb-3">
                <input type="text" class="form-control lq_budget_item <?php $__errorArgs = ['lq_budget_item'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="${budget_item}" name="lq_item_group[${index}][lq_budget_item]" autocomplete="off">
                <label for="lq_budget_item" class="form-label required">Budget Item</label>
                <?php $__errorArgs = ['lq_budget_item'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="invalid-feedback" role="alert">
                      <strong><?php echo e($message); ?></strong>
                    </span>
                  <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
            </div>
            <div class="col-6">
              <div class="form-floating mb-3">
                <input type="text" class="form-control lq_purpose <?php $__errorArgs = ['lq_purpose'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="${purpose}" name="lq_item_group[${index}][lq_purpose]" autocomplete="off">
                <label for="lq_purpose" class="form-label required">Purpose</label>
                <?php $__errorArgs = ['lq_purpose'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="invalid-feedback" role="alert">
                      <strong><?php echo e($message); ?></strong>
                    </span>
                  <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
            </div>
            <div class="col-3">
              <div class="form-floating mb-3">
                <input type="date" class="form-control lq_date <?php $__errorArgs = ['lq_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="lq_item_group[${index}][lq_date]" value="${date}" autocomplete="off">
                <label for="lq_date" class="form-label required">Date</label>
                <?php $__errorArgs = ['lq_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="invalid-feedback" role="alert">
                      <strong><?php echo e($message); ?></strong>
                    </span>
                  <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-3">
              <div class="form-floating input-icon mb-3">
                <span class="input-icon-addon mt-3" style="width:10px;">
                    <?php echo e(getCurrencySymbol()); ?>

                  </span>
                  <input type="text" class="maskedInput form-control lq_budget_amtx <?php $__errorArgs = ['lq_budget_amt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="${formatted_budget_amount}"  data-hidden-input="lq_budget_amt" autocomplete="off">
                  <input type="hidden" id="lq_budget_amt" name="lq_item_group[${index}][lq_budget_amt]" value="${budget_amount}" class="lq_budget_amt" />
                <label for="lq_budget_amt" class="form-label required">Budget Amount</label>
                <?php $__errorArgs = ['lq_budget_amt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="invalid-feedback" role="alert">
                      <strong><?php echo e($message); ?></strong>
                    </span>
                  <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
            </div>
            <div class="col-3">
              <div class="form-floating input-icon mb-3">
                <span class="input-icon-addon mt-3" style="width:10px;">
                    <?php echo e(getCurrencySymbol()); ?>

                  </span>
                <input type="text" class="maskedInput form-control lq_actual_amtx <?php $__errorArgs = ['lq_actual_amt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="${formatted_actual_amount}" data-hidden-input="lq_actual_amt" autocomplete="off">
                <input type="hidden" id="lq_actual_amt" name="lq_item_group[${index}][lq_actual_amt]" value="${actual_amount}" class="lq_actual_amt" />
                <label for="lq_actual_amt" class="form-label required">Actual Amount</label>
                <?php $__errorArgs = ['lq_actual_amt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="invalid-feedback" role="alert">
                      <strong><?php echo e($message); ?></strong>
                    </span>
                  <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
            </div>
            <div class="col-3">
              <div class="form-floating mb-3">
                <input type="text" class="form-control lq_supplier <?php $__errorArgs = ['lq_supplier'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="${supplier}" name="lq_item_group[${index}][lq_supplier]" autocomplete="off">
                <label for="lq_supplier" class="form-label required">Supplier</label>
                <?php $__errorArgs = ['lq_supplier'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="invalid-feedback" role="alert">
                      <strong><?php echo e($message); ?></strong>
                    </span>
                  <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
            </div>
            <div class="col-3">
              <div class="form-floating mb-3">
                <input type="text" class="form-control lq_ref <?php $__errorArgs = ['lq_ref'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="${reference_no}" name="lq_item_group[${index}][lq_ref]" autocomplete="off">
                <label for="lq_ref" class="form-label required">Reference No.</label>
                <?php $__errorArgs = ['lq_ref'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="invalid-feedback" role="alert">
                      <strong><?php echo e($message); ?></strong>
                    </span>
                  <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
            </div>
            <div class="col-12">
              <div class="form-floating mb-3">
                <input type="file" class="form-control lq_attachment <?php $__errorArgs = ['lq_attachment'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="lq_item_group[${index}][lq_attachment]" autocomplete="off" accept="image/png, image/jpeg, .pdf">
                <label for="lq_attachment" class="form-label required">Attachment</label>
                <?php $__errorArgs = ['lq_attachment'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="invalid-feedback" role="alert">
                      <strong><?php echo e($message); ?></strong>
                    </span>
                  <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-1 col-1">
          <button class="btn btn-icon btn-ghost-danger lq-item-delete" type="button" data-bs-toggle="modal" data-bs-target="#modal-repeater-delete" data-repeater-delete>
            <i class="ti ti-trash icon"></i>
          </button>
        </div>
      </div>
      `;
    }

    <?php if(($lqCount = $advanceEntry->liquidations->count()) > 0 && $lqCount < count(old('lq_item_group', []))): ?>
      var form = $('#lq-form').find('[data-repeater-list="lq_item_group"]');
      <?php $__currentLoopData = old('lq_item_group'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if($loop->iteration <= $lqCount): ?>
          <?php continue; ?>
        <?php endif; ?>

        form.append(addLqForm(
          <?php echo e($loop->iteration); ?>,
          '<?php echo e($group['lq_budget_item']); ?>',
          '<?php echo e($group['lq_purpose']); ?>',
          '<?php echo e($group['lq_date']); ?>',
          '<?php echo e(format2Dec($group['lq_budget_amt'])); ?>',
          '<?php echo e($group['lq_budget_amt']); ?>',
          '<?php echo e(format2Dec($group['lq_actual_amt'])); ?>',
          '<?php echo e($group['lq_actual_amt']); ?>',
          '<?php echo e($group['lq_supplier']); ?>',
          '<?php echo e($group['lq_ref']); ?>'
        ))
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php elseif($advanceEntry->liquidations->count() == 0): ?>
      var form = $('#lq-form').find('[data-repeater-list="lq_item_group"]');
      form.find('[data-repeater-item]:visible').remove();
      <?php $__currentLoopData = old('lq_item_group'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        form.append(addLqForm(
          <?php echo e($loop->iteration); ?>,
          '<?php echo e($group['lq_budget_item']); ?>',
          '<?php echo e($group['lq_purpose']); ?>',
          '<?php echo e($group['lq_date']); ?>',
          '<?php echo e(format2Dec($group['lq_budget_amt'])); ?>',
          '<?php echo e($group['lq_budget_amt']); ?>',
          '<?php echo e(format2Dec($group['lq_actual_amt'])); ?>',
          '<?php echo e($group['lq_actual_amt']); ?>',
          '<?php echo e($group['lq_supplier']); ?>',
          '<?php echo e($group['lq_ref']); ?>'
        ))
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
    $('.lq_budget_amtx').trigger('change');
    $('.lq_actual_amtx').trigger('change');
  </script>
  <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/outflows/cash-advances/liquidize.blade.php ENDPATH**/ ?>