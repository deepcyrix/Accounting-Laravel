      @push('styles')
        <style>
          #tbl-info {
              table-layout: fixed;
              width: 100%;
          }

          #tbl-info td {
              vertical-align: top;
              word-break: break-word;
              white-space: normal;
          }

          .card-table.table-responsive {
              overflow-x: hidden !important;
          }
    </style>
     @endpush

        <div id="outflows-doc" class="doc-preview card border-0 mb-3">
          <div id="form-printable" class="card-body">
              @include('_partials.displays.org-info', ['organization' => $organization])
            <section id="doc-title">
              <h1 class="text-center">PROJECT CASH ADVANCE FORM</h1>
              <div id="doc-id" class="text-center mb-3">
                <strong>PCALF No. <u>{{ $advanceEntry->code }}</u></strong>
                </div>
            </section>

            <section id="calf-body" class="outflow-body px-5 mb-3">
              <div class="table-responsive px-2">
                <table id="tbl-info" class="table-vcenter w-100">
                  <tbody>
                    @if ($advanceEntry->code_optional)
                      <tr class="row">
                        <td class="col-3"><label class="form-label mb-0">Reference Code:</label></td>
                        <td class="col">{{ $advanceEntry->code_optional ?? '-' }}</td>
                      </tr>
                    @endif
                    <tr class="row">
                      <td class="col-3"><label class="form-label mb-0">Project Name:</label></td>
                      <td class="col">{{ $advanceEntry->project?->name }}</td>
                        </tr>
                    <tr class="row">
                      <td class="col-3"><label class="form-label mb-0">Requested By:</label></td>
                      <td class="col">{{ $advanceEntry->requestor }}</td>
                        </tr>
                    <tr class="row">
                      <td class="col-3"><label class="form-label mb-0">Request Date:</label></td>
                      <td class="col">{{ date('M d, Y', strtotime($advanceEntry->request_date)) }}</td>
                        </tr>
                    <tr class="row">
                      <td class="col-3"><label class="form-label mb-0">Purpose of Request:</label></td>
                      <td class="col">{{ $advanceEntry->purpose }}</td>
                        </tr>
                    <tr class="row">
                      <td class="col-3"><label class="form-label mb-0">Budget Amount:</label></td>
                      <td class="col">{{ monefy($advanceEntry->budget_amt, getDocSymbol($advanceEntry)) }}</td>
                        </tr>
                        @if($advanceEntry->actual_amt > 0)
                    <tr class="row">
                      <td class="col-3"><label class="form-label mb-0">Actual Amount:</label></td>
                      <td class="col">{{ monefy($advanceEntry->actual_amt, getDocSymbol($advanceEntry)) }}</td>
                          </tr>
                    <tr class="row">
                      <td class="col-3"><label class="form-label mb-0">(Over)/Under:</label></td>
                      <td class="col">
                              @if($advanceEntry->variance_value < 0)
                                <span class="text-danger"><i class="ti ti-arrow-narrow-up me-1"></i>({{ monefy(abs($advanceEntry->variance_value), getDocSymbol($advanceEntry)) }}) For Reimbursement</span>
                              @elseif($advanceEntry->variance_value > 0)
                                <span class="text-success"><i class="ti ti-arrow-narrow-down me-1"></i>({{ monefy(abs($advanceEntry->variance_value), getDocSymbol($advanceEntry)) }}) For Return</span>
                              @else
                                -
                              @endif
                            </td>
                          </tr>
                        @endif
                      </tbody>
                    </table>
                  </div>
            </section>

            @if($advanceEntry->projectBudgetItems()->count() > 0 && $advanceEntry->latestStatus->name != 'liquidated')
              <section id="doc-title">
                <h1 class="text-center">BUDGET BREAKDOWN</h1>
              </section>

              <section id="prf-body" class="outflow-body px-5">
                <div class="card-table table-responsive px-2">
                  <table class="table-bordered table-vcenter w-100">
                    <thead>
                      <tr>
                        <th class="p-2">ID</th>
                        <th class="p-2">Budget Item</th>
                        <th class="p-2 text-center">Budget Amount</th>
                        <th class="p-2">Purpose</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($advanceEntry->projectBudgetItems as $lq)
                      <tr>
                        <td class="p-2">SD{{ $lq->code }}</td>
                        <td class="p-2">{{ $lq->budget_item }}</td>
                        <td class="p-2 text-center">{{ monefy($lq->budget_amt, getDocSymbol($lq)) }}</td>
                        <td class="p-2">{{ $lq->purpose }}</td>
                      </tr>
                      @empty
                      <tr><td colspan="4" class="text-center">No budget breakdown</td></tr>
                      @endforelse
                      @if ($advanceEntry->projectBudgetItems->count() > 0)
                        <tr>
                          <td class="p-2" colspan="2"><b>Total</b></td>
                          <td class="p-2 text-center" colspan="2">
                            <b>{{ format2Dec($advanceEntry->projectBudgetItems->sum('budget_amt')) }}</b>
                          </td>
                        </tr>
                      @endif
                    </tbody>
                  </table>
                </div>
              </section>
            @endif

            <section class="outflow-body px-5 mt-3">
              @if($advanceEntry->actual_amt > 0)
                <div id="liquidation-form">
                  <!-- Liquidation Breakdown Start -->
                  <div class="row mt-3">
                    <div class="col-3">
                    </div>
                    <section id="doc-title">
                      <h1 class="text-center">LIQUIDATION BREAKDOWN</h1>
                    </section>
                    <div class="col-3">
                    </div>
                  </div>
                  <div class="row mb-3">
                    <div class="col-1"></div>
                    <div class="col-10">
                      <div class="card-table table-responsive">
                        <table class="table table-bordered table-vcenter" style="border-color:black;">
                          <tbody>

                          </tbody>
                        </table>
                      </div>
                    </div>
                    <div class="col-1"></div>
                  </div>

                  <div class="row mb-3">
                    <div class="col-1"></div>
                    <div class="col-10">
                      <div class="card-table table-responsive">
                        <ol>
                          @foreach($advanceEntry->liquidations as $lq)
                          <li>
                            <strong>Budget Item:</strong> {{ $lq->budget_item }}<br>
                            <strong>Purpose:</strong> {{ $lq->purpose }}<br>
                            <strong>Supplier:</strong> {{ $lq->supplier }}<br>
                            <strong>Date:</strong> {{ date('M d Y', strtotime($lq->date)) }}<br>
                            <strong>Budget Amount:</strong> {{ monefy($lq->budget_amt, getDocSymbol($lq)) }}<br>
                            <strong>Actual Amount:</strong> {{ monefy($lq->actual_amt, getDocSymbol($lq)) }}<br>
                            <strong>(Over)/Under Budget:</strong>
                            @if($lq->variance_value < 0)
                              <span class="text-danger"><i class="ti ti-arrow-narrow-up me-1"></i>({{ monefy(abs($lq->variance_value), getDocSymbol($lq)) }})</span>
                            @elseif($lq->variance_value > 0)
                              <span class="text-success"><i class="ti ti-arrow-narrow-down me-1"></i>({{ monefy(abs($lq->variance_value), getDocSymbol($lq)) }})</span>
                            @else
                              -
                            @endif
                            <br>
                            <strong>Ref No:</strong> {{ $lq->ref_no }}<br>
                            <strong>Project:</strong>
                            @if ($lq->project)
                              <span class="badge badge-outline text-primary text-capitalize">
                                {{ ucwords(str_replace('_', ' ', $lq->project?->name)) }}
                              </span>
                            @else
                              <span class="badge badge-outline text-danger text-capitalize">
                                Missing Project
                              </span>
                            @endif
                            <br>
                            <strong>VAT Category:</strong>
                            <span class="badge badge-outline text-primary text-capitalize">
                              {{ ucwords(str_replace('_', ' ', $lq->vat_category)) }}
                            </span>
                            <br>
                            <strong>Deductibility:</strong>
                            <span class="badge badge-outline text-primary text-capitalize">
                              {{ ucwords(str_replace('_', ' ', $lq->deductibility)) }}
                            </span>
                            <br>
                            <strong>SD ID:</strong> SD{{ $lq->code }}<br>
                          </li>
                          @endforeach
                        </ol>
                      </div>
                    </div>
                    <div class="col-1"></div>
                  </div>
                  <!-- Liquidation Breakdown End -->

                  <!-- CALF Validation Start -->
                  @if($advanceEntry->variance_value != 0)
                    @livewire('outflows.cash-advance.calf-validation', ['advanceEntry' => $advanceEntry, 'type' => 'pca'])
                  @endif
                  <!-- CALF Validation End -->


                  <!-- Liquidation Attachments Start -->

                  <!-- Uploaded File -->
                  @php
                    $hasAttachments = $advanceEntry->liquidations->some(function ($item) {
                      return $item->attachments->contains(fn($a) => !empty($a->attachment));
                    });
                  @endphp

                  @if ($hasAttachments)
                    <div class="row mt-3 pagebreak">
                      <div class="col-3">
                      </div>
                      <section id="doc-title">
                        <h1 class="text-center">LIQUIDATION ATTACHMENTS</h1>
                      </section>
                      <div class="col-3">
                      </div>
                    </div>

                    <div class="row mt-3 mb-3">

                      <div class="col-1"></div>
                      <div class="col-10">
                        @foreach ($advanceEntry->liquidations as $lq)
                          @php
                            $attachments = $lq->attachments;
                          @endphp

                          @if(count($attachments) > 0)
                            @include('_partials.attachment-display', ['model' => $lq, 'type' => 'uploaded-file'])
                          @endif
                        @endforeach
                      </div>
                      <div class="col-1"></div>

                    </div>
                  @endif

                  <!-- Document Link -->
                  @php
                    $hasDocLink = $advanceEntry->liquidations->some(function ($item) {
                      return $item->attachments->contains(fn($a) => !empty($a->document_link));
                    });
                  @endphp

                  @if ($hasDocLink)
                    <div class="row mt-3 pagebreak">
                      <div class="col-3">
                      </div>
                      <div class="col-6 text-center">
                        <h1 style="font-weight:800">LIQUIDATION ALTERNATIVE DOC REFERENCE LINK</h1>
                      </div>
                      <div class="col-3">
                      </div>
                    </div>
                    <div class="row mt-3 mb-3">
                      <div class="col-1"></div>
                      <div class="col-10">
                        @foreach ($advanceEntry->liquidations as $item)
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

                  <!-- Liquidation Attachments End -->
                </div>
              @endif
            </section>
            <!--DOCUMENT STAMP COMPONENT -->
            @if (isset($viewType))
              @if ($viewType === 'pdf')
                @if(isset($include_document_stamp) && $include_document_stamp && $advanceEntry->approvers)
                  @include('_partials.displays.document-stamp', [
                    'entity' => $advanceEntry,
                    'withReviewer' => true
                  ])
                @endif
              @endif
            @else
              @if($advanceEntry->approvers)
                @include('_partials.displays.document-stamp', [
                  'entity' => $advanceEntry,
                  'withReviewer' => true
                ])
              @endif
            @endif

            @include('_partials.signatories.show-page', ['entry' => $advanceEntry])
            </div>
          </div>
        </div>
