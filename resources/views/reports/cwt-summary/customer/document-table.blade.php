<style>
  /* Basic style for the document */
  body {
      font-family: Arial, sans-serif;
  }

  .card {
      border: 1px solid #ddd;
      margin-bottom: 20px;
  }

  .table {
      width: 100%;
      border-collapse: collapse;
  }

  .table th, .table td {
      /* border: 1px solid #ddd; */
      padding: 8px;
      /* text-align: left; */
  }

  .table th {
      /* background-color: #f4f4f4; */
  }

  .text-center {
      text-align: center;
  }

  .text-end {
      text-align: right;
  }

  .ar-total-amt {
      font-weight: bold;
  }

  .fs-6 {
      font-size: 12px;
  }

  .pe-4 {
      padding-right: 4px;
  }
  .page-break {
        page-break-after: auto;
        /* page-break-before: always; */
    }
</style>

<table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
  <thead style="background-color: white">
    <tr class="text-end">
      <th class="dtheader text-center">ID</th>
      <th class="dtheader text-center">
        Customer
      </th>
      <th class="dtheader ar-item"></th>
      <th class="dtheader">
        Total Tax Cert Receivables
      </th>
      <th class="dtheader">
        Total Tax Cert On-hand
      </th>
    </tr>
  </thead>
  <tbody class="text-end">
    @forelse ($customers as $customer)
      <tr>
        {{-- ID --}}
        <td class="text-center">
          <a class="show-record" href="{{ route(userside().".customers.show", encrypt($customer->code)) }}"
            target="_blank">
            {{ $customer->code }}
          </a>
        </td>
        {{-- Customer --}}
        <td class="text-center">{{ $customer?->entry }}</td>
        {{-- Blank --}}
        <td></td>
        {{-- Total Tax Cert Receivables --}}
        <td>
          {{ numReport($totalTaxCertReceivable[$customer->code]) }}
        </td>
        {{-- Total Tax Cert On-hand --}}
        <td>
          {{ numReport($totalTaxCertOnHand[$customer->code]) }}
        </td>
      </tr>

    @empty
      <tr>
        <td colspan="6" class="text-center">
          @include('_partials.empty-state')
        </td>
      </tr>
    @endforelse
  </tbody>
  <tfoot class="ar-totals-footer text-end">
    <tr>
      <td class="subheader fs-5 text-end" colspan="3">
        Total EWT
      </td>
      <td class="ar-total">
        <div class="ar-total-amt mb-3">
          {{ numReport($allCustomers->pluck('total_tax_cert_receivable')->sum()) }}
        </div>
      </td>
      <td class="ar-total">
        <div class="ar-total-amt mb-3">
          {{ numReport($allCustomers->pluck('total_tax_cert_on_hand')->sum()) }}
        </div>
      </td>
    </tr>
  </tfoot>
</table>

@push('scripts')
<script>
  function handleLoadBreakdown(customer_id, start_date, end_date) {
      if (typeof Livewire !== 'undefined') {
          // console.log(`Dispatching event: loadBreakdown-${customer_id}`); // Debugging
          Livewire.dispatch(`loadBreakdown.${customer_id}`,  [customer_id, start_date, end_date]);
      } else {
          console.error('Livewire is not loaded.');
      }
  }

</script>
@endpush




