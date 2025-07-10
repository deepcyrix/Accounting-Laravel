<div class="no-print">
  <div class="row mb-1">
    @include('_partials.info-alert')

    <div class="col-6 m-0 pb-0 pt-1">
      <form wire:submit.prevent="storeFile()" enctype="multipart/form-data">
        <div class="d-flex align-items-start">

          <!-- Input File -->
          @if (($mode == 'edit' || $mode == 'saved') && $saved_attachment == null)
            <div class="flex-grow-1 me-2">
              <!-- Upload Input -->
              <div class="form-floating">
                <input 
                    type="file" 
                    class="form-control @error('attachment') is-invalid @enderror"
                    wire:model="attachment"
                    accept="image/png, image/jpeg, .pdf"
                    wire:loading.attr="disabled"
                    wire:target="attachment"
                    @disabled($mode == 'saved')
                >
                <label for="lq_attachment" class="form-label required">Attachment</label>
                @error("attachment")
                  <span class="text-danger" role="alert">
                    <small><strong>{{ $message }}</strong></small>
                  </span>
                @enderror
              </div>

              <p class="text-muted text-center my-2">
                You can either <strong>upload a File</strong> or provide a <strong>Dropbox / Google Drive link</strong> to the document.
              </p>

              <div class="form-floating">
                <input 
                    type="text" 
                    class="form-control @error('document_link') is-invalid @enderror"
                    wire:model="document_link"
                    placeholder="e.g https://drive.google.com/..."
                    wire:loading.attr="disabled"
                    wire:target="attachment"
                    @disabled($mode == 'saved')
                >
                <label for="" class="form-label required">Alternative Doc Reference Link</label>
                @error("document_link")
                  <span class="text-danger" role="alert">
                    <small><strong>{{ $message }}</strong></small>
                  </span>
                @enderror
              </div>

            </div>
          @else
            @include('_partials.attachment-display', [
              'model' => $paymentRequestItem,
              'type' => 'uploaded-file'
            ])
          @endif

          <!-- Save/Edit Button -->
          <div class="d-flex flex-column justify-content-start">
            @if ($mode == 'edit')
              <button 
                  class="btn btn-icon btn-ghost-success mb-1"
                  type="submit"
                  data-bs-toggle="tooltip"
                  data-bs-placement="bottom"
                  title="Save File"
                  wire:loading.attr="disabled"
                  wire:target="attachment"
              >
                  <i class="ti ti-device-floppy icon"></i>
              </button>
            @else
              @if ($saved_attachment == null)
                <button 
                    class="btn btn-icon btn-ghost-primary mb-1"
                    type="button"
                    {{-- data-bs-toggle="tooltip"
                    data-bs-placement="bottom"
                    title="Edit File" --}}
                    wire:loading.attr="disabled"
                    wire:target="attachment"
                    wire:click.prevent="toggleEdit()"
                >
                    <i class="ti ti-pencil icon"></i>
                </button>
              @endif
            @endif

            <div wire:loading wire:target="attachment">
                <span class="text-success"><strong>Uploading...</strong></span>
            </div>
          </div>

        </div>
      </form>
  </div>


  </div>
</div>
