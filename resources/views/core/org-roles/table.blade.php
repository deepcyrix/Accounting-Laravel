<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all users"></th>
          <th class="dtheader">ID</th>
          <th class="dtheader">Name</th>
          <th class="dtheader">Roles</th>
          <th class="dtheader">Organizations</th>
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
            {{-- <a href="{{ route('deep.users.show', encrypt($user->id)) }}"> --}}
              {{ $user->FullName }}
            {{-- </a> --}}
            <br><small>{{ $user->email }}</small>
          </td>
          <td>
            @forelse($user->organizations as $org)
              {{ setPermissionsTeamId($org->id) }}
              @foreach($user->roles()->get() as $role)
                <span class="badge bg-primary text-capitalize fw-normal fs-6 mb-2">
                  {{ $role->name }}
                </span>
              @endforeach
              @empty
                {{ setPermissionsTeamId(1) }}
                @foreach($user->roles as $role)
                  <span class="badge bg-primary text-capitalize fw-normal fs-6 mb-2">
                    {{ $role->name }}
                  </span>
                @endforeach
            @endforelse
          </td>
          <td>
            @foreach($user->organizations as $org)
              <span class="badge bg-primary text-capitalize fw-normal fs-6 mb-2">
                {{ $org->name }}
              </span>
            @endforeach
          </td>
          <td class="text-center">
            <span class="badge badge-light-No">{{ $user->is_active? 'Active':'Inactive' }}</span>
          </td>
          <td class="text-center">
            <span class="text-nowrap">
              <a class="me-1 update-record" data-id="{{ $user->id }}" data-bs-toggle="modal" href="#inviteUsers" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
              </a>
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

