<div>
  <!-- Loading Indicator -->
  <div class="text-center" wire:loading>
    <div class="spinner-grow text-blue" role="status"></div>
    <div class="mt-2">Loading breakdown data...</div>
  </div>

  <div wire:loading.remove>
    @if ($paymentRequest)
      <div class="mb-4 pb-3 border-bottom">
        <div class="row">
          <div class="col-md-6">
            <small class="text-muted d-block">Payment Request Code</small>
            <strong>{{ $paymentRequest->code }}</strong>
          </div>
          <div class="col-md-6">
            <small class="text-muted d-block">Vendor</small>
            <strong>{{ $paymentRequest->payee?->entry ?? '-' }}</strong>
          </div>
          <div class="col-md-6 mt-3">
            <small class="text-muted d-block">Request Date</small>
            <strong>{{ $paymentRequest->request_date ? date('M d, Y', strtotime($paymentRequest->request_date)) : '-' }}</strong>
          </div>
          <div class="col-md-6 mt-3">
            <small class="text-muted d-block">Required Payment Date</small>
            <strong>{{ $paymentRequest->req_payment_date ? date('M d, Y', strtotime($paymentRequest->req_payment_date)) : '-' }}</strong>
          </div>
        </div>
      </div>
    @endif

    <div class="table-responsive table-scroll">
      <table class="table card-table table-vcenter text-nowrap">
        <thead>
          <tr>
            <th class="dtheader">Voucher</th>
            <th class="dtheader">Type</th>
            <th class="dtheader">Voucher Date</th>
            <th class="dtheader">Vendor</th>
            <th class="dtheader text-end">Amount</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($vouchers as $voucher)
            @php
              $amount = $voucher->pivot->amount ?? $voucher->total_amt ?? 0;
              $type = class_basename($voucher);
              $type = trim(preg_replace('/([a-z])([A-Z])/', '$1 $2', $type));
            @endphp
            <tr>
              <td>
                @if (!empty($voucher->route_link))
                  <a href="{{ $voucher->route_link }}" target="_blank" class="text-truncate">
                    <i class="ti ti-external-link me-1"></i>
                    {{ $voucher->code }}
                  </a>
                @else
                  {{ $voucher->code }}
                @endif
              </td>
              <td>{{ $type }}</td>
              <td>{{ $voucher->date ? date('M d, Y', strtotime($voucher->date)) : '-' }}</td>
              <td>{{ $voucher->payee?->entry ?? '-' }}</td>
              <td class="text-end">{{ numReport($amount) }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center py-4">
                @include('_partials.empty-state')
              </td>
            </tr>
          @endforelse
        </tbody>
        @if ($vouchers->isNotEmpty())
          <tfoot>
            <tr>
              <th colspan="4" class="text-end fw-bold">Total</th>
              <th class="text-end">
                {{ numReport($vouchers->sum(fn($voucher) => $voucher->pivot->amount ?? $voucher->total_amt ?? 0)) }}
              </th>
            </tr>
          </tfoot>
        @endif
      </table>
    </div>
  </div>
</div>
