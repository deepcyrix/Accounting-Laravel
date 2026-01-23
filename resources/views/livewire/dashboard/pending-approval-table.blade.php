<div>
@canany([
  // Outflows
  "{$permission} payment-requests", 
  "{$permission} cash-advances",
  "{$permission} project-cash-advances",
  "{$permission} cash-vouchers",
  "{$permission} check-vouchers",
  "{$permission} petty-cash-vouchers",
  "{$permission} telex-vouchers",
  "{$permission} vouchers",

  // Inflows
  "{$permission} sales-invoices",
  "{$permission} service-invoices",
  "{$permission} progress-billing-invoices",
])

  {{-- @if ($wholeEntries->count() > 0) --}}
  <div class="card h-100">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="card-title mb-0">
        @if ($pendingType == 'reviewer')
          Pending Review
        @else
          Pending Approval
        @endif
      </h3>
      <div class="mb-3 d-flex justify-content-end gap-3">
        <div class="">
          <label for="sortDirection" class="form-label">Sort by:</label>
          <select wire:model.live="sortDirection" id="sortDirection" class="form-select form-control form-select-sm w-auto d-inline-block">
            <option value="desc">Newest First</option>
            <option value="asc">Oldest First</option>
          </select>
        </div>
        <div class="mb-3">
          <label for="search" class="form-label">Search:</label>
          <input type="text" 
            wire:model.live="search" 
            id="search" class="form-control form-control-sm w-auto d-inline-block">
        </div>
        
      </div>

      
    </div>
    <div class="card-body p-1">
      <!-- Loading Indicator -->
      <div class="text-center">
        <div class="text-center" wire:loading wire:target="sortDirection, search">
          <div class="spinner-grow text-blue" role="status"></div><br>
          <span>Loading..</span>
        </div>
      </div>


      <div class="table-responsive">
        <table class="table table-hover mb-0" wire:loading.remove wire:target="sortDirection, search">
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
            @forelse ($entries as $entry)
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
            @empty
              <tr>
                <td colspan="10">
                  @include('_partials.empty-state')
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      
      {{-- Pagination Links --}}
      <div class="mt-3">
        {!! $entries->links(data: ['scrollTo' => false]) !!} 
      </div>
      {{-- {!! $entries->links() !!} --}}
    </div>
  </div>
  {{-- @endif --}}

@endcanany
</div>

