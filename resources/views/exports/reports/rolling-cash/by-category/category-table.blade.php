<table>

  <thead>
    <tr>
      <th>
        <!-- Category -->
        Category
      </th>
      <th>
        Actual Invoice Collections
      </th>
      <th>
        Actual Advance Collections
      </th>
      <th>
        Actual Other Inflows
      </th>
      <th>
        Actual Cash Inflows
      </th>
      <th>
        Actual Disbursements
      </th>
      <th>
        Net Cash Flow
      </th>
      <th>
        Expected Inflows
      </th>
      <th>
        Expected Outflows  
      </th>
      <th>
        Cash Flow forecast
      </th>
    </tr>
  </thead>

  <tbody>
    @foreach ($categories as $category)
      <tr>
        <td>
          {{ $category->name }}
        </td>
        <!-- Actual Invoice Collections -->
        <td>
          {{ moneyFormat($actual_invoice_collections[$category->id], true) }}
          &nbsp;
          <div>
            {{ $grand_total_invoice_actuals > 0? decimalToPercent($actual_invoice_collections[$category->id] / $grand_total_invoice_actuals) : decimalToPercent(0) }}
          </div>
        </td>
        <!-- Actual Advance Collections -->
        <td>
          {{ moneyFormat($actual_receipts[$category->id], true) }}
          &nbsp;
          <div>
            {{ $grand_total_receipt_actuals > 0 ? decimalToPercent($actual_receipts[$category->id] / $grand_total_receipt_actuals) : decimalToPercent(0) }}
          </div>
        </td>
        <!-- Actual Other Inflows -->
        <td>
          {{ moneyFormat($actual_other_inflows[$category->id], true) }}
          &nbsp;
          <div>
            {{ $grand_total_other_inflow_actuals > 0 ? decimalToPercent($actual_other_inflows[$category->id] / $grand_total_other_inflow_actuals) : decimalToPercent(0) }}
          </div>
        </td>
        <!-- Actual Cash Inflows -->
        <td>
          {{ moneyFormat($actual_cash_inflows[$category->id], true) }}
          &nbsp;
          <div>
            {{ $grand_actual_cash_inflows > 0 ? decimalToPercent($actual_cash_inflows[$category->id] / $grand_actual_cash_inflows) : decimalToPercent(0) }}
          </div>
        </td>
        <!-- Actual Disbursements -->
        <td>
          @if($actual_disbursements[$category->id] != 0)
            ({{ moneyFormat($actual_disbursements[$category->id], true) }})
          @endif
          &nbsp;
          <div>
            {{ $grand_total_payment_request_actuals > 0 ? decimalToPercent($actual_disbursements[$category->id] / $grand_total_payment_request_actuals) : decimalToPercent(0) }}
          </div>
        </td>
        <!-- Net Cash Flow -->
        <td>
          <div>
            @if($net_cash_flow[$category->id] > 0)
              {{ moneyFormat($net_cash_flow[$category->id], true) }}
            @else
              @if($net_cash_flow[$category->id] == 0)
                0
              @else
                ({{ moneyFormat(abs($net_cash_flow[$category->id]), true) }})
              @endif
            @endif
          </div>
          &nbsp;
          <div>
            {{ $grand_net_flow > 0 ? decimalToPercent($net_cash_flow[$category->id] / $grand_net_flow) : decimalToPercent(0) }}
          </div>
        </td>
        <!-- Expected Inflows -->
        <td>
          {{ moneyFormat($forecast_cash_inflows[$category->id]) }}
          &nbsp;
          <div>
            {{ $grand_expected_inflows > 0 ? decimalToPercent($forecast_cash_inflows[$category->id] / $grand_expected_inflows) : decimalToPercent(0) }}
          </div>
        </td>
        <!-- Expected Outflows -->
        <td>
          @if($forecast_cash_outflows[$category->id] > 0)
            ({{ moneyFormat($forecast_cash_outflows[$category->id]) }})
          @else
          0
          @endif
          &nbsp;
          <div>
            {{ $grand_expected_outflows > 0 ? decimalToPercent($forecast_cash_outflows[$category->id] / $grand_expected_outflows) : decimalToPercent(0) }}
          </div>
        </td>
        <!-- Cash Flow Forecat -->
        <td>
          <div>
            @if($forecast_cash_outflows[$category->id] > 0)
              {{ moneyFormat($forecast_cash_outflows[$category->id]) }}
            @else
              @if($forecast_cash_outflows[$category->id] == 0)
                0
              @else
                ({{ moneyFormat(abs($forecast_cash_outflows[$category->id])) }})
              @endif
            @endif
          </div>
          &nbsp;
          <div>
            {{ $grand_cash_flow_forecast > 0 ? decimalToPercent($forecast_cash_outflows[$category->id] / $grand_cash_flow_forecast) : decimalToPercent(0) }}
          </div>
        </td>
      </tr>
    @endforeach
  </tbody>

  <tfoot>
    <tr>

      <td>
        TOTAL
      </td>
      <!-- Actual Invoice Collections -->
      <td>
        <div>
          {{ moneyFormat($grand_total_invoice_actuals) }}
        </div>
        &nbsp;
        <div>
          {{ $grand_total_invoice_actuals > 0 ? decimalToPercent($grand_total_invoice_actuals / $grand_total_invoice_actuals) : decimalToPercent(0) }}
        </div>
      </td>
      <!-- Actual Advance Collections -->
      <td>
        <div>
          {{ moneyFormat($grand_total_receipt_actuals) }}
        </div>
        &nbsp;
        <div>
          {{ $grand_total_receipt_actuals > 0 ? decimalToPercent($grand_total_receipt_actuals / $grand_total_receipt_actuals) : decimalToPercent(0) }}
        </div>
      </td>
      <!-- Actual Other Inflows -->
      <td>
        <div>
          {{ moneyFormat($grand_total_other_inflow_actuals) }}
        </div>
        &nbsp;
        <div>
          {{ $grand_total_other_inflow_actuals > 0 ? decimalToPercent($grand_total_other_inflow_actuals / $grand_total_other_inflow_actuals) : decimalToPercent(0) }}
        </div>
      </td>
      <!-- Actual Cash Inflows -->
      <td>
        <div>
          {{ moneyFormat($grand_actual_cash_inflows) }}
        </div>
        &nbsp;
        <div>
          {{ $grand_actual_cash_inflows > 0 ? decimalToPercent($grand_actual_cash_inflows / $grand_actual_cash_inflows) : decimalToPercent(0) }}
        </div>
      </td>
      <!-- Actual Disbursements -->
      <td>
        <div>
          {{ moneyFormat($grand_total_payment_request_actuals) }}
        </div>
        &nbsp;
        <div>
          {{ $grand_total_payment_request_actuals > 0 ? decimalToPercent($grand_total_payment_request_actuals / $grand_total_payment_request_actuals) : decimalToPercent(0) }}
        </div>
      </td>
      <!-- Actual Net Cash Flow -->
      <td>
        <div>
          @if($grand_net_flow > 0)
            {{ moneyFormat($grand_net_flow) }}
          @else
            {{ $grand_net_flow == 0? '0': '('. moneyFormat(abs($grand_net_flow)) .')' }}
          @endif
        </div>
        &nbsp;
        <div>
          {{ $grand_net_flow > 0 ? decimalToPercent($grand_net_flow / $grand_net_flow) : decimalToPercent(0) }}
        </div>
      </td>
      <!-- Expected Inflows -->
      <td>
        <div>
          @if($grand_expected_inflows > 0)
            {{ moneyFormat($grand_expected_inflows) }}
          @else
            {{ $grand_expected_inflows == 0? '0': '('. moneyFormat(abs($grand_expected_inflows)) .')' }}
          @endif
        </div>
        &nbsp;
        <div>
          {{ $grand_expected_inflows > 0 ? decimalToPercent($grand_expected_inflows / $grand_expected_inflows) : decimalToPercent(0) }}
        </div>
      </td>
      <!-- Expected Outflows -->
      <td>
        <div>
          @if($grand_expected_outflows > 0)
            {{ moneyFormat($grand_expected_outflows) }}
          @else
            {{ $grand_expected_outflows == 0? '0': '('. moneyFormat(abs($grand_expected_outflows)) .')' }}
          @endif
        </div>
        &nbsp;
        <div>
          {{ $grand_expected_outflows > 0 ? decimalToPercent($grand_expected_outflows / $grand_expected_outflows) : decimalToPercent(0) }}
        </div>
      </td>
      <!-- Cash Flow Forecast -->
      <td>
        <div>
          @if($grand_cash_flow_forecast > 0)
            {{ moneyFormat($grand_cash_flow_forecast) }}
          @else
            {{ $grand_cash_flow_forecast == 0? '0': '('. moneyFormat(abs($grand_cash_flow_forecast)) .')' }}
          @endif
        </div>
        &nbsp;
        <div>
          {{ $grand_cash_flow_forecast > 0 ? decimalToPercent($grand_cash_flow_forecast / $grand_cash_flow_forecast) : decimalToPercent(0) }}
        </div>
      </td>
    </tr>
  </tfoot>

</table>