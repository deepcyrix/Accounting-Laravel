<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    {{-- route('portal.cash-advances.upload', vaultin($ca->code)) --}}
    <form action="{{ $url }}" method="POST" enctype="multipart/form-data" id="caUploadForm">
      @csrf
      <div class="d-flex py-1 align-items-center">
        <div class="flex-fill">
          {{-- Cash Advance --}}
          <div class="form-label required">{{ $entity }} Approved File</div>
          <input type="file" name="entity_upload_file" class="form-control" required />
          <span>Please upload image less than 5MB.</span>
        </div>
      </div>
      <button id="form-submit-btn" class="btn btn-primary float-end" type="submit">UPLOAD</button>
    </form>
  </div>
</div>