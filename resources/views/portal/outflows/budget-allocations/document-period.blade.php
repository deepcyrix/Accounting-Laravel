@push('styles')
    <style>
      #tbl-info {
          width: 100%;
          border-collapse: collapse;
          table-layout: fixed;
      }
      #tbl-info td {
          padding: 6px 10px;
          vertical-align: top;
      }
      #tbl-info td:nth-child(1) {
          width: 180px; 
          overflow-wrap: break-word;
      }
      #tbl-info td:nth-child(2) {
          white-space: normal;
          word-break: break-word;
          overflow-wrap: break-word;
      }
      .table-responsive {
          overflow-x: hidden !important;
      }

    </style>
@endpush
<div id="outflows-doc" class="doc-preview card border-0 mb-3">
  <div id="form-printable" class="card-body">
    @include('_partials.displays.org-info', ['organization' => $organization])

    <section id="doc-title">
      <h1 class="text-center">BUDGET ALLOCATION PERIOD</h1>
      <div id="doc-id" class="text-center mb-3"><strong>Allocation No. <u>{{ $period->code }}</u></strong></div>
    </section>

    <section id="prf-body" class="outflow-body px-5">
      <div class="table-responsive px-2">
        <table id="tbl-info" class="table-vcenter">
          <tbody>
            <tr class="row">
              <td class="col-3"><label class="form-label mb-0">Requested By:</label></td>
              <td class="col">{{ $period->requestor }}</td>
            </tr>
            {{-- <tr class="row">
              <td class="col-3"><label class="form-label mb-0">Request Date:</label></td>
              <td class="col">{{ date('M d, Y', strtotime($period->start_date)) }}</td>
            </tr>
            <tr class="row">
              <td class="col-3"><label class="form-label mb-0">Approximate Date:</label></td>
              <td class="col">{{ date('M d, Y', strtotime($period->end_date)) }}</td>
            </tr> --}}
            <tr class="row">
              <td class="col-3"><label class="form-label mb-0">Frequency:</label></td>
              <td class="col">{{ ucfirst($period->period) }}</td>
            </tr>
            @if ($period->period != 'onetime')
              <tr class="row">
                <td class="col-3"><label class="form-label mb-0">Applicable Period:</label></td>
                <td class="col">
                  {{ date('M d, Y', strtotime($period->start_date ?? date('M d, Y'))) }} -
                  {{ date('M d, Y', strtotime($period->end_date ?? date('M d, Y'))) }}
                </td>
              </tr>
            @endif
            <tr class="row">
              <td class="col-3"><label class="form-label mb-0">Purpose of Request:</label></td>
              <td class="col">{{ $period->purpose }}</td>
            </tr>
            <tr class="row">
              <td class="col-3"><label class="form-label mb-0">Payee Name:</label></td>
              <td class="col">{{ $period->vendor?->entry }}</td>
            </tr>
            <tr class="row">
              <td class="col-3"><label class="form-label mb-0">Expense Description and Breakdown:
                (as applicable)</label>
              </td>
              <td class="col">
                <div class="row px-2">
                  <table id="tbl-exp-breakdown" class="w-100">
                    <thead>
                      <tr>
                        <th>ID</th>
                        <th>Status</th>
                        <th>Approximate Date</th>
                        <th>Amount</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($period->budgetAllocations as $allocation)
                        <tr>
                          <td>
                            <a href="{{ route('portal.budget-allocations.show', encrypt($allocation->code)) }}" target="_blank">
                              <i class="ti ti-external-link"></i>
                              {{ $allocation->code }}
                            </a>
                          </td>
                          <td>
                            @switch($allocation->latestStatus?->name)
                              @case('Draft')
                                <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">Draft</span>
                                @break
                              @case('Active')
                                <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">Ongoing</span>
                                @break
                              @case('Processed')
                                <span class="badge badge-outline text-teal text-capitalize fw-normal fs-6">Completed</span>
                                @break
                              @case('Payment Request Initiated')
                                <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">Payment Request Initiated</span>
                                @break
                              @default
                                <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
                            @endswitch
                          </td>
                          <td>{{ date('M d Y', strtotime($allocation->approx_date)) }}</td>
                          <td class="text-end">{{ monefy($allocation->total_amt, getDocSymbol($allocation)) }}</td>
                        </tr>
                      @empty
                        <tr><td colspan="3" class="text-center">No expense breakdown</td></tr>
                      @endforelse
                    </tbody>
                  </table>
                  <div class="total-amt-req col-auto ms-auto pe-0 py-1">
                    <span class="pe-4">Total Amount Requested:</span>
                    <span id="prf-total-amt">{{ monefy($period->grand_total, getDocSymbol($period)) }}</span>
                  </div>
                </div>
              </td>
            </tr>
            <tr class="row">
              <td class="col-3"><label class="form-label mb-0">Status:</label></td>
              <td class="col">{{ ucfirst($period->latestStatus->name) }}</td>
            </tr>
            <tr class="row">
              <td class="col-3"><label class="form-label mb-0">Notes:</label></td>
              <td class="col">{{ $period->notes }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>
    <!--DOCUMENT STAMP COMPONENT -->
    @if (isset($viewType))
      @if ($viewType === 'pdf')
        @if(isset($include_document_stamp) && $include_document_stamp && $period->approvers)
          @include('_partials.displays.document-stamp', [
            'entity' => $period,
            'withReviewer' => true
          ])
        @endif
      @endif
    @else
      @if($period->approvers)
        @include('_partials.displays.document-stamp', [
          'entity' => $period,
          'withReviewer' => true
        ])
      @endif
    @endif
    <div class="row d-flex justify-content-center">
      @include('_partials.signatories.show-page', ['entry' => $period])
    </div>
  </div>
</div>
