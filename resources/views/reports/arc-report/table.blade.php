@php
  $symbol = getCurrencySymbol();
@endphp
<style>
  .table-scroll {
    position: relative;
    width: 100%;
    max-height: 88vh; /* Set max height for scrollability */
    overflow: auto;
  }

  .table-scroll table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    table-layout: fixed; /* Ensures column alignment */
  }

  thead {
    position: sticky;
    top: 0;
    z-index: 11;
    background-color: white;
    box-shadow: 0px 2px 5px rgba(17, 17, 26, 0.1);
  }

  /* thead th {
    background: white; 
    position: sticky;
    top: 0;
    z-index: 12;
    padding: 10px;
    border-bottom: 2px solid #ccd6e6;
  } */

  tbody th,
  tbody td {
    padding: 8px;
    white-space: nowrap;
  }
  thead th:nth-child(2),
  thead td:nth-child(2),
  tbody th:nth-child(2),
  tbody td:nth-child(2) {
    position: -webkit-sticky;
    position: sticky;
    left: 0;
    z-index: 10;
    border-right: 0px solid #ccd6e6;
    /* color: #2487c8 !important; */
    font-weight: normal;
    background-color: white !important;
    box-shadow: rgba(17, 17, 26, 0.1) 1px 0px 5px;
    padding-right: 2em;
  }
  @media only screen and (max-width: 600px) {
    thead th:nth-child(2),
    thead td:nth-child(2),
    tbody th:nth-child(2),
    tbody td:nth-child(2) {
      position: relative !important; /* Reset to default */
      left: auto !important;
      box-shadow: none !important;
    }
  }

