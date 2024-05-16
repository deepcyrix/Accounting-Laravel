<?php $__env->startSection('title', 'Edit DIP Template'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/forms/dropdown-tree.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/js/vendors/jstree/jstree.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/interface/components/buttons.css')); ?>">

<link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/interface/plugins/sweetalert2.min.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/interface/components/tabs.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('doi/prime/css/cashflow-categories.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/timeline.css')); ?>">
<style>
  .dip-vEdit {
    font-size: 0.85rem;
    /*font-weight: 400;*/
    margin-bottom: -1.1rem;
  }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header-actions'); ?>
  <div class="col-auto ms-auto">
    <div class="btn-list">
      <a href="#" class="btn btn-alternate">
        <i class="ti ti-edit text-decoration-none icon"></i>
        Save as Draft
      </a>
      <button href="#" form="entity-save-form" class="btn btn-primary px-4">
        <i class="ti ti-device-floppy icon"></i>
        Save
      </button>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">

  <div class="dip-form-creation row">

    <div class="col-lg-9 col-md-8">

      <div class="search-categories border rounded-2 pt-3 px-3 pb-2 mb-3">
        <span class="input-icon">
          <input id="tree-search" type="text" class="form-control" placeholder="Search tree items...">
          <span class="input-icon-addon me-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="10" cy="10" r="7" /><line x1="21" y1="21" x2="15" y2="15" /></svg>
          </span>
        </span>
        <div class="search-conditions ms-2 mt-1">
          <label class="form-check form-check-inline">
            <input id="search-contains" class="form-check-input" type="radio" name="search-cond" checked>
            <span class="form-check-label">Contains</span>
          </label>
          <label class="form-check form-check-inline">
            <input id="search-exactmatch" class="form-check-input" type="radio" name="search-cond">
            <span class="form-check-label">Exact Match</span>
          </label>
        </div>
      </div>
      <button id="add-main" class="btn mb-3">
        <i class="ti ti-plus me-1"></i> Add Main
      </button>

      <div class="card mb-3">
        <div class="card-body p-3">
          
          
          <div id="tree-cfinflows-categories" class="clean-tree" style="z-index:5"></div>

        </div>
      </div>
    </div>

    <div class="col-lg-3 col-md-4">
      <div class="card mb-3">
        <div class="card-body">
          <a href="#" class="dip-vEdit d-flex justify-content-end">Edit</a>
          <form id="entity-save-form" action="<?php echo e(route('deep.settings.perspectives.update',encrypt($perspective->id))); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>
            <input type="hidden" name="categories" id="selected-categories">
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" class="form-control" name="name"
              placeholder="Enter name" value="<?php echo e($perspective->name); ?>" >
            </div>
            <div class="mb-3">
              <label class="form-label">Description</label>
              <textarea class="form-control" name="description" rows="6" placeholder="Enter description"><?php echo e($perspective->description); ?></textarea>
            </div>
            <input type="hidden" id="module_ids" name="modules" form="entity-save-form">
          </form>
        </div>
      </div>

      <div class="card mb-3">
        <div class="card-body">
          <a href="#" class="dip-vEdit d-flex justify-content-end">Edit</a>
          <h4>Applied in Module:</h4>
          
          <input type="text" id="select-modules" placeholder="Select" autocomplete="off"/>

          <div id="module-tree" class="my-3">
            <ul>
              <?php $__currentLoopData = $perspective->modules->groupBy('type'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $modules): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($type): ?>
                  <li class="jstree-open"><?php echo e($type); ?>

                <?php endif; ?>
                <ul data-jstree='{"icon" : "ti ti-folder"}'>
                  <?php $__currentLoopData = $modules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li data-jstree='{"icon" : "ti ti-folder"}'><?php echo e($module->name); ?></li>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
                <?php if($type): ?>
                    </li>
                <?php else: ?>
                  <?php $__currentLoopData = $modules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="jstree-open">
                      <?php echo e($module->name); ?>

                    </li>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </ul>
          </div>
        </div>
      </div>

      <div class="card mb-3">
        <div class="card-body">
          <h4>Activity Log</h4>
            <div class="row g-0">
              <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
                <div class="w-100 d-flex sh-1"></div>
                <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                  <div class="bg-blue sw-1 sh-1 rounded-xl position-relative"></div>
                </div>
                <div class="w-100 d-flex h-100 justify-content-center position-relative">
                  <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                </div>
              </div>
              <div class="col mb-3">
                <div class="h-100">
                  <div class="d-flex flex-column justify-content-start">
                    <div class="d-flex flex-column">
                      
                      <div class="text-alternate"><strong>Pam Esquivel</strong> created a DIP entry "Cash Inflow"</div>
                      <div class="text-muted mt-1">Nov 24, 2022 - 4:03PM</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row g-0">
              <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
                <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                  <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                </div>
                <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                  <div class="bg-blue sw-1 sh-1 rounded-xl position-relative"></div>
                </div>
                <div class="w-100 d-flex h-100 justify-content-center position-relative">
                  <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                </div>
              </div>
              <div class="col mb-3">
                <div class="h-100">
                  <div class="d-flex flex-column justify-content-start">
                    <div class="d-flex flex-column">
                      
                      <div class="text-alternate"><strong>Rovelyn Magsayo</strong> added "Online sales"</div>
                      <div class="text-muted mt-1">Nov 24, 2022 - 5:55PM</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row g-0">
              <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
                <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                  <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                </div>
                <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                  <div class="bg-blue sw-1 sh-1 rounded-xl position-relative"></div>
                </div>
                <div class="w-100 d-flex h-100 justify-content-center position-relative">
                  <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                </div>
              </div>
              <div class="col mb-3">
                <div class="h-100">
                  <div class="d-flex flex-column justify-content-start">
                    <div class="d-flex flex-column">
                      
                      <div class="text-alternate"><strong>Charity Ann Prudente</strong> added a description</div>
                      <div class="text-muted mt-1">Nov 24, 2022 - 6:01PM</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row g-0">
              <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
                <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                  <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                </div>
                <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                  <div class="bg-blue sw-1 sh-1 rounded-xl position-relative"></div>
                </div>
                <div class="w-100 d-flex h-100 justify-content-center position-relative">
                  <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                </div>
              </div>
              <div class="col mb-3">
                <div class="h-100">
                  <div class="d-flex flex-column justify-content-start">
                    <div class="d-flex flex-column">
                      
                      <div class="text-alternate"><strong>Ricky Dela Cruz</strong> deleted "Mvktab"</div>
                      <div class="text-muted mt-1">Nov 24, 2022 - 6:03PM</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row g-0">
              <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
                <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                  <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                </div>
                <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                  <div class="bg-blue sw-1 sh-1 rounded-xl position-relative"></div>
                </div>
                <div class="w-100 d-flex h-100 justify-content-center position-relative"></div>
              </div>
              <div class="col">
                <div class="h-100">
                  <div class="d-flex flex-column justify-content-start">
                    <div class="d-flex flex-column">
                      
                      <div class="text-alternate"><strong>John Robert Catalan</strong> moved "Bank"</div>
                      <div class="text-muted mt-1">Nov 24, 2022 - 6:14PM</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
        </div>
      </div>
    </div>

  </div>
