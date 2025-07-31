<div class="card">

  <div class="card-body">

    <div class="table-responsive border">
      <table class="table card-table table-vcenter datatable">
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
                    <img class="avatar avatar-sm rounded-circle"
                    src="{{ getSftpStaticFile($user->avatar) }}"
                    height="40" width="40"/>
                  @else
                    <span class="avatar avatar-sm rounded-circle"
                    id="attachment-span-tag" style="height:40px;width:40px;">{{ $user->initialName() }}</span>
                  @endif
                </span>
                </div>
                <div class="d-inline-block">
                  <div class="text-reset fw-bold">
                    <a href="#">
                      {{ $user->full_name }}
                    </a>
                  </div>
                  <div class="text-muted text-nowrap fs-6"><i class="ti ti-mail me-1"></i>{{ $user->email }}</div>
                  <div class="text-muted fs-6"><i class="ti ti-phone me-1"></i>{{ $user->phone ?? 'Not set' }}</div>
                </div>
              </div>
            </td>
            <td>
              {{ $user->birthday? date('M d, Y', strtotime($user->birthday)) : 'Not set' }}
            </td>
            <td>
              @php
                $bio = \App\Models\UserPosition::organizationWide()
                  ->userWide($user->id)->first()
              @endphp
              {{ $bio?->position ?? '' }}
            </td>
            <td>
              <div class="text-center">
                <span class="badge bg-{{ $user->isOnline() == 'online' ? 'green':'muted' }}-lt text-capitalize text-nowrap fw-normal fs-6 mt-1 mb-2">{{ $user->isOnline() == 'online' ? 'online':'offline' }}</span>
              </div>
            </td>
            <td>
              @foreach($user->roles->where('active_organization_id', auser()->active_organization_id) as $role)
                <a href="#" class="role-permissions" data-bs-toggle="modal" data-role="{{ $role->name }}" data-id="{{ $user->id }}" data-bs-target="#modal-permissions">{{ $role->name }}</a>
                @if(!$loop->last), @endif
              @endforeach
            </td>
            <td>
              {{ lastLoggedIn($user) }}
            </td>
            <td>
              <div class="text-center">
                <span class="badge badge-outline text-nowrap text-{{ $user->is_active? 'green':'muted' }} text-capitalize fw-normal fs-6">{{ $user->is_active? 'Active':'Inactive' }}</span>
              </div>
            </td>
            <td class="p-0 pe-1">
              <a href="#" class="btn-action p-0" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover" style="text-decoration:none">
                <i class="ti ti-dots-vertical icon"></i>
              </a>
              {{-- <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <a class="dropdown-item update-record" data-id="{{ $user->id }}" data-bs-toggle="modal" data-bs-target="#editUser" href="#">
                    <i class="ti ti-pencil me-2"></i>Edit User
                  </a>
                </li>
                <li>
                  <a class="dropdown-item reset-btn" data-bs-toggle="modal" data-url="{{ route('portal.organization.users.send-reset', $user->id) }}" data-bs-target="#reset-modal" href="#">
                    <i class="ti ti-lock"></i>
                    Send Reset Password
                  </a>
                </li>
                <li>
                  @if($user->is_active)
                    @if($user->organizations->count() > 1)
                      <a class="dropdown-item status-change" href="#" data-bs-toggle="modal" data-bs-target="#modal-remove"
                      data-url="{{ route('portal.organization.users.remove.organization', ['user' => $user->id, 'organization' => $organization->id]) }}" style="color:#d63939!important">
                        <i class="ti ti-user-x me-2"></i> Remove User
                      </a>
                    @else
                      <a class="dropdown-item status-change" href="#" data-bs-toggle="modal" data-bs-target="#modal-danger"
                      data-url="{{ route('portal.organization.users.deactivate', $user->id) }}" style="color:#d63939!important">
                        <i class="ti ti-user-x me-2"></i> Disable User
                      </a>
                    @endif
                    
                  @else
                    <a class="dropdown-item status-change" href="#" data-bs-toggle="modal" data-bs-target="#modal-primary"
                    data-url="{{ route('portal.organization.users.activate', $user->id) }}" style="color:#2fb344!important">
                      <i class="ti ti-user-check me-2"></i>Activate User
                    </a>
                  @endif
                </li>
              </ul> --}}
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

    {!! $users->links(data: ['scrollTo' => false]) !!}

  </div>
  
</div>
