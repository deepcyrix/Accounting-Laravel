<div>

  @if (!$recons->isEmpty())
    <div class="card border-0 mb-3" style="max-height: 30rem">
      <div class="card-header">
        <div class="fs-3">Related Bank Recon:</div>
      </div>
      <div class="card-body card-body-scrollable card-body-scrollable-shadow row m-1">
        <div class="col-12">

          @if ($recons->isEmpty())
            <p class="text-muted">No bank reconciliations found for this record.</p>
          @else
            <div class="list-group list-group-flush list-group-hoverable">

              @foreach ($recons as $recon)
                <div class="list-group-item">
                  <div class="row align-items-center">
                    <div class="col-auto">
                      <span class="badge bg-primary">#{{ $loop->iteration }}</span>
                    </div>

                    <div class="col">
                      <a href="{{ $recon['link'] }}" target="_blank">
                        <i class="ti ti-external-link me-1"></i> {{ $recon['code'] }}
                      </a>
                      <small class="d-block text-muted mt-1">
                        Allocated Amount:
                        <strong>{{ $recon['allocated_amount'] }}</strong>
                      </small>
                      <small class="d-block text-muted mt-n1">
                        {{-- {{ $recon['bank_name'] }} --}}
                        @if ($recon['recon_date'])
                          • {{ \Carbon\Carbon::parse($recon['recon_date'])->format('M d, Y') }}
                        @endif
                      </small>
                    </div>
                  </div>
                </div>
              @endforeach

            </div>
          @endif

        </div>
      </div>
    </div>
  @endif

</div>
