<style>
  fieldset {
  border: 1px solid #ccc;
  position: relative;
  padding-top: 1em;
  /* width: auto;
  height: auto; */
  display: block
}

legend {
  position: absolute;
  top:-15px;
  left:3px;
  background: #FAFBFC;
  padding: 4px 5px;
  color: #000;
  font-size: 0.8rem;
  font-weight: 500;
  width: fit-content;
  text-transform: uppercase;
}

</style>
<div class="modal modal-blur fade" id="modal-create" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document" >
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Create Customer with Address</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form class="needs-validation" data-ajax="true" novalidate id="create-customer-form" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('POST'); ?>
        <div class="modal-body pb-2">
            <div class="row m-2">
              <div class="col-7 me-3 row">
                <fieldset class="col mb-4" id="type">
                  <legend class="text-muted">Customer Type:</legend>
                  <div class="px-2">
                    <label class="form-label required">Type</label>
                    <select class="form-control mb-0" name="type" id="customer-type" required>
                      <option value="ind" selected>Individual</option>
                      <option value="corp">Corporate</option>
                    </select>
                    <?php echo $__env->make('_partials.validation', [
                      'invalid' => 'select customer type'
                    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                  </div>
                </fieldset>
                <div class="tin_html" style="display: none;">
                  
                  <div class="px-2">
                    <label class="form-label">TIN</label>
                    <input type="text" class="regexInput form-control" name="tin" placeholder="Enter TIN" id="tin" maxlength="12" minlength="9">
                    <div class="valid-feedback">
                      Looks good!
                    </div>
                  </div>
                </div>
                <fieldset class="col mb-4" id="tin-ind">
                  
                </fieldset>
                <fieldset class="col-12 mb-4">
                  <legend class="text-muted" id="info-ind">Personal Info:</legend>
                  <legend class="text-muted" id="info-corp">Company Info:</legend>
                  <div class="row">
                    <div class="col-lg-12 mb-2" id="corp-div" style="display: none;">
                      <div class="px-2">
                        <label class="form-label required">Company Name</label>
                        <input type="text" class="form-control" name="company_name" placeholder="Enter Company Name" id="company_name" required>
                        <?php echo $__env->make('_partials.validation', [
                          'invalid' => ' company name'
                        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      </div>
                    </div>
                    <div class="col-7" id="tin-corp">
                      
                    </div>
                    <div class="col-6 ind-div">
                      <div class="ps-2">
                        <label class="form-label required">First Name</label>
                        <input type="text" class="form-control ps-2" name="first_name" placeholder="Enter First Name" id="first_name" required>
                        <?php echo $__env->make('_partials.validation', [
                          'invalid' => ' first name'
                        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      </div>
                    </div>
                    <div class="col-6 ind-div">
                      <div class="pe-2">
                        <label class="form-label pe-2">Middle Name</label>
                        <input type="text" class="form-control" name="middle_name" placeholder="Enter Middle Name" id="middle_name">
                        <div class="valid-feedback">
                          Looks good!
                        </div>
                      </div>
                    </div>
                    <div class="col-12 mt-2 ind-div">
                      <div class="px-2">
                        <label class="form-label required">Last Name</label>
                        <input type="text" class="form-control" name="last_name" placeholder="Enter Last Name" id="last_name" required>
                        <?php echo $__env->make('_partials.validation', [
                          'invalid' => ' last name'
                        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                      </div>
                    </div>
                  </div>
                </fieldset>
                <fieldset class="col-12">
                  <legend class="text-muted">Contact Details:</legend>
                  <div class="row">
                    <div class="col-6">
                      <div class="ps-2">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-control" name="email" placeholder="Enter Email Address" id="email_address">
                        <div class="valid-feedback">
                          Looks good!
                        </div>
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="pe-2">
                        <label class="form-label">Contact</label>
                        <input type="text" class="regexInput form-control" maxlength="12" minlength="7" name="contact_num" placeholder="Enter Contact Number" id="contact_num">
                        <div class="valid-feedback">
                          Looks good!
                        </div>
                      </div>
                    </div>
                  </div>
                </fieldset>
              </div>
              <div class="col-5 row">
                <fieldset class="col-12">
                  <legend class="text-muted">Address:</legend>
                  <div class="px-2">
                    <?php echo $__env->make('_partials.forms.fields.address-fields-nullable', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                  </div>
                </fieldset>
              </div>
            </div>
        </div>
        <div class="modal-footer px-4">
          <a href="#" class="btn btn-outline ms-auto" data-bs-dismiss="modal">
            Cancel
          </a>
          <button type="submit" id="form-submit-btn" class="btn btn-primary">
            Create Customer
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
  $(document).ready(function() {
    $("#create-customer-form").submit(function(event) {
      $("#form-submit-btn").prop("disabled", true);
      setTimeout(function() {
        $("#form-submit-btn").prop("disabled", false);
      }, 5000); // 5 seconds delay (5000 milliseconds)
    });
  });
</script>
<?php $__env->stopPush(); ?>

<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/modals/customer-create-nullable.blade.php ENDPATH**/ ?>