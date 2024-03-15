<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all invs"></th>
          <th class="dtheader">ID</th>
          <th class="dtheader">Name</th>
          <th class="dtheader">Email</th>
          <th class="dtheader">Token</th>
          <th class="dtheader">Roles</th>
          <th class="dtheader">Organizations</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($invitations as $inv)
        <tr>
          <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $inv->id }}">
          </td>
          <td class="text-primary">{{ $inv->id }}</td>
          <td class="text-primary">
            {{ $inv->FullName }}
          </td>
          <td>
            {{ $inv->email }}
          </td>
          <td>
            <span class="copy-url">{{ $inv->token }} <i data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Copy Invitation Link" class="text-primary ti ti-copy cursor-pointer grid-cell-copyable" data-content="{{ route('invitations.accept', $inv->token) }}"></i></span>
          </td>
          <td>
            @php
              $rolex = explode(', ', $inv->roles);
              $roles = App\Models\Role::wherein('id', $rolex)->pluck('name');
            @endphp
            @foreach($roles as $role)
              <span class="badge bg-primary text-capitalize fw-normal fs-6 mb-2">
                {{ $role }}
              </span>
            @endforeach
          </td>
          <td>
            @php
              $orgs = explode(', ', $inv->organizations);
              $organizations = \App\Models\Organization::wherein('id', $orgs)->pluck('name');
            @endphp

            @foreach($organizations as $organization)
            <span class="badge bg-primary text-capitalize fw-normal fs-6 mb-2">
              {{ $organization }}
            </span>
            @endforeach
          </td>
          <td class="text-center">
            <span class="text-nowrap">
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-resend" data-url="{{ route('deep.invitations.resend', $inv->token) }}"><i class="ti ti-send"></i>
              </a>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('deep.invitations.destroy', $inv->id) }}"><i class="ti ti-trash text-decoration-none"></i>
              </a>
            </span>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="8" class="text-center">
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
      {!! $invitations->render() !!}
    </div>
</div>
