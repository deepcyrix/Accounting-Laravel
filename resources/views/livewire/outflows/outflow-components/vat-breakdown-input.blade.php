<div class="table-responsive">
  <table class="table table-borderless align-middle mb-3 w-100 fs-4">
    <tbody>
      @php
        $rows = [
          'Subtotal Amount'  => format2Dec($total_vat_inc),
          'VAT Sales'        => format2Dec($vat_sales),
          'VAT Zero-Rated'   => format2Dec($vat_zero_rated),
          'VAT Exempt'       => format2Dec($vat_exempt),
          'Non VAT'          => format2Dec($non_vat),
          'Subtotal Sales'   => format2Dec($total_vat_ex),
          'VAT'              => format2Dec($vat),
        ];
      @endphp
      @foreach ($rows as $label => $value)
        <tr>
          <td class="text-end fw-bold">{{ $label }}:</td>
          <td class="text-end fw-semibold">{{ $value }}</td>
        </tr>
      @endforeach
      <tr class="fw-bold border-top border-bottom" id="total-1">
        <td class="text-end">Total VAT Inclusive:</td>
        <td class="text-end">{{ format2Dec($total_vat_inc) }}</td>
      </tr>
      <tr>
        <td class="text-danger text-end">
          Less: Adjustment:
        </td>
        <td class="text-end fw-semibold text-danger">{{ format2Dec($total_less_adjustment) }}</td>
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
            <small class="text-muted {{ $isReadonly ? '' : 'd-none' }}" id="selectatc_note">
              The ATC is set according to the payment request.
            </small>
          </div>
        </td>
      </tr>
      <tr>
        <td class="fw-bold text-end">
          Less: Withholding Tax, If Withholding Agent:
        </td>
        <td class="text-end fw-semibold">{{ format2Dec($ewt_amount) }}</td>
      </tr>
      <tr class="fw-bold border-top border-bottom fs-4" id="total-2">
        <div>
          <td class="text-end">Total Amount For Payment Net Withholding:</td>
          <td class="text-end">{{ format2Dec($total_lewt) }}</td>
        </div>
      </tr>
    </tbody>
  </table>

  <!-- HIDDEN INPUTS SENT TO REQUEST -->
  <input type="hidden" name="subtotal_amount" value={{ format2Dec($total_vat_inc) }}>
  <input type="hidden" name="vat_sales"       value={{ format2Dec($vat_sales) }}>
  <input type="hidden" name="vat_zero_rated"  value={{ format2Dec($vat_zero_rated) }}>
  <input type="hidden" name="vat_exempt"      value={{ format2Dec($vat_exempt) }}>
  <input type="hidden" name="non_vat"         value={{ format2Dec($non_vat) }}>
  <input type="hidden" name="subtotal_sales"  value={{ format2Dec($total_vat_ex) }}>
  <input type="hidden" name="vat"             value={{ format2Dec($vat) }}>
  <input type="hidden" name="ewt"             value={{ format2Dec($ewt_amount) }}>
  <input type="hidden" name="less_adjustment" value={{ format2Dec($total_less_adjustment) }}>
  <input type="hidden" name="total_lewt"      value={{ format2Dec($total_lewt) }}>
</div>