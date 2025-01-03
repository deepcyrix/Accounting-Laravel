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
      table-layout: fixed;
  }

  .table th, .table td {
      /* border: 1px solid #ddd; */
      padding: 0.5rem;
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

  .ar-total-amt {
      font-weight: bold;
  }

  .fs-6 {
      font-size: 12px;
  }

  .pe-4 {
      padding-right: 4px;
  }

  .dtheader {
    max-width: 100px;
    /* overflow: hidden; */
    word-wrap: break-word; 
    white-space: normal;
  }
  

  .ar-total {
    text-align: right;
  }
</style>

<div class="card mb-3" id="form-printable">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable" style="font-size: 15px;">
      <thead>
        <tr>
          <th class="dtheader ps-3">@sortablelink('code','Invoice ID')</th>
          <th class="dtheader">@sortablelink('customer_id','Customer')</th>
          <th class="dtheader">Date Collected</th>
          <th class="dtheader text-end">Amount</th>
          <th class="dtheader text-center">Status</th>
          <th class="dtheader">Remarks</th>
        </tr>
      </thead>
      <tbody style="text-align: center">
        @forelse($invoices as $invoice)
        <tr>
          <td>
            <a class="show-record" target="_blank" href="{{ $invoice->route_link }}">{{ $invoice->code }}</a>
          </td>
          <td>{{ $invoice->customer?->entry }}</td>
          <td>{{ date('M j, Y', strtotime($invoice->histories()->first()?->created_at)) }}</td>
          <td class="text-end">
            {{ format2Dec($invoice->histories->sum('credit')) }}
          </td>
          <td class="text-center">
            @if($invoice->overpayment)
              @switch($invoice->overpayment->status)
                @case('unapplied')
                  <a class="badge badge-outline text-muted text-capitalize fw-normal fs-6 mb-2">
                    Unapplied
                  </a>
                  @break
                @case('refund')
                  <a class="badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">
                    Refund
                  </a>
                  @break
                @case('unclaimed')
                  <a class="badge badge-outline text-warning text-capitalize fw-normal fs-6 mb-2">
                    Unclaimed
                  </a>
                  @break
                @default
                  @break
              @endswitch
            @endif
          </td>
          <td style="text-align: center">{{ $invoice->overpayment?->remarks }}</td>
        </tr>
        @empty
        <tr>
          <td colspan="7" class="text-center">
            @include('_partials.empty-state')
          </td>
        </tr>
        @endforelse
      </tbody>
      <tfoot id="ar-detailed" class="ar-totals-footer text-end">
        <tr>
          <td colspan="3" class="subheader fs-5 text-end"><span class="pe-4">T o t a l </span></td>
          <td class="ar-total">
            <div class="ar-total-amt">
              {{ format2Dec($invoices->flatMap(function ($invoice) { return $invoice->histories->pluck('credit'); })->sum()) }}
            </div>
          </td>
          <td></td>
          <td></td>
        </tr>
      </tfoot>
    </table>
  </div>
  {{-- <div class="px-3">{!! $invoices->render() !!}</div> --}}
</div>