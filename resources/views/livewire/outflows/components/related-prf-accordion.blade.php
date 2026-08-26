<div>
  <div class="accordion mt-2 mb-3 {{ $includeInPrint ? '' : 'no-print' }}" id="relatedPaymentRequestsAccordion">

    <div class="accordion-item {{ $includeInPrint ? '' : 'text-muted' }}">
      <!-- Accordion Button -->
      @if ($viewType !== 'pdf')
        <h2 class="accordion-header d-flex justify-content-between align-items-center">
          <button class="accordion-button fw-bold no-print" type="button" data-bs-toggle="collapse" data-bs-target="#paymentRequestsContent">
            Related Payment Requests ({{ $entity->paymentRequests->count() }})
          </button>
          {{-- <button type="button" class="btn btn-sm btn-outline-secondary toggle-print-section me-3 no-print" 
              wire:click="togglePrint"
              data-target="paymentRequestsContent" 
              data-bs-toggle="tooltip"
              data-bs-placement="bottom"
              title="Toggle to include Related PRF in print document">
            <i class="ti {{ $includeInPrint ? 'ti-eye' : 'ti-eye-off' }}"></i>
          </button> --}}
        </h2>
      @endif

      <!-- Accordion Content -->
      <div id="paymentRequestsContent" class="accordion-collapse collapse show" data-bs-parent="#relatedPaymentRequestsAccordion">
        <div class="accordion-body p-0">
          <table class="table table-sm table-bordered mb-0" style="table-layout: fixed;">
            <thead>
              <tr>
                <th style="width: 25%; background: #fff !important; !important;" class="text-center">PRF Code</th>
                <th style="width: 25%; background: #fff !important; !important;" class="text-center">Project</th>
                <th style="width: 50%; background: #fff !important; !important;" class="text-center">Purpose / Description</th>
              </tr>
            </thead>
            <tbody>
              @foreach($entity->paymentRequests as $pr)
                <tr>
                  <td style="width: 25%;" class="fw-bold text-center">{{ $pr->code }} </td>
                  <td style="width: 25%" class="text-center">{{ $pr->project->name ?? '-' }}</td>
                  <td style="width: 50%; text-align: right;">{{ $pr->purpose ?? $pr->description ?? '-' }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>
