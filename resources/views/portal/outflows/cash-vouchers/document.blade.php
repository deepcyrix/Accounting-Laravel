    @push('styles')
      <style>
      /* Parent card padding */
      #form-printable {
          padding: 1rem;
      }

      #doc-items-list {
          width: 100%;
          border-collapse: collapse;
          table-layout: fixed;
      }

      #doc-items-list th,
      #doc-items-list td {
          padding: 6px 12px;
          border: 1px solid #000;
          vertical-align: top;
          word-break: break-word;
          overflow-wrap: break-word;
      }

      #doc-items-list th:nth-child(1),
      #doc-items-list td:nth-child(1) {
          width: 75%;
          white-space: normal;
      }

      #doc-items-list th:nth-child(2),
      #doc-items-list td:nth-child(2) {
          width: 50%;
          white-space: nowrap;
          text-align: right;
      }

      #doc-items-list td span {
          display: inline-block;  
          text-align: right;
      }

      #form-printable .d-flex.flex-column.ms-2 label.form-label {
          white-space: normal;
          word-break: break-word;
          overflow-wrap: break-word;
      }
      </style>
    @endpush
        <div class="card card-lg">
          <div class="card-body scroll p-3" id="form-printable">
            @include('_partials.displays.org-info', ['organization' => $organization])
            <div class="row">
              <div class="col-7 mt-3">
                <div class="row">
                  <div class="d-flex">
                    <div class="d-flex flex-column fs-4">
                      <label class="">Paid to:</label>
                      <label class="">Address:</label>
                    </div>
                    <div class="d-flex flex-column ms-2 fs-4">
                      <!-- Paid to -->
                      <label class=""><strong>{{ strtoupper($voucher->payee?->entry) }}</strong></label>
                      <!-- Address -->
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
              <div class="col-5 fs-3">
                <h1>CASH VOUCHER</h1>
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
                    <label class="fs-4 col-4">R.C No.: </label>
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
                @php($voucher->cashItems->loadMissing('taxCode'))
                @foreach($voucher->cashItems as $cashItem)
                <tr>
                  <td class="p-2">
                    {{ $cashItem->name }} <br>
                    @switch($cashItem->vat_type)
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
                    @if($cashItem->taxCode)
                      <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">ATC: {{ $cashItem->taxCode->atc_entry }}</span>
                    @endif
                  </td>
                  <td class="p-2"><span style="float:right;">{{ $cashItem->amt < 0 ? '(' . monefy(abs($cashItem->amt), getCurrencySymbol()) . ')' : monefy($cashItem->amt, getCurrencySymbol()) }}</span></td>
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
              @livewire('outflows.components.related-prf-accordion', [
                'entity' => $voucher,
                'viewType' => isset($viewType) ? $viewType : null
              ])
            @endif

            <div class="row">
              <div class="col-5">
                <label for="" class="fw-bold">Remarks:</label><br>
                {!! nl2br($voucher->remarks) !!}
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
                    @if ($voucher->taxCode)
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
              <div class="col-12 col-md-4">
                <!-- Blank or Left Placeholder -->
              </div>

              <div class="col-12 col-md-8 order-1 order-md-2">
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
                    'ewt_breakdown' => $voucher->cashItems->loadMissing('taxCode')->map(fn ($item) => [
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
