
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
            <h1 class="text-center">CASH ADVANCE FORM</h1>
            <div id="doc-id" class="text-center mb-3">
              <strong>CALF No. <u>{{ $advanceEntry->code }}</u></strong>
            </div>
          </section>

          <section id="calf-body" class="outflow-body px-5 mb-5">
            <div class="card-table table-responsive px-2">
              <table id="tbl-info" class="table table-vcenter w-100">
                <tbody>
                  @if ($advanceEntry->code_optional)
                    <tr class="row">
                      <td class="col-3"><label class="form-label mb-0">Reference Code:</label></td>
                      <td class="col">{{ $advanceEntry->code_optional ?? '-' }}</td>
                    </tr>
                  @endif
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Requested By:</label></td>
                    <td class="col">{{ $advanceEntry->requestor }}</td>
                  </tr>
                  @if ($advanceEntry->isCategorySettings())
                    <tr class="row">
                      <td class="col-3"><label class="form-label mb-0">Categories:</label></td>
                      <td class="col">
                        @livewire('core.document.pdf-category-display', ['document' => $advanceEntry])
                      </td>
                    </tr>
                  @endif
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

          @if($advanceEntry->cashAdvanceBudgetItems->count() > 0 && $advanceEntry->latestStatus?->name != 'liquidated')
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
                    @forelse($advanceEntry->cashAdvanceBudgetItems as $item)
                    <tr>
                      <td class="p-2">SD{{ $item->code }}</td>
                      <td class="p-2">{{ $item->budget_item }}</td>
                      <td class="p-2 text-center">{{ monefy($item->budget_amt, getDocSymbol($item)) }}</td>
                      <td class="p-2">{{ $item->purpose }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center">No budget breakdown</td></tr>
                    @endforelse
                    @if ($advanceEntry->cashAdvanceBudgetItems->count() > 0)
                      <tr>
                        <td class="p-2" colspan="2"><b>Total</b></td>
                        <td class="p-2 text-center" colspan="2">
                          <b>{{ format2Dec($advanceEntry->cashAdvanceBudgetItems->sum('budget_amt')) }}</b>
                        </td>
                      </tr>
                    @endif
                  </tbody>
                </table>
              </div>
            </section>
          @endif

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

  @if ($advanceEntry->liquidations->count() > 0)
    <div id="liquidation-doc" class="doc-preview card border-0 mb-3">
      <div class="card-body">
        @include('_partials.displays.org-info', ['organization' => $organization])

        <section id="doc-title">
          <h1 class="text-center">Liquidation Breakdown</h1>
          <div id="doc-id" class="text-center mb-3">
            <strong>CALF No. <u>{{ $advanceEntry->code }}</u></strong>
          </div>
        </section>

        <!-- Liquidation Breakdown Start -->

        <section class="liquidation-body px-5">
          <div class="card-table table-responsive">
            <table class="table table-bordered table-vcenter table-sm" style="border-color:black; font-size: 0.85rem;">
              <thead class="table-light">
                <tr>
                  <th class="p-1" style="width: 5%;">NO.</th>
                  <th class="p-1" style="width: 15%;">SUPPLIER</th>
                  <th class="p-1" style="width: 15%;">DESCRIPTION</th>
                  <th class="p-1" style="width: 10%;">DATE</th>
                  <th class="p-1" style="width: 12%; text-align: center;">BUDGET</th>
                  <th class="p-1" style="width: 12%; text-align: center;">ACTUAL</th>
                  <th class="p-1" style="width: 10%; text-align: center;">VARIANCE</th>
                  <th class="p-1" style="width: 11%;">REF NO.</th>
                </tr>
              </thead>
              <tbody>
                @forelse($advanceEntry->liquidations as $index => $lq)
                  <tr>
                    <td class="p-1">{{ $index + 1 }}</td>
                    <td class="p-1" style="word-break: break-word;">{{ $lq->supplier }}</td>
                    <td class="p-1" style="word-break: break-word;">
                      <strong>{{ $lq->budget_item }}</strong><br>
                      <small class="text-muted">{{ $lq->purpose }}</small>
                    </td>
                    <td class="p-1" style="font-size: 0.8rem;">{{ date('M d, Y', strtotime($lq->date)) }}</td>
                    <td class="p-1 text-center" style="font-size: 0.8rem;">{{ monefy($lq->budget_amt, getDocSymbol($lq)) }}</td>
                    <td class="p-1 text-center" style="font-size: 0.8rem;">{{ monefy($lq->actual_amt, getDocSymbol($lq)) }}</td>
                    <td class="p-1 text-center" style="font-size: 0.8rem;">
                      @if($lq->variance_value < 0)
                        <span class="text-danger">(<i class="ti ti-arrow-narrow-up"></i> {{ monefy(abs($lq->variance_value), getDocSymbol($lq)) }})</span>
                      @elseif($lq->variance_value > 0)
                        <span class="text-success">(<i class="ti ti-arrow-narrow-down"></i> {{ monefy(abs($lq->variance_value), getDocSymbol($lq)) }})</span>
                      @else
                        -
                      @endif
                    </td>
                    <td class="p-1" style="font-size: 0.8rem;">{{ $lq->ref_no }}</td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="8" class="text-center p-3">No liquidation records available</td>
                  </tr>
                @endforelse
                @if($advanceEntry->liquidations->count() > 0)
                  <tr class="table-light fw-bold">
                    <td colspan="4" class="p-1 text-end">TOTAL:</td>
                    <td class="p-1 text-center">{{ monefy($advanceEntry->liquidations->sum('budget_amt'), getDocSymbol($advanceEntry)) }}</td>
                    <td class="p-1 text-center">{{ monefy($advanceEntry->liquidations->sum('actual_amt'), getDocSymbol($advanceEntry)) }}</td>
                    <td class="p-1 text-center">
                      @if($advanceEntry->liquidations->sum('variance_value') < 0)
                        <span class="text-danger"><i class="ti ti-arrow-narrow-up me-1"></i>({{ monefy(abs($advanceEntry->liquidations->sum('variance_value')), getDocSymbol($advanceEntry)) }})</span>
                      @elseif($advanceEntry->liquidations->sum('variance_value') > 0)
                        <span class="text-success"><i class="ti ti-arrow-narrow-down me-1"></i>({{ monefy(abs($advanceEntry->liquidations->sum('variance_value')), getDocSymbol($advanceEntry)) }})</span>
                      @else
                        -
                      @endif
                    </td>
                    <td class="p-1"></td>
                  </tr>
                @endif
              </tbody>
            </table>
          </div>
        </section>

        <!-- Liquidation Breakdown End -->

        <section class="outflow-body px-5 mt-3">
          <!-- Liquidation Attachments Start -->

          <!-- CALF Validation Start -->
            @if($advanceEntry->variance_value != 0)
              @livewire('outflows.cash-advance.calf-validation', ['advanceEntry' => $advanceEntry, 'type' => 'ca'])
            @endif
          <!-- CALF Validation End -->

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
        </section>
      </div>
    </div>
  @endif
