<table>
  <thead>
    <tr>
      @php
        $headerFormats = [
          'daily' => 'M d',
          'weekly' => 'M d',
          'monthly' => 'M Y',
          'quarterly' => 'M Y',
          'annually' => 'Y'
      ];
      @endphp
      <th>*Amounts in {{ getCurrencyCode() }}</th>
      @foreach($endOfRanges as $date)
        <th>{{ date($headerFormats[$period] ?? 'M d', strtotime($date)) }}</th>
      @endforeach
    </tr>
  </thead>
  <tbody>
    @foreach ($bankAccounts as $bankAccount)
        <tr>
          <th>
            {{ $bankAccount->bank_filter }}
          </th>
          @foreach($endOfRanges as $date)
            @php
              $status = $dayBalances[$date][$bankAccount->id]['status'];
            @endphp
          <td>
            <span>
              @if ($dayBalances[$date][$bankAccount->id]['balance'] > 0)
                {{ $dayBalances[$date][$bankAccount->id]['balance'] }}
              @else
              @endif
            </span>
          </td>
          @endforeach
        </tr>
    @endforeach
  </tbody>
  <tfoot>
    <tr>
      <th>Total</th>
      @foreach ($endOfRanges as $date)
          @php
            $status = $totalBalances[$date]['status'];
          @endphp
          <td>
            <span>
              {{ $totalBalances[$date]['total'] }}
            </span>
          </td>
      @endforeach
    </tr>
    <tr></tr>
    <tr>
      <td>Date Range:</td>
      <td>
        {{ date('M d Y', strtotime($start_date)) }} - {{ date('M d Y', strtotime($end_date)) }}
      </td>
    </tr>
  </tfoot>
</table>