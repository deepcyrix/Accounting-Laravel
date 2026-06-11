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
      <div class="input-icon range-date">
        <span class="input-icon-addon">
        <i class="ti ti-calendar"></i>
        </span>
        <input id="report-date" type="text" name="reportDate" class="form-control pull-right" value="{{ request()->reportDate ?? date('M d, Y') }}" />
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
            <th class="dtheader vheader-label text-center">Bank Account Number</th>
            <th class="dtheader vheader-label text-center">Bank Account Purpose</th>
            <th class="dtheader vheader-label text-center">{{ date('M d Y', strtotime($reportDate)) }}</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($bankAccounts as $bankAccount)
            <tr class="text-center">
              <!-- Bank Account Number -->
              <th data-column="bank-account">
                <a href="{{ route(userside().'.bank-transactions.index', encrypt($bankAccount->id)) }}"
                  target="_blank">
                  {{ $bankAccount->bank_filter }}
                </a>
                @php
                  $statuses = collect();
                  $statuses->push($dayBalances[$bankAccount->id]['account_status']);
                  $containsUnrecon = $statuses->contains(fn($status) => in_array($status, ['unreconciled']));
                @endphp
                @if($containsUnrecon)
                  <span class="text-primary">*</span>
                @endif
              </th>
              <!-- Bank Account Purpose -->
              <td class="wrap-requestor">
                {{ $bankAccount->description }}
              </td>
              <!-- Bank Account Balance -->
              @php
                $status = $dayBalances[$bankAccount->id]['status'];
              @endphp
              <td data-column="bank-ending">
                <span class="{{ ($status === 'reconciled' || $status === 'beginning') ? '' : 'text-primary'}}">
                  @if ($dayBalances[$bankAccount->id]['balance'] > 0)
                    {{ format2Dec($dayBalances[$bankAccount->id]['balance']) }}
                  @else
                  @endif
                </span>
                @if ($bankAccount->currency->iso_code !== 'PHP')
                  <br>
                  <span class="text-muted fw-normal fs-6">
                    <b>({{ $bankAccount->currency->iso_code }} {{ format2Dec($dayBalances[$bankAccount->id]['converted_balance']) }})</b>
                  </span>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
        <tfoot>
          <tr class="">
            <th class="vheader-label text-muted me-3 text-end" colspan="2">Total</th>
              @php
                $status = $totalBalances['status'];
              @endphp
              <td class="total fw-normal text-center" data-column="bank-ending">
                  <span class="{{ ($status === 'reconciled' || $status === 'beginning') ? '' : 'text-primary'}}">
                    <b>{{ format2Dec($totalBalances['total']) }}</b>
                  </span>
              </td>
          </tr>
        </tfoot>
      </table>
    </div>
    <div class="cash-pos-legend text-end my-2"><span class="text-primary">*Pending Bank Recon</span></div>
    <div class="cash-pos-legend text-end my-2"><span class="text-muted">Amounts in PHP</span></div>
  </div>
</div>
