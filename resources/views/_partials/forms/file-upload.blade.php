<div class="card border-0 mb-3">
  @if(isset($url))
  <div class="card-body row m-1">
    <form action="{{ $url }}" method="POST" enctype="multipart/form-data" id="entityUploadForm" class="needs-validation" novalidate>
      @csrf
      <div class="d-flex py-1 align-items-center">
        <div class="flex-fill">
          <div class="form-label">{{ $entity }} File</div>
          <input type="file" name="entity_upload_file" id="file-uploader" class="form-control" accept=".pdf" />
          @error('entity_upload_file')
            <span class="invalid-feedback" role="alert">
              <strong>{{ $message }}</strong>
            </span>
          @enderror
          @include('_partials.validation', [
            'invalid' => 'upload a supporting document'
          ])
          <span class="text-muted text-center">Please upload file less than 5MB. Supported File Format: PDF, DOCX, DOC, JPG, JPEG, PNG</span>
        </div>
      </div>
      
      <p class="text-muted text-center my-2">
        You can either <strong>upload a PDF file</strong> or provide a <strong>Dropbox / Google Drive link</strong> to the document.
      </p>
      {{-- <div class="hr-text">Or</div> --}}
      

      <div class="d-flex py-1 align-items-center mt-3">
        <div class="flex-fill">
          <div class="form-label">Alternative Doc Reference Link</div>
          <input type="text" name="entity_document_link" class="form-control" placeholder="e.g https://drive.google.com/..." />
          @error('entity_document_link')
            <span class="invalid-feedback" role="alert">
              <strong>{{ $message }}</strong>
            </span>
          @enderror
          @include('_partials.validation', [
            'invalid' => 'enter document link'
          ])
          <span class="text-muted text-center">Make sure the document link is accessible.</span>
        </div>
      </div>

      @if (isset($url) && isset($hasDate))
        @if ($hasDate == true)
          <div class="d-flex py-1 align-items-center mb-3">
            <div class="flex-fill">
              <div class="form-label required">Transaction Date</div>
              <input type="date" name="transaction_date" id="" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
          </div>
        @endif
      @endif
      <button id="form-submit-btn" class="btn btn-primary float-end" type="button">SAVE</button>
    </form>
  </div>
  @endif
  @if(isset($url) && isset($approveUrl))
    {{-- <div class="hr-text">Or</div> --}}
  @endif
  @if(isset($approveUrl))
    @if (isset($canProceed))
      <div class="card-body row m-1">
        <form action="{{ $approveUrl }}" method="POST">
          @csrf
          <div class="d-grid gap-2">
            <div class="d-grid gap-2" 
              data-bs-toggle="tooltip" 
              data-bs-placement="bottom" 
              title="{{ $canProceed 
                  ? 'All required reviewers have approved. You may proceed.' 
                  : 'You cannot proceed: All assigned reviewers must approve this entry before proceeding.' 
              }}">
              <button type="submit" id="approve-entry-btn" class="btn btn-success mb-1"
                @disabled(!$canProceed)>
                <i class="ti ti-file-like icon"></i>Mark as Approved
              </button>
            </div>
          </div>
        </form>
      </div>
    @else
      <div class="card-body row m-1">
        <form action="{{ $approveUrl }}" method="POST">
          @csrf
          <div class="d-grid gap-2">
            <button type="submit" id="approve-entry-btn" class="btn btn-success mb-1"><i class="ti ti-file-like icon"></i>Mark as Approved</button>
          </div>
        </form>
      </div>
    @endif
  @endif
</div>

@push('scripts')
<script>
  $('#form-submit-btn').click(function() {
    document.getElementById('entityUploadForm').dispatchEvent(new Event('submit'));
  });
</script>
@endpush
