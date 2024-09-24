@extends('_layouts.portal')

@section('title', $organization->name. ' Users')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
@endsection

@section('page-styles')
  <link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/badge.css') }}">
  <link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
  <style>
    .table-responsive {
      border-radius: 5px;
    }
    .table thead th, .markdown > table thead th {
      color: var(--tblr-primary);
      background: #fff;
      padding: 0.7rem;
    }
    table#users-table tbody > tr > td:last-child {
      width: 10px;
    }
    .theme-dark .dropdown-menu-end > .dropdown-item {
      color: #fff !important;
    }
    .theme-dark .dropdown-menu-end > .dropdown-item.text-danger{
      color: red !important;
    }
    .form-check-input:checked {
      background-color: var(--tblr-azure);
    }
    .form-check-input:disabled {
      opacity: 1;
    }
    .alert-container .alert{
      width: 448px;
      margin-bottom: 0px;
    }
  </style>
@endsection
@section('header-actions')
<div class="col-auto ms-auto">
  <div class="alert-container p-0" id="alert-con" >
    @include('_partials.error-alert')
    @include('_partials.warning-alert')
    @include('_partials.danger-alert')
    @include('_partials.info-alert')
  </div>
</div>
@endsection
@section('content')
  <div class="container-fluid">
    <div class="card">
      <div class="row g-0">
        <div class="col-3 d-md-block border-end">
          @include('portal.organization._partials.sidemenu')
        </div>
        <div class="col d-flex flex-column mb-4">
          <div class="card-body">
            {{-- <h2 class="mt-1 mb-4">Users</h2> --}}
            <div class="row mb-3">
              <div class="col-4">
                @include('_partials.forms.search')
              </div>
              <div class="col-auto ms-auto">
                <div class="btn-list">
                  <a href="{{ route('portal.organization.roles.index') }}" class="btn btn-outline-primary">
                    Manage Roles
                  </a>
                  <a href="{{ route('portal.organization.invitations.index') }}" class="btn btn-outline-primary">
                    Invited Users
                  </a>
                  <div class="dropdown">
                    <button id="create-dropdown" class="btn btn-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
                      <i class="ti ti-user-plus icon"></i>Invite User
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                      <a data-bs-toggle="modal" href="#editUser" role="button"
                        href="#" class="dropdown-item store-record">
                        <i class="ti ti-users-plus me-2"></i>New User
                      </a>
                      <a class="dropdown-item" id="avail-record" href="#availableUser" role="button"
                        data-bs-toggle="modal">
                        <i class="ti ti-user-up me-2"></i>Add to Organization
                      </a>
                    </div>
                  </div>
                  @if ($activities->count() > 0)
                    <a href="" class="btn btn-outline-primary mb-1" data-bs-toggle="modal" data-bs-target="#mdl-activityLog"><i class="ti ti-list-details icon"></i> <span>Show Logs</span></a>
                  @endif
                </div>
              </div>
            </div>
            <div id="tag_container">
              @include('portal.organization.users.table')
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('modals')
  <!-- INVITE EXISTING USER -->
  <div class="modal fade scroll-out" id="availableUser" tabindex="-1" role="dialog" aria-labelledby="editUserLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable short modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editUserLabel">Add a user to the Organization</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
      <form class="needs-validation" id="existing-form" novalidate action="" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
      <div class="modal-body">
        <div class="scroll-track-visible">
          <div class="row">
            <div class="col-md-12 mb-3">
              <label id="firstNameLabel" class="form-label required">Type the complete email of the user</label>
              <input type="email" name="user_email" class="form-control" required>
              <div class="valid-feedback">
                Looks good!
              </div>
              <div class="invalid-feedback">
                Please enter valid email
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12 mb-3">
              <label class="form-label required">Role</label>
              <select class="roleselect-avail" name="roles[]" multiple required>
                @foreach($roles as $role)
                  <option value="{{ $role->id }}"> {{ $role->name }}</option>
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
          <button type="submit" class="btn btn-primary" id="form-submit-btn">Send Invitation</button>
        </div>
      </form>
      </div>
    </div>
  </div>
  <!-- INVITE NEW USER -->
  <div class="modal fade scroll-out" id="editUser" tabindex="-1" role="dialog" aria-labelledby="editUserLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable short modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editUserLabel">Edit User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
      <form class="needs-validation" id="offcanvas-form" novalidate action="" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
      <div class="modal-body">
        <div class="scroll-track-visible">
          <div class="row">
            <div class="col-md-4 mb-3">
              <label id="firstNameLabel" class="form-label required">First Name</label>
              <input type="text" class="form-control" name="first_name" placeholder="First Name" required>
              <div class="valid-feedback">
                Looks good!
              </div>
              <div class="invalid-feedback">
                Please enter first name
              </div>
            </div>
            <div class="col-md-4 mb-3">
              <label id="middleNameLabel" class="form-label">Middle Name</label>
              <input type="text" class="form-control" name="middle_name" placeholder="Middle Name">
              <div class="valid-feedback">
                Looks good!
              </div>
              <div class="invalid-feedback">
                Please enter middle name
              </div>
            </div>
            <div class="col-md-4 mb-3">
              <label id="lastNameLabel" class="form-label required">Last Name</label>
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
              <label class="form-label">Contact No.</label>
              <input type="text" class="form-control" id="phone-mask" name="phone" placeholder="Contact no.">
              <div class="valid-feedback">
                Looks good!
              </div>
              <div class="invalid-feedback">
                Please enter Contact number
              </div>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Position</label>
              <input type="text" class="form-control" name="bio" placeholder="Position">
              <div class="valid-feedback">
                Looks good!
              </div>
              <div class="invalid-feedback">
                Please enter position
              </div>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label required">Role</label>
              <select id="role-select" class="roleselect" name="roles[]" multiple required>
                @foreach($roles as $role)
                  <option value="{{ $role->id }}"> {{ $role->name }}</option>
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
          <button type="button" class="btn" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" id="form-submit-btn">Save changes</button>
        </div>
      </form>
      </div>
    </div>
  </div>

  <!-- DEACTIVATE MODAL -->
  <div class="modal modal-blur fade" id="modal-danger" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-danger"></div>
        <div class="modal-body text-center py-4">
          <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
          <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
          <h3>Are you sure you want to disable this user?</h3>
          <div class="text-muted">This user will no longer be able to access your organization's account when disabled.</div>
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                  Cancel
                </a></div>
              <div class="col">
                <form class="entity-status-form" method="POST">
                  @csrf
                  <button class="btn btn-danger w-100 status-btn" data-bs-dismiss="modal">
                    Yes, disable this user
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- REMOVE MODAL -->
  <div class="modal modal-blur fade" id="modal-remove" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-danger"></div>
        <div class="modal-body text-center py-4">
          <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
          <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
          <h3>Are you sure you want to remove this user to the Organization?</h3>
          <div class="text-muted">This user will no longer be able to access your organization's account when removed.</div>
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                  Cancel
                </a></div>
              <div class="col">
                <form class="entity-status-form" method="POST">
                  @csrf
                  <button class="btn btn-danger w-100 status-btn" data-bs-dismiss="modal">
                    Yes, remove this user
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ACTIVATE MODAL -->
  <div class="modal modal-blur fade" id="modal-primary" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-primary"></div>
        <div class="modal-body text-center py-4">
          <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
          <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-primary icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
          <h3>Are you sure you want to activate this user?</h3>
          <div class="text-muted">This user will be able to access your organization's account when activated.</div>
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                  Cancel
                </a></div>
              <div class="col">
                <form class="entity-status-form" method="POST">
                  @csrf
                  <button class="btn btn-primary w-100 status-btn" data-bs-dismiss="modal">
                    Yes, activate this user
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- RESET PASSWORD MODAL -->
  <div class="modal modal-blur fade" id="reset-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-primary"></div>
        <div class="modal-body text-center py-4">
          <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
          <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-primary icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
          <h3>Are you sure you want to reset this user's password?</h3>
          <div class="text-muted">A password reset link will be sent to this user's email address, allowing them to reset their password.</div>
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                  Cancel
                </a></div>
              <div class="col">
                <form class="entity-reset-form" method="POST">
                  @csrf
                  <button class="btn btn-primary w-100 reset-btn" data-bs-dismiss="modal">
                    Yes, Send Reset Link
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade scroll-out" id="modal-permissions" tabindex="-1" role="dialog" aria-labelledby="modal-permissions" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable short modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-body">
          <div class="scroll-track-visible">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            {{-- <span class="avatar avatar-xl mb-3 avatar-rounded" id="user_avatar" style="background-image: url({{ asset('static/avatars/001m.jpg') }})">
            </span> --}}
            <div class="container text-center">
              <div class="d-flex justify-content-center">
                <div class="user-info mb-3 d-flex align-items-center">
                  <div class="me-3">
                    <span class="avatar avatar-xl mb-3" id="user_avatar"></span>
                  </div>
                  <div class="user-details mt-0" style="text-align: left;">
                    <h3 class="m-0 mb-1" id="user_name">User Name</h3>
                    <span class="badge bg-blue-lt" id="user_role">Admin</span>
                    <span class="text-muted" id="user_position">CEO/Owner</span>
                  </div>
                </div>
              </div>
            </div>
            <form class="needs-validation" id="modal-permissions-form" novalidate action="" method="POST" enctype="multipart/form-data">
              @csrf
              @method('PATCH')
              <div class="roles">
                <h3>Role Permissions</h3>

                <div class="alert alert-important bg-warning-lt" role="alert">
                  <div class="d-flex">
                    <div class="me-3">
                      <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-alert-triangle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M12 9v2m0 4v.01"></path>
                        <path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75"></path>
                      </svg>
                    </div>
                    <div class="text-muted">
                      If you require a change to your role permissions, please reach out to the system administrator for assistance.
                    </div>
                  </div>
                </div>
                <div class="table-responsive">
                  <table class="table table-vcenter mb-3">
                    <tbody>
                      @foreach ($modules->groupBy('type') as $type => $modules)
                        <tr class="row-subheader">
                          <td colspan="5">
                            <h4 class="mt-1 text-primary">{{ ucfirst($type) }}</h4>
                          </td>
                        </tr>
                        @foreach ($modules as $module)
                        @if($module->type)
                        <tr>
                          <td>{{ $module->name }}</td>
                          <td>
                            <label class="form-check">
                              <input class="form-check-input" type="checkbox" {{ permissionsCheck('create ' . kebize($module->name))? 'checked':'' }} disabled>
                              <span class="form-check-label">Create</span>
                            </label>
                          </td>
                          <td>
                            <label class="form-check">
                              <input class="form-check-input" type="checkbox" {{ permissionsCheck('list ' . kebize($module->name))? 'checked':'' }} disabled>
                              <span class="form-check-label">Read</span>
                            </label>
                          </td>
                          <td>
                            <label class="form-check">
                              <input class="form-check-input" type="checkbox" {{ permissionsCheck('update ' . kebize($module->name))? 'checked':'' }} disabled>
                              <span class="form-check-label">Update</span>
                            </label>
                          </td>
                          @if($type != 'reports')
                          <td>
                            <label class="form-check">
                              <input class="form-check-input" type="checkbox" {{ permissionsCheck('delete ' . kebize($module->name))? 'checked':'' }} disabled>
                              <span class="form-check-label">Delete</span>
                            </label>
                          </td>
                          @else
                          <td>
                          </td>
                          @endif
                        </tr>
                        @endif
                        @endforeach
                      @endforeach
                    </tbody>
                  </table>
                </div>
              </div>
            </form>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>


