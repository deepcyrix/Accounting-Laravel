<div class="card">
  <div class="table-responsive table-scroll">
    <table class="table card-table table-vcenter text-nowrap datatable" data-model="period">
      <thead>
        <tr>
          <th class="dtheader"><input class="form-check-input align-middle checkAll me-3 my-0" type="checkbox" aria-label="Select all records">@sortablelink('code','ID')</th>
          <th class="dtheader">@sortablelink('project_id','Project')</th>
          <th class="dtheader">@sortablelink('customer_id','Customer')</th>
          <th class="dtheader">@sortablelink('status')</th>
          <th class="dtheader">@sortablelink('description','Description')</th>
          <th class="dtheader">@sortablelink('expected_date','Expected Date')</th>
          <th class="dtheader">@sortablelink('frequency')</th>
          <th class="dtheader">Applicable Period</th>
          <th class="dtheader">Period Amount</th>
          <th class="dtheader text-end">@sortablelink('grand_total', 'Grand Total')</th>
          <th class="dtheader">@sortablelink('created_at', 'Created At')</th>
          <th class="dtheader">Created By</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($otherinflows as $item)
          @php $accordionId = 'accordion-' . $loop->index; @endphp
          <tr>
            <!-- Code -->
            <td class="align-middle">
              <div class="d-flex align-items-center">
                <button class="accordion-button collapsed p-0 me-2"
                  type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#{{ $accordionId }}"
                  aria-expanded="false"
                  data-item_id="{{ $item->id }}"
                  data-start_date="{{ request()->start_date }}"
                  data-end_date="{{ request()->end_date }}"
                  style="width: 1.25rem; height: 1.25rem;">
                </button>

                <input class="form-check-input me-2" type="checkbox" aria-label="Select row" value="{{ $item->id }}">

                @if ($isArchive)
                  <span>{{ $item->code }}</span>
                @else
                  <a href="{{ route('portal.other-inflows.showPeriod', encrypt($item->code)) }}" class="text-decoration-none">
                    {{ $item->code }}
                  </a>
                @endif
              </div>
            </td>
            <!-- Project -->
            <td class="wrap-requestor">
              {{ $item->project?->name }}
            </td>
            <!-- Customer -->
            <td class="wrap-requestor">
              {{ $item->customer?->entry }}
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
            <!-- Description -->
            <td class="wrap-requestor">{!! nl2br($item->description) !!}</td>
            <!-- Expected Date -->
            <td>{{ date('M d Y', strtotime($item->end_date)) }}</td>
            <!-- Frequency -->
            <td>{{ ucfirst($item->period) }}</td>
            <!-- Applicable Period -->
            <td>
              {{  date('M d, Y', strtotime($item->start_date)) }} -
              {{  date('M d, Y', strtotime($item->end_date)) }}
            </td>
            <!-- Period Amount -->
            <td>
              {{ moneyFormat($item->period_amount) }}
            </td>
            <!-- Grand Total -->
            <td>{{ accting_format($item->grand_total) }}</td>
            <!-- Created At -->
            <td>{{ date('M j, Y h:i A', strtotime($item->created_at)) }}</td>
            <!-- Created By -->
            <td>{{ $item->creator?->full_name }}</td>
            <!-- Actions -->
            <td>
              @if(!$item->deleted_at)
                <!-- Start of Index Actions -->
                <span class="text-nowrap">
                  @if($item->latestStatus?->name == 'Draft' && $isArchive == false)
                    @can('update other-inflows')
                      <a class="me-1 update-recordx text-decoration-none cursor-pointer" href="{{ route('portal.other-inflows.edit', ['cipher' => encrypt($item->code), 'type' => $item->period]) }}"><i class="ti ti-edit"></i>
                      </a>
                    @endcan
                    @cannot('update other-inflows')
                      <a class="me-1 update-recordx disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                      </a>
                    @endcannot
                  @else
                    @can('update other-inflows')
                      <a class="me-1 update-recordx disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                      </a>
                    @endcan
                    @cannot('update other-inflows')
                      <a class="me-1 update-recordx disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                      </a>
                    @endcannot
                  @endif
                  @can('delete other-inflows')
                    @if($item->latestStatus?->name == 'Received' || $isArchive == true)
                      <a class="me-1 delete-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
                      </a>
                    @else
                      <a class="me-1 delete-record text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.other-inflows.destroy', $item->id) }}"><i class="ti ti-trash"></i>
                      </a>
                    @endif
                  @endcan
                  @cannot('delete other-inflows')
                    <a class="me-1 delete-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
                    </a>
                  @endcannot
                </span>
                @can('view other-inflows')
                  <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                    <i class="ti ti-dots-vertical"></i>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item text-decoration-none" href="{{ route('portal.other-inflows.show', encrypt($item->code)) }}"><i class="ti ti-file-symlink me-1"></i>View Details</a></li>
                    <li>
                      @include('_partials.copy-row')
                    </li>
                  </ul>
                @endcan
                @cannot('view other-inflows')
                  <a class="px-0 py-2 disabled-tbl-action cursor-not-allowed">
                    <i class="ti ti-dots-vertical"></i>
                  </a>
                @endcannot
                <!-- End of Index Actions -->
              @else
                <!--Start of Archive Actions -->
                <span class="text-nowrap">
                  @can('permanent-delete other-inflows')
                  <a class="me-1 delete-record text-hover text-decoration-none" href="javascript:void(0);"
                    data-url="{{ route('portal.other-inflows.forceDelete', $item->id) }}"
                    data-bs-toggle="modal" data-bs-target="#entity-delete"
                    data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                    <i class="ti ti-trash"></i>
                  </a>
                  @endcan
                  @cannot('permanent-delete other-inflows')
                  <a class="me-1 delete-record disabled-tbl-action cursor-not-allowed">
                    <i class="ti ti-trash"></i>
                  </a>
                  @endcannot
                  @can('restore other-inflows')
                  <a class="me-1 restore-record text-decoration-none cursor-pointer"
                    data-url="{{ route('portal.other-inflows.restore', $item->id) }}"
                    data-bs-toggle="modal" data-bs-target="#entity-restore"
                    data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                    <i class="ti ti-repeat"></i>
                  </a>
                  @endcan
                  @cannot('restore other-inflows')
                  <a class="me-1 restore-record disabled-tbl-action cursor-not-allowed">
                    <i class="ti ti-repeat"></i>
                  </a>
                  @endcannot
                </span>
                <!--End of Archive Actions -->
              @endif
            </td>
          </tr>

          <!-- Collapsible Row -->
          <tr class="collapse bg-light accordion-table" id="{{ $accordionId }}">
            <td colspan="13">
              @livewire('inflows.other-inflows.inflow-dropdown',[
                'item_id' => $item->id,
                'startDate' => request()->startdate,
                'endDate' => request()->enddate,
                'isArchive' => $isArchive
              ], key($item->id))
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="13" class="text-center">
              @include('_partials.empty-state')
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="px-3">
    {!! $otherinflows->appends(request()->input())->links() !!}
  </div>
</div>

@push('scripts')
<script>
  function handleLoadBreakdown(item_id, start_date, end_date) {
      if (typeof Livewire !== 'undefined') {
          Livewire.dispatch(`loadBreakdown.${item_id}`,  [item_id, start_date, end_date]);
      } else {
          console.error('Livewire is not loaded.');
      }
  }

  $('.accordion-table').on('show.bs.collapse', function (event) {
    // Find the button that triggered this accordion
    var button = $('button[data-bs-target="#' + $(this).attr('id') + '"]');

    // Get data attributes from the button
    var item_id = button.data('item_id');
    var start_date = button.data('start_date');
    var end_date = button.data('end_date');

    handleLoadBreakdown(item_id, start_date, end_date);

  });
</script>
@endpush
