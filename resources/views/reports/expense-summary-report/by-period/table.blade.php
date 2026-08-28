@push('styles')
@endpush
<div class="table-responsive">
  <table id="tbl-rolling-cf" class="table card-table table-vcenter table-fixed-width text-nowrap">
    <thead style="background-color: white">
      <tr class="text-center">
        <th class="dtheader">By Period</th>
        @foreach ($periods['years'] as $year)
          <th class="dtheader text-end">
            <x-sortable-header :column="(string) $year" :label="(string) $year" />
          </th>
        @endforeach
      </tr>
    </thead>
    <tbody class="text-center">
      @if ($groupedValues->isEmpty())
        <tr>
          <td colspan="{{ $periods['years']->count() + 1 }}" class="text-center">
            @include('_partials.empty-state')
          </td>
        </tr>
      @else
        @foreach ($periods['months'] as $month)
          <tr>
            <td class="text-primary">{{ $month }}</td>
            @foreach ($periods['years'] as $year)
              @php
                $key = "$year-$month";
                $amount = $groupedValues[$key] ?? null;
              @endphp
              <td class="text-end">
                {{ $amount > 0 ? moneyFormat($amount) : '' }}
                <div class="text-primary fs-6">
                  {{ $amount > 0 && $yearlyTotals[$year] ? number_format($amount/$yearlyTotals[$year] * 100, 2) . '%' : "" }}
                </div>
              </td>
            @endforeach
          </tr>
        @endforeach
      @endif
    </tbody>
    <tfoot class="ar-totals-footer text-end">
      <tr>
        <th class="subheader fs-5 text-end">
          Total
        </th>
        @foreach ($periods['years'] as $year)
          <td class="ar-total fw-bold">
            {{ isset($yearlyTotals[$year]) && $yearlyTotals[$year] > 0 ? moneyFormat($yearlyTotals[$year]) : '' }}
            <div class="text-primary fs-6">
              {{ isset($yearlyTotals[$year]) && $yearlyTotals[$year] > 0 ? number_format($yearlyTotals[$year]/$yearlyTotals[$year] * 100, 2). '%' : ""}}
            </div>
          </td>
        @endforeach
      </tr>
    </tfoot>
  </table>
</div>

{{-- <div class="px-3">{!! $paymentRequests->appends(request()->input())->render() !!}</div> --}}