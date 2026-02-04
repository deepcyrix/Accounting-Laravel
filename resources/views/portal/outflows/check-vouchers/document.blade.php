
        <div class="card card-lg">
          <div class="card-body p-3" id="form-printable">
            @include('_partials.displays.org-info', ['organization' => $organization])
            <div class="row">
              <div class="col-8 my-auto">
                <div class="form-group my-auto">
                  <div class="row mb-2">
                    <div class="d-flex">
                      <label class="form-label ms-2 me-3">Payee:</label>
                      <div class="col">
                        <strong>{{ $voucher->payee?->entry }}</strong>
                        <label class="form-label">
                          @php
                            $primaryAddress = $voucher->address ?? $voucher->payee?->activeAddress();
                            echo $primaryAddress?->entry_display ?? '';
                          @endphp
                        </label>
                        {{-- <label class="form-label">
                          {{ $voucher->payee?->activeAddress()?->entry_display }}
                        </label> --}}
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-4">
                <h1>CHECK VOUCHER</h1>
                <div class="form-group row">
                  <label class="form-label col-2">No.:</label>
                  <div class="col">
                    <strong>{{ $voucher->code }}</strong>
                  </div>
                </div>
                <div class="form-group mb-3 row text-nowrap">
                  <label class="form-label col col-2">Date: </label>
                  <div class="col">
                    <strong>{{ date('M d, Y', strtotime($voucher->date)) }}</strong>
                  </div>
                </div>
              </div>
            </div>
            <table id="doc-items-list" class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th class="col-md-8">Particulars:</th>
                  <th class="col-md-4 text-end">Amount:</th>
                </tr>
              </thead>
              <tbody>
                @foreach($voucher->checkItems as $checkItem)
                  <tr>
                    <td class="p-2">{{ $checkItem->name }}</td>
                    <td class="p-2 text-end"><span style="float:right;">{{ monefy($checkItem->amt, getDocSymbol($checkItem)) }}</span></td>
                  </tr>
                @endforeach
              </tbody>
              <tfoot>
                @if ($voucher->ewt > 0)
                  <tr class="text-end" style="border-top: 2px solid #000;">
                    <td class="text-end fw-bold p-2">Subtotal</td>
                    <td class="p-2 fw-bold">
                      <span style="float:right;">{{ monefy($voucher->total_amt, getDocSymbol($voucher)) }}</span>
                    </td>
                  </tr>
                  <tr class="text-end">
                    <td class="text-end fw-bold p-2">EWT Amount</td>
                    <td class="p-2">
                      <span style="float:right;">{{ monefy($voucher->ewt, getDocSymbol($voucher)) }}</span>
                    </td>
                  </tr>
                @endif
                <tr style="border-top: 3px double #000;">
                  <td class="text-end fw-bold p-2">TOTAL:</th>
                  <td class="p-2"><span style="float:right;">
                    @if ($voucher->taxCode)
                      <strong>{{ monefy($voucher->total_lewt, getDocSymbol($voucher)) }}</strong></span>
                    @else
                      <strong>{{ monefy($voucher->total_amt, getDocSymbol($voucher)) }}</strong></span>
                    @endif
                  </td>
                </tr>
              </tfoot>
            </table>

            <table class="table table-borderless">
              <tr>
                <td class="block p-2">
                </td>
                <div class="d-flex">
                  <div class="d-flex flex-column">
                    <label class="form-label">PESOS:</label>
                    <label class="form-label">Bank:</label>
                    <label class="form-label">Check No.:</label>
                    <label class="form-label">Check Date:</label>
                    <label class="form-label me-3">Received Payment From:</label>
                    <label class="form-label me-3">Received Payment By:</label>
                  </div>
                  @if (
                    $voucher->bank?->name &&
                    $voucher->check_num &&
                    $voucher->check_num && 
                    $voucher->receiver
                  )
                    <div class="d-flex flex-column">
                      <strong class="text-start mb-2">
                        @if ($voucher->taxCode)
                          {{ strtoupper(wordify($voucher->total_lewt)) }}
                        @else
                          {{ strtoupper(wordify($voucher->total_amt)) }}
                        @endif
                      </strong>
                      <strong class="text-start mb-2">{{ $voucher->bank?->name }}</strong>
                      <strong class="text-start mb-2">{{ $voucher->check_num }}</strong>
                      <strong class="text-start mb-2">{{ date('M d, Y', strtotime($voucher->check_date)) }}</strong>
                      <strong class="text-start mb-2">
                        @if ($voucher->received_from)
                          {{ strtoupper($voucher->received_from) }}
                        @else
                          {{ strtoupper($organization->name) }}
                        @endif
                      </strong>
                      <strong class="text-start mb-2">{{ strtoupper($voucher->receiver) }}</strong>
                    </div>
                  @endif
                  
                </div>
              </tr>
            </table>
            <!-- VAT Breakdown -->
            <div class="row">
              <div class="col-12 col-md-6">
                <!-- Blank or Left Placeholder -->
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
                    'ewt_amount' => $voucher->ewt,
                    'total_lewt' => $voucher->total_lewt,
                    'atc_entry' => $voucher->taxCode?->atc_entry
                  ])
                </div>
              </div>
            </div>
            <!--DOCUMENT STAMP COMPONENT -->
            @if($voucher->approvers)
              @include('_partials.displays.document-stamp', [
                'entity' => $voucher,
                'withReviewer' => true,
              ])
            @endif
            <div class="row d-flex justify-content-center">
              @include('_partials.signatories.show-page', ['entry' => $voucher])
            </div>
          </div>
        </div>