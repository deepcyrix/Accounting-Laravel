<div>
  @foreach ($statements as $statement)
    <div id="bs-item" class="col-9 ms-3 mb-2 p-0">
      <div class="card card-sm">
        <div class="card-body p-2">
          <div class="row align-items-center">
            <div class="col-auto">
              <span class="avatar avatar-sm bg-primary-lt"><i class="ti ti-paperclip icon"></i></span>
            </div>
            <div class="d-flex col ps-1">
              <div>
                <div class="fw-bold text-muted fs-4">
                  {{ date('M d, Y', strtotime($statement?->date)) }}
                </div>
                <div class="text-primary fs-5">
                  {{ $statement?->attachments()->first()->name }}
                </div>
                <div class="text-muted fs-6 mt-1">
                  {{ $statement->description }}
                </div>
              </div>
            </div>
          </div>

          {{-- Divider --}}
          <hr class="my-2">

          {{-- Action Buttons --}}
          <div class="d-flex text-center">
            {{-- Open File (from your storage) --}}
            @if ($statement->attachments()->first()->attachment) 
              <a href="{{ route('portal.media-files.retrieve', $statement->attachments()->first()->uuid) }}"
                target="_blank" class="btn btn-sm btn-outline-primary flex-fill rounded-0">
                Open File
              </a>
            @endif

            {{-- Open Link (external reference like Dropbox/Google Drive) --}}
            @if ($statement->attachments()->first()->document_link) 
              <a href="{{ $statement->attachments()->first()->document_link }}" 
                target="_blank" class="btn btn-sm btn-outline-secondary flex-fill rounded-0">
                Open Link
              </a>
            @endif
          </div>

        </div>
      </div>
    </div>
  @endforeach

  @if ($hasMore)
    {{-- <div class="col-12 ms-3 mb-2 p-0"> --}}
      @livewire(
        'banking.bank-statement-modal.load-button', 
        [
          'bankAcct' => $bankAcct,
          'page' => $page, 
          'perPage' => $perPage
        ])
    {{-- </div> --}}
  @endif
</div>
