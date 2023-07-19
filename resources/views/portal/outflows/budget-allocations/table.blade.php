<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">@sortablelink('code','BAID')<x-sorter/></th>
          <th class="dtheader">@sortablelink('project_id','Project')</th>
          <th class="dtheader">@sortablelink('status','Status')<x-sorter/></th>
          <th class="dtheader">@sortablelink('requestor','Requested By')<x-sorter/></th>
          <th class="dtheader">@sortablelink('purpose','Purpose')<x-sorter/></th>
          <th class="dtheader">@sortablelink('frequency')<x-sorter/></th>
          <th class="dtheader">@sortablelink('approx_date','Approximate Date')<x-sorter/></th>
          <th class="dtheader text-center">Applicable Period</th>
          <th class="dtheader">@sortablelink('request_date','Request Date')<x-sorter/></th>
          <th class="dtheader">@sortablelink('total_amt','Total Breakdown (PHP)')<x-sorter/></th>
          <th class="dtheader text-center">Created At</th>
          <th class="dtheader text-center">Created By</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($allocations as $record)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $record->id }}">
          </td>
          <td class="text-primary">
            <a class="show-record" href="{{ route('portal.budget-allocations.show', vaultin($record->code)) }}">{{ $record->code }}</a>
          </td>
          <td>
            {{ $record->project->name }}
          </td>
          <td>
            @switch($record->status)
              @case('processed')
                <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Processed</span>
                @break
              @case('active')
                <span class="mt-2 badge badge-outline text-warning text-capitalize fw-normal fs-6 mb-2">Active</span>
                @break
              @default
                <span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">None</span>
            @endswitch
          </td>
          <td>
            {{ ucwords($record->requestor) }}
          </td>
          <td>
            {{ substr($record->purpose, 0, 20).'...' }}
          </td>
          <td>
            {{ ucfirst($record->frequency) }}
          </td>
          <td class="text-center">
            {{ date('M d, Y', strtotime($record->approx_date)) }}
          </td>
          <td class="text-center">
            @if($record->start_date)
            {{  date('M d, Y', strtotime($record->start_date)) }} -
            {{  date('M d, Y', strtotime($record->end_date)) }}
            @else
            -
            @endif
          </td>
          <td>
            {{ date('M d, Y', strtotime($record->request_date)) }}
          </td>
          <td class="text-end">
            {{ accting_format($record->total_amt) }}
          </td>
          <td class="text-center">{{ $record->created_at->diffForHumans() }}</td>
          <td class="text-center">{{ $record->creator->full_name }}</td>
          <td class="text-center">
            @if(!$record->deleted_at)
            <!-- Start of Index Actions -->
            <span class="text-nowrap">
              @if($record->status == 'active')
              @can('update budgetallocations')
              <a class="me-1 update-record" href="{{ route('portal.budget-allocations.edit', vaultin($record->code)) }}"><i class="ti ti-edit"></i>
              </a>
              @endcan
              @endif
              @can('delete budgetallocations')
              <a class="delete-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.budget-allocations.destroy', $record->id) }}"><i class="ti ti-trash"></i>
              </a>
              @endcan
            </span>
            @can('view budgetallocations')
            <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item" href=" {{ route('portal.budget-allocations.show', vaultin($record->code)) }}">
                  <i class="ti ti-eye me-1"></i>View Details
                </a>
              </li>
            </ul>
            @endcan
            <!-- End of Index Actions -->
            @else
            <!--Start of Archive Actions -->
            <span class="text-nowrap">
              @can('restore budgetallocations')
              <a class="me-1 delete-record" href="javascript:void(0);"
                data-url="{{ route('portal.budget-allocations.forceDelete', $record->id) }}"
                data-bs-toggle="modal" data-bs-target="#entity-delete"
                data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                <i class="ti ti-trash icon"></i>
              </a>
              @endcan
              @can('permanent-delete budgetallocations')
              <a class="me-1 restore-record" href="javascript:void(0);"
                data-url="{{ route('portal.budget-allocations.restore', $record->id) }}"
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
          <td colspan="14" class="text-center">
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
      {!! $allocations->render() !!}
    </div>
</div>
