<form>
  @csrf
  <div class="d-flex my-3">
    <div class="col-auto">
      <div id="select-inv" class="input-group mb-2">
        <span class="input-group-text">
          <span class="subheader">Select Vouchers to View:</span>
        </span>
        <select class="form-select" name="select_vouchers" id="select_vouchers">
          <option value=""
          {{ request()->select_vouchers == '' ? 'selected' : '' }}>
            All
          </option>
          <option value="cashVouchers"
          {{ request()->select_vouchers == 'cashVouchers' ? 'selected' : '' }}>
            Cash Voucher
          </option>
          <option value="checkVouchers"
          {{ request()->select_vouchers == 'checkVouchers' ? 'selected' : '' }}>
            Check Voucher
          </option>
          <option value="pettyCashVouchers"
          {{ request()->select_vouchers == 'pettyCashVouchers' ? 'selected' : '' }}>
            Petty Cash Voucher
          </option>
          <option value="telexVouchers"
          {{ request()->select_vouchers == 'telexVouchers' ? 'selected' : '' }}>
            Telex Voucher
          </option>
          <option value="disbursementVouchers"
          {{ request()->select_vouchers == 'disbursementVouchers' ? 'selected' : '' }}>
            Disbursement Voucher
          </option>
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
    <div class="d-flex mb-3">
      <h3 class="fw-normal">Payment Listing Report</h3>
    </div>
    <div class="card mb-4">
      <div class="table-responsive">
        @include('reports.payment-listing.detailed.table')
      </div>
    </div>
  </div>
</div>