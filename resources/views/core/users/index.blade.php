@extends('_layouts.deep')

@section('title', 'Users')

@section('page-styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css">
<link href="https://cdn.datatables.net/rowgroup/1.0.2/css/rowGroup.dataTables.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')
<div class="container-xl">
  <div class="row">
    <div class="col-12">
      @include('_layouts.sections.misc.notif-alerts')
      <div class="card border-0 mb-3">
      <div class="accordion-item border-0">
        <h2 class="accordion-header" id="heading-2">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-2" aria-expanded="false">
            Filter Tasks<i class="ti ti-filter ms-2"></i>
          </button>
        </h2>
        <div id="collapse-2" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
          <div class="accordion-body pt-0">
            <form method="POST" enctype="multipart/form-data" id="pipeline_filter-form">
              @csrf
              <div class="row">
                <div class="col-6">
                  <label for="roles">Role</label>
                  <select
                      name="roles"
                      id="roles_filter"
                      class="form-control">
                          <option value="">select role</option>
                          @foreach ($roles as $role)
                              <option value="{{ $role->name }}">{{ $role->name }}</option>
                          @endforeach
                  </select>
                </div>
                <div class="col-6">
                  <label for="name">Status</label>
                  <select
                      name="is_activr"
                      id="is_active_filter"
                      class="form-control">
                          <option value="">select status</option>
                          <option value="1">Active</option>
                          <option value="0">Inactive</option>
                  </select>
                </div>
              </div>
              <div class="row mt-2">
                <div class="col-12 d-flex justify-content-end">
                  <button type="reset" class="btn btn-light-secondary m-1">Reset</button>
                  <button type="submit" class="btn btn-primary filter_btn m-1">FILTER TABLE</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
      </div>
      {{-- <div class="card border-0 mb-3">
        <a data-bs-toggle="collapse" href="#filter_Pipeline" role="button" aria-expanded="false" aria-controls="collapseExample">
          <div class="card-header">
            <h4 class="card-title">Filter Tasks<i class="ti ti-filter ms-2"></i></h4>
          </div>
        </a>
        <div class="card-body">
          <div class="collapse" id="filter_Pipeline">
            <form method="POST" enctype="multipart/form-data" id="pipeline_filter-form">
              @csrf
              <div class="row">
                <div class="col-6">
                  <label for="roles">Role</label>
                  <select
                      name="roles"
                      id="roles_filter"
                      class="form-control">
                          <option value="">select role</option>
                          @foreach ($roles as $role)
                              <option value="{{ $role->name }}">{{ $role->name }}</option>
                          @endforeach
                  </select>
                </div>
                <div class="col-6">
                  <label for="name">Status</label>
                  <select
                      name="is_activr"
                      id="is_active_filter"
                      class="form-control">
                          <option value="">select status</option>
                          <option value="1">Active</option>
                          <option value="0">Inactive</option>
                  </select>
                </div>
              </div>
              <div class="row mt-2">
                <div class="col-12 d-flex justify-content-end">
                  <button type="reset" class="btn btn-light-secondary m-1">Reset</button>
                  <button type="submit" class="btn btn-primary filter_btn m-1">FILTER TABLE</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div> --}}
    </div>
  </div>
</div>
<div class="container-xl">
  <div class="row">
    <div class="col-12">
      <div class="card border-0 mb-3">
        <div class="card-body">
          <a href="{{ route('core.users.archives') }}" class="btn btn-outline-primary d-none d-sm-inline-block ml-2">
              Deleted Accounts
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="container-xl">
  <div class="row">
    <div class="col-12">
      <div class="card border-0">
            <div class="row row-deck row-cards">
              <table class="table table-border datatable text-wrap zero-configuration filter_table">
                  <thead class="text-md-center">
                      <th><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all invoices"></th>
                      <th>ID</th>
                      <th>Name</th>
                      <th>Online status</th>
                      <th>Last Activity</th>
                      <th>Verified</th>
                      <th>Role</th>
                      <th>Position</th>
                      <th>User status</th>
                      <th>edit</th>
                  </thead>
                  <tbody id="entitybody">
                  </tbody>
              </table>
            </div>
        
      </div>
    </div>
  </div>
</div>
  {{-- </div> --}}

@endsection

@section('modals')

<div class="modal modal-blur fade" id="modal-invite" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Invite User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form class="needs-validation" novalidate action="{{ route('core.invitations.process') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="row">
            <div class="col-lg-6">
              <div class="mb-3">
                <label class="form-label required">First Name</label>
                <input type="text" class="form-control" name="first_name" placeholder="Your first name" id="validationFirstname" required>
                <div class="valid-feedback">
                  Looks good!
                </div>
                <div class="invalid-feedback">
                  Please enter a first name
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="mb-3">
                <label class="form-label required">Last Name</label>
                <input type="text" class="form-control" name="last_name" placeholder="Your last name" id="validationLastname" required>
                <div class="valid-feedback">
                  Looks good!
                </div>
                <div class="invalid-feedback">
                  Please enter a last name
                </div>
              </div>
            </div>
            <div class="col-lg-12">
              <div class="mb-3">
                <label class="form-label required">Email Address</label>
                <input type="email" class="form-control" name="email" placeholder="Your email address" id="validationEmailAddress" required>
                <div class="valid-feedback">
                  Looks good!
                </div>
                <div class="invalid-feedback">
                  Please enter an email address
                </div>
              </div>
            </div>
            <div class="col-lg-12">
              <div class="mb-3">
                <label class="form-label required">User Roles</label>
                <select name="role" class="form-select" id="validationRole" required>
                  <option selected disabled value="">Choose...</option>
                  <option value="Administrator">Administrator</option>
                  <option value="Manager">Manager</option>
                  <option value="Associate">Associate</option>
                  <option value="Senior Staff">Senior Staff</option>
                  <option value="Junior Staff">Junior Staff</option>
                </select>
                <div class="valid-feedback">
                  Looks good!
                </div>
                <div class="invalid-feedback">
                  Please select a valid role.
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">
            Cancel
          </a>
          <button type="submit" class="btn btn-primary ms-auto">
            Invite new user
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- modal for import function --}}

