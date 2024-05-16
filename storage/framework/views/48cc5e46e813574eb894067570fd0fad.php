<?php $__env->startSection('title', 'Custodians'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
  <?php echo $__env->make('_partials.tables.styles.header-dark', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<style>
  .alert-container .alert{
    width: 448px;
  }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header-actions'); ?>
  <div class="col-auto ms-auto">
    <div class="btn-list">
      <?php echo $__env->make('_partials.forms.search', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create custodians')): ?>
      <a data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"
        href="#" class="btn btn-primary store-record">
          <i class="ti ti-plus icon"></i>
        New
      </a>
      <?php endif; ?>
      <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['batch-delete custodians', 'import custodians'])): ?>
      <?php echo $__env->make('_partials.drop-actions', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <?php endif; ?>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
<div class="alert-container d-flex justify-content-end p-0" id="alert-con">
  <?php echo $__env->make('_partials.error-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php echo $__env->make('_partials.warning-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php echo $__env->make('_partials.danger-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <?php echo $__env->make('_partials.info-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</div>
  <div id="tag_container">
    <?php echo $__env->make('funding.custodians.table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('offcanvas'); ?>
<div class="offcanvas offcanvas-end" tabindex="-1" id="entity-add" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><span id="form-title">Add Custodian</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
    <div class="offcanvas-body">
      <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
      <?php echo csrf_field(); ?>
      <?php echo method_field('PATCH'); ?>
      <div class="row">
        <div class="mb-3">
          <label class="form-label required">Name</label>
          <input type="text" class="form-control" maxlength="15" name="name" placeholder="Enter custodian name" id="custodian_name" required>
          <?php echo $__env->make('_partials.validation', [
            'invalid' => 'enter custodian name'
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
        <div class="mb-3">
          <label class="form-label">Position</label>
          <input type="text" class="form-control" maxlength="15" name="position" placeholder="Enter position.." id="custodian_position">
          <?php echo $__env->make('_partials.validation', [
            'invalid' => 'enter custodian position'
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
        <div class="col-md-12 mb-3">
          <label class="form-label required">Email</label>
          <input type="email" class="form-control" name="email" placeholder="Email" id="custodian_email" required>
          <?php echo $__env->make('_partials.validation', [
            'invalid' => 'enter valid email'
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
        <div class="col-md-12 mb-3">
          <label class="form-label">Contact Number</label>
          <div class="d-flex mt-3 mb-3">
            <button class="btn btn-outline-primary me-2" id="selectMobile" type="button">
              Mobile
            </button>
            <button class="btn btn-outline-primary" id="selectTelephone" type="button">
              Telephone
            </button>
          </div>
          <input type="text" class="form-control mobile " name="contact_num" placeholder="Contact number(Mobile)" id="custodian_contactm" disabled>
          <input type="text" class="form-control telephone" name="contact_num" placeholder="Contact number(Telephone)" id="custodian_contactt" disabled>
          <?php echo $__env->make('_partials.validation', [
            'invalid' => 'enter valid contact number'
          ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
        <div class="d-flex justify-content-center mt-4">
          <button class="btn ms-auto flex-grow-1 me-2" type="button">
            Cancel
          </button>
          <button id="form-submit-btn" class="btn btn-primary flex-grow-1 me-2" type="submit">
            Save
          </button>
        </div>
      </div>
    </div>

    
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
<?php echo $__env->make('_partials.modals.batch-delete', ['url' => route(userside(). '.custodians.batchDelete')], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete', ['entity' => 'Custodian'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<script src="<?php echo e(asset('doi/js/vendors/select2.full.min.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.checkbox-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.tables.ajax-table-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.forms.search-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.batch-delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<script>
  $(document).on('click', '.store-record', function () {
    var url = route('<?php echo e(userside()); ?>' + '.custodians.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Custodian');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');

    //Clears out the whole inputs in the form
    $(':input','#offcanvas-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>

<script>
  $(document).on('click', '.update-record', function () {
    var mod_id = $(this).data('id');
    var offcanvas = $('#offcanvas-form');
    var url = route('<?php echo e(userside()); ?>' + '.custodians.update', mod_id);

    $('#form-title').text('Edit Custodian');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('<?php echo e(userside()); ?>' + '.custodians.edit', mod_id), function (data) {
      offcanvas.find('#custodian_name').val(data.name);
      offcanvas.find('#custodian_position').val(data.position);
      offcanvas.find('#custodian_email').val(data.email);
      offcanvas.find('#custodian_contactm').val(data.contact_num);
      offcanvas.find('#custodian_contactt').val(data.contact_num);
      offcanvas.find('#form-submit-btn').text('Update');
    });
  });
</script>
<script>
  IMask(
    document.getElementById('custodian_contactm'), {
      mask: '+{63}(000)000-00-00'
  });
  IMask(document.querySelector('#custodian_contactt'), {
      mask: '(000) 000-00-00',

  });
  $('.mobile').hide();
  $('.telephone').hide();
  $('#selectMobile').on('click', function(){
    $('#selectTelephone').removeClass("btn-primary")
    $('#selectTelephone').addClass("btn-outline-primary")
    $('#selectMobile').removeClass("btn-outline-primary")
    $('#selectMobile').addClass("btn-primary")
    $('.telephone').hide();
    $('.mobile').show();
    $('.telephone').attr('disabled','disabled');
    $('.mobile').removeAttr('disabled')
  })
  $('#selectTelephone').on('click', function(){
    $('#selectMobile').removeClass("btn-primary")
    $('#selectMobile').addClass("btn-outline-primary")
    $('#selectTelephone').removeClass("btn-outline-primary")
    $('#selectTelephone').addClass("btn-primary")
    $('.mobile').hide();
    $('.telephone').show();
    $('.mobile').attr('disabled','disabled');
    $('.telephone').removeAttr('disabled')
  })
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.'.userside(), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/funding/custodians/index.blade.php ENDPATH**/ ?>