{{-- Activity Log Modal Start --}}
@if ($activities->count() > 0)
  <div class="modal modal-right fade" id="mdl-activityLog" tabindex="-1" role="dialog" aria-labelledby="activityLog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header d-flex align-items-center">
          <h5 class="modal-title" id="staticBackdropLabel">Users Logs</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          @foreach ($activities as $activity)
            @php
              $round_color = 'bg-primary';
              if ($activity->event == 'updated') {
                if ($activity->description == 'cleared') {
                  $round_color = 'bg-red';
                }
                else{
                  $round_color = 'bg-primary';
                }
              }
              else if ($activity->event == 'added' || $activity->event == 'created') {
                $round_color = 'bg-success';
              }
              else if ($activity->event == 'deleted' || $activity->event == 'removed') {
                $round_color = 'bg-red';
              }
            @endphp
            <div class="row g-0">
              @if($loop->first)
                <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
                  <div class="w-100 d-flex sh-1"></div>
                  <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                    <div class="{{ $round_color }} sw-1 sh-1 rounded-xl position-relative"></div>
                  </div>
                  <div class="w-100 d-flex h-100 justify-content-center position-relative">
                    <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                  </div>
                </div>
              @elseif($loop->last)
                <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
                  <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                    <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                  </div>
                  <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                    <div class="{{ $round_color }} sw-1 sh-1 rounded-xl position-relative"></div>
                  </div>
                  <div class="w-100 d-flex h-100 justify-content-center position-relative"></div>
                </div>
              @else
                <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
                  <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                    <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                  </div>
                  <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                    <div class="{{ $round_color }} sw-1 sh-1 rounded-xl position-relative"></div>
                  </div>
                  <div class="w-100 d-flex h-100 justify-content-center position-relative">
                    <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                  </div>
                </div>
              @endif
              <div class="col mb-4">
                <div class="h-100">
                  <div class="d-flex flex-column">
                    <div class="text-primary">
                      @php
                        if ($activity->event == 'created') {
                          $event = "Added";
                        }
                        else if ($activity->event == 'removed') {
                          $event = "Removed";
                          if ($activity->description == 'deactivate') {
                            $event = 'Deactivated';
                          }
                        }
                        else{
                          $event = ucfirst($activity->event);
                        }
                      @endphp
                      {{ ucfirst($event) }} User
                    </div>
                    <div class="text-alternate">
                      {{-- Aug 7, 2024 05:36 PM --}}
                      {{ date('M d, Y h:i A', strtotime($activity->created_at)) }}
                    </div>
                    <div class="text-muted-sub fs-5 pt-1">
                      {{-- 6 days ago --}}
                      {{ $activity->created_at->diffForHumans() }}
                    </div>
                    @if($activity->event == 'updated')
                      <div class="text-muted mt-1">
                        {{-- Cyrix Joshua Corpuz updated the entry:  --}}
                        {{ $activity->causer->full_name }} updated the entry:
                      </div>
                      <ul class="mt-2 ul-circle">
                        @foreach ($activity->properties['old'] as $key => $oldValue)
                          @if ($key == 'birthday')
                            @continue
                          @endif
                          @php
                            $newValue = $activity->properties['new'][$key] ?? null;
                            $label = $key === 'bio' ? 'Position' : ($key === 'phone' ? 'Contact No.' : ucfirst(str_replace('_', ' ', $key)));
                          @endphp
                          @if ($newValue)
                            <li>
                              {{-- <i><mark class="mark-primary">Role*: from User Demo to <b>Deep Demo Mgr</b></mark></i>< --}}
                              <i>
                                <mark class="mark-primary">
                                  {{ $label }}: 
                                  from {{ $oldValue ?? 'No Entry' }} to <b>{{ $newValue ?? 'No Entry' }}</b>
                                </mark>
                              </i>
                            </li>
                          @else
                            <li>
                              <span class="text-muted">{{ $label }}:</span>
                              {{ $oldValue }}
                            </li>
                          @endif
                        @endforeach
                        {{-- <li>
                          Roles:
                          <ul class="mt-2 ul-circle">
                            <li>Sample 1</li>
                            <li>Sample 2</li>
                          </ul>
                        </li> --}}
                      </ul>
                    @endif
                    @if ($activity->event == 'removed')
                      <div class="text-muted mt-1">
                        {{-- Cyrix Joshua Corpuz removed(or set to inactive) the entry:  --}}
                        {{ $activity->causer->full_name }} 
                        @if ($activity->description == 'removed')
                          removed
                        @endif
                        @if ($activity->description == 'deactivate')
                          deactivated
                        @endif
                        the entry to the organization:
                      </div>
                      <ul class="mt-2 ul-circle">
                        @foreach ($activity->properties['old'] as $key => $oldValue)
                          @if ($key == 'birthday')
                            @continue
                          @endif
                          @php
                            $label = $key === 'bio' ? 'Position' : ($key === 'phone' ? 'Contact No.' : ucfirst(str_replace('_', ' ', $key)));
                          @endphp
                          <li>
                            <span class="text-muted">{{ $label }}:</span>
                            {{ $oldValue }}
                          </li>
                        @endforeach
                      </ul>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
        <div class="modal-footer border-top pt-2">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close Activity Logs</button>
        </div>
      </div>
    </div>
  </div> 
