<div class="card">
  <div class="table-responsive">
    <table class="table table-vcenter card-table table-hover align-middle text-nowrap">
      <thead>
        <tr>
          <th class="dtheader">Posting Date</th>
          <th class="dtheader">JEID</th>
          <th class="dtheader">Source Document</th>
          <th class="dtheader">Project</th>
          <th class="dtheader">Description</th>
          <th class="dtheader">Debit Amount</th>
          <th class="dtheader">Credit Amount</th>
          <th class="dtheader">Status</th>
          <th class="dtheader">Government Number</th>
          <th class="dtheader">TIN</th>
          <th class="dtheader">Address</th>
          <th class="dtheader">Remarks</th>
          <th class="dtheader">VAT Sales</th>
          <th class="dtheader">VAT Zero-Rated</th>
          <th class="dtheader">VAT Exempt</th>
          <th class="dtheader">Non-VAT</th>
          <th class="dtheader">VAT</th>
          <th class="dtheader">Total Sales</th>
        </tr>
      </thead>
      <tbody>
        @forelse($journals as $journal)
        <tr>
          <!-- Posting Date -->
          <td>
            <span>{{ $journal->journal_date->format('F d, Y') }}</span>
          </td>
          <!-- JEID -->
          <td>
            <a href="{{ $journal->route_jeid_link }}" target="_blank">
              {{ $journal->code }}
            </a>
          </td>
          <!-- Source Document -->
          <td>
            @if ($journal->journable)
              <a href="{{ $journal->journable->route_link }}" target="_blank">
                {{ $journal->journable->code ?? 'N/A' }}
              </a>
            @else
              <span class="text-muted">-</span>
            @endif
          </td>
          <!-- Project -->
          <td>{{ $journal->project?->name }}</td>
          <!-- Description -->
          <td class="text-wrap" style="min-width: 250px; max-width: 300px;">
            <span>{!! nl2br($journal->description) !!}</span>
          </td>
          <!-- Debit Amount -->
          <td class="text-center">
            <span class="font-semibold">{{ number_format($journal->debit_amount, 2) }}</span>
          </td>
          <!-- Credit Amount -->
          <td class="text-center">
            <span class="font-semibold">{{ number_format($journal->credit_amount, 2) }}</span>
          </td>
          <!-- Status -->
          <td>
            @switch($journal->latestStatus->name)
              @case('Draft')
                <span class="badge badge-outline text-muted text-capitalize fw-normal fs-6">Draft</span>
                @break
              @case('For Review')
                <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">For Review</span>
                @break
              @case('For Posting')
                <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">For Posting</span>
                @break
              @case('Posted')
                <span class="badge badge-outline text-green text-capitalize fw-normal fs-6">Posted</span>
                @break
              @break
              @default
                <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
            @endswitch
          </td>
          @php
            $invoice = $journal->journable instanceof \App\Models\Inflows\Invoice
              ? $journal->journable
              : null;
            $nonVatSales = $invoice?->invoiceItems
              ->where('vat_type', 'NVS')
              ->sum('subtotal') ?? 0;
          @endphp
          <!-- Government Number -->
          <td>{{ $journal->government_number ?? '-' }}</td>
          <!-- TIN -->
          <td>{{ $invoice?->customer?->tin ?? '-' }}</td>
          <!-- Address -->
          <td>{{ $journal->journable?->customer?->addresses?->firstWhere('type', 'primary')?->entry_display ?? '-' }}</td>
          <!-- Remarks -->
          <td>{{ $journal->remarks ?? $invoice?->remarks ?? $invoice?->public_notes ?? '-' }}</td>
          <!-- VAT Sales -->
          <td class="text-end">{{ (float) ($invoice?->vatable ?? 0) == 0 ? '' : number_format((float) ($invoice?->vatable ?? 0), 2) }}</td>
          <!-- VAT Zero-Rated -->
          <td class="text-end">{{ (float) ($invoice?->vatz ?? 0) == 0 ? '' : number_format((float) ($invoice?->vatz ?? 0), 2) }}</td>
          <!-- VAT Exempt -->
          <td class="text-end">{{ (float) ($invoice?->vatx ?? 0) == 0 ? '' : number_format((float) ($invoice?->vatx ?? 0), 2) }}</td>
          <!-- Non-VAT -->
          <td class="text-end">{{ (float) $nonVatSales == 0 ? '' : number_format((float) $nonVatSales, 2) }}</td>
          <!-- VAT -->
          <td class="text-end">{{ number_format((float) ($invoice?->vat ?? 0), 2) }}</td>
          <!-- Total Sales -->
          <td class="text-end">{{ number_format((float) (($invoice?->vatable ?? 0) + ($invoice?->vatz ?? 0) + ($invoice?->vatx ?? 0) + $nonVatSales + ($invoice?->vat ?? 0)), 2) }}</td>
        </tr>
        @empty
        <tr>
          <td colspan="18" class="text-center text-muted py-4">
            <i class="ti ti-inbox icon me-2"></i> No journal entries found.
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>

    <div class="mt-3 px-2">
      {!! $journals->appends(request()->input())->render() !!}
    </div>

  </div>
</div>
