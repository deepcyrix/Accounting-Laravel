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
                            @foreach ($perBankBalances->unique('year') as $balance)
                                <th data-column="bank-date">
                                    {{ $balance->year }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th data-column="bank-account">Beginning Balance</th>
                            @foreach ($perBankBalances->unique('year') as $balance)
                                @if ($ba->beginningEntry->year == $balance->year)
                                    <td data-column="bank-date">
                                        {{ decimy($ba->beginningEntry->balance) }}
                                    </td>
                                @else
                                    <td data-column="bank-date">
                                        {{ decimy($balance->running_balance) }}
                                    </td>
                                @endif
                            @endforeach
                        </tr>
                        <tr>
                            <th data-column="bank-account" class="vertical-header-column">Total Deposits</th>
                            @foreach ($perBankBalances->unique('year') as $balance)
                                <td data-column="bank-date">
                                    {{ decimy($balance->deposits) }}
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <th data-column="bank-account" class="vertical-header-column">Total Withdrawals</th>
                            @foreach ($perBankBalances->unique('year') as $balance)
                                <td data-column="bank-date">
                                    {{ decimy($balance->withdrawals) }}
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <th data-column="bank-account" class="vertical-header-column">Ending Balance</th>
                            @foreach ($perBankBalances->unique('year') as $balance)
                                <td data-column="bank-date">
                                    {{ decimy($balance->ending_balance) }}
                                </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endforeach
