@extends('_layouts.portal')

@section('title', 'Update Role')

@section('vendor-styles')
@endsection

@section('content')
  <div class="container-fluid">
    <div class="row mb-2 mt-0">
    </div>

    <div id="tag_container">
      <div class="card">
        <div class="card-body">
          <form 
            action="{{ route('core.roles.update', ['id' => encrypt($role->id), 'organization' => $organization?->id ? encrypt($organization?->id) : null]) }}" 
            method="POST" 
            enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <div class="row">
              <div class="col-lg-6 col-sm-12 mb-3">
                <label for="form-label">Role</label>
                <input type="text" class="form-control" name="name" id="role-edit" placeholder="Enter Role Name" value="{{$role->name}}" required data-cy="role-name">
              </div>
              {{-- <div class="col-6 mb-3">
                <label for="form-label">Manual Permission</label>
                <select name="additional[]" id="permission_select" class="permission_select" multiple data-cy="role-permission">
                  @foreach($permissions as $permission)
                    <option value="{{$permission->name}}">{{$permission->name}}</option>
                  @endforeach
                </select>
                <small class="form-hint mt-1">If you cannot find the Permission kindly manual select here.</small>
              </div> --}}
              <div class="col-lg-6 col-sm-12 mb-2">
                @if ($organization == null)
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
                @endif
                
              </div>
            </div>
            <div class="row">
              <div class="row">
                <div class="col-md-12">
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
                <div class="col-md-6">
                  @foreach($firstHalfModules as $module)
                    <div class="accordion-item">
                      <h3 class="accordion-header" id="heading-2">
                        <div class="d-flex align-items-center">
                          <div class="ps-3 d-flex align-items-center">
                            <input type="checkbox" id="module" class="form-check-input module-chk">
                          </div>
                          <div class="flex-grow-1">
                            <button class="accordion-button collapsed py-0 ps-0" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ kebize($module->name) }}" aria-expanded="false">
                              <div class="px-3 py-2 text-primary fs-3 fw-400">
                                {{ kebabToWords($module->name) }}
                              </div>
                            </button>
                          </div>
                        </div>
                      </h3>                      
                      <div id="collapse-{{ kebize($module->name) }}" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                        @php
                          $safePermissions = $module->verbs->pluck('name')->toArray();
                          $permissionChunks = array_chunk($safePermissions, 3);
                        @endphp
                        <div class="accordion-body pt-0">
                          @foreach($permissionChunks as $chunk)
                            <div class="row">
                              @foreach($chunk as $permission)
                                <div class="col-md-4">
                                  <ul class="list-group-flush">
                                    <li class="list-group-item bg-white p-0">
                                      <div class="checkbox ps-2">
                                        <input type="hidden" value="{{ $permission . ' ' . kebize($module->name) }}" name="safePermissions[]">
                                        <input type="checkbox" id="{{ $module->name . '.' .$permission }}" name="permissions[]" value="{{ $permission . ' ' . kebize($module->name) }}" class="form-check-input px-2"
                                        @checked(in_array(getPermissionId($permission . ' ' .kebize($module->name)), $rolePermissions))>
                                        <label for="{{ $module->name . '.' .$permission }}">{{ ucfirst($permission) }}</label>
                                      </div>
                                    </li>
                                  </ul>
                                </div>
                              @endforeach
                            </div>
                          @endforeach
                        </div>
                      </div>
                    </div>
                  @endforeach
                </div>
                <div class="col-md-6">
                  @foreach($secondHalfModules as $module)
                    <div class="accordion-item">
                      <h3 class="accordion-header" id="heading-2">
                        <div class="d-flex align-items-center">
                          <div class="ps-3 d-flex align-items-center">
                            <input type="checkbox" id="module" class="form-check-input module-chk">
                          </div>
                          <div class="flex-grow-1">
                            <button class="accordion-button collapsed py-0 ps-0" type="button" data-bs-toggle="collapse" 
                            data-bs-target="#collapse-{{ kebize($module->name) }}" aria-expanded="false">
                              <div class="px-3 py-2 text-primary fs-3 fw-400">
                                {{ kebabToWords($module->name) }}
                              </div>
                            </button>
                          </div>
                        </div>
                      </h3>                      
                      <div id="collapse-{{ kebize($module->name) }}" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                        @php
                          $safePermissions = $module->verbs->pluck('name')->toArray();
                          $permissionChunks = array_chunk($safePermissions, 3);
                        @endphp
                        <div class="accordion-body pt-0">
                          @foreach($permissionChunks as $chunk)
                            <div class="row">
                              @foreach($chunk as $permission)
                                <div class="col-md-4">
                                  <ul class="list-group-flush">
                                    <li class="list-group-item bg-white p-0">
                                      <div class="checkbox ps-2">
                                        <input type="hidden" value="{{ $permission . ' ' . kebize($module->name) }}" name="safePermissions[]">
                                        <input type="checkbox" id="{{ $module->name . '.' .$permission }}" name="permissions[]" value="{{ $permission . ' ' . kebize($module->name) }}" class="form-check-input px-2"
                                        @checked(in_array(getPermissionId($permission . ' ' .kebize($module->name)), $rolePermissions))>
                                        <label for="{{ $module->name . '.' .$permission }}">{{ ucfirst($permission) }}</label>
                                      </div>
                                    </li>
                                  </ul>
                                </div>
                              @endforeach
                            </div>
                          @endforeach
                        </div>
                      </div>
                    </div>
                  @endforeach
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
@endsection

{{-- page scripts --}}
@section('page-scripts')
@include('_partials.checkbox-js')
<script type="text/javascript">
  $(document).ready(function() {
    $('.module-chk').on('click', function() {
      // Find all checkboxes within the same accordion item
      let accordionItem = $(this).closest('.accordion-item');
      accordionItem.find('.form-check-input').not(this).prop('checked', this.checked);
    });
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
  $(document).ready(function() {
    // Select All functionality
    $('#select-all').on('change', function() {
      const isChecked = $(this).is(':checked');
      $('input[type="checkbox"]').prop('checked', isChecked);
      $('#expand-collapse-all').prop('checked', false);
    });

    $('#expand-collapse-all').on('change', function() {
      const isChecked = $(this).is(':checked');
      
      if (isChecked) {
        $('.accordion-collapse').collapse('show');
      } else {
        $('.accordion-collapse').collapse('hide');
      }
    });

    $('.module-chk').on('change', function() {
      if (!$(this).is(':checked')) {
        $('#select-all').prop('checked', false);
      }
    });

    $('input[name="permissions[]"]').on('change', function() {
      if (!$(this).is(':checked')) {
        $('#select-all').prop('checked', false);
      }
    });
    $('#expand-collapse-all').prop('checked', true); // Check "Expand All" checkbox
    $('.accordion-collapse').collapse('show');
  });
</script>
@endsection
