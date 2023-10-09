@extends('_layouts.deep')

@section('title', 'Organization Roles Management')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
@endsection

@section('page-styles')
  {{-- @include('_partials.table-header-dark') --}}
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.forms.search')
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  {{-- @widget('user_widget') --}}
  <div id="tag_container">
    @include('core.org-roles.table')
  </div>
</div>
@endsection

@section('modals')
<div class="modal fade scroll-out align-top" id="inviteUsers" tabindex="-1" role="dialog" aria-labelledby="overlayInviteUsersLabel" aria-hidden="true" data-cy="entity-add-modal">
  <div class="modal-dialog modal-lg modal-dialog-scrollable short">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="form-title"><i class="ti ti-user-plus icon"></i> Invite Users</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form class="needs-validation" id="offcanvas-form" novalidate action="{{ route('deep.invitations.process') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
      <div class="modal-body">
        <div class="scroll-track-visible">
            <div class="row">
              <div class="col-6 mt-1 mb-3">
                <label class="form-label required">Organizations <i>(can select multiple)</i></label>
                <select id="org-select" class="orgselect" name="organizations[]" multiple required data-cy="user-organization">
                  <option value="0">Technical Side</option>
                  @foreach($organizations as $org)
                    <option value="{{ $org->id }}">{{ $org->name }}</option>
                  @endforeach
                </select>
                <div class="valid-feedback">
                  Looks good!
                </div>
                <div class="invalid-feedback">
                  Please select organizations
                </div>
               <small class="form-hint mt-1">If you cannot find the Organization, kindly <a href="">Add New</a> entry</small>
              </div>
              <div class="col-6 mb-3">
                <label class="form-label required">Roles <i>(can select multiple)</i></label>
                <select id="role-select" class="roleselect" name="roles[]" multiple required data-cy="user-role">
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
        <button type="submit" class="btn btn-primary" id="form-submit-btn" data-cy="submit">Invite User</button>
      </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('offcanvas')
@endsection

@section('vendor-scripts')
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.tables.ajax-table-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')

<script type="text/javascript">
  $(".orgselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Organizations..",
    dropdownParent: $('#inviteUsers')
  });
  $(".roleselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Roles..",
    dropdownParent: $('#inviteUsers')
  });
</script>
<script>
  $(document).on('click', '.update-record', function () {
    var user_id = $(this).data('id');
    var offcanvas = $('#offcanvas-form');
    var url = route('core.organization-roles.update', user_id);

    $('#form-title').text('Edit User');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('core.organization-roles.edit', user_id), function (data) {
      offcanvas.find('.orgselect').val(data.organizations).trigger('change');
      offcanvas.find('#role-select').val(data.roles).trigger('change');
      offcanvas.find('#form-submit-btn').text('UPDATE');
    });
  });
</script>

<script type="text/javascript">
  $('#entity-delete').on('show.bs.modal', function(e) {
    var link = $(e.relatedTarget),
      url = link.data('url'),
      modal = $(this);
    $('#entity-delete-form').attr('action', url);
  });
</script>

<script>
  // Get the organization select element
var orgSelect = document.getElementById('org-select');

// Get the role select element
var roleSelect = document.getElementById('role-select');

// Define an object to map organization IDs to their corresponding roles
var organizationRoles = {!! json_encode($organizationRoles) !!};

  // Function to filter and populate roles based on the selected organization
  function filterRoles() {
      // Get the selected organization IDs
      var selectedOrgs = Array.from(orgSelect.selectedOptions).map(option => option.value, optionx => option.text);

      // Clear the role select options
      roleSelect.innerHTML = '';

      // Iterate over the selected organization IDs
      selectedOrgs.forEach(function(orgId) {
          // Get the roles for the current organization
          var roles = organizationRoles[orgId] || [];
          // Iterate over the roles and create option elements
          roles.forEach(function(role) {
              var option = document.createElement('option');
              option.value = role.id;
              option.text = role.name + ' (' + role.organization + ')';
              roleSelect.appendChild(option);
          });
      });
  }

  // Call the filterRoles function initially to populate the roles based on the default selected organization(s)
  $(document).on('change', '#org-select', function () {
    filterRoles();
  });


</script>
@endsection