<div class="modal modal-blur fade" id="entity-import" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm" role="document">
    <form action="#"  id="entity-form-import" method="POST" enctype="multipart/form-data">
      @csrf
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-primary"></div>
      <div class="modal-body  py-4">
        <div class="text-center">
        <i class="ti ti-file-upload icon text-primary icon-lg" style="font-size: 50px"></i>
        <h3 class="mt-3">Import Clients</h3>
        </div>
        <label label="Contract File" for="importfile" required="true">
          <div class="input-group">
            <div class="custom-file">
              <label for="formFile" class="form-label">Contract File</label>
              <input class="form-control w-100" type="file" id="formFile" placeholder="Choose File.....">
            </div>
          </div>
          <small class="text-muted form-text">Please upload file less than 25 MB.</small>
        </label>
      </div>
      <div class="modal-footer">
        <div class="w-100">
          <div class="row">
            <div class="col">
              <a href="#" class="btn w-100" data-bs-dismiss="modal">
                Cancel
              </a></div>
            <div class="col">
              <button type="submit" class="btn btn-primary w-100">
                <span>Import</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
    </form>
  </div>
</div>

<div class="modal modal-blur fade" id="entity-import" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Import Clients</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form action="#"  id="entity-form-import" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
              <label label="Contract File" for="importfile" required="true">
                <div class="input-group">
                  <div class="custom-file">
                    <label for="formFile" class="form-label">Contract File</label>
                    <input class="form-control" type="file" id="formFile" placeholder="Choose File.....">
                  </div>
                </div>
                <small class="text-muted form-text">Please upload file less than 25 MB.</small>
              </label>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light-secondary" data-dismiss="modal">
                <i class="bx bx-x d-block d-sm-none"></i>
                <span class="d-none d-sm-block">Close</span>
              </button>
              <button type="submit" id="export-btn" class="btn btn-primary ml-1">
                <i class="bx bx-check d-block d-sm-none"></i>
                <span class="d-none d-sm-block"><i class="bx bx-upload"></i> Import</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

