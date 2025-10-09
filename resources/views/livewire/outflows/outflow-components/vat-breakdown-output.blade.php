<div>
  <table class="table table-borderless align-middle mb-3 w-100">
    <tbody>
      @php
        $rows = [
          'Subtotal Amount' => format2Dec($total_vat_inc),
          'VAT Sales' => format2Dec($vat_sales),
          'VAT Zero-Rated' => format2Dec($vat_zero_rated),
          'VAT Exempt' => format2Dec($vat_exempt),
          'Non VAT' => format2Dec($non_vat),
          'Subtotal Sales' => format2Dec($total_vat_ex),
          'VAT' => format2Dec($vat),
        ];
      @endphp

      @foreach ($rows as $label => $value)
        <tr>
          <td class="text-end fw-bold">{{ $label }}:</td>
          <td class="text-end fw-semibold">{{ $value }}</td>
        </tr>
      @endforeach

      <tr class=" fw-bold border-top border-bottom" id="total-1">
        <td class="text-end">Total VAT Inclusive:</td>
        <td class="text-end">{{ format2Dec($total_vat_inc) }}</td>
      </tr>

      {{-- <tr>
        <td class="fw-bold text-end">Select ATC:</td>
        <td>
          <div class="d-flex justify-content-end align-items-center gap-2 flex-wrap mx-2 mt-3" wire:ignore>
            <select id="selectatc" 
              class="selectatc form-select w-auto min-w-200">
              <option value="" selected disabled>Select ATC</option>
              @foreach ($taxcodes as $taxcode)
                <option value="{{ $taxcode->id }}">{{ $taxcode->atc_entry }}</option>
              @endforeach
            </select>
          </div>
        </td>
      </tr> --}}
      @if ($ewt_amount > 0 || $total_lewt > 0)
        <tr>
          <td class="fw-bold text-end">
            Less: Withholding Tax, If Withholding Agent ({{ $atc_entry }}):
          </td>
          <td class="text-end fw-semibold">{{ format2Dec($ewt_amount) }}</td>
        </tr>

        <tr class="fw-bold border-top border-bottom fs-4" id="total-2">
          <div>
            <td class="text-end">Total Amount For Payment Net Withholding:</td>
            <td class="text-end">{{ format2Dec($total_lewt) }}</td>
          </div>
        </tr>
      @endif
      
    </tbody>
  </table>
</div>
