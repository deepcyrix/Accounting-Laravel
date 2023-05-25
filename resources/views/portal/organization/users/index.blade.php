@extends('_layouts.portal')

@section('title', $organization->name. ' Users')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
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
          @include('portal.organization._partials.sidemenu')
        </div>
        <div class="col d-flex flex-column mb-4">
          <div class="card-body">
            <h2 class="mt-1 mb-4">Users</h2>
            <div class="row mb-3">
              <div class="col-4">
                @include('_partials.search-form')
              </div>
              <div class="col-auto ms-auto">
                <a data-bs-toggle="modal" href="#editUser" role="button" 
                  href="#" class="btn btn-primary store-record">
                    <i class="ti ti-user-plus icon"></i>
                  Invite User
                </a>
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
              <input type="text" class="form-control" name="middle_name" placeholder="Middle Name">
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
                  <option value="{{ $role->id }}"> {{-- User --}} {{ $role->name }}</option>
                  {{-- <option value="value{{ $role->id }}"> Manager {{ $role->name }}</option> --}}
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
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.ajax-table-js')
@include('_partials.search-js')
@include('_partials.batch-delete-js')
@include('_partials.delete-js')
@include('_partials.calendar-js')
<script>
  var phoneMask = IMask(
    document.getElementById('phone-mask'), {
      mask: '+{63}(000)000-00-00'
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
  $(document).on('click', '.store-record', function () {
    var url = route('portal.organization.users.process');
    var offcanvas = $('#offcanvas-form');

    $('#editUserLabel').text('Invite a User');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');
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
@endsection