{{-- bulk delete --}}
<x-modal.bulk-action id="bulk-delete" bulkids="bulkids" color="danger" icon="ti ti-trash"
message="Do you really want to delete the selected entries? This can never be undone." button="Delete">
  <form id="bulk-delete-form" action="{{ route('core.users.bulkDelete') }}" method="POST" enctype="multipart/form-data">
    @csrf
</x-modal.bulk-action>
  

{{-- modal for softdelete --}}
<x-modal.delete id="delete-user" form="delete-user-form">
</x-modal.delete>
{{-- end of modal for soft delete --}}

  {{-- start of modal for edit --}}
  <div class="modal modal-blur fade" id="update-user" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <form class="needs-validation" novalidate id="update-user-form" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Edit User Account</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="form-group m-3">
                <div class="row">
                    <div class="col-4">
                        <label for="first_name" class="form-label">First Name</label>
                        <input
                            type="text"
                            name="first_name"
                            id="firstname_edit"
                            class="form-control"
                            placeholder="Enter Firstname" required>
                        <div class="valid-feedback">
                          Looks good!
                        </div>
                        <div class="invalid-feedback">
                          This field is required
                        </div>
                    </div>
                    <div class="col-4">
                        <label for="last_name" class="form-label">Last Name</label>
                        <input
                            type="text"
                            name="last_name"
                            id="lastname_edit"
                            class="form-control"
                            placeholder="Enter Lastname" required>
                            <div class="valid-feedback">
                              Looks good!
                            </div>
                            <div class="invalid-feedback">
                              This field is required
                            </div>
                    </div>
                    <div class="col-4">
                        <label for="suffix" class="form-label">Suffix</label>
                        <input
                            type="text"
                            name="suffix"
                            id="suffix_edit"
                            class="form-control"
                            placeholder="Enter Suffix">
                    </div>
                </div>
            </div>
            <div class="form-group m-3">
                <label for="email" class="form-label">Email Address</label>
                <input
                    type="email"
                    name="email"
                    id="email_edit"
                    placeholder="Enter Email Address"
                    class="form-control" required>
                    <div class="valid-feedback">
                      Looks good!
                    </div>
                    <div class="invalid-feedback">
                      This field is required
                    </div>
            </div>
            <div class="form-group m-3">
                <label for="birthday" class="form-label">Birthday</label>
                <div class="input-icon mb-2">
                  <input class="form-control " placeholder="2000-01-01" id="datepicker-icon" required>
                  <span class="input-icon-addon">
                    <i class="ti ti-calendar icon"></i>
                  </span>
                </div>
                    <div class="valid-feedback">
                      Looks good!
                    </div>
                    <div class="invalid-feedback">
                      This field is required
                    </div>
            </div>
            <div class="form-group m-3">
                <label for="role" class="form-label">User Role</label>
                <select name="role" id="role_edit" class="form-control" required>
                    <option value="">-- select user role --</option>
                    <option value="Administrator">Administrator</option>
                    <option value="Manager">Manager</option>
                    <option value="Associate">Associate</option>
                    <option value="Senior Staff">Senior Staff</option>
                    <option value="Junior Staff">Junior Staff</option>
                </select>
                <div class="valid-feedback">
                  Looks good!
                </div>
                <div class="invalid-feedback">
                  This field is required
                </div>
            </div>
            <div class="form-group m-3">
                <label for="phone" class="form-label">Phone Number</label>
                <input
                    type="text"
                    name="phone"
                    id="phone_edit"
                    placeholder="Enter Phone number"
                    class="form-control" required>
                    <div class="valid-feedback">
                      Looks good!
                    </div>
                    <div class="invalid-feedback">
                      This field is required
                    </div>
            </div>
            <div class="form-group m-3">
                <label for="bio" class="form-label">Bio</label>
                <input
                    type="text"
                    name="bio"
                    id="bio_edit"
                    placeholder="Enter Bio"
                    class="form-control" required>
                    <div class="valid-feedback">
                      Looks good!
                    </div>
                    <div class="invalid-feedback">
                      This field is required
                    </div>
            </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn me-auto" data-bs-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary">Update</button>
            </div>
          </div>
      </form>
    </div>
  </div>
{{-- end of modal for edit --}}

