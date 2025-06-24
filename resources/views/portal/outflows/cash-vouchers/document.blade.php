
        <div class="card card-lg">
          <div class="card-body scroll p-3" id="form-printable">
            @include('_partials.displays.org-info', ['organization' => $organization])
            <div class="row">
              <div class="col-8 mt-3">
                <div class="d-flex">
                  <div class="d-flex flex-column">
                    <label class="form-label">Paid to:</label>
                    <label class="form-label">Address:</label>
                  </div>
                  <div class="d-flex flex-column ms-2">
                    <label class="form-label"><strong>{{ strtoupper($voucher->payee?->entry) }}</strong></label>
                    <label for="" class="form-label"><strong>{{ $voucher->address }}</strong></label>
                  </div>
                </div>
              </div>
              <div class="col-4">
                <h1>CASH VOUCHER</h1>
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
                  <th class="col-md-8" >Particulars:</th>
                  <th class="col-md-4 text-end" >Amount:</th>
                </tr>
              </thead>
              <tbody>
                @foreach($voucher->cashItems as $cashItem)
                <tr>
                  <td class="p-2">{{ $cashItem->name }}</td>
                  <td class="p-2"><span style="float:right;">{{ monefy($cashItem->amt, getDocSymbol($cashItem)) }}</span></td>
                </tr>
                @endforeach
              </tbody>
              <tfoot>
                @if ($voucher->ewt > 0)
                  <tr class="text-end">
                    <td class="text-end fw-bold p-2">EWT Amount</td>
                    <td class="p-2">
                      <span style="float:right;">{{ monefy($voucher->ewt, getDocSymbol($voucher)) }}</span>
                    </td>
                  </tr>
                @endif
                <tr>
                  <td class="text-end fw-bold p-2">TOTAL:</th>
                  <td class="p-2"><span style="float:right;"><strong>{{ monefy($voucher->total_amt, getDocSymbol($voucher)) }}</strong></span></td>
                </tr>
              </tfoot>
            </table>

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
                    <strong>{{ strtoupper($organization->name) }}</strong>
                    the amount of
                    <strong>{{ strtoupper(wordify($voucher->total_amt)) }} ONLY</strong>
                    (<strong>{{ monefy($voucher->total_amt, getDocSymbol($voucher)) }}</strong>)
                    in full payment of amount describe above.
                    <br>
                    By: <strong>{{ $voucher->receiver }}</strong>
                </p>
              </div>
            </div>
            <!--DOCUMENT STAMP COMPONENT -->
            @if($voucher->approvers)
              @include('_partials.displays.document-stamp', [
                'entity' => $voucher
              ])
            @endif
            <div class="row d-flex justify-content-center text-center">
            @include('_partials.signatories.show-page', ['entry' => $voucher])
            </div>
          </div>
        </div>