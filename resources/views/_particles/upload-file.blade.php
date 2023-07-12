<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    {{-- route('portal.cash-advances.upload', vaultin($ca->code)) --}}
    <form action="{{ $url }}" method="POST" enctype="multipart/form-data" id="entityUploadForm">
      @csrf
      <div class="d-flex py-1 align-items-center">
        <div class="flex-fill">
          <div class="form-label required">{{ $entity }} File</div>
          <input type="file" name="entity_upload_file" id="file-uploader" class="form-control" required />
          <span>Please upload file less than 5MB.</span>
        </div>
      </div>
      <button id="form-submit-btn" class="btn btn-primary float-end" type="submit">UPLOAD</button>
    </form>
  </div>
</div>
