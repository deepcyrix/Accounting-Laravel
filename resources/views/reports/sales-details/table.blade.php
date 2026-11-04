<style>
  .table-scroll {
    position: relative;
    width: 100%;
    max-height: 88vh; /* Set max height for scrollability */
    overflow: auto;
  }

  thead {
    position: sticky;
    top: 0;
    z-index: 11;
    background-color: white;
    box-shadow: 0px 2px 5px rgba(17, 17, 26, 0.1);
  }

  .wrap-requestor {
    white-space: normal !important;
    word-break: break-word;
    min-width: 280px;
  }


  thead th:nth-child(1),
  thead td:nth-child(1),
  tbody th:nth-child(1),
  tbody td:nth-child(1) {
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
    thead th:nth-child(1),
    thead td:nth-child(1),
    tbody th:nth-child(1),
    tbody td:nth-child(1) {
      position: relative !important; /* Reset to default */
      left: auto !important;
      box-shadow: none !important;
    }
  }
</style>
<div class="card mb-3" id="form-printable">
  <div class="table-scroll">
    <table class="table card-table table-responsive table-vcenter text-nowrap">
      <thead>
        @php
          $salesDetailColumns = [
            'code' => ['label' => 'INVID', 'class' => ''],
            'status' => ['label' => 'Status', 'class' => 'text-start'],
            'customer' => ['label' => 'Customer', 'class' => ''],
            'project' => ['label' => 'Project', 'class' => ''],
            'inv_date' => ['label' => 'Invoice Date', 'class' => 'text-end'],
            'subtotal' => ['label' => 'Billed Amount', 'class' => 'text-end'],
            'total_non_vat' => ['label' => 'Non VAT', 'class' => 'text-end'],
            'vatx' => ['label' => 'VAT Exempt', 'class' => 'text-end'],
            'vatz' => ['label' => 'VAT Zero Rated', 'class' => 'text-end'],
            'vatable' => ['label' => 'Ex of VAT', 'class' => 'text-end'],
            'vat' => ['label' => 'VAT', 'class' => 'text-end'],
            'subtotal_sales' => ['label' => 'Total Sales', 'class' => 'text-end'],
          ];
        @endphp
        <tr>
          @foreach ($salesDetailColumns as $key => $col)
            <th class="dtheader {{ $col['class'] }}">
              <x-sortable-header :column="$key" :label="$col['label']" :default="'inv_date'" />
            </th>
          @endforeach
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($invoices as $item)
        <tr>
          <!-- INVID -->
          <td class="text-primary">
            <a class="show-record" href="{{ route(userside().".{$item->category}-invoices.show", encrypt($item->code)) }}">{{ $item->code }}</a>
          </td>
          <!-- Status -->
          <td class="text-start">
            @switch($item->userFacingStatus()?->name)
              @case('Draft')
                <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">Draft</span>
                @break
              @case('For Review')
                <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">For Review</span>
                @break
              @case('For Approval')
                <span class="badge badge-outline text-warning text-capitalize fw-normal fs-6">For Approval</span>
                @break
              @case('Approved')
                <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">Approved</span>
                @break
              @case('Sent to client')
                <span class="badge badge-outline text-cyan text-capitalize fw-normal fs-6">Sent to client</span>
                @break
              @case('Partially collected')
                <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">Partially collected</span>
                @if ($item->hasEwtFile())
                  <span class="badge badge-outline text-azure text-capitalize fw-normal fs-6">EWT on file</span>
                @endif
                @break
              @case('Fully collected')
              @if ($item->tax_code_id)
                <span class="badge badge-outline text-warning text-capitalize fw-normal fs-6">Tax certificate receivable</span>
              @else
                <span class="badge badge-outline text-green text-capitalize fw-normal fs-6">Fully collected</span>
              @endif
              @break
              @case('Tax certificate on-hand')
                <span class="badge badge-outline text-azure text-capitalize fw-normal fs-6">Tax cert on-hand</span>
                @break
              @default
                <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
            @endswitch
          </td>
          <!-- Customer -->
          <td class="wrap-requestor">{{ $item->customer ? ucwords($item->customer?->entry) : '-' }}</td>
          <!-- Project -->
          <td class="wrap-requestor">{{ $item->project ? ucwords($item->project?->name) : '' }}</td>
          <!-- Invoice Date -->
          <td class="report-mono-col">{{ date('M d, Y', strtotime($item->inv_date)) }}</td>

          <!-- Billed Amount -->
          <td class="text-end report-mono-col">
            {{ numReport($item->subtotal) }}
          </td>

          <!-- Non VAT -->
          <td class="text-end report-mono-col">
            {{ numReport($item->total_non_vat) }}
          </td>

          <!-- VAT Exempt -->
          <td class="text-end report-mono-col">{{ numReport($item->vatx) }}</td>

          <!-- VAT Zero Rated -->
          <td class="text-end report-mono-col">{{ numReport($item->vatz) }}</td>

          <!-- Ex of VAT -->
          <td class="text-end report-mono-col">{{ numReport($item->vatable) }}</td>

          <!-- Invoice VAT -->
          <td class="text-end report-mono-col">{{ numReport($item->vat) }}</td>

          <!-- Total sales -->
          <td class="text-end report-mono-col">{{ numReport($item->subtotal_sales) }}</td>

        </tr>
        @empty
        <tr>
          <td colspan="13" class="text-center">
            @include('_partials.empty-state')
          </td>
        </tr>
        @endforelse
      </tbody>
      <tfoot id="ar-detailed" class="ar-totals-footer text-end">
        <tr>
          <td colspan="5" class="subheader fs-5 text-end">
            <span class="pe-4">Total</span>
          </td>

          <!-- Billed Amount -->
          <td class="ar-total">
            <div class="ar-total-amt mb-3">{{ numReport($totalSubtotal) }}</div>
          </td>

          <!-- Non VAT -->
          <td class="ar-total">
            <div class="ar-total-amt mb-3">{{ numReport($totalNonVat) }}</div>
          </td>

          <!-- VAT Exempt -->
          <td class="ar-total">
            <div class="ar-total-amt mb-3">{{ numReport($totalVatExempt) }}</div>
          </td>

          <!-- VAT Zero Rated -->
          <td class="ar-total">
            <div class="ar-total-amt mb-3">{{ numReport($totalVatZeroRated) }}</div>
          </td>

          <!-- Ex of VAT -->
          <td class="ar-total">
            <div class="ar-total-amt mb-3">{{ numReport($totalVatSales) }}</div>
          </td>

          <!-- Invoice VAT -->
          <td class="ar-total">
            <div class="ar-total-amt mb-3">{{ numReport($totalVat) }}</div>
          </td>

          <!-- Total Sales -->
          <td class="ar-total">
            <div class="ar-total-amt mb-3">{{ numReport($totalSubtotalSales) }}</div>
          </td>

        </tr>
      </tfoot>
    </table>
  </div>
  <div class="px-3">{!! $invoices->appends(request()->input())->render() !!}</div>
</div>
