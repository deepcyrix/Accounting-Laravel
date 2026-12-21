<form>
  @csrf
  <div class="d-flex my-3">
    <div class="col-auto ps-2">
      <div id="select-view" class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Bank Balance:</span>
        </span>
        <select class="sel-view tblr-input-round w-sel-bank" name="bank_options">
          @php
            $perspectives = [
              'includeUnreconciled' => 'Include Unreconciled Balance',
              'onlyReconciled' => 'Reconciled Balance Only'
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
            $selectedPeriod = request()->input('period', 'Annually');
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
        <input type="text" name="period_range" class="form-control" value="{{ request()->period_range ?? (now()->startOfYear()->format('m/d/Y') . ' - ' . now()->endOfYear()->format('m/d/Y')) }}" />
      </div>
    </div>
    <div class="col-auto ps-2">
      <button type="submit" id="generate-btn" class="btn btn-outline-info mb-2">
        <i class="ti ti-report icon"></i> Generate
      </button>
    </div>
  </div>
</form>

<div class="card pb-0 mb-0">
  <div class="card-body m-0">
    <div id="main-table-report" class="table-scroll">
      <table id="main-table-day" class="table table-responsive card-table table-vcenter text-nowrap datatable zero-configuration hover" style="width:100%">
        <thead>
          <tr>
            @php
              $headerFormats = [
                'daily' => 'M d',
                'weekly' => 'M d',
                'monthly' => 'M Y',
                'quarterly' => 'M Y',
                'annually' => 'Y'
            ];
            @endphp
            <th class="dtheader vheader-label text-center">
              <x-sortable-header column="bank_account" label="*Amounts in {{ getCurrencyCode() }}" />
            </th>
            @foreach($endOfRanges as $date)
              <th class="dtheader text-end">
                <x-sortable-header :column="$date" :label="date($headerFormats[$period] ?? 'M d', strtotime($date))" />
              </th>
            @endforeach
          </tr>
        </thead>
        <tbody>
          @foreach ($bankAccounts as $bankAccount)
              <tr>
                <th data-column="bank-account">
                  <a href="{{ route(userside().'.bank-transactions.index', encrypt($bankAccount->id)) }}"
                    target="_blank">
                    {{ $bankAccount->bank_filter }}
                  </a>
                  @php
                    $statuses = collect();
                    foreach($endOfRanges as $date){
                      $statuses->push($dayBalances[$date][$bankAccount->id]['account_status']);
                    }
                    $containsUnrecon = $statuses->contains(fn($status) => in_array($status, ['unreconciled']));
                  @endphp
                  @if($containsUnrecon)
                    <span class="text-primary">*</span>
                  @endif
                </th>
                @foreach($endOfRanges as $date)
                  @php
                    $status = $dayBalances[$date][$bankAccount->id]['status'];
                    // dump($bankAccount->id);
                  @endphp
                <td data-column="bank-ending" class="text-end">
                  @if ($dayBalances[$date][$bankAccount->id]['balance'] > 0)
                    <span class="{{ ($status === 'reconciled' || $status === 'beginning') ? '' : 'text-primary' }}">
                      {{ format2Dec($dayBalances[$date][$bankAccount->id]['balance']) }}
                    </span>
                    @if ($bankAccount->currency->iso_code !== 'PHP')
                      <br>
                      <span class="text-muted fw-normal fs-6">
                        <b>({{ $bankAccount->currency->iso_code }} {{ format2Dec($dayBalances[$date][$bankAccount->id]['converted_balance']) }})</b>
                      </span>
                    @endif
                  @else
                  @endif
                </td>
                @endforeach
              </tr>
          @endforeach
        </tbody>
        <tfoot>
          <tr class="">
            <th class="vheader-label text-muted me-3">Total</th>
            @foreach ($endOfRanges as $date)
                @php
                  $status = $totalBalances[$date]['status'];
                @endphp
                <td class="total fw-normal text-end" data-column="bank-ending">
                    <span class="{{ ($status === 'reconciled' || $status === 'beginning') ? '' : 'text-primary'}}">
                      <b>{{ format2Dec($totalBalances[$date]['total']) }}</b>
                    </span>
                </td>
            @endforeach
          </tr>
        </tfoot>
      </table>
    </div>
    <div class="cash-pos-legend text-end my-2"><span class="text-primary">*Pending Bank Recon</span></div>
  </div>
</div>