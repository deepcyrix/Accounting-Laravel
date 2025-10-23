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
    </tr>
  </thead>

  <tbody>
    @foreach ($categories as $category)
      @php
        $hasChildren = $category->children->isNotEmpty();
      @endphp
      <tr>
        <td>
          {{ $category->name }}
        </td>
        <!-- Actual Invoice Collections -->
        <td>
          {{ moneyFormat($actual_invoice_collections[$category->id], true) }}
          &nbsp;
          <div>
            ({{ $sumActualInvoiceCollections > 0? decimalToPercent($actual_invoice_collections[$category->id] / $sumActualInvoiceCollections) : decimalToPercent(0) }})
          </div>
        </td>
        <!-- Actual Advance Collections -->
        <td>
          {{ moneyFormat($actual_receipts[$category->id], true) }}
          &nbsp;
          <div>
            ({{ $sumActualReceipts > 0? decimalToPercent($actual_receipts[$category->id] / $sumActualReceipts) : decimalToPercent(0) }})
          </div>
        </td>
        <!-- Actual Other Inflows -->
        <td>
          {{ moneyFormat($actual_other_inflows[$category->id], true) }}
          &nbsp;
          <div>
            ({{ $sumActualOtherInflow > 0 ? decimalToPercent($actual_other_inflows[$category->id] / $sumActualOtherInflow) : decimalToPercent(0) }})
          </div>
        </td>
        <!-- Actual Cash Inflows -->
        <td>
          {{ moneyFormat($actual_cash_inflows[$category->id], true) }}
          &nbsp;
          <div>
            ({{ $sumActualCashInflow > 0 ? decimalToPercent($actual_cash_inflows[$category->id] / $sumActualCashInflow) : decimalToPercent(0) }})
          </div>
        </td>
        <!-- Actual Disbursements -->
        <td>
          @if($actual_disbursements[$category->id] != 0)
            ({{ moneyFormat($actual_disbursements[$category->id], true) }})
          @endif
          &nbsp;
          <div>
            ({{ $sumActualDisbursements > 0 ? decimalToPercent($actual_disbursements[$category->id] / $sumActualDisbursements) : decimalToPercent(0) }})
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
            ({{ $sumNetCashFlow > 0 ? decimalToPercent($net_cash_flow[$category->id] / $sumNetCashFlow) : decimalToPercent(0) }})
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
        <div>{{ moneyFormat($sumActualInvoiceCollections) }}</div>
        &nbsp;
        <div>
          ({{ $sumActualInvoiceCollections > 0 ? decimalToPercent($sumActualInvoiceCollections / $sumActualInvoiceCollections) : decimalToPercent(0) }})
        </div>
      </td>
      <!-- Actual Advance Collections -->
      <td>
        <div>{{ moneyFormat($sumActualReceipts) }}</div>
        &nbsp;
        <div>
          ({{ $sumActualReceipts > 0 ? decimalToPercent($sumActualReceipts / $sumActualReceipts) : decimalToPercent(0) }})
        </div>
      </td>
      <!-- Actual Other Inflows -->
      <td>
        <div>{{ moneyFormat($sumActualOtherInflow) }}</div>
        &nbsp;
        <div>
          ({{ $sumActualOtherInflow > 0 ? decimalToPercent($sumActualOtherInflow / $sumActualOtherInflow) : decimalToPercent(0) }})
        </div>
      </td>
      <!-- Actual Cash Inflows -->
      <td>
        <div>{{ moneyFormat($sumActualCashInflow) }}</div>
        &nbsp;
        <div>
          ({{ $sumActualCashInflow > 0 ? decimalToPercent($sumActualCashInflow / $sumActualCashInflow) : decimalToPercent(0) }})
        </div>
      </td>
      <!-- Actual Disbursements -->
      <td>
        <div>{{ moneyFormat($sumActualDisbursements) }}</div>
        &nbsp;
        <div>
          ({{ $sumActualDisbursements > 0 ? decimalToPercent($sumActualDisbursements / $sumActualDisbursements) : decimalToPercent(0) }})
        </div>
      </td>
      <!-- Actual Net Cash Flow -->
      <td>
        <div>
          @if($sumNetCashFlow > 0)
            {{ moneyFormat($sumNetCashFlow) }}
          @else
            {{ $sumNetCashFlow == 0? '0': '('. moneyFormat(abs($sumNetCashFlow)) .')' }}
          @endif
        </div>
        &nbsp;
        <div>
          ({{ $sumNetCashFlow > 0 ? decimalToPercent($sumNetCashFlow / $sumNetCashFlow) : decimalToPercent(0) }})
        </div>
      </td>

    </tr>
  </tfoot>

</table>