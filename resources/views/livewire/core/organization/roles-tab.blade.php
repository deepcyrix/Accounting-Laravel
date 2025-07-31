<div class="card">

  <div class="card-body">

    <div class="table-responsive border">
      <table class="table card-table table-vcenter text-nowrap datatable">
        <thead>
          <tr>
            {{-- <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th> --}}
            <th class="dtheader">Role</th>
            {{-- <th class="dtheader">Users</th> --}}
            <th class="dtheader text-center">Created At</th>
            <th class="dtheader text-center">Actions</th>
          </tr>
        </thead>
        <tbody id="entitybody">
          @forelse ($roles as $role)
          <tr>
            {{-- <td>
              <input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $role->id }}">
            </td> --}}
            <td>
              <span class="text-primary">{{ $role->name }}</span>
            </td>
            {{-- <td>
              <span class="text-primary">{{ $role->users_count }}</span>
            </td> --}}
            <td class="text-center">{{ $role->created_at?->diffForHumans() }}</td>
            <td class="text-center">
              <a 
                class="me-1 update-record" 
                href=" {{ route('core.roles.edit', ['id' => encrypt($role->id), 'organization' => encrypt($organization->id)]) }}"><i class="ti ti-edit"></i>
              </a>
              {{-- <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('core.roles.destroy', $role->id) }}"><i class="ti ti-trash"></i>
              </a> --}}
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="10" class="text-center">
              @include('_partials.empty-with-add')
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
  
</div>
