@extends('_layouts.portal')

@section('title', 'DeepOffice, Inc. Settings')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
@endsection

@section('page-styles')
  <link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/badge.css') }}">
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
  </style>
@endsection

@section('content')
  <div class="container-xl">
    <div class="card">
      <div class="row g-0">
        <div class="col-3 d-md-block border-end">
          @include('portal.settings.org-settings.account-settings-sidemenu')
        </div>
        <div class="col d-flex flex-column mb-4">
          <div class="card-body">
            <h2 class="mt-1 mb-4">Users</h2>
            <div class="row mb-3">
              <div class="col-4">
                <form id="search-model">
                  <span class="input-icon">
                    <input id="indexSearch" type="text" class="form-control" placeholder="Search…" name="search" value="">
                    <span class="input-icon-addon me-3">
                      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="10" cy="10" r="7" /><line x1="21" y1="21" x2="15" y2="15" /></svg>
                    </span>
                  </span>
                </form>
              </div>
              <div class="col-auto ms-auto">
                <a data-bs-toggle="modal" href="#inviteUsers" role="button" 
                  href="#" class="btn btn-primary store-record">
                    <i class="ti ti-user-plus icon"></i>
                  Invite User
                </a>
              </div>
            </div>
            <div class="table-responsive border">
              <table id="users-table" class="table table-vcenter">
                <thead>
                  <tr class="text-primary">
                    <th class="text-center">User</th>
                    <th>Position</th>
                    <th class="text-center">Online Status</th>
                    <th>Last Activity</th>
                    <th>Role</th>
                    <th class="text-center">Account Status</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>
                      <div class="me-auto d-flex align-items-center">
                        <div class="d-inline-block position-relative me-2">
                          <span class="avatar avatar-sm rounded-circle" style="background-image: url({{ asset('static/avatars/001m.jpg') }})"></span>
                        </div>
                        <div class="d-inline-block">
                          <div class="text-reset fw-bold">Mike Consenheim</div>
                          <div class="text-muted fs-6"><i class="ti ti-mail me-1"></i> m.consenheim@solarnrg.com</div>
                          <div class="text-muted fs-6"><i class="ti ti-phone me-1"></i>0987-956-6211</div>
                        </div>
                      </div>
                    </td>
                    <td>
                      CEO/Owner
                    </td>
                    <td>
                      {{-- <span class="badge bg-muted-lt text-capitalize fw-normal fs-6 mt-1 mb-2">Offline</span> --}}
                      <div class="text-center">
                        <span class="badge bg-green-lt text-capitalize fw-normal fs-6 mt-1 mb-2">Online</span>
                      </div>
                    </td>
                    <td>
                      1 week ago
                    </td>
                    <td>
                      <a href="#" data-bs-toggle="modal" data-bs-target="#modal-permissions">
                        Admin
                      </a>
                    </td>
                    <td>
                      <div class="text-center">
                        <span class="badge badge-outline text-green text-capitalize fw-normal fs-6">Active</span>
                      </div>
                    </td>
                    <td>
                      <div class="card-actions m-0">
                        <div class="dropdown">
                          <a href="#" class="btn-action dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="ti ti-dots-vertical icon"></i>
                          </a>
                          <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#editUser" href="#">Edit user</a>
                            <a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#modal-danger">Disable user</a>
                          </div>
                        </div>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <td>
                      <div class="me-auto d-flex align-items-center">
                        <div class="d-inline-block position-relative me-2">
                          <span class="avatar avatar-sm rounded-circle" style="background-image: url({{ asset('static/avatars/002m.jpg') }}"></span>
                        </div>
                        <div class="d-inline-block">
                          <div class="text-reset fw-bold">John Luke Marks</div>
                          <div class="text-muted fs-6"><i class="ti ti-mail me-1"></i> j.marks@solarnrg.com</div>
                          <div class="text-muted fs-6"><i class="ti ti-phone me-1"></i>Not set</div>
                        </div>
                      </div>
                    </td>
                    <td>
                      Auditor
                    </td>
                    <td>
                      <div class="text-center">
                        <span class="badge bg-muted-lt text-capitalize fw-normal fs-6 mt-1 mb-2">Offline</span>
                      </div>
                    </td>
                    <td>
                      1 week ago
                    </td>
                    <td>
                      <a href="#" data-bs-toggle="modal" data-bs-target="#modal-permissions">
                        User
                      </a>
                    </td>
                    <td>
                      <div class="text-center">
                        <span class="badge badge-outline text-green text-capitalize fw-normal fs-6">Active</span>
                      </div>
                    </td>
                    <td>
                      <div class="card-actions m-0">
                        <div class="dropdown">
                          <a href="#" class="btn-action dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="ti ti-dots-vertical icon"></i>
                          </a>
                          <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#editUser" href="#">Edit user</a>
                            <a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#modal-danger">Disable user</a>
                          </div>
                        </div>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <td>
                      <div class="me-auto d-flex align-items-center">
                        <div class="d-inline-block position-relative me-2">
                          <span class="avatar avatar-sm rounded-circle" style="background-image: url({{ asset('static/avatars/003m.jpg') }}"></span>
                        </div>
                        <div class="d-inline-block">
                          <div class="text-reset fw-bold">Peter Paul Severino</div>
                          <div class="text-muted fs-6"><i class="ti ti-mail me-1"></i> p.severino@solargnrg.com</div>
                          <div class="text-muted fs-6"><i class="ti ti-phone me-1"></i>0918-348-1187</div>
                        </div>
                      </div>
                    </td>
                    <td>
                      Executive Assistant
                    </td>
                    <td>
                      <div class="text-center">
                        <span class="badge bg-muted-lt text-capitalize fw-normal fs-6 mt-1 mb-2">Offline</span>
                      </div>
                    </td>
                    <td>
                      1 week ago
                    </td>
                    <td>
                      <a href="#" data-bs-toggle="modal" data-bs-target="#modal-permissions">  Manager
                      </a>
                    </td>
                    <td>  
                      <div class="text-center">  
                        <span class="badge badge-outline text-green text-capitalize fw-normal fs-6 mb-2">Active</span>
                      </div>                 
                      {{-- <span class="badge badge-outline text-red text-capitalize fw-normal fs-6 mb-2">Disabled</span> --}}
                    </td>
                    <td>
                      <div class="card-actions m-0">
                        <div class="dropdown">
                          <a href="#" class="btn-action dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="ti ti-dots-vertical icon"></i>
                          </a>
                          <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#editUser" href="#">Edit user</a>
                            <a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#modal-danger">Disable user</a>
                          </div>
                        </div>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('modals')
  <div class="modal fade scroll-out" id="editUser" tabindex="-1" role="dialog" aria-labelledby="editUserLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable short modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editUserLabel">Edit User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
       <div class="modal-body">
        <div class="scroll-track-visible">
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label required">First Name</label>
              <input type="text" class="form-control" name="first_name" placeholder="First Name" required>
              <div class="valid-feedback">
                Looks good!
              </div>
              <div class="invalid-feedback">
                Please enter first name
              </div>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label required">Middle Name</label>
              <input type="text" class="form-control" name="last_name" placeholder="Last Name">
              <div class="valid-feedback">
                Looks good!
              </div>
              <div class="invalid-feedback">
                Please enter last name
              </div>
            </div>
            <div class="col-md-4 mb-3">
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
              <label class="form-label">Contact No.</label>
              <input type="text" class="form-control" name="position" placeholder="Position">
              <div class="valid-feedback">
                Looks good!
              </div>
              <div class="invalid-feedback">
                Please enter position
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
            <div class="col-md-6 mb-3">
              <label class="form-label required">Role</label>
              <select id="role-select" class="roleselect" name="roles[]" multiple required>
                {{-- @foreach($roles as $role) --}}
                  <option value="value{{-- {{ $role->id }} --}}">User{{-- {{ $role->name }} --}}</option>
                  <option value="value{{-- {{ $role->id }} --}}">Manager{{-- {{ $role->name }} --}}</option>
                {{-- @endforeach --}}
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
          <button type="button" class="btn btn-primary">Save changes</button>
        </div>
      </div>
    </div>
  </div>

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
              <div class="col"><a href="#" class="btn btn-danger w-100" data-bs-dismiss="modal">
                  Yes, disable this user
                </a></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="modal fade scroll-out" id="modal-permissions" tabindex="-1" role="dialog" aria-labelledby="modal-permissions" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable short modal-dialog-centered">
      <div class="modal-content">
        {{-- <div class="modal-header">
          <h5 class="modal-title" id="modal-permissions">Modal title</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div> --}}
        <div class="modal-body">
          <div class="scroll-track-visible">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="user-info mb-3 text-center">
              <span class="avatar avatar-xl mb-3 avatar-rounded" style="background-image: url({{ asset('static/avatars/001m.jpg') }})">
              </span>
              <h3 class="m-0 mb-1"><a href="#">Mike Consenheim</a></h3>
              <div class="text-muted">CEO/Owner</div>
              <div class="mt-3">
                <span class="badge bg-blue-lt">Admin</span>
              </div>
            </div>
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
                    <tr class="row-subheader">
                      <td colspan="5">
                        <h4 class="mt-1 text-primary">Inflows</h4>
                      </td>
                    </tr>
                    <tr>
                      <td>Sales Orders</td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Create</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Read</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Update</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Delete</span>
                        </label>
                      </td>
                    </tr>
                    <tr>
                      <td>Job Orders</td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Create</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Read</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Update</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Delete</span>
                        </label>
                      </td>
                    </tr>
                    <tr>
                      <td>Sales Invoice</td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Create</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Read</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Update</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Delete</span>
                        </label>
                      </td>
                    </tr>
                    <tr>
                      <td>Service Invoice</td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Create</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Read</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Update</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Delete</span>
                        </label>
                      </td>
                    </tr>
                    <tr>
                      <td>Progress Billing Invoices</td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Create</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Read</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Update</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Delete</span>
                        </label>
                      </td>
                    </tr>
                    <tr>
                      <td>Acknowledgement Receipts</td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Create</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Read</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Update</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Delete</span>
                        </label>
                      </td>
                    </tr>
                    <tr>
                      <td>Other Inflows</td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Create</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Read</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Update</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Delete</span>
                        </label>
                      </td>
                    </tr>
                    <tr class="row-subheader">
                      <td colspan="5">
                        <h4 class="mt-1 text-primary">Outflows</h4>
                      </td>
                    </tr>
                    <tr>
                      <td>Payment Requests</td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Create</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Read</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Update</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Delete</span>
                        </label>
                      </td>
                    </tr>
                    <tr>
                      <td>Cash Advances</td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Create</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Read</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Update</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Delete</span>
                        </label>
                      </td>
                    </tr>
                    <tr>
                      <td>Project Cash Advances</td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Create</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Read</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Update</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Delete</span>
                        </label>
                      </td>
                    </tr>
                    <tr>
                      <td>Cash Vouchers</td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Create</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Read</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Update</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Delete</span>
                        </label>
                      </td>
                    </tr>
                    <tr>
                      <td>Check Vouchers</td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Create</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Read</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Update</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Delete</span>
                        </label>
                      </td>
                    </tr>
                    <tr>
                      <td>Petty Cash Vouchers</td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Create</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Read</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Update</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Delete</span>
                        </label>
                      </td>
                    </tr>
                    <tr>
                      <td>Budget Allocations</td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Create</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Read</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Update</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Delete</span>
                        </label>
                      </td>
                    </tr>
                    <tr class="row-subheader">
                      <td colspan="5">
                        <h4 class="mt-1 text-primary">Banking</h4>
                      </td>
                    </tr>
                    <tr>
                      <td>Bank Accounts</td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Create</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Read</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Update</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Delete</span>
                        </label>
                      </td>
                    </tr>
                    <tr>
                      <td>Bank Transactions</td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Create</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Read</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Update</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Delete</span>
                        </label>
                      </td>
                    </tr>
                    <tr class="row-subheader">
                      <td colspan="5">
                        <h4 class="mt-1 text-primary">Funds</h4>
                      </td>
                    </tr>
                    <tr>
                      <td>Custodians</td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Create</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Read</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Update</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Delete</span>
                        </label>
                      </td>
                    </tr>
                    <tr>
                      <td>Fund Accounts</td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Create</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Read</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Update</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Delete</span>
                        </label>
                      </td>
                    </tr>
                    <tr>
                      <td>Fund Transactions</td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Create</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Read</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Update</span>
                        </label>
                      </td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Delete</span>
                        </label>
                      </td>
                    </tr>
                    <tr class="row-subheader">
                      <td colspan="5">
                        <h4 class="mt-1 text-primary">Reports</h4>
                      </td>
                    </tr>
                    <tr>
                      <td>Cash Position</td>
                      <td>
                        <label class="form-check">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">Read</span>
                        </label>
                      </td>
                      <td></td>
                      <td></td>
                      <td></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  {{-- <div class="modal fade scroll-out" id="modal-permissions" tabindex="-1" role="dialog" aria-labelledby="modal-permissionsLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable short modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modal-permissionsLabel">User Permissions</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="scroll-track-visible">
            
          <div class="user-info mb-3 text-center">
            <span class="avatar avatar-xl mb-3 avatar-rounded" style="background-image: url({{ asset('static/avatars/001m.jpg') }})">
            </span>
            <h3 class="m-0 mb-1"><a href="#">Mike Consenheim</a></h3>
            <div class="text-muted">CEO/Owner</div>
            <div class="mt-3">
              <span class="badge bg-blue-lt">Admin</span>
            </div>
          </div>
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
                  <tr class="row-subheader">
                    <td colspan="5">
                      <h4 class="mt-1 text-primary">Inflows</h4>
                    </td>
                  </tr>
                  <tr>
                    <td>Sales Orders</td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Create</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Read</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Update</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Delete</span>
                      </label>
                    </td>
                  </tr>
                  <tr>
                    <td>Job Orders</td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Create</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Read</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Update</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Delete</span>
                      </label>
                    </td>
                  </tr>
                  <tr>
                    <td>Sales Invoice</td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Create</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Read</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Update</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Delete</span>
                      </label>
                    </td>
                  </tr>
                  <tr>
                    <td>Service Invoice</td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Create</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Read</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Update</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Delete</span>
                      </label>
                    </td>
                  </tr>
                  <tr>
                    <td>Progress Billing Invoices</td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Create</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Read</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Update</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Delete</span>
                      </label>
                    </td>
                  </tr>
                  <tr>
                    <td>Acknowledgement Receipts</td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Create</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Read</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Update</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Delete</span>
                      </label>
                    </td>
                  </tr>
                  <tr>
                    <td>Other Inflows</td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Create</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Read</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Update</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Delete</span>
                      </label>
                    </td>
                  </tr>
                  <tr class="row-subheader">
                    <td colspan="5">
                      <h4 class="mt-1 text-primary">Outflows</h4>
                    </td>
                  </tr>
                  <tr>
                    <td>Payment Requests</td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Create</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Read</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Update</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Delete</span>
                      </label>
                    </td>
                  </tr>
                  <tr>
                    <td>Cash Advances</td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Create</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Read</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Update</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Delete</span>
                      </label>
                    </td>
                  </tr>
                  <tr>
                    <td>Project Cash Advances</td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Create</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Read</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Update</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Delete</span>
                      </label>
                    </td>
                  </tr>
                  <tr>
                    <td>Cash Vouchers</td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Create</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Read</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Update</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Delete</span>
                      </label>
                    </td>
                  </tr>
                  <tr>
                    <td>Check Vouchers</td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Create</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Read</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Update</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Delete</span>
                      </label>
                    </td>
                  </tr>
                  <tr>
                    <td>Petty Cash Vouchers</td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Create</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Read</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Update</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Delete</span>
                      </label>
                    </td>
                  </tr>
                  <tr>
                    <td>Budget Allocations</td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Create</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Read</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Update</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Delete</span>
                      </label>
                    </td>
                  </tr>
                  <tr class="row-subheader">
                    <td colspan="5">
                      <h4 class="mt-1 text-primary">Banking</h4>
                    </td>
                  </tr>
                  <tr>
                    <td>Bank Accounts</td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Create</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Read</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Update</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Delete</span>
                      </label>
                    </td>
                  </tr>
                  <tr>
                    <td>Bank Transactions</td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Create</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Read</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Update</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Delete</span>
                      </label>
                    </td>
                  </tr>
                  <tr class="row-subheader">
                    <td colspan="5">
                      <h4 class="mt-1 text-primary">Funds</h4>
                    </td>
                  </tr>
                  <tr>
                    <td>Custodians</td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Create</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Read</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Update</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Delete</span>
                      </label>
                    </td>
                  </tr>
                  </tr>
                  <tr>
                    <td>Fund Accounts</td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Create</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Read</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Update</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Delete</span>
                      </label>
                    </td>
                  <tr>
                    <td>Fund Transactions</td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Create</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Read</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Update</span>
                      </label>
                    </td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Delete</span>
                      </label>
                    </td>
                  </tr>
                  <tr class="row-subheader">
                    <td colspan="5">
                      <h4 class="mt-1 text-primary">Reports</h4>
                    </td>
                  </tr>
                  <tr>
                    <td>Cash Position</td>
                    <td>
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" checked disabled>
                        <span class="form-check-label">Read</span>
                      </label>
                    </td>
                    <td></td>
                    <td></td>
                    <td></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary">Save changes</button>
        </div>
      </div>
    </div>
  </div> --}}
@endsection

@section('vendor-scripts')
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
@endsection

@section('page-scripts')
<script type="text/javascript">
  $(".roleselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Roles..",
    dropdownParent: $('#inviteUsers')
  });
</script>
@endsection