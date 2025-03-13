<div class="card mt-3 mb-3">
  <div class="card-header">
    <h3>Progress Billing Invoices</h3>
  </div>
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          {{-- <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th> --}}
          <th class="dtheader">ID</th>
          <th class="dtheader">Status</th>
          <th class="dtheader">Project</th>
          <th class="dtheader">Invoice Date</th>
          <th class="dtheader">Invoice Due Date</th>
          <th class="dtheader text-end">Paid to Date</th>
          <th class="dtheader text-end">Total Gross</th>
          <th class="dtheader text-center">Created At</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($progressBillingInvoices as $record)
          <tr>
            {{-- <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $record->id }}">
            </td> --}}
            <td>
              <a href="{{ route("portal.{$record->category}-invoices.show",encrypt($record->code)) }}" target="_blank">
                {{ $record->code }}
              </a>
            </td>
            <td class="text-start">
              @switch($record->currentStatus()->name)
                @case('Draft')
                  <span class="mt-2 badge badge-outline text-secondary text-capitalize fw-normal fs-6 mb-2">Draft</span>
                  @break
                @case('Sent to client')
                  <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sent to client</span>
                  @break
                @case('Partially collected')
                  <span class="mt-2 badge badge-outline text-primary text-capitalize fw-normal fs-6 mb-2">Partially collected</span>
                  @break
                @case('Fully collected')
                  @if ($record->tax_code_id)
                    <span class="badge badge-outline text-warning text-capitalize fw-normal fs-6">Tax certificate receivable</span>
                  @else
                    <span class="badge badge-outline text-green text-capitalize fw-normal fs-6">Fully collected</span>
                  @endif
                  @break
                @case('Tax certificate on-hand')
                  <span class="mt-2 badge badge-outline text-warning text-capitalize fw-normal fs-6 mb-2">Tax certificate on-hand</span>
                  @break
                @default
                  <span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">Draft</span>
              @endswitch
            </td>
            <td>{{ ucfirst($record->project?->name ?? 'No Project') }}</td>
            <td>{{ date('M d Y', strtotime($record->inv_date)) }}</td>
            <td>{{ date('M d Y', strtotime($record->due_date)) }}</td>
            <td class="text-end">{{ format2Dec($record->ptd) }}</td>
            <td class="text-end">{{ format2Dec($record->total) }}</td>
            <td class="text-center">{{ $record->created_at?->diffForHumans() }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="10" class="text-center">
              @include('_partials.empty-state')
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="px-3">
      {!! $progressBillingInvoices->links(data: ['scrollTo' => false]) !!}
    </div>
</div>