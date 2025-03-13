<table>
  <thead>
      <tr>
        <th>INVID</th>
        <th>Project</th>
        <th></th>
        <th>Total Tax Cert Receivables</th>
        <th>Total Tax Cert On-hand</th>
      </tr>
  </thead>
  <tbody>
    @forelse ($invoices as $invoice)
      <tr>
        <td>
          {{ $invoice->code ?? 'N/A' }}
        </td>
        <td>
          {{ $invoice->project->name ?? 'N/A' }}
        </td>
        <td></td>
        <td>
          @if ($invoice->total_fully_collected > 0)
            {{ $invoice->ewt }}
          @endif
        </td>
        <td>
          @if ($invoice->total_tax_cert_on_hand > 0)
            {{ $invoice->ewt }}
          @endif
        </td>
      </tr>
    @empty
      <tr>
        <td colspan="6">
          No Entry Found
        </td>
      </tr>
    @endforelse
  </tbody>
  <tfoot>
    <tr>
      <td colspan="3" style="text-align: right">
        Total
      </td>
      <td>
        {{ $customer->total_tax_cert_receivable }}
      </td>
      <td>
        {{ $customer->total_tax_cert_on_hand }}
      </td>
    </tr>
  </tfoot>
</table>