<div>
  <!-- Loading Indicator -->
  <div class="text-center">
    <div class="text-center" wire:loading>
      <div class="spinner-grow text-blue" role="status"></div><br>
      <span>Loading breakdown data..</span>
    </div>
  </div>

  <!-- Modal Content -->
  <div wire:loading.remove>
    <!-- Summary Section -->
    @if ($paymentRequest && $loaded)
      <div class="mb-3 pb-3 border-bottom">
        <div class="row">
          <div class="col-md-6">
            <small class="text-muted d-block">Payment Request Code</small>
            <strong>{{ $paymentRequest->code }}</strong>
          </div>
          <div class="col-md-6">
            <small class="text-muted d-block">Vendor</small>
            <strong>{{ $paymentRequest->payee?->entry }}</strong>
          </div>
          <div class="col-md-6">
            <small class="text-muted d-block">Request Date</small>
            <strong>{{ date('M d, Y', strtotime($paymentRequest->request_date)) }}</strong>
          </div>
          <div class="col-md-6">
            <small class="text-muted d-block">Required Payment Date</small>
            <strong>{{ date('M d, Y', strtotime($paymentRequest->req_payment_date)) }}</strong>
          </div>
        </div>
      </div>
    @endif

    <!-- Vouchers Table -->
    <div class="table-responsive table-scroll">
      <table class="table card-table table-vcenter text-nowrap datatable" data-model="allocation">
        <thead>
          <tr>
            <th class="dtheader">
              ID/Code
            </th>
            <th class="dtheader">Voucher Date</th>
            <th class="dtheader">Vendor</th>
            <th class="dtheader ar-item"></th>
            @php
              $headerFormats = [
                'daily' => 'M d',
                'weekly' => 'M d',
                'monthly' => 'M Y',
                'quarterly' => 'M Y',
                'annually' => 'Y'
            ];
            @endphp
            @foreach($dateRanges as $date)
              <th class="dtheader text-end">
                {{ date($headerFormats[$period], strtotime($date)) }}
              </th>
            @endforeach
            <th id="grand-total" class="dtheader text-end">
              Grand Total
            </th>
          </tr>
        </thead>
        <tbody>
          @forelse ($vouchers as $item)
            <tr>
              <!-- Code -->
              <td>
                <a href="{{ $item->route_link }}" target="_blank" class="text-truncate">
                  <i class="ti ti-external-link me-1"></i>
                  {{ $item->code }}
                </a>
              </td>
              <!-- Voucher Date -->
              <td>
                {{ date('M d Y', strtotime($item->date)) }}
              </td>
              <!-- Vendor -->
              <td>{{ ucfirst($item->payee->entry ?? 'N/A') }}</td>
              {{-- Blank --}}
              <td></td>
              <!-- Date Range -->
              @foreach($dateRanges as $date)
                <td class="text-end report-mono-col">
                  {{ numReport($paymentListings[$item->code][$date] ?? 0) }}
                </td>
              @endforeach
              <!-- Grand Amount -->
              <td class="text-end report-mono-col fw-bold">
                {{ numReport(array_sum($paymentListings[$item->code] ?? [])) }}
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="{{ count($dateRanges) + 5 }}" class="text-center py-4">
                @include('_partials.empty-state')
              </td>
            </tr>
          @endforelse
        </tbody>
        @if ($vouchers->isNotEmpty())
          <tfoot class="ar-totals-footer text-end">
            <tr>
              <th colspan="4" class="subheader fs-6 text-end">
                Total
              </th>
              @foreach($dateRanges as $date)
                <td class="ar-total fw-bold">
                  {{ numReport(
                    collect($paymentListings)->map(fn($item) => $item[$date] ?? 0)->sum()
                  ) }}
                </td>
              @endforeach
              <td class="ar-total fw-bold">
                {{ numReport(
                  collect($paymentListings)->map(fn($item) => array_sum($item))->sum()
                ) }}
              </td>
            </tr>
          </tfoot>
        @endif
      </table>
    </div>
  </div>
</div>
