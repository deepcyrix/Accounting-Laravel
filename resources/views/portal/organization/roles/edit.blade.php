@extends('_layouts.portal')

@section('title', 'Create Organization Role')

@section('vendor-styles')
@endsection

@section('content')
  <div class="container-fluid">
    <div class="row mb-2 mt-0">
    </div>

    <div id="tag_container">
      <div class="card">
        <div class="card-body">
          <form action="{{ route('portal.organization.roles.update', $role->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <div class="form-group mb-3 row">
              <label class="form-label col-auto col-form-label">Role</label>
              <div class="col-3">
                <input type="text" class="form-control" name="role" id="role-edit" placeholder="Enter Role Name" value="{{ $role->name }}" required>
              </div>
              <div class="col-6 mb-2">
                <div class="col-md-12">
                  <div class="row mt-2 ms-1">
                    <div class="form-check col-auto">
                      <input type="checkbox" id="select-all" class="form-check-input">
                      <label class="form-check-label" for="select-all">Select All</label>
                    </div>
                    <div class="form-check col-auto">
                      <input type="checkbox" id="expand-collapse-all" class="form-check-input">
                      <label class="form-check-label" for="expand-collapse-all">Expand All</label>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="row">
                <div class="col-md-6">
                  <ul class="list-group">
                    @foreach($firstHalfModules as $module)
                      <li class="list-group-item">
                        <div class="checkbox">
                          <input type="checkbox" id="module" class="form-check-input module-chk">
                          <a data-bs-toggle="collapse" href=".verbs{{ kebize($module->name) }}">
                            <label>{{ kebabToWords($module->name) }}</label>
                          </a>
                        </div>
                        @php
                          $safePermissions = getSafePermissions($module);
                          $permissionChunks = array_chunk($safePermissions, 3);
                        @endphp
                        @foreach($permissionChunks as $chunk)
                        <div class="row">
                          @foreach($chunk as $permission)
                          <div class="col-md-4">
                            <ul class="list-group-flush collapse verbs{{ kebize($module->name) }}">
                              <li class="list-group-item">
                                <div class="checkbox">
                                  <input type="checkbox" id="{{ $module->name . '.' .$permission }}" name="permissions[]" value="{{ $permission . ' ' . kebize($module->name) }}" class="form-check-input"
                                  @checked(in_array(getPermissionId($permission . ' ' .kebize($module->name)), $rolePermissions))>
                                  <label for="{{ $module->name . '.' .$permission }}">{{ $permission }}</label>
                                </div>
                              </li>
                            </ul>
                          </div>
                          @endforeach
                        </div>
                        @endforeach
                      </li>
                    @endforeach
                  </ul>
                </div>
                <div class="col-md-6">
                  <ul class="list-group">
                    @foreach($secondHalfModules as $module)
                      <li class="list-group-item">
                        <div class="checkbox">
                          <input type="checkbox" id="module" class="form-check-input module-chk">
                          <a data-bs-toggle="collapse" href=".verbs{{ $module->name }}">
                            <label>{{ kebabToWords($module->name) }}</label>
                          </a>
                        </div>
                        @php
                          $safePermissions = getSafePermissions($module);
                          $permissionChunks = array_chunk($safePermissions, 3);
                        @endphp
                        @foreach($permissionChunks as $chunk)
                        <div class="row">
                          @foreach($chunk as $permission)
                          <div class="col-md-4">
                            <ul class="list-group-flush collapse verbs{{ kebize($module->name) }}">
                              <li class="list-group-item">
                                <div class="checkbox">
                                  <input type="checkbox" id="{{ $module->name . '.' .$permission }}" name="permissions[]" value="{{ $permission . ' ' . kebize($module->name) }}" class="form-check-input"
                                  @checked(in_array(getPermissionId($permission . ' ' .kebize($module->name)), $rolePermissions))>
                                  <label for="{{ $module->name . '.' .$permission }}">{{ $permission }}</label>
                                </div>
                              </li>
                            </ul>
                          </div>
                          @endforeach
                        </div>
                        @endforeach
                      </li>
                    @endforeach
                  </ul>
                </div>
              </div>

              <div class="col-12 d-flex flex-sm-row flex-column justify-content-end mt-3 me-4">
              @can('create roles')
                <button type="submit" class="btn btn-primary glow mb-1 mb-sm-0 mr-0 mr-sm-1 me-1" data-cy="submit">Save
                  changes</button>
              @endcan
                <button type="reset" class="btn btn-light me-3">Reset</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('vendor-scripts')
@endsection

@section('page-scripts')
@include('_partials.checkbox-js')
<script type="text/javascript">
  $('.module-chk').on('click', function() {
    $(this).closest('li').find(':checkbox').prop('checked', this.checked);
  });
</script>
<script>
  $(".permission_select").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Permissions.."
  });
</script>
<script>
  document.addEventListener("DOMContentLoaded", function() {
    // Get the "Select All" checkbox
    var selectAllCheckbox = document.getElementById("select-all");

    // Get all the checkboxes in the list
    var checkboxes = document.querySelectorAll(".form-check-input");

    // Add event listener to the "Select All" checkbox
    selectAllCheckbox.addEventListener("change", function() {
      var isChecked = selectAllCheckbox.checked;

      // Set the checked state of all checkboxes in the list
      checkboxes.forEach(function(checkbox) {
        checkbox.checked = isChecked;
      });
    });
  });

  document.addEventListener("DOMContentLoaded", function () {
    var expandCollapseAllCheckbox = document.getElementById("expand-collapse-all");
    var collapseElements = document.querySelectorAll('.collapse');

    // Set all elements to be expanded by default
    collapseElements.forEach(function (element) {
      element.classList.add('show');
      element.classList.remove('collapse');
    });

    // Change the checkbox label to "Collapse All" since all elements are expanded by default
    expandCollapseAllCheckbox.nextElementSibling.innerText = "Collapse All";

    expandCollapseAllCheckbox.addEventListener("change", function () {
      if (expandCollapseAllCheckbox.checked) {
        collapseElements.forEach(function (element) {
          element.classList.add('collapse');
          element.classList.remove('show');
        });
        expandCollapseAllCheckbox.nextElementSibling.innerText = "Expand All";
      } else {
        collapseElements.forEach(function (element) {
          element.classList.add('show');
          element.classList.remove('collapse');
        });
        expandCollapseAllCheckbox.nextElementSibling.innerText = "Collapse All";
      }
    });
  });
</script>
@endsection
