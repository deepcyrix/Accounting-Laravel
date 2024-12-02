
        <div class="card card-lg">
          <div class="card-body scroll  p-3" id="form-printable">
            @include('_partials.displays.org-info', ['organization' => $organization])
            <div class="row d-flex justify-content-end">
              <div class="col-lg-4 col-md-4 col-sm-12 col-4">
                <h1>Disbursement Voucher</h1>
              </div>
            </div>
            <div class="row d-flex justify-content-between mb-3">
              <div class="col-lg-4 col-md-4 col-sm-12 col-4 d-flex flex-row">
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
              <div class="col-lg-4 col-md-4 col-sm-12 col-4">
                <div class="d-flex">
                  <div class="d-flex flex-column">
                    <label class="form-label">No.</label>
                    <label class="form-label">Date: </label>
                  </div>
                  <div class="d-flex flex-column ms-2">
                    <label class="form-label"><strong>{{ $voucher->code }}</strong></label>
                    <label class="form-label"><strong>{{ date('M d, Y', strtotime($voucher->date)) }}</strong></label>
                  </div>
                </div>
              </div>
            </div>
            <table class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th class="col-md-8" >Particulars:</th>
                  <th class="col-md-4 text-end" >Amount:</th>
                </tr>
              </thead>
              <tbody>
                @foreach($voucher->voucherItems as $voucherItem)
                <tr>
                  <td class="p-2">{{ $voucherItem->name }}</td>
                  <td class="p-2"><span style="float:right;">{{ monefy($voucherItem->amt, getDocSymbol($voucherItem)) }}</span></td>
                </tr>
                @endforeach
              </tbody>
              <tfoot>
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