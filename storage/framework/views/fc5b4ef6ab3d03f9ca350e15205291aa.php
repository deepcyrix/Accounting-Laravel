<?php $__env->startSection('title', $organization->name. ' Project Details'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/forms/repeater.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/buttons.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/modals.css')); ?>">
<link href="<?php echo e(asset('doi/css/styles/forms/form-elements.css')); ?>" rel="stylesheet"/>

<style type="text/css">
  .dtheader {
    background: #f4f7fa !important;
    color: var(--tblr-primary) !important;
  }
  tr.sub-tblheader > th {
    background: transparent !important;
  }
  i.label-icon {
    color: #cbcbca;
    font-size: 1.2em;
  }
  .label-secondary {
    color: #797878;
    font-weight: 500;
  }
  .contract-summary {
    /*border-top: 1px dashed #cbcbca;
    border-bottom: 1px dashed #cbcbca;*/
    border: 1px dashed #cbcbca;
    border-radius: 5px;
  }
  .contract-stat-marker {
    font-size: 0.65em;
  }
  .valign-top {
    vertical-align: top;
  }
  .mid-dot {
    color: #cbcbca;
    font-size: 0.6em;
  }
  #tbl-billing-payment thead {
    border-bottom-width: 3px !important;
  }
  #tbl-billing-payment .total-billed th {
    background: #f4f7fa !important;
  }
  #tbl-billing-payment .draft-section td {
    font-style: italic;
  }
  .col-billing,
  .col-payment {
    border-right: 2px solid #000;
}
.truncate{
  width: 250px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.truncate.truncated {
    white-space: initial;
    height: auto;
}
.truncate.truncated .truncate-toggle{
  display: none;
}
.truncate-toggle{
  cursor: pointer;
}
.alert-container .alert{
    width: 448px;
    margin-bottom: 0px;
  }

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

  .table-scroll th:nth-child(1),
  .table-scroll td:nth-child(1) {
    position: -webkit-sticky;
    position: sticky;
    left: 0;
    z-index: 10;
    border-right: 0px solid #ccd6e6;
    color: #2487c8;
    font-weight: normal;
    background: white;
    box-shadow: rgba(17, 17, 26, 0.1) 1px 0px 5px;
    padding-right: 2em;
  }
  .td-term{
    max-width: 200px;
    word-wrap: break-word; 
    overflow-wrap: break-word;
    white-space: normal;
  }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header-actions'); ?>
<div class="col-auto ms-auto">
  <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
    <?php echo $__env->make('_partials.error-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_partials.warning-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_partials.danger-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_partials.info-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
  <div class="card">
    <div class="row g-0">
      <div class="col-2 d-md-block border-end">
        <?php echo $__env->make('portal.organization._partials.masterlist-sidemenu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
      <div class="col d-flex flex-column mb-5">
        <div class="card-body">
          <div class="row mb-3">
            <div class="col-lg-3 mb-4">
              <div id="proj-info" class="card">
                <div class="d-flex mb-1">
                  <div class="pt-3 ps-3">
                    <h2 class="mb-0"><?php echo e(strtoupper($project->name)); ?></h2>
                    <div class="badge badge-link bg-muted-lt text-capitalize label-secondary">
                      #PRJ<?php echo e($project->code); ?>

                    </div>
                  </div>
                  <div class="ms-auto text-end pt-1 pe-1">
                    <div class="dropdown">
                      <a href="#" class="btn btn-ghost-primary px-1" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="ti ti-dots-vertical fs-2"></i>
                      </a>
                      <div class="dropdown-menu dropdown-menu-end">
                        <a href="#" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modal-edit-project"><i class="ti ti-pencil icon me-2"></i>Edit</a>
                        <a href="#" class="dropdown-item text-danger">
                          <span class="text-danger"><i class="ti ti-trash icon me-2"></i>Delete Project</span></a>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="mb-4 ps-3">
                  <table>
                    <tbody class="valign-top">
                      <tr data-bs-toggle="tooltip" data-bs-placement="top" title="Project Status">
                        <td><i class="ti ti-activity icon text-muted me-3"></i></td>
                        <td>
                          <?php if($project->status): ?>
                            <span class="badge bg-<?php echo e(projectBadge($project->status)); ?> text-capitalize fw-normal fs-6"><?php echo e(kebabToWords($project->status)); ?></span>
                          <?php endif; ?>
                        </td>
                      </tr>
                      <tr data-bs-toggle="tooltip" data-bs-placement="top" title="Project Lead">
                        <td><i class="ti ti-user-cog icon text-muted me-3"></i></td>
                        <td>
                          <?php echo $project->lead?? '<span class="disabled-tbl-action"><i>Project Lead</i></span>'; ?>

                        </td>
                      </tr>
                      <tr data-bs-toggle="tooltip" data-bs-placement="top" title="Project Location">
                        <td><i class="ti ti-map-pin icon text-muted me-3"></i></td>
                        <td>
                          <?php echo $project->location?? '<span class="disabled-tbl-action"><i>Project Location</i></span>'; ?>

                        </td>
                      </tr>
                      <tr data-bs-toggle="tooltip" data-bs-placement="top" title="Project Category">
                        <td><i class="ti ti-tag icon text-muted me-3"></i></td>
                        <td>
                          <?php echo ucwords($project->category)?? '<span class="disabled-tbl-action"><i>Project Category</i></span>'; ?>

                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div class="d-flex mb-3 ps-3">
                  <p class="disabled-tbl-action">
                    <i>
                    <?php echo $project->description?? 'Project Description...'; ?>

                    </i>
                  </p>
                </div>
              </div>
            </div>
            <div class="col-lg-9 mb-4 border-1">
              <div id="contract-info" class="card">
                <div class="row">
                  <div class="col py-3 ps-3 pe-1">
                    <h3>Contract Info</h3>
                    <div class="mb-2">
                      <table>
                        <tr data-bs-toggle="tooltip" data-bs-placement="top" title="Customer">
                          <td><i class="ti ti-user-star icon text-muted me-3"></i></td>
                          <td>
                            <?php if($project->customer): ?>
                              <span class="fs-3"><?php echo e($project->customer?->entry); ?></span>
                            <?php else: ?>
                              <p class="disabled-tbl-action"><i>Customer Name</i></p>
                            <?php endif; ?>
                          </td>
                        </tr>
                      </table>
                    </div>
                    <div class="mb-2">
                      <div id="proj-id" class="mb-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Contract Date">
                        <i class="ti ti-calendar icon text-muted me-3"></i><?php echo e(displayDate($project->contract_date, 'Contract Date')); ?>

                        <span class="text-muted fs-5">(Amended on <?php echo e(displayDate($project->amended_date, 'Amended Date')); ?>)</span>
                      </div>
                    </div>
                    <div class="mb-2">
                      <table>
                        <tr>
                          <td><i class="ti ti-calendar-event icon text-muted me-3"></i></td>
                          <td>
                            <div class="row">
                              <div class="col-auto me-1">
                                <div class="fs-5 mb-1">Start Date</div>
                                <div>
                                  <?php echo $project->start_date ?? '<div class="text-center"><span class="disabled-tbl-action"><i>-</i></span></div>'; ?>

                                </div>
                              </div>
                              <div class="col-auto me-3">
                                <div class="fs-5 mb-1">Expected Completion Date</div>
                                <div>
                                  <?php echo $project->completion_date ?? '<div class="text-center"><span class="disabled-tbl-action"><i>-</i></span></div>'; ?>

                                </div>
                              </div>
                            </div>
                          </td>
                        </tr>
                      </table>
                    </div>
                    <div class="mb-2">
                      <table>
                        <tr class="valign-top" data-bs-toggle="tooltip" data-bs-placement="top" title="Contract Signatories">
                          <td><i class="ti ti-writing-sign icon text-muted me-3"></i></td>
                          <td>
                            <table>
                              <tr class="valign-top">
                                <td><span class="label-secondary me-2">Client:</span></td>
                                <td>
                                  <i><?php echo $project->sig_client?? '<span class="disabled-tbl-action">Contract Signatory</span>'; ?></i>
                                </td>
                              </tr>
                              <tr class="valign-top">
                                <td><span class="label-secondary me-2">Contractor:</span></td>
                                <td>
                                  <i><?php echo $project->sig_contractors ?? '<span class="disabled-tbl-action">Contract Signatory</span>'; ?></i>
                                </td>
                              </tr>
                            </table>
                          </td>
                        </tr>
                      </table>
                    </div>
                    <div class="mb-2">
                      <div class="mb-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Contract Tax Type">
                        <span class="badge badge-outline text-muted text-capitalize fs-6 me-3">Tax</span>
                        <?php echo $project->tax_type ?? '<span class="disabled-tbl-action"><i>Tax Type</i></span>'; ?>

                      </div>
                    </div>
                  </div>
                  <div class="col-7 ps-1 pt-1 pe-1">
                    
                    <?php
                      $percentOfValue = 0;
                      $denominator = $project->amount ?? 1; // Set a default denominator if $project->amount is not set

                      if ($project->invoices->isNotEmpty() && $denominator != 0) {
                          $percentOfValue = ( $invoicesx->sum('ptd') / $denominator) * 100;
                      }

                      $progressClass = 'bg-muted';

                      if ($percentOfValue > 0 && $percentOfValue <= 30) {
                          $progressClass = 'bg-orange';
                      } elseif ($percentOfValue > 30 && $percentOfValue <= 60) {
                          $progressClass = 'bg-yellow';
                      } elseif ($percentOfValue > 60 && $percentOfValue < 100) {
                          $progressClass = 'bg-cyan';
                      } elseif ($percentOfValue >= 100) {
                          $progressClass = 'bg-green';
                      }
                    ?>

                    <div class="row mb-3">
                      <div class="col pt-3">
                        <div class="fs-5 mb-1">Payment Completion</div>
                        <div class="d-flex d-inline align-items-center">
                          <div class="progress progress-xs">
                            <div class="progress-bar <?php echo e($progressClass); ?>" style="width:<?php echo e($percentOfValue); ?>%"></div>
                          </div>
                          
                          <div class="ms-2"><?php echo e($percentOfValue); ?>%</div>
                        </div>
                      </div>
                      <div class="col-auto text-end pb-0 mb-0 pt-0 pe-2">
                        <div class="dropdown">
                          <a href="#" class="btn btn-ghost-primary px-1 mb-0" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="ti ti-dots-vertical fs-2"></i>
                          </a>
                          <div class="dropdown-menu dropdown-menu-end">
                            <a href="#" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modal-edit-contract"><i class="ti ti-pencil icon me-2"></i>Edit</a>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="contract-summary pt-2 mb-3">
                      <div class="d-flex px-3">
                        <span class=" mb-1">Total Contract Price <span class=
                          "text-muted fs-6"><i>(ex. VAT) </i></span>: </span>
                        <span class="fs-3 ms-auto text-end"><?php echo e(monefy($project->exvat ?? '0', getDocSymbol($project))); ?></span>

                        
                      </div>
                      <div class="d-flex px-3">
                        <span class="mb-1">Total Billed:</span>
                        <span class="fs-3 ms-auto text-end">
                          <?php echo e(monefy($invoicesx->sum('total'), getDocSymbol($project))); ?>

                        </span>

                        
                      </div>
                      <div class="d-flex px-3">
                        <span class="mb-1">Total Paid:</span>
                        <span class="fs-3 ms-auto text-end">
                          <?php echo e(monefy($invoicesx->sum('ptd'), getDocSymbol($project))); ?>

                        </span>

                        
                      </div>

                      <div class="table-responsive mt-1">
                        <table class="table card-table table-vcenter text-nowrap border rounded">
                          <thead>
                            <tr>
                              <th class="dtheader"></th>
                              <th class="dtheader text-end py-1">Amount Ex. VAT</th>
                              <th class="dtheader text-end py-1">VAT</th>
                              <th class="dtheader text-end py-1">Total</th>
                            </tr>
                          </thead>
                          <tbody class="fs-5">
                            <tr>
                              <td class="py-1">Contract Price</td>
                              <td class="text-end py-1"><?php echo e($project->exvat ?? '0'); ?></td>
                              <td class="text-end py-1"><?php echo e($project->vat ?? '0'); ?></td>
                              <td class="text-end py-1"><?php echo e($project->amount ?? '0'); ?></td>
                            </tr>
                            <tr>
                              <td class="py-1">Billed</td>
                              <td class="text-end py-1">
                                <?php echo e($invoicesx->sum('subtotal_sales')); ?>

                              </td>
                              <td class="text-end py-1">
                                <?php echo e($invoicesx->sum('vat')); ?>

                              </td>
                              <td class="text-end py-1">
                                <?php echo e($invoicesx->sum('total')); ?>

                              </td>
                            </tr>
                            <tr>
                              <td class="py-1">Paid</td>
                              <td class="text-end py-1">
                                <?php echo e(round($totalPaidEx,2)); ?>

                              </td>
                              <td class="text-end py-1">
                                <?php echo e(round($totalPaidVat,2)); ?>

                              </td>
                              <td class="text-end py-1">
                                <?php echo e($invoicesx->sum('ptd')); ?>

                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                  <div class="col-auto ps-0">
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-12 mb-3">
              <div class="card mb-3">
                <div class="card-header d-flex py-2">
                  <h3 class="card-title">Contract Files</h3>
                  <button class="store-contract btn btn-sm-new-variation btn-outline-primary ms-auto" type="button" data-bs-toggle="modal" data-bs-target="#modal-edit-files">
                    <i class="ti ti-plus fs-3 me-1"></i> Add File
                  </button>
                </div>
                <table class="table card-table table-vcenter">
                  <thead>
                    <tr>
                      <th class="dtheader">Contract No</th>
                      <th class="dtheader">Status</th>
                      <th class="dtheader text-center">File</th>
                      <th class="dtheader">Contract Date</th>
                      <th class="dtheader">Doc Type</th>
                      <th class="dtheader">Date Uploaded</th>
                      <th class="dtheader w-1"></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $project->files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contract): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                      <td>CTR<?php echo e($contract->code); ?></td>
                      <td>
                        <span class="contract-stat-marker badge badge-pill bg-<?php echo e($contract->is_active? 'primary':'secondary'); ?>"><?php echo e($contract->is_active? 'Active': 'Inactive'); ?></span>
                      </td>
                      <td>
                        <a target="_blank" href="<?php echo e(route('portal.media-files.retrieve', $contract->ff_uuid)); ?>" class="card card-sm p-0">
                          <div class="card-body p-2">
                            <div class="row align-items-center">
                              <div class="col-auto">
                                <span class="avatar avatar-sm bg-muted-lt"><i class="ti ti-file-description icon"></i></span>
                              </div>
                              <div class="col ps-1">
                                <span><?php echo e($contract->remarks ?? ''); ?></span>
                                <div class="text-muted fs-5">
                                  <?php echo e(strtoupper(pathinfo($contract->filepath(), PATHINFO_EXTENSION))); ?>

                                  <i class="ti ti-point-filled mid-dot"></i>
                                  <?php echo e(getFileSize($contract->filepath())); ?>

                                </div>
                              </div>
                            </div>
                          </div>
                        </a>
                      </td>
                      <td><?php echo e(date('M d, Y', strtotime($contract->contract_date)) ?? ''); ?></td>
                      <td><?php echo e(ucfirst($contract->type)); ?></td>
                      
                      <td><?php echo e(date('M d, Y', strtotime($contract->created_at)) ?? ''); ?></td>
                      <td class="w-1 p-0">
                        <div class="dropdown">
                          <a href="#" class="btn btn-ghost-primary px-0" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="ti ti-dots-vertical fs-3"></i>
                          </a>
                          <div class="dropdown-menu dropdown-menu-end">
                            <a href="javascript:void(0);" class="dropdown-item update-contract" data-bs-toggle="modal" data-id="<?php echo e($contract->id); ?>" data-bs-target="#modal-edit-files">
                              <i class="ti ti-pencil icon me-2"></i>Edit
                            </a>
                            <a href="javascript:void(0);" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('portal.contract-files.destroy', $contract->id)); ?>">
                              <span class="text-danger"><i class="ti ti-trash icon me-2"></i>Delete</span>
                            </a>
                          </div>
                        </div>
                      </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                      <td colspan="7">
                        <?php echo $__env->make('portal.organization.master-lists.projects.empty-table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      </td>
                    </tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>

            <div class="col-lg-6 mb-3">
              <div class="card mb-3">
                <div class="card-header d-flex py-2">
                  <h3 class="card-title">Contract Payment Terms</h3>
                  <button class="btn btn-sm-new-variation btn-outline-primary ms-auto store-term" type="button" data-bs-toggle="modal" data-bs-target="#modal-edit-terms">
                    <i class="ti ti-plus fs-3 me-1"></i> Add Term
                  </button>
                </div>
                <div class="table-scroll">
                  <table class="table card-table table-responsive table-vcenter">
                    <thead>
                      <tr>
                        <th class="dtheader">Term</th>
                        <th class="dtheader text-end">Percentage</th>
                        <th class="dtheader">Currency</th>
                        <th class="dtheader text-end">Amount</th>
                        <th class="dtheader text-center">Target Billing Date</th>
                        
                        <th class="dtheader text-center">Actions</th>
                      </tr>
                    </thead>
                    <tbody class="entitybody">
                      <?php $__empty_1 = true; $__currentLoopData = $project->terms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $term): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                          <td class="td-term"><?php echo e($term->term); ?></td>
                          <td class="text-end"><?php echo e($term->percentage); ?>%</td>
                          <td style="max-width: 50px;" class="text-end">
                            <?php echo e($term->moneyable?->iso_code ?? 'PHP'); ?>

                          </td>
                          <td style="max-width: 300px;" class="text-end">
                            <?php echo e(accting_format($term->amount)); ?>

                          </td>
                          <td class="text-center"><?php echo e(date('M Y', strtotime($term->target_date))); ?></td>
                          <td class="text-center">
                            <span class="text-nowrap">
                              <a class="me-1 update-term text-decoration-none cursor-pointer" data-id="<?php echo e($term->id); ?>" data-bs-toggle="modal" data-bs-target="#modal-edit-terms" role="button">
                                <i class="ti ti-edit"></i>
                              </a>
                              <a class="text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('portal.contract-terms.destroy', $term->id)); ?>"><i class="ti ti-trash"></i>
                              </a>
                            </span>
                          </td>
                        </tr>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                          <td colspan="6">
                            <?php echo $__env->make('portal.organization.master-lists.projects.empty-table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                          </td>
                        </tr>
                      <?php endif; ?>
                    </tbody>
                    <?php if($project->terms->count() > 0): ?>
                    <tfoot>
                      <tr>
                        <th></th>
                        <th></th>
                        <?php
                          $totalPercent = $project->terms()->sum('percentage');
                          $colorSum = $totalPercent == 0? 'muted' : ($totalPercent > 0 && $totalPercent < 100? 'yellow' : 'green');
                        ?>
                        <th class="text-<?php echo e($colorSum); ?> text-end"><?php echo e(decimy($project->terms()->sum('percentage'))); ?>%</th>
                        <th class="text-<?php echo e($colorSum); ?> text-end"><?php echo e(monefy($project->terms()->sum('amount'), getDocSymbol($project))); ?></th>
                        <th colspan="2"></th>
                      </tr>
                    </tfoot>
                    <?php endif; ?>
                  </table>
                </div>
              </div>
            </div>
            <div class="col-lg-6 mb-3">
              <div class="card mb-3">
                <div class="card-header d-flex py-2">
                  <h3 class="card-title">Contract Item/Service</h3>
                  <button class="btn btn-sm-new-variation btn-outline-primary ms-auto store-service" type="button" data-bs-toggle="modal" data-bs-target="#modal-edit-service">
                    <i class="ti ti-plus fs-3 me-1"></i> Line
                  </button>
                </div>
                <table class="table card-table">
                  <thead>
                      <tr>
                        <th class="dtheader">Item</th>
                        <th class="dtheader">Description</th>
                        <th class="dtheader">Currency</th>
                        <th class="dtheader text-end">Amt/Quantity</th>
                        <th class="dtheader text-center">Actions</th>
                      </tr>
                    </thead>
                    <tbody id="entitybody">
                      <?php $__empty_1 = true; $__currentLoopData = $project->serviceItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $serviceItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                      <tr>
                        <td><?php echo e($serviceItem->name); ?></td>
                        <td>
                          <div class="fw-bold"><?php echo e($serviceItem->description); ?></div>
                          <ul>
                            <?php $__currentLoopData = $serviceItem->breakdowns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $breakdown): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($breakdown->description); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                          </ul>
                        </td>
                        <td style="max-width: 50px;" class="text-end">
                          <?php echo e($serviceItem->moneyable?->iso_code ?? 'PHP'); ?>

                        </td>
                        <td style="max-width: 300px;" class="text-end">
                          <div class="text-end">
                            <?php echo e(accting_format($serviceItem->amount)); ?>

                          </div>
                          <ul>
                            <?php $__currentLoopData = $serviceItem->breakdowns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $breakdown): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($breakdown->qty); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                          </ul>
                        </td>
                        <td class="text-center">
                          <span class="text-nowrap">
                            <a class="me-1 update-service text-decoration-none cursor-pointer" data-id="<?php echo e($serviceItem->id); ?>"data-bs-toggle="modal" data-bs-target="#modal-edit-service" role="button">
                              <i class="ti ti-edit"></i>
                            </a>
                            <a class="text-decoration-none text-hover cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('portal.service-items.destroy', $serviceItem->id)); ?>"><i class="ti ti-trash"></i>
                            </a>
                          </span>
                        </td>
                      </tr>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                      <tr>
                        <td colspan="5">
                          <?php echo $__env->make('portal.organization.master-lists.projects.empty-table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        </td>
                      </tr>
                      <?php endif; ?>
                    </tbody>
                </table>
              </div>
            </div>

            <div class="col-lg-12 mb-3">
              <div class="card mb-3">
                <div class="card-header d-flex py-2">
                  <h3 class="card-title">Billing and Payment Info (Progress Billing)</h3>
                  <a class="btn btn-sm-new-variation btn-outline-primary text-decoration-none ms-auto" type="button" href="<?php echo e(route('portal.progress-billing-invoices.create', ['customer_id' => $project->customer_id, 'project_id' => $project->id])); ?>">
                    <i class="ti ti-plus fs-3 me-1"></i> Create Invoice
                  </a>
                </div>

                <div class="table-responsive">
                  <table id="tbl-billing-payment" class="table card-table text-nowrap table-bordered">
                    <thead>
                      <tr>
                        <th rowspan="2" class="dtheader w-1"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
                        <th rowspan="2" class="dtheader text-end align-middle" >Contract Term %</th>
                        <th rowspan="2" class="dtheader text-end align-middle">Amount</th>
                        <th colspan="3" class="dtheader text-center">Billing</th>
                        <th colspan="4" class="dtheader text-center">Payment</th>
                      </tr>
                      <tr class="sub-tblheader">
                        <th>INVID</th>
                        <th>Invoice Date</th>
                        <th>Invoice Due Date</th>
                        <th>Invoice Status</th>
                        <th class="text-end">Paid to Date</th>
                        <th class="text-end">Outstanding Balance</th>
                        <th class="text-center">Aging Days</th>
                      </tr>
                    </thead>
                    <tbody id="entitybody">
                      <?php
                        $totalPercent = 0;
                        $totalAmount = 0;
                        $totalPtd = 0;
                        $totalOb = 0;
                      ?>
                      <?php $__empty_1 = true; $__currentLoopData = $termDrafts->where('status','!=','Draft'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $term): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                          $totalPercent += $term['term']->percentage;
                          $totalAmount += $term['term']->amount;
                          $totalPtd += $term['invoice']?->ptd;
                          $totalOb += $term['invoice']?->balance;
                        ?>
                        <tr>
                          <td></td>
                          <td class="text-end">
                            <div class="truncate">
                              <?php echo e($term['term']->term); ?> : <?php echo e($term['term']->percentage); ?>%
                            </div>
                            <span class="text-primary truncate-toggle">read more</span>
                          </td>
                          <td class="text-end"><?php echo e($term['term']->amount); ?></td>
                          <td><a href="<?php echo e(route(userside().'.progress-billing-invoices.show',encrypt($term['invoice']?->code))); ?>" target="_blank"><?php echo e($term['invoice']?->code); ?></a></td>
                          <td class="text-center"><?php echo e(date('M d, Y', strtotime($term['invoice']?->inv_date))); ?></td>
                          <td class="text-center"><?php echo e(date('M d, Y', strtotime($term['invoice']?->due_date))); ?></td>
                          <td>
                            <?php switch($term['status']):
                              case ('Sent to client'): ?>
                                <span class="badge badge-outline text-success text-capitalize fw-normal fs-6">Sent to client</span>
                                <?php break; ?>
                              <?php case ('Partially collected'): ?>
                                <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">Partially collected</span>
                                <?php break; ?>
                              <?php case ('Fully collected'): ?>
                                <span class="badge badge-outline text-warning text-capitalize fw-normal fs-6"><?php echo e($term['invoice']->tax_code_id? 'Tax Certificate Receivable': 'Fully collected'); ?></span>
                                <?php break; ?>
                              <?php case ('Tax certificate on-hand'): ?>
                                <span class="badge badge-outline text-warning text-capitalize fw-normal fs-6">Tax certificate on-hand</span>
                                <?php break; ?>
                              <?php default: ?>
                                <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">Draft</span>
                            <?php endswitch; ?>
                            
                          </td>
                          <td class="text-end">
                            <?php echo e($term['invoice']?->ptd); ?>

                          </td>
                          <td class="text-end"><?php echo e($term['invoice']?->balance); ?></td>
                          <td class="text-center">
                            <?php if($term['status'] == 'Fully collected' || $term['status'] == 'Tax certificate on-hand'): ?>
                              <span class="badge badge-link bg-green-lt text-capitalize fw-normal fs-6">Fully Paid</span>
                            <?php else: ?>
                              <?php echo e(daysPastDue($term['invoice']?->due_date, date('Y-m-d')) ?? 0); ?>

                            <?php endif; ?>
                          </td>
                        </tr>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                          <td colspan="10">
                            <?php echo $__env->make('portal.organization.master-lists.projects.empty-table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                          </td>
                        </tr>
                      <?php endif; ?>

                      
                    </tbody>
                    <tbody class="total-billed">
                      <?php
                        $textClass = 'text-muted';
                        if ($totalPercent == 0) {
                            $textClass = 'text-muted';
                        } elseif ($totalPercent > 0.01 && $totalPercent <= 99.99) {
                            $textClass = 'text-yellow';
                        }
                        elseif ($totalPercent >= 100) {
                            $textClass = 'text-green';
                        }
                      ?>
                      <tr>
                        <th></th>
                        <th class="<?php echo e($textClass); ?> text-end"><?php echo e($totalPercent); ?>%</th>
                        <th class="<?php echo e($textClass); ?> text-end"><?php echo e($totalAmount); ?></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th class="text-muted text-end"><?php echo e($totalPtd); ?></th>
                        <th class="text-muted text-end pe-2"><?php echo e($totalOb); ?></th>
                        <th></th>
                      </tr>
                    </tbody>

                    
                    <tbody class="draft-section">
                      <?php $__currentLoopData = $termDrafts->where('status','Draft'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $term): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <tr>
                        <td></td>
                        <td class="text-end">
                            <div class="truncate">
                              <?php echo e($term['term']->term); ?> : <?php echo e($term['term']->percentage); ?>%
                            </div>
                            <span class="text-primary truncate-toggle">read more</span>
                        </td>
                        <td class="text-muted text-end"><?php echo e($term['term']->amount); ?> </td>
                        <td><a href="<?php echo e(route(userside().'.progress-billing-invoices.show',encrypt($term['invoice']?->code))); ?>" target="_blank"><?php echo e($term['invoice']?->code); ?></a></td>
                        <td class="text-muted text-center"><?php echo e(date('M d, Y', strtotime($term['invoice']?->inv_date))); ?></td>
                        <td class="text-muted text-center"><?php echo e(date('M d, Y', strtotime($term['invoice']?->due_date))); ?></td>
                        <td><span class="badge badge-outline text-muted text-capitalize fw-normal fs-6"><?php echo e($term['status']); ?></span></td>
                        <td class="text-end"><span class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6">Unbilled</span>
                        </td>
                        <td class="text-end">
                          <span class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6">Unbilled</span>
                        </td>
                        <td class="text-center">
                          <span class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6">Unbilled</span>
                        </td>
                      </tr>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </table>
                </div>
              </div>
            </div>
            <?php if($allInvoices->count() > 0): ?>
            <div class="col-lg-12 mb-3">
              <div class="card mb-3">
                <div class="card-header d-flex py-2">
                  <h3 class="card-title">Billing and Payment Info (Sales and Service)</h3>
                  <div class="dropdown ms-auto">
                    <button id="create-dropdown" class="btn btn-sm-new-variation btn-outline-primary ms-auto dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
                      <i class="ti ti-plus me-1 icon"></i>Create Invoice
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                      <a class="dropdown-item" id="quick-create-dropdown" href="<?php echo e(route('portal.sales-invoices.create', ['customer_id' => $project->customer_id, 'project_id' => $project->id])); ?>">
                        <i class="ti ti-comet me-2"></i>Sales Invoice
                      </a>
                      <a class="dropdown-item" id="full-create-dropdown" href="<?php echo e(route('portal.service-invoices.create', ['customer_id' => $project->customer_id, 'project_id' => $project->id])); ?>">
                        <i class="ti ti-list-details me-2"></i>Service Invoice
                      </a>
                    </div>
                  </div>
                  
                </div>
                <div id="tag_container">
                  <?php echo $__env->make('portal.organization.master-lists.projects.table-invoice-show', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
              </div>
            </div>
            <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
<?php echo $__env->make('_partials.modals.repeater-delete', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete', ['entity' => 'Contract Term'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <div class="modal modal-blur fade" id="modal-edit-project" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Project Info</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
          <form class="needs-validation" novalidate action="<?php echo e(route('portal.projects.update', $cipher)); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>
            <input type="hidden" name="source" value="info">
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" class="form-control" name="name" placeholder="Project Name" value="<?php echo e($project->name); ?>" required>
              <?php echo $__env->make('_partials.validation', [
                'invalid' => 'enter project name'
              ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <div class="w-100 mb-3">
              <label class="form-label">Status</label>
               <select id="proj-stat" class="form-select w-100" name="status" required>
                <option value="" <?php echo e(!$project->status? 'selected':''); ?>>Select</option>
                <option value="not-started" <?php echo e($project->status == 'not-started'? 'selected':''); ?>>Not Started</option>
                <option value="in-progress" <?php echo e($project->status == 'in-progress'? 'selected':''); ?>>In Progress</option>
                <option value="on-hold" <?php echo e($project->status == 'on-hold'? 'selected':''); ?>>On-Hold</option>
                <option value="completed" <?php echo e($project->status == 'completed'? 'selected':''); ?>>Completed</option>
                <option value="cancelled" <?php echo e($project->status == 'cancelled'? 'selected':''); ?>>Cancelled</option>
              </select>
              <?php echo $__env->make('_partials.validation', [
                'invalid' => 'select status'
              ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <div class="mb-3">
              <label class="form-label">Lead</label>
              <input type="text" class="form-control" name="lead" placeholder="Project Lead" value="<?php echo e($project->lead); ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Location</label>
              <input type="text" class="form-control" name="location" placeholder="Project Location" value="<?php echo e($project->location); ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Description <span class="form-label-description">56/250</span></label>
              <textarea class="form-control" name="description" rows="2" placeholder="Project Description"><?php echo e($project->description); ?></textarea>
            </div>
            <div class="w-100 mb-3">
              <label class="form-label">Categories</label>
              <select id="proj-type-tag" class="tblr-input-round w-100" name="categories[]" multiple="multiple">
                <option value="industrial" <?php echo e(\Str::contains($project->category, 'industrial')? 'selected':''); ?>>Industrial</option>
                <option value="commercial" <?php echo e(\Str::contains($project->category, 'commercial')? 'selected':''); ?>>Commercial</option>
                <option value="residential" <?php echo e(\Str::contains($project->category, 'residential')? 'selected':''); ?>>Residential</option>
              </select>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn ms-auto" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Save</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal modal-blur fade" id="modal-edit-contract" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Contract Info</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="<?php echo e(route('portal.projects.update', $cipher)); ?>" method="POST" enctype="multipart/form-data">
          <?php echo csrf_field(); ?>
          <?php echo method_field('PATCH'); ?>
        <input type="hidden" name="source" value="contract">
        <div class="modal-body row">
          <div class="col-12">
            <div class="row">
              <div class="col-6">
                <div class="mb-3">
                  <label class="form-label">Customer</label>
                  <div class="col-12 mb-3">
                    <select class="customer-select" name="customer_id">
                      <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($customer->id); ?>" <?php echo e($project->customer_id == $customer->id? 'selected':''); ?>><?php echo e($customer?->entry); ?></option>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                  </div>
                </div>
              </div>
              <div class="col-6">
                <div class="mb-3 ps-1">
                  <label class="form-label">Tax Type</label>
                  <select class="form-select" name="tax_type">
                    <option value="non-vat"
                    <?php echo e($project->tax_type == "non-vat" ? 'selected' : ''); ?>>
                      NON-VAT
                    </option>
                    <option value="vat"
                    <?php echo e($project->tax_type == "vat" ? 'selected' : ''); ?>>
                      VAT-Sales
                    </option>
                    <option value="vatz"
                    <?php echo e($project->tax_type == "vatz" ? 'selected' : ''); ?>>
                      VAT-Zero Rated
                    </option>
                    <option value="vatx"
                    <?php echo e($project->tax_type == "vatx" ? 'selected' : ''); ?>>
                      VAT-Exempt
                    </option>
                  </select>
                </div>
              </div>
            </div>
          </div>
          <div class="col-12">
            <div class="row">
              <div class="col-6">
                <div class="mb-3">
                  <label class="form-label">Total Contract Price <span class=
                    "text-muted fs-5"><i>VAT-exclusive</i></span></label>
                  <input class="maskedInput form-control" data-hidden-input="projectAmt" value="<?php echo e($project->exvat); ?>" />
                  <input type="hidden" id="projectAmt" name="exvat" />
                </div>
              </div>
              <div class="col-6">
                <div class="mb-3">
                  <label class="form-label">VAT Amount</label>
                  <input class="maskedInput form-control" data-hidden-input="vatAmt" value="<?php echo e($project->vat); ?>" placeholder="0.00" min="0" />
                  <input type="hidden" id="vatAmt" name="vat" />
                </div>
              </div>
            </div>
          </div>
          <div class="col-12">
            <div class="row">
              <div class="col-6">
                <div class="mb-3">
                  <label class="form-label">Start Date</label>
                  <div class="input-icon">
                    <span class="input-icon-addon">
                      <i class="ti ti-calendar icon"></i>
                    </span>
                    <input class="form-control" type="date" name="start_date" placeholder="Select a date" id="datepicker-icon-prepend" value="<?php echo e($project->start_date ?? date('Y-m-d')); ?>"/>
                  </div>
                </div>
              </div>
              <div class="col-6">
                <div class="mb-3">
                  <label class="form-label">Expected Completion Date</label>
                  <div class="input-icon">
                    <span class="input-icon-addon">
                      <i class="ti ti-calendar icon"></i>
                    </span>
                    <input class="form-control" type="date" name="completion_date" placeholder="Select a date" id="datepicker-icon-prepend" value="<?php echo e($project->completion_date ?? date('Y-m-d')); ?>"/>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-12">
            <div class="row">
              <div class="col-6">
                <div class="mb-3">
                  <label class="form-label">Contract Date</label>
                  <div class="input-icon">
                    <span class="input-icon-addon">
                      <i class="ti ti-calendar icon"></i>
                    </span>
                    <input class="form-control" type="date" name="contract_date" placeholder="Select a date" id="datepicker-icon-prepend" value="<?php echo e($project->contract_date ?? date('Y-m-d')); ?>"/>
                  </div>
                </div>
              </div>
              <div class="col-6">
                <div class="mb-3">
                  <label class="form-label">Amended Date</label>
                  <div class="input-icon">
                    <span class="input-icon-addon">
                      <i class="ti ti-calendar icon"></i>
                    </span>
                    <input class="form-control" type="date" name="amended_date" placeholder="Select a date" id="datepicker-icon-prepend" value="<?php echo e($project->amended_date ?? date('Y-m-d')); ?>"/>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-12 mt-3">
            <label class="form-label">Signatories</label>
            <div class="">
              <div class="mb-3">
                <label class="form-label">Client</label>
                <input type="text" class="form-control" name="sig_client" placeholder="Client Signatories" value="<?php echo e($project->sig_client); ?>">
              </div>
              <div class="mb-3">
                <label class="form-label">Contractors</label>
                <select class="form-control" name="sig_contractors[]" id="sig-client-tag" placeholder="Contractor Signatories" multiple>
                  <?php if($project->sig_contractors): ?>
                    <?php $__currentLoopData = explode(',', $project->sig_contractors); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contractor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($contractor); ?>" selected><?php echo e($contractor); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  <?php endif; ?>
                </select>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn ms-auto" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Save</button>
        </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal modal-right fade" id="modal-edit-files" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="contract-modal-title">Add Contract File</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="contract-file-form" method="POST" enctype="multipart/form-data">
          <?php echo csrf_field(); ?>
          <?php echo method_field('PATCH'); ?>
          <input type="hidden" name="project_cipher" value="<?php echo e($cipher); ?>">
          <div class="modal-body">
            <div class="mb-3">
              <div class="d-flex py-1 align-items-center">
                <div class="flex-fill">
                  <div class="form-label required">Contract File</div>
                  <small class="d-none" id="current_contract">Current File: <b id="contract_file_exists"></b></small>
                  <input type="file" id="contract_file_field" name="contract_file" class="form-control" />
                  <span>Please upload image less than 5MB.</span>
                </div>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label required">Contract Date</label>
              <div class="input-icon">
                <span class="input-icon-addon">
                  <i class="ti ti-calendar icon"></i>
                </span>
                <input class="form-control" id="contract_date_field" name="contract_date" placeholder="Select a date" id="datepicker-icon-prepend" value="<?php echo e(date('Y-m-d')); ?>"/>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label required">Document Type</label>
              <select class="form-select" id="doc_type_field" name="doc_type">
                <option value="agreement">Agreement</option>
                <option value="amendment">Amendment</option>
                <option value="addendum">Addendum</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label required">Contract Status</label>
              <select class="form-select" id="is_active_field" name="is_active">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Remarks</label>
              <textarea type="text" id="remarks_field" class="form-control" name="remarks" rows="2" placeholder="Write remarks.."></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn flex-grow-1" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary flex-grow-1" id="submit_contract_file">Save</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal modal-right fade" id="modal-edit-terms" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="contract_term_title">Add Contract Payment Terms</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="#" class="needs-validation" novalidate id="contract-term-form" method="POST" enctype="multipart/form-data">
          <?php echo csrf_field(); ?>
          <?php echo method_field('PATCH'); ?>
          <div class="modal-body">
            <input type="hidden" name="project_cipher" value="<?php echo e($cipher); ?>">
            <div class="mb-3">
            <b>Project Amount: </b> <?php echo e(monefy($project->amount, getDocSymbol($project))); ?>

            </div>
            <div class="mb-3">
              <label class="form-label required">Term</label>
              <input type="text" class="form-control" maxlength="255" name="term" placeholder="Contract Term, eg: DP, PB1, PB2, FB" id="term_field" required>
            </div>
            <div class="mb-3">
              <label class="form-label required">Percentage</label>
              <input type="text" id="percentage_field" class="regexInput form-control" name="percentage" placeholder="Percentage" required>
            </div>
            <div class="mb-3">
              <label class="form-label required">Amount</label>
              <input class="maskedInput form-control" id="amount_field" data-hidden-input="amount_fieldx" max="100" min="0" placeholder="Amount" required />
              <input type="hidden" id="amount_fieldx" name="amount" />
            </div>
            <div class="mb-3">
              <label class="form-label">Target Billing Date</label>
              <input type="date" id="target_date_field" class="form-control" name="target_date" placeholder="Target Billing Date" value="<?php echo e(date('Y-m-d')); ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Remarks</label>
              <textarea type="text" id="term_remarks_field" class="form-control" name="remarks" rows="2" placeholder="Write remarks.."></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn flex-grow-1" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary flex-grow-1" id="contract_term_submit">Save</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="modal modal-right large fade" id="modal-edit-service" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="form-title">Add Service Item</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="" class="needs-validation" novalidate id="service-form" method="POST" enctype="multipart/form-data">
          <?php echo csrf_field(); ?>
          <?php echo method_field('PATCH'); ?>
          <input type="hidden" name="project_cipher" value="<?php echo e($cipher); ?>">
          <div class="modal-body">
            <div class="mb-3">
              <div class="d-flex py-1 align-items-center">
                <div class="flex-fill">
                  <div class="form-label required">Name</div>
                  <input type="text" id="service-name" name="name" placeholder="enter name.." class="form-control" required/>
                </div>
              </div>
            </div>
            <div class="mb-3">
              <div class="d-flex py-1 align-items-center">
                <div class="flex-fill">
                  <div class="form-label required">Description</div>
                  <textarea id="service-desc" class="form-control" name="description" rows="1" placeholder="Write description.." required></textarea>
                </div>
              </div>
            </div>
            <div class="mb-3">
              <div class="row">
                <div class="col-7">
                  <div class="d-flex py-1 align-items-center">
                    <div class="flex-fill">
                      <div class="form-label">Unit</div>
                      <input type="text" id="service-unit" name="unit" placeholder="enter unit.." class="form-control"/>
                    </div>
                  </div>
                </div>
                <div class="col">
                  <div class="d-flex py-1 align-items-center">
                    <div class="flex-fill">
                      <div class="form-label">Duration</div>
                      <input type="text" id="service-duration" name="duration" placeholder="enter duration.." class="form-control" />
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="mb-3">
              <div class="d-flex py-1 align-items-center">
                <div class="flex-fill">
                  <div class="form-label required">Amount</div>
                  <input class="maskedInput form-control" id="service-amount" data-hidden-input="service-amountx" max="100" min="0" placeholder="Amount" required />
                  <input type="hidden" id="service-amountx" name="amount" />
                </div>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label required">Kind</label>
              <select class="form-select" id="service-kind" name="kind" required>
                <option value="" disabled selected>Select</option>
                <option value="exvat">Ex VAT</option>
                <option value="incvat">Inc VAT</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label required">VAT Type</label>
              <select class="form-select" id="service-vat-type" name="vat_type" required>
                <option value="" disabled selected>Select</option>
                <option value="VATable">VAT Sales</option>
                <option value="VAT Exempt">VAT Exempt</option>
                <option value="VAT Zero_Rated">VAT Zero Rated</option>
                <option value="Non-VAT">Non VAT</option>
              </select>
            </div>
            <div class="serviceitem-repeater">
              <button class="btn btn-sm-new-variation btn-outline-primary mb-1" type="button" data-repeater-create><i class="ti ti-plus"></i>Add Item</button>
              <div data-repeater-list="service_breakdown_group">
                <div class="row mb-1" data-repeater-item>
                  <div class="col-7 mb-2">
                    <textarea type="text" id="description_field" class="form-control" name="breakdown_description" rows="1" placeholder="Write description.." required></textarea>
                  </div>
                  <div class="col-4 mb-2">
                    <input type="text" class="regexInput form-control" name="qty" placeholder="enter quantity.." id="term_field" required>
                  </div>
                  <div class="col-1 mb-2 pr-item-delete">
                    
                    <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" data-repeater-delete>
                      <i class="ti ti-trash icon"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn flex-grow-1" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" id="form-submit-btn" class="btn btn-primary flex-grow-1">Save</button>
          </div>
        </form>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?php echo e(asset('doi/js/vendors/jquery.repeater.min.js')); ?>"></script>
<script src="<?php echo e(asset ('doi/js/vendors/regex.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.tables.ajax-table-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.forms.search-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<script src="<?php echo e(asset('libs/litepicker/dist/litepicker.js')); ?>"></script>
<script src="<?php echo e(asset ('doi/js/scripts/forms/form-elements.js')); ?>"></script>
<script type="text/javascript">
  if ($(".serviceitem-repeater").length) {
    $(".serviceitem-repeater").repeater({
      isFirstItemUndeletable: false,
      show: function () {
        $(this).slideDown();
      },
      hide: function(deleteElement) {
        $(this).slideUp(deleteElement);
        // document.getElementById('repeater-delete').addEventListener('click', function(){
        //   deleteElement();
        // })
      }
    });
  }
</script>
<script>
  $('.customer-select').select2({
    dropdownParent: $('#modal-edit-contract'),
    width: '100%'
  });
  $('#proj-type-tag').select2({
    dropdownParent: $('#modal-edit-project'),
    width: '100%'
  });
  $('#sig-client-tag').select2({
    dropdownParent: $('#modal-edit-contract'),
    width: '100%',
    tags: true,
    language: {
      noResults: function (params) {
        return "Write contractors";
      }
    }
  });
  $('#service_item_field').select2({
    dropdownParent: $('#modal-edit-breakdowns'),
    width: '100%'
  });
</script>
<script>
  $(document).on('change', '#percentage_field', function () {
    let percentage = $('#percentage_field').val();
  });
</script>
<?php echo $__env->make('_partials.amount-masking-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<script>
  function checkInput(input) {
      input.value = input.value.replace(/[^0-9.]/g, '');
      if (parseFloat(input.value) > 100) {
          input.value = '1';
      }
  }
</script>
<script>
  $(document).on('click', '.store-contract', function () {
    var url = route('portal.contract-files.store');
    var modal = $('#contract-file-form');

    $('#contract-modal-title').text('New Contract File');

    modal.attr('action', url);
    modal.find('input[name=_method]').val('POST');
    modal.find('#form-submit-btn').text('Save');
    var currentContract = modal.find('#current_contract');
    if (!currentContract.hasClass('d-none')) {
        currentContract.addClass('d-none');
    }

    $('#contract-file-form')[0].reset();
    $(':input','#contract-file-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
  $(document).on('click', '.update-contract', function () {
    var contract_id = $(this).data('id');
    var modal = $('#contract-file-form');
    var url = route('portal.contract-files.update', contract_id);

    $('#form-title').text('Update Contract File');
    modal.attr('action', url);
    modal.find('input[name=_method]').val('PATCH');

    $.get(route('portal.contract-files.edit', contract_id), function (data) {
      var currentContract = modal.find('#current_contract');
      if (currentContract.hasClass('d-none')) {
        currentContract.removeClass('d-none');
      }
      modal.find('#contract_file_exists').text(data.path);
      modal.find('#contract_file_field').val(data.cf.contract_file);
      modal.find('#contract_date_field').val(data.cf.contract_date);
      modal.find('#doc_type_field').val(data.cf.type).trigger('change');
      modal.find('#is_active_field').val(data.cf.is_active).trigger('change');
      modal.find('#remarks_field').html(data.cf.remarks);
      modal.find('#form-submit-btn').text('Save');
    });
  });
</script>
<script>
  $(document).on('click', '.store-term', function () {
    var url = route('portal.contract-terms.store');
    var modal = $('#contract-term-form');

    $('#contract_term_title').text('New Contract Term');

    modal.attr('action', url);
    modal.find('input[name=_method]').val('POST');
    modal.find('#contract_term_submit').text('Save');

    $('#contract-term-form')[0].reset();
    $(':input','#contract-term-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>
<script>
  $(document).on('click', '.update-term', function () {
    var term_id = $(this).data('id');
    var modal = $('#contract-term-form');
    var url = route('portal.contract-terms.update', term_id);

    $('#contract_term_title').text('Update Contract Term');
    modal.attr('action', url);
    modal.find('input[name=_method]').val('PATCH');

    $.get(route('portal.contract-terms.edit', term_id), function (data) {
      modal.find('#term_field').val(data.term);
      modal.find('#percentage_field').val(data.percentage);
      modal.find('#amount_field').val(data.amount).trigger('input');
      modal.find('#term_remarks_field').val(data.remarks);
      modal.find('#contract_term_submit').text('Save');
    });
  });
</script>
<script>
  $(document).on('click', '.store-service', function () {
    var url = route('portal.service-items.store');
    var modal = $('#service-form');
    modal.find('#form-submit-btn').text('Save')

    $('#form-title').text('Add Service Item');

    var repeaterList = modal.find('[data-repeater-list="service_breakdown_group"]');
    repeaterList.find('[data-repeater-item]').remove();
    var existingItems = repeaterList.find('[data-repeater-item]').length;

    // If no existing items, add an empty item
    if (existingItems === 0) {
      var emptyItem = `
        <div class="row mb-1" data-repeater-item>
          <div class="col-7 mb-2">
            <textarea type="text" class="form-control" name="service_breakdown_group[0][breakdown_description]" rows="1" placeholder="Write description.." required></textarea>
          </div>
          <div class="col-4 mb-2">
            <input type="text" class="form-control" name="service_breakdown_group[0][qty]" placeholder="enter quantity.." required>
          </div>
          <div class="col-1 mb-2">
            <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" data-repeater-delete>
              <i class="ti ti-trash icon"></i>
            </button>
          </div>
        </div>
      `;
      repeaterList.append(emptyItem);
    }

    modal.attr('action', url);
    modal.find('input[name=_method]').val('POST');
    $('#service-form')[0].reset();
  });
</script>
<script>
  $(document).on('click', '.update-service', function () {
    var mod_id = $(this).data('id');
    var modal = $('#service-form');
    var url = route('portal.service-items.update', mod_id);

    $('#form-title').text('Edit Service Item');
    modal.attr('action', url);
    modal.find('input[name=_method]').val('PATCH');

    $.get(route('portal.service-items.edit', mod_id), function (data) {
      modal.find('#service-name').val(data.service_item.name);
      modal.find('#service-desc').val(data.service_item.description);
      modal.find('#service-unit').val(data.service_item.unit);
      modal.find('#service-duration').val(data.service_item.duration);
      modal.find('#service-amount').val(data.service_item.amount);
      modal.find('#service-amountx').val(data.service_item.amount);
      modal.find('#service-kind').val(data.service_item.kind);
      modal.find('#service-vat-type').val(data.service_item.vat_type);
      modal.find('#form-submit-btn').text('Update');

      var repeaterItems = data.service_breakdown;

      var repeaterList = modal.find('[data-repeater-list="service_breakdown_group"]');
      repeaterList.empty(); // Clear existing repeater items

      repeaterItems.forEach(function (item, index) {
        var newItem = `
          <div class="row mb-1" data-repeater-item>
            <div class="col-7 mb-2">
              <textarea type="text" class="form-control" name="service_breakdown_group[${index}][breakdown_description]" rows="1" placeholder="Write description.." required>${item.description}</textarea>
            </div>
            <div class="col-4 mb-2">
              <input type="text" class="form-control" name="service_breakdown_group[${index}][qty]" placeholder="enter quantity.." value="${item.qty}" required>
            </div>
            <div class="col-1 mb-2">
              <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" data-repeater-delete>
                <i class="ti ti-trash icon"></i>
              </button>
            </div>
          </div>
        `;
        repeaterList.append(newItem);
      });

      var existingItems = repeaterList.find('[data-repeater-item]').length;
      // If no existing items, add an empty item
      if (existingItems === 0) {
        repeaterList.empty()
      }
    });
  });
</script>
<script>
  $('.truncate-toggle').on('click', function () {
    var $truncate = $(this).siblings('.truncate');
    $truncate.toggleClass('truncated');
    $truncate.hasClass('truncated') ? $(this).text("show less") : $(this).text("read more");
	});

</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/organization/master-lists/projects/show.blade.php ENDPATH**/ ?>