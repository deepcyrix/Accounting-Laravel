
<div class="text-center none" id="loader" style="display:none;">
  <div class="spinner-grow text-blue" role="status"></div><br>
  Loading..
</div>
<table id="main-table-day" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
  <thead>
    <tr>
      <th class="vheader-label text-center">*Amounts in {{ getCurrencyCode() }}</th>
      @foreach ($dateRange as $day)
        <th class="latest" data-column="bank-date">{{ date("M d", strtotime($day)) }}</th>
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

          @foreach ($dateRange as $day)
            @php
              $formattedDay = $day->format('Y-m-d');
              $status = $dayBalances[$formattedDay][$ba->id]['status'];
            @endphp
            <td data-column="bank-ending">
              <span class="{{ ($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'}}">
                {{ numReport($dayBalances[$formattedDay][$ba->id]['balance']) }}
              </span>
            </td>
          @endforeach
        </tr>
    @endforeach
  </tbody>
  <tfoot>
    <tr class="">
      <th class="vheader-label text-muted me-3">Total</th>
      @foreach ($dateRange as $day)
          @php
            $formattedDay = $day->format('Y-m-d');
            $status = $dayBalances[$formattedDay][$ba->id]['status'];
          @endphp
          <td class="total fw-normal" data-column="bank-ending">
              <span class="{{ ($status === 'confirmed' || $status === 'beginning') ? '' : 'text-yellow'}}">
                {{ numReport($totalBalances[$formattedDay]) }}
              </span>
          </td>
      @endforeach
    </tr>
  </tfoot>
</table>

