<div>
  @foreach ($statements as $statement)
    <div id="bs-item" class="col-9 ms-3 mb-2 p-0">
      <a id="bs-file" href="{{  route('portal.media-files.retrieve', $statement->attachments()->first()->uuid) }}" 
        target="_blank" class="card-link card card-sm">
        <div class="card-body p-2">
          <div class="row align-items-center">
            <div class="col-auto">
              <span class="avatar avatar-sm bg-primary-lt"><i class="ti ti-paperclip icon"></i></span>
            </div>
            <div class="d-flex col ps-1">
              <div class="">
                <div class="fw-bold text-muted fs-4">
                  {{-- Sep 25, 2024 --}}
                  {{ date('M d, Y', strtotime($statement?->date)) }}
                </div>
                <div class="text-primary fs-5">
                  {{-- some_sample_filename.pdf --}}
                  {{ $statement?->attachments()->first()->name }}
                </div>
                <div class="text-muted fs-6 mt-1">
                  {{ $statement->description }}
                </div>
              </div>
            </div>
          </div>
        </div>
      </a>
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
