<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>
        Customer
      </th>
      <th></th>
      <th>
        Total Tax Cert Receivables
      </th>
      <th>
        Total Tax Cert On-hand
      </th>
    </tr>
  </thead>
  <tbody>
    @forelse ($customers as $customer)
      <tr>
        {{-- ID --}}
        <td>
          {{ $customer->code }}
        </td>
        {{-- Customer --}}
        <td>{{ $customer?->entry }}</td>
        {{-- Blank --}}
        <td></td>
        {{-- Total Tax Cert Receivables --}}
        <td>
          {{ $totalTaxCertReceivable[$customer->code] }}
        </td>
        {{-- Total Tax Cert On-hand --}}
        <td>
          {{ $totalTaxCertOnHand[$customer->code] }}
        </td>
      </tr>
    @empty
      <tr>
        <td colspan="5" class="text-center">
          No Entry Found
        </td>
      </tr>
    @endforelse

  </tbody>
  <tfoot>
    <tr>
      <td colspan="3" style="text-align: right">
        Total EWT
      </td>
      <td>
        {{ $allCustomers->pluck('total_tax_cert_receivable')->sum() }}
      </td>
      <td>
        {{ $allCustomers->pluck('total_tax_cert_on_hand')->sum() }}
      </td>
    </tr>
    <tr>
      <td>
        Date Range
      </td>
      <td>{{ date('M d Y', strtotime($startDate)) }}</td>
      <td>{{ date('M d Y', strtotime($endDate)) }}</td>
    </tr>
  </tfoot>
</table>