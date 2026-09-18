<style>
  /* Basic style for the document */
  body {
      font-family: Arial, sans-serif;
  }

  .card {
      border: 1px solid #ddd;
      margin-bottom: 20px;
  }

  .table {
      width: 100%;
      border-collapse: collapse;
  }

  .table th, .table td {
      /* border: 1px solid #ddd; */
      padding: 8px;
      /* text-align: left; */
  }

  .table th {
      /* background-color: #f4f4f4; */
  }

  .text-center {
      text-align: center;
  }

  .text-end {
      text-align: right;
  }

  .fs-6 {
      font-size: 12px;
  }

  .pe-4 {
      padding-right: 4px;
  }
  .text-azure {
    color: rgb(142, 195, 252);
  }

  .text-warning {
    color: rgb(253, 206, 19)
  }
  .text-cyan {
    color: rgb(11, 153, 153);
  }
</style>

@include('reports.aging-report.ar-layout')
<div class="card mb-3" id="form-printable">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="dtheader">INVID</th>
          <th class="dtheader text-start">Status</th>
          <th class="dtheader">Customer</th>
          <th class="dtheader text-center">Invoice Date</th>
          <th class="dtheader text-center">Due Date</th>
          <th class="dtheader text-center">CWT (2307)</th>
          <th class="dtheader text-center">VAT</th>
          <th class="dtheader text-center">Balance</th>
          <th class="dtheader text-center">Invoice Amount</th>
          <th class="dtheader text-end">Debit Note</th>
          <th class="dtheader text-end">Collected</th>
          <th id="grand-total" class="dtheader text-end">
            Total
          </th>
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
            @switch($item->currentStatus()?->name)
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
          <td>{{ $item->customer ? ucwords($item->customer?->entry) : '-' }}</td>
          <!-- Invoice Date -->
          <td class="report-mono-col text-center">{{ date('M d, Y', strtotime($item->inv_date)) }}</td>
          <!-- Due Date -->
          <td class="report-mono-col text-center">{{ date('M d, Y', strtotime($item->due_date)) }}</td>
          <!-- CWT Receivable(2307) -->
          <td class="text-center report-mono-col">{{ numReport($item->ewt) }}</td>
          <!-- Invoice VAT -->
          <td class="text-center report-mono-col">{{ numReport($item->vat) }}</td>
          <!-- Outstanding Amount -->
          <td class="text-center report-mono-col">{{ numReport($item->balance) }}</td>
          <!-- Invoice Amount -->
          <td class="text-center" style="max-width: 300px;" class="text-end">{{ numReport(max(0, ($item->adjusted_total - $item->vat))) }}</td>
          <!-- Debit Note -->
          <td class="text-end">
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
          <td colspan="5" class="subheader fs-5 text-end">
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
          <td class="ar-total">
            <div class="ar-total-amt mb-3">{{ numReport($totalInvoiceExVat) }}</div>
          </td>
          <!-- Debit Note -->
          <td class="ar-total">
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
  {{-- <div class="px-3">{!! $invoices->render() !!}</div> --}}
</div>