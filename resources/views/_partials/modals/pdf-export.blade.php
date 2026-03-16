<div class="modal modal-blur fade" id="{{ isset($modal_id) ? $modal_id : 'pdf-export' }}" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <form id="pdf-export-form" action="{{ $url }}" method="POST" enctype="multipart/form-data">
    @csrf
      <div class="modal-content">
        <div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          <div class="modal-status bg-primary"></div>
          <div class="modal-body text-center py-4">
            <!-- PDF Icon -->
            <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-primary icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
              <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
              <path d="M14 3v4a1 1 0 0 0 1 1h4"></path>
              <path d="M5 12v-7a2 2 0 0 1 2 -2h7l5 5v4"></path>
              <path d="M5 18h1.5a1.5 1.5 0 0 0 0 -3h-1.5v6"></path>
              <path d="M17 18h2"></path>
              <path d="M20 15h-3v6"></path>
              <path d="M11 15v6h1a2 2 0 0 0 2 -2v-2a2 2 0 0 0 -2 -2h-1z"></path>
            </svg>
            <h3>Export as PDF</h3>
            <div class="modal-body">
              <label class="form-label required">File Name</label>
              <div class="input-group custom-file-button">
                <input type="text" name="file_name" id="pdf_file_name" class="form-control" required>
              </div>
              @error('file_name') <small><span class="text-danger">{{ $message }}</span> </small>@enderror
            </div>
          </div>
          <div class="modal-footer">
            <div class="w-100">
              <div class="row">
                <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                    Cancel
                  </a></div>
                <div class="col">
                  <button type="submit" class="btn btn-primary w-100">Export</button>
                </div>
              </div>
            </div>
          </div>
        </div>        
      </div>
    </form>
  </div>
</div>