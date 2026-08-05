<div>

  <!-- DISCOUNT INPUT -->
  {{-- <div class="d-flex justify-content-end align-items-center gap-2 mb-2">

    <span class="fw-semibold">Discount:</span>

    <div class="input-group" style="width: 220px;">

      <!-- INPUT -->
      @if($discount_type === 'percent')
        <input
          type="number"
          id="percent_input"
          min="0"
          max="100"
          step="0.01"
          class="form-control text-end"
          wire:model.live.debounce.400ms="discount_value"
          @input="
              let value = parseFloat($el.value);

              if (!isNaN(value)) {
                  $el.value = Math.min(Math.max(value, 0), 100);
              }
          "
          @blur="
              let value = parseFloat($el.value);

              if (!isNaN(value)) {
                  $el.value = value.toFixed(2);
              }
          "
          placeholder="0"
        >
        <span class="input-group-text">%</span>
      @else
        <span class="input-group-text"><i class="ti ti-cash"></i></span>
        <input
          type="text"
          class="form-control text-end"
          x-data
          x-mask:dynamic="$money($input)"
          x-on:input="$wire.set('discount_value', $event.target.value.replace(/,/g, ''))"
          placeholder="0.00"
          value={{ $discount_value ?? 0 }}
        >
      @endif

      <!-- DROPDOWN -->
      <button
        class="btn btn-outline-secondary dropdown-toggle"
        type="button"
        data-bs-toggle="dropdown">

        {{ $discount_type === 'percent' ? '%' : '₱' }}
      </button>

      <ul class="dropdown-menu dropdown-menu-end">
        <li>
          <a class="dropdown-item"
            href="#"
            wire:click.prevent="$set('discount_type', 'percent')">
            Percentage (%)
          </a>
        </li>
        <li>
          <a class="dropdown-item"
            href="#"
            wire:click.prevent="$set('discount_type', 'amount')">
            Fixed Amount (<i class="ti ti-cash"></i>)
          </a>
        </li>
      </ul>

    </div>

  </div> --}}

  <div class="invoice-calculations ms-5 position-relative" >
    {{-- Loader Overlay --}}
    <div wire:loading>
      <div
        class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center"
        style="background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(4px); border-radius: inherit; z-index: 1000;">
        <div class="text-center">
          <div class="spinner-border text-primary mb-3" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
          <p class="text-muted fw-semibold">Recalculating VAT breakdown...</p>
        </div>
      </div>
    </div>

  <!-- VAT BREAKDOWN -->
  <table class="table-borderless align-middle mb-3 w-100 fs-4">
    <tbody>
      <tr class="">
        <td class="text-end fw-bold">Subtotal Amount:</td>
        <td class="text-end fw-semibold">{{ format2Dec($total_vat_inc) }}</td>
        <td>
          <hr class="mb-3 mt-3" />
        </td>
      </tr>
      <tr>
        <td class="text-end fw-bold">Discount:</td>

        {{-- DISPLAY DISCOUNT --}}
        <td class="text-end text-danger fw-semibold">
          - {{ format2Dec($discount_amount) }}
        </td>
      </tr>
      <tr>
        <td class="text-end fw-bold">Discounted Amount:</td>
        <td class="text-end fw-semibold">{{ format2Dec($discount_total_vat_inc) }}</td>
      </tr>
      <tr class="">
        <td class="text-end fw-bold">VAT Sales:</td>
        <td class="text-end fw-semibold">{{ format2Dec($vat_sales) }}</td>
      </tr>
      <tr class="">
        <td class="text-end fw-bold">VAT Zero-Rated:</td>
        <td class="text-end fw-semibold">{{ format2Dec($vat_zero_rated) }}</td>
      </tr>
      <tr class="">
        <td class="text-end fw-bold">VAT Exempt:</td>
        <td class="text-end fw-semibold">{{ format2Dec($vat_exempt) }}</td>
      </tr>
      <tr class="">
        <td class="text-end fw-bold">Non VAT:</td>
        <td class="text-end fw-semibold">{{ format2Dec($non_vat) }}</
      </tr>
      <tr class="">
        <td class="text-end fw-bold">Subtotal Sales:</td>
        <td class="text-end fw-semibold">{{ format2Dec($total_vat_ex) }}</td>
      </tr>
      <tr class="">
        <td class="text-end fw-bold">VAT:</td>
        <td class="text-end fw-semibold">{{ format2Dec($vat) }}</td>
        <td>
          <hr class="mb-3 mt-3" />
        </td>
      </tr>
      <tr class="fw-bold border-top border-bottom">
        <td class="text-end">Total Amount Due for Non withholding Tax Agent:</td>
        <td class="text-end">
          <span style="border-bottom-style: double;">
            {{ format2Dec($net_total_vat_inc) }}
          </span>
        </td>
      </tr>
      <tr>
        <td class="fw-bold text-end">Select ATC:</td>
        <td>
          <div class="d-flex justify-content-end align-items-center gap-2 flex-wrap mx-2 mt-2">
            <div class="w-100">
              @livewire('task-select', [
                'name'        => 'tax_code_id',
                'placeholder' => 'Select ATC',
                'required'    => false,
                'searchable'  => true,
                'clearable'   => true,
                'options'     => $taxCodeOptions,
                'preselected' => $selected_atc,
              ])
            </div>
          </div>
        </td>
      </tr>
      <tr>
        <td class="fw-bold text-end">
          Less: Withholding Tax, If Withholding Agent: <br>
          <i><small><i class="ti ti-info-circle"></i> Based on Subtotal Sales</small></i>
        </td>
        <td class="text-end fw-semibold">{{ format2Dec($ewt_amount) }}</td>
      </tr>
      <tr class="fw-bold border-top border-bottom fs-4">
        <div>
          <td class="text-end">Total Amount For Payment Net Withholding:</td>
          <td class="text-end">
            <span style="border-bottom-style: double;">
              {{ format2Dec($total_lewt) }}
            </span>
          </td>
        </div>
      </tr>
    </tbody>
  </table>
  </div>

  <!-- HIDDEN INPUTS SENT TO REQUEST -->
  <input type="hidden" name="subtotal_amount" value={{ format2Dec($total_vat_inc) }}>
  <input type="hidden" name="discount_total_vat_inc" value={{ format2Dec($discount_total_vat_inc) }}>
  <input type="hidden" name="discount_type"   value="{{ $discount_type }}">
  <input type="hidden" name="discount_value"  value={{ format2Dec($discount_value) }}>
  <input type="hidden" name="discount_amount" value={{ format2Dec($discount_amount) }}>
  <input type="hidden" name="vat_sales"       value={{ format2Dec($vat_sales) }}>
  <input type="hidden" name="vat_zero_rated"  value={{ format2Dec($vat_zero_rated) }}>
  <input type="hidden" name="vat_exempt"      value={{ format2Dec($vat_exempt) }}>
  <input type="hidden" name="non_vat"         value={{ format2Dec($non_vat) }}>
  <input type="hidden" name="subtotal_sales"  value={{ format2Dec($total_vat_ex) }}>
  <input type="hidden" name="vat"             value={{ format2Dec($vat) }}>
  <input type="hidden" name="ewt"             value={{ format2Dec($ewt_amount) }}>
  <input type="hidden" name="total_lewt"      value={{ format2Dec($total_lewt) }}>
</div>
