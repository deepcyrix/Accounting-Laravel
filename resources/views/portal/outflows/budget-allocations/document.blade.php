
      <div id="outflows-doc" class="doc-preview card border-0 mb-3">
        <div id="form-printable" class="card-body">
          @include('_partials.displays.org-info', ['organization' => $organization])

          <section id="doc-title">
            <h1 class="text-center">BUDGET ALLOCATION FORM</h1>
            <div id="doc-id" class="text-center mb-3"><strong>Allocation No. <u>{{ $allocation->code }}</u></strong></div>
          </section>

          <section id="prf-body" class="outflow-body px-5">
            <div class="table-responsive px-2">
              <table id="tbl-info" class="table-vcenter">
                <tbody>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Requested By:</label></td>
                    <td class="col">{{ $allocation->requestor }}</td>
                  </tr>
                  @if ($allocation->isCategorySettings())
                    <tr class="row">
                      <td class="col-3"><label class="form-label mb-0">Categories:</label></td>
                      <td class="col">
                        @livewire('core.document.pdf-category-display', ['document' => $allocation])
                      </td>
                    </tr>
                  @endif
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Request Date:</label></td>
                    <td class="col">{{ date('M d, Y', strtotime($allocation->request_date)) }}</td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Approximate Date:</label></td>
                    <td class="col">{{ date('M d, Y', strtotime($allocation->approx_date)) }}</td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Frequency:</label></td>
                    <td class="col">{{ ucfirst($allocation->frequency) }}</td>
                  </tr>
                  @if ($allocation->frequency != 'onetime')
                    <tr class="row">
                      <td class="col-3"><label class="form-label mb-0">Applicable Period:</label></td>
                      <td class="col">
                        {{ date('M d, Y', strtotime($allocation->start_date ?? date('M d, Y'))) }} -
                        {{ date('M d, Y', strtotime($allocation->end_date ?? date('M d, Y'))) }}
                      </td>
                    </tr>
                  @endif
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Purpose of Request:</label></td>
                    <td class="col">{{ $allocation->purpose }}</td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Payee Name:</label></td>
                    <td class="col">{{ $allocation->payee?->entry }}</td>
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
                              <th>SD ID</th>
                              <th>Expense Item</th>
                              <th>Amount</th>
                            </tr>
                          </thead>
                          <tbody>
                            @forelse($allocation->allocationItems as $ai)
                            <tr>
                              <td>SD{{ $ai->code }}</td>
                              <td>{{ $ai->allocation_item }}</td>
                              <td class="text-end">{{ monefy($ai->approx_amt, getDocSymbol($ai)) }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center">No expense breakdown</td></tr>
                            @endforelse
                          </tbody>
                        </table>
                        <div class="total-amt-req col-auto ms-auto pe-0 py-1">
                          <span class="pe-4">Total Amount Requested:</span>
                          <span id="prf-total-amt">{{ monefy($allocation->total_amt, getDocSymbol($allocation)) }}</span>
                        </div>
                      </div>
                    </td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Status:</label></td>
                    <td class="col">{{ ucfirst($allocation->latestStatus->name) }}</td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Notes:</label></td>
                    <td class="col">{{ $allocation->notes }}</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </section>
          <!--DOCUMENT STAMP COMPONENT -->
          @if (isset($viewType))
            @if ($viewType === 'pdf')
              @if(isset($include_document_stamp) && $include_document_stamp && $allocation->approvers)
                @include('_partials.displays.document-stamp', [
                  'entity' => $allocation,
                  'withReviewer' => true
                ])
              @endif
            @endif
          @else
            @if($allocation->approvers)
              @include('_partials.displays.document-stamp', [
                'entity' => $allocation,
                'withReviewer' => true
              ])
            @endif
          @endif
          <div class="row d-flex justify-content-center">
            @include('_partials.signatories.show-page', ['entry' => $allocation])
          </div>
        </div>
      </div>