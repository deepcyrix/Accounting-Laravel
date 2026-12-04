<div class="card">
  <div class="table-responsive">
    <table class="table table-bordered table-hover">
      <thead class="thead-dark text-center">
        <tr>
          <th class="dtheader" style="width: 60px;">#</th>
          <th class="dtheader">Account Code</th>
          <th class="dtheader">Account Title</th>
          <th class="dtheader text-end">Beginning GL Balance</th>
          <th class="dtheader text-end">Debit</th>
          <th class="dtheader text-end">Credit</th>
          <th class="dtheader text-end">Ending GL Balance</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($chart_accounts as $account)
          <tr>
            <!-- # -->
            <td>{{ $loop->iteration }}</td>
            <!-- Account Code -->
            <td class="text-center">
              <a 
                href="{{ 
                route('portal.chart-accounts.show', 
                array_merge([
                    'period_range' => request()->get('period_range'),
                    'categories' => request()->get('categories')
                  ],
                  ['chart_account' => encrypt($account->code)]
                )) }}" 
                target="_blank">
                {{ $account->display_code }}
              </a>
            </td>
            <!-- Account name -->
            <td title="{{ $account->label_name }}">{{ \Illuminate\Support\Str::limit($account->label_name, 50) }}</td>
            <!-- Beginning GL Balance -->
            <td class="text-end">{{ moneyFormat(value:$account->beginning_balance, isDecimal:true) }}</td>
            <!-- Debit -->
            <td class="text-end">{{ moneyFormat(value: $account->debit_sum, isDecimal:true) }}</td>
            <!-- Credit -->
            <td class="text-end">{{ moneyFormat(value: $account->credit_sum, isDecimal:true) }}</td>
            <!-- Endgin GL Balance -->
            <td class="text-end">{{ moneyFormat(value: $account->ending_balance, isDecimal:true) }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="10">
              @include('_partials.empty-state')
            </td>
          </tr>
        @endforelse
        
      </tbody>

      <tfoot id="ar-detailed" class="ar-totals-footer text-end fw-bold">
        <tr>
          <td colspan="3" class="text-end">Total</td>
          <!-- Beginning GL Balance -->
          <td class="ar-total"></td>
          <!-- Debit -->
          <td class="ar-total">
            {{ moneyFormat(value: $total_debit, isDecimal:true) }}
          </td>
          <!-- Credit -->
          <td class="ar-total">
            {{ moneyFormat(value: $total_credit, isDecimal:true) }}
          </td>
          <!-- Ending GL Balance -->
          <td class="ar-total"></td>
        </tr>
      </tfoot>
    </table>
    <div class="mt-3 px-2">
      {!! $chart_accounts->appends(request()->input())->render() !!}
    </div>
  </div>
</div>

