<?php $__env->startSection('title', 'Signatories'); ?>

<?php $__env->startSection('vendor-styles'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
  <?php echo $__env->make('_partials.tables.styles.header-dark', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header-actions'); ?>
  <div class="col-auto ms-auto">
    <div class="btn-list">
      <?php echo $__env->make('_partials.forms.search', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <a data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"
        href="#" class="btn btn-primary store-record">
          <i class="ti ti-rubber-stamp icon"></i>
        Add Signatory
      </a>
      <?php echo $__env->make('_partials.drop-actions', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
  <div id="tag_container">
    <?php echo $__env->make('core.signatories.table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('offcanvas'); ?>
<div class="offcanvas offcanvas-end" tabindex="-1" id="entity-add" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-rubber-stamp me-1"></i><span id="form-title">Add Signatory</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
    <div class="offcanvas-body">
      <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PATCH'); ?>
        <div class="row">
          <div class="mb-3" id="module">
            <label class="form-label required">Module</label>
            <select class="module-select" name="module" id="mod-type" required>
              <option></option>
              <?php $__currentLoopData = $modelsWithSignatories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $model): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($model['model']); ?>"><?php echo e($model['name']); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <div class="valid-feedback">
              Looks good!
            </div>
            <div class="invalid-feedback">
              Please select module type
            </div>
          </div>

          <div class="mb-3" id="cust-div" style="display: none;">
            <label class="form-label required labeled">Model <i>(can select multiple)</i></label>
            <select class="cust-select" id="custselect" name="selentries[]" multiple>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label required">Title</label>
            <input type="text" class="form-control" name="title" placeholder="Enter title (e.g Liquidated by, Received by..)" id="validationTitle" required>
            <div class="valid-feedback">
              Looks good!
            </div>
            <div class="invalid-feedback">
              Please enter title
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label required">Name</label>
            <input type="text" class="form-control" name="name" placeholder="Enter name of the person" id="validationName" required>
            <div class="valid-feedback">
              Looks good!
            </div>
            <div class="invalid-feedback">
              Please enter name
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label required">Position</label>
            <input type="text" class="form-control" name="position" placeholder="Enter position of the person" id="validationPosition" required>
            <div class="valid-feedback">
              Looks good!
            </div>
            <div class="invalid-feedback">
              Please enter position name
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Level</label>
            <input type="number" class="form-control" name="level" placeholder="Enter level" id="validationLevel">
            <div class="valid-feedback">
              Looks good!
            </div>
            <div class="invalid-feedback">
              Please enter level name
            </div>
          </div>
        </div>
    </div>
    <div class="offcanvas-footer">
      <button id="form-submit-btn" class="btn btn-primary float-end" type="submit">
        SAVE
      </button>
    </div>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
<?php echo $__env->make('_partials.modals.batch-delete', ['url' => route('core.signatories.batchDelete')], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete', ['entity' => 'Signatory'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.checkbox-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.tables.ajax-table-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.forms.search-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.batch-delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<script type="text/javascript">
  $(".org-select").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Organizations..",
    dropdownParent: $('#entity-add')
  });
  $(".cust-select").select2({
    dropdownAutoWidth: true,
    width: '100%',
    dropdownParent: $('#entity-add')
  });
  $(".module-select").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Module..",
    dropdownParent: $('#entity-add')
  });

</script>
<script>
  $(document).ready(function() {
    // Event listener for module select change
    $('#mod-type').on('change', function() {
      var selectedModel = $(this).val();
      var selectedModelText = $(this).find('option:selected').text();
      var relatedData = <?php echo json_encode($modelsWithSignatories); ?>;

      // Find the selected model based on the value
      var selectedModelData = relatedData.find(function(item) {
        return item.model === selectedModel;
      });

      // Clear previous options
      $('#custselect').empty();
      $('.labeled').html(selectedModelText);

      // Populate options based on selected model
      selectedModelData.data.forEach(function(item) {
        $('#custselect').append('<option value="' + item.id + '">' + item.code + '</option>');
      });

      // Show the second select div
      $('#cust-div').show();
    });
  });
</script>

<script>
  $(document).on('click', '.store-record', function () {
    var url = route('core.signatories.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Signatory');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');

    $('#module').show();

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
    var url = route('core.signatories.update', mod_id);
    $('#module').hide();
    $('#cust-div').hide();

    $('#form-title').text('Edit Signatory');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('core.signatories.edit', mod_id), function (data) {
      offcanvas.find('input[name="title"]').val(data.title);
      offcanvas.find('input[name="name"]').val(data.name);
      offcanvas.find('input[name="position"]').val(data.position);
      offcanvas.find('input[name="level"]').val(data.level);
      offcanvas.find('#form-submit-btn').text('UPDATE');
    });
  });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.deep', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/core/signatories/index.blade.php ENDPATH**/ ?>