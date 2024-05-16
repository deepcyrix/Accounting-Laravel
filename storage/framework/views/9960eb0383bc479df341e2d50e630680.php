<div class="row">
  <div class="col">
    <select id="vendor-select" class="vendorselect form-select" name="vendor_id" required>
      <option value="" disabled selected>--Select Payee--</option>
    </select>
      <?php echo $__env->make('_partials.validation', [
        'invalid' => 'Select Payee',
      ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div class="position-absolute top-50 start-50 translate-middle d-none" id="select-loader">
      <div class="spinner-border" role="status"></div>
    </div>
  </div>
  <!-- <div class="col-auto d-flex align-items-center">
    <a href="#" id="edit-link" class="update-vendor" style="display: none;" data-bs-toggle="modal" data-bs-target="#modal-vendor-create"><i class="ti ti-pencil"></i> Edit</a>
  </div> -->
</div>
<p class="text-muted form-text mb-0">
  Can't find the vendor? <a href="#" class="store-vendor" data-bs-toggle="modal" data-bs-target="#modal-vendor-create">Click Here</a> to create.
</p>

<?php if(!isset($isVoucher)): ?>
<div id="vendor-details" class="fs-5 d-none">
  <div class="mb-1">
    <span class="me-1">TIN:</span>
    <span id="span-tin" class="badge badge-outline text-pink text-capitalize fw-normal fs-6">No TIN found</span>
  </div>
  <div class="mb-1">
    <span class="me-1">Address:</span>
    <span id="span-address" class="badge badge-outline text-pink text-capitalize fw-normal fs-6">No Address Found</span>
  </div>
  <div class="mb-1">
    <span class="me-1">Email:</span>
    <span id="span-email" class="badge badge-outline text-pink text-capitalize fw-normal fs-6">No Email Address Found</span>
  </div>
  <div class="mb-1">
    <span class="me-1">Contact:</span>
    <span id="span-contact" class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">No Contact Number Found</span>
  </div>
</div>
<?php endif; ?>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/forms/fields/vendors-dropdown.blade.php ENDPATH**/ ?>