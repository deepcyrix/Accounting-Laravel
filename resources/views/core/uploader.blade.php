@extends('_layouts.'. userSide())

@section('title', 'Media Uploader for '. snakeToWords(singularize(method_exists($modelClass,'getTableName') ? $modelClass->getTableName() : $modelClass->getTable())))
{{-- @section('title', 'Media Uploader for '. class_basename($modelClass)) --}}

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/vendors/dropzone/dropzone.min.css')}}">
<link rel="stylesheet" href="{{ asset('doi/css/styles/interface/plugins/sweetalert2.min.css')}}">
@endsection

@section('page-styles')
  @include('_partials.table-header-dark')
@endsection

@section('content')
<div class="container-fluid">
  {{-- <a href="{{ route(userSide().'.'.underscoreToDash(method_exists($modelClass,'getTableName') ? $modelClass->getTableName() : $modelClass->getTable()).'.show', vaultin($modelClass->code)) }}" class="btn btn-primary">
    Go Back
  </a> --}}
  <form action="">
    <label>Attachment Files </label>
      <div class="dropzone" id="myDropzone"></div>
    <div id="added-form">
    </div>
    <button type="submit" id="submit-all" class="btn btn-block btn-primary mt-2">
      <i class="bx bx-check d-block d-sm-none"></i>
      <span class="d-none d-sm-block"><i class="bx bx-cloud-upload"></i> Upload</span>
    </button>
  </form>
</div>
@endsection

@section('vendor-scripts')
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection

@section('page-scripts')
<script src="{{asset('doi/js/vendors/dropzone/dropzone.min.js')}}"></script>

<script>
  var myDropzone = new Dropzone("div#myDropzone", { 
    url:'{{ route("core.media-files.multipleStore", ["folder"=> $folder,"model"=> class_basename($modelClass),"id" => vaultin($modelClass->code)]) }}', // This will be the url where the action attribute
    autoProcessQueue: false, // false for autoprocessQueue since it will be use along with the other data 
    addRemoveLinks: true, // This include the remove button
    parallelUploads: 10,
    maxFiles: 10,
    maxFilesize: 5, // MB
    acceptedFiles: "image/jpeg,image/png,application/pdf,.doc,.docx,.txt",
    paramName: "attachment", // this will be the parameter name of the dropzone
    headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" }, // generate another csrf_token as this is another url
    init: function(){
      var dzClosure = this;
      //every upload of file will create a form
      this.on("addedfile", file => {
        if(file.size > (1024 * 1024 * 5)) // not more than 5mb and will remove the files
        {
          Swal.fire({
            title: "Error Occured",
            text: "Please upload less than 5MB",
            icon: "error",
            confirmButtonText: "Ok, I Understand!",
            reverseButtons: true,
          });
          this.removeFile(file); 
        }
        $('#added-form').append(`<div class="row" id="`+file.upload.uuid+`">
              <div class="col-12">
                <label for="">`+file.name+`</label>
              </div>
              <div class="col-6">
                <div class="form-group">
                  <label for="name">File Name
                    <strong>
                      <sup class="text-danger">*</sup>
                    </strong>
                  </label>
                  <input type="text" name="name" id="name`+file.upload.uuid+`" class="form-control" required>
                </div>
              </div>
              <div class="col-5">
                <div class="form-group">
                  <label for="remarks">Remarks</label>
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
            Swal.fire({
                title: "Error",
                text: "Please fill in all the name fields",
                icon: "error",
                confirmButtonText: "Ok",
                reverseButtons: true,
            });
        } else {
            dzClosure.processQueue();
        }
      });
      this.on('maxfilesexceeded',file=>{
        Swal.fire({
          title: "Error Occured",
          text: "Max File to upload Exceeded only 10 files only please",
          icon: "error",
          confirmButtonText: "Ok, I Understand!",
          reverseButtons: true,
        });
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
      });
      this.on("complete", function (file, response) {
        $('#'+file.upload.uuid).html('');
      });
      this.on("error", function(file, errorMessage) {
            // Remove the file from the Dropzone instance
            this.removeFile(file);
            // Check the error message to display appropriate error
            if (errorMessage.includes("File is too big")) {
                Swal.fire({
                    title: "Error",
                    text: "Please upload a file smaller than 5MB",
                    icon: "error",
                    confirmButtonText: "Ok",
                    reverseButtons: true,
                });
            }
            else{
              Swal.fire({
                title: "Error",
                text: "Something went wrong, check if the file is corrupted",
                icon: "error",
                confirmButtonText: "Ok",
                reverseButtons: true,
              });
            }
        });
    }
  });
    
  Dropzone.autoDiscover = false;
</script>
@endsection