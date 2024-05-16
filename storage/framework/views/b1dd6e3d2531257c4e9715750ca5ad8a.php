<?php $__env->startSection('title', $organization->name. ' Document Settings'); ?>

<?php $__env->startSection('page-styles'); ?>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/pages/outflows.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset ('doi/css/styles/pages/doc-headers.css')); ?>">
<style>
  .alert-container .alert{
    width: 448px;
  }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header-actions'); ?>
  <div class="col-auto ms-auto">
    <div class="btn-list">
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create approvers')): ?>
      <a class="ms-1 store-record-approver btn btn-outline-primary" href="javascript:void(0);"
         data-bs-toggle="modal" data-bs-target="#entity-add-approver">
          <i class="ti ti-plus icon"></i> New Approver
      </a>
      <?php endif; ?>
      <a class="ms-1 store-record btn btn-primary" href="javascript:void(0);"
         data-bs-toggle="modal" data-bs-target="#entity-add">
          <i class="ti ti-plus icon"></i> New Signatory
      </a>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
  <div class="alert-container p-0" id="alert-con" >
    <?php echo $__env->make('_partials.error-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_partials.warning-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_partials.danger-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_partials.info-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
  <div class="card">
    <div class="row g-0">
      <div class="col-3 d-md-block border-end">
        <?php echo $__env->make('portal.organization._partials.sidemenu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      </div>
      <div class="col d-flex flex-column">
        <div class="card-body">
          <div class="mb-4">
            <h2 class="mt-1">Signatories Setting</h2>
            <p>All information here will be shown in your Organization's Document footer</p>
          </div>
          <div class="px-3">
            <?php $__empty_1 = true; $__currentLoopData = $defaultSignatories->groupBy('document_type'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $documentType => $signatoryGroup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <h3 class="card-title mt-4 text-primary"><?php echo e(kebabToWords($documentType)); ?></h3>
              <section id="outflows-footer" class="mb-3">
                <div class="row d-flex justify-content-center text-center">
                  <?php $__currentLoopData = $signatoryGroup; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $signatory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <div class="signatory-entry col-4 mb-3">
                    <div class="sign-title prim"><?php echo e($signatory->title); ?>:
                      <a class="ms-1 update-record text-decoration-none cursor-pointer" href="javascript:void(0);"
                      data-id="<?php echo e(encrypt($signatory->id)); ?>"
                      data-bs-toggle="modal" data-bs-target="#entity-add">
                        <i class="ti ti-edit"></i>
                      </a>
                      <a class="text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="<?php echo e(route('portal.organization.document-settings.destroy', encrypt($signatory->id))); ?>"><i class="ti ti-trash"></i>
                      </a>
                    </div>
                    <div>
                      <div id="prep-by" class="fw-bold mt-4"><?php echo e($signatory->name); ?></div>
                      <small class="text-danger existential">
                        <?php if(!$approvers->contains('name', $signatory->name)): ?>
                          Approver does not exist.
                        <?php endif; ?>
                      </small>
                    </div>
                    <div id="position"><?php echo e($signatory->position); ?></div>
                  </div>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
              </section>
              <?php if(!$loop->last): ?>
              <hr />
              <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <h3 class="card-title mt-4 text-primary">No settings yet..</h3>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
<?php echo $__env->make('_partials.modals.delete', ['entity' => 'Signatory Settings'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<div class="modal modal-right fade" id="entity-add" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title" id="offcanvasEndLabel"><i class="ti ti-battery-automotive me-1"></i><span id="form-title">Add Signatory For </span><span id="doc_model">model</span></h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="#" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
        <div class="modal-body">
          <?php echo csrf_field(); ?>
          <?php echo method_field('PATCH'); ?>
          <div class="mb-3">
            <label class="form-label">Apply to:</label>
            <select id="mod-select" class="form-select modselect" name="document_type" required>
              <option value="">None</option>
              <?php $__currentLoopData = $modules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($module); ?>"><?php echo e(kebabToWords($module)); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php echo $__env->make('_partials.validation', [
                'invalid' => 'select module'
              ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>
          <div class="mb-3">
            <label class="form-label required">Signatory Role Title</label>
            <small class="form-hint">example: Prepared By, Reviewied By, Approved By, etc.</small>
            <input type="text" class="form-control" name="title" placeholder="Enter title" id="validationTitle" required>
            <?php echo $__env->make('_partials.validation', [
              'invalid' => 'enter title'
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>
          <div class="mb-3">
            <label class="form-label required">Name</label>
            

            <select name="name" id="validationName" class="form-select" required>
              <option value="" disabled selected>Select Approver</option>
              <?php $__currentLoopData = $approvers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $approver): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($approver->name); ?>"
                  data-position="<?php echo e($approver->position); ?>">
                  <?php echo e($approver->name); ?>

                </option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php echo $__env->make('_partials.validation', [
              'invalid' => 'select signatory'
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>
          <div class="mb-3">
            <label class="form-label required">Position</label>
            <input type="text" class="form-control" name="position" placeholder="Position" id="validationPosition" required readonly>
            <?php echo $__env->make('_partials.validation', [
              'invalid' => 'enter position'
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>
          <div class="mb-3">
            <label class="form-label">Level (Optional)
              <span class="form-help" data-bs-toggle="popover" data-bs-placement="top"
              data-bs-content="<p>The hierarchy level determines the order in which the signatories will appear in the document (1 - means they will show first, 2 means second and so on and so forth). If no number is entered, it will automatically increment from the latest entry level. <br>
                (Sample entry: 1, 2, 3)</p>
              "
              data-bs-html="true">?</span>

            </label>
            
            <input type="number" step="1" min="0" class="form-control" name="level" placeholder="Enter level" id="validationLevel">
            <?php echo $__env->make('_partials.validation', [
              'invalid' => 'enter level'
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn ms-auto" type="button" data-bs-dismiss="modal" aria-label="Close">
            Cancel
          </button>
          <button id="form-submit-btn" class="btn btn-primary me-auto" type="submit">
            Save
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create approvers')): ?>
<div class="modal modal-right fade" id="entity-add-approver" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="form-title">Add Approver</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?php echo e(route('portal.approvers.store')); ?>" data-ajax="true" class="needs-validation" novalidate id="approver-form" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('POST'); ?>
        <div class="modal-body">
          <div class="mb-3">
            <div class="d-flex py-1 align-items-center">
              <div class="flex-fill">
                <div class="form-label required">Name</div>
                <input type="text" id="approver-name" name="name" placeholder="enter name.." class="form-control" required/>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <div class="d-flex py-1 align-items-center">
              <div class="flex-fill">
                <div class="form-label required">Position</div>
                <input type="text" id="approver-pos" name="position" placeholder="write position.." class="form-control" required/>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Remarks</label>
            <textarea class="form-control" name="remarks" rows="3" placeholder="Remarks"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn" data-bs-dismiss="modal">Close</button>
          <button type="submit" id="form-submit-btn" class="btn btn-primary">Save changes</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<script type="text/javascript">
  $(".modselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Module..",
    dropdownParent: $('#entity-add')
  });
</script>
<script>
  $(document).on('click', '.store-record', function () {
    var url = route('portal.organization.document-settings.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Signatory For ');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');
    offcanvas.find('#form-submit-btn').text('Save');

    $('#offcanvas-form')[0].reset();
    offcanvas.find('#mod-select').val(null).trigger('change');
    offcanvas.find('#validationName').val(null).trigger('change');
    $(':input','#offcanvas-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>
<script>
  $(document).on('click', '.update-record', function () {
    var settings_id = $(this).data('id');
    var offcanvas = $('#offcanvas-form');
    var url = route('portal.organization.document-settings.update', settings_id);

    $('#form-title').text('Edit Signatory For ');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('portal.organization.document-settings.edit', settings_id), function (data) {
      offcanvas.find('#mod-select').val(data.signatory.document_type).trigger('change');

      offcanvas.find('#validationTitle').val(data.signatory.title);
      offcanvas.find('#validationName').val(data.signatory.name).trigger('change');
      offcanvas.find('#validationPosition').val(data.signatory.position);
      offcanvas.find('#validationLevel').val(data.signatory.level);

      offcanvas.find('#form-submit-btn').text('Save changes');
    });
  });
</script>
<script>
  $("#validationName").select2({
     dropdownAutoWidth: true,
     width: '100%',
     placeholder: "Select Approver",
     // dropdownParent: $('#modal-create')
     dropdownParent: $('#validationName').parent()
   });
   $('#validationName').on('change',function(){
     var offcanvas = $('#offcanvas-form');
     var position = $(this).find(':selected').data('position');
     offcanvas.find('#validationPosition').val(position);
   })
   function appendOption(val) {
     $('#validationName').append(val).trigger('change');
   }
</script>

<script>
  $(document).on('click', '.store-record-approver', function () {
    $('#approver-form')[0].reset();
  })

  $(document).on('submit', '#approver-form', function (event) {
    var e = $('#approver-form')[0]
    event.preventDefault();
    if (e.checkValidity() === false) {
      return;
    }

    var form = new FormData(e);
    $.ajax({
      url: $('#approver-form').attr('action'),
      type: 'POST',
      data: form,
      processData: false,
      contentType: false,
      success: (response) => {
        $('#entity-add-approver').modal('hide');

        appendOption(`<option value="${form.get('name')}" data-position="${form.get('position')}">${form.get('name')}</option>"`)

        let alert = document.getElementById("alert-success")
        alert.classList.remove("d-none", "fade-out"); // Remove both classes
        document.getElementById("success-msg").innerHTML = response.message;
        setTimeout(function() {
          alert.classList.add('fade-out');
        }, 1100);
      }
    })
  });

</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/organization/document-settings.blade.php ENDPATH**/ ?>