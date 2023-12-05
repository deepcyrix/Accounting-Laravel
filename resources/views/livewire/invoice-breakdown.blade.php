<div class="invoice-calculations ms-5">
  <div class="d-flex justify-content-between mb-2">
    <input type="hidden" name="invStatus" data-bind='value: invStatus'>
    <input type="hidden" name="invLines" data-bind='value: invItems' required>
    <input type="hidden" name="downpayments" data-bind='value: invDowns'>
    <input type="hidden" name="subtotal" id="subtotal" data-bind='value: grandSubtotal()' required>
    <span class="w-px-100">Total Amount</span>
    <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(grandSubtotal())'></span>
  </div>
  <div class="d-flex justify-content-between mb-2">
    <input type="hidden" name="vatable" data-bind='value: vaTable()'>
    <span class="w-px-100">VAT Sales</span>
    <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(vaTable())'></span>
  </div>
  <div class="d-flex justify-content-between mb-2">
    <input type="hidden" name="vatz" data-bind='value: zeroRated()'>
    <span class="w-px-100">VAT Zero Rated</span>
    <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(zeroRated())'></span>
  </div>
  <div class="d-flex justify-content-between mb-2">
    <input type="hidden" name="vatx" data-bind='value: vatExempt()'>
    <span class="w-px-100">VAT Exempt</span>
    <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(vatExempt())'></span>
  </div>
  <div class="d-flex justify-content-between mb-2">
    <input type="hidden" name="subtotalSales" id="subtotalSales" data-bind='value: subtotalSales()'>
    <span class="w-px-100">Subtotal Sales</span>
    <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(subtotalSales())'></span>
  </div>
  <div class="d-flex justify-content-between mb-2">
    <input type="hidden" name="vat" data-bind='value: grandVatTotal()'>
    <span class="w-px-100">VAT</span>
    <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(grandVatTotal())'></span>
  </div>
  <hr class="mb-3 mt-3" />
  <div class="d-flex justify-content-between mb-3">
    <input type="hidden" name="total" data-bind='value: grandTotal()'>
    <span class="w-px-100"><strong>Total Amount Due for Non withholding Tax Agent</strong></span>
    <span style="border-bottom-style: double;" class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(grandTotal())'></span>
  </div>
  <input type="hidden" data-bind="value: percentTotal()">
  <div class="d-flex justify-content-start mb-2">
    <div class="d-inline">Select ATC</div>
    <select name="tax_code_id" class="atcselect form-control"
    data-bind="options:taxcodes,
    optionsText: 'atc_entry',
    optionsCaption: 'Select..',
    optionsValue: 'id',
    value:atcPercent,
    event: { change: clearSelection }">
    </select>
  </div>
  <div class="d-flex justify-content-end mb-2">
    <div class="d-inline">Less: Withholding Tax, If Withholding Agent (ATC Code: <strong id="inv-atc"></strong>)<i><small><i class="ti ti-info-circle"></i> Based on Subtotal Sales</small></i></div>
    <input type="hidden" name="ewt" data-bind='value: $root.lessEwt()'>
    <span style="border-bottom-style: double;" class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency($root.lessEwt())'></span>
  </div>
  <div class="d-flex justify-content-between mb-3">
    <input type="hidden" name="project_amt" id="project_amt" data-bind='value: projectAmt' required>
    <input type="hidden" name="total_lewt" data-bind='value: amtDueTotal()' required>
    <span class="w-px-100"><strong>Total Amount Due For Withholding Tax Agent</strong></span>
    <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(amtDueTotal())'></span>
  </div>
  <hr class="mb-3 mt-3" />
  <div class="d-flex justify-content-between">
    <input type="hidden" name="totalDue" data-bind='value: grandTotal()' required>
    <span class="w-px-100"><strong>Balance</strong></span>
    <span class="fw-semibold ms-5 text-end" data-bind='text: formatCurrency(grandTotal())'></span>
  </div>
</div>
