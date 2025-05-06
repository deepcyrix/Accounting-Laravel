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
          <th class="dtheader">Project Name</th>
          <th class="dtheader text-end">Unit Price ex.VAT</th>
          <th class="dtheader text-end">Unit Price VAT</th>
          <th class="dtheader text-end">Contract Price</th>
          <th class="dtheader text-end">Invoice Amount</th>
          <th class="dtheader text-end">Amount Collected</th>
          <th class="dtheader text-end">AR per Invoice <br />(billed, not yet collected)</th>
          <th class="dtheader text-end">Unbilled Amount Per Contract  <br />(for billing, not yet collected)</th>
          <th class="dtheader text-end">Percentage of  <br /> Completion</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse($projects as $project)
        <tr>
          <td class="text-start">{{ strtoupper($project?->name) }}</td>
          <td class="text-end">{{ numReport($project?->exvat) }}</td>
          <td class="text-end">{{ numReport($project?->vat) }}</td>
          <td class="text-end">{{ numReport($project?->amount) }}</td> <!-- Denominator -->
          {{-- <td class="text-end">{{ numReport($project?->invoices?->sum('total')) }}</td> <!-- target --> --}}
          <td class="text-end">{{ numReport($project?->adjusted_invoice_total) }}</td>
          <td class="text-end">
            {{ numReport($projectCollected[$project->id]) }}
          </td>
          <td class="text-end">
            @php
              $totalCollected = 0;
              $cwt = 0;
              if ($projectCwt[$project->id] > 0 ){
                $cwt = $projectCwt[$project->id];
              }
              $totalCollected = $projectCollection[$project->id];
            @endphp
            {{ numReport(floatval($project?->adjusted_invoice_total) - ($totalCollected + $cwt)) }}
          </td>
          <td class="text-end">
            {{ numReport(max(0,$project->amount - $project?->invoices?->sum('total'))) }}
          </td>
          <td class="text-center" style="text-align: center">{{ numReport($projectPercent[$project->id]) }}%</td>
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
        $totalSum = $projectQuery->sum('adjusted_invoice_total');
        $totalPtd = $projectQuery->flatMap(function ($project) { return $project?->invoices->pluck('ptd'); })->sum();
        $totalUnbilled = floatval($projectQuery->sum('amount')) - floatval($projectQuery->flatMap(function ($project) { return $project->invoices->pluck('total'); })->sum());

        $totalBilled = floatval($totalSum) - (array_sum($projectCollected));
      @endphp
      <tfoot class="ar-totals-footer text-end">
        <tr>
          <td colspan="1" class="subheader fs-5 text-end"><span class="pe-4">T o t a l </span></td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ format2Dec($projectQuery->sum('exvat')) }}</div>
          </td>
          <td class="ar-total"><div class="ar-total-amt">{{ format2Dec($projectQuery->sum('vat')) }}</div></td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ format2Dec($projectQuery->sum('amount')) }}</div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">
              {{ format2Dec($totalSum) }}
            </div>
          </td>
          <td class="ar-total">
            <div class="ar-total-amt">{{ format2Dec(array_sum($projectCollected)) }}</div>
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
        </tr>
      </tfoot>
    </table>
  </div>
  {{-- <div class="px-3">{!! $invoices->render() !!}</div> --}}
</div>