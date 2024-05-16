<ul class="nav nav-tabs-primary tabs-line" data-bs-toggle="tabs">
  <li class="nav-item">
    <a href="<?php echo e(route('portal.cashflow-summary')); ?>" id="tab-summary-id" class="nav-link nav-link-title <?php echo e($type == 'conso'? 'active':''); ?>">
      Consolidated
    </a>
  </li>
  <li class="nav-item">
    <a href="<?php echo e(route('portal.cashflow-projects')); ?>" id="tab-conso-id" class="nav-link nav-link-title <?php echo e($type == 'projects'? 'active':''); ?>">
      All Projects
    </a>
  </li>
  <li class="nav-item">
    <a href="<?php echo e(route('portal.cashflow-detailed')); ?>" id="tab-per-bank-id" class="nav-link nav-link-title <?php echo e($type == 'detailed'? 'active':''); ?>">
      Per Project
    </a>
  </li>
</ul>

<div class="tab-content">
  <div class="tab-pane <?php echo e($type == 'conso'? 'active show':''); ?>" id="tab-conso">
    <?php if($type == 'conso'): ?>
      <?php echo $__env->make('reports.cashflow-summary.conso', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>
  </div>
  <div class="tab-pane <?php echo e($type == 'projects'? 'active show':''); ?>" id="tab-all-proj">
    <?php if($type == 'projects'): ?>
      <?php echo $__env->make('reports.cashflow-summary.all-projects', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>
  </div>
  <div class="tab-pane <?php echo e($type == 'detailed'? 'active show':''); ?>" id="tab-per-proj">
    <?php if($type == 'detailed'): ?>
    <?php echo $__env->make('reports.cashflow-summary.per-project', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/reports/cashflow-summary/_partials/tabmenu.blade.php ENDPATH**/ ?>