{{-- start of modal for bulk export --}}
<div class="modal modal-blur fade" id="bulk-export" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form class="needs-validation" novalidate id="bulk-export-form" method="POST" enctype="multipart/form-data">
      @csrf
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-primary"></div>
      <div class="modal-body  py-4">
        <div class="text-center">
        <i class="ti ti-file-download icon text-primary icon-lg" style="font-size: 50px"></i>
        <h3 class="mt-3">Export Selected Accounts to Excel</h3>
        </div>
        {{-- <input type="hidden" name="tax_code_id" value="{{ }}"> --}}
        <input type="hidden" name="bulkids" id="exportids">
        <div class="form-group">
          <label for="filename" class="form-label required">Filename</label>
          <input type="text" name="filename" class="form-control" placeholder="Set a Filename" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please set a filename
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <div class="w-100">
          <div class="row">
            <div class="col">
              <a href="#" class="btn w-100" data-bs-dismiss="modal">
                Cancel
              </a></div>
            <div class="col">
              <button type="submit" class="btn btn-primary w-100">
                <span>Export to xlxs</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
    </form>
  </div>
</div>

{{-- end of modal for bulk export --}}

{{-- start of modal for export to pdf --}}
<div class="modal modal-blur fade" id="bulk-export-to-pdf" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form class="needs-validation" novalidate id="bulk-export-to-pdf-form" method="POST" enctype="multipart/form-data">
      @csrf
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-primary"></div>
      <div class="modal-body  py-4">
        <div class="text-center">
        <i class="ti ti-file-download icon text-primary icon-lg" style="font-size: 50px"></i>
        <h3 class="mt-3">Export Selected Accounts to PDF</h3>
        </div>
        {{-- <input type="hidden" name="tax_code_id" value="{{ }}"> --}}
        <input type="hidden" name="bulkids" id="pdfids">
        <div class="form-group">
            <label for="filename" class="form-label required">Filename</label>
            <input type="text" name="filename" class="form-control" placeholder="Set a Filename" required>
            <div class="valid-feedback">
              Looks good!
            </div>
            <div class="invalid-feedback">
              Please set a filename
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <div class="w-100">
          <div class="row">
            <div class="col">
              <a href="#" class="btn w-100" data-bs-dismiss="modal">
                Cancel
              </a></div>
            <div class="col">
              <button type="submit" class="btn btn-primary w-100">
                <span>Export to PDF</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
    </form>
  </div>
</div>

{{-- end of modal for export to pdf --}}

{{-- modal for changing user status --}}
<div class="modal modal-blur fade" id="user-changeStatus" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <form id="user-changeStatus-form" method="POST" enctype="multipart/form-data">
      @csrf
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-warning"></div>
      <div class="modal-body  py-4">
        <div class="text-center">
        <i class="ti ti-user-off icon text-warning icon-lg" style="font-size: 50px"></i>
        <h3 class="mt-3">Are you sure?</h3>
        </div>
        <div class="text-muted text-center">Do you really want to <span class="userStatus"></span> this user account?</div>
        
      </div>
      <div class="modal-footer">
        <div class="w-100">
          <div class="row">
            <div class="col">
              <a href="#" class="btn w-100" data-bs-dismiss="modal">
                Cancel
              </a></div>
            <div class="col">
              <button type="submit" class="btn btn-warning w-100">
                <span class="userStatus"></span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
    </form>
  </div>
</div>
@endsection

@section('vendor-scripts')

<script src="{{ asset('libs/litepicker/dist/litepicker.js') }}"></script>
  
@endsection

@section('page-scripts')

{{-- start datatables --}}
    <script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/rowgroup/1.0.2/js/dataTables.rowGroup.min.js"></script>

    {{-- datepicker --}}
