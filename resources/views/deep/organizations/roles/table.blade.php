<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all users"></th>
          <th class="dtheader">ID</th>
          <th class="dtheader">Name</th>
          <th class="dtheader text-center">Users</th>
          <th class="dtheader">Created At</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($roles as $role)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $role->id }}">
          </td>
          <td>{{ $role->id }}</td>
          <td class="text-primary">
            <a href="{{ route('deep.users.show', encrypt($role->id)) }}">{{ $role->name }}</a>
          </td>
          <td class="text-center">{{ $role->users_count }}</td>
          <td>{{ date('M j, Y h:i A', strtotime($role->created_at)) }}</td>
          <td class="text-center">
            <span class="text-nowrap">
              <a class="me-1 update-record" data-id="{{ $role->id }}" data-bs-toggle="offcanvas" href="#add-user" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit text-decoration-none"></i>
              </a>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('deep.users.destroy', $role->id) }}"><i class="ti ti-trash text-decoration-none"></i>
              </a>
            </span>
            <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical text-decoration-none"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item" href=" {{ route('deep.users.show', $role->id) }}">
                  <i class="ti ti-eye me-1"></i>View Details
                </a>
              </li>
            </ul>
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
