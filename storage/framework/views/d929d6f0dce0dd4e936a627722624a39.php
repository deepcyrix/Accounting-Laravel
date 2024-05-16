<?php $__env->startSection('title', 'Update Role'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
  <div class="container-fluid">
    <div class="row mb-2 mt-0">
    </div>

    <div id="tag_container">
      <div class="card">
        <div class="card-body">
          <form action="<?php echo e(route('core.roles.update', $role->id)); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>
            <div class="row">
              <div class="col-6 mb-3">
                <label for="form-label">Role</label>
                <input type="text" class="form-control" name="name" id="role-edit" placeholder="Enter Role Name" value="<?php echo e($role->name); ?>" required data-cy="role-name">
              </div>
              <div class="col-6 mb-3">
                <label for="form-label">Manual Permission</label>
                <select name="additional[]" id="permission_select" class="permission_select" multiple data-cy="role-permission">
                  <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($permission->name); ?>"><?php echo e($permission->name); ?></option>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <small class="form-hint mt-1">If you cannot find the Permission kindly manual select here.</small>
              </div>
            </div>
            <div class="row">
              <div class="col-6 mb-2">
                <label for="form-label">Organization</label>
                  <select name="active_organization_id" class="form-control">
                    <option value="0">-- SELECT ORGANIZATION --</option>
                    <?php $__currentLoopData = $organizations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $org): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($org->id); ?>"
                        <?php echo e($org->id == $role->active_organization_id ? 'selected' : ''); ?>>
                        <?php echo e($org->name); ?>

                      </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </select>
              </div>
            </div>
            <div class="row">
              <div class="row">
                <div class="col-md-12">
                  <div class="form-check">
                    <input type="checkbox" id="select-all" class="form-check-input">
                    <label class="form-check-label" for="select-all">Select All</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <ul class="list-group">
                    <?php $__currentLoopData = $entities->take($entities->count()/2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <li class="list-group-item">

                        <div class="checkbox">
                          <input type="checkbox" id="module" class="form-check-input module-chk">
                          <a data-bs-toggle="collapse" href=".verbs<?php echo e($module->name); ?>" data-cy="<?php echo e('module-' . $module->name); ?>">
                            <label><?php echo e($module->name); ?></label>
                          </a>
                        </div>

                        <div class="row">
                          <div class="col-md-4">
                            <ul class="list-group-flush show verbs<?php echo e(kebize($module->name)); ?>">
                              <?php $__currentLoopData = $module->verbs->take($module->verbs->count()/3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $verb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                              <li class="list-group-item">
                                <div class="checkbox">
                                  <input type="checkbox" data-cy="<?php echo e('perms-'. $verb->name . ' ' . kebize($module->name)); ?>" id="<?php echo e($module->name . '.' .$verb->name); ?>" name="permissions[]" value="<?php echo e($verb->name . ' ' . kebize($module->name)); ?>" class="form-check-input"
                                  <?php if(in_array(getPermissionId($verb->name.' '. kebize($module->name)), $rolePermissions)): echo 'checked'; endif; ?> >
                                  <label for="<?php echo e($module->name . '.' .$verb->name); ?>"><?php echo e($verb->name); ?></label>
                                </div>
                              </li>
                              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                          </div>
                          <div class="col-md-4">
                            <ul class="list-group-flush show verbs<?php echo e(kebize($module->name)); ?>" style="padding-left: 10px;">
                              <?php $__currentLoopData = $module->verbs->slice($module->verbs->count()/3, $module->verbs->count()/3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $verb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                              <li class="list-group-item">
                                <div class="checkbox">
                                  <input type="checkbox" data-cy="<?php echo e('perms-'. $verb->name . ' ' . kebize($module->name)); ?>" id="<?php echo e($module->name . '.' .$verb->name); ?>" name="permissions[]" value="<?php echo e($verb->name . ' ' . kebize($module->name)); ?>" class="form-check-input"
                                  <?php if(in_array(getPermissionId($verb->name.' '. kebize($module->name)), $rolePermissions)): echo 'checked'; endif; ?> >
                                  <label for="<?php echo e($module->name . '.' .$verb->name); ?>"><?php echo e($verb->name); ?></label>
                                </div>
                              </li>
                              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                          </div>
                          <div class="col-md-4">
                            <ul class="list-group-flush show verbs<?php echo e(kebize($module->name)); ?>" style="padding-left: 10px;">
                              <?php $__currentLoopData = $module->verbs->slice($module->verbs->count()*2/3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $verb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                              <li class="list-group-item">
                                <div class="checkbox">
                                  <input type="checkbox" data-cy="<?php echo e('perms-'. $verb->name . ' ' . kebize($module->name)); ?>" id="<?php echo e($module->name . '.' .$verb->name); ?>" name="permissions[]" value="<?php echo e($verb->name . ' ' . kebize($module->name)); ?>" class="form-check-input"
                                  <?php if(in_array(getPermissionId($verb->name.' '. kebize($module->name)), $rolePermissions)): echo 'checked'; endif; ?> >
                                  <label for="<?php echo e($module->name . '.' .$verb->name); ?>"><?php echo e($verb->name); ?></label>
                                </div>
                              </li>
                              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                          </div>
                        </div>
                      </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </ul>
                </div>
                <div class="col-md-6">
                  <ul class="list-group">
                    <?php $__currentLoopData = $entities->skip($entities->count()/2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <li class="list-group-item">

                        <div class="checkbox">
                          <input type="checkbox" data-cy="<?php echo e('perms-'. $verb->name . ' ' . kebize($module->name)); ?>" id="module" class="form-check-input module-chk">
                          <a data-bs-toggle="collapse" href=".verbs<?php echo e($module->name); ?>" data-cy="<?php echo e('module-' . $module->name); ?>">
                            <label><?php echo e($module->name); ?></label>
                          </a>
                        </div>

                        <div class="row">
                          <div class="col-md-4">
                            <ul class="list-group-flush show verbs<?php echo e(kebize($module->name)); ?>">
                              <?php $__currentLoopData = $module->verbs->take($module->verbs->count()/3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $verb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                              <li class="list-group-item">
                                <div class="checkbox">
                                  <input type="checkbox" data-cy="<?php echo e('perms-'. $verb->name . ' ' . kebize($module->name)); ?>" id="<?php echo e($module->name . '.' .$verb->name); ?>" name="permissions[]" value="<?php echo e($verb->name . ' ' . kebize($module->name)); ?>" class="form-check-input"
                                  <?php if(in_array(getPermissionId($verb->name.' '. kebize($module->name)), $rolePermissions)): echo 'checked'; endif; ?> >
                                  <label for="<?php echo e($module->name . '.' .$verb->name); ?>"><?php echo e($verb->name); ?></label>
                                </div>
                              </li>
                              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                          </div>
                          <div class="col-md-4">
                            <ul class="list-group-flush show verbs<?php echo e(kebize($module->name)); ?>" style="padding-left: 10px;">
                              <?php $__currentLoopData = $module->verbs->slice($module->verbs->count()/3, $module->verbs->count()/3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $verb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                              <li class="list-group-item">
                                <div class="checkbox">
                                  <input type="checkbox" data-cy="<?php echo e('perms-'. $verb->name . ' ' . kebize($module->name)); ?>" id="<?php echo e($module->name . '.' .$verb->name); ?>" name="permissions[]" value="<?php echo e($verb->name . ' ' . kebize($module->name)); ?>" class="form-check-input"
                                  <?php if(in_array(getPermissionId($verb->name.' '. kebize($module->name)), $rolePermissions)): echo 'checked'; endif; ?> >
                                  <label for="<?php echo e($module->name . '.' .$verb->name); ?>"><?php echo e($verb->name); ?></label>
                                </div>
                              </li>
                              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                          </div>
                          <div class="col-md-4">
                            <ul class="list-group-flush show verbs<?php echo e(kebize($module->name)); ?>" style="padding-left: 10px;">
                              <?php $__currentLoopData = $module->verbs->slice($module->verbs->count()*2/3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $verb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                              <li class="list-group-item">
                                <div class="checkbox">
                                  <input type="checkbox" data-cy="<?php echo e('perms-'. $verb->name . ' ' . kebize($module->name)); ?>" id="<?php echo e($module->name . '.' .$verb->name); ?>" name="permissions[]" value="<?php echo e($verb->name . ' ' . kebize($module->name)); ?>" class="form-check-input"
                                  <?php if(in_array(getPermissionId($verb->name.' '. kebize($module->name)), $rolePermissions)): echo 'checked'; endif; ?> >
                                  <label for="<?php echo e($module->name . '.' .$verb->name); ?>"><?php echo e($verb->name); ?></label>
                                </div>
                              </li>
                              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                          </div>
                        </div>
                      </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </ul>
                </div>
              </div>
              <div class="col-12 d-flex flex-sm-row flex-column justify-content-end mt-1">
              <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create roles')): ?>
                <button type="submit" class="btn btn-primary glow mb-1 mb-sm-0 mr-0 mr-sm-1 me-1" data-cy="submit">Save
                  changes</button>
              <?php endif; ?>
                <button type="reset" class="btn btn-light">Reset</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.checkbox-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<script type="text/javascript">
  // $('.module-chk').on('click', function() {
  //   $(this).closest('tr').find(':checkbox').prop('checked', this.checked);
  // });
  $('.module-chk').on('click', function() {
    $(this).closest('li').find(':checkbox').prop('checked', this.checked);
  });
</script>
<script>
  $(".permission_select").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Permissions.."
  });
</script>
<script>
  document.addEventListener("DOMContentLoaded", function() {
    // Get the "Select All" checkbox
    var selectAllCheckbox = document.getElementById("select-all");

    // Get all the checkboxes in the list
    var checkboxes = document.querySelectorAll(".form-check-input");

    // Add event listener to the "Select All" checkbox
    selectAllCheckbox.addEventListener("change", function() {
      var isChecked = selectAllCheckbox.checked;

      // Set the checked state of all checkboxes in the list
      checkboxes.forEach(function(checkbox) {
        checkbox.checked = isChecked;
      });
    });
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.deep', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/core/roles/edit.blade.php ENDPATH**/ ?>