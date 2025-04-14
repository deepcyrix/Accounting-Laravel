<div class="card card-lg"> 
          <div class="card-body p-3" id="form-printable">
            @include('_partials.displays.org-info', ['organization' => $organization])
            <section id="doc-header" class="text-center pb-3">
              <h1 class="doc-title">OTHER INFLOW</h1>
              <div id="doc-code"><strong>OT No. <u>{{ $ot->code }}</u></strong></div>
            </section>
            <div class="row mb-3">
              <div class="col-1"></div>
              <div class="col-10">
                <div class="card-table">
                  <table class="table table-bordered table-vcenter" style="border-color:black;">
                    <tbody>
                      <tr>
                        <td class="col-4 trlabel ps-2">Project:</td>
                        <td class="col-8 p-1">
                          @if ($ot->project)
                            <a href="{{ route('portal.projects.show', encrypt($ot->project?->code)) }}" target="_blank">
                              <i class="ti ti-external-link"></i>
                              {{ $ot->project?->name }}
                            </a>
                          @endif
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Customer:</td>
                        <td class="col-8 p-1">
                          @if ($ot->customer)
                            <a href="{{ route('portal.customers.show', encrypt($ot->customer?->code)) }}" target="_blank">
                              <i class="ti ti-external-link"></i>
                              {{ $ot->customer?->entry ?? '-' }}
                            </a>
                          @endif
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Description:</td>
                        <td class="col-8 p-1">
                          {{ $ot->description }}
                        </td>
                      </tr>
                      @if($ot->frequency == 'onetime')
                      <tr>
                        <td class="col-4 trlabel ps-2">Expected Date:</td>
                        <td class="col-8 p-1">
                          {{ date('M d, Y', strtotime($ot->expected_date)) }}
                        </td>
                      </tr>
                      @else
                      <tr>
                        <td class="col-4 trlabel ps-2">Applicable Period:</td>
                        <td class="col-8 p-1">
                          {{ date('M d, Y', strtotime($ot->start_date)) }} -
                          {{ date('M d, Y', strtotime($ot->end_date)) }}
                        </td>
                      </tr>
                      @endif
                      <tr>
                        <td class="col-4 trlabel ps-2">Inflow Breakdown:</td>
                        <td class="col-8 p-1">
                          <div class="row">
                            <div class="col-6 fw-bold">Item</div>
                            <div class="col-3 fw-bold">SD ID</div>
                            <div class="col-3 fw-bold text-end pe-3">Amount</div>
                          </div>
                          <hr class="m-0 mt-0">
                          @foreach($ot->items as $pri)
                            <div class="row me-1">
                              <div class="col-6">{{ $pri->inflow_item }}</div>
                              <div class="col-3">SD{{ $pri->code }}</div>
                              <div class="col-3 text-end">{{ monefy($pri->expected_amt, getDocSymbol($pri)) }}</div>
                            </div>
                          @endforeach
                          <hr class="m-0 mt-0">
                          <div class="row me-1 my-1">
                            {{-- <div class="col-6"></div> --}}
                            <div class="col-9 fw-bold text-end">Total Amount Requested:</div>
                            <div class="col-3 fw-bold text-end" style="border-bottom-style: double;">
                              {{ monefy($ot->total_expected_amt, getDocSymbol($ot)) }}
                            </div>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Frequency:</td>
                        <td class="col-8 p-1">
                          {{ ucfirst($ot->frequency) }}
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Notes:</td>
                        <td class="col-8 p-1">
                          {{ $ot->notes }}
                        </td>
                      </tr>
                      @if($ot->actual_amt > 0)
                        <tr>
                          <td class="col-4 trlabel ps-2">Actual Amount:</td>
                          <td class="col-8 p-1">
                            {{ monefy($ot->actual_amt, getDocSymbol($ot)) }}
                          </td>
                        </tr>
                      @endif
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-1"></div>
            </div>

            <div class="row mb-3 mt-4">
              <div class="col-1"></div>
              <div class="col-10">
                <table class="table table-borderless">
                  <tr>
                    <td class="block p-2">
                      <table>
                        <tr>
                          <td>
                            <label class="form-label fs-5 mb-4">Prepared By:</label>
                            <strong>{{ $ot->creator?->full_name }}</strong>
                          </td>
                        </tr>
                      </table>
                    </td>
                    <td class="block p-2">
                      <table>
                        <tr>
                          <td>
                            <label class="form-label fs-5 mb-4">Status: </label>
                            <strong>{{ ucfirst($ot->status) }}</strong>
                          </td>
                        </tr>
                      </table>
                    </td>
                    <td class="block p-2">
                      <table>
                        <tr>
                          <td>
                            <label class="form-label fs-5 mb-4">Received date: </label>
                            <strong>{{ $ot->formattedReceivedDate }}</strong>
                          </td>
                        </tr>
                      </table>
                    </td>
                  </tr>
                </table>
              </div>
              <div class="col-1"></div>
            </div>

            <div class="row d-flex justify-content-center text-center">
              @include('_partials.signatories.show-page', ['entry' => $ot])
            </div>
          </div>
        </div>