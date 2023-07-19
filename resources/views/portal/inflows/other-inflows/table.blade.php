<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">@sortablelink('code','OTID')<x-sorter/></th>
          <th class="dtheader">@sortablelink('project_id','Project')</th>
          <th class="dtheader">@sortablelink('status')</th>
          <th class="dtheader">@sortablelink('description','Description')</th>
          <th class="dtheader">@sortablelink('expected_date','Expected Date')</th>
          <th class="dtheader">@sortablelink('frequency')</th>
          <th class="dtheader text-center">Applicable Period</th>
          <th class="dtheader">@sortablelink('expected_amt', 'Expected Amount')</th>
          {{-- <th class="dtheader">@sortablelink('actual_amt', 'Actual Amount')</th> --}}
          <th class="dtheader text-end">@sortablelink('received_date','Received Date')</th>
          <th class="dtheader text-center">Created At</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($otherinflows as $record)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $record->id }}">
          </td>
          <td class="text-primary">
            <a href="{{ route('portal.other-inflows.show', vaultin($record->code)) }}">{{ $record->code }}</a>
          </td>
          <td>{{ $record->project->name ?? '' }}</td>
          <td>
            @switch($record->status)
              @case('received')
                <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Received</span>
                @break
              @case('active')
                <span class="mt-2 badge badge-outline text-warning text-capitalize fw-normal fs-6 mb-2">Active</span>
                @break
              @default
                <span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">None</span>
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
          <td style="max-width: 300px;" class="text-center">{{ accting_format($record->total_expected_amt) }}</td>
          {{-- <td style="max-width: 300px;" class="text-center">{{ accting_format($record->actual_amt) }}</td> --}}
          <td class="text-center">
            {{ $record->received_date? date('M d, Y', strtotime($record->received_date)) : '-'  }}
          </td>
          <td class="text-center">{{ $record->created_at->diffForHumans() }}</td>
          <td class="text-center">
            @if(!$record->deleted_at)
            <!-- Start of Index Actions -->
            <span class="text-nowrap">
              {{-- <a class="me-1 update-record" data-id="{{ $record->id }}" data-code="{{ vaultin($record->code) }}" data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
              </a> --}}
              @can('update otherinflows')
                @if($record->status != 'received')
                <a class="me-1 update-recordx" href="{{ route('portal.other-inflows.edit', vaultin($record->code)) }}"><i class="ti ti-edit"></i>
                </a>
                @endif
              @endcan
              @can('delete otherinflows')
              <a class="me-1 delete-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.other-inflows.destroy', $record->id) }}"><i class="ti ti-trash"></i>
              </a>
              @endcan
            </span>
            @can('view otherinflows')
            <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="javascript:void(0);"><i class="ti ti-file-symlink me-1"></i>View PRF</a></li>
              <li><a class="dropdown-item" href="javascript:void(0);"><i class="ti ti-file-report me-1"></i>View Liquidation</a></li>
              <li>
                <hr class="dropdown-divider">
              </li>
              <li><a class="dropdown-item" href="javascript:void(0);">Separated link</a></li>
            </ul>
            @endcan
            <!-- End of Index Actions -->
            @else
              <!--Start of Archive Actions -->
              <span class="text-nowrap">
                @can('permanent-delete otherinflows')
                <a class="me-1 delete-record" href="javascript:void(0);"
                  data-url="{{ route('portal.other-inflows.forceDelete', $record->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-delete"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                  <i class="ti ti-trash icon"></i>
                </a>
                @endcan
                @can('restore otherinflows')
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
          <td colspan="11" class="text-center">
            <div class="empty">
              <div class="mb-3">
                <i class="ti ti-mood-sad icon" style="font-size: 3rem"></i>
              </div>
              <p class="empty-title">No results found</p>
              <p class="empty-subtitle text-muted">
                Try adjusting your search or filter to find what you're looking for.
              </p>
            </div>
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
