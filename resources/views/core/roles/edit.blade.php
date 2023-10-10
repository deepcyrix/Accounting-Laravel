@extends('_layouts.deep')

@section('title', 'Update Role')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
@endsection

@section('content')
  <div class="container-fluid">
    <div class="row mb-2 mt-0">
    </div>

    <div id="tag_container">
      <div class="card">
        <div class="card-body">
          <form action="{{ route('core.roles.update', $role->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <div class="row">
              <div class="col-6 mb-3">
                <label for="form-label">Role</label>
                <input type="text" class="form-control" name="name" id="role-edit" placeholder="Enter Role Name" value="{{$role->name}}" required data-cy="role-name">
              </div>
              <div class="col-6 mb-3">
                <label for="form-label">Manual Permission</label>
                <select name="additional[]" id="permission_select" class="permission_select" multiple data-cy="role-permission">
                  @foreach($permissions as $permission)
                    <option value="{{$permission->name}}">{{$permission->name}}</option>
                  @endforeach
                </select>
                <small class="form-hint mt-1">If you cannot find the Permission kindly manual select here.</small>
              </div>
            </div>
            <div class="row">
              <div class="col-6 mb-2">
                <label for="form-label">Organization</label>
                  <select name="active_organization_id" class="form-control">
                    <option value="0">-- SELECT ORGANIZATION --</option>
                    @foreach ($organizations as $org)
                      <option value="{{ $org->id }}"
                        {{ $org->id == $role->active_organization_id ? 'selected' : '' }}>
                        {{ $org->name }}
                      </option>
                    @endforeach
                  </select>
              </div>
            </div>
            <div class="row">
              <div class="row">
                <div class="col-md-12">
                  <div class="form-check">
                    <input type="checkbox" id="select-all" class="form-check-input">
                    <label class="form-check-label" for="select-all">Select All</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <ul class="list-group">
                    @foreach($entities->take($entities->count()/2) as $module)
                      <li class="list-group-item">

                        <div class="checkbox">
                          <input type="checkbox" id="module" class="form-check-input module-chk">
                          <a data-bs-toggle="collapse" href=".verbs{{$module->name}}" data-cy="{{ 'module-' . $module->name }}">
                            <label>{{$module->name}}</label>
                          </a>
                        </div>

                        <div class="row">
                          <div class="col-md-4">
                            <ul class="list-group-flush show verbs{{ pluralize($module->name) }}">
                              @foreach($module->verbs->take($module->verbs->count()/3) as $verb)
                              <li class="list-group-item">
                                <div class="checkbox">
                                  <input type="checkbox" data-cy="{{ 'perms-'. $verb->name . ' ' . pluralize($module->name) }}" id="{{ $module->name . '.' .$verb->name }}" name="permissions[]" value="{{ $verb->name . ' ' . pluralize($module->name) }}" class="form-check-input"
                                  @checked(in_array(getPermissionId($verb->name.' '. pluralize($module->name)), $rolePermissions)) >
                                  <label for="{{ $module->name . '.' .$verb->name }}">{{ $verb->name }}</label>
                                </div>
                              </li>
                              @endforeach
                            </ul>
                          </div>
                          <div class="col-md-4">
                            <ul class="list-group-flush show verbs{{ pluralize($module->name) }}" style="padding-left: 10px;">
                              @foreach($module->verbs->slice($module->verbs->count()/3, $module->verbs->count()/3) as $verb)
                              <li class="list-group-item">
                                <div class="checkbox">
                                  <input type="checkbox" data-cy="{{ 'perms-'. $verb->name . ' ' . pluralize($module->name) }}" id="{{ $module->name . '.' .$verb->name }}" name="permissions[]" value="{{ $verb->name . ' ' . pluralize($module->name) }}" class="form-check-input"
                                  @checked(in_array(getPermissionId($verb->name.' '. pluralize($module->name)), $rolePermissions)) >
                                  <label for="{{ $module->name . '.' .$verb->name }}">{{ $verb->name }}</label>
                                </div>
                              </li>
                              @endforeach
                            </ul>
                          </div>
                          <div class="col-md-4">
                            <ul class="list-group-flush show verbs{{ pluralize($module->name) }}" style="padding-left: 10px;">
                              @foreach($module->verbs->slice($module->verbs->count()*2/3) as $verb)
                              <li class="list-group-item">
                                <div class="checkbox">
                                  <input type="checkbox" data-cy="{{ 'perms-'. $verb->name . ' ' . pluralize($module->name) }}" id="{{ $module->name . '.' .$verb->name }}" name="permissions[]" value="{{ $verb->name . ' ' . pluralize($module->name) }}" class="form-check-input"
                                  @checked(in_array(getPermissionId($verb->name.' '. pluralize($module->name)), $rolePermissions)) >
                                  <label for="{{ $module->name . '.' .$verb->name }}">{{ $verb->name }}</label>
                                </div>
                              </li>
                              @endforeach
                            </ul>
                          </div>
                        </div>
                      </li>
                    @endforeach
                  </ul>
                </div>
                <div class="col-md-6">
                  <ul class="list-group">
                    @foreach($entities->skip($entities->count()/2) as $module)
                      <li class="list-group-item">

                        <div class="checkbox">
                          <input type="checkbox" data-cy="{{ 'perms-'. $verb->name . ' ' . pluralize($module->name) }}" id="module" class="form-check-input module-chk">
                          <a data-bs-toggle="collapse" href=".verbs{{$module->name}}" data-cy="{{ 'module-' . $module->name }}">
                            <label>{{$module->name}}</label>
                          </a>
                        </div>

                        <div class="row">
                          <div class="col-md-4">
                            <ul class="list-group-flush show verbs{{ pluralize($module->name) }}">
                              @foreach($module->verbs->take($module->verbs->count()/3) as $verb)
                              <li class="list-group-item">
                                <div class="checkbox">
                                  <input type="checkbox" data-cy="{{ 'perms-'. $verb->name . ' ' . pluralize($module->name) }}" id="{{ $module->name . '.' .$verb->name }}" name="permissions[]" value="{{ $verb->name . ' ' . pluralize($module->name) }}" class="form-check-input"
                                  @checked(in_array(getPermissionId($verb->name.' '. pluralize($module->name)), $rolePermissions)) >
                                  <label for="{{ $module->name . '.' .$verb->name }}">{{ $verb->name }}</label>
                                </div>
                              </li>
                              @endforeach
                            </ul>
                          </div>
                          <div class="col-md-4">
                            <ul class="list-group-flush show verbs{{ pluralize($module->name) }}" style="padding-left: 10px;">
                              @foreach($module->verbs->slice($module->verbs->count()/3, $module->verbs->count()/3) as $verb)
                              <li class="list-group-item">
                                <div class="checkbox">
                                  <input type="checkbox" data-cy="{{ 'perms-'. $verb->name . ' ' . pluralize($module->name) }}" id="{{ $module->name . '.' .$verb->name }}" name="permissions[]" value="{{ $verb->name . ' ' . pluralize($module->name) }}" class="form-check-input"
                                  @checked(in_array(getPermissionId($verb->name.' '. pluralize($module->name)), $rolePermissions)) >
                                  <label for="{{ $module->name . '.' .$verb->name }}">{{ $verb->name }}</label>
                                </div>
                              </li>
                              @endforeach
                            </ul>
                          </div>
                          <div class="col-md-4">
                            <ul class="list-group-flush show verbs{{ pluralize($module->name) }}" style="padding-left: 10px;">
                              @foreach($module->verbs->slice($module->verbs->count()*2/3) as $verb)
                              <li class="list-group-item">
                                <div class="checkbox">
                                  <input type="checkbox" data-cy="{{ 'perms-'. $verb->name . ' ' . pluralize($module->name) }}" id="{{ $module->name . '.' .$verb->name }}" name="permissions[]" value="{{ $verb->name . ' ' . pluralize($module->name) }}" class="form-check-input"
                                  @checked(in_array(getPermissionId($verb->name.' '. pluralize($module->name)), $rolePermissions)) >
                                  <label for="{{ $module->name . '.' .$verb->name }}">{{ $verb->name }}</label>
                                </div>
                              </li>
                              @endforeach
                            </ul>
                          </div>
                        </div>
                      </li>
                    @endforeach
                  </ul>
                </div>
              </div>
              <div class="col-12 d-flex flex-sm-row flex-column justify-content-end mt-1">
              @can('create roles')
                <button type="submit" class="btn btn-primary glow mb-1 mb-sm-0 mr-0 mr-sm-1 me-1" data-cy="submit">Save
                  changes</button>
              @endcan
                <button type="reset" class="btn btn-light">Reset</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('vendor-scripts')
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
@endsection

{{-- page scripts --}}
@section('page-scripts')
@include('_partials.checkbox-js')
<script type="text/javascript">
  // $('.module-chk').on('click', function() {
  //   $(this).closest('tr').find(':checkbox').prop('checked', this.checked);
  // });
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
</script>
@endsection
