<form>
  @csrf
  <div class="d-flex my-3">
    <div class="col-auto">
      <div id="select-view" class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Select View:</span>
        </span>
        <select class="sel-view tblr-input-round w-sel-view" name="perspective">
          @php
            $perspectives = [
              'inflows_and_outflow_perspective' => 'Inflow & Outflow',
              'excluding_vat_perspective' => 'Excluding VAT',
              'with_cash_balance_perspective' => 'with Cash Balance Beginning & Ending'
            ];
            $selected = request()->perspective;
          @endphp

          @foreach($perspectives as $key => $value)
            <option value="{{ $key }}" {{ $selected == $key ? 'selected' : '' }}>{{ $value }}</option>
          @endforeach
        </select>
      </div>
    </div>
    {{-- <div class="col-auto ps-2" id="bank-options">
      <div id="select-view" class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Bank Balance:</span>
        </span>
        <select class="sel-view tblr-input-round w-sel-bank" name="bank_options">
          @php
            $perspectives = [
              'includeUnconfirmed' => 'Include Unconfirmed Balance',
              'onlyConfirmed' => 'Confirmed Balance Only'
            ];
            $selected = request()->bank_options;
          @endphp

          @foreach($perspectives as $key => $value)
            <option value="{{ $key }}" {{ $selected == $key ? 'selected' : '' }}>{{ $value }}</option>
          @endforeach
        </select>
      </div>
    </div> --}}
    <div class="col-auto ps-2">
      <div class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Period:</span>
        </span>
        <select id="select-period" name="period" class="form-select">
          @php
            $periods = ['Daily', 'Weekly', 'Monthly', 'Quarterly', 'Annually'];
            $selectedPeriod = request()->input('period');
          @endphp
          @foreach($periods as $periodx)
            <option {{ $selectedPeriod == $periodx ? 'selected' : '' }}>{{ $periodx }}</option>
          @endforeach
        </select>
      </div>
    </div>
    <div class="col-auto ps-2">
      <div class="input-icon range-date">
        <span class="input-icon-addon">
         <i class="ti ti-calendar"></i>
        </span>
        <input type="text" name="period_range" class="form-control" value="{{ request()->period_range }}" />
      </div>
    </div>
    <div class="col-auto ps-2">
      <button type="submit" id="generate-btn" class="btn btn-outline-info mb-2">
        <i class="ti ti-report icon"></i> Generate
      </button>
    </div>
  </div>
</form>

<div id="rcff-report-table" class="row">
  <div class="col-lg-12">
    <div class="d-flex mb-3">
      <h3 class="fw-normal">Cash Flow Summary (Inflow & Outflow)</h3>
    </div>
    <div class="card mb-4">
      <div class="table-responsive">
        <table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
          <thead style="background-color: white">
            <tr class="text-end">
              <th class="dtheader"></th>
              @php
                $headerFormats = [
                  'daily' => 'M d',
                  'weekly' => 'M d',
                  'monthly' => 'M Y',
                  'quarterly' => 'M Y',
                  'annually' => 'Y'
              ];
              @endphp
              @foreach($dateRanges as $date)
                <th class="dtheader">
                  {{ date($headerFormats[$period], strtotime($date)) }}
                </th>
              @endforeach
            </tr>
          </thead>
          <tbody class="text-end">
            {{-- Beginning Cash Balance Start --}}
            @if (request()->perspective == 'with_cash_balance_perspective')
              <tr class="text-primary fw-500">
                <th class="text-start">Cash Balance Beginning</i></th>
                @foreach($dateRanges as $date)
                  <td>{{ numReport($beginnings[$date]) }}</td>
                @endforeach
              </tr>
              <tr class="sublabel text-start">
                <th class="pb-1"><span class="fw-normal text-muted small"><i>Additions to Cash</i></span></th>
                @foreach($dateRanges as $date)
                  <td></td>
                @endforeach
              </tr>
            @endif
            {{-- Beginning Cash Balance End --}}
            <tr>
              <th class="text-primary text-start fw-normal"> Actual Invoice Collections</th>
              @foreach($dateRanges as $date)
                <td>{{ numReport($actual_invoice_collection[$date]) }}</td>
              @endforeach
            </tr>
            <tr>
              <th class="text-primary text-start fw-normal">Actual Other Inflows</th>
              @foreach($dateRanges as $date)
                <td>{{ numReport($actual_other_inflows[$date]) }}</td>
              @endforeach
            </tr>
            <tr class="sub-total-print" style="border-top: 2px solid #8cb3cc;">
              <th class="text-primary text-start">Actual Cash Inflows</th>
              @foreach($dateRanges as $date)
                <td>{{ numReport($sumActualInflows[$date]) }}</td>
              @endforeach
              <tr class="sublabel text-start">
                <th colspan="12" class="pb-1"><span class="fw-normal text-muted small pb-0"><i>Less</i></span></th>
              </tr>
              <tr>
                <th class="text-primary text-start">Actual Disbursements</th>
                @foreach($dateRanges as $date)
                  @if($disbursements[$date] > 0)
                    <td>({{ numReport($disbursements[$date]) }})</td>
                  @else
                    <td></td>
                  @endif
                @endforeach
              </tr>
              @if(request()->perspective == 'excluding_vat_perspective')
                <tr>
                  <th class="text-primary text-start">VAT Collections</th>
                  @foreach($dateRanges as $date)
                    @if($vat_collections[$date] > 0)
                      <td>({{ numReport($vat_collections[$date]) }})</td>
                    @else
                      <td></td>
                    @endif
                  @endforeach
                </tr>
              @endif
            </tr>
          </tbody>
          <tfoot class="ar-totals-footer text-end">
            <tr>
              <th class="subheader fs-5 text-start">
                Net Cash Flow <span class="text-green">Increase </span>/<span class="text-pink"> Decrease</span>
              </th>
              @foreach($dateRanges as $index => $date)
                @php
                  $currentNet = $net_cash_flow[$date];
                  $previousNet = $index > 0 ? $net_cash_flow[$dateRanges[$index - 1]] : null;
                  $isPositive = $currentNet > 0;
                  $isIncrease = $previousNet === null || $currentNet >= $previousNet;
                  $textClass = $isPositive ? ($isIncrease ? 'text-green' : 'text-pink') : ($currentNet == 0 ? 'text-yellow' : 'text-pink');
                @endphp

                <td class="ar-total fw-bold">
                  <span class="{{ $textClass }}">
                    @if($isPositive)
                      {{ $isPositive ? numReport($currentNet) : '(' . numReport($currentNet) . ')' }}
                    @else
                      {{ numReport($currentNet) }}
                    @endif
                  </span>
                </td>
              @endforeach
            </tr>
            {{-- Ending Balance Start --}}
            @if (request()->perspective == 'with_cash_balance_perspective')
              <tr class="text-primary fw-500">
                <th class="text-start">Cash Balance Ending</i></th>
                @foreach($dateRanges as $date)
                  <td class="text-end">{{ numReport($endings[$date]) }}</td>
                @endforeach
              </tr>
            @endif
            {{-- Ending Balance End --}}
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</div>

@push('scripts')
@endpush