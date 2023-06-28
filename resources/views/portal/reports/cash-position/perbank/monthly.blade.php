@foreach($perBankBalances->unique('bank_account_id') as $bank)
    <div class="card pb-0 mb-3">
        @php
            $ba = App\Models\Banking\BankAccount::find($bank->bank_account_id);
        @endphp
        <div class="mb-0 pt-3 px-3 fs-4 fw-bold">{{ $ba->bank_filter }}</div>
        <div class="card-body m-0">
            <div id="table-scroll" class="table-scroll">
                <table id="main-table" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
                    <thead>
                        <tr>
                            <th data-column="bank-account">*Amounts in PHP</th>
                            @foreach ($perBankBalances->groupBy('month') as $month => $data)
                                <th data-column="bank-month">
                                    {{ date('M', strtotime($month)) }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th data-column="bank-account">Beginning Balance</th>
                            @foreach ($perBankBalances->groupBy('month') as $month => $data)
                                @php
                                    $beginningBalance = $data->where('bank_account_id', $bank->bank_account_id)->pluck('running_balance')->max();
                                @endphp
                                <td data-column="bank-month">
                                    {{ decimy($beginningBalance) }}
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
                            @foreach ($perBankBalances->groupBy('month') as $month => $data)
                                @php
                                    $totalDeposits = $data->where('bank_account_id', $bank->bank_account_id)->pluck('deposits')->max();
                                @endphp
                                <td data-column="bank-month">
                                    {{ decimy($totalDeposits) }}
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
                            @foreach ($perBankBalances->groupBy('month') as $month => $data)
                                @php
                                    $totalWithdrawals = $data->where('bank_account_id', $bank->bank_account_id)->pluck('withdrawals')->max();
                                @endphp
                                <td data-column="bank-month">
                                    {{ decimy($totalWithdrawals) }}
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
                            @foreach ($perBankBalances->groupBy('month') as $month => $data)
                                @php
                                    $endingBalance = $data->where('bank_account_id', $bank->bank_account_id)->pluck('ending_balance')->max();
                                @endphp
                                <td data-column="bank-month">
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
