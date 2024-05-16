
<div class="row">
  <div class="col">
    <select id="customer-select" class="customerselect form-select" name="customer_id" required data-cy="customer-dropdown-select">
      <option value="" disabled selected>--Select Customer--</option>
    </select>
    <?php echo $__env->make('_partials.validation', [
      'invalid' => 'Select Customer'
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div class="position-absolute top-50 start-50 translate-middle d-none" id="select-loader">
      <div class="spinner-border" role="status"></div>
    </div>
  </div>
</div>
<p class="text-muted form-text">
  Can't find the customer? <a href="#" class="store-customer" data-bs-toggle="modal" data-bs-target="#modal-create" data-cy="customer-dropdown-create">Click Here</a> to create.
</p>

<div id="customer-details" class="fs-5 d-none">
  <div class="mb-1">
    <span class="me-1">TIN:</span>
    <span id="span-tin" class="badge badge-outline text-pink text-capitalize fw-normal fs-6" data-cy="customer-dropdown-tin">No TIN found</span>
  </div>
  <div class="mb-1">
    <span class="me-1">Address:</span>
    <span id="span-address" class="badge badge-outline text-pink text-capitalize fw-normal fs-6" data-cy="customer-dropdown-address">No Address Found</span>
  </div>
  <div class="mb-1">
    <span class="me-1">Email:</span>
    <span id="span-email" class="badge badge-outline text-pink text-capitalize fw-normal fs-6" data-cy="customer-dropdown-email">No Email Address Found</span>
  </div>
  <div class="mb-1">
    <span class="me-1">Contact:</span>
    <span id="span-contact" class="badge badge-outline text-yellow text-capitalize fw-normal fs-6" data-cy="customer-dropdown-contact">No Contact Number Found</span>
  </div>
</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/forms/fields/customers-dropdown.blade.php ENDPATH**/ ?>