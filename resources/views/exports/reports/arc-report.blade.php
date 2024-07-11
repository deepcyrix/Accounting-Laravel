{{-- @php
  $symbol = getCurrencySymbol();
@endphp --}}
<table>
  <thead>
    <tr>
      <th>ProjectID</th>
      <th>Name</th>
      <th>Customer</th>
      <th>Contract ID</th>
      <th>Contract Tax Type</th>
      <th>Contract Date</th>
      <th>Unit Price ex.VAT</th>
      <th>Unit Price VAT</th>
      <th>Contract Price</th>
      <th>Invoice Ex. of VAT</th>
      <th>Invoice VAT</th>
      <th>Invoice Amount</th>
      <th>Collection</th>
      <th>CWT On-hand(2307)</th>
      <th>Amount Collected</th>
      <th>CWT Receivable(2307)</th>
      <th>AR per Invoice <br />(billed, not yet collected)</th>
      <th>Unbilled Amount Per Contract  <br />(for billing, not yet collected)</th>
      <th>Expected Date of Collection</th>
      <th>Percentage of  <br /> Completion</th>
      <th>Remarks</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    @forelse($projects as $project)
    <tr>
      <td>
        <a>
          {{ $project?->code }}
        </a>
      </td>
      <td>{{ strtoupper($project?->name) }}</td>
      <td>{{ strtoupper($project?->customer?->entry) }}</td>
      <td>{{ $project?->customer?->code }}</td>
      <td>{{ strtoupper($project?->tax_type ?? 'No info') }}</td>
      <td>
        {{ $project?->contract_date? date('M d, Y', strtotime($project?->contract_date)):'-' }}
      </td>
      <td>{{ numReport($project?->exvat) }}</td>
      <td>{{ numReport($project?->vat) }}</td>
      <td>{{ numReport($project?->amount) }}</td>
      <td>{{ numReport($project?->invoices?->sum('subtotal_sales')) }}</td>
      <td>{{ numReport($project?->invoices?->sum('vat')) }}</td>
      <td>{{ numReport($project?->invoices?->sum('total')) }}</td>
      <td>
        {{ numReport($projectCollection[$project->id]) }}
      </td>
      <td>
        {{ numReport($projectCwt[$project->id]) }}
      </td>
      <td>
        {{ numReport($projectCollected[$project->id]) }}
      </td>
      <td>{{ numReport($projectTcr[$project->id]) }}</td>
      <td>
        {{ numReport(floatval($project?->invoices?->sum('total')) - (floatval($project?->invoices?->sum('ptd') + $projectCwt[$project->id]))) }}
      </td>
      <td>
        {{ numReport($project->amount - $project?->invoices?->sum('total')) }}
      </td>
      <td>
        {{ $project->arc ? date('M j, Y', strtotime($project->arc?->expected_date)) : '' }}
      </td>
      <td>{{ numReport($projectPercent[$project->id]) }}%</td>
      <td>{{ $project->arc?->remarks }}</td>
    </tr>
    @empty
    <tr>
      <td>
      </td>
    </tr>
    @endforelse
  </tbody>
  @php
    $totalSum = $projectQuery->flatMap(function ($project) { return $project?->invoices->pluck('total'); })->sum();
    $totalPtd = $projectQuery->flatMap(function ($project) { return $project?->invoices->pluck('ptd'); })->sum();
    $totalUnbilled = floatval($projectQuery->sum('amount')) - floatval($projectQuery->flatMap(function ($project) { return $project->invoices->pluck('total'); })->sum());
    $totalBilled = floatval($totalSum) - (array_sum($projectCollected));
  @endphp
  <tfoot>
    <tr>
      <td colspan="6"><span>T o t a l </span></td>
      <td>
        <div>{{ monefy($projectQuery->sum('exvat')) }}</div>
      </td>
      <td><div>{{ monefy($projectQuery->sum('vat')) }}</div></td>
      <td>
        <div>{{ monefy($projectQuery->sum('amount')) }}</div>
      </td>
      <td>
        <div>
          {{ monefy($projectQuery->flatMap(function ($project) { return $project?->invoices->pluck('subtotal_sales'); })->sum()) }}
        </div>
      </td>
      <td>
        <div>
          {{ monefy($projectQuery->flatMap(function ($project) { return $project?->invoices->pluck('vat'); })->sum()) }}
        </div>
      </td>
      <td>
        <div>
          {{ monefy($totalSum) }}
        </div>
      </td>
      <td>
        <div>{{ monefy(array_sum($projectCollection)) }}</div>
      </td>
      <td>
        <div>{{ monefy(array_sum($projectCwt)) }}</div>
      </td>
      <td>
        <div>{{ monefy(array_sum($projectCollected)) }}</div>
      </td>
      <td>
        <div>
          {{ monefy(array_sum($projectTcr)) }}
        </div>
      </td>
      <td>
        <div>
          {{ monefy($totalBilled) }}
        </div>
      </td>
      <td>
        <div>
          {{ monefy($totalUnbilled) }}
        </div>
      </td>
      <td></td>
      <td></td>
    </tr>
  </tfoot>
</table>
