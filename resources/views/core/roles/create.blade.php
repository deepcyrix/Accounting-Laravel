@extends('_layouts.deep')

@section('title', 'Create Organization Role')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
@endsection

@section('content')
  <div class="container-fluid">
    {{-- @include('_partials.org-header-menu', ['org' => $org]) --}}

    <div class="row mb-2 mt-0">
    </div>

    <div id="tag_container">
      <div class="card">
        <div class="card-body">
          <form action="{{ route('core.roles.store') }}" method="POST" enctype="multipart/form-data">
            {{-- <input type="hidden" name="active_organization_id" value="{{ auser()->active_organization_id }}"> --}}
            @csrf
            @method('POST')
            <div class="row">
              <div class="col-6 mb-2">
                <label for="form-label">Role</label>
                <input type="text" class="form-control" name="role" id="role-edit" placeholder="Enter Role Name" required data-cy="role-name">
              </div>
              <div class="col-6 mb-2">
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
                      <option value="{{ $org->id }}">{{ $org->name }}</option>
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
                          <a data-bs-toggle="collapse" href=".verbs{{ pluralize($module->name) }}" data-cy="{{ 'module-' . $module->name }}">
                            <label>{{$module->name}}</label>
                          </a>
                        </div>
                        <div class="row">
                          <div class="col-md-4">
                            <ul class="list-group-flush collapse verbs{{ pluralize($module->name) }}">
                              @foreach($module->verbs->take($module->verbs->count()/3) as $verb)
                              <li class="list-group-item">
                                <div class="checkbox">
                                  <input type="checkbox" id="{{ $module->name . '.' .$verb->name }}" name="permissions[]" value="{{ $verb->name . ' ' . pluralize($module->name) }}" class="form-check-input" data-cy="{{ 'perms-'. $verb->name . ' ' . pluralize($module->name) }}">
                                  <label for="{{ $module->name . '.' .$verb->name }}">{{ $verb->name }}</label>
                                </div>
                              </li>
                              @endforeach
                            </ul>
                          </div>
                          <div class="col-md-4">
                            <ul class="list-group-flush collapse verbs{{ pluralize($module->name) }}" style="padding-left: 10px;">
                              @foreach($module->verbs->slice($module->verbs->count()/3, $module->verbs->count()/3) as $verb)
                              <li class="list-group-item">
                                <div class="checkbox">
                                  <input type="checkbox" id="{{ $module->name . '.' .$verb->name }}" name="permissions[]" value="{{ $verb->name . ' ' . pluralize($module->name) }}" class="form-check-input" data-cy="{{ 'perms-'. $verb->name . ' ' . pluralize($module->name) }}">
                                  <label for="{{ $module->name . '.' .$verb->name }}">{{ $verb->name }}</label>
                                </div>
                              </li>
                              @endforeach
                            </ul>
                          </div>
                          <div class="col-md-4">
                            <ul class="list-group-flush collapse verbs{{ pluralize($module->name) }}" style="padding-left: 10px;">
                              @foreach($module->verbs->slice($module->verbs->count()*2/3) as $verb)
                              <li class="list-group-item">
                                <div class="checkbox">
                                  <input type="checkbox" id="{{ $module->name . '.' .$verb->name }}" name="permissions[]" value="{{ $verb->name . ' ' . pluralize($module->name) }}" class="form-check-input" data-cy="{{ 'perms-'. $verb->name . ' ' . pluralize($module->name) }}">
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
                          <input type="checkbox" id="module" class="form-check-input module-chk">
                          <a data-bs-toggle="collapse" href=".verbs{{ pluralize($module->name) }}" data-cy="{{ 'module-' . $module->name }}">
                            <label>{{$module->name}}</label>
                          </a>
                        </div>
                        <div class="row">
                          <div class="col-md-4">
                            <ul class="list-group-flush collapse verbs{{ pluralize($module->name) }}">
                              @foreach($module->verbs->take($module->verbs->count()/3) as $verb)
                              <li class="list-group-item">
                                <div class="checkbox">
                                  <input type="checkbox" id="{{ $module->name . '.' .$verb->name }}" name="permissions[]" value="{{ $verb->name . ' ' . pluralize($module->name) }}" class="form-check-input" data-cy="{{ 'perms-'. $verb->name . ' ' . pluralize($module->name) }}">
                                  <label for="{{ $module->name . '.' .$verb->name }}">{{ $verb->name }}</label>
                                </div>
                              </li>
                              @endforeach
                            </ul>
                          </div>
                          <div class="col-md-4">
                            <ul class="list-group-flush collapse verbs{{ pluralize($module->name) }}" style="padding-left: 10px;">
                              @foreach($module->verbs->slice($module->verbs->count()/3, $module->verbs->count()/3) as $verb)
                              <li class="list-group-item">
                                <div class="checkbox">
                                  <input type="checkbox" id="{{ $module->name . '.' .$verb->name }}" name="permissions[]" value="{{ $verb->name . ' ' . pluralize($module->name) }}" class="form-check-input" data-cy="{{ 'perms-'. $verb->name . ' ' . pluralize($module->name) }}">
                                  <label for="{{ $module->name . '.' .$verb->name }}">{{ $verb->name }}</label>
                                </div>
                              </li>
                              @endforeach
                            </ul>
                          </div>
                          <div class="col-md-4">
                            <ul class="list-group-flush collapse verbs{{ pluralize($module->name) }}" style="padding-left: 10px;">
                              @foreach($module->verbs->slice($module->verbs->count()*2/3) as $verb)
                              <li class="list-group-item">
                                <div class="checkbox">
                                  <input type="checkbox" id="{{ $module->name . '.' .$verb->name }}" name="permissions[]" value="{{ $verb->name . ' ' . pluralize($module->name) }}" class="form-check-input" data-cy="{{ 'perms-'. $verb->name . ' ' . pluralize($module->name) }}">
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
</script>
@endsection
