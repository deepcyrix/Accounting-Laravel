<?php $__env->startSection('title','Vendors'); ?>

<?php $__env->startSection('page-styles'); ?>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<style type="text/css">
  .dtheader {
    background: #fff !important; color: #1ea1f1 !important; /*206bc4*/
  }
  .alert-container .alert{
    width: 448px;
    margin-bottom: 0px;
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
      <div class="col d-flex flex-column mb-4">
        <div class="card-body">
          
          <div class="row mb-3">
            <div class="col-4">
              <?php echo $__env->make('_partials.forms.search', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <div class="col-auto ms-auto">
              <div class="d-flex align-items-center">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create vendors')): ?>
                  <a class="store-vendor btn btn-primary store-record me-2" data-bs-toggle="modal" data-bs-target="#modal-vendor-create"
                  href="#">
                    <i class="ti ti-plus icon"></i>
                    New
                  </a>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('import vendors')): ?>
                  <a data-bs-toggle="modal" data-bs-target="#entity-import"
                  class="btn btn-outline-primary me-2">
                    Import
                  </a>
                <?php endif; ?>
                <?php echo $__env->make('_partials.drop-actions', [
                  'xlxs' => '#entity-export'
                ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              </div>
            </div>
          </div>
          <div id="tag_container">
            <?php echo $__env->make('portal.organization.master-lists.vendors.table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('modals'); ?>
<?php echo $__env->make('_partials.modals.vendor-create', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.batch-delete', ['url' => route('portal.vendors.batchDelete')], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.export', ['url' => route('portal.master-lists.vendors-xlsx')], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete', ['entity' => 'Vendor'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<input type="hidden" id="hidden-region">
<input type="hidden" id="hidden-city">

<div class="modal modal-blur fade" id="entity-import" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <form id="batch-approve-form" action="<?php echo e(route('portal.master-lists.import-vendor')); ?>" method="POST" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-primary"></div>
        <div class="modal-body text-center py-3">
          <h3 class="text-start mt-1">Import to Vendor </h4>  
          <div class="modal-body py-0 mt-3">
            <h4 class="text-start">Import Guidelines:</h4>
            <div class="d-flex guide-1 text-start mt-3">
              <span class="me-1">1.</span>
              <span>Ensure that your import file adheres to the correct format. To assist you, you may download our sample import file for comparison or directly input your data into the provided template.</span>
            </div>
            <div class="alert alert-important bg-warning-lt mt-3">
              <div class="d-flex">
                <div class="me-1">
                <i class="ti ti-alert-triangle icon text-yellow"></i>
                </div>
                <div class="text-start text-muted">
                  Note: If the import file is in incorrect format, it may result in data corruption or processing errors, leading to inaccurate information in your account.
                </div>
              </div>
            </div>
            <a class="btn btn-primary w-50 my-3" href="<?php echo e(asset('doi/import-templates/Sample-Vendor-Template.xlsx')); ?>" download="Sample-Vendor-Template.xlsx">Download Template</a>
            <div class="input-group custom-file-button py-3 px-4">
              <label class="input-group-text" for="inputGroupFile"><i class="ti ti-cloud-upload icon"></i></label>
              <input type="file" class="form-control rounded-end" name="importfile" id="inputGroupFile">
              <small class="text-muted form-text text-center w-100">Please upload a file less than 30 MB. Supported File Formats: XLS, XLSX</small>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                  Cancel
                </a></div>
              <div class="col"><button type="submit" class="btn btn-primary w-100" data-bs-dismiss="modal">
                  <i class="ti ti-file-import me-1"></i> Upload
                </button></div>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<?php echo $__env->make('_partials.validation-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.checkbox-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.tables.ajax-table-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.forms.search-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.batch-delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('_partials.modals.delete-js', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<script>
  // Modal related
  $(document).on('change', '#vendor-type', function() {
    const vendorType = $(this).val();

    // Set 'required' property and toggle visibility based on vendorType
    $('#first_name, #last_name').prop('required', vendorType === 'ind');
    $('.ind-div').toggle(vendorType === 'ind');

    $('#company_name').prop('required', vendorType === 'corp');
    $('#corp-div').toggle(vendorType === 'corp');

    $('#info-corp').toggle(vendorType== 'corp');
    $('#info-ind').toggle(vendorType== 'ind');

    var tin_html = $('.tin_html').html();
    $('#tin-ind').html('');
    $('#tin-corp').html('');
    if (vendorType === 'ind') {
      $('#tin-ind').append(tin_html);
    }
    else if (vendorType === 'corp') {
      $('#tin-corp').append(tin_html);
    }

    // Adjust the class of #tin-div based on customerType
    $('#tin-ind').toggleClass('col-lg-6', vendorType !== 'ind');
    $('#tin-corp').toggleClass('col-lg-12', vendorType === 'corp');

    $('#tin-ind').toggle(vendorType== 'ind')
    $('#tin-corp').toggle(vendorType== 'corp')

  });

  $(document).on('click', '.store-vendor', function() {
    var url = route('core.vendors.store');
    var modal = $('#modal-vendor-create');
    var form = $('#create-vendor-form');
    form[0].reset();
    form.attr('action', url);
    form.find('input[name=_method]').val('POST');
    modal.find('.modal-title').text('Create Vendor with Address');
    modal.find('#form-submit-btn').text('Create Vendor');
    modal.find('#vendor-type').val('ind').trigger('change');

    //Clears out the whole inputs in the form
    $(':input', '#modal-vendor-create')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);

    $('#country').val(null).trigger('change');
    $('#hidden-region').val('');
    $('#hidden-city').val('');
  });

  $(document).on('click', '.update-vendorx', function() {
    var vendor_id = $(this).data('id');
    var url = route('core.vendors.update',vendor_id);
    var form = $('#create-vendor-form');
    form[0].reset();
    form.attr('action', url);
    form.find('input[name=_method]').val('PATCH');

    // Remove or update the vendor_edit_id input
    form.find('input[name="vendor_edit_id"]').remove();
    var hiddenInput = $('<input>').attr({
      type: 'hidden',
      name: 'vendor_edit_id',
      value: vendor_id
    });
    form.append(hiddenInput);

    var modal = $('#modal-vendor-create');
    modal.find('.modal-title').text('Update Vendor Details');
    modal.find('#form-submit-btn').text('Update Vendor');


    $.get(route('vendor.fetch', vendor_id), function(data) {
      var vendorType = (data.vendor.company_name && data.vendor.first_name == null) ? 'corp' : 'ind';
      modal.find('#vendor-type').val(vendorType).trigger('change');

      if (vendorType === 'corp') {
        modal.find('#company_name').val(data.vendor.company_name);
      } else {
        modal.find('#first_name').val(data.vendor.first_name);
        modal.find('#middle_name').val(data.vendor.middle_name);
        modal.find('#last_name').val(data.vendor.last_name);
      }

      modal.find('input[name="tin"]').val(data.vendor.tin);
      modal.find('#email_address').val(data.vendor.email);
      modal.find('#contact_num').val(data.vendor.contact_num);
      modal.find('#line').val(data.vendor.line);
      // modal.find('#city').val(data.vendor.city);
      // modal.find('#region').val(data.vendor.region);
      setTimeout(function() {
        modal.find('#country').val(data.vendor.country).trigger('change');
      }, 500);
      $('#hidden-region').val(data.vendor.region);
      $('#hidden-city').val(data.vendor.city);
      modal.find('#zip').val(data.vendor.zip);
    });
  });

  // $(document).on('click','#form-submit-btn', function(){
  //   window.location.reload();
  // });
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.portal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/portal/organization/master-lists/vendors/index.blade.php ENDPATH**/ ?>