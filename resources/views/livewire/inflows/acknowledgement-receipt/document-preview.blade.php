<div>

  <!-- Modal -->
  <div wire:ignore.self class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content border-0 shadow-lg">
        <div class="modal-header bg-light">
          <h5 class="modal-title fw-bold" id="previewModalLabel">Document Preview</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body" id="previewContent">
          <div id="ack-report-preview" class="card border-0 mb-3">
            <div class="card-body" id="form-printable">
              {{-- @include('_partials.displays.org-info', ['organization' => $organization]) --}}

              <section id="doc-header" class="text-center pb-3">
                <h1 class="doc-title">ACKNOWLEDGEMENT RECEIPT</h1>
                <div id="ack-code"><strong>AR No. <u> --- </u></strong></div>
              </section>

              <section id="ar-content" class="mt-3">
                <p>
                  Received from <strong>{{ $received_from ?: '---' }}</strong> 
                  the total amount of <strong>{{ $amount ? wordify($amount) : '---' }} ({{ monefy($amount ?? 0, getDocSymbol($organization)) }})</strong>
                  Philippine Currency ({{ $bank ? $bank . ' ' . $branch : '' }} #{{ $reference ?? '---' }}) 
                  received on {{ $received_date ? date('M d, Y', strtotime($received_date)) : '---' }} 
                  <strong><u>{{ $terms ? 'representing the payment of ' . $terms : '' }}</u></strong>
                  <u>{{ $purpose ? ' for ' . $purpose . '.' : '' }}</u>
                </p>
              </section>

              @if ($project !== 'Select a Project...')
                <section id="ar-project" class="pt-3">
                  <p>Project: <b>{{ $project }}</b> </p>
                  <p>Type: 
                    <b>
                      {{ $type }}
                    </b> 
                  </p>
                </section>
              @endif

              <section id="ar-receiver" class="pt-3">
                <p>Received by:</p>
                <div class="d-flex">
                  <div class="me-auto text-center">
                    <div class="name mt-4 px-4 border-top border-secondary fw-bold">{{ $receiver ?: '---' }}</div>
                    <div class="position">{{ $receiver_position ?: '' }}</div>
                  </div>
                </div>
              </section>

              <section id="ack-date-received" class="mt-4 mb-5">
                Date Received: <span class="fw-bold">{{ $received_date ? date('M d, Y', strtotime($received_date)) : '---' }}</span>
              </section>

              <section id="ack-footer">
                <p class="pt-2">
                  Note: This Acknowledgement Receipt can be used as proof of payment.
                  This document is not valid for claim of Input Taxes.
                </p>
              </section>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div> 
</div>
