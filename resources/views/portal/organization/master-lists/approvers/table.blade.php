<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all approvers"></th>
          <th class="dtheader">@sortablelink('code')</th>
          <th class="dtheader">@sortablelink('name')</th>
          <th class="dtheader">@sortablelink('position')</th>
          <th class="dtheader">@sortablelink('created_at', 'Created At')</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($approvers as $approver)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $approver->id }}">
          </td>
          <td>
            <a href="#">
              {{ $approver->code }}
            </a>
          </td>
          <td>{{ $approver->name }}</td>
          <td>{{ $approver->position }}</td>
          <td>{{ date('M j, Y h:i A', strtotime($approver->created_at)) }}</td>
          <td class="text-end">
            <span class="text-nowrap">
              @can('update approvers')
                <a class="me-1 update-approver text-decoration-none" id="approver-edit" data-id="{{ encrypt($approver->id) }}" data-bs-toggle="modal" data-bs-target="#modal-edit-approver"><i class="ti ti-edit"></i>
                </a>
              @endcan
              @cannot('update approvers')
                <a style="cursor:not-allowed;" class="me-1 update-approver disabled-tbl-action" id="approver-edit"><i class="ti ti-edit"></i>
                </a>
              @endcannot
              @can('delete approvers')
                <a href="javascript:void(0);" class="text-decoration-none text-hover" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.approvers.destroy', $approver->id) }}"><i class="ti ti-trash"></i>
                </a>
              @endcan
              @cannot('delete approvers')
                <a style="cursor:not-allowed;" class="disabled-tbl-action"><i class="ti ti-trash"></i>
                </a>
              @endcannot
            </span>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" class="text-center">
            @include('_partials.empty-with-add')
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="px-3">
      {!! $approvers->render() !!}
    </div>
</div>

