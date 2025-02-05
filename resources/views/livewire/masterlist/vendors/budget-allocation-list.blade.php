<div id="tag_container" class="mt-3 mb-3">
  <h3>Budget Allocations</h3>
  <div class="card">
    <div class="table-responsive">
      <table class="table card-table table-vcenter text-nowrap datatable">
        <thead>
          <tr>
            {{-- <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th> --}}
            <th class="dtheader">PRFID</th>
            <th class="dtheader">Status</th>
            <th class="dtheader">Approximate Date</th>
            <th class="dtheader">Applicable Period</th>
            <th class="dtheader">Requested By</th>
            <th class="dtheader">Total Amount</th>
            <th class="dtheader text-center">Created At</th>
          </tr>
        </thead>
        <tbody id="entitybody">
          @forelse ($budgetAllocations as $record)
            <tr>
              {{-- <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $record->id }}">
              </td> --}}
              <td>
                <a href="{{ route('portal.budget-allocations.show', encrypt($record->code)) }}" target="_blank">
                  {{ $record->code }}
                </a>
              </td>
              <td>
                @switch($record->status)
                  @case('draft')
                    <span class="badge badge-outline text-muted text-capitalize fw-normal fs-6">Draft</span>
                    @break
                  @case('processed')
                    <span class="badge badge-outline text-teal text-capitalize fw-normal fs-6">Completed</span>
                    @break
                  @case('active')
                    <span class="badge badge-outline text-lime text-capitalize fw-normal fs-6">Ongoing</span>
                    @break
                  @default
                    <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
                @endswitch
              </td>
              <td>{{ date('M d Y', strtotime($record->approx_date)) }}</td>
              <td>
                @if($record->start_date)
                  {{  date('M d, Y', strtotime($record->start_date)) }} -
                  {{  date('M d, Y', strtotime($record->end_date)) }}
                @else
                  -
                @endif
              </td>
              <td>{{ ucwords($record->requestor) }}</td>
              <td>{{ format2Dec($record->total_amt) }}</td>
              <td class="text-center">{{ $record->created_at?->diffForHumans() }}</td>
            </tr>
          @empty
          <tr>
            <td colspan="10" class="text-center">
              @include('_partials.empty-with-add')
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="px-3">
      {!! $budgetAllocations->links(data: ['scrollTo' => false]) !!}
    </div>
  </div>
</div>