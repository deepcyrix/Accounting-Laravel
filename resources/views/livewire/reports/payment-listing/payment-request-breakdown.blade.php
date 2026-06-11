<div>
  <!-- Loading Indicator -->
  <div class="text-center">
    <div class="text-center" wire:loading>
      <div class="spinner-grow text-blue" role="status"></div><br>
      <span>Loading..</span>
    </div>
  </div>

  <!-- Table -->
  <div class="table-responsive table-scroll" wire:loading.remove>
    <table class="table card-table table-vcenter text-nowrap datatable" data-model="allocation">
      <thead>
        <tr>
          <th class="dtheader">
            ID/Code
          </th>
          <th class="dtheader">Voucher Date</th>
          {{-- <th class="dtheader">Request Date</th> --}}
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
            <th class="dtheader">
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
              <a href="{{ $item->route_link }}" target="_blank">
                <i class="ti ti-external-link me-1"></i>
                {{ $item->code }}
              </a>
            </td>
            <!-- Voucher Date -->
            <td>
              {{ date('M d Y', strtotime($item->date)) }}
            </td>
            <!-- Vendor -->
            <td>{{ ucfirst($item->payee->entry) }}</td>
            {{-- Blank --}}
            <td></td>
            <!-- Date Range -->
            @foreach($dateRanges as $date)
              <td class="text-end report-mono-col">
                {{ numReport($paymentListings[$item->code][$date] ?? 0) }}
              </td>
            @endforeach
            <!-- Grand Amount -->
            <td class="text-end report-mono-col">
              {{ numReport(array_sum($paymentListings[$item->code] ?? [])) }}
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7">
              @include('_partials.empty-state')
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>


