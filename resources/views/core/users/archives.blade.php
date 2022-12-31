@extends('_layouts.deep')

@section('title', 'Archived Users')

@section('page-styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css">
<link href="https://cdn.datatables.net/rowgroup/1.0.2/css/rowGroup.dataTables.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')
<div class="container-xl">
  <div class="row">
    <div class="col-12">
      @include('_layouts.sections.misc.notif-alerts')
      <div class="card">
        <div class="card-body">
          <div class="container-xl">
            <div class="row row-deck row-cards">
              <table class="table table-border table-striped text-nowrap datatable zero-configuration">
                  <thead class="text-md-center">
                      <th><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all invoices"></th>
                      <th>ID</th>
                      <th>Name</th>
                      <th>Last Activity</th>
                      <th>Verified</th>
                      <th>Role</th>
                      <th>Position</th>
                      <th>status</th>
                      <th>edit</th>
                  </thead>
                  <tbody id="entitybody">
                      @foreach ($users as $user)
                          <tr>
                              <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select invoice" value="{{ $user->id }}"></td>
                              <td>{{ $user->id }}</td>
                              <td>{{ $user->FullName }}</td>
                              <td>{{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'No Login Traced' }}</td>
                              <td>{{ YesNo($user->confirmed) }}</td>
                              <td>{{ $user->getRoleNames()->first() }}</td>
                              <td>{{ $user->position ?? 'Not set..' }}</td>
                              <td><span class="badge badge-light-{{ $user->is_active ? 'Yes':'No' }}">
                                {{ $user->is_active ? 'Active':'Inactive' }}</span></td>
                              <td>
                                <span class="dropdown">
                                <button class="btn dropdown-toggle align-text-top" data-bs-boundary="viewport" data-bs-toggle="dropdown">Actions</button>
                                    <div class="dropdown-menu dropdown-menu-end" >
                                        <a class="dropdown-item"
                                            data-url="{{ route('core.users.forceDelete', $user->id) }}"
                                            data-bs-target="#delete-user"
                                            data-bs-toggle="modal"
                                            id="delete_user_btn">
                                            <i class="ti ti-trash icon me-2"></i> Delete
                                        </a>
                                        <a class="dropdown-item"
                                            href="{{ route('core.users.restore', $user->id) }}"
                                            method="post">
                                            <i class="ti ti-repeat icon me-2"></i> Restore
                                        </a>
                                    </div>
                                </span>
                              </td>
                          </tr>
                      @endforeach
                  </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection

@section('modals')

<div class="modal modal-blur fade" id="modal-invite" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Invite User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('core.invitations.process') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="row">
            <div class="col-lg-6">
              <div class="mb-3">
                <label class="form-label">First Name</label>
                <input type="text" class="form-control" name="first_name" placeholder="Your first name">
              </div>
            </div>
            <div class="col-lg-6">
              <div class="mb-3">
                <label class="form-label">Last Name</label>
                <input type="text" class="form-control" name="last_name" placeholder="Your last name">
              </div>
            </div>
            <div class="col-lg-12">
              <label class="form-label">Email Address</label>
              <input type="email" class="form-control" name="email" placeholder="Your email address">
            </div>
            <div class="col-lg-12">
              <div class="mb-3">
                <label class="form-label">User Roles</label>
                <select name="role" class="form-select">
                  <option value="Administrator" selected>Administrator</option>
                  <option value="Manager">Manager</option>
                  <option value="Associate">Associate</option>
                  <option value="Senior Staff">Senior Staff</option>
                  <option value="Junior Staff">Junior Staff</option>
                </select>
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

{{-- bulk delete --}}
<x-modal.bulk-action id="bulk-delete" bulkids="bulkids" color="danger" icon="ti ti-trash"
message="Do you really want to delete the selected entries? This can never be undone." button="Delete">
  <form id="bulk-delete-form" action="{{ route('core.users.bulkForceDelete') }}" method="POST" enctype="multipart/form-data">
    @csrf
</x-modal.bulk-action>
{{-- end bulk delete modal --}}

  {{-- bulk restore modal --}}
  <x-modal.bulk-action id="bulk-restore" bulkids="bulkids_restore" color="primary" icon="ti ti-trash" 
  message="Do you really want to restore the selected entries?" button="Restore">
    <form id="bulk-delete-form" action="{{ route('core.users.bulkRestore') }}" method="POST" enctype="multipart/form-data">
      @csrf
  </x-modal.bulk-action>
  {{-- end bulk restore modal --}}

{{-- modal for permanent --}}
<x-modal.delete id="delete-user" form="delete-user-form">
</x-modal.delete>
{{-- end of modal for permanent delete --}}
@endsection

@section('page-scripts')

{{-- start datatables --}}
    <script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/rowgroup/1.0.2/js/dataTables.rowGroup.min.js"></script>
    {{-- Datatables with ButtonTools --}}
    <script>
    $('.zero-configuration').DataTable( {
        dom: '<"row"<"col-12 col-md-4 d-flex justify-content-start"f><"col-12 col-md-4"l><"col-12 col-md-4 d-flex justify-content-end"<"toolbar">>>t<"row"<"col-12 col-md-6"i><"col-12 col-md-6"p>>',
        // dom: '<"top"<"row"<"col-6"<"row d-flex justify-content-between"<"col-6"f><"col-6"l>>><"col-6 d-flex justify-content-end"<"toolbar mb-0">>>>t<"bottom"ip><"clear">',
        "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]]
        } );
        var tool = `
        <ul class="list-inline mb-0">
        <li class="list-inline-item">
            <a href="#" class="btn btn-outline-primary">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user-plus" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"></path>
                <path d="M16 11h6m-3 -3v6"></path>
            </svg>Onboard Client
            </a>
        </li>
        <li class="list-inline-item">
            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#entity-import">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-bar-up" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                <line x1="12" y1="4" x2="12" y2="14"></line>
                <line x1="12" y1="4" x2="16" y2="8"></line>
                <line x1="12" y1="4" x2="8" y2="8"></line>
                <line x1="4" y1="20" x2="20" y2="20"></line>
            </svg>Import
            </button>
        </li>
        <li class="list-inline-item">
            <div class="dropdown">
            <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-command" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                <path d="M7 9a2 2 0 1 1 2 -2v10a2 2 0 1 1 -2 -2h10a2 2 0 1 1 -2 2v-10a2 2 0 1 1 2 2h-10"></path>
                </svg>Bulk Actions
            </button>
            <div class="dropdown-menu dropdown-menu-end">
                <a class="dropdown-item" data-bs-target="#bulk-delete" data-bs-toggle="modal">
                  <i class="ti ti-trash icon me-2"></i> Delete Selected
                </a>
                <a class="dropdown-item" data-bs-target="#bulk-restore" id="bulk_restore_btn" data-bs-toggle="modal">
                  <i class="ti ti-repeat icon me-2"></i> Restore Selected
                </a>
            </div>
            </siv>
        </li>
        </ul>`;
        $("div.toolbar").html(tool);
        $('div.dataTables_filter input').removeClass('form-control-sm');
        $('div.dataTables_length select').removeClass('form-control-sm');
        $('div.dataTables_length select').removeClass('form-select-sm');
        $('div.dataTables_filter').addClass('dtables-length');


    </script>
    <script type="text/javascript">
    $("td.form-check-input").click(function () {
        $('.selected').removeClass('selected');
        $(this).find("td").addClass("selected");
    });
    $('.checkAll').change(function(e){
        $(".form-check-input").prop("checked", this.checked);
    });
    </script>
{{-- end datatables --}}

@endsection
