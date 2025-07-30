<div>
  <div class="form-floating mb-3">
    <select class="form-select" name="select_invoices" id="select_invoices">
      <option value=""
      {{ request()->select_invoices == '' ? 'selected' : '' }}>
        All
      </option>
      <option value="sales"
      {{ request()->select_invoices == 'sales' ? 'selected' : '' }}>
        Sales Invoice
      </option>
      <option value="service"
      {{ request()->select_invoices == 'service' ? 'selected' : '' }}>
        Service Invoice
      </option>
      <option value="progress-billing"
      {{ request()->select_invoices == 'progress-billing' ? 'selected' : '' }}>
        Progress Billing Invoice
      </option>
    </select>
    <label for="floating-input">Select Invoices to View</label>
  </div>
</div>