@endif
{{-- Activity Log Modal End --}}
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
@include('_partials.calendar-js')
<script>
  var phoneMask = IMask(
    document.getElementById('phone-mask'), {
      mask: '+{63}(000)000-00-00'
    });
</script>
<script type="text/javascript">
  function getInitials(name) {
    var words = name.split(' ');
    var initials = '';
    for (var i = 0; i < words.length; i++) {
      var word = words[i];
      if (word.length > 0) {
        initials += word[0].toUpperCase();
      }
    }
    return initials;
  }

  $(document).on('click', '.role-permissions', function () {
    var modal = $('#modal-permissions-form');
    var user_id = $(this).data('id');
    var role = $(this).data('role');

    $.get(route('portal.organization.users.edit', user_id), function (data) {
      var userAvatar = document.getElementById('user_avatar');
      if(data.user.avatar) {
        userAvatar.style.backgroundImage = "url(/" + data.user.avatar + ")";
        userAvatar.textContent = "";
      } else {
        fname = data.user.first_name;
        lname = data.user.last_name;
        userAvatar.style.backgroundImage = "";
        userAvatar.textContent = fname.charAt(0).toUpperCase() + lname.charAt(0).toUpperCase();
      }

      $('#user_name').text(data.user.full_name);
      $('#user_position').text(data.user.bio);
      $('#user_role').text(role);
    });
  });
