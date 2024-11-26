<table>
  <thead>
    <tr>
        <th>Bank Account</th>
        <th>Bank Recon ID</th>
        <th>Bank Transaction Code</th>
        <th>Allocated Amount</th>
        <th>Entry Code</th>
        <th>Amount Allocated to the Entry</th>
        <th>Outstanding Amount</th>
        {{-- <th>Bank Recon ID</th> --}}
        {{-- <th>Allocated Amount</th> --}}
    </tr>
  </thead>
  <tbody>
    @foreach($rows as $transaction)
      @php
        $relatedEntries = $transaction->allRelatedEntries();
      @endphp
      @foreach ($relatedEntries as $entry)
        <tr>
          {{-- Bank Account --}}
          <td>
            {{ $transaction->bankAccount?->bank_filter ?? null }}
          </td>
          {{-- Bank Recon ID --}}
          <td>
            {{ $transaction->bankRecon?->code ?? null }}
          </td>
          {{-- Bank Transaction Code --}}
          <td>
            {{ $transaction->code }}
          </td>
          {{-- Allocated Amount --}}
          <td>
            @php 
              $sumAllocatedAmount = $entry->bankTransactions->sum(function ($value){
                return $value->pivot->allocated_amount;
              }) 
            @endphp
            {{ $sumAllocatedAmount ?? null }}
          </td>
          {{-- Entry Code --}}
          <td>
            {{ $entry->code }}
          </td>
          {{-- Amount Allocated to the Entry --}}
          <td>
            {{ $entry->pivot->allocated_amount }}
          </td>
          {{-- Outstanding Amount --}}
          <td>
            @php
              $totalAllocatedAmount = $entry->bankTransactions->sum(function ($value){
                  return $value->pivot->allocated_amount;
              });
              $partialAllocatedAmount = $totalAllocatedAmount;
              $outstandingBalance = $entry->getAmount() - $partialAllocatedAmount;
            @endphp
            {{-- {{ $entry->pivot->outstanding_amount }} --}}
            {{ $outstandingBalance }}
          </td>
        </tr>
      @endforeach
    @endforeach
  </tbody>
</table>