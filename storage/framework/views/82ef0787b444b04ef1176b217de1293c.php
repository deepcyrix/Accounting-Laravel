<?php $__env->startSection('title', 'Media Uploader for '. snakeToWords(singularize(method_exists($modelClass,'getTableName') ? $modelClass->getTableName() : $modelClass->getTable()))); ?>


<?php $__env->startSection('vendor-styles'); ?>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/styles/forms/select2/select2-first-style.css')); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset('doi/css/vendors/dropzone/dropzone.min.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('doi/css/styles/interface/plugins/sweetalert2.min.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-styles'); ?>
  <?php echo $__env->make('_partials.tables.styles.header-dark', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <style>
  .border-dashed{
    border: 2px dashed #206bc4;
  }
  .dropzone .dz-preview.dz-image-preview{
    background-color: transparent;
  }
  .dz-progress{
    display:none;
  }
  .dz-error-mark{
    display:none;
  }
  .dz-success-mark{
    display:none;
  }
  .dz-remove{
    background: transparent;
    color: #d63939 ;
    border-color: transparent;;
  }
  .alert-container .alert{
    width: 448px;
    margin-bottom: 0px;
  }
  </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header-actions'); ?>
<div class="col-auto ms-auto">
  <div class="alert-container d-flex justify-content-end p-0 m-0" id="alert-con">
    <?php echo $__env->make('_partials.error-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_partials.warning-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_partials.danger-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('_partials.info-alert', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-center">
  <div class="card p-3 m-5 mt-4 mb-4" style="width:70%">
    <div class="container-fluid">
      
      <form action="">
        <label class="form-label fs-3">Attachment Files </label>
          <div class="dropzone dropzone-area border-dashed bg-info-lt" id="myDropzone">
              <div class="dz-message">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-upload" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2"></path>
                <polyline points="7 9 12 4 17 9"></polyline>
                <line x1="12" y1="4" x2="12" y2="16"></line>
              </svg>
              Drop Files Here To Upload
              </div>

          </div>
        <div id="added-form">
        </div>
        <button type="submit" id="submit-all" class="btn btn-block btn-primary mt-2">
          <i class="bx bx-check d-block d-sm-none"></i>
          <span class="d-none d-sm-block"><i class="bx bx-cloud-upload"></i> Upload</span>
        </button>
      </form>
    </div>
  </div>
</div>


<?php $__env->stopSection(); ?>

<?php $__env->startSection('vendor-scripts'); ?>
<script src="<?php echo e(asset('doi/js/vendors/select2.full.min.js')); ?>"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('page-scripts'); ?>
<script src="<?php echo e(asset('doi/js/vendors/dropzone/dropzone.min.js')); ?>"></script>

<script>
  var myDropzone = new Dropzone("div#myDropzone", {
    url:'<?php echo e(route("core.media-files.multipleStore", ["folder"=> $folder,"model"=> class_basename($modelClass),"id" => encrypt($modelClass->code)])); ?>', // This will be the url where the action attribute
    autoProcessQueue: false, // false for autoprocessQueue since it will be use along with the other data
    addRemoveLinks: true,
    dictRemoveFile: "Remove", // This include the remove button
    parallelUploads: 10,
    maxFiles: 10,
    maxFilesize: 10, // MB
    acceptedFiles: "image/jpeg,image/png,application/pdf,.doc,.docx,.txt",
    paramName: "attachment", // this will be the parameter name of the dropzone
    headers: { 'X-CSRF-TOKEN': "<?php echo e(csrf_token()); ?>" }, // generate another csrf_token as this is another url
    init: function(){
      var dzClosure = this;
      //every upload of file will create a form
      this.on("addedfile", file => {
        if(file.size > (1024 * 1024 * 10)) // not more than 10mb and will remove the files
        {
          var errorToast = `
          <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" >
              <div class="d-flex">
              <div class="me-1">
                <i class="ti ti-alert-circle icon"></i>
              </div>
              <div id="error-msg" class="error-msg">
                Please upload less than 10MB
              </div>
              </div>
              <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
          </div>
          `;
          $('#alert-con').append(errorToast);
          this.removeFile(file);
        }
        $('#added-form').append(`<div class="row" id="`+file.upload.uuid+`">
              <div class="col-6 mt-2">
                <div class="form-group">
                  <label for="name" class="form-label fs-4">File Name
                    <strong>
                      <sup class="text-danger">*</sup>
                    </strong>
                  </label>
                  <input type="text" name="name" id="name`+file.upload.uuid+`" value="`+file.name+`" class="form-control" required>
                </div>
              </div>
              <div class="col-5 mt-2">
                <div class="form-group">
                  <label for="remarks" class="form-label fs-4">Remarks</label>
                  <textarea type="text" name="remarks" id="remarks`+file.upload.uuid+`" class="form-control"  rows="3" maxchar="250"></textarea>
                </div>
              </div>
            </div>`);
      });
      //upon removing the file it will also remove the form
      this.on('removedfile', file =>{
        $('#'+file.upload.uuid).html('');
      });
      $("#submit-all").click(function (e) {
        e.preventDefault();
        // Check if any name field is empty
        var emptyFields = $('.form-control[name="name"]').filter(function() {
            return $(this).val().trim() === '';
        });

        if (emptyFields.length > 0) {
            // Display an error message or perform any desired action
            var errorToast = `
            <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" >
                <div class="d-flex">
                <div class="me-1">
                  <i class="ti ti-alert-circle icon"></i>
                </div>
                <div id="error-msg" class="error-msg">
                  Please fill in all the name fields
                </div>
                </div>
                <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
            `;
            $('#alert-con').append(errorToast);
        } else {
            dzClosure.processQueue();
        }
      });
      this.on('maxfilesexceeded',file=>{
        var errorToast = `
        <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" >
            <div class="d-flex">
            <div class="me-1">
              <i class="ti ti-alert-circle icon"></i>
            </div>
            <div id="error-msg" class="error-msg">
              Max File to upload Exceeded only 10 file only please
            </div>
            </div>
            <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
        `;
        $('#alert-con').append(errorToast);
        //resets the dropzone
        this.removeAllFiles(true);
      });
      //Gets triggered when submitted.
      dzClosure.on('sending', function(file, xhr, formData){
        //this will be sent in controllers along with the file
        let name = document.getElementById('name'+file.upload.uuid).value;
        let remarks = document.getElementById('remarks'+file.upload.uuid).value;
        formData.append('name', name);
        formData.append('remarks', remarks);
        let loader = document.getElementById("walking-loader")
        loader.classList.remove("d-none");
        // setTimeout(function() {
        //   loader.classList.add('fade-out');
        // }, 1100);
      });
      this.on("complete", function (file, response) {
        $('#'+file.upload.uuid).html('');
        let alert = document.getElementById("alert-success")
        let loader = document.getElementById("walking-loader")
        loader.classList.add('d-none');
        alert.classList.remove("d-none");
        document.getElementById("success-msg").innerHTML = 'Successfully Uploaded'
        setTimeout(function() {
          alert.classList.add('fade-out');
        }, 1100);
      });
      this.on("error", function(file, errorMessage) {
            // Remove the file from the Dropzone instance
            if (file.previewElement) {
            file.previewElement.classList.add("dz-error");
            if (typeof errorMessage !== "string" && errorMessage.error) {
              errorMessage = errorMessage.error;
            }
            for (let node of file.previewElement.querySelectorAll(
              "[data-dz-errormessage]"
            )) {
              node.textContent = errorMessage;
            }
          }
      });
    }
  });

  Dropzone.autoDiscover = false;
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('_layouts.'. userside(), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/core/uploader.blade.php ENDPATH**/ ?>