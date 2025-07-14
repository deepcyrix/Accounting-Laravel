<div>
  <div class="row">

    <div class="col-md-6">
      <input type="text" class="form-control" id="search-org-table" placeholder="Search organization..."
      wire:model.live="search">
    </div>

    <div class="col-md-4">
      <!-- Blank Space -->
    </div>

    {{-- <div class="col-md-2">
      <a class="btn btn-primary"
        href="#addOrganization"
        data-bs-toggle="modal">
        Add Organization
      </a>
    </div> --}}

  </div>

  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="dtheader">Logo</th>
          <th class="dtheader">Organization Name</th>
          <th class="dtheader">Roles</th>
          <th class="dtheader text-center">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($user_organizations as $index => $organization)
          <tr>
            <td>
              @if ($organization->icon_logo)
                <img src="{{ getSftpStaticFile($organization->icon_logo) }}"
                    alt="{{ "{$organization->name}-Logo" }}"
                    class="rounded-circle" width="50" height="50">
              @else
                <span class="avatar avatar-sm mb-3 rounded">
                  {{ strtoupper($organization->name[0]) }}
                </span>
              @endif
            </td>
            <td>{{ $organization->name }}</td>
            <td>
              @forelse ($roleOrganizations[$organization->code] as $role)
                <span class="badge bg-primary">{{ $role }}</span>
              @empty
                No Role Assigned
              @endforelse
            </td>
            <td class="d-flex flex-column justify-content-between">
              <a href="#editRole"
                class="btn btn-outline-primary btn-md mb-2 edit-roles"
                data-organization="{{ encrypt($organization->id) }}"
                data-user="{{ encrypt($user->id) }}"
                data-bs-toggle="modal">
                <i class="ti ti-edit me-2"></i> Edit Roles
              </a>
              <a href="#modal-remove-organization"
                class="btn btn-outline-danger btn-md mt-auto remove-organization"
                data-url="{{ route('core.organization-roles.removeOrganization', ['organization'=> encrypt($organization->id), 'user'=> encrypt($user->id)]) }}"
                data-bs-toggle="modal">
                <i class="ti ti-unlink me-2"></i> Remove from Organization
              </a>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="text-center">No organizations found.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
    <div class="px-3">
      {!! $user_organizations->links(data: ['scrollTo' => false]) !!}
    </div>
  </div>

</div>

@push('modals-push')
  <div class="modal fade scroll-out" id="editRole" tabindex="-1" role="dialog" aria-labelledby="editUserLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable short modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editUserLabel">Edit user's Roles to the Organization</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
      <form class="needs-validation" id="edit-role-form" novalidate action="" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
      <div class="modal-body">
        <div class="scroll-track-visible">
          <div class="row">
            <div class="col-12 mb-3">
              <label class="form-label required">Role</label>
              <select class="roleselect form-control" name="roles[]" multiple required>
                {{-- @foreach($roles as $role)
                  <option value="{{ $role->id }}"> {{ $role->name }}</option>
                @endforeach --}}
              </select>
              <div class="valid-feedback">
                Looks good!
              </div>
              <div class="invalid-feedback">
                Please select roles
              </div>
            </div>
          </div>
        </div>
      </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary" id="form-submit-btn">Save changes</button>
        </div>
      </form>
      </div>
    </div>
  </div>

  <div class="modal modal-blur fade" id="modal-remove-organization" tabindex="-1" role="dialog" data-bs-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-danger"></div>
        <div class="modal-body text-center py-4">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
          <h3>Warning: Removing This User from the Organization</h3>
          <div class="text-muted">
            <p>Removing this user will revoke all assigned roles and permissions within the organization. This action cannot be undone. Are you sure you want to proceed?</p>
          </div>
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col">
                <button data-bs-dismiss="modal" class="btn w-100">
                  Cancel
                </button>
              </div>
              <div class="col">
                <form id="entity-delete-form" method="POST">
                  @csrf
                  @method('POST')
                  <button type="submit" id="btn-confirmed-cancelrecon" class="btn btn-danger w-100">
                    Remove from Organization
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade scroll-out" id="addOrganization" tabindex="-1" role="dialog" aria-labelledby="editUserLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable short modal-dialog-centered">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title" id="editUserLabel">Add User to an Organization</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <form action="{{ route('core.organization-roles.addOrganizationToUser', encrypt($user->id)) }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="modal-body">
            <div class="scroll-track-visible">
              <div class="row">
                <div class="col-12 mb-3">
                  <label class="form-label required">Organization</label>
                  <select class="organizationselect form-control" name="organizations[]" multiple required>
                    <option value="" disabled>Select Organization</option>
                    @foreach ($organizations as $organization)
                      <option value="{{ encrypt($organization->code) }}">
                        {{ $organization->name }}
                      </option>
                    @endforeach
                  </select>
                </div>
              </div>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary" id="form-submit-btn">Save changes</button>
          </div>
        </form>

      </div>
    </div>
  </div>
@endpush

@push('scripts')

<script>
  $(".roleselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Roles..",
    dropdownParent: $('#editRole')
  });

  $(".organizationselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Roles..",
    dropdownParent: $('#addOrganization')
  });
</script>

<script>
  $(document).on('click', '.edit-roles', function(){
    var value_organization = $(this).data('organization');
    var value_user = $(this).data('user');
    var roleElement = $('.roleselect');

    var form = $('#edit-role-form');
    var url = route('core.organization-roles.update', {
      user: value_user,
      organization: value_organization,
    });

    form.attr('action', url);
    form.find('input[name=_method]').val('PATCH');

    if(value_organization && value_user) {
      $.ajax({
        url: route('core.organization-roles.fetch',{
          organization: value_organization, 
          user: value_user
        }),
        method: 'GET',
        success: function(response) {
          roleElement.empty(); // Clear existing options
          $.each(response.roles, function(key, value) {
            var option = $('<option></option>').attr('value', value.id).text(value.name);
            // Check if role is already assigned to the user and set selected
            if (response.user_roles.includes(value.id)) {
                option.attr('selected', 'selected');
            }
            roleElement.append(option); // Add fetched options
          });
        }
      });
    }
  });
</script>

<script>
  $('#modal-remove-organization').on('show.bs.modal', function(e) {
    var link = $(e.relatedTarget),
      url = link.data('url'),
      modal = $(this);
    $('#entity-delete-form').attr('action', url);
  });
</script>
@endpush
