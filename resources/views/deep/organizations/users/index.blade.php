@extends('_layouts.custom-header')

@section('title', 'Organization Users')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
@endsection

@section('pages-styles')
@include('_partials.tables.styles.header-dark')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/tabs.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/badge.css') }}">
<style>
  .org-logo-widget {
    max-width: 200px;
  }
  .header-menu {
    background-color: #fff;
  }
  ul.header-menu > .nav-item > .nav-link.active {
    border-bottom: 3px solid var(--tblr-blue);
    color: var(--tblr-blue);
  }
</style>
@endsection

@section('content')
<div class="container-fluid">
  @include('_partials.org-header-menu', ['organization' => $organization])

  <div id="queries-stat-totals" class="d-flex justify-content-center row px-5 mb-2">
    <div class="col-sm-6 col-lg-2">
      <a href="#" class="card card-sm border-0 p-0">
        <div class="card-body p-2">
          <div class="row align-items-center">
            <div class="col text-center">
              <div class="subheader">Total Users</div>
              <div class="fw-bold fs-2">{{ $organization->users()->count() }}</div>
            </div>
          </div>
        </div>
      </a>
    </div>
    @foreach($organization->platforms as $platform)
    <div class="col-sm-6 col-lg-2">
      <a href="#" class="card card-sm border-0 p-0">
        <div class="card-body p-2">
          <div class="row align-items-center">
            <div class="col-auto">
              <img src="{{ route('deep.platforms.retrieve', $platform->uuid) }}" height="25" alt="{{ $platform->name }}" class="ms-1">
            </div>
            <div class="col">
              <div class="subheader">{{ $platform->name }}</div>
              <div class="fw-bold fs-2">{{ $platform->users()->count() }}</div>
            </div>
          </div>
        </div>
      </a>
    </div>
    @endforeach
  </div>

  <div class="row mb-2 mt-0">
    <div class="col-9"></div>
    <div class="col-3">
      <div class="col-auto ms-auto">
        <div class="btn-list">
          <a data-bs-toggle="modal" href="#inviteUsers" role="button"
            class="btn btn-primary">
              <i class="ti ti-user-plus icon"></i>
            Invite User
          </a>
          <div class="dropdown">
            <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
              <i class="ti ti-command me-1"></i> Bulk Actions
            </button>
            <div class="dropdown-menu dropdown-menu-end">
              <a class="dropdown-item" data-bs-target="#batch-delete" data-bs-toggle="modal">
                <i class="ti ti-trash me-2"></i> Delete Selected
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div id="tag_container">
    @include('deep.organizations.users.table')
  </div>
</div>
@endsection

@section('modals')
@endsection

@section('offcanvas')
<div class="modal fade scroll-out align-top" id="inviteUsers" tabindex="-1" role="dialog" aria-labelledby="overlayInviteUsersLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable short">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="overlayInviteUsersLabel"><i class="ti ti-user-plus icon"></i> Invite Users</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form class="needs-validation" novalidate action="{{ route('deep.invitations.process') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="scroll-track-visible">
            <div class="row">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label required">First Name</label>
                  <input type="text" class="form-control" name="first_name" placeholder="First Name" required>
                  <div class="valid-feedback">
                    Looks good!
                  </div>
                  <div class="invalid-feedback">
                    Please enter first name
                  </div>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label required">Last Name</label>
                  <input type="text" class="form-control" name="last_name" placeholder="Last Name" required>
                  <div class="valid-feedback">
                    Looks good!
                  </div>
                  <div class="invalid-feedback">
                    Please enter last name
                  </div>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label required">Email</label>
                  <input type="email" class="form-control" name="email" placeholder="Email" required>
                  <div class="valid-feedback">
                    Looks good!
                  </div>
                  <div class="invalid-feedback">
                    Please enter valid email
                  </div>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Position</label>
                  <input type="text" class="form-control" name="position" placeholder="Position">
                  <div class="valid-feedback">
                    Looks good!
                  </div>
                  <div class="invalid-feedback">
                    Please enter position
                  </div>
                </div>
              </div>
              {{-- <input type="hidden" name="organization" value="{{ $organization->id }}"> --}}
              <div class="col-6 mt-1 mb-3">
                <label class="form-label required">Current Organization</label>
                <input type="hidden" name="organizations[]" value="{{ $organization->id }}">
                <input type="hidden" name="cipher" value="{{ $cipher }}">
                <select id="org-select" class="orgselect" name="organizations-display" disabled required>
                  <option value="{{ $organization->id }}" selected>{{ $organization->name }}</option>
                </select>
                <div class="valid-feedback">
                  Looks good!
                </div>
                <div class="invalid-feedback">
                  Please select organizations
                </div>
              </div>
              <div class="col-6 mb-3">
                <label class="form-label required">Roles <i>(can select multiple)</i></label>
                <select id="role-select" class="roleselect" name="roles[]" multiple required>
                  @foreach($roles as $role)
                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                  @endforeach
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
          <button type="submit" class="btn btn-primary">Invite User</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('vendor-scripts')
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.tables.ajax-table-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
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
@endsection
