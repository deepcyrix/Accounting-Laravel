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

  <div class="card h-100">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="card-title mb-0">
        Your Documents Awaiting Approval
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
              {{-- <th class="dtheader text-start">Review Status</th> --}}
              <th class="dtheader text-start">Description</th>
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
                <!-- Review Status -->
                {{-- <td>
                  <div class="d-flex flex-column gap-2">
                    <!-- Status Badge -->
                    @if ($entry->review_status['has_rejection'])
                      <span class="badge badge-outline text-danger">Rejected</span>
                    @else
                      <span class="badge badge-outline text-info">{{ $entry->review_status['status'] }}</span>
                    @endif

                    <!-- Reviewers/Approvers Info -->
                    <small class="text-muted">
                      @if ($entry->review_status['has_reviewers'] > 0)
                        <span class="d-block"><i class="ti ti-eye"></i> {{ $entry->review_status['has_reviewers'] }} reviewer(s)</span>
                      @else
                        <span class="d-block text-danger"><i class="ti ti-alert-triangle"></i> No reviewer(s)</span>
                      @endif

                      @if ($entry->review_status['needs_approval'] && $entry->review_status['has_approvers'] > 0)
                        <span class="d-block">✓ {{ $entry->review_status['has_approvers'] }} approver(s)</span>
                      @elseif ($entry->review_status['needs_approval'])
                        <span class="d-block text-danger"><i class="ti ti-alert-triangle"></i> No approver(s)</span>
                      @endif
                    </small>
                  </div>
                </td> --}}
                <!-- Description -->
                <td>
                  <div>
                    {{ Str::limit($entry->description, 25, '') }}
                    @if (strlen($entry->description) > 25)
                      <span
                        data-bs-toggle="tooltip"
                        data-bs-placement="bottom"
                        title="View full content"
                        >
                        <button 
                          type="button" 
                          class="btn btn-link btn-sm p-0" 
                          data-bs-toggle="modal" 
                          data-bs-target="#descriptionModal{{ $loop->index }}" 
                          style="text-decoration: none;"
                          >
                          <i class="ti ti-dots"></i>
                        </button>
                      </span>
                    @endif
                  </div>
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

      <!-- Modals for full description -->
      @foreach ($entries as $entry)
        @if (strlen($entry->description) > 25)
          <div class="modal fade" id="descriptionModal{{ $loop->index }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Description</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  {{ $entry->description }}
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
              </div>
            </div>
          </div>
        @endif
      @endforeach
    </div>
  </div>

@endcanany
</div>
