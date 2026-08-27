{{-- AI-CONTEXT-NOTE:{"R":"Blade view for the Budget Allocation bank recon Excel export with a Branch Code column.","A":[{"!!!":"App\\Exports\\Outflows\\BudgetAllocationReconExport","CRITICAL":"Excel export renders from this view"}],"AB":[{"?":"BudgetAllocation model","organizationBranch relation supplies branch_code"}],"E":[{"?":"Verify Branch Code appears after Reference Code in exported xlsx"}]} --}}
<table>
  <thead>
    <tr>
        <th>BAID</th>
        <th>Reference Code</th>
        <th>Branch Code</th>
        <th>Bank Recon ID</th>
        <th>Bank Transaction Code</th>
        <th>Total Allocated Amount</th>
        <th>Amount Allocated to the Entry</th>
        <th>Outstanding Amount</th>
        {{-- <th>Bank Recon ID</th> --}}
        {{-- <th>Allocated Amount</th> --}}
    </tr>
  </thead>
  <tbody>
    @foreach($rows as $entry)
      @php
        $relatedBankRecons = $entry->bankTransactions;
      @endphp
      @foreach ($relatedBankRecons as $recon)
        <tr>
          {{-- BAID --}}
          <td>
            {{ $entry->code ?? null }}
          </td>
          {{-- Reference Code --}}
          <td>
            {{ $entry->code_optional ?? '-' }}
          </td>
          {{-- Branch Code --}}
          <td>
            {{ $entry->organizationBranch?->branch_code ?? '-' }}
          </td>
          {{-- Bank Recon ID --}}
          <td>
            {{ $recon->bankRecon?->code ?? null }}
          </td>
          {{-- Bank Transaction Code --}}
          <td>
            {{ $recon->code }}
          </td>
          {{-- Total Allocated Amount --}}
          <td>
            @php 
              $sumAllocatedAmount = $entry->bankTransactions->sum(function ($value){
                return $value->pivot->allocated_amount;
              }) 
            @endphp
            {{ $sumAllocatedAmount ?? null }}
          </td>
          {{-- Amount Allocated to the Entry --}}
          <td>
            {{ $recon->pivot->allocated_amount }}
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
    @if ($startDate && $endDate)
      <tr>
        <td>
          <strong>Period</strong>
        </td>
        <td>{{ date('M-d-Y', strtotime($startDate)) ?? '' }}</td>
        <td>{{ date('M-d-Y', strtotime($endDate)) ?? '' }}</td>
      </tr>
    @endif
  </tbody>
</table>