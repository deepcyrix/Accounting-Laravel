<table id="tbl-rolling-cf" class="table card-table table-vcenter text-nowrap">
  <thead style="background-color: white">
    <tr class="text-end">
      <th class="dtheader"></th>
      <th class="dtheader text-start">@sortablelink('code', 'ID')</th>
      <th class="dtheader text-center">
        <x-sortable-custom column="getEntry" label="Customer" direction="{{ request()->direction }}"></x-sortable-custom>
      </th>
      <th class="dtheader ar-item"></th>
      <th class="dtheader">
        <x-sortable-custom column="getTotalTaxCertReceivable" label="Total Tax Cert Receivables" direction="{{ request()->direction }}"></x-sortable-custom>
      </th>
      <th class="dtheader">
        <x-sortable-custom column="getTotalTaxCertOnHand" label="Total Tax Cert On-hand" direction="{{ request()->direction }}"></x-sortable-custom>
      </th>
    </tr>
  </thead>
  <tbody class="text-end">
    @forelse ($customers as $customer)
      @php $accordionId = 'accordion-' . $loop->index; @endphp
      <tr>
        {{-- Expand Button --}}
        <td>
          <button class="accordion-button ps-2 p-0 pointer collapsed" 
              type="button" 
              data-bs-toggle="collapse" 
              data-bs-target="#{{ $accordionId }}" 
              aria-expanded="false"
              data-customer_id="{{ $customer->id }}"
              data-start_date="{{ request()->start_date }}"
              data-end_date="{{ request()->end_date }}"
              {{-- onclick="handleLoadBreakdown({{ $customer->id }}, '{{ request()->start_date }}', '{{ request()->end_date }}')" --}}
              >
          </button>
        </td>
        {{-- ID --}}
        <td class="text-start">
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

      {{-- Collapsible Row --}}
      <tr class="collapse bg-light accordion-table" id="{{ $accordionId }}">
        <td colspan="6">
          @livewire('reports.cwt-summary.customer-breakdown', 
        ['customer_id' => $customer->id, 'startDate' => request()->start_date, 'endDate' => request()->end_date])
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
      <td class="subheader fs-5 text-end" colspan="4">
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
<div class="px-3">{!! $customers->appends(request()->input())->render() !!}</div>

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

  $('.accordion-table').on('show.bs.collapse', function (event) {
    // Find the button that triggered this accordion
    var button = $('button[data-bs-target="#' + $(this).attr('id') + '"]');
    
    // Get data attributes from the button
    var customer_id = button.data('customer_id');
    var start_date = button.data('start_date');
    var end_date = button.data('end_date');

    handleLoadBreakdown(customer_id, start_date, end_date);

  });
</script>
@endpush
