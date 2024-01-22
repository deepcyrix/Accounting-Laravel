{{-- <div>
  <form wire:submit.prevent="import" enctype="multipart/form-data">
      @csrf
      <input type="file" wire:model="importFile" class="@error('import_file') is-invalid @enderror">
      <button class="btn btn-outline-secondary">Import</button>
      @error('import_file')
          <span class="invalid-feedback" role="alert">{{ $message }}</span>
      @enderror
  </form>

  @if($importing && !$importFinished)
      <div wire:poll="updateImportProgress">Importing...please wait.</div>
  @endif

  @if($importFinished)
      Finished importing.
  @endif
</div> --}}
<div>
  <form wire:submit.prevent="import" enctype="multipart/form-data">
    @csrf
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-primary"></div>
      <div class="modal-body text-center py-4">
        <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
        <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-primary icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
          <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
          <path d="M14 3v4a1 1 0 0 0 1 1h4"></path>
          <path d="M5 13v-8a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2h-5.5m-9.5 -2h7m-3 -3l3 3l-3 3"></path>
      </svg>
        <h3>Import a xlsx format file.</h3>
        <div class="modal-body">
          <div class="input-group custom-file-button">
            <label class="input-group-text" for="inputGroupFile"><i class="ti ti-cloud-upload icon"></i></label>
            <input type="file" wire:model="importFile" class="form-control @error('importFile') is-invalid @enderror">
          </div>
          <small class="text-muted form-text">Please upload file less than 25 MB.</small>
          <p>
            <small>
              @error('importFile')
                <span class="text-danger">{{ $message }}</span>
              @enderror
            </small>
          </p>
      </div>
      </div>
      <div class="modal-footer">
        <div class="w-100">
          <div class="row">
            <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                Cancel
              </a></div>
            <div class="col">
              <button type="submit" class="btn btn-primary w-100"
              @if($importError || $importFinished || $importing) disabled @endif>
                <i class="ti ti-file-import me-1"></i> Import
              </button>
              @if($importing && !$importFinished && !$importError)
                <div class="text-info" wire:poll="importStatus">Importing...please wait.</div>
              @endif
              @if ($importError)
                <div class="text-warning">
                  Finished importing.{{ $count }} rows skipped.
                </div>
              @endif
              @if($importFinished)
                <div class="text-success">
                  Finished importing.All rows successfully imported
                </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>
