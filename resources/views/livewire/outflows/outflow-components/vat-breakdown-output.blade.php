<div>
  <section id="payment-info">
    <div class="d-flex justify-content-end">

      <div id="total-breakdown" class="">
        <table id="breakdowns" class="table text-end ps-5 mb-5">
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

            @if ($less_adjustment != 0)
              <tr>
                <td class="text-end text-danger fw-bold">Less Adjustment:</td>
                <td class="text-end text-danger fw-semibold">{{ format2Dec($less_adjustment) }}</td>
              </tr>
            @endif

            @if(!empty($ewt_breakdown))
              <tr>
                <td class="text-end text-muted small">EWT Breakdown:</td>
                <td class="text-end small">
                  @foreach($ewt_breakdown as $line)
                    <div>
                      {{ $line['item_name'] }} ({{ $line['atc_entry'] }}):
                      {{ format2Dec($line['taxable_base']) }} &times; {{ $line['rate'] }}
                      = {{ format2Dec($line['amount']) }}
                    </div>
                  @endforeach
                </td>
              </tr>
            @endif

            @if ($ewt_amount > 0 || $total_lewt > 0)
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
            @else
              <tr class="fw-bold border-top border-bottom fs-4" id="total-2">
                <div>
                  <td class="text-end">Total Amount For Payment:</td>
                  <td class="text-end">{{ format2Dec($total_vat_inc - $less_adjustment) }}</td>
                </div>
              </tr>
            @endif

          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>
