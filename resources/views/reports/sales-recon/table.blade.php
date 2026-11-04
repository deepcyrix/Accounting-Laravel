<style>
  .table-scroll {
    position: relative;
    width: 100%;
    max-height: 88vh; /* Set max height for scrollability */
    overflow: auto;
  }

  thead {
    position: sticky;
    top: 0;
    z-index: 11;
    background-color: white;
    box-shadow: 0px 2px 5px rgba(17, 17, 26, 0.1);
  }
  thead th:nth-child(1),
  thead td:nth-child(1),
  tbody th:nth-child(1),
  tbody td:nth-child(1) {
    position: -webkit-sticky;
    position: sticky;
    left: 0;
    z-index: 10;
    border-right: 0px solid #ccd6e6;
    /* color: #2487c8 !important; */
    font-weight: normal;
    background-color: white !important;
    box-shadow: rgba(17, 17, 26, 0.1) 1px 0px 5px;
    padding-right: 2em;
  }

  .wrap-requestor {
    white-space: normal !important;
    word-break: break-word;
    min-width: 280px;
  }

  @media only screen and (max-width: 600px) {
    thead th:nth-child(1),
    thead td:nth-child(1),
    tbody th:nth-child(1),
    tbody td:nth-child(1) {
      position: relative !important; /* Reset to default */
      left: auto !important;
      box-shadow: none !important;
    }
  }
