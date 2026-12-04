<table class="table table-hover table-bordered">
  <thead>
    <tr class="table-light">
      <th class="dtheader text-center">Code</th>
      <th class="dtheader text-center">Account Title</th>
      <th class="dtheader text-end">Debit</th>
      <th class="dtheader text-end">Credit</th>
      <th class="dtheader text-end">Running Balance</th>
    </tr>
  </thead>
  <tbody>
    @if (isset($ledgerEntries) && $ledgerEntries->count() > 0)
      @foreach ($ledgerEntries as $entry)
        <tr>
          <td class="text-center fw-bold">
            <a href="{{ route('portal.chart-accounts.show', [
                  'chart_account' => encrypt($entry->code),
                  'period_range' => request()->get('period_range'),
                ]) }}"
                class="text-decoration-none"
                >
              {{ $entry->display_code }}
            </a>
          </td>
          <td class="text-start" title="{{ $entry->account_name }}">{{ \Illuminate\Support\Str::limit($entry->account_name, 50) }}</td>
          <td class="text-end">
            @if ($entry->debit)
              {{ number_format($entry->debit, 2) }}
            @else
              -
            @endif
          </td>
          <td class="text-end">
            @if ($entry->credit)
              {{ number_format($entry->credit, 2) }}
            @else
              -
            @endif
          </td>
          <td class="text-end fw-bold">
            <span>
              {{ moneyFormat(value: ($entry->debit ?? 0) - ($entry->credit ?? 0), isDecimal:true) }}
            </span>
          </td>
        </tr>
      @endforeach
      <tr class="table-light fw-bold">
        <td colspan="2" class="text-end">TOTALS</td>
        <td class="text-end">
          {{ number_format($totalDebit, 2) }}
        </td>
        <td class="text-end">
          {{ number_format($totalCredit, 2) }}
        </td>
        <td class="text-end text-primary">
          {{ moneyFormat(value: $totalDebit - $totalCredit, isDecimal:true) }}
        </td>
      </tr>
    @else
      <tr>
        <td colspan="5" class="text-center text-muted py-4">
          No general ledger entries found.
        </td>
      </tr>
    @endif
  </tbody>
</table>

<div class="mt-3 px-2">
  {!! $ledgerEntries->appends(request()->input())->render() !!}
</div>
