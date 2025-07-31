<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">Id</th>
          <th class="dtheader">Name</th>
          <th class="dtheader">Organization</th>
          <th class="dtheader">Created</th>
          <th class="dtheader">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse($roles as $role)
          <tr>
            <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $role->id }}">
            </td>
            <td>{{ $role->id }}</td>
            <td>{{ $role->name }}</td>
            <td>{{ $role->organization?->name }}</td>
            <td>{{ date('M j, Y h:i A', strtotime($role->created_at)) }}</td>
            <td>
              <span class="text-nowrap">
                <a class="me-1 update-record" href=" {{ route('core.roles.edit', ['id' => encrypt($role->id)]) }}"><i class="ti ti-edit"></i>
                </a>
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('core.roles.destroy', $role->id) }}"><i class="ti ti-trash"></i>
                </a>
              </span>
              {{-- <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                <i class="ti ti-dots-vertical"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <a class="dropdown-item" href=" {{ route('core.roles.edit', $role->id) }}">
                    <i class="ti ti-eye me-1"></i>View Details
                  </a>
                </li>
                <li class="mt-0 mb-0">
                  <hr class="dropdown-divider">
                </li>
                <li><a class="dropdown-item" href="javascript:void(0);"><i class="ti ti-file-symlink me-1"></i>View PRF</a></li>
                <li><a class="dropdown-item" href="javascript:void(0);"><i class="ti ti-file-report me-1"></i>View Liquidation</a></li>
                <li>
                  <hr class="dropdown-divider">
                </li>
                <li><a class="dropdown-item" href="javascript:void(0);">Separated link</a></li>
              </ul> --}}
            </td>
          </tr>
        @empty
        <tr>
          <td colspan="10" class="text-center">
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
    {!! $roles->render() !!}
  </div>
</div>
