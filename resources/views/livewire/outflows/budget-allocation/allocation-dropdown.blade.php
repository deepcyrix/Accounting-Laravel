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
    <table class="table card-table table-vcenter text-nowrap datatable" data-model="allocation">
      <thead>
        <tr>
          <th class="dtheader">
            <input class="form-check-input align-middle checkAll me-3 my-0" type="checkbox" aria-label="Select all records" 
            @if($parentChecked) disabled @endif {{ $parentChecked ? '' : '' }}>
            @sortablelink('code','ID')
          </th>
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
              <div class="d-flex align-items-center">
              <input class="form-check-input me-2" type="checkbox" aria-label="Select row"
                value="{{ $item->id }}" @if($parentChecked) disabled @endif {{ $parentChecked ? '' : '' }}>
                @if ($isArchive)
                  {{ $item->code }}
                @else
                  <a href="{{ route('portal.budget-allocations.show', encrypt($item->code)) }}" target="_blank">
                    {{ $item->code }}
                  </a>
                @endif
              </div>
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
              @if ($isArchive)
                <a class="restore-record text-hover text-decoration-none cursor-pointer"
                  data-bs-toggle="modal"
                  data-bs-target="#restoreConfirmModal"
                  data-component_key="{{ $item_id }}"
                  data-item-id="{{ $item->id }}">
                  <i class="ti ti-repeat"></i>
                </a>
              @else
                <a class="delete-record text-hover text-decoration-none cursor-pointer"
                  data-bs-toggle="modal"
                  data-bs-target="#deleteConfirmModal"
                  data-component_key="{{ $item_id }}"
                  data-item-id="{{ $item->id }}">
                  <i class="ti ti-trash"></i>
                </a>
              @endif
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
</div>

@push('scripts')
<script>
  window.addEventListener('notify', event => {
    const { type, message } = event.detail;

    const toastEl = document.getElementById('livewireToast');
    const toastBody = toastEl.querySelector('.toast-body');

    // Adjust toast color based on type
    toastEl.classList.remove('bg-success', 'bg-danger', 'bg-info', 'bg-warning');
    switch (type) {
      case 'success':
        toastEl.classList.add('text-white');
        toastEl.classList.add('bg-success');
        break;
      case 'error':
        toastEl.classList.add('text-white');
        toastEl.classList.add('bg-danger');
        break;
      case 'info':
        toastEl.classList.add('text-white');
        toastEl.classList.add('bg-info');
        break;
      case 'warning':
        toastEl.classList.add('text-white');
        toastEl.classList.add('bg-warning');
        break;
      default:
        toastEl.classList.add('text-secondary');
    }

    // Set message and show
    toastBody.textContent = message;

    const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
    toast.show();
  });
</script>
@endpush

