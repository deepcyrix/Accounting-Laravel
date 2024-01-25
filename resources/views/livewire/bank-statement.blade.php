{{-- @foreach ($bankStatements as $statement)
    <div>
        {{ $statement->date }} {{ $amount }}
    </div>
@endforeach
@if ($bankStatements->hasMorePages())
    <button wire:click="load" class="btn btn-outline-primary px-4">
        <span wire:loading.remove>See More</span>
        <span wire:loading>Loading...</span>
    </button>
@endif --}}

<div class="modal-content">
    <div class="modal-header">
        <h5 class="modal-title">Bank Statements Files</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
        <div class="scroll-track-visible ms-3">
            @forelse ($bankStatements as $statement)
              <div class="group group-start">
                  <h4>
                    {{ $statement->date }}
                  </h4>
                  <div class="mb-3">
                    <a href="{{ route(userside().'.media-files.retrieve', $statement->attachments->first()->uuid) }}" id="bs-file-item" target="_blank">
                      <i class="ti ti-file-text me-2"></i>
                      {{ $statement->attachments->first()->uuid }}
                    </a>
                  </div>
              </div>
            @empty
                <div class="empty">
                    <div class="mb-4">
                        <img src="{{ asset('assets/illustrations/undraw_quitting_time_dm8t.svg') }}" height="128"
                            alt="">
                    </div>
                    <p class="empty-title">No attachments found</p>
                    <p class="empty-subtitle text-muted">
                        No bank statement files are uploaded yet for this bank.
                    </p>
                </div>
            @endforelse
        </div>
        @if ($bankStatements->hasMorePages())
            <button wire:click="load" class="btn btn-outline-primary px-4 ms-3">
                <span wire:loading.remove>See More</span>
                <span wire:loading>Loading...</span>
            </button>
        @endif
    </div>
    <div class="modal-footer">
        <button type="button" class="btn" data-bs-dismiss="modal">Close</button>
    </div>
</div>

{{-- <div class="modal modal-blur fade" id="bs-files-list" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="bs-files-list">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Bank Statements Files</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @foreach ($bankStatements as $statement)
                    <div>
                        {{ $statement->date }} {{ $amount }}
                    </div>
                @endforeach
                @if ($bankStatements->hasMorePages())
                    <button wire:click="load" class="btn btn-outline-primary px-4">
                        <span wire:loading.remove>See More</span>
                        <span wire:loading>Loading...</span>
                    </button>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div> --}}
