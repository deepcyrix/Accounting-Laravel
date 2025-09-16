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
      <td>{{ $project?->exvat }}</td>
      <td>{{ $project?->vat }}</td>
      <td>{{ $project?->amount }}</td>
      <td>{{ $project?->invoices?->sum('subtotal_sales') }}</td>
      <td>{{ $project?->invoices?->sum('vat') }}</td>
      <td>{{ numReport($project?->adjusted_invoice_total) }}</td>
      <td>
        {{ $projectCollection[$project->id] }}
      </td>
      <td>
        {{ $projectCwt[$project->id] }}
      </td>
      <td>
        {{ $projectCollected[$project->id] }}
      </td>
      <td>{{ $projectTcr[$project->id] }}</td>
      <td>
        @php
          $totalCollected = 0;
          $cwt = 0;
          if ($projectCwt[$project->id] > 0 ){
            $cwt = $projectCwt[$project->id];
          }
          $totalCollected = $projectCollection[$project->id];
        @endphp
        {{-- {{ numReport(floatval($project?->invoices?->sum('total')) - (floatval($project?->invoices?->sum('ptd') + $projectCwt[$project->id]))) }} --}}
        {{ floatval($project?->adjusted_invoice_total) - ($totalCollected + $cwt) }}
      </td>
      <td>
        {{ max(0, $project->amount - $project?->invoices?->sum('total')) }}
      </td>
      <td>
        {{ $project->arc ? date('M j, Y', strtotime($project->arc?->expected_date)) : '' }}
      </td>
      <td>{{ $projectPercent[$project->id] }}%</td>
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
    $totalSum = $projectQuery->sum('adjusted_invoice_total');
    $totalPtd = $projectQuery->flatMap(function ($project) { return $project?->invoices->pluck('ptd'); })->sum();
    // $totalUnbilled = floatval($projectQuery->sum('amount')) - floatval($projectQuery->flatMap(function ($project) { return $project->invoices->pluck('total'); })->sum());
    $totalUnbilled = $projectQuery->sum(function ($project) {
      return max(0, $project->amount - $project->invoices->sum('total'));
    });
    $totalBilled = floatval($totalSum) - (array_sum($projectCollected));
  @endphp
  <tfoot>
    <tr>
      <td colspan="6"><span>T o t a l </span></td>
      <td>
        <div>{{ $projectQuery->sum('exvat') }}</div>
      </td>
      <td><div>{{ $projectQuery->sum('vat') }}</div></td>
      <td>
        <div>{{ $projectQuery->sum('amount') }}</div>
      </td>
      <td>
        <div>
          {{ $projectQuery->flatMap(function ($project) { return $project?->invoices->pluck('subtotal_sales'); })->sum() }}
        </div>
      </td>
      <td>
        <div>
          {{ $projectQuery->flatMap(function ($project) { return $project?->invoices->pluck('vat'); })->sum() }}
        </div>
      </td>
      <td>
        <div>
          {{ $totalSum }}
        </div>
      </td>
      <td>
        <div>{{ array_sum($projectCollection) }}</div>
      </td>
      <td>
        <div>{{ array_sum($projectCwt) }}</div>
      </td>
      <td>
        <div>{{ array_sum($projectCollected) }}</div>
      </td>
      <td>
        <div>
          {{ array_sum($projectTcr) }}
        </div>
      </td>
      <td>
        <div>
          {{ $totalBilled }}
        </div>
      </td>
      <td>
        <div>
          {{ max(0,$totalUnbilled) }}
        </div>
      </td>
      <td></td>
      <td></td>
    </tr>
    <tr>
      <td><span>As of Date:</span></td>
      <td>
        {{-- {{ date_format($reportDate, 'M d Y') }} --}}
        {{ Carbon\Carbon::parse($reportDate)->format('M d Y') }}
      </td>
    </tr>
  </tfoot>
</table>