<script>
  // @formatter:off
  document.addEventListener("DOMContentLoaded", function () {
    window.Litepicker && (new Litepicker({
      element: document.getElementById('datepicker-icon'),
      buttonText: {
        previousMonth: `<i class="ti ti-chevron-left icon'></i>`,
        nextMonth: `<i class="ti ti-chevron-right icon'></i>`,
      },
    }));
  });
  // @formatter:on
</script>
{{-- datepicker --}}
    {{-- Datatables with ButtonTools --}}
    <script>
        var userDataTable = $('.zero-configuration').DataTable({
            dom: `<"row m-2"
                    <"col-12 col-md-4 d-flex justify-content-start mb-1"f>
                    <"col-12 col-md-4 mb-1"l><"col-12 col-md-4 d-flex justify-content-end mb-1"
                    <"toolbar">
                    >>
                    t
                  <"row m-2"
                    <"col-12 col-md-6"i>
                    <"col-12 col-md-6"p>
                  >`,
            "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
            "order":[[1,"asc"]],
            "ajax": {
                    "url":"{{ route('core.users.fetch') }}",
                    // "datatype":"json",
                    "type":"POST",
                    "data": { _token:"{{ csrf_token() }}" },
                    // "success":function (response) {
                    //     console.log(response.data);
                    // },
                },
            "columns": [
                {"data":"check"},
                {"data":"id"},
                {"data":"first_name"},
                {"data":"online_status"},
                {"data":"last_login_at"},
                {"data":"confirmed"},
                {"data":"role"},
                {"data":"position"},
                {"data":"is_active"},
                {"data":"edit"}
            ],
        });
        var tool = `
        <ul class="list-inline mb-0">
          <li class="list-inline-item">
            <a href="#" class="btn btn-outline-primary d-none d-sm-inline-block" data-bs-toggle="modal" data-bs-target="#modal-invite">
              <i class="ti ti-plus me-2"></i>Invite User
            </a>
          </li>
          <li class="list-inline-item">
              <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#entity-import">
              <i class="ti ti-arrow-bar-up me-2"></i>Import
              </button>
          </li>
          <li class="list-inline-item">
            <div class="dropdown">
              <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
                <i class="ti ti-command me-2"></i>Bulk Actions
              </button>
              <div class="dropdown-menu dropdown-menu-end">
                <a class="dropdown-item" data-bs-target="#bulk-delete" data-bs-toggle="modal">
                  <i class="ti ti-trash me-2"></i> Delete Selected
                </a>
                <a
                    class="dropdown-item"
                    data-bs-target="#bulk-export"
                    data-bs-toggle="modal"
                    id="export_btn"
                    data-url="{{ route('core.users.bulkExport') }}">
                    <i class="ti ti-file-download me-2"></i> Export as xlxs
                </a>
                <a
                    class="dropdown-item"
                    data-bs-target="#bulk-export-to-pdf"
                    data-bs-toggle="modal"
                    id="export_to_pdf_btn"
                    data-url="{{ route('core.users.bulkExportToPdf') }}">
                    <i class="ti ti-file-download me-2"></i> Export as PDF
                </a>
              </div>
            </div>
          </li>
        </ul>`;
        $("div.toolbar").html(tool);
        $('div.dataTables_filter input').removeClass('form-control-sm');
        $('div.dataTables_length select').removeClass('form-control-sm');
        $('div.dataTables_length select').removeClass('form-select-sm');
        $('div.dataTables_filter').addClass('dtables-length');



    </script>
    <script type="text/javascript">
        $("td .form-check-input").click(function () {
            $('.selected').removeClass('selected');
            $(this).find("td").addClass("selected");
        });
        $('.checkAll').change(function(e){
            $(".form-check-input").prop("checked", this.checked);
        });
    </script>
{{-- end datatables --}}

