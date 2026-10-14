@push('styles')
  <style>
    .card-table table td {
        white-space: normal !important;
        word-break: break-word;
        overflow-wrap: break-word;
    }
    .card-table table td a {
        word-break: break-word;
        white-space: normal;
        overflow-wrap: break-word;
    }

    .card-table table {
        table-layout: fixed;
        width: 100%;
    }
    .card-table table td.trlabel {
        width: 30%;
        min-width: 120px;
        vertical-align: top;
        white-space: nowrap;
    }
    .card-table table td.col-8 {
        width: 70%;
        white-space: normal !important;
        word-break: break-word;
        overflow-wrap: break-word;
    }
    .card-table table td a i {
        margin-right: 4px;
    }
    .card-table .row > .col-3:not(.fw-bold),
    .card-table .row .col-3.fw-bold  {
        word-break: break-word;
        overflow-wrap: break-word;
        white-space: normal;
        text-align: center;
    }

</style>
@endpush
<div class="card card-lg">
  <div class="card-body p-3" id="form-printable">
    @include('_partials.displays.org-info', ['organization' => $organization, 'period' => $period])
    <section id="doc-header" class="text-center pb-3">
      <h1 class="doc-title">OTHER INFLOW PERIOD</h1>
      @unless (($viewType ?? null) === 'pdf' && $period->otherInflows()->first()?->shouldHideDocumentId())
        <div id="doc-code"><strong>OTP No. <u>{{ $period->code }}</u></strong></div>
      @endunless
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
                  @if ($period->project)
                    <a href="{{ route('portal.projects.show', encrypt($period->project?->code)) }}" target="_blank">
                      <i class="ti ti-external-link"></i>
                      {{ $period->project?->name }}
                    </a>
                  @endif
                </td>
              </tr>
              <tr>
                <td class="col-4 trlabel ps-2">Customer:</td>
                <td class="col-8 p-1">
                  @if ($period->customer)
                    <a href="{{ route('portal.customers.show', encrypt($period->customer?->code)) }}" target="_blank">
                      <i class="ti ti-external-link"></i>
                      {{ $period->customer?->entry ?? '-' }}
                    </a>
                  @endif
                </td>
              </tr>
              <tr>
                <td class="col-4 trlabel ps-2">Description:</td>
                <td class="col-8 p-1">
                  {{ $period->description }}
                </td>
              </tr>
              @if($period->frequency == 'onetime')
              <tr>
                <td class="col-4 trlabel ps-2">Expected Date:</td>
                <td class="col-8 p-1">
                  {{ date('M d, Y', strtotime($period->expected_date)) }}
                </td>
              </tr>
              @else
              <tr>
                <td class="col-4 trlabel ps-2">Applicable Period:</td>
                <td class="col-8 p-1">
                  {{ date('M d, Y', strtotime($period->start_date)) }} -
                  {{ date('M d, Y', strtotime($period->end_date)) }}
                </td>
              </tr>
              @endif
              <tr>
                <td class="col-4 trlabel ps-2">Inflow Breakdown:</td>
                <td class="col-8 p-1">
                  <div class="row">
                    <div class="col-4 fw-bold">ID</div>
                    <div class="col-2 fw-bold">Status</div>
                    <div class="col-3 fw-bold">Expected Date</div>
                    <div class="col-3 fw-bold text-end pe-3">Amount</div>
                  </div>
                  <hr class="m-0 mt-0">
                  @foreach ($period->otherInflows as $ot)
                    <div class="row me-1">
                      <div class="col-4">
                        <a href="{{ route('portal.other-inflows.show', encrypt($ot->code)) }}" target="_blank">
                          <i class="ti ti-external-link"></i>
                          {{ $ot->code }}
                        </a>
                      </div>
                      <div class="col-2">
                        @switch($ot->latestStatus?->name)
                          @case('Draft')
                            <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">Draft</span>
                            @break
                          @case('Active')
                            <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">Ongoing</span>
                            @break
                          @case('Received')
                            <span class="badge badge-outline text-teal text-capitalize fw-normal fs-6">Completed</span>
                            @break
                          @default
                            <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
                        @endswitch
                      </div>
                      <div class="col-3">
                        {{ date('M d Y', strtotime($ot->expected_date)) }}
                      </div>
                      <div class="col-3 text-end">
                        {{ monefy($ot->total_expected_amt, getDocSymbol($ot)) }}
                      </div>
                    </div>
                  @endforeach
                  {{-- @foreach($period->items as $pri)
                    <div class="row me-1">
                      <div class="col-6">{{ $pri->inflow_item }}</div>
                      <div class="col-3">SD{{ $pri->code }}</div>
                      <div class="col-3 text-end">{{ monefy($pri->expected_amt, getDocSymbol($pri)) }}</div>
                    </div>
                  @endforeach --}}
                  <hr class="m-0 mt-0">
                  <div class="row me-1 my-1">
                    {{-- <div class="col-6"></div> --}}
                    <div class="col-9 fw-bold text-end">Total Amount Requested:</div>
                    <div class="col-3 fw-bold text-end" style="border-bottom-style: double;">
                      {{ monefy($period->grand_total, getDocSymbol($period)) }}
                    </div>
                  </div>
                </td>
              </tr>
              <tr>
                <td class="col-4 trlabel ps-2">Frequency:</td>
                <td class="col-8 p-1">
                  {{ ucfirst($period->period) }}
                </td>
              </tr>
              <tr>
                <td class="col-4 trlabel ps-2">Notes:</td>
                <td class="col-8 p-1">
                  {{ $period->notes }}
                </td>
              </tr>
              @if($period->actual_amt > 0)
                <tr>
                  <td class="col-4 trlabel ps-2">Actual Amount:</td>
                  <td class="col-8 p-1">
                    {{ monefy($period->actual_amt, getDocSymbol($period)) }}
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
                    <strong>{{ $period->creator?->full_name }}</strong>
                  </td>
                </tr>
              </table>
            </td>
            <td class="block p-2">
              <table>
                <tr>
                  <td>
                    <label class="form-label fs-5 mb-4">Status: </label>
                    <strong>{{ ucfirst($period->latestStatus->name) }}</strong>
                  </td>
                </tr>
              </table>
            </td>
            {{-- <td class="block p-2">
              <table>
                <tr>
                  <td>
                    <label class="form-label fs-5 mb-4">Received date: </label>
                    <strong>{{ $period->formattedReceivedDate }}</strong>
                  </td>
                </tr>
              </table>
            </td> --}}
          </tr>
        </table>
      </div>
      <div class="col-1"></div>
    </div>

    <div class="row d-flex justify-content-center text-center">
      @include('_partials.signatories.show-page', ['entry' => $period])
    </div>
  </div>
</div>
