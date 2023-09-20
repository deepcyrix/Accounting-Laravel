<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="dtheader">@sortablelink('code','INVID')<x-sorter/></th>
          <th class="dtheader text-start">Invoice Date</th>
          <th class="dtheader">@sortablelink('customer_id','Customer')<x-sorter/></th>
          <th class="dtheader text-end">Gross Amount<x-sorter/></th>
          <th class="dtheader text-end">Due Date<x-sorter/></th>
          <th class="dtheader text-center">Unpaid Amount</th>
          <th class="dtheader text-center">Days Outstanding<x-sorter/></th>
          <th class="dtheader text-center"> Less Than 30 days</th>
          <th class="dtheader text-center"> 31 - 60</th>
          <th class="dtheader text-center"> 61 - 90</th>
          <th class="dtheader text-center"> More than 91 days</th>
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
          <td class="text-center">
            {{ date('M d, Y', strtotime($item->due_date)) }}
          </td>
          <td class="text-center">
            @php
              $amount = $item->total - $item->ptd;
            @endphp
            {{ accting_format($amount) }}
          </td>
          <td class="text-center">
            {{ isPastDue($item->due_date, request()->reportDate?? date('Y-m-d')) ? daysPastDue($item->due_date, request()->reportDate?? date('Y-m-d')) : 0 }}
          </td>
          <td>
            @php
              $currentDate = Carbon\Carbon::parse(request()->reportDate ?? date('Y-m-d'));
              $dueDate = Carbon\Carbon::parse($item->due_date);
            @endphp
            {{ $dueDate->diffInDays($currentDate) <= 30 ? accting_format($item->total) : ''}}
          </td>
          <td>
            @if ($dueDate->diffInDays($currentDate) > 30 && $dueDate->diffInDays($currentDate) <=60 )
              {{ accting_format($item->total) }}
            @endif
          </td>
          <td>
            @if ($dueDate->diffInDays($currentDate) > 60 && $dueDate->diffInDays($currentDate) <=90 )
              {{ accting_format($item->total) }}
            @endif
          </td>
          <td>
            {{ $dueDate->diffInDays($currentDate) > 90 ? accting_format($item->total) : ''}}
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
    </table>
    </div>
    <div class="px-3">
      {!! $invoices->render() !!}
    </div>
</div>
