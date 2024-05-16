<div class="row">
  <div class="col-12" id="project-dd">
    <select id="project-select" class="projectselect col-" name="project_id" required>
      <option value="" disabled selected>--Select--</option>
    </select>
    <?php echo $__env->make('_partials.validation', [
      'invalid' => 'Select project that have contract payment terms',
     ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
  <div class="col d-flex align-items-center">
    
    <a href="#" id="project-edit" class="d-none" ><i class="ti ti-pencil"></i> Edit</a>
  </div>
  <p class="text-muted form-text">
    Can't find the project?<br><a href="#" data-bs-toggle="modal" data-bs-target="#project-create-modal" id="project-create">Click Here</a> to create.
    <a href="#" id="term-add" class="d-none">Add Term? <i class="ti ti-external-link"></i></a>
  </p>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/forms/fields/projects-dropdown-billing.blade.php ENDPATH**/ ?>