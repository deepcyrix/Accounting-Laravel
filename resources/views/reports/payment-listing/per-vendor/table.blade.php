@push('styles')
  <style>
    tfoot.ar-totals-footer td { padding:0.6em !important; }
    tfoot.ar-totals-footer td.ar-total, 
    tbody.ar-totals-footer td.ar-total { 
      border-top: 2px solid #8cb3cc/*#5db5f1*/ ;
      border-bottom: 4px double var(--tblr-primary);
      margin: 20px;
      padding: 20px;
    }
    table#ar-per-cust th, 
    tfoot.ar-totals-footer td.ar-total, 
    tbody.ar-totals-footer td.ar-total { 
      border-top: 2px solid #8cb3cc/*#5db5f1*/ ;
      border-bottom: 4px double var(--tblr-primary);
      margin: 20px;
      padding: 20px;
    }
    td#grand-total {
      border-left: 2px solid #ededed/*#f3f2f5*//*#8cb3cc*/;
      background: #fbfdff/*#f7fdff*//*#fafafa*//*#fcfcfc*//*#f9fcff*/;
    }
  </style>
@endpush
<div class="table-scroll">
  <table class="table card-table table-responsive table-vcenter text-nowrap datatable">
    <thead style="background-color: white">
      <tr class="text-end">
        <th class="dtheader text-start"><x-sortable-header :column="'code'" label="PRID" :default="'code'" /></th>
        <th class="dtheader"><x-sortable-header :column="'request_date'" label="Request Date" :default="'code'" /></th>
        <th class="dtheader text-center"><x-sortable-header :column="'vendor'" label="Vendor" :default="'code'" /></th>
        <th class="dtheader"><x-sortable-header :column="'req_payment_date'" label="Required Payment Date" :default="'code'" /></th>
        {{-- <th class="dtheader">Date Paid</th> --}}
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
            <x-sortable-header :column="$date" :label="date($headerFormats[$period], strtotime($date))" />
          </th>
        @endforeach
        <th id="grand-total" class="dtheader text-end">
          <x-sortable-header :column="'total'" label="Grand Total" />
        </th>
      </tr>
    </thead>
    <tbody class="text-end">
      @forelse ($paymentRequests as $paymentRequest)
        @php $accordionId = 'accordion-' . $loop->index; @endphp
        <tr>
            {{-- PRID --}}
            <td class="text-start">
              <div class="d-flex align-items-center">
                <div
                  data-bs-toggle="tooltip"
                  data-bs-placement="bottom"
                  title="View Payment Request Breakdown"
                  class="me-2"
                >
                  <button class="btn btn-sm btn-outline-primary modal-trigger-breakdown"
                    type="button"
                    data-bs-toggle="modal"
                    data-bs-target="#breakdownModal{{ $loop->index }}"
                    data-item_id="{{ $paymentRequest->id }}"
                    data-start_date="{{ request()->start_date }}"
                    data-end_date="{{ request()->end_date }}"
                    data-period="{{ $period }}">
                    <i class="ti ti-zoom-in"></i>
                  </button>
                </div>
                {{-- <button class="accordion-button collapsed p-0 me-2"
                  type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#{{ $accordionId }}"
                  aria-expanded="false"
                  data-item_id="{{ $paymentRequest->id }}"
                  data-start_date="{{ request()->start_date }}"
                  data-end_date="{{ request()->end_date }}"
                  style="width: 1.25rem; height: 1.25rem;">
                </button> --}}
                <a class="show-record" href="{{ route(userside().".payment-requests.show", encrypt($paymentRequest->code)) }}" target="_blank">
                  <i class="ti ti-external-link me-0"></i>
                  {{ $paymentRequest->code }}
                </a>
              </div>
            </td>
            {{-- Request Date --}}
            <td>{{ date('M d, Y', strtotime($paymentRequest->request_date)) }}</td>
            {{-- Vendor --}}
            <td class="text-center">{{ $paymentRequest->payee?->entry }}</td>
            {{-- Request Payment Date --}}
            <td>{{ date('M d, Y', strtotime($paymentRequest->req_payment_date)) }}</td>
            {{-- Date Paid --}}
            {{-- <td>
  
            </td> --}}
            {{-- Blank --}}
            <td></td>
            {{-- Date Range --}}
            @foreach($dateRanges as $date)
              <td>{{ numReport($payment_listings[$paymentRequest->code][$date] ?? 0) }}</td>
            @endforeach
            {{-- Grand Total --}}
            <td class="text-end report-mono-col">
              <div class="ar-total-amt">
                {{ numReport(
                  ($paymentRequest->total_check_vouchers ?? 0) +
                  ($paymentRequest->total_cash_vouchers ?? 0) +
                  ($paymentRequest->total_petty_cash_vouchers ?? 0) +
                  ($paymentRequest->total_telex_vouchers ?? 0) +
                  ($paymentRequest->total_disbursement_vouchers ?? 0)
                ) }}
              </div>
            </td>
        </tr>

        <!-- Collapsible Row -->
        {{-- <tr class="collapse accordion-table" id="{{ $accordionId }}">
          <td colspan="14">
            @livewire('reports.payment-listing.payment-request-breakdown', [
              'item_id' => $paymentRequest->id,
              'startDate' => request()->start_date,
              'endDate' => request()->end_date,
              'dateRanges' => $dateRanges,
              'validRanges' => $validRanges,
              'period' => $period
            ], key($paymentRequest->id))
          </td>
        </tr> --}}
      @empty
        <tr>
          <td colspan="{{ count($dateRanges) +  5}}" class="text-center">
            @include('_partials.empty-state')
          </td>
        </tr>
      @endforelse
  
    </tbody>
    <tfoot class="ar-totals-footer text-end">
      <tr>
        <th colspan="5" class="subheader fs-5 text-end">
          Total
        </th>
        @foreach($dateRanges as $index => $date)
          <td class="ar-total fw-bold">
            {{ numReport($totalPaymentRequest[$date]) }}
          </td>
        @endforeach
        <td id="grand-total" class="ar-total">
          <div class="ar-total-amt last fw-bold">
            {{ numReport(array_sum($totalPaymentRequest)) }}
          </div>
        </td>
      </tr>
    </tfoot>
  </table>
