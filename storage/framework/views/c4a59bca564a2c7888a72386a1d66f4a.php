
<div>
  <form action="<?php echo e(route(userside(). '.bank-transactions.import')); ?>" method="POST" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-primary"></div>
      <div class="modal-body text-center py-3">
      <h3 class="text-start mt-1">Import to Bank : <span class="text-blue"><?php echo e($bankAccount->bank_filter); ?></span></h4>
        <div class="modal-body py-0 mt-3">
          <!-- import guides -->
          <h4 class="text-start">Import Guidelines:</h4>
          <div class="d-flex flex-column">
            <div class="d-flex guide-1 text-start">
              <span class="me-1">1.</span>
              <span>Please ensure that the bank account specified for the import is accurate. Confirm the details before initiating the import process to avoid any discrepancies.</span>
            </div>
            <div class="d-flex guide-1 text-start mt-3">
              <span class="me-1">2.</span>
              <span>Ensure that your import file adheres to the correct format. To assist you, you may download our sample import file for comparison or directly input your data into the provided template.</span>
            </div>
          </div>
          <!-- download template -->
          <a class="btn btn-primary w-50 my-3" href="<?php echo e(asset('doi/import-templates/Sample-Bank-Transaction-Template.xlsx')); ?>" download="Sample-Bank-Transaction-Template.xlsx">Download Template</a>
          <!-- <button class="btn btn-primary w-50 my-3"></button> -->
          <div class="alert alert-important bg-warning-lt">
            <div class="d-flex">
              <div class="me-1">
              <i class="ti ti-alert-triangle icon text-yellow"></i>

              </div>
              <div class="text-start text-muted">
                Note: If the import file is in incorrect format, it may result in data corruption or processing errors, leading to inaccurate information in your account.
              </div>
            </div>
          </div>
          <!-- input fileupload -->
          <div class="input-group custom-file-button  py-3 px-5">
            <label class="input-group-text" for="inputGroupFile"><i class="ti ti-cloud-upload icon"></i></label>
            <input type="file" name="importFile" class="form-control <?php $__errorArgs = ['importFile'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> rounded-end" accept=".xls, .xlsx">
            <input type="hidden" name="bank_account_id" value="<?php echo e(encrypt($bankAccount->id)); ?>">
            <small class="text-muted form-text text-center w-100">Please upload a file less than 30 MB. Supported File Formats: XLS, XLSX</small>
          </div>
          <p>
            <small>
                <?php $__errorArgs = ['importFile'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-danger"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </small>
          </p>
          

          <div class="alert alert-important bg-blue-lt">
            <div class="d-flex flex-column mt-1">
              <div class="d-flex guide-1 text-start text-muted">
                <div class="d-flex me-1">
                  <i class="ti ti-info-circle icon text-blue"></i>
                </div>
                <div class="d-flex flex-column">
                  <span class="alert-title">Tips:</span>
                  <div class="d-flex mt-2">
                    <span class="me-2 fw-500">1.</span>
                    <span class="fw-500">File Format Conversion:</span>
                  </div>
                  <div class="d-flex">
                    <span class="ms-3">If your files are in different formats, consider using online or offline converters to convert them into the accepted file format.</span>
                  </div>
                  <div class="d-flex mt-1">
                    <span class="me-1 fw-500">2.</span>
                    <span class="fw-500">Data Consistency:</span>
                  </div>
                  <div class="d-flex">
                    <span class="ms-3">Ensure that the data in your import file is consistent and follows the required conventions. Inconsistent or improperly formatted data may lead to import errors.</span>
                  </div>
                  <div class="d-flex mt-1">
                    <span class="me-1 fw-500">3.</span>
                    <span class="fw-500">Column Headings Accuracy:</span>
                  </div>
                  <div class="d-flex">
                    <span class="ms-3">Double-check the accuracy of column headings in your file. Accurate column headings help in seamless mapping and prevent misinterpretation of data during the import process.</span>
                  </div>
                  <div class="d-flex mt-1">
                    <span class="me-1 fw-500">4.</span>
                    <span class="fw-500">Remove Unnecessary Information:</span>
                  </div>
                  <div class="d-flex">
                    <span class="ms-3">Prior to uploading, remove any unnecessary or redundant information from your file. This streamlines the import process and reduces the risk of errors.</span>
                  </div>
                  <div class="d-flex mt-1">
                    <span class="me-1 fw-500">5.</span>
                    <span class="fw-500">Backup Your Data:</span>
                  </div>
                  <div class="d-flex">
                    <span class="ms-3">Before initiating the import, consider creating a backup of your data. This precautionary step ensures that you can revert to the previous state in case of unexpected issues.</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <div class="w-100">
          <div class="row">
            <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                Cancel
              </a></div>
            <div class="col">
              <button type="submit" class="btn btn-primary w-100">
                <i class="ti ti-file-import me-1"></i> Import
              </button>
            </div>
            
          </div>
        </div>
      </div>
    </div>
  </form>

</div>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/livewire/b-t-import.blade.php ENDPATH**/ ?>