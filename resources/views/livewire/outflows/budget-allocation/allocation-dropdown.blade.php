<div>
  <!-- Loading Indicator -->
  <div class="text-center">
    <div class="text-center" wire:loading>
      <div class="spinner-grow text-blue" role="status"></div><br>
      <span>Loading..</span>
    </div>
  </div>

  <!-- Table -->
  <div class="table-responsive table-scroll" wire:loading.remove>
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="dtheader"><input class="form-check-input align-middle checkAll me-3 my-0" type="checkbox" aria-label="Select all records">@sortablelink('code','ID')</th>
          <th class="dtheader">Status</th>
          {{-- <th class="dtheader">Request Date</th> --}}
          <th class="dtheader">Approximate Date</th>
          <th class="dtheader">Frequency</th>
          <th class="dtheader">Applicable Period</th>
          <th class="dtheader text-center">Total Amount</th>
          <th class="dtheader">Processed Date</th>
          <th class="dtheader">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($budgetAllocations as $item)
          <tr>
            <!-- Code -->
            <td>
              <a href="{{ route('portal.budget-allocations.show', encrypt($item->code)) }}" target="_blank">
                {{ $item->code }}
              </a>
            </td>
            <!-- Status -->
            <td>
              @switch($item->latestStatus?->name)
                @case('Draft')
                  <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">Draft</span>
                  @break
                @case('Active')
                  <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">Ongoing</span>
                  @break
                @case('Processed')
                  <span class="badge badge-outline text-teal text-capitalize fw-normal fs-6">Completed</span>
                  @break
                @case('Payment Request Initiated')
                  <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">Payment Request Initiated</span>
                  @break
                @default
                  <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
              @endswitch
            </td>
            <!-- Request Date -->
            {{-- <td>
              {{ date('M d Y', strtotime($item->request_date)) }}
            </td> --}}
            <!-- Approximate Date -->
            <td>
              {{ date('M d Y', strtotime($item->approx_date)) }}
            </td>
            <!-- Frequency -->
            <td>{{ ucfirst($item->frequency) }}</td>
            <!-- Applicable Period -->
            <td>
              @if ($item->start_date && $item->end_date)
                {{ date('M d, Y', strtotime($item->start_date)) }} -
                {{ date('M d, Y', strtotime($item->end_date)) }}
              @elseif ($item->approx_date)
                {{ date('M d, Y', strtotime($item->approx_date)) }} 
              @else
                <span class="text-muted">No date</span>
              @endif
            </td>
            <!-- Total Amount -->
            <td class="text-center">{{ accting_format($item->total_amt) }}</td>
            <!-- Processed Date -->
            <td>{{ $item->processed_date ? date('M d, Y', strtotime($item->processed_date)) : '-'  }}</td>
            <!-- Actions -->
            <td>
              <a wire:click="confirmDelete({{ $item->id }})"
                class="text-hover text-decoration-none cursor-pointer">
                <i class="ti ti-trash"></i>
              </a>
              {{-- <a class="delete-record text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#deleteConfirmModal">
                <i class="ti ti-trash"></i>
              </a> --}}
            </td> 
          </tr>
        @empty
          <tr>
            <td colspan="7">
              @include('_partials.empty-state')
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <!-- Modal -->

  <!-- Delete Confirmation Modal -->
    <div class="modal fade @if($showDeleteModal) show d-block @endif" tabindex="-1" style="@if($showDeleteModal) display:block; @endif" aria-modal="true" role="dialog">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Confirm Deletion</h5>
            <button type="button" class="btn-close" wire:click="$set('showDeleteModal', false)"></button>
          </div>
          <div class="modal-body">
            <p>Are you sure you want to delete this record? This action cannot be undone.</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn me-auto" wire:click="$set('showDeleteModal', false)">Cancel</button>
            <button type="button" class="btn btn-danger" wire:click="deleteRecord">Delete</button>
          </div>
        </div>
      </div>
    </div>

    @if($showDeleteModal)
      <div class="modal-backdrop fade show"></div>
    @endif
</div>

@push('scripts')
@endpush
