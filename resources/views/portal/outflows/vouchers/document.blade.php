    @push('styles')
      <style>
          #form-printable .d-flex.flex-column label.form-label,
          #form-printable .d-flex.flex-column label.form-label strong {
              white-space: normal !important;
              word-break: break-word;
          }
          #doc-items-list {
              table-layout: auto;
              width: 100%;
          }

          #doc-items-list th,
          #doc-items-list td {
              padding: 6px 10px;
              border: 1px solid #000;
              vertical-align: top;
          }
          #doc-items-list th:nth-child(1),
          #doc-items-list td:nth-child(1) {
              width: 70%;
              word-break: break-word;
              white-space: normal;
          }

          #doc-items-list td:nth-child(2),
          #doc-items-list th:nth-child(2) {
              white-space: nowrap !important;
              text-align: right;
          }
          #doc-items-list td strong {
              word-break: break-word;
          }

          #form-printable .d-flex.flex-column {
              min-width: 100px;
          }
        </style>
      @endpush
    <div class="card card-lg">
          <div class="card-body scroll  p-3" id="form-printable">
            @include('_partials.displays.org-info', ['organization' => $organization])
            <div class="row">
              <div class="col-7 my-auto">
                <div class="form-group {{-- my-auto --}}">
                  <div class="row mb-2 fs-4">
                    <div class="d-flex">
                      <label class=" ms-2 me-3">Paid To:</label>
                      <div class="col">
                        <strong>{{ $voucher->payee?->entry }}</strong>
                      </div>
                    </div>
                    <div class="d-flex">
                      <label class=" ms-2 me-3">Address:</label>
                      <div class="col">
                        <label for="" class=""><strong>{{ $voucher->address }}</strong></label>
                      </div>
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
              </div>
              <div class="col-5 fs-3">
                <h1>DISBURSEMENT VOUCHER</h1>
                @unless (($viewType ?? null) === 'pdf' && $voucher->shouldHideDocumentId())
                <div class="form-group row">
                  <label class="fs-4 col-4">No.:</label>
                  <div class="col">
                    <strong>{{ $voucher->code }}</strong>
                  </div>
                </div>
                @endunless
                @if ($voucher->code_optional)
                  <div class="form-group row">
                    <label class="fs-4 col-4">R.C. No.:</label>
                    <div class="col">
                      <strong>{{ $voucher->code_optional }}</strong>
                    </div>
                  </div>
                @endif
                <div class="form-group mb-3 row text-nowrap">
                  <label class="fs-4 col-4">Voucher Date: </label>
                  <div class="col">
                    <strong>{{ date('M d, Y', strtotime($voucher->date)) }}</strong>
                  </div>
                </div>
                @if ($voucher->invoice_date)
                  <div class="form-group mb-3 row text-nowrap">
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
                  <th class="col-md-8" >Particulars:</th>
                  <th class="col-md-4 text-end" >Amount:</th>
                </tr>
              </thead>
              <tbody>
               @php($voucher->voucherItems->loadMissing('taxCode'))
                @foreach($voucher->voucherItems as $voucherItem)
                <tr>
                  <td class="p-2">
                    {{ $voucherItem->name }} <br>
                    @switch($voucherItem->vat_type)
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
                    @if($voucherItem->taxCode)
                      <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">ATC: {{ $voucherItem->taxCode->atc_entry }}</span>
                    @endif
                  </td>
                  <td class="p-2"><span style="float:right;">{{ $voucherItem->amt < 0 ? '(' . monefy(abs($voucherItem->amt), getCurrencySymbol()) . ')' : monefy($voucherItem->amt, getCurrencySymbol()) }}</span></td>
                </tr>
                @endforeach
              </tbody>
              <tfoot>
                @if ($voucher->ewt > 0)
                  <tr class="text-end" style="border-top: 2px solid #000;">
                    <td class="text-end fw-bold p-2">Subtotal</td>
                    <td class="p-2 fw-bold">
                      <span style="float:right;">{{ monefy($voucher->total_amt, getCurrencySymbol()) }}</span>
                    </td>
                  </tr>
                  <tr class="text-end">
                    <td class="text-end fw-bold p-2">EWT Amount</td>
                    <td class="p-2">
                      <span style="float:right;">{{ monefy($voucher->ewt, getCurrencySymbol()) }}</span>
                    </td>
                  </tr>
                @endif
                <tr style="border-top: 3px double #000;">
                  <td class="text-end fw-bold p-2">TOTAL:</th>
                  <td class="p-2"><span style="float:right;">
                    @if ($voucher->ewt > 0)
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
              @livewire('outflows.components.related-prf-accordion', [
                'entity' => $voucher,
                'viewType' => isset($viewType) ? $viewType : null
              ])
            @endif

            <div class="row">
              <div class="col-5">
                {{-- <div class="mb-3">
                  <input type="text" class="form-control form-control-sm">
                  <label class="form-label text-center">Approver</label>
                </div> --}}
              </div>
              <div class="col-7">
                <p>
                    RECEIVED from
                    <strong>
                      @if ($voucher->received_from)
                        {{ strtoupper($voucher->received_from) }}
                      @else
                        {{ strtoupper($organization->name) }}
                      @endif
                    </strong>
                    the amount of
                    @if ($voucher->ewt > 0)
                      <strong>{{ strtoupper(wordify($voucher->total_lewt)) }} ONLY</strong>
                      (<strong>{{ monefy($voucher->total_lewt, getCurrencySymbol()) }}</strong>)
                    @else
                      <strong>{{ strtoupper(wordify($voucher->total_amt)) }} ONLY</strong>
                      (<strong>{{ monefy($voucher->total_amt, getCurrencySymbol()) }}</strong>)
                    @endif
                    in full payment of amount describe above.
                    <br>
                    By: <strong>{{ $voucher->receiver }}</strong>
                </p>
              </div>
            </div>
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
                    'ewt_breakdown' => $voucher->voucherItems->loadMissing('taxCode')->map(fn ($item) => [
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
            <!--DOCUMENT STAMP COMPONENT -->
            @if($voucher->approvers)
              @include('_partials.displays.document-stamp', [
                'entity' => $voucher,
                'withReviewer' => true,
                'stampConfig' => $stampConfig ?? null
              ])
            @endif
            <div class="row d-flex justify-content-center text-center">
            @include('_partials.signatories.show-page', ['entry' => $voucher])
            </div>
          </div>
        </div>
