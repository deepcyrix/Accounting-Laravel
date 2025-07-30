<div>
  <div class="form-floating mb-3">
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
    <label for="floating-input">Select Vouchers to View</label>
  </div>
</div>
