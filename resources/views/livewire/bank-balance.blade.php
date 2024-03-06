<div class="modal-content">
  <div class="modal-header">
      <h5 class="modal-title">Bank Balance History</h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
  </div>
  <div class="modal-body">
      <div class="scroll-track-visible ms-3">
          @forelse ($bankBalances as $key => $balances)
            <div class="group group-start mb-3">
                <h4>
                  {{ $key }}
                </h4>
                @foreach ($balances as $balance)
                <div class="ms-2">
                  <span>{{ monefy($balance->balance, $balance->bankAccount?->currency?->symbol) }}</span>({{ $balance->status }} balance)
                </div>
                @endforeach
            </div>
          @empty
              <div class="empty">
                  <div class="mb-4">
                      <img src="{{ asset('assets/illustrations/undraw_quitting_time_dm8t.svg') }}" height="128" alt="">
                  </div>
                  <p class="empty-title">No balance found</p>
                  <p class="empty-subtitle text-muted">
                      No bank balance yet for this bank.
                  </p>
              </div>
          @endforelse
      </div>
      @if ($amount <= $balanceCount)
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
