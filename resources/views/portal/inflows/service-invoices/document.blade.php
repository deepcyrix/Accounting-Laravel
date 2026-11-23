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

   <div id="serviceInvoice-doc" class="doc-preview card border-0 mb-3">
        <div id="form-printable" class="card-body">
          @include('_partials.displays.org-info', ['organization' => $organization, 'invoice' => $invoice])
          <section id="doc-header">
            <div class="d-flex justify-content-between">
              @include('_partials.displays.customer-info', ['customer' => $invoice->customer, 'document' => $invoice])
              <div class="invoice-info px-4" style="margin-top:-6px;">
                <span class="fw-bold form-title">SERVICE BILLING</span>
                @unless (($viewType ?? null) === 'pdf' && $invoice->shouldHideDocumentId())
                <div class="mb-2">
                  <span class="me-1">ID:</span>
                  <span id="form-control-no"><strong>{{ $invoice->code }}</strong></span>
                </div>
                @endunless

                @if($invoice->code_optional)
                <div class="mb-2">
                  <span class="me-1">Reference Code:</span>
                  <span class="fw-bold">{{ $invoice->code_optional }}</span>
                </div>
                @endif

                <div class="mb-2">
                  <span class="me-1">Date Issued:</span>
                  <span class="fw-semibold">{{ date('M d, Y', strtotime($invoice->inv_date)) }}</span>
                </div>
                <div class="mb-2">
                  <span class="me-1">Date Due:</span>
                  <span class="fw-semibold">{{ date('M d, Y', strtotime($invoice->due_date)) }}</span>
                </div>

                @if($invoice->project)
                <div class="mb-2">
                  <span class="me-1">Project:</span>
                  <span class="fw-semibold">
                    <a href="{{ route('portal.projects.show', encrypt($invoice->project?->code)) }}"
                    target="_blank"
                    >
                      <i class="ti ti-external-link"></i>
                      {{ $invoice->project?->name }}
                    </a>
                  </span>
                </div>
                @endif

              </div>
            </div>
          </section>

          <section id="" class="pt-4">
            <div class="table-responsive px-2">
              <table id="" class="table border-top">
                <thead>
                  <tr>
                    <th style="background: #fff; color: #206bc4;">Item</th>
                    <th style="background: #fff; color: #206bc4;">Description</th>
                    <th style="background: #fff; color: #206bc4;" class="text-center">Qty</th>
                    <th style="background: #fff; color: #206bc4;" class="text-end">Unit Price</th>
                    @if($invoice->discounts->isNotEmpty())
                      <th style="background: #fff; color: #206bc4;" class="text-end">Discount</th>
                    @endif
                    <th style="background: #fff; color: #206bc4;" class="text-end">Amount</th>
                  </tr>
                </thead>
                <tbody>
                  @php($invoice->loadMissing('invoiceItems.taxCode'))
                  @foreach($invoice->invoiceItems as $invi)
                    <tr>
                      <!-- Item --> 
                      <td>
                        {{ $invi->item }} <br>
                        @switch($invi->vat_type)
                          @case('VATable')
                            <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">VAT Sales</span>
                            @break
                          @case('VAT Exempt')
                            <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">VAT Exempt</span>
                            @break
                          @case('VAT Zero_Rated')
                            <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">VAT Zero Rated</span>
                            @break
                          @case('NVS')
                            {{-- Load-bearing viewType branch: the "Non VAT" badge is browser-only chrome. Do not collapse it. --}}
                            @if (isset($viewType))
                              @if ($viewType !== 'pdf')
                                <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">Non VAT</span>
                              @endif
                            @else
                              <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">Non VAT</span>
                            @endif
                            @break
                          @default
                        @endswitch
                        @if($invi->taxCode)
                          <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">{{ $invi->taxCode->atc_entry }}</span>
                        @endif
                      </td>
                      <!-- Description -->
                      @if($invi->itemBreakdowns()->count() > 0)
                        <td>
                          <div class="main-item fw-bold">{{ $invi->description }}</div>
                          @foreach($invi->itemBreakdowns as $sb)
                          <div class="sub-item">{{ $sb->description }}</div>
                          @endforeach
                        </td>
                      @else
                        <td>{{ $invi->description }}</td>
                      @endif
                      <!-- Quantity -->
                      @if($invi->itemBreakdowns()->count() > 0)
                        <td class="text-center">
                          <div class="main-item">{{ remDec($invi->qty) }}</div>
                          @foreach($invi->itemBreakdowns as $sb)
                          <div class="sub-item">{{ $sb->qty }}</div>
                          @endforeach
                        </td>
                      @else
                        <td class="text-center">{{ remDec($invi->qty) }}</td>
                      @endif
                      <!-- Unit Price -->
                      <td class="text-end">{{ monefy($invi->unit_cost, getCurrencySymbol()) }}</td>
                      <!-- Discount -->
                      @if($invoice->discounts->isNotEmpty())
                        <td class="text-end text-danger">
                          -{{ monefy($invi->discount, getCurrencySymbol()) }}
                        </td>
                      @endif
                      <!-- Amount -->
                      <td class="text-end">{{ monefy($invi->subtotal, getCurrencySymbol()) }}</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </section>

          <section id="payment-info">
            <div class="d-flex justify-content-between">
              <div id="doc-notes" class="mt-5 ps-3 pe-4">
                <p>
                  @include('_partials.forms.fields.sanitized-tags', ['content' => $invoice->public_notes])
                </p>
              </div>

              <div id="total-breakdown" class="ms-auto pt-4 px-2">
                <table id="breakdowns" class="table text-end ps-5 mb-5">
                  <tbody>
                    <tr>
                      <td>Subtotal Amount:</td>
                      <td>{{ monefy($invoice->subtotal, getCurrencySymbol()) }}</td>
                    </tr>
                    @if($invoice->firstDiscount)
                    <tr>
                      <td>Discount{{ $invoice->firstDiscount->type == 'percent'? '('. format2Dec($invoice->firstDiscount->amount) .'%):':':' }}</td>
                      <td class="text-red">-{{ monefy($invoice->discount, getCurrencySymbol()) }}</td>
                    </tr>
                    <tr>
                      <td><span class="w-px-100">Discounted Subtotal Amount:</span></td>
                      <td>{{ monefy( $invoice->subtotal - $invoice->discount, getCurrencySymbol()) }}</td>
                    </tr>
                    @endif
                    <tr>
                      <td>VAT Sales:</td>
                      <td>{{ monefy($invoice->vatable, getCurrencySymbol()) }}</td>
                    </tr>
                    <tr>
                      <td>Non VAT:</td>
                      <td>
                        {{-- Load-bearing viewType branch: the "Non VAT" total is browser-only. Do not collapse it. --}}
                        @if (isset($viewType))
                          @if ($viewType !== 'pdf')
                            {{ monefy($invoice->total_non_vat, getCurrencySymbol()) }}
                          @endif
                        @else
                          {{ monefy($invoice->total_non_vat, getCurrencySymbol()) }}
                        @endif
                      </td>
                    </tr>
                    <tr>
                      <td>VAT Zero-Rated:</td>
                      <td>{{ monefy($invoice->vatz, getCurrencySymbol()) }}</td>
                    </tr>
                    <tr>
                      <td>VAT Exempt:</td>
                      <td>{{ monefy($invoice->vatx, getCurrencySymbol()) }}</td>
                    </tr>
                    <tr>
                      <td>Subtotal Sales:</td>
                      <td>
                        {{ monefy($invoice->subtotal_sales, getCurrencySymbol()) }}
                      </td>
                    </tr>
                    <tr>
                      <td>VAT:</td>
                      <td>{{ monefy($invoice->vat, getCurrencySymbol()) }}</td>
                    </tr>
                    <tr id="total-1">
                      <td>Total Amount Due for Non withholding <br />Tax Agent:</td>
                      <td>{{ monefy($invoice->total, getCurrencySymbol()) }}</td>
                    </tr>
                    <tr>
                      @if($invoice->tax_code_id || $invoice->ewt > 0)
                      <td id="less-withholding-title">Less: Withholding Tax, If Withholding Agent (ATC Code: <strong>{{ $invoice->withholding_atc_label ?: 'N/A' }}</strong>):</td>
                      @endif
                      <td>@if($invoice->tax_code_id || $invoice->ewt > 0){{ monefy($invoice->ewt, getCurrencySymbol()) }}@endif</td>
                    </tr>
                    @if($invoice->tax_code_id || $invoice->ewt > 0)
                    @foreach($invoice->invoiceItems as $invi)
                      @if($invi->taxCode)
                      <tr class="small text-muted">
                        <td>{{ $invi->item }} ({{ $invi->taxCode->atc_entry }}): {{ monefy($invi->ewtTaxableBase, getCurrencySymbol()) }} &times; {{ $invi->taxCode->rate }}</td>
                        <td>{{ monefy($invi->ewtAmount, getCurrencySymbol()) }}</td>
                      </tr>
                      @endif
                    @endforeach
                    <tr id="total-2">
                      <td>Total Amount Due For Withholding Tax Agent:</td>
                      <td>{{ monefy($invoice->total_lewt, getCurrencySymbol()) }}</td>
                    </tr>
                    @endif
                    <tr><td class="pt-2"></td></tr>
                    <tr>
                      <td>Paid to Date:</td>
                      <td>{{ monefy($invoice->ptd ?? 0, getCurrencySymbol()) }}</td>
                    </tr>
                    @if ($invoice->debitNotes->count() > 0)
                      @if ($invoice->total_decrease > 0)
                        <tr>
                          <td>Debit Deducted:</td>
                          <td>{{ monefy($invoice->total_decrease ?? 0, getCurrencySymbol()) }}</td>
                        </tr>
                      @endif
                      @if ($invoice->total_increase > 0)
                        <tr>
                          <td>Debit Increase:</td>
                          <td>{{ monefy($invoice->total_increase ?? 0, getCurrencySymbol()) }}</td>
                        </tr>
                      @endif
                    @endif
                    <tr>
                      <td>Balance:</td>
                      <td>{{ monefy($invoice->balance ?? 0, getCurrencySymbol()) }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </section>
          <div class="row d-flex justify-content-center">
            <div class="row">
              <div class="col-6">
                @if (isset($organization->invoiceEmailSetting->instruction))
                  <small class="text-muted fs-6">
                    {!! $organization->invoiceEmailSetting->instruction !!}
                  </small>
                @else
                  {{-- Load-bearing viewType branch: this settings nudge is browser-only chrome. Do not collapse it. --}}
                  @if (!isset($viewType) || $viewType !== 'pdf')
                    <small class="d-flex flex-row bd-highlight fs-6 mb-3 no-print">
                      <div class="p-2 text-muted">
                        Need to add payment instructions for customers?
                        <a href="{{ route('portal.organization.index') }}" target="_blank"><i class="ti ti-external-link"></i>Click here to setup</a>.
                      </div>
                    </small>
                  @endif
                @endif
              </div>
              <div class="col-6">
                <!--DOCUMENT STAMP COMPONENT -->
                @if($invoice->approvers)
                  @include('_partials.displays.document-stamp', [
                    'entity' => $invoice,
                    'withReviewer' => true,
                    'stampConfig' => $stampConfig ?? null
                  ])
                @endif

              </div>
            </div>
            @include('_partials.signatories.show-page', ['entry' => $invoice])
          </div>
        </div>
      </div>