</div>
<div class="px-3">{!! $paymentRequests->appends(request()->input())->render() !!}</div>

@push('modals-push')
  @forelse ($paymentRequests as $paymentRequest)
  <!-- Modal for Payment Request Breakdown -->
  <div class="modal fade" id="breakdownModal{{ $loop->index }}" tabindex="-1" role="dialog" aria-labelledby="breakdownModalLabel{{ $loop->index }}" aria-hidden="true">
    <div class="modal-dialog modal-full-width modal-dialog-scrollable" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="breakdownModalLabel{{ $loop->index }}">
            Payment Request Breakdown - {{ $paymentRequest->code }}
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          @livewire('reports.payment-listing.payment-request-breakdown-modal', [
            'item_id' => $paymentRequest->id,
            'startDate' => request()->start_date,
            'endDate' => request()->end_date,
            'dateRanges' => $dateRanges,
            'validRanges' => $validRanges,
            'period' => $period
          ], key('modal-' . $paymentRequest->id))
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
  @empty
  @endforelse
@endpush

@push('scripts')
  <script>
    function handleLoadBreakdown(item_id, start_date, end_date) {
      if (typeof Livewire !== 'undefined') {
          Livewire.dispatch(`loadBreakdown.${item_id}`,  [item_id, start_date, end_date]);
      } else {
          console.error('Livewire is not loaded.');
      }
    }

    $('.accordion-table').on('show.bs.collapse', function (event) {
      // Find the button that triggered this accordion
      var button = $('button[data-bs-target="#' + $(this).attr('id') + '"]');

      // Get data attributes from the button
      var item_id = button.data('item_id');
      var start_date = button.data('start_date');
      var end_date = button.data('end_date');

      handleLoadBreakdown(item_id, start_date, end_date);
    });

    // Handle modal trigger for payment request breakdown (Modal variant)
    $(document).on('show.bs.modal', function (event) {
      var button = $(event.relatedTarget); // Button that triggered the modal

      if (button.hasClass('modal-trigger-breakdown')) {
        var item_id = button.data('item_id');
        var start_date = button.data('start_date');
        var end_date = button.data('end_date');

        // Dispatch Livewire event to load breakdown data in modal component
        if (typeof Livewire !== 'undefined') {
            Livewire.dispatch(`loadBreakdownModal.${item_id}`, [item_id, start_date, end_date]);
        } else {
            console.error('Livewire is not loaded.');
        }
      }
    });
  </script>
@endpush