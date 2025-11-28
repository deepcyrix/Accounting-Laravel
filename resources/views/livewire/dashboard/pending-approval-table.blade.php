<div>
@canany([
  // Outflows
  'approver payment-requests', 
  'approver cash-advances',
  'approver project-cash-advances',
  'approver cash-vouchers',
  'approver check-vouchers',
  'approver petty-cash-vouchers',
  'approver telex-vouchers',

  // Inflows
  'approver sales-invoices',
  'approver service-invoices',
  'approver progress-billing-invoices',
])

  @if ($entries->count() > 0)
  <div class="card h-100">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="card-title mb-0">Pending Approval</h3>
      {{-- <div></div>
      <div></div>
      <div class="mb-3">
        <label for="sortDirection" class="form-label">Sort by:</label>
        <select wire:model.live="sortDirection" id="sortDirection" class="form-select form-control form-select-sm w-auto d-inline-block">
            <option value="desc">Newest First</option>
            <option value="asc">Oldest First</option>
        </select>
      </div> --}}
      <div class="mb-3">
        <label for="sortDirection" class="form-label">Sort by:</label>
        <select wire:model.live="sortDirection" id="sortDirection" class="form-select form-control form-select-sm w-auto d-inline-block">
            <option value="desc">Newest First</option>
            <option value="asc">Oldest First</option>
        </select>
      </div>
    </div>
    <div class="card-body p-1">
      <table class="table table-hover mb-0">
        <thead>
          <tr>
            <th class="dtheader text-start">Module</th>
            <th class="dtheader text-start">Code</th>
            <th class="dtheader text-start">Amount</th>
            <th class="dtheader text-center">Date Needed</th>
            <th class="dtheader text-center">Date Created</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($entries as $entry)
            <tr>
              <!-- Module -->
              <td>{{ $entry->module }}</td>
              <!--  Entry Name -->
              <td>
                <a href="{{ $entry->url }}" target="_blank">              
                  {{ $entry->code }}
                </a>
              </td>
              <!-- Amount -->
              <td>
                {{ format2Dec($entry->amount) }}
              </td>
              <!-- Date Needed -->
              <td class="text-center">{{ $entry->needed_date }}</td>
              <!-- Date Created -->
              <td class="text-center">{{ $entry->created_at }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
      {{-- Pagination Links --}}
      <div class="mt-3">
        {!! $entries->links(data: ['scrollTo' => false]) !!} 
      </div>
      {{-- {!! $entries->links() !!} --}}
    </div>
  </div>
  @endif

@endcanany
</div>

