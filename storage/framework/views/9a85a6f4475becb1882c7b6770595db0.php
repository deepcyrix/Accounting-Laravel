<div class="row">
  <div class="col-12" id="project-dd">
    <select id="project-select" class="projectselect form-select col" name="project_id" <?php echo e(isset($req) ? 'required' : ''); ?> data-cy="project-dropdown-select">
      <option value="" disabled selected>--Select--</option>
    </select>
    <?php echo $__env->make('_partials.validation', [
      'invalid' => 'Select Project'
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
  <div class="col d-flex align-items-center">
    
    <a href="#" id="project-edit" class="d-none" ><i class="ti ti-pencil"></i> Edit</a>
  </div>
  <p class="text-muted form-text mb-0">
    Can't find the project? <a href="#" data-bs-toggle="modal" data-bs-target="#project-create-modal" id="project-create" data-cy="project-dropdown-create">Click Here</a> to create.
  </p>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/forms/fields/projects-dropdown.blade.php ENDPATH**/ ?>