</style>
<div class="card mb-3" id="form-printable">
  <div class="table-scroll">
    <table class="table card-table table-responsive table-vcenter text-nowrap">
      <thead>
        <tr>
          <th class="dtheader"><x-sortable-header :column="'code'" label="INVID<br><span class='text-muted fw-normal fw-4 text-lowercase'>a</span>" :default="'inv_date'" /></th>
          <th class="dtheader text-start"><x-sortable-header :column="'status'" label="Status<br><span class='text-muted fw-normal fw-4 text-lowercase'>b</span>" :default="'inv_date'" /></th>
          <th class="dtheader"><x-sortable-header :column="'customer'" label="Customer<br><span class='text-muted fw-normal fw-4 text-lowercase'>c</span>" :default="'inv_date'" /></th>
          <th class="dtheader"><x-sortable-header :column="'project'" label="Project<br><span class='text-muted fw-normal fw-4 text-lowercase'>d</span>" :default="'inv_date'" /></th>
          <th class="dtheader text-end"><x-sortable-header :column="'inv_date'" label="Invoice Date<br><span class='text-muted fw-normal fw-4 text-lowercase'>e</span>" :default="'inv_date'" /></th>
          <th class="dtheader text-end"><x-sortable-header :column="'due_date'" label="Due Date<br><span class='text-muted fw-normal fw-4 text-lowercase'>f</span>" :default="'inv_date'" /></th>
          <th class="dtheader text-end"><x-sortable-header :column="'ewt'" label="CWT (2307)<br><span class='text-muted fw-normal fw-4 text-lowercase'>g</span>" :default="'inv_date'" /></th>
          <th class="dtheader text-end"><x-sortable-header :column="'vat'" label="VAT<br><span class='text-muted fw-normal fw-4 text-lowercase'>h</span>" :default="'inv_date'" /></th>
          <th class="dtheader text-end"><x-sortable-header :column="'balance'" label="Balance<br><span class='text-muted fw-normal fw-4 text-lowercase'>i</span>" :default="'inv_date'" /></th>
          <th class="dtheader text-end"><x-sortable-header :column="'subtotal_sales'" label="Invoice Amount<br><span class='text-muted fw-normal fw-4 text-lowercase'>j</span>" :default="'inv_date'" /></th>
          <th class="dtheader text-end"><x-sortable-header :column="'debit_notes'" label="Debit Notes <span class='ms-1 text-green'>+</span>/<span class='text-pink'>(-)</span><br><span class='text-muted fw-normal fw-4 text-lowercase'>k</span>" :default="'inv_date'" /></th>
          <th class="dtheader text-end"><x-sortable-header :column="'ptd'" label="Collected<br><span class='text-muted fw-normal fw-4 text-lowercase'>l</span>" :default="'inv_date'" /></th>
          <th id="grand-total" class="dtheader text-end"><x-sortable-header :column="'getGrandTotal'" label="Total<br><span class='text-muted fw-normal fw-4 text-lowercase'>Total = (j + h) {± k}</span>" :default="'inv_date'" /></th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($invoices as $item)
        <tr>
          <!-- INVID -->
          <td class="text-primary">
            <a class="show-record" href="{{ route(userside().".{$item->category}-invoices.show", encrypt($item->code)) }}">{{ $item->code }}</a>
          </td>
          <!-- Status -->
          <td class="text-start">
            @switch($item->userFacingStatus()?->name)
              @case('Draft')
                <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">Draft</span>
                @break
              @case('For Review')
                <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">For Review</span>
                @break
              @case('For Approval')
                <span class="badge badge-outline text-warning text-capitalize fw-normal fs-6">For Approval</span>
                @break
              @case('Approved')
                <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">Approved</span>
                @break
              @case('Sent to client')
                <span class="badge badge-outline text-cyan text-capitalize fw-normal fs-6">Sent to client</span>
                @break
              @case('Partially collected')
                <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">Partially collected</span>
                @if ($item->hasEwtFile())
                  <span class="badge badge-outline text-azure text-capitalize fw-normal fs-6">EWT on file</span>
                @endif
                @break
              @case('Fully collected')
              @if ($item->tax_code_id)
                <span class="badge badge-outline text-warning text-capitalize fw-normal fs-6">Tax certificate receivable</span>
              @else
                <span class="badge badge-outline text-green text-capitalize fw-normal fs-6">Fully collected</span>
              @endif
              @break
              @case('Tax certificate on-hand')
                <span class="badge badge-outline text-azure text-capitalize fw-normal fs-6">Tax cert on-hand</span>
                @break
              @default
                <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
            @endswitch
          </td>
          <!-- Customer -->
          <td class="wrap-requestor">{{ $item->customer ? ucwords($item->customer?->entry) : '-' }}</td>
          <!-- Project -->
          <td class="wrap-requestor">{{ $item->project ? ucwords($item->project?->name) : '' }}</td>
          <!-- Invoice Date -->
          <td class="report-mono-col">{{ date('M d, Y', strtotime($item->inv_date)) }}</td>
          <!-- Due Date -->
          <td class="report-mono-col">{{ date('M d, Y', strtotime($item->due_date)) }}</td>
          <!-- CWT Receivable(2307) -->
          <td class="text-end report-mono-col">{{ numReport($item->ewt) }}</td>
          <!-- Invoice VAT -->
          <td class="text-end report-mono-col">{{ numReport($item->vat) }}</td>
          <!-- Outstanding Amount -->
          <td class="text-end report-mono-col">{{ numReport($item->balance) }}</td>
          <!-- Invoice Amount -->
          <td class="text-center" style="max-width: 300px;" class="text-end">{{ numReport(max(0, ($item->subtotal - $item->vat))) }}</td>
          <!-- Debit Note -->
          <td class="text-center">
            <div class="ar-total-amt text-{{ repColor($item->debit_compute) }}">
              @if($item->debit_compute > 0)
                {{ numReport($item->debit_compute) }}
              @else
                @if($item->debit_compute == 0)
                @else
                  ({{ numReport(abs($item->debit_compute)) }})
                @endif
              @endif
            </div>
          </td>
          <!-- Collected -->
          <td class="text-end report-mono-col">{{ numReport($item->ptd) }}</td>
          <!-- Total -->
          <td id="grand-total" class="text-end report-mono-col">
            <div class="ar-total-amt">{{ numReport($item->adjusted_total) }}</div>
            {{-- <div class="text-primary fs-6">{{ $amount > 0 ? number_format(($amount / $unpaid_amount) * 100, 2) : 0 }}%</div> --}}
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="13" class="text-center">
            @include('_partials.empty-state')
          </td>
        </tr>
        @endforelse
      </tbody>
      <tfoot id="ar-detailed" class="ar-totals-footer text-end">
        <tr>
          <td colspan="6" class="subheader fs-5 text-end">
            <span class="pe-4">Total</span>
          </td>

          <!-- CWT Receivable(2307) -->
          <td class="ar-total">
            <div class="ar-total-amt mb-3">{{ numReport($totalCwt) }}</div>
          </td>
          <!-- Invoice VAT -->
          <td class="ar-total">
            <div class="ar-total-amt mb-3">{{ numReport($totalVat) }}</div>
          </td>
          <!-- Outstanding Amount -->
          <td class="ar-total">
            <div class="ar-total-amt mb-3">{{ numReport($totalBalance) }}</div>
          </td>
          <!-- Invoice Amount -->
          <td class="ar-total text-center">
            <div class="ar-total-amt mb-3">{{ numReport($totalInvoiceExVat) }}</div>
          </td>
          <td class="ar-total text-center">
            <div class="ar-total-amt text-{{ repColor($totalDebitNote) }} mb-3">
              @if($totalDebitNote > 0)
                {{ numReport($totalDebitNote) }}
              @else
                {{ $totalDebitNote == 0? '0': '('. numReport(abs($totalDebitNote)) .')' }}
              @endif
            </div>
          </td>
          <!-- Collected -->
          <td class="ar-total">
            <div class="ar-total-amt mb-3">{{ numReport($totalPaid) }}</div>
          </td>
          <!-- Total -->
          <td class="ar-total">
            <div class="ar-total-amt mb-3">{{ numReport($grandTotal) }}</div>
          </td>
        </tr>
      </tfoot>
    </table>
  </div>
  <div class="px-3">{!! $invoices->appends(request()->input())->render() !!}</div>
</div>
