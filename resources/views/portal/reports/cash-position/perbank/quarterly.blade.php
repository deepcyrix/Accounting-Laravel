@foreach($perBankBalances->unique('bank_account_id') as $bank)
<div class="card pb-0 mb-3">
  @php
    $ba = App\Models\Banking\BankAccount::find($bank->bank_account_id);
    $quarterlyData = $perBankBalances->where('bank_account_id', $bank->bank_account_id)->groupBy('quarter', 'year');
  @endphp
  <div class="mb-0 pt-3 px-3 fs-4 fw-bold">{{ $ba->bank_filter }}</div>
  <div class="card-body m-0">
    <div id="table-scroll" class="table-scroll">
      <table id="main-table" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
        <thead>
          <tr>
            <th data-column="bank-account">*Amounts in PHP</th>
            @foreach ($quarterlyData as $group)
              <th data-column="bank-quarter">
                {{ 'Q'.$group->first()->quarter.' '.$group->first()->year }}
              </th>
            @endforeach
          </tr>
        </thead>
        <tbody>
          <tr>
            <th data-column="bank-account">Beginning Balance</th>
            @foreach ($quarterlyData as $group)
              @php
                $beginningBalance = $group->first()->running_balance;
              @endphp
              <td data-column="bank-quarter">
                {{ decimy($beginningBalance) }}
              </td>
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
            @foreach ($quarterlyData as $group)
              @php
                $totalDeposits = $group->sum('deposits');
              @endphp
              <td data-column="bank-quarter">
                {{ decimy($totalDeposits) }}
              </td>
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
            @foreach ($quarterlyData as $group)
              @php
                $totalWithdrawals = $group->sum('withdrawals');
              @endphp
              <td data-column="bank-quarter">
                {{ decimy($totalWithdrawals) }}
              </td>
            @endforeach
          </tr>
          <tr>
            <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
            @foreach ($quarterlyData as $group)
              @php
                $endingBalance = $group->max('ending_balance');
              @endphp
              <td data-column="bank-quarter">
                {{ decimy($endingBalance) }}
              </td>
            @endforeach
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
@endforeach
