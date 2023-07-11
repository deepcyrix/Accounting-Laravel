{{-- <div class="table-responsive border">
  <table id="users-table" class="table table-vcenter table-mobile-md card-table"> --}}

  <div class="table-responsive border">
    <table class="table card-table table-vcenter text-nowrap datatable">
    <thead>
      <tr class="text-primary">
        <th class="text-center">User</th>
        <th>Birthday</th>
        <th>Position</th>
        <th class="text-center">Online Status</th>
        <th>Role</th>
        <th>Last Activity</th>
        <th class="text-center">Account Status</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      @forelse ($users as $user)
      <tr>
        <td>
          <div class="me-auto d-flex align-items-center">
            <div class="d-inline-block position-relative me-2">
              @if($user->avatar)
              <span class="avatar avatar-sm rounded-circle" style="background-image: url(/{{ $user->avatar }})">
              @else
              <span class="avatar avatar-sm rounded-circle">{{ initials($user->full_name) }}</span>
              @endif
            </span>
            </div>
            <div class="d-inline-block">
              <div class="text-reset fw-bold">{{ $user->full_name }}</div>
              <div class="text-muted fs-6"><i class="ti ti-mail me-1"></i> {{ $user->email }}</div>
              <div class="text-muted fs-6"><i class="ti ti-phone me-1"></i>{{ $user->phone ?? 'Not set' }}</div>
            </div>
          </div>
        </td>
        <td>
          {{ $user->birthday? date('M d, Y', strtotime($user->birthday)) : 'Not set' }}
        </td>
        <td>
          {{ $user->bio ?? 'Not set' }}
        </td>
        <td>
          <div class="text-center">
            <span class="badge bg-{{ $user->isOnline() == 'online' ? 'green':'muted' }}-lt text-capitalize fw-normal fs-6 mt-1 mb-2">{{ $user->isOnline() == 'online' ? 'online':'offline' }}</span>
          </div>
        </td>
        <td>
          @foreach($user->getRoleNames() as $role)
            <a href="#" class="role-permissions" data-bs-toggle="modal" data-role="{{ $role }}" data-id="{{ $user->id }}" data-bs-target="#modal-permissions">{{ $role }}</a>
            @if(!$loop->last), @endif
          @endforeach
        </td>
        <td>
          {{ lastLoggedIn($user) }}
        </td>
        <td>
          <div class="text-center">
            <span class="badge badge-outline text-{{ $user->is_active? 'green':'muted' }} text-capitalize fw-normal fs-6">{{ $user->is_active? 'Active':'Inactive' }}</span>
          </div>
        </td>
        <td class="p-0 pe-1">
          <a href="#" class="btn-action p-0" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover" style="text-decoration:none">
            <i class="ti ti-dots-vertical icon"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li>
              <a class="dropdown-item update-record" data-id="{{ $user->id }}" data-bs-toggle="modal" data-bs-target="#editUser" href="#">
                <i class="ti ti-pencil me-2"></i>Edit User
              </a>
            </li>
            <li>
              @if($user->is_active)
                <a class="dropdown-item status-change" href="#" data-bs-toggle="modal" data-bs-target="#modal-danger"
                data-url="{{ route('portal.organization.users.deactivate', $user->id) }}" style="color:#d63939!important">
                  <i class="ti ti-user-x me-2"></i> Disable User
                </a>
              @else
                <a class="dropdown-item status-change" href="#" data-bs-toggle="modal" data-bs-target="#modal-primary"
                data-url="{{ route('portal.organization.users.activate', $user->id) }}" style="color:#2fb344!important">
                  <i class="ti ti-user-check me-2"></i>Activate User
                </a>
              @endif
            </li>
          </ul>
         {{--  <div class="card-actions m-0">
            <div class="dropdown">
              <a href="#" class="btn-action dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="ti ti-dots-vertical icon"></i>
              </a>
              <div class="dropdown-menu dropdown-menu-end">
                <a class="dropdown-item update-record" data-id="{{ $user->id }}" data-bs-toggle="modal" data-bs-target="#editUser" href="#">Edit user</a>
                @if($user->is_active)
                  <a class="dropdown-item text-danger status-change" href="#" data-bs-toggle="modal" data-bs-target="#modal-danger"
                  data-url="{{ route('portal.organization.users.deactivate', $user->id) }}">
                    Disable user
                  </a>
                @else
                  <a class="dropdown-item text-danger status-change" href="#" data-bs-toggle="modal" data-bs-target="#modal-primary"
                  data-url="{{ route('portal.organization.users.activate', $user->id) }}">
                    Activate user
                  </a>
                @endif
              </div>
            </div>
          </div> --}}
        </td>
      </tr>
      @empty
        <tr>
          <td colspan="7" class="text-center">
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
