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
      <th>Bank Account Number</th>
      <th>Bank Account Purpose</th>
      <th>{{ date('M d Y', strtotime($reportDate)) }}</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($bankAccounts as $bankAccount)
      <tr>
        <th>
          {{ $bankAccount->bank_filter }}
        </th>
        <td>
          {{ $bankAccount->description }}
        </td>
        @php
          $status = $dayBalances[$bankAccount->id]['status'];
        @endphp
        <td>
          <span>
            @if ($dayBalances[$bankAccount->id]['balance'] > 0)
              {{ $dayBalances[$bankAccount->id]['balance'] }}
            @else
            @endif
          </span>
        </td>
      </tr>
    @endforeach
  </tbody>
  <tfoot>
    <tr>
      <th></th>
      <th colspan="2">Total</th>
        @php
          $status = $totalBalances['status'];
        @endphp
        <td>
          <span>
            <b>{{ $totalBalances['total'] }}</b>
          </span>
        </td>
    </tr>
  </tfoot>
</table>