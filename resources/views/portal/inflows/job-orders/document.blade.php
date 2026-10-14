@push('styles')
  <style>
    .table-responsive {
        overflow-x: hidden !important;
    }
    #doc-items-list {
        width: 100%;
        table-layout: fixed;
    }

    #doc-items-list th,
    #doc-items-list td {
        vertical-align: top;
        padding: 6px 8px;
    }

    #doc-items-list th:nth-child(1),
    #doc-items-list td:nth-child(1) {
        width: 18%;
    }

    #doc-items-list th:nth-child(2),
    #doc-items-list td:nth-child(2) {
        width: 40%;
        white-space: normal;
        word-break: break-word;
        overflow-wrap: break-word;
    }

    #doc-items-list th:nth-child(3),
    #doc-items-list td:nth-child(3) {
        width: 12%;
    }

    #doc-items-list th:nth-child(4),
    #doc-items-list td:nth-child(4) {
        width: 15%;
    }

    #doc-items-list td:nth-child(5) {
        width: 15%;
    }

    #doc-header > .d-flex {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    #doc-header > .d-flex > div:first-child {
        width: 55%;
    }

    #doc-header > .d-flex > div:last-child {
        width: 40%;
        margin-left: 5%;
    }

  </style>
@endpush

<div id="salesorder-doc" class="doc-preview card border-0 mb-3">
  <div id="form-printable" class="card-body">
    @include('_partials.displays.org-info', ['organization' => $organization, 'order' => $order])
    <section id="doc-header">
      <div class="d-flex justify-content-between">
        @include('_partials.displays.customer-info', ['customer' => $order->customer, 'document' => $order])
        <div class="invoice-info px-4" style="margin-top:-6px;">
          <span class="fw-bold form-title">JOB ORDER</span>
          @unless (($viewType ?? null) === 'pdf' && $order->shouldHideDocumentId())
          <div class="mb-2">
            <span class="me-1">ID:</span>
            <span id="form-control-no"><strong>{{ $order->code }}</strong></span>
          </div>
          @endunless
          <div class="mb-2">
            <span class="me-1">Date Issued:</span>
            <span class="fw-semibold">{{ date('M d, Y', strtotime($order->date)) }}</span>
          </div>

          @if($order->code_optional)
          <div class="mb-2">
            <span class="me-1">Reference Code:</span>
            <span class="fw-semibold">{{ $order->code_optional }}</span>
          </div>
          @endif

          <div class="mb-2">
            <span class="me-1">Project:</span>
            <span class="fw-semibold">
              @if ($order->project)
                <a href="{{ route('portal.projects.show', encrypt($order->project->code)) }}"
                target="_blank"
                >
                  <i class="ti ti-external-link"></i>
                  {{ $order->project?->name }}
                </a>
              @endif
            </span>
          </div>
          <div class="mb-2">
            <span class="me-1">Status:</span>
            <span class="fw-semibold">{{ $order->currentStatus()->name }}</span>
        </div>
        </div>
      </div>
    </section>

    @if($order->salesOrderItems()->count() > 0)
    <section id="doc-items" class="pt-4">
      <div class="table-responsive px-2">
        <table id="doc-items-list" class="table border-top">
          <thead>
                <tr>
                  <th>Item</th>
                  <th>Description</th>
              <th class="text-center">Qty</th>
              <th class="text-center">Unit Price</th>
              <th class="text-center">Amount</th>
                </tr>
              </thead>
              <tbody>
                @foreach($order->salesOrderItems as $soi)
              @if($soi->itemBreakdowns()->count() > 0)
                <tr>
                <td class="fw-bold">{{ $soi->item }}</td>
                <td>
                  <div class="main-item fw-bold">{{ $soi->description }}</div>
                  @foreach($soi->itemBreakdowns as $sb)
                  <div class="sub-item">{{ $sb->description }}</div>
                  @endforeach
                </td>
                <td class="text-center">
                  <div class="main-item">{{ $soi->qty }} {{ $soi->unit_type }}</div>
                  @foreach($soi->itemBreakdowns as $sb)
                  <div class="sub-item">{{ $sb->qty }}</div>
                  @endforeach
                </td>
                <td class="text-center">{{ monefy($soi->unit_cost, getCurrencySymbol()) }}</td>
                <td class="text-end">{{ monefy($soi->amount, getCurrencySymbol()) }}</td>
              </tr>
              @else
                <tr>
                  <td class="fw-bold">{{ $soi->item }}</td>
                  <td>{{ $soi->description ?? '-' }}</td>
                  <td class="text-center">{{ $soi->qty }} {{ $soi->unit_type }}</td>
                  <td class="text-center">{{ monefy($soi->unit_cost, getCurrencySymbol()) }}</td>
                  <td class="text-end">{{ monefy($soi->amount, getCurrencySymbol()) }}</td>
                </tr>
              @endif
                @endforeach
              </tbody>
            </table>
        </div>
    </section>
    @endif

    <section id="payment-info">
      <div class="d-flex justify-content-between">
        {{-- <div id="doc-notes" class="mt-5 ps-3 pe-4">
          <p>
            // Insert notes here is applicable
          </p>
        </div> --}}
        <div id="total-breakdown" class="ms-auto pt-4 px-2">
          <table id="breakdowns" class="ms-auto text-end ps-5 mb-5">
            <tbody>
              <tr id="total-1">
                <td>Total Amount:</td>
                <td>{{ monefy($order->amount, getCurrencySymbol()) }}</span></td>
              </tr>
            </tbody>
          </table>
      </div>
    </div>
    </section>
    <div class="row d-flex justify-content-center text-center">
      @include('_partials.signatories.show-page', ['entry' => $order])
    </div>
  </div>
</div>
