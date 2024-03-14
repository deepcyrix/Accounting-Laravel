<style>
  .table-scroll {
    position: relative;
    width:100%;
    z-index: 1;
    overflow: auto;
    max-height: 88vh;
  }
  .table-scroll table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    white-space: nowrap;
  }
th:nth-child(1),
 td:nth-child(1) {
   position: -webkit-sticky;
   position: sticky;
   left: 0;
   z-index: 10;
   border-right: 0px solid #ccd6e6;
   color: #2487c8;
   font-weight: normal;
   background: white;
   box-shadow: rgba(17, 17, 26, 0.1) 1px 0px 5px;
   padding-right: 2em;
}
 </style>
<div class="card">
  <div class="table-scroll">
    <table class="table card-table table-responsive table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="dtheader"><input class="form-check-input align-middle checkAll my-0" style="margin-right: 15px" type="checkbox" aria-label="Select all records">@sortablelink('code','ID')</th>
          <th class="dtheader">@sortablelink('project_id','Project')</th>
          <th class="dtheader">@sortablelink('status')</th>
          <th class="dtheader">@sortablelink('description','Description')</th>
          <th class="dtheader">@sortablelink('expected_date','Expected Date')</th>
          <th class="dtheader">@sortablelink('frequency')</th>
          <th class="dtheader">Applicable Period</th>
          <th class="dtheader text-end">@sortablelink('currency')</th>
          <th class="dtheader text-end">@sortablelink('expected_amt', 'Expected Amount')</th>
          <th class="dtheader">@sortablelink('received_date','Received Date')</th>
          <th class="dtheader">@sortablelink('created_at', 'Created At')</th>
          <th class="dtheader">Created By</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($otherinflows as $record)
        <tr>
          <td class="text-primary">
            <input class="form-check-input my-0 align-middle" style="margin-right: 12px" type="checkbox" aria-label="Select row" value="{{ $record->id }}">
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
          <td>
            {{ date('M d, Y', strtotime($record->expected_date)) }}
          </td>
          <td>{{ ucfirst($record->frequency) }}</td>
          <td>
            @if($record->start_date)
            {{  date('M d, Y', strtotime($record->start_date)) }} -
            {{  date('M d, Y', strtotime($record->end_date)) }}
            @else
            -
            @endif
          </td>
          <td style="max-width: 50px;" class="text-end">
            {{ $record->moneyable?->iso_code ?? 'PHP' }}
          </td>
          <td style="max-width: 300px;" class="text-end">{{ accting_format($record->total_expected_amt) }}</td>
          <td>
            {{ $record->received_date? date('M d, Y', strtotime($record->received_date)) : '-'  }}
          </td>
          <td>{{ date('M j, Y h:m A', strtotime($record->created_at)) }}</td>
          <td>{{ $record->creator_id == auser()->id ? 'You' : $record->creator?->full_name }}</td>
          <td class="text-end">
            @if(!$record->deleted_at)
            <!-- Start of Index Actions -->
            <span class="text-nowrap">
              @if($record->status == 'draft')
                @can('update other-inflows')
                <a class="me-1 update-recordx text-decoration-none" href="{{ route('portal.other-inflows.edit', ['cipher' => encrypt($record->code), 'type' => $record->frequency]) }}"><i class="ti ti-edit"></i>
                </a>
                @endcan
                @cannot('update other-inflows')
                <a style="cursor:not-allowed;" class="me-1 update-recordx disabled-tbl-action"><i class="ti ti-edit"></i>
                </a>
                @endcannot
              @else
                @can('update other-inflows')
                  <a style="cursor:not-allowed;" class="me-1 update-recordx disabled-tbl-action"><i class="ti ti-edit"></i>
                  </a>
                @endcan
                @cannot('update other-inflows')
                  <a style="cursor:not-allowed;" class="me-1 update-recordx disabled-tbl-action"><i class="ti ti-edit"></i>
                  </a>
                @endcannot
              @endif
              @can('delete other-inflows')
              <a class="me-1 delete-record text-hover text-decoration-none" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.other-inflows.destroy', $record->id) }}"><i class="ti ti-trash"></i>
              </a>
              @endcan
              @cannot('delete other-inflows')
              <a style="cursor:not-allowed;" class="me-1 delete-record disabled-tbl-action"><i class="ti ti-trash"></i>
              </a>
              @endcannot
            </span>
            @can('view other-inflows')
            <a style="cursor:pointer;" class="px-0 py-2 text-decoration-none" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item text-decoration-none" href="{{ route('portal.other-inflows.show', encrypt($record->code)) }}"><i class="ti ti-file-symlink me-1"></i>View Details</a></li>
              <li>
                @include('_partials.copy-row')
              </li>
            </ul>
            @endcan
            @cannot('view other-inflows')
            <a style="cursor:not-allowed;" class="px-0 py-2 disabled-tbl-action">
              <i class="ti ti-dots-vertical"></i>
            </a>
            @endcannot
            <!-- End of Index Actions -->
            @else
              <!--Start of Archive Actions -->
              <span class="text-nowrap">
                @can('permanent-delete other-inflows')
                <a class="me-1 delete-record text-hover text-decoration-none" href="javascript:void(0);"
                  data-url="{{ route('portal.other-inflows.forceDelete', $record->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-delete"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                  <i class="ti ti-trash"></i>
                </a>
                @endcan
                @cannot('permanent-delete other-inflows')
                <a style="cursor:not-allowed;" class="me-1 delete-record disabled-tbl-action">
                  <i class="ti ti-trash"></i>
                </a>
                @endcannot
                @can('restore other-inflows')
                <a class="me-1 restore-record text-decoration-none" href="javascript:void(0);"
                  data-url="{{ route('portal.other-inflows.restore', $record->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-restore"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                  <i class="ti ti-repeat"></i>
                </a>
                @endcan
                @cannot('restore other-inflows')
                <a style="cursor:not-allowed;" class="me-1 restore-record disabled-tbl-action">
                  <i class="ti ti-repeat"></i>
                </a>
                @endcannot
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
