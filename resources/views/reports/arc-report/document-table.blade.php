<style>
  /* Basic style for the document */
  body {
      font-family: Arial, sans-serif;
  }

  .card {
      border: 1px solid #ddd;
      margin-bottom: 20px;
  }

  .table {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed;
  }

  .table th, .table td {
      /* border: 1px solid #ddd; */
      padding: 0.5rem;
      /* text-align: left; */
  }

  .table th {
      /* background-color: #f4f4f4; */
  }

  .text-center {
      text-align: center;
  }

  .text-end {
      text-align: right;
  }

  .ar-total-amt {
      font-weight: bold;
  }

  .fs-6 {
      font-size: 12px;
  }

  .pe-4 {
      padding-right: 4px;
  }

  .dtheader {
    max-width: 100px;
    /* overflow: hidden; */
    word-wrap: break-word; 
    white-space: normal;
  }
  

  .ar-total {
    text-align: right;
  }
</style>

<div class="card mb-3" id="form-printable">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable" style="font-size: 15px;">
      <thead>
        <tr>
          <th class="dtheader">ProjectID</th>
          <th class="dtheader">Name</th>
          <th class="dtheader">Customer</th>
          <th class="dtheader">Contract ID</th>
          <th class="dtheader">Contract Tax Type</th>
          <th class="dtheader">Contract Date</th>
          <th class="dtheader text-end">Unit Price ex.VAT</th>
          <th class="dtheader text-end">Unit Price VAT</th>
          <th class="dtheader text-end">Contract Price</th>
          <th class="dtheader text-end">Invoice Ex. of VAT</th>
          <th class="dtheader text-end">Invoice VAT</th>
          <th class="dtheader text-end">Invoice Amount</th>
          <th class="dtheader text-end">Collection</th>
          <th class="dtheader text-end">CWT On-hand(2307)</th>
          <th class="dtheader text-end">Amount Collected</th>
          <th class="dtheader text-end">CWT Receivable(2307)</th>
          <th class="dtheader text-end">AR per Invoice <br />(billed, not yet collected)</th>
          <th class="dtheader text-end">Unbilled Amount Per Contract  <br />(for billing, not yet collected)</th>
          <th class="dtheader text-wrap">Expected Date of Collection</th>
          <th class="dtheader text-end">Percentage of  <br /> Completion</th>
          <th class="dtheader">Remarks</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse($projects as $project)
        <tr>
          <td style="max-width: 100px;" class="text-primary">
              {{ $project?->code }}
          </td>
          <td class="text-start">{{ strtoupper($project?->name) }}</td>
          <td class="text-start">{{ strtoupper($project?->customer?->entry) }}</td>
          <td style="max-width: 100px;" class="text-start">{{ $project?->customer?->code }}</td>
          {{-- <td>{{ strtoupper($project?->tax_type ?? 'No info') }}</td> --}}
          <td>
            @switch($project?->tax_type)
              @case('vatz')
                VAT Zero Rated
                @break
              @case('vatx')
                VAT Exempt
                @break
              @case('vat')
                VAT Sales
                @break
              @case('non-vat')
                Non VAT
                @break
              @default
                No Info
            @endswitch
          </td>
          <td>
            {{ $project?->contract_date? date('M d, Y', strtotime($project?->contract_date)):'-' }}
          </td>
          <td class="text-end">{{ numReport($project?->exvat) }}</td>
          <td class="text-end">{{ numReport($project?->vat) }}</td>
          <td class="text-end">{{ numReport($project?->amount) }}</td> <!-- Denominator -->
          <td class="text-end">{{ numReport($project?->invoices?->sum('subtotal_sales')) }}</td>
          <td class="text-end">{{ numReport($project?->invoices?->sum('vat')) }}</td>
          <td class="text-end">{{ numReport($project?->invoices?->sum('total')) }}</td> <!-- target -->
          <td class="text-end">
            {{ numReport($projectCollection[$project->id]) }}
          </td>
          <td class="text-end">
            {{ numReport($projectCwt[$project->id]) }}
          </td>
          <td class="text-end">
            {{ numReport($projectCollected[$project->id]) }}
          </td>
          <td class="text-end">{{ numReport($projectTcr[$project->id]) }}</td>
          <td class="text-end">
            {{ numReport(floatval($project?->invoices?->sum('total')) - (floatval($project?->invoices?->sum('ptd') + $projectCwt[$project->id]))) }}
          </td>
          <td class="text-end">
            {{ numReport($project->amount - $project?->invoices?->sum('total')) }}
          </td>
          <td>
            {{ $project->arc ? date('M j, Y', strtotime($project->arc?->expected_date)) : '' }}
          </td>
          <td class="text-end">{{ numReport($projectPercent[$project->id]) }}%</td>
          <td>{{ $project->arc?->remarks }}</td>
        </tr>
        @empty
        <tr>
          <td colspan="15" class="text-center">
            @include('_partials.empty-state')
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
      <tfoot class="ar-totals-footer text-end">
        <tr>
          <td colspan="6" class="subheader fs-5 text-end"><span class="pe-4">T o t a l </span></td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ format2Dec($projectQuery->sum('exvat')) }}</div>
          </td>
          <td class="ar-total"><div class="ar-total-amt">{{ format2Dec($projectQuery->sum('vat')) }}</div></td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ format2Dec($projectQuery->sum('amount')) }}</div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">
              {{ format2Dec($projectQuery->flatMap(function ($project) { return $project?->invoices->pluck('subtotal_sales'); })->sum()) }}
            </div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">
              {{ format2Dec($projectQuery->flatMap(function ($project) { return $project?->invoices->pluck('vat'); })->sum()) }}
            </div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">
              {{ format2Dec($totalSum) }}
            </div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ format2Dec(array_sum($projectCollection)) }}</div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ format2Dec(array_sum($projectCwt)) }}</div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ format2Dec(array_sum($projectCollected)) }}</div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">
              {{ format2Dec(array_sum($projectTcr)) }}
            </div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">
              {{ format2Dec($totalBilled) }}
            </div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">
              {{ format2Dec($totalUnbilled) }}
            </div>
          </td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
      </tfoot>
    </table>
  </div>
  {{-- <div class="px-3">{!! $invoices->render() !!}</div> --}}
</div>