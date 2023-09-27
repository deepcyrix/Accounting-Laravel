<div class="card mb-3">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="dtheader">@sortablelink('code','INVID')<x-sorter/></th>
          <th class="dtheader text-start">Invoice Date</th>
          <th class="dtheader">@sortablelink('customer_id','Customer')<x-sorter/></th>
          <th class="dtheader text-end">Gross Amount<x-sorter/></th>
          <th class="dtheader">Due Date<x-sorter/></th>
          <th class="dtheader text-end">Outstanding Amount</th>
          <th class="dtheader text-center">Days Outstanding<x-sorter/></th>
          <th class="dtheader ar-item text-end">Current</th>
          <th class="dtheader text-end">31-60 Days</th>
          <th class="dtheader text-end">61-90 Days</th>
          <th class="dtheader text-end">Over 90 Days</th>
          <th  id="grand-total" class="dtheader text-end">Total</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($invoices as $item)
        <tr>
          <td class="text-primary">
            <a class="show-record" href="{{ route('portal.sales-invoices.show',vaultin($item->code)) }}">{{ $item->code }}</a>
          </td>
          <td class="text-start">
            {{ date('M d, Y', strtotime($item->inv_date)) }}
          </td>
          <td>
            {{ $item->customer ? ucwords($item->customer->entry) : '-' }}
          </td>
          <td style="max-width: 300px;" class="text-end">
            {{ accting_format($item->total) }}
          </td>
          <td>
            {{ date('M d, Y', strtotime($item->due_date)) }}
          </td>
          <td class="text-end">
            @php
              $amount = $item->total - $item->ptd;
            @endphp
            {{ accting_format($amount) }}
          </td>
          <td class="text-center">
            {{ isPastDue($item->due_date, request()->reportDate?? date('Y-m-d')) ? daysPastDue($item->due_date, request()->reportDate?? date('Y-m-d')) : 0 }}
          </td>
          <td class="ar-item text-end">
            @php
              $currentDate = Carbon\Carbon::parse(request()->reportDate ?? date('Y-m-d'));
              $dueDate = Carbon\Carbon::parse($item->due_date);
            @endphp
            {{ $dueDate->diffInDays($currentDate) <= 30 ? accting_format($item->total) : ''}}
          </td>
          <td class="text-end">
            @if ($dueDate->diffInDays($currentDate) > 30 && $dueDate->diffInDays($currentDate) <=60 )
              {{ accting_format($item->total) }}
            @endif
          </td>
          <td class="text-end">

            {{-- <div class="text-muted fs-5"><em>$1757.89</em></div> --}}
            @if ($dueDate->diffInDays($currentDate) > 60 && $dueDate->diffInDays($currentDate) <=90 )
              {{ accting_format($item->total) }}
            @endif
          </td>
          <td class="text-end">
            {{ $dueDate->diffInDays($currentDate) > 90 ? accting_format($item->total) : ''}}
          </td>
          <td id="grand-total" class="text-end">
            <div class="ar-total-amt">
              {{ monefy($amount) }}
              {{-- ₱000,000,000,000.00 --}}
            </div>
            <div class="text-primary fs-6">
              {{ $amount > 0 ? number_format(($amount / $unpaid_amoount) * 100,2) : 0 }}%
            </div>
          </td>

        </tr>
        @empty
        <tr>
          <td colspan="13" class="text-center">
            @include('_partials.empty-table')
          </td>
        </tr>
        @endforelse
      </tbody>
      <tfoot id="ar-detailed" class="ar-totals-footer text-end">
        <tr>
          <td colspan="3" class="subheader fs-5 text-end"><span class="pe-4">T o t a l </span></td>
          <td class="ar-total">
            {{-- <div id="other-currency" class="ar-total-amt text-muted fs-5"><em>$1757.89</em></div> --}}
            <div class="ar-total-amt mb-3">{{ monefy($gross_amount) }}</div>
          </td>
          <td></td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ monefy($unpaid_amoount) }}</div>
            <div class="text-primary fs-6">
            {{ $unpaid_amoount > 0 ? number_format(($unpaid_amoount / $unpaid_amoount) * 100,2) : 0 }}%
            </div>
          </td>
          <td></td>
          <td class="ar-total ar-item">
            <div class="ar-total-amt">{{ monefy($less_thirty) }}</div>
            <div class="text-primary fs-6">
            {{ $unpaid_amoount > 0 ? number_format(($less_thirty / $unpaid_amoount) * 100,2) : 0 }}%
            </div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ monefy($thirty_sixty) }}</div>
            <div class="text-primary fs-6">
            {{ $unpaid_amoount > 0 ? number_format(($thirty_sixty / $unpaid_amoount) * 100,2) : 0 }}%
            </div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ monefy($sixty_ninety) }}</div>
            <div class="text-primary fs-6">
            {{ $unpaid_amoount > 0 ? number_format(($sixty_ninety / $unpaid_amoount) * 100,2) : 0 }}%
            </div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ monefy($more_ninety) }}</div>
            <div class="text-primary fs-6">
             {{ $unpaid_amoount > 0 ? number_format(($more_ninety / $unpaid_amoount) * 100,2) : 0 }}%
            </div>
          </td>
          <td id="grand-total" class="ar-total">
            <div class="ar-total-amt last">
              {{ monefy($unpaid_amoount) }}
              {{-- ₱000,000,000,000.00 --}}
            </div>
            <div class="text-primary last fs-6">
              {{ $unpaid_amoount > 0 ? number_format(($unpaid_amoount / $unpaid_amoount) * 100,2) : 0 }}%
            </div>
          </td>
        </tr>
      </tfoot>
    </table>
    </div>
    <div class="px-3">
      {!! $invoices->render() !!}
    </div>
</div>
