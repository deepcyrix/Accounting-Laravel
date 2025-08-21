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
          <th class="dtheader">Expected Date</th>
          <th class="dtheader">Frequency</th>
          <th class="dtheader">Applicable Period</th>
          <th class="dtheader text-center">Expected Amount</th>
          <th class="dtheader">Received Date</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($otherInflows as $item)
          <tr>
            <!-- Code -->
            <td>
              <a href="{{ route('portal.other-inflows.show', encrypt($item->code)) }}" target="_blank">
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
                @case('Received')
                  <span class="badge badge-outline text-teal text-capitalize fw-normal fs-6">Completed</span>
                  @break
                @default
                  <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
              @endswitch
            </td>
            <!-- Expected Date -->
            <td>
              {{ date('M d Y', strtotime($item->expected_date)) }}
            </td>
            <!-- Frequency -->
            <td>{{ ucfirst($item->frequency) }}</td>
            <!-- Applicable Period -->
            <td>
              @if ($item->start_date && $item->end_date)
                {{ date('M d, Y', strtotime($item->start_date)) }} -
                {{ date('M d, Y', strtotime($item->end_date)) }}
              @elseif ($item->expected_date)
                {{ date('M d, Y', strtotime($item->expected_date)) }} 
              @else
                <span class="text-muted">No date</span>
              @endif
            </td>
            <!-- Expected Amount -->
            <td class="text-center">{{ accting_format($item->total_expected_amt) }}</td>
            <!-- Received Date -->
            <td>{{ $item->received_date ? date('M d, Y', strtotime($item->received_date)) : '-'  }}</td>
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
