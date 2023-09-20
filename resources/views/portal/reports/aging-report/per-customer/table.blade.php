<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="dtheader">@sortablelink('customer_id','Customer')<x-sorter/></th>
          <th class="dtheader text-center"> Less Than 30 days</th>
          <th class="dtheader text-center"> 31 - 60</th>
          <th class="dtheader text-center"> 61 - 90</th>
          <th class="dtheader text-center"> More than 91 days</th>
          <th class="dtheader text-center"> Total</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($customers as $item)
        <tr>
          <td>
            {{ $item->entry }}
          </td>
          <td class="text-center">
            {{ $item->invoices->where('due_date','>=', Carbon\Carbon::parse(request()->reportDate ?? date('Y-m-d'))->subDays(30))->sum('total') }}
          </td>
          <td class="text-center">
            @php
              $result = $item->invoices->where('due_date','<', Carbon\Carbon::parse(request()->reportDate ?? date('Y-m-d'))->subDays(30))
                ->where('due_date','>=', Carbon\Carbon::parse(request()->reportDate ?? date('Y-m-d'))->subDays(60))
                ->sum('total');
            @endphp
            {{ $result }}
          </td>
          <td class="text-center">
            @php
              $result = $item->invoices->where('due_date','<', Carbon\Carbon::parse(request()->reportDate ?? date('Y-m-d'))->subDays(60))
                ->where('due_date','>=', Carbon\Carbon::parse(request()->reportDate ?? date('Y-m-d'))->subDays(90))
                ->sum('total');
            @endphp
            {{ $result }}
          </td>
          <td class="text-center">
            {{ $item->invoices->where('due_date','<', Carbon\Carbon::parse(request()->reportDate ?? date('Y-m-d'))->subDays(90))->sum('total') }}
          </td>
          <td class="text-center">
            {{ $item->invoices->sum('total') }}
            <p class="text-muted form-text">
              {{ $grand_total > 0 ? number_format(($item->invoices->sum('total') / $grand_total) * 100) : 0 }}%
            </p>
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
      {!! $customers->render() !!}
    </div>
</div>
