<div>
  <div class="d-flex mb-3">
    <h3 class="">{{ $customer->entry }}'s Collection Summary Report</h3>
  </div>
  <div class="card mb-4">
    <div class="table-responsive">
      <div class="table-scroll">
        <table class="table card-table table-responsive table-vcenter text-nowrap datatable fixed-table">
          <thead style="background-color: white">
            @php
              $perCustomerSortableColumns = [
                  'code' => ['label' => 'INVID', 'class' => 'text-start'],
                  'collection_date' => ['label' => 'Collection Date', 'class' => 'text-center'],
                  'inv_date' => ['label' => 'Invoice Date', 'class' => 'text-center'],
                  'project' => ['label' => 'Project', 'class' => 'text-center'],
                  'collection_amount' => ['label' => 'Collected Amount', 'class' => '', 'id' => 'grand-total'],
              ];
            @endphp
            <tr class="text-end">
              @foreach($perCustomerSortableColumns as $key => $column)
                <th class="dtheader {{ $column['class'] }}" @if(!empty($column['id'])) id="{{ $column['id'] }}" @endif>
                  <x-sortable-header :column="$key" :label="$column['label']" default="collection_date" />
                </th>
              @endforeach
            </tr>
          </thead>
          <tbody class="text-center">
            @forelse ($invoices as $invoice)
              <tr>
                <!-- INVID -->
                <td class="text-start text-primary">
                  @if ($isPaginated == true)
                    <a class="show-record" target="_blank" href="{{ route(userside().".{$invoice['invoice']->category}-invoices.show", encrypt($invoice['invoice']->code)) }}">
                      {{ $invoice['invoice']->code }}
                    </a>
                  @else
                    {{ $invoice['invoice']->code }}
                  @endif
                </td>
                <!-- Collection Date -->
                <td class="text-center">{{ date('M d Y', strtotime($invoice['collection']->date)) }}</td>
                <!-- Invoice Date -->
                <td class="text-center">{{ date('M d Y', strtotime($invoice['invoice']->inv_date)) }}</td>
                <!-- Project -->
                <td>{{ $invoice['invoice']->project?->name }}</td>
                <!-- Total -->
                <td id="grand-total" class="text-end report-mono-col">
                  <div class="ar-total-amt">
                    {{ moneyFormat(value: $invoice['collection_amount'], isDecimal: true) }}
                  </div>
                  <div class="text-primary fs-6">
                    {{ $invoice['collection_amount'] > 0 ? round(($invoice['collection_amount'] / $allInvoices->sum('collection_amount')) * 100, 2) : 0 }}%
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="10" class="text-center">
                  @include('_partials.empty-state')
                </td>
              </tr>
            @endforelse

          </tbody>
          <tfoot class="ar-totals-footer text-end">
            <tr>
              <td colspan="4" class="subheader fs-5 text-end">
                Total Collected
              </td>
              <td id="grand-total" class="ar-total">
                <strong class="ar-total-amt last fw-bold">
                  {{ moneyFormat(value: $allInvoices->sum('collection_amount'), isDecimal: true) }}
                </stro>
                <div class="text-primary last fs-6">
                  {{ $allInvoices->sum('collection_amount') > 0 ? round(($allInvoices->sum('collection_amount') / $allInvoices->sum('collection_amount')) * 100, 2) : 0 }}%
                </div>
              </td>
            </tr>
          </tfoot>
        </table>
      </div>
      <div class="px-3">
        @if ($isPaginated == true)
          {!! $invoices->links(data: ['scrollTo' => false]) !!}
        @endif
      </div>
    </div>
  </div>
</div>

@push('scripts')
  <script>
    document.addEventListener('livewire:load', function () {
      Livewire.dispatch('forcePage');
    });
  </script>
@endpush


@push('styles')
  <style>
    .fixed-table {
      table-layout: fixed;
      width: 100%;
    }

    .fixed-table th,
    .fixed-table td {
        vertical-align: middle;
        white-space: normal;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }
  </style>
@endpush
