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
              'p1' => 'Inflow & Outflow',
              'p2' => 'Excluding VAT',
              'p3' => 'with Cash Balance Beginning & Ending'
            ];
            $selected = request()->perspective;
          @endphp

          @foreach($perspectives as $key => $value)
            <option value="{{ $key }}" {{ $selected == $key ? 'selected' : '' }}>{{ $value }}</option>
          @endforeach
        </select>
      </div>
    </div>
    <div class="col-auto ps-2" id="bank-options">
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
    </div>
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
    @switch(request()->perspective)
      @case('p2')
        <div class="pb-2"><h3 class="fw-normal">Cash Flow Summary (Excluding VAT)</h3></div>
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
                    <th class="dtheader">{{ date($headerFormats[$period] ?? 'M d', strtotime($date)) }}</th>
                  @endforeach
                </tr>
              </thead>
              <tbody class="text-end">
                <tr>
                  <th class="text-primary text-start fw-normal"> Actual Invoice Collections</th>
                  @foreach($dateRanges as $date)
                    <td>{{ numReport($ch[$date]) }}</td>
                  @endforeach
                </tr>
                <tr>
                  <th class="text-primary text-start fw-normal">Actual Other Inflows</th>
                  @foreach($dateRanges as $date)
                    <td>{{ numReport($ot[$date]) }}</td>
                  @endforeach
                </tr>
                <tr class="sub-total-print" style="border-top: 2px solid #8cb3cc;">
                  <th class="text-primary text-start">Actual Cash Inflows</th>
                  @foreach($dateRanges as $date)
                    <td>{{ numReport($totalCash[$date]) }}</td>
                  @endforeach
                <tr class="sublabel text-start">
                  <th colspan="12" class="pb-1"><span class="fw-normal text-muted small"><i>Less</i></span></th>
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
                <tr>
                  <th class="text-primary text-start">VAT Collections</th>
                  @foreach($dateRanges as $date)
                    @if($vr[$date] > 0)
                    <td>({{ numReport($vr[$date]) }})</td>
                    @else
                    <td></td>
                    @endif
                  @endforeach
                </tr>
              </tbody>
              <tfoot class="ar-totals-footer text-end">
                <tr>
                  <th class="subheader text-start py-2" style="font-size:0.95em">
                    Net Cash Flow Available for Working Capital <br />
                    <span class="text-green">Increase </span>/<span class="text-pink"> Decrease</span>
                  </th>
                  @foreach($dateRanges as $index => $date)
                    @php
                      $currentNet = $net[$date];
                      $previousNet = $index > 0 ? $net[$dateRanges[$index - 1]] : null;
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
              </tfoot>
            </table>
          </div>
        </div>
      @break
      @case('p3')
        <div><h3 class="fw-normal">Cash Flow Summary (with Cash Balance Beginning & Ending)</h3></div>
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
                    <th class="dtheader">{{ date($headerFormats[$period] ?? 'M d', strtotime($date)) }}</th>
                  @endforeach
                </tr>
              </thead>
              <tbody class="text-end">
                <tr class="text-primary fw-500">
                  <th class="text-start">Cash Balance Beginning</i></th>
                  @foreach($dateRanges as $date)
                    <td>{{ numReport($beginnings[$date]) }}</td>
                  @endforeach
                </tr>
                <tr class="sublabel text-start">
                  <th colspan="8" class="pb-1"><span class="fw-normal text-muted small"><i>Additions to Cash</i></span></th>
                </tr>
                <tr>
                  <th class="text-primary text-start fw-normal"> Actual Invoice Collections</th>
                  @foreach($dateRanges as $date)
                    <td>{{ numReport($ch[$date]) }}</td>
                  @endforeach
                </tr>
                <tr>
                  <th class="text-primary text-start fw-normal">Actual Other Inflows</th>
                  @foreach($dateRanges as $date)
                    <td>{{ numReport($ot[$date]) }}</td>
                  @endforeach
                </tr>
                <tr class="sub-total-print" style="border-top: 2px solid #8cb3cc;">
                  <th class="text-primary text-start">Actual Cash Inflows</th>
                  @foreach($dateRanges as $date)
                    <td>{{ numReport($totalCash[$date]) }}</td>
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
                </tr>
              </tbody>
              <tbody class="text-end">
                <tr>
                  <th class="subheader fs-5 text-start">
                    Net Cash Flow <span class="text-green">Increase </span>/<span class="text-pink"> Decrease</span>
                  </th>
                  @foreach($dateRanges as $index => $date)
                    @php
                      $currentNet = $net[$date];
                      $previousNet = $index > 0 ? $net[$dateRanges[$index - 1]] : null;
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
                  {{-- @foreach($dateRanges as $index => $date)
                    <td class="ar-total fw-bold">
                        @if($net[$date] > 0)
                          <span class="{{ ($index == 0 || ($index > 0 && $net[$date] > $net[$dateRanges[$index - 1]])) ? 'text-green' : 'text-pink' }}">
                              {{ numReport($net[$date]) }}
                          </span>
                        @else
                          <span class="text-yellow">
                            {{ numReport($net[$date]) }}
                        </span>
                        @endif
                    </td>
                  @endforeach --}}
                </tr>
              </tbody>
              <tfoot>
                <tr class="text-primary fw-500">
                  <th class="text-start">Cash Balance Ending</i></th>
                  @foreach($dateRanges as $date)
                    <td class="text-end">{{ numReport($endings[$date]) }}</td>
                  @endforeach
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
      @break
      @default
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
                    <th class="dtheader">{{ date($headerFormats[$period], strtotime($date)) }}</th>
                  @endforeach
                </tr>
              </thead>
              <tbody class="text-end">
                <tr>
                  <th class="text-primary text-start fw-normal"> Actual Invoice Collections</th>
                  @foreach($dateRanges as $date)
                    <td>{{ numReport($ch[$date]) }}</td>
                  @endforeach
                </tr>
                <tr>
                  <th class="text-primary text-start fw-normal">Actual Other Inflows</th>
                  @foreach($dateRanges as $date)
                    <td>{{ numReport($ot[$date]) }}</td>
                  @endforeach
                </tr>
                <tr class="sub-total-print" style="border-top: 2px solid #8cb3cc;">
                  <th class="text-primary text-start">Actual Cash Inflows</th>
                  @foreach($dateRanges as $date)
                    <td>{{ numReport($totalCash[$date]) }}</td>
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
                </tr>
              </tbody>
              <tfoot class="ar-totals-footer text-end">
                <tr>
                  <th class="subheader fs-5 text-start">
                    Net Cash Flow <span class="text-green">Increase </span>/<span class="text-pink"> Decrease</span>
                  </th>
                  @foreach($dateRanges as $index => $date)
                    @php
                      $currentNet = $net[$date];
                      $previousNet = $index > 0 ? $net[$dateRanges[$index - 1]] : null;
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
              </tfoot>
            </table>
          </div>
        </div>
      @break
    @endswitch
  </div>
</div>

@push('scripts')
<script>
  $(document).ready(function() {
    function toggleBankOptions() {
      if ($('select[name="perspective"]').val() === 'p3') {
        $('#bank-options').show();
      } else {
        $('#bank-options').hide();
      }
    }

    // Initial check on page load
    toggleBankOptions();

    $('select[name="perspective"]').change(function() {
      toggleBankOptions();
    });
  });
</script>
@endpush