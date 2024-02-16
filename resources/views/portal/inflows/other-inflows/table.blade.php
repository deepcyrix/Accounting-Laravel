<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">@sortablelink('code','ID')<x-sorter/></th>
          <th class="dtheader">@sortablelink('project_id','Project')<x-sorter/></th>
          <th class="dtheader">@sortablelink('status')<x-sorter/></th>
          <th class="dtheader">@sortablelink('description','Description')<x-sorter/></th>
          <th class="dtheader">@sortablelink('expected_date','Expected Date')<x-sorter/></th>
          <th class="dtheader">@sortablelink('frequency')<x-sorter/></th>
          <th class="dtheader text-center">Applicable Period</th>
          <th class="dtheader text-end">@sortablelink('expected_amt', 'Expected Amount(PHP)')<x-sorter/></th>
          <th class="dtheader text-end">@sortablelink('received_date','Received Date')<x-sorter/></th>
          <th class="dtheader text-center">@sortablelink('created_at', 'Created At')<x-sorter /></th>
          <th class="dtheader text-center">Created By</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($otherinflows as $record)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $record->id }}">
          </td>
          <td class="text-primary">
            @if($record->deleted_at)
            {{ $record->code }}
            @else
            <a href="{{ route('portal.other-inflows.show', encrypt($record->code)) }}">{{ $record->code }}</a>
            @endif
          </td>
          <td>{{ $record->project?->name }}</td>
          <td>
            @switch($record->status)
              @case('draft')
                <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">Draft</span>
              @break
              @case('active')
                <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">Ongoing</span>
                @break
              @case('received')
                <span class="badge badge-outline text-teal text-capitalize fw-normal fs-6">Completed</span>
                @break
              @default
                <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
            @endswitch
          </td>
          <td>{{ $record->description }}</td>
          <td class="text-center">
            {{ date('M d, Y', strtotime($record->expected_date)) }}
          </td>
          <td>{{ ucfirst($record->frequency) }}</td>
          <td class="text-center">
            @if($record->start_date)
            {{  date('M d, Y', strtotime($record->start_date)) }} -
            {{  date('M d, Y', strtotime($record->end_date)) }}
            @else
            -
            @endif
          </td>
          <td style="max-width: 300px;" class="text-end">{{ accting_format($record->total_expected_amt) }}</td>
          <td class="text-center">
            {{ $record->received_date? date('M d, Y', strtotime($record->received_date)) : '-'  }}
          </td>
          <td class="text-center">{{ $record->created_at?->diffForHumans() }}</td>
          <td class="text-center">{{ $record->creator_id == auser()->id ? 'You' : $record->creator?->full_name }}</td>
          <td class="text-center">
            @if(!$record->deleted_at)
            <!-- Start of Index Actions -->
            <span class="text-nowrap">
              @can('update other-inflows')
                @if($record->status == 'draft')
                <a class="me-1 update-recordx" href="{{ route('portal.other-inflows.edit', ['cipher' => encrypt($record->code), 'type' => $record->frequency]) }}"><i class="ti ti-edit"></i>
                </a>
                @endif
              @endcan
              @can('delete other-inflows')
              <a class="me-1 delete-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.other-inflows.destroy', $record->id) }}"><i class="ti ti-trash"></i>
              </a>
              @endcan
            </span>
            @can('view other-inflows')
            <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="{{ route('portal.other-inflows.show', encrypt($record->code)) }}"><i class="ti ti-file-symlink me-1"></i>View Details</a></li>
            </ul>
            @endcan
            <!-- End of Index Actions -->
            @else
              <!--Start of Archive Actions -->
              <span class="text-nowrap">
                @can('permanent-delete other-inflows')
                <a class="me-1 delete-record" href="javascript:void(0);"
                  data-url="{{ route('portal.other-inflows.forceDelete', $record->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-delete"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                  <i class="ti ti-trash icon"></i>
                </a>
                @endcan
                @can('restore other-inflows')
                <a class="me-1 restore-record" href="javascript:void(0);"
                  data-url="{{ route('portal.other-inflows.restore', $record->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-restore"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                  <i class="ti ti-repeat icon"></i>
                </a>
                @endcan
              </span>
              <!--End of Archive Actions -->
            @endif
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="12" class="text-center">
            @include('_partials.empty-with-add')
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="px-3">
      {!! $otherinflows->render() !!}
    </div>
</div>