</div>
<?php $__env->stopSection(); ?>



<?php $__env->startSection('vendor-scripts'); ?>

  <script src="<?php echo e(asset('doi/js/vendors/jstree/jstree.js')); ?>"></script>
  <script src="<?php echo e(asset('doi/js/scripts/forms/dropdown-tree.js')); ?>"></script>
  <script src="<?php echo e(asset('doi/js/vendors/sweet-alert2/sweetalert2.min.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
  


  <!-- ========================================================================
  // == Includes here are the AJAX functions of categories and populating the hidden input
  // == of the categories
  // ======================================================================== -->
  <script>
    var treeData = <?php echo json_encode($treeData); ?>;
    var selectedCategoriesx = <?php echo json_encode($perspective->categories); ?>;
  </script>
  <script src="<?php echo e(asset('doi/js/scripts/interface/plugins/categories-jstree.js')); ?>"></script>

  <script type="text/javascript">
  	$(function () {
  		$('#module-tree').jstree({
  			core: {
	        themes: {
	        	// 'name': 'proton',
	          'responsive': true,
	          'icons': false
	        }
          // data: <?php echo json_encode($treeData); ?>

	      },
	      // plugins: [
	      //   'wholerow',
       //  	'checkbox'
	      // ],
  		});
  	});

  </script>

  <script type="text/javascript">
    $(".catselect").select2({
      dropdownAutoWidth: true,
      width: '100%',
      placeholder: "Select Categories.."
    });
  </script>
  <script type="text/javascript">
    var modulesJson = [
      {
        title: 'Inflows',
        subs: [
        <?php $__currentLoopData = $inflows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inflow): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          {
            id: '<?php echo e($inflow->id); ?>',
            title: '<?php echo e($inflow->name); ?>'
          }<?php if(!$loop->last): ?>,<?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        ]
      },
      {
        title: 'Outflows',
        subs: [
        <?php $__currentLoopData = $outflows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $outflow): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          {
            id: '<?php echo e($outflow->id); ?>',
            title: '<?php echo e($outflow->name); ?>'
          }<?php if(!$loop->last): ?>,<?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        ]
      }
      <?php if($others): ?>
      ,
      <?php $__currentLoopData = $others; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $other): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      {
        id: '<?php echo e($other->id); ?>',
        title: '<?php echo e($other->name); ?>'
      }<?php if(!$loop->last): ?>,<?php endif; ?>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <?php endif; ?>
    ];



    jQuery(document).ready(function($) {

      var moduletree = $('#select-modules').comboTree({
        source : modulesJson,
        isMultiple: true,
        cascadeSelect: true,
        collapse: false,
      });

      moduletree.onChange(function(){
        $('#module_ids').val(moduletree.getSelectedIds());
      });
    });
  </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.deep', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/deep/perspectives/edit.blade.php ENDPATH**/ ?>