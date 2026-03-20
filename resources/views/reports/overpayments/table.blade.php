@push('styles')
  <style>
    .wrap-requestor {
            white-space: normal !important;
            word-break: break-word;
            min-width: 280px;
        }
        </style>  
@endpush
<div class="card mb-3">
  <div class="table-responsive">
    <table class="table  table-vcenter text-nowrap">
      <thead>
        <tr>
          <th class="dtheader ps-3">@sortablelink('code','Invoice ID')</th>
          <th class="dtheader">
            <x-sortable-custom column="getEntry" label="Customer" direction="{{ request()->get('direction') }}"></x-sortable-custom>
          </th>
          <th class="dtheader">@sortablelink('created_at', 'Date Collected')</th>
          <th class="dtheader text-end">
            <x-sortable-custom column="getAmount" label="Amount" direction="{{ request()->get('direction') }}"></x-sortable-custom>
          </th>
          <th class="dtheader text-center">Status</th>
          <th class="dtheader">Remarks</th>
          <th class="dtheader w-1 pe-3">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($invoices as $invoice)
        <tr>
          <td>
            <a class="show-record" target="_blank" href="{{ $invoice->route_link }}">{{ $invoice->code }}</a>
          </td>
          <td class="wrap-requestor">{{ $invoice->customer?->entry }}</td>
          <td>{{ date('M j, Y', strtotime($invoice->histories()->first()?->created_at)) }}</td>
          <td class="text-end">{{ format2Dec($invoice->histories->sum('credit')) }}</td>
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
          <td class="wrap-requestor">{{ $invoice->overpayment?->remarks }}</td>
          <td class="text-center pe-3">
            <span class="text-nowrap">
              <a class="me-1 update-co text-decoration-none cursor-pointer" data-bs-toggle="modal"  data-bs-target="#modal-edit-overpayments" role="button" data-url="{{ route('portal.overpayments.store', $invoice->id) }}" data-credit="{{ $invoice->histories->sum('credit') }}" data-status="{{ $invoice->overpayment?->status }}" data-remarks="{{ $invoice->overpayment?->remarks }}"><i class="ti ti-edit"></i>
              </a>
            </span>
          </td>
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
              {{ monefy($invoices->flatMap(function ($invoice) { return $invoice->histories->pluck('credit'); })->sum(), getCurrencySymbol()) }}
            </div>
          </td>
          <td></td>
          <td></td>
        </tr>
      </tfoot>
    </table>
    <div class="px-3">
      {!! $invoices->render() !!}
    </div>
  </div>
</div>
