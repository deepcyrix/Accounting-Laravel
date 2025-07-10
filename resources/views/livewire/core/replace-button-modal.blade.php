<div>
  <a class="mt-1" 
    href="javascript:void(0);" 
    data-bs-toggle="modal" 
    data-bs-target="#entity-{{ $type }}-{{ $uuid }}"
  >
    <i class="ti ti-refresh text-danger" data-bs-toggle="tooltip" data-bs-placement="right" title="Replace"></i>
  </a>

  @push('modals-push')
    @if ($type == 'replace-file')
      <div class="modal modal-blur fade" id="entity-replace-file-{{ $uuid }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md" role="document">
          <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-danger"></div>

            <form action="{{ $url }}" method="POST" enctype="multipart/form-data" id="entityUploadForm" class="needs-validation" novalidate>
              @csrf
              <input type="hidden" name="modelFolder" value="{{ $modelFolder }}">
              <input type="hidden" name="modelClass" value="{{ $modelClass }}">
              <input type="hidden" name="modelCode" value="{{ $modelCode }}">
              <div class="modal-body py-4">
                <div class="text-center mb-3">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 9v2m0 4v.01" />
                    <path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" />
                  </svg>
                  <h3>Replace Uploaded File</h3>
                  <div class="text-muted small">You may reupload a file.</div>
                </div>

                {{-- File Upload Input --}}
                <div class="d-flex py-1 align-items-center">
                  <div class="flex-fill">
                    <div class="form-label required">Upload File</div>
                    <input type="file" name="entity_upload_file" id="file-uploader" class="form-control" accept=".pdf" />
                    @error('entity_upload_file')
                      <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                    @include('_partials.validation', ['invalid' => 'upload a supporting document'])
                    <span class="text-muted text-center">Please upload file less than 5MB. Supported File Format: PDF</span>
                  </div>
                </div>

                {{-- Optional Transaction Date --}}
                @if (isset($url) && isset($hasDate) && $hasDate == true)
                  <div class="d-flex py-1 align-items-center mb-3">
                    <div class="flex-fill">
                      <div class="form-label required">Transaction Date</div>
                      <input type="date" name="transaction_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                  </div>
                @endif
              </div>

              {{-- Modal Footer --}}
              <div class="modal-footer">
                <div class="w-100">
                  <div class="row">
                    <div class="col">
                      <a href="#" class="btn w-100" data-bs-dismiss="modal">Cancel</a>
                    </div>
                    <div class="col">
                      <button id="form-submit-btn" class="btn btn-danger w-100" type="submit">
                        <i class="ti ti-refresh icon me-1"></i> Confirm Replace
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    @endif

    @if ($type == 'replace-link')
      <div class="modal modal-blur fade" id="entity-replace-link-{{ $uuid }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md" role="document">
          <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-status bg-danger"></div>
            <form action="{{ $url }}" method="POST" enctype="multipart/form-data" id="entityUploadForm" class="needs-validation" novalidate>
              @csrf
              <input type="hidden" name="modelFolder" value="{{ $modelFolder }}">
              <input type="hidden" name="modelClass" value="{{ $modelClass }}">
              <input type="hidden" name="modelCode" value="{{ $modelCode }}">
              <div class="modal-body py-4">
                <div class="text-center mb-3">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 9v2m0 4v.01" />
                    <path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" />
                  </svg>
                  <h3>Replace Document Link</h3>
                  <div class="text-muted small">You may replace the provided shareable document link.</div>
                </div>

                {{-- Document Link Input --}}
                <div class="d-flex py-1 align-items-center">
                  <div class="flex-fill">
                    <div class="form-label required">Document Link</div>
                    <input type="text" name="entity_document_link" class="form-control" placeholder="e.g https://drive.google.com/..." />
                    @error('entity_document_link')
                      <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                    @include('_partials.validation', ['invalid' => 'enter document link'])
                    <span class="text-muted text-center">Make sure the document link is accessible.</span>
                  </div>
                </div>

                {{-- Optional Transaction Date --}}
                @if (isset($url) && isset($hasDate) && $hasDate == true)
                  <div class="d-flex py-1 align-items-center mb-3">
                    <div class="flex-fill">
                      <div class="form-label required">Transaction Date</div>
                      <input type="date" name="transaction_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                  </div>
                @endif
              </div>

              {{-- Modal Footer --}}
              <div class="modal-footer">
                <div class="w-100">
                  <div class="row">
                    <div class="col">
                      <a href="#" class="btn w-100" data-bs-dismiss="modal">Cancel</a>
                    </div>
                    <div class="col">
                      <button id="form-submit-btn" class="btn btn-danger w-100" type="submit">
                        <i class="ti ti-refresh icon me-1"></i> Confirm Replace
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    @endif
  @endpush

</div>

