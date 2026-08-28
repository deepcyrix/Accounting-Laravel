<div id="rcff-report-table" class="row mt-3">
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
                  <x-sortable-header :column="$date" :label="date($headerFormats[$period], strtotime($date))" />
                </th>
              @endforeach
            </tr>
          </thead>
          <tbody class="text-end">
            @php
              $consoRowLabels = [
                'invoice_collection' => 'Actual Invoice Collections',
                'advance_collection' => 'Actual Advance Collections',
                'other_inflow' => 'Actual Other Inflows',
                'cash_inflow' => 'Actual Cash Inflows',
                'disbursement' => 'Actual Disbursements',
                'vat' => 'VAT Collections',
              ];
            @endphp
            {{-- Beginning Cash Balance Start --}}
            @if (request()->perspective == 'with_cash_balance_perspective')
              <tr class="text-primary fw-500">
                <th class="text-start">Cash Balance Beginning</th>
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
            @php
              $lessRendered = false;
            @endphp
            @foreach($rowOrder as $rowKey)
              @php
                $isDisbursementLike = in_array($rowKey, ['disbursement', 'vat']);
              @endphp
              @if($isDisbursementLike && ! $lessRendered)
                <tr class="sublabel text-start">
                  <th colspan="12" class="pb-1"><span class="fw-normal text-muted small pb-0"><i>Less</i></span></th>
                </tr>
                @php $lessRendered = true; @endphp
              @endif
              <tr @if($rowKey === 'cash_inflow') class="sub-total-print" style="border-top: 2px solid #8cb3cc;" @endif>
                <th class="text-primary text-start fw-normal">{{ $consoRowLabels[$rowKey] }}</th>
                @foreach($dateRanges as $date)
                  @php $value = $consoRowValues[$rowKey][$date] ?? 0; @endphp
                  @if($isDisbursementLike)
                    <td>@if($value > 0)({{ numReport($value) }})@endif</td>
                  @else
                    <td>{{ numReport($value) }}</td>
                  @endif
                @endforeach
              </tr>
            @endforeach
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
                      {{ moneyFormat($currentNet, true) }}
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