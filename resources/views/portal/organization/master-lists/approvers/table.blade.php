<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all approvers"></th>
          <th class="dtheader">@sortablelink('code')<x-sorter /></th>
          <th class="dtheader">@sortablelink('name')<x-sorter /></th>
          <th class="dtheader">@sortablelink('position')<x-sorter /></th>
          <th class="dtheader text-center">@sortablelink('created_at', 'Created At')<x-sorter /></th>
          <th class="dtheader text-center">Actions</th>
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
          <td class="text-center">{{ $approver->created_at?->diffForHumans() }}</td>
          <td class="text-center">
            <span class="text-nowrap">
              @can('update approvers')
                <a class="me-1 update-approver" id="approver-edit" data-id="{{ encrypt($approver->id) }}" data-bs-toggle="modal" data-bs-target="#modal-edit-approver"><i class="ti ti-edit"></i>
                </a>
              @endcan
              @can('delete approvers')
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.approvers.destroy', $approver->id) }}"><i class="ti ti-trash"></i>
                </a>
              @endcan
            </span>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="14" class="text-center">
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

