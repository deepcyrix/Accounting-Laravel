    @push('styles')
    <style>
        #doc-items-list td {
            padding: 6px 10px;
            border: 1px solid #000;
            vertical-align: top;
        }

        #doc-items-list th:nth-child(1),
        #doc-items-list td:nth-child(1) {
            width: 25%;
            white-space: nowrap;
        }

        #doc-items-list th:nth-child(2),
        #doc-items-list td:nth-child(2) {
            width: 55%;
            word-break: break-word;
            white-space: normal;
        }

        #doc-items-list th:nth-child(3),
        #doc-items-list td:nth-child(3) {
            width: 30%;
            text-align: right;
            white-space: nowrap;
          }
          #doc-items-list td span {
              display: inline-block;
              text-align: right;
          }
    </style>
    @endpush


       <div class="card card-lg">
          <div class="card-body p-3" id="form-printable">
            <div class="row d-flex justify-content-between">
              @include('_partials.displays.org-info', ['organization' => $organization])
              <div class="col-7 mt-3">
                <div class="d-flex fs-4">
                  <label class=" ms-2 me-3">To:</label>
                  <div class="col">
                    <strong>{{ strtoupper($voucher->payee?->entry) }}</strong>
                    <label class="">
                      @php
                        $primaryAddress = $voucher->address ?? $voucher->payee?->activeAddress();
                        echo $primaryAddress?->entry_display ?? '';
                      @endphp
                    </label>
                  </div>
                </div>
                @if ($voucher->isCategorySettings())
                  <div class="row mt-2">
                    <div class="d-flex">
                      <label class="fs-5 ms-2 me-3">Categories:</label>
                      @livewire('core.document.pdf-category-display', ['document' => $voucher])
                    </div>
                  </div>
                @endif
              </div>
              <div class="col-5 fs-3">
                <h1>PETTY CASH VOUCHER</h1>
                @unless (($viewType ?? null) === 'pdf' && $voucher->shouldHideDocumentId())
                <div class="form-group row">
                  <label class="fs-4 col-4">No.</label>
                  <div class="col">
                    <b>{{ $voucher->code }}</b>
                  </div>
                </div>
                @endunless
                <div class="form-group row">
                  <label class="fs-4 col-4">R.C.No.</label>
                  <div class="col">
                    <b>{{ $voucher->code_optional }}</b>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="fs-4 col-4">Voucher Date: </label>
                  <div class="col">
                    <strong>{{ date('M d, Y', strtotime($voucher->date)) }}</strong>
                  </div>
                </div>
                @if ($voucher->invoice_date)
                  <div class="form-group row">
                    <label class="fs-4 col-4">Invoice Date: </label>
                    <div class="col">
                      <strong>{{ date('M d, Y', strtotime($voucher->invoice_date)) }}</strong>
                    </div>
                  </div>
                @endif
              </div>
            </div>
            <table id="doc-items-list" class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th class="col-md-1">Item ID:</th>
                  <th class="col-md-7">Particulars:</th>
                  <th class="col-md-4 text-end">Amount:</th>
                </tr>
              </thead>
              <tbody>
                @php
                  ($voucher->pettyCashItems->loadMissing('taxCode')) 
                @endphp
                @foreach($voucher->pettyCashItems as $cashItem)
                <tr>
                  <td class="p-2">{{ $cashItem->code }}</td>
                  <td class="p-2">
                    {{ $cashItem->name }}
                    @if($cashItem->taxCode)
                      <br><span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">ATC: {{ $cashItem->taxCode->atc_entry }}</span>
                    @endif
                  </td>
                  <td class="p-2"><span style="float:right;">{{ monefy($cashItem->amt, getCurrencySymbol()) }}</span></td>
                </tr>
                @endforeach
              </tbody>
              <tfoot>
                @if ($voucher->ewt > 0)
                  <tr class="text-end" style="border-top: 2px solid #000;">
                    <td colspan="2" class="text-end fw-bold p-2">Subtotal</td>
                    <td class="p-2 fw-bold">
                      <span style="float:right;">{{ monefy($voucher->total_amt, getCurrencySymbol()) }}</span>
                    </td>
                  </tr>
                  <tr class="text-end">
                    <td colspan="2" class="text-end fw-bold p-2">EWT Amount</td>
                    <td class="p-2">
                      <span style="float:right;">{{ monefy($voucher->ewt, getCurrencySymbol()) }}</span>
                    </td>
                  </tr>
                @endif
                <tr style="border-top: 3px double #000;">
                  <td colspan="2" class="text-end fw-bold p-2">TOTAL:</th>
                  <td class="p-2"><span style="float:right;">
                    @if ($voucher->taxCode)
                      <strong>{{ monefy($voucher->total_lewt, getCurrencySymbol()) }}</strong></span>
                    @else
                      <strong>{{ monefy($voucher->total_amt, getCurrencySymbol()) }}</strong></span>
                    @endif
                  </td>
                </tr>
              </tfoot>
            </table>

            <!-- Related Payment Requests Accordion -->
            @if($voucher->paymentRequests && $voucher->paymentRequests->count() > 0)
              {{-- Load-bearing viewType pass-through: the accordion branches on it to keep browser-only chrome out of PDF output. Do not collapse it. --}}
              @livewire('outflows.components.related-prf-accordion', [
                'entity' => $voucher,
                'viewType' => isset($viewType) ? $viewType : null
              ])
            @endif

            <table class="table table-borderless">
              <tr>
                <td class="block p-2">
                  <table>
                    <tr>
                      <td>
                        <label class="form-label">Approved For Payment By:</label>
                        <strong>
                          {{ $voucher->approvedPaymentBy?->name ?? $voucher->payment_approver }}
                        </strong>
                      </td>
                    </tr>
                  </table>
                </td>
                <td class="block p-2">
                  <table>
                    <tr>
                      <td>
                        <label class="form-label">Released Payment By: </label>
                        <strong>{{ $voucher->releasedPaymentBy?->name ?? $voucher->payment_releaser }}</strong>
                      </td>
                    </tr>
                  </table>
                </td>
                <td class="block p-2">
                  <table>
                    <tr>
                      <td class="text-end">
                        <label class="form-label">Received Payment By: </label>
                        <strong>{{ $voucher->receivedPaymentBy?->full_name ?? $voucher->payment_receiver }}</strong>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
            </table>
            <!-- VAT Breakdown -->
            <div class="row">
              <div class="col-12 col-md-6">
                <!-- Blank or Left Placeholder -->
                <label for="" class="fw-bold">Remarks:</label><br>
                {!! nl2br($voucher->remarks) !!}
              </div>

              <div class="col-12 col-md-6 order-1 order-md-2">
                <div class="table-responsive w-100">
                  @livewire('outflows.outflow-components.vat-breakdown-output', [
                    'total_vat_inc' => $voucher->total_vat_inc,
                    'vat_sales' => $voucher->vatable,
                    'vat_zero_rated' => $voucher->vatz,
                    'vat_exempt' => $voucher->vatx,
                    'non_vat' => $voucher->non_vat,
                    'total_vat_ex' => $voucher->total_vat_ex,
                    'vat' => $voucher->vat,
                    'less_adjustment' => $voucher->less_adjustment,
                    'ewt_amount' => $voucher->ewt,
                    'total_lewt' => $voucher->total_lewt,
                    'atc_entry' => $voucher->taxCode?->atc_entry,
                    'ewt_breakdown' => $voucher->pettyCashItems->loadMissing('taxCode')->map(fn ($item) => [
                      'item_name' => $item->name,
                      'atc_entry' => $item->taxCode?->atc_entry,
                      'taxable_base' => $item->ewt_taxable_base,
                      'rate' => $item->taxCode?->rate,
                      'amount' => $item->ewt_amount,
                    ])->filter(fn ($line) => $line['atc_entry'])->values()->all(),
                  ])
                </div>
              </div>
            </div>
            {{-- Load-bearing viewType branch: the ATTACHMENTS block is browser-only. Do not collapse it. --}}
            @if($voucher->pettyCashItems()->count() > 0 && !isset($viewType) || $viewType !== 'pdf')
              <!-- Uploaded File -->
              <div class="row mt-4">
                <div class="col-3">
                </div>
                <section id="doc-title" class="text-center">
                  <h1>ATTACHMENTS</h1>
                </section>
                <div class="col-3">
                </div>
              </div>
              <div class="row mt-3 mb-3">
                <div class="col-1"></div>
                <div class="col-10">
                  @foreach ($voucher->pettyCashItems as $item)
                    @php
                      $attachments = $item->attachments;
                    @endphp

                    @if(count($attachments) > 0)
                      @include('_partials.attachment-display', ['model' => $item, 'type' => 'uploaded-file'])
                    @else
                      <h3 class="mt-3">
                        {{ $item->code }}
                      </h3>
                      @livewire('outflows.petty-cash-voucher.item-upload-file', ['pettyCashItem' => $item])
                    @endif
                  @endforeach
                </div>
                <div class="col-1"></div>
              </div>

              <!-- Document Link -->
              @php
                $hasDocLink = $voucher->pettyCashItems->some(function ($item) {
                  return $item->attachments->contains(fn($a) => !empty($a->document_link));
                });
              @endphp

              @if ($hasDocLink)
                <div class="row mt-3 pagebreak">
                  <div class="col-3">
                  </div>
                  <div class="col-6 text-center">
                    <h1 style="font-weight:800">PRF ALTERNATIVE DOC REFERENCE LINK</h1>
                  </div>
                  <div class="col-3">
                  </div>
                </div>
                <div class="row mt-3 mb-3">
                  <div class="col-1"></div>
                  <div class="col-10">
                    @foreach ($voucher->pettyCashItems as $item)
                      @php
                        $attachments = $item->attachments;
                      @endphp
                      @if (count($attachments) > 0)
                        @include('_partials.attachment-display', ['model' => $item, 'type' => 'document-link'])
                      @endif
                    @endforeach
                  </div>
                  <div class="col-1"></div>
                </div>
              @endif

            @endif
            <!--DOCUMENT STAMP COMPONENT -->
            @if($voucher->approvers)
              @include('_partials.displays.document-stamp', [
                'entity' => $voucher,
                'withReviewer' => true,
                'stampConfig' => $stampConfig ?? null
              ])
            @endif
            <div class="row d-flex justify-content-center">
              @include('_partials.signatories.show-page', ['entry' => $voucher])
            </div>
          </div>
        </div>


@push('scripts')
  <script>
    // Step 1: On file upload success, mark success in localStorage
    window.addEventListener('file-upload-success', () => {
      localStorage.setItem('fileUploadSuccess', '1');
      location.reload();
    });

    // Step 2: After reload, check flag and show toastr
    document.addEventListener('DOMContentLoaded', () => {
      if (localStorage.getItem('fileUploadSuccess')) {
        localStorage.removeItem('fileUploadSuccess');

        toastr.options = {
          "closeButton": true,
          "progressBar": true,
          "positionClass": "toast-top-right",
          "timeOut": "5000",
        };

        toastr.success("Expense File uploaded successfully!");
      }
    });
  </script>
@endpush