</script>
<script type="text/javascript">
  $(".userselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select User..",
    dropdownParent: $('#availableUser')
  });
</script>
<script type="text/javascript">
  $(".roleselect-avail").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Roles..",
    dropdownParent: $('#availableUser')
  });
</script>
<script type="text/javascript">
  $(".roleselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Roles..",
    dropdownParent: $('#editUser')
  });
</script>
<script>
  $(document).on('click', '.status-change', function () {
    var url = $(this).data('url');
    var offcanvas = $('.entity-status-form');

    offcanvas.attr('action', url);
  });
</script>
<script>
  $(document).on('click', '.reset-btn', function () {
    var url = $(this).data('url');
    var offcanvas = $('.entity-reset-form');

    offcanvas.attr('action', url);
  });
</script>
<script>
  $(document).on('click', '.store-record', function () {
    var url = route('portal.organization.users.process');
    var offcanvas = $('#offcanvas-form');

    $('#editUserLabel').text('Invite a User');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');

    offcanvas.find('input[name=first_name]').prop('required',false);
    offcanvas.find('#firstNameLabel').removeClass('required');

    offcanvas.find('input[name=last_name]').prop('required',false);
    offcanvas.find('#lastNameLabel').removeClass('required');

    offcanvas.find('#form-submit-btn').text('Invite');
    $("#role-select").val('').trigger('change');

    //Clears out the whole inputs in the form
    $('#offcanvas-form')[0].reset();
    $(':input','#offcanvas-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>
<script>
  $(document).on('click', '.update-record', function () {
    var user_id = $(this).data('id');
    var offcanvas = $('#offcanvas-form');
    var url = route('portal.organization.users.update', user_id);

    $('#editUserLabel').text('Edit User');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    offcanvas.find('input[name=first_name]').prop('required',true);
    offcanvas.find('#firstNameLabel').addClass('required');

    offcanvas.find('input[name=last_name]').prop('required',true);
    offcanvas.find('#lastNameLabel').addClass('required');

    $.get(route('portal.organization.users.edit', user_id), function (data) {
      offcanvas.find('input[name="first_name"]').val(data.user.first_name);
      offcanvas.find('input[name="middle_name"]').val(data.user.middle_name);
      offcanvas.find('input[name="last_name"]').val(data.user.last_name);
      offcanvas.find('input[name="email"]').val(data.user.email);
      offcanvas.find('input[name="phone"]').val(data.user.phone);
      offcanvas.find('input[name="bio"]').val(data.user.bio);
      offcanvas.find('#role-select').val(data.roles).trigger('change');
      offcanvas.find('#form-submit-btn').text('Save changes');
    });
  });
</script>
<script>
  $(document).on('click', '#avail-record', function () {
    var url = route('portal.organization.users.add');
    var offcanvas = $('#existing-form');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');

    $('#existing-form')[0].reset();
    $(':input','#existing-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
    $('#existing-form').find('.userselect').val(null).trigger('change');
    $('#existing-form').find('.roleselect-avail').val(null).trigger('change');
  });
</script>
@endsection
