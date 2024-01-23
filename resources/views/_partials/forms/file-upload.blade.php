<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <form action="{{ $url }}" method="POST" enctype="multipart/form-data" id="entityUploadForm" class="needs-validation" novalidate>
      @csrf
      <div class="d-flex py-1 align-items-center">
        <div class="flex-fill">
          <div class="form-label required">{{ $entity }} File</div>
          <input type="file" name="entity_upload_file" id="file-uploader" class="form-control" accept=".pdf" required />
          @error('entity_upload_file')
            <span class="invalid-feedback" role="alert">
              <strong>{{ $message }}</strong>
            </span>
          @enderror
          @include('_partials.validation', [
            'invalid' => 'upload a supporting document'
          ])
          <span class="text-muted text-center">Please upload file less than 5MB. Supported File Formats: XLS, XLSX</span>
        </div>
      </div>
      <button id="form-submit-btn" class="btn btn-primary float-end" type="button">UPLOAD</button>
    </form>
  </div>
</div>

@push('scripts')
<script>
  $('#form-submit-btn').click(function() {
    document.getElementById('entityUploadForm').dispatchEvent(new Event('submit'));
  });
</script>
@endpush