<div>
  @push('styles')
    <style>
      .wrap-requestor {
        white-space: normal !important;
        word-break: break-word;
        min-width: 280px;
      }
    </style>
  @endpush
  <!-- Loading Indicator -->
  <div class="text-center" wire:loading>
    <div class="spinner-grow text-blue" role="status"></div>
    <div class="mt-2">Loading breakdown data...</div>
  </div>

  <div wire:loading.remove>
    @if ($voucher)
      <div class="mb-4 pb-3 border-bottom">
        <div class="row">
          <div class="col-md-6">
            <small class="text-muted d-block">Voucher Code</small>
            <strong>{{ $voucher->code }}</strong>
          </div>
          <div class="col-md-6">
            <small class="text-muted d-block">Vendor</small>
            <strong>{{ $voucher->payee?->entry ?? '-' }}</strong>
          </div>
          <div class="col-md-6 mt-3">
            <small class="text-muted d-block">Voucher Date</small>
            <strong>{{ $voucher->date ? date('M d, Y', strtotime($voucher->date)) : '-' }}</strong>
          </div>
          <div class="col-md-6 mt-3">
            <small class="text-muted d-block">Voucher Amount</small>
            <strong>{{ numReport($voucher->total_amt ?? 0) }}</strong>
          </div>
        </div>
      </div>
    @endif

    <div class="table-responsive table-scroll">
      <table class="table card-table table-vcenter text-nowrap">
        <thead>
          <tr>
            <th class="dtheader">PRID</th>
            <th class="dtheader">Status</th>
            <th class="dtheader">Requested By</th>
            <th class="dtheader">Purpose</th>
            <th class="dtheader">Request Date</th>
            <th class="dtheader">Required Date</th>
            <th class="dtheader text-end">Allocated Amount</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($paymentRequests as $paymentRequest)
            @php
              $allocatedAmount = $paymentRequest->pivot->amount ?? 0;
              $status = $paymentRequest->latestStatus->name ?? null;
            @endphp
            <tr>
              <td>
                <a href="{{ route('portal.payment-requests.show', encrypt($paymentRequest->code)) }}" target="_blank" class="text-truncate">
                  <i class="ti ti-external-link me-1"></i>
                  {{ $paymentRequest->code }}
                </a>
              </td>
              <td>
                @switch($status)
                  @case('Draft')
                    <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">Draft</span>
                    @break
                  @case('For Review')
                    <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">For Review</span>
                    @break
                  @case('For Approval')
                    <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">For Approval</span>
                    @break
                  @case('Approved')
                    <span class="badge badge-outline text-lime text-capitalize fw-normal fs-6">Approved</span>
                    @break
                  @case('Closed')
                    <span class="badge badge-outline text-teal text-capitalize fw-normal fs-6">Closed</span>
                    @break
                  @case('WT File Uploaded')
                    <span class="badge badge-outline text-success text-capitalize fw-normal fs-6">WT File Uploaded</span>
                    @break
                  @case('Document Reviewed')
                    <span class="badge badge-outline text-success text-capitalize fw-normal fs-6">Doc Reviewed</span>
                    @break
                  @case('EWT File Uploaded')
                    <span class="badge badge-outline text-teal text-capitalize fw-normal fs-6">With CWT File</span>
                    @break
                  @default
                    <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
                @endswitch
              </td>
              <td>{{ ucwords($paymentRequest->requestor ?? '-') }}</td>
              <td class="wrap-requestor">
                {{ $paymentRequest->purpose }}
              </td>
              <td>{{ $paymentRequest->request_date ? date('M d, Y', strtotime($paymentRequest->request_date)) : '-' }}</td>
              <td>{{ $paymentRequest->req_payment_date ? date('M d, Y', strtotime($paymentRequest->req_payment_date)) : '-' }}</td>
              <td class="text-end">{{ numReport($allocatedAmount) }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center py-4">
                @include('_partials.empty-state')
              </td>
            </tr>
          @endforelse
        </tbody>

        @if ($paymentRequests->isNotEmpty())
          <tfoot>
            <tr>
              <th colspan="6" class="text-end fw-bold">Total Allocated</th>
              <th class="text-end fw-bold">
                {{ numReport($paymentRequests->sum(fn($paymentRequest) => $paymentRequest->pivot->amount ?? 0)) }}
              </th>
            </tr>
          </tfoot>
        @endif
      </table>
    </div>
  </div>
</div>
