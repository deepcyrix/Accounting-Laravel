<div class="text-center none" id="loader" style="display:none;">
  <div class="spinner-grow text-blue" role="status"></div><br>
  Loading..
</div>
<table id="main-table-day" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
  <thead>
    <tr>
      <th class="vheader-label text-center pb-sm-3" rowspan="2">*Amounts in {{ getCurrencyCode() }}</th>
      @foreach ($uniqueYears as $year)
        <th colspan="{{ $yearCounts[$year] }}" class="text-center">{{ $year }}</th>
      @endforeach
    </tr>
    <tr>
      @foreach ($dateRange as $quarter)
        @php
          $q = $quarter->copy()->endOfQuarter()->quarter;
        @endphp
        <th class="latest" data-column="bank-date">{{ 'Q'.$q }}</th>
      @endforeach
    </tr>
  </thead>
  <tbody>
    @foreach ($bankAccounts as $ba)
      <tr>
        <th data-column="bank-account">
          <a href="{{ route(userside().'.bank-transactions.index', encrypt($ba->id)) }}">{{ $ba->bank_filter }}</a>
          @if($ba->latestEntry?->status != 'confirmed')
            <span class="text-yellow">*</span>
          @endif
        </th>

        @foreach ($dateRange as $quarter)
          @php
            $formattedQuarterEnd = $quarter->copy()->endOfQuarter()->format('Y-m-d');
            $status = $quarterBalances[$formattedQuarterEnd][$ba->id]['status'];
          @endphp
          <td data-column="bank-ending">
            <span class="{{ ($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'}}">
              {{ numReport($quarterBalances[$formattedQuarterEnd][$ba->id]['balance']) }}
            </span>
          </td>
        @endforeach

      </tr>
    @endforeach
  </tbody>
  <tfoot>
    <tr class="">
      <th class="vheader-label text-muted">Total</th>
      @foreach ($dateRange as $quarter)
        <td class="total" data-column="bank-ending">
          @php
            $formattedQuarterEnd = $quarter->copy()->endOfQuarter()->format('Y-m-d');
            $status = $quarterBalances[$formattedQuarterEnd][$ba->id]['status'];
          @endphp
          <span class="{{ ($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'}}">
            {{ numReport($totalBalances[$formattedQuarterEnd]) }}
          </span>
        </td>
      @endforeach
    </tr>
  </tfoot>
</table>

