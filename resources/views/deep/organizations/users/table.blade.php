<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all users"></th>
          <th class="dtheader">ID</th>
          <th class="dtheader">Name</th>
          <th class="dtheader">Online Status</th>
          <th class="dtheader">Last Activity</th>
          <th class="dtheader text-center">Verified?</th>
          <th class="dtheader">Role</th>
          <th class="dtheader">Position</th>
          <th class="dtheader text-center">User Status</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($users as $user)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $user->id }}">
          </td>
          <td>{{ $user->id }}</td>
          <td class="text-primary">
            <a href="{{ route('deep.users.show', encrypt($user->id)) }}">{{ $user->FullName }}</a>
            <br><small>{{ $user->email }}</small>
          </td>
          <td>
            <span class="badge bg-{{ $user->isOnline() == 'online' ? 'success':'secondary' }}-lt">{{ $user->isOnline() }}</span>
          </td>
          <td>
            {{ lastLoggedIn($user) }}
          </td>
          <td class="text-center">
            <span class="text-{{ $user->email_verified_at? 'success':'warning' }}">{{ YesNo($user->email_verified_at) }}</span>
          </td>
          <td>
            @foreach($user->getRoleNames() as $role)
              <span class="badge bg-primary text-capitalize fw-normal fs-6 mb-2">
                {{ $role }}
              </span>
            @endforeach
          </td>
          <td class="text-left">{{ substr($user->bio, 0, 20). '..' ?? 'Not set..' }}</td>
          <td class="text-center">
            <span class="badge badge-light-No">{{ $user->is_active? 'Active':'Inactive' }}</span>
          </td>
          <td class="text-center">
            <span class="text-nowrap">
              <a class="me-1 update-record" data-id="{{ $user->id }}" data-bs-toggle="offcanvas" href="#add-user" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit text-decoration-none"></i>
              </a>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('deep.users.destroy', $user->id) }}"><i class="ti ti-trash text-decoration-none"></i>
              </a>
            </span>
            <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical text-decoration-none"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item" href=" {{ route('deep.users.show', $user->id) }}">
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
      {!! $users->render() !!}
    </div>
</div>

