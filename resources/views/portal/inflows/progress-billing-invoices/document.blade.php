<!-- AI-CONTEXT-NOTE:{"R":"Printable/PDF document view for progress billing invoices; renders item rows using each item's own contractTerm relation.","IDD":[{"?":"Contract Payment Terms column reads $invi->contractTerm per row, not the invoice-level $contractTerm, so multi-term invoices show the correct term per line"}],"A":[{"!!!":"app/Http/Controllers/Inflows/ProgressInvoiceController.php","CRITICAL":"preparePdf passes invoice + eager-loads invoiceItems.contractTerm; removing that eager load causes N+1 here"}],"AB":[{"?":"app/Models/Inflows/InvoiceItem.php","What changes to the contractTerm relation impact term display"},{"?":"helpers monefy/getDocSymbol","Changes to formatting helpers alter output"}],"E":[{"!!!":"Manual: create draft PBI with two items on different project terms (e.g. dp1 10%, dp2 10%) and verify show page shows each row's own term","*":"Check PDF export renders same per-row terms"}]} -->
@push('styles')
    <style>
      .project-value,
      .project-value a {
          white-space: normal !important;
          word-break: break-word;
          overflow-wrap: break-word;
          display: block;
      }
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
        white-space: normal !important;
        word-break: break-word;
        overflow-wrap: break-word;
        padding: 6px 8px;
    }
    #doc-items-list th:nth-child(1),
    #doc-items-list td:nth-child(1) {
        width: 15%;
    }

    #doc-items-list th:nth-child(2),
    #doc-items-list td:nth-child(2) {
        width: 30%;
    }

    #doc-items-list th:nth-child(3),
    #doc-items-list td:nth-child(3) {
        width: 8%;
    }
    #doc-items-list th:nth-child(4),
    #doc-items-list td:nth-child(4) {
        width: 17%;
        text-align: center !important;

    }
    #doc-items-list th:nth-child(5),
    #doc-items-list td:nth-child(5) {
        width: 15%;
    }
    #doc-items-list td:nth-child(6) {
        width: 15%;
        white-space: nowrap !important;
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
            <div class="d-flex justify-content-between ">
              @include('_partials.displays.customer-info', ['customer' => $invoice->customer, 'document' => $invoice])
              <div class="invoice-info px-4" style="margin-top:-6px;">
                <span class="fw-bold form-title-pbi">PROGRESS BILLING <br> INVOICE</span>
                <div class="mb-2">
                  <span class="me-1">ID:</span>
                  <span id="form-control-no"><strong>{{ $invoice->code }}</strong></span>
                </div>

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

                <div class="mb-2">
                  <span class="me-1">Project:</span>
                  <span class="fw-semibold project-value">
                    <a href="{{ route('portal.projects.show', encrypt($invoice->project?->code)) }}"
                    target="_blank"
                    >
                      <i class="ti ti-external-link"></i>
                      {{ $invoice->project?->name }}
                    </a>
                  </span>
                </div>

              </div>
            </div>
          </section>

          <section id="" class="pt-4">
            <div class="table-responsive px-2">
              <table id="" class="table border-top">
                <thead>
                  <tr>
                    <th style="background: #fff; color: #206bc4;" class="dtheader">Item</th>
                    <th style="background: #fff; color: #206bc4;" class="dtheader">Description</th>
                    <th style="background: #fff; color: #206bc4;" class="dtheader text-end">Qty</th>
                    <th style="background: #fff; color: #206bc4;" class="dtheader text-end">PROJECT CONTRACT AMOUNT</th>
                    <th style="background: #fff; color: #206bc4;" class="text-center dtheader">Contract Payment Terms</th>
                    @if($invoice->discounts->isNotEmpty())
                      <th style="background: #fff; color: #206bc4;" class="text-end">Discount</th>
                    @endif
                    {{-- <th class="text-center">Unit Price</th> --}}
                    <th style="background: #fff; color: #206bc4;" class="text-end dtheader">Amount</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($invoice->invoiceItems as $invi)
                    <tr>
                      <!-- Item -->
                      <td>
                        {{ $invi->serviceItem?->name ?? $invi->item }} <br>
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
                            <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">Non VAT</span>
                            @break

                          @default

                        @endswitch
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
                      @if($invi->itemBreakdowns()->count() > 0)
                        <td class="text-end">
                          <div class="main-item">1</div>
                          @foreach($invi->itemBreakdowns as $sb)
                          <div class="sub-item">{{ $sb->qty }}</div>
                          @endforeach
                        </td>
                      @else
                        <td class="text-end">1</td>
                      @endif
                      <!-- Project Contract Amount -->
                      <td class="text-end">
                        {{ monefy($invoice->project?->amount, getDocSymbol($invoice->project)) }}
                      </td>
                      <!-- Contract Payment Terms -->
                      <td class="text-center">{{ $invi->contractTerm?->term }} {{ $invi->contractTerm?->percentage }}%</td>
                      <!-- Discount -->
                      @if($invoice->discounts->isNotEmpty())
                        <td class="text-end text-danger">
                          -{{ monefy($invi->discount) }}
                        </td>
                      @endif
                      <!-- Amount -->
                      <td class="text-end">{{ monefy($invi->subtotal, getDocSymbol($invi)) }}</td>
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
                      <td>{{ monefy($invoice->subtotal, getDocSymbol($invoice)) }}</td>
                    </tr>
                    @if($invoice->firstDiscount)
                    <tr>
                      <td>Discount{{ $invoice->firstDiscount->type == 'percent'? '('. format2Dec($invoice->firstDiscount->amount) .'%):':':' }}</td>
                      <td class="text-red">-{{ monefy($invoice->discount, getDocSymbol($invoice)) }}</td>
                    </tr>
                    <tr>
                      <td><span class="w-px-100">Discounted Subtotal Amount:</span></td>
                      <td>{{ monefy($invoice->subtotal - $invoice->discount, getDocSymbol($invoice)) }}</td>
                    </tr>
                    @endif
                    <tr>
                      <td>VAT Sales:</td>
                      <td>{{ monefy($invoice->vatable, getDocSymbol($invoice)) }}</td>
                    </tr>
                    <tr>
                      <td>Non VAT:</td>
                      <td>{{ monefy($invoice->total_non_vat) }}</td>
                    </tr>
                    <tr>
                      <td>VAT Zero-Rated:</td>
                      <td>{{ monefy($invoice->vatz, getDocSymbol($invoice)) }}</td>
                    </tr>
                    <tr>
                      <td>VAT Exempt:</td>
                      <td>{{ monefy($invoice->vatx, getDocSymbol($invoice)) }}</td>
                    </tr>
                    <tr>
                      <td>Subtotal Sales:</td>
                      <td>
                        {{ monefy($invoice->subtotal_sales, getDocSymbol($invoice)) }}
                      </td>
                    </tr>
                    <tr>
                      <td>VAT:</td>
                      <td>{{ monefy($invoice->vat, getDocSymbol($invoice)) }}</td>
                    </tr>
                    <tr id="total-1">
                      <td>Total Amount Due for Non withholding Tax Agent:</td>
                      <td>{{ monefy($invoice->total, getDocSymbol($invoice)) }}</td>
                    </tr>
                    <tr>
                      @if($invoice->tax_code_id)
                      <td id="less-withholding-title">Less: Withholding Tax, If Withholding Agent (ATC Code: <strong>{{ $invoice->taxCode->atc_entry }}):</td>
                      @endif
                      <td>@if($invoice->tax_code_id){{ monefy($invoice->ewt, getDocSymbol($invoice)) }}@endif</td>
                    </tr>
                    @if($invoice->tax_code_id)
                    <tr id="total-2">
                      <td>Total Amount Due For Withholding Tax Agent:</td>
                      <td>{{ monefy($invoice->total_lewt, getDocSymbol($invoice)) }}</td>
                    </tr>
                    @endif
                    <tr><td class="pt-2"></td></tr>
                    <tr>
                      <td class="border-top">Paid to Date:</td>
                      <td>{{ monefy($invoice->ptd ?? 0, getDocSymbol($invoice)) }}</td>
                    </tr>
                    @if ($invoice->debitNotes->count() > 0)
                      @if ($invoice->total_decrease > 0)
                        <tr>
                          <td>Debit Deducted:</td>
                          <td>{{ monefy($invoice->total_decrease ?? 0, getDocSymbol($invoice)) }}</td>
                        </tr>
                      @endif
                      @if ($invoice->total_increase > 0)
                        <tr>
                          <td>Debit Increase:</td>
                          <td>{{ monefy($invoice->total_increase ?? 0, getDocSymbol($invoice)) }}</td>
                        </tr>
                      @endif
                    @endif
                    <tr>
                      <td>Outstanding Balance:</td>
                      <td>{{ monefy($invoice->balance ?? 0, getDocSymbol($invoice)) }}</td>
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
                @if (isset($viewType))
                  @if ($viewType === 'pdf')
                    @if(isset($include_document_stamp) && $include_document_stamp && $invoice->approvers)
                      @include('_partials.displays.document-stamp', [
                        'entity' => $invoice,
                        'withReviewer' => true
                      ])
                    @endif
                  @endif
                @else
                  @if($invoice->approvers)
                    @include('_partials.displays.document-stamp', [
                      'entity' => $invoice,
                      'withReviewer' => true
                    ])
                  @endif
                @endif
              </div>
            </div>
            @include('_partials.signatories.show-page', ['entry' => $invoice])
          </div>
        </div>
      </div>
