<?php $__env->startSection('title', 'DIP Settings > New'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/forms/dropdown-tree.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/js/vendors/jstree/jstree.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/buttons.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/interface/components/tabs.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('doi/prime/css/cashflow-categories.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/timeline.css')); ?>">
<style></style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header-actions'); ?>
  <div class="col-auto ms-auto">
    <div class="btn-list">
      <a href="#" class="btn btn-alternate">
        <i class="ti ti-edit icon"></i>
        Save as Draft
      </a>
      <a href="#" class="btn btn-primary px-4">
        <i class="ti ti-device-floppy icon"></i>
        Save
      </a>
    </div>
  </div>  
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div class="container-fluid"> 
    <div class="dip-form-creation row">
     

      <div class="col-sm-9">
        <div class="card">
          <div class="card-body p-3">
            <a id="add-main" href="" class="btn mb-3">
              <i class="ti ti-plus me-1"></i> Add Main
            </a>

            <!-- ========================================================================
            // == START EMPTY STATE - No DIP added yet
            // ======================================================================== -->

            <div class="empty">
              <div class="mb-4">
                <img src="<?php echo e(asset('assets/illustrations/undraw_quitting_time_dm8t.svg')); ?>" height="128" alt="">
              </div>
              <p class="empty-title">No entries found</p>
              <p class="empty-subtitle text-muted">
                Click on <strong>Add Main</strong> button to add an entry.
              </p>
            </div>

            <!-- = END EMPTY STATE ==================================================== -->


            <!-- ========================================================================
            // == START TREE
            // ======================================================================== -->

            <div id="tree-cfinflows-categories"></div>

            <!-- = END EMPTY STATE ==================================================== -->
          </div>
        </div>
      </div>

      <div class="col-sm-3">
        <div class="card mb-3">
          <div class="card-body">
            <form>
              <div class="mb-3">
                <label class="form-label required">Name</label>
                <input type="text" class="form-control" name="example-text-input" placeholder="Enter name">
              </div>
              <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="example-textarea-input" rows="4" placeholder="Enter description"></textarea>
              </div>
            </form>
          </div>
        </div>

        <div class="card mb-3">
          <div class="card-body">
            <h4>Show in Module</h4>
            <form>
              <input type="text" id="justAnInputBox1" placeholder="Select" autocomplete="off"/>
            </form>
          </div>
        </div>

      </div>

    </div>
  </div>
<?php $__env->stopSection(); ?>



<?php $__env->startSection('vendor-scripts'); ?>
  <script src="<?php echo e(asset('doi/js/vendors/jstree/jstree.js')); ?>"></script>
  <script src="<?php echo e(asset('doi/js/scripts/forms/dropdown-tree.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
  
  <script type="text/javascript">

    var SampleJSONData = [
        {
            id: 0,
            title: 'Horse'
        }, {
            id: 1,
            title: 'Birds',
            isSelectable: false,
            subs: [
                {
                    id: 10,
                    title: 'Pigeon',
                    isSelectable: false
                }, {
                    id: 11,
                    title: 'Parrot'
                }, {
                    id: 12,
                    title: 'Owl'
                }, {
                    id: 13,
                    title: 'Falcon'
                }
            ]
        }, {
            id: 2,
            title: 'Rabbit'
        }, {
            id: 3,
            title: 'Fox'
        }, {
            id: 5,
            title: 'Cats',
            subs: [
                {
                    id: 50,
                    title: 'Kitty'
                }, {
                    id: 51,
                    title: 'Bigs',
                    subs: [
                        {
                            id: 510,
                            title: 'Cheetah'
                        }, {
                            id: 511,
                            title: 'Jaguar'
                        }, {
                            id: 512,
                            title: 'Leopard'
                        }
                    ]
                }
            ]
        }, {
            id: 6,
            title: 'Fish'
        }
    ];
    var SampleJSONData2 = [
        {
            id: 1,
            title: 'Inflows',
        subs: [
          {
            id: 10,
            title: 'Sales Order'
          }, {
            id: 11,
            title: 'Invoices'
          }, {
            id: 12,
            title: 'Acknowledgement Receipts'
          }
        ]
        }, {
            id: 2,
            title: 'Outflows',
            subs: [
                {
                    id: 20,
                    title: 'Payment Requests'
                }, {
                    id: 21,
                    title: 'Cash Advances'
                }, {
                    id: 22,
                    title: 'Project Cash Advances'
                }
            ]
        }, {
            id: 2,
            title: 'Banking'
        }, {
            id: 3,
            title: 'Reports'
        }, {
            id: 4,
            title: 'Settings'
        }
    ];


    var comboTree1, comboTree2;

    jQuery(document).ready(function($) {

        comboTree1 = $('#justAnInputBox').comboTree({
          source : SampleJSONData,
          isMultiple: true,
          cascadeSelect: false,
          collapse: true,
          selectableLastNode: true,
          withSelectAll: true
        });
        
        comboTree3 = $('#justAnInputBox1').comboTree({
          source : SampleJSONData,
          isMultiple: true,
          cascadeSelect: true,
          collapse: false
        });

        comboTree3.setSource(SampleJSONData2);


        comboTree2 = $('#justAnotherInputBox').comboTree({
          source : SampleJSONData,
          isMultiple: false
        });
    });

  </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/settings/dip/create.blade.php ENDPATH**/ ?>