</style>
<div class="card mb-3">
  <div class="table-scroll">
    <table class="table card-table table-responsive table-vcenter text-nowrap w-auto">
      <thead>
        <tr>
          <th class="dtheader">@sortablelink('code','ProjectID')</th>
          <th class="dtheader">@sortablelink('name','Name')</th>
          <th class="dtheader">
            <x-sortable-custom column="getEntry" label="Customer" direction="{{ request()->get('direction') }}"></x-sortable-custom>
          </th>
          <th class="dtheader">@sortablelink('customer_id','Customer ID')</th>
          <th class="dtheader">
            @sortablelink('tax_type', 'Contract Tax Type')
          </th>
          <th class="dtheader">
            @sortablelink('contract_date', 'Contract Date')
          </th>
          <th class="dtheader text-end">
            @sortablelink('exvat', 'Unit Price ex.VAT')
          </th>
          <th class="dtheader text-end">
            @sortablelink('vat', 'Unit Price VAT')
          </th>
          <th class="dtheader text-end">
            @sortablelink('amount', 'Contract Price')
          </th>
          <th class="dtheader text-end">
            <x-sortable-custom column="getInvoiceExOfVat" label="Invoice Ex. of VAT" direction="{{ request()->get('direction') }}"></x-sortable-custom>
          </th>
          <th class="dtheader text-end">
            <x-sortable-custom column="getInvoiceVat" label="Invoice VAT" direction="{{ request()->get('direction') }}"></x-sortable-custom>
          </th>
          <th class="dtheader text-end">
            <x-sortable-custom column="getInvoiceAmount" label="Invoice Amount" direction="{{ request()->get('direction') }}"></x-sortable-custom>
          </th>
          <th class="dtheader text-end">
            <x-sortable-custom column="getCollection" label="Collection" direction="{{ request()->get('direction') }}"></x-sortable-custom>
          </th>
          <th class="dtheader text-end">
            <x-sortable-custom column="getCwtOnHand" label="CWT On-hand(2307)" direction="{{ request()->get('direction') }}"></x-sortable-custom>
          </th>
          <th class="dtheader text-end">
            <x-sortable-custom column="getAmountCollected" label="Amount Collected" direction="{{ request()->get('direction') }}"></x-sortable-custom>
          </th>
          <th class="dtheader text-end">
            <x-sortable-custom column="getCwtReceivable" label="CWT Receivable(2307)" direction="{{ request()->get('direction') }}"></x-sortable-custom>
          </th>
          <th class="dtheader text-end">
            <x-sortable-custom column="getArPerInvoice" label="AR per Invoice <br />(billed, not yet collected)" direction="{{ request()->get('direction') }}"></x-sortable-custom>
          </th>
          <th class="dtheader text-end">
            <x-sortable-custom column="getUnbilledAmount" label="Unbilled Amount Per Contract  <br />(for billing, not yet collected)" direction="{{ request()->get('direction') }}"></x-sortable-custom>
          </th>
          <th class="dtheader text-wrap">Expected Date of Collection</th>
          <th class="dtheader text-end">Percentage of  <br /> Completion</th>
          <th class="dtheader">Remarks</th>
          <th class="dtheader">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($projects as $project)
        <tr>
          <!-- PROJECTID -->
          <td class="text-primary">
            <a class="show-record" href="{{ route('portal.projects.show', encrypt($project?->code)) }}">
              {{ $project?->code }}
            </a>
          </td>
          <!-- Project Name -->
          <td class="text-start">{{ strtoupper($project?->name) }}</td>
          <!-- Customer -->
          <td class="text-start">{{ strtoupper($project?->customer?->entry) }}</td>
          <!-- Customer Code -->
          <td class="text-start">{{ $project?->customer?->code }}</td>
          {{-- <td>{{ strtoupper($project?->tax_type ?? 'No info') }}</td> --}}
          <!-- Contract VAT type -->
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
          <!-- Contract Date -->
          <td>
            {{ $project?->contract_date? date('M d, Y', strtotime($project?->contract_date)):'-' }}
          </td>
          <!-- Unit Price Ex. of VAT -->
          <td class="text-end">{{ numReport($project?->exvat) }}</td>
          <!-- UNit Price VAT -->
          <td class="text-end">{{ numReport($project?->vat) }}</td>
          <!-- Contract Price -->
          <td class="text-end">{{ numReport($project?->amount) }}</td> <!-- Denominator -->
          <!-- Invoice Ex. of VAT -->
          <td class="text-end">{{ numReport($project?->invoices?->sum('subtotal_sales')) }}</td>
          <!-- Invoice VAT -->
          <td class="text-end">{{ numReport($project?->invoices?->sum('vat')) }}</td>
          <!-- Invoice Amount -->
          <td class="text-end">{{ numReport($project?->invoices?->sum('total')) }}</td> <!-- target -->
          <!-- Collection -->
          <td class="text-end">
            {{ numReport($projectCollection[$project->id]) }}
          </td>
          <!-- CWT On-hand -->
          <td class="text-end">
            {{ numReport($projectCwt[$project->id]) }}
          </td>
          <!-- Amount Collected -->
          <td class="text-end">
            {{ numReport($projectCollected[$project->id]) }}
          </td>
          <!-- CWT Receivable -->
          <td class="text-end">{{ numReport($projectTcr[$project->id]) }}</td>
          <!-- AR Per Invoice -->
          <td class="text-end">
            @php
              $totalCollected = 0;
              $cwt = 0;
              if ($projectCwt[$project->id] > 0 ){
                $cwt = $projectCwt[$project->id];
              }
              foreach($project->invoices as $invoice){
                $totalCollected += floatval($invoice->histories->where('date','<=', $reportDate)->sum('pivot.amount'));
                
              }
            @endphp
            {{-- {{ numReport(floatval($project?->invoices?->sum('total')) - (floatval($project?->invoices?->sum('ptd') + $projectCwt[$project->id]))) }} --}}
            {{ numReport(floatval($project?->invoices?->sum('total')) - ($totalCollected + $cwt)) }}
          </td>
          <!-- Unbilled Amount Per Contract -->
          <td class="text-end">
            {{ numReport($project->amount - $project?->invoices?->sum('total')) }}
          </td>
          <!-- Expected Date of Collection -->
          <td>
            {{ $project->arc ? date('M j, Y', strtotime($project->arc?->expected_date)) : '' }}
          </td>
          <!-- Percentage -->
          <td class="text-end">{{ numReport($projectPercent[$project->id]) }}%</td>
          <!-- Remarks -->
          <td>{{ $project->arc?->remarks }}</td>
          <!-- Actions -->
          <td class="w-1 p-0 text-center">
            <span class="text-nowrap">
              <a class="me-1 update-record text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#modal-edit-arc" role="button"
              data-url="{{ route('portal.arcs.store', $project->id) }}"
              data-expected_date="{{ $project->arc?->expected_date }}"
              data-remarks="{{ $project->arc?->remarks }}"
              >
                <i class="ti ti-edit"></i>
              </a>
            </span>
          </td>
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
      <tfoot id="ar-detailed" class="ar-totals-footer text-end">
        <tr>
          <td colspan="6" class="subheader fs-5 text-end"><span class="pe-4">T o t a l </span></td>
          <!-- Unit Price Ex. of VAT -->
          <td class="ar-total">
            <div class="ar-total-amt">{{ monefy($projectQuery->sum('exvat'), $symbol) }}</div>
          </td>
          <!-- Unit Price VAT -->
          <td class="ar-total"><div class="ar-total-amt">{{ monefy($projectQuery->sum('vat'), $symbol) }}</div></td>
          <!-- Contract Price -->
          <td class="ar-total">
            <div class="ar-total-amt">{{ monefy($projectQuery->sum('amount'), $symbol) }}</div>
          </td>
          <!-- Invoice Ex of VAT -->
          <td class="ar-total">
            <div class="ar-total-amt">
              {{ monefy($projectQuery->flatMap(function ($project) { return $project?->invoices->pluck('subtotal_sales'); })->sum(), $symbol) }}
            </div>
          </td>
          <!-- Invoice VAT -->
          <td class="ar-total">
            <div class="ar-total-amt">
              {{ monefy($projectQuery->flatMap(function ($project) { return $project?->invoices->pluck('vat'); })->sum(), $symbol) }}
            </div>
          </td>
          <!-- Invoice Amount -->
          <td class="ar-total">
            <div class="ar-total-amt">
              {{ monefy($totalSum, $symbol) }}
            </div>
          </td>
          <!-- Collection -->
          <td class="ar-total">
            <div class="ar-total-amt">{{ monefy(array_sum($projectCollection), $symbol) }}</div>
          </td>
          <!-- CWT On Hand -->
          <td class="ar-total">
            <div class="ar-total-amt">{{ monefy(array_sum($projectCwt), $symbol) }}</div>
          </td>
          <!-- Amount Collected -->
          <td class="ar-total">
            <div class="ar-total-amt">{{ monefy(array_sum($projectCollected), $symbol) }}</div>
          </td>
          <!-- CWT Receivable -->
          <td class="ar-total">
            <div class="ar-total-amt">
              {{ monefy(array_sum($projectTcr), $symbol) }}
            </div>
          </td>
          <!-- AR Per Invoice -->
          <td class="ar-total">
            <div class="ar-total-amt">
              {{ monefy($totalBilled, $symbol) }}
            </div>
          </td>
          <!-- Unbilled Invoice Per Contract -->
          <td class="ar-total">
            <div class="ar-total-amt">
              {{ monefy($totalUnbilled, $symbol) }}
            </div>
          </td>
          <td></td>
          <td></td>
        </tr>
      </tfoot>
    </table>
    <div class="px-3">
      {!! $projects->appends(request()->input())->render() !!}
    </div>
    </div>
</div>