{{-- script for bulk delete --}}
<script type="text/javascript">

    // bulk export user accounts
    $('#export_btn').on('click', function(e) {
        var get = $(e.currentTarget),
            url = get.data('url'),
            modal = $("#bulk-export-form");
            // alert(url);
        var restoreIDs = $("#entitybody input:checkbox:checked").map(function(){
            return $(this).val();
        }).get();
        alert(restoreIDs);
        modal.attr('action',url);
        modal.find('#exportids').val(restoreIDs);
    });

    // bulk export user accounts to pdf
    $('#export_to_pdf_btn').on('click', function(e) {
        var get = $(e.currentTarget),
            url = get.data('url'),
            modal = $("#bulk-export-to-pdf-form");
            // alert(url);
        var restoreIDs = $("#entitybody input:checkbox:checked").map(function(){
          return $(this).val();
        }).get();
        modal.attr('action',url);
        modal.find('#pdfids').val(restoreIDs);
    });

    // soft delete user account
    $(document).on("click","#delete_user_btn", function (e) {
        e.preventDefault();
        var get = $(e.currentTarget),
            url = get.data('durl'),
            modal = $('#delete-user-form');

        modal.attr('action', url);
    });

    // update user account
    $(document).on("click","#update_user_btn", function (e) {
        e.preventDefault();
        var get = $(e.currentTarget),
            url = get.data('url'),
            modal = $('#update-user-form');

        modal.attr('action', url);
        modal.find('#firstname_edit').val(get.data('first_name'));
        modal.find('#lastname_edit').val(get.data('last_name'));
        modal.find('#email_edit').val(get.data('email'));
        modal.find('#phone_edit').val(get.data('phone'));
        modal.find('#bio_edit').val(get.data('bio'));
        modal.find('#birthday_edit').val(get.data('birthday'));
        modal.find('#role_edit').val(get.data('role'));
    });

    $(document).on("click", "#changeStatus_btn", function (e) {
        e.preventDefault();
        var get = $(e.currentTarget),
            status = get.data('status'),
            url = get.data('url'),
            modal = $('#user-changeStatus-form');

        modal.attr('action', url);
        modal.find('.userStatus').html(status);

    });
  </script>
{{-- end of scropt for bulk delete --}}

{{-- start of script for pipeline filter --}}
  <script>
      $(document).on("click", ".filter_btn", function (e) {
        e.preventDefault();

        let name = $('#name_filter').val(),
            roles = $('#roles_filter').val(),
            is_active = $('#is_active_filter').val(),
            has_error = false;

            if(roles == "" && is_active == "" ){
                alert("Please fill out at least 1 of the Filter fields");
                has_error = "true"
            }

            if(has_error == "true"){
                return;
            }

        // alert(name);
          $('.zero-configuration').DataTable().clear().destroy();
          $('.filter_table').DataTable( {
            dom: '<"row"<"col-12 col-md-4 d-flex justify-content-start"f><"col-12 col-md-4"l><"col-12 col-md-4 d-flex justify-content-end"<"toolbar">>>t<"row"<"col-12 col-md-6"i><"col-12 col-md-6"p>>',
            "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
            "order":[[1,"asc"]],
            "ajax": {
                    "url":"{{ route('core.user.filter') }}",
                    "type":"POST",
                    "data": {
                            _token:"{{ csrf_token() }}",
                            "name":name,
                            "roles":roles,
                            "is_active":is_active
                        },
                },
            "columns": [
                {"data":"check"},
                {"data":"id"},
                {"data":"first_name"},
                {"data":"last_login_at"},
                {"data":"confirmed"},
                {"data":"role"},
                {"data":"position"},
                {"data":"is_active"},
                {"data":"edit"}
            ],
        });
      });
  </script>
<script>
  // Example starter JavaScript for disabling form submissions if there are invalid fields
  (function () {
    'use strict'

    // Fetch all the forms we want to apply custom Bootstrap validation styles to
    var forms = document.querySelectorAll('.needs-validation')

    // Loop over them and prevent submission
    Array.prototype.slice.call(forms)
      .forEach(function (form) {
        form.addEventListener('submit', function (event) {
          if (!form.checkValidity()) {
            event.preventDefault()
            event.stopPropagation()
          }

          form.classList.add('was-validated')
        }, false)
      })
  })()
</script>
{{-- end of script for pipeline filter --}}



@endsection
