<div class="invoice-calculations ms-5">
  <div class="d-flex justify-content-between mb-2">
    <input type="hidden" name="invStatus" id="invStatus">
    {{-- <input type="hidden" name="invLines" data-bind='value: invItems' required> --}}
    <input type="hidden" name="subtotal" id="subtotal" value="{{ $subtotal }}" required>
    <span class="w-px-100">Total Amount</span>
    <span class="fw-semibold ms-5 text-end">{{ monefy($subtotal) }}</span>
  </div>
  <div class="d-flex justify-content-between mb-2">
    <input type="hidden" name="vatable" value="{{ $vatable }}">
    <span class="w-px-100">VAT Sales</span>
    <span class="fw-semibold ms-5 text-end">{{ monefy($vatable) }}</span>
  </div>
  <div class="d-flex justify-content-between mb-2">
    <input type="hidden" name="vatz" value="{{ $vatz }}">
    <span class="w-px-100">VAT Zero Rated</span>
    <span class="fw-semibold ms-5 text-end">{{ monefy($vatz) }}</span>
  </div>
  <div class="d-flex justify-content-between mb-2">
    <input type="hidden" name="vatx" value="{{ $vatx }}">
    <span class="w-px-100">VAT Exempt</span>
    <span class="fw-semibold ms-5 text-end">{{ monefy($vatx) }}</span>
  </div>
  <div class="d-flex justify-content-between mb-2">
    <input type="hidden" name="subtotalSales" id="subtotalSales" value="{{ $subtotalSales }}">
    <span class="w-px-100">Subtotal Sales</span>
    <span class="fw-semibold ms-5 text-end">{{ monefy($subtotalSales) }}</span>
  </div>
  <div class="d-flex justify-content-between mb-2">
    <input type="hidden" name="vat" value="{{ $vat }}">
    <span class="w-px-100">VAT</span>
    <span class="fw-semibold ms-5 text-end"> {{ monefy($vat) }}</span>
  </div>
  <hr class="mb-3 mt-3" />
  <div class="d-flex justify-content-between mb-3">
    <input type="hidden" name="total" value="{{ $total }}">
    <span class="w-px-100"><strong>Total Amount Due for Non withholding Tax Agent</strong></span>
    <span style="border-bottom-style: double;" class="fw-semibold ms-5 text-end">{{ monefy($total) }}</span>
  </div>
  {{-- <input type="hidden" data-bind="value: percentTotal()"> --}}
  <div class="d-flex justify-content-start mb-2" wire:ignore>
    <div class="d-inline">Select ATC</div>
    <select name="tax_code_id" class="atcselect form-control"
    wire:model.live="tax_code_id"
    >
      <option value="" disabled selected>Select..</option>
      @foreach ($taxcodes as $code)
        <option value="{{ $code->id }}">{{ $code->atc_entry }}</option>
      @endforeach
    </select>
  </div>
  <div class="d-flex justify-content-end mb-2">
    <div class="d-inline">Less: Withholding Tax, If Withholding Agent (ATC Code: <strong id="inv-atc"></strong>)<i><small><i class="ti ti-info-circle"></i> Based on Subtotal Sales</small></i></div>
    <input type="hidden" name="ewt" value="{{ $ewt }}">
    <span style="border-bottom-style: double;" class="fw-semibold ms-5 text-end">
      {{ monefy($ewt) }}
    </span>
  </div>
  <div class="d-flex justify-content-between mb-3">
    <input type="hidden" name="project_amt" id="project_amt" value="{{ $project_amt }}" required>
    <input type="hidden" name="total_lewt" value="{{ $total_lewt }}" required>
    <span class="w-px-100"><strong>Total Amount Due For Withholding Tax Agent</strong></span>
    <span class="fw-semibold ms-5 text-end">
      {{ monefy($total_lewt) }}
    </span>
  </div>
  <hr class="mb-3 mt-3" />
  <div class="d-flex justify-content-between">
    <input type="hidden" name="totalDue" value="{{ $totalDue }}" required>
    <span class="w-px-100"><strong>Balance</strong></span>
    <span class="fw-semibold ms-5 text-end">{{  monefy($totalDue)  }}</span>
  </div>
</div>


@push('scripts')
<script>
  document.addEventListener('livewire:init', function () {
    $('.atcselect').select2().on('change.atcselect', function (e) {
        // let index = $(this).closest('tr').index();
        let value = $(this).val();
        @this.set("tax_code_id");
        @this.call('atcSelect', value);
    });
  });
</script>

@endpush
