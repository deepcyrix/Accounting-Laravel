@extends('_layouts.deep')

@section('title', 'Edit Role')

@section('content')
<div class="container-xl">
  <div class="card">
    <div class="card-body">
      <form action="{{ route('core.roles.update', $role->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        <div class="row">
          <div class="col-6">
            <label for="form-label">Role</label>
            <input type="text" class="form-control" name="name" id="role-edit" placeholder="Enter Role Name" value="{{$role->name}}" required>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
            <table class="table">
              {{-- @foreach ($entities as $entity)
              <th>{{$entity['name']}}</th>
              @endforeach --}}
              <thead>
                <tr>
                  <th style="text-align: left;"><input class="form-check-input m-1 align-middle checkAll" type="checkbox" aria-label="Select all invoices">Module Permission</th>
                  <th>View</th>
                  <th>Edit</th>
                  <th>Create</th>
                  <th>Delete</th>
                  <th>Import</th>
                  {{-- <th>Export</th> --}}
                  <th>Bulk-Delete</th>
                </tr>
              </thead>
              <tbody>
                @foreach($entities as $entity)
                  <tr>
                    <td>
                      <div class="checkbox">
                        <input type="checkbox" id="{{ $entity }}-module" class="form-check-input module-chk">
                        <label for="{{ $entity }}-module">{{ chunkWord($entity) }}</label>
                      </div>
                    </td>
                    <td>
                      <div class="checkbox">
                        <input type="checkbox" id="read-{{ $entity }}" name="permissions[]" value="view {{ $entity }}"
                        class="form-check-input"
                        {{ in_array(getPermissionId('view '.$entity), $rolePermissions) ? 'checked' : ''}}
                        {{-- {{ getPermissionId('read-'.$entity), $rolePermissions ? 'checked' : '' }} --}}
                        >
                        <label for="read-{{ $entity }}"></label>
                      </div>
                    </td>
                    <td>
                        <div class="checkbox">
                          <input type="checkbox" id="update-{{ $entity }}" name="permissions[]" value="update {{ $entity }}"
                           class="form-check-input" 
                           {{ in_array(getPermissionId('update '.$entity), $rolePermissions) ? 'checked' : ''}}>
                          <label for="update-{{ $entity }}"></label>
                        </div>
                    </td>
                    <td>
                        <div class="checkbox">
                          <input type="checkbox" id="create-{{ $entity }}" name="permissions[]" value="create {{ $entity }}"
                           class="form-check-input" 
                           {{ in_array(getPermissionId('create '.$entity), $rolePermissions) ? 'checked' : ''}}>
                          <label for="create-{{ $entity }}"></label>
                        </div>
                    </td>
                    <td>
                        <div class="checkbox">
                          <input type="checkbox" id="delete-{{ $entity }}" name="permissions[]" value="delete {{ $entity }}" 
                          class="form-check-input" 
                          {{ in_array(getPermissionId('delete '.$entity), $rolePermissions) ? 'checked' : ''}}>
                          <label for="delete-{{ $entity }}"></label>
                        </div>
                    </td>
                    <td>
                        <div class="checkbox">
                          <input type="checkbox" id="import-{{ $entity }}" name="permissions[]" value="import {{ $entity }}" 
                          class="form-check-input" 
                          {{ in_array(getPermissionId('import '.$entity), $rolePermissions) ? 'checked' : ''}}>
                          <label for="import-{{ $entity }}"></label>
                        </div>
                    </td>
                    {{-- <td>
                        <div class="checkbox">
                          <input type="checkbox" id="export-{{ $entity }}" name="permissions[]" value="export {{ $entity }}" 
                          class="checkbox-input"
                          {{ in_array(getPermissionId('export-'.$entity), $rolePermissions) ? 'checked' : ''}}>
                          <label for="export-{{ $entity }}"></label>
                        </div>
                    </td> --}}
                    <td>
                        <div class="checkbox">
                          <input type="checkbox" id="bulk-delete-{{ $entity }}" name="permissions[]"
                           value="bulk-delete {{ $entity }}" class="form-check-input" 
                           {{ in_array(getPermissionId('bulk-delete '.$entity), $rolePermissions) ? 'checked' : ''}}>
                          <label for="bulk-delete-{{ $entity }}"></label>
                        </div>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          <div class="col-12 d-flex flex-sm-row flex-column justify-content-end mt-1">
          @can('update roles')
            <button type="submit" class="btn btn-primary glow mb-1 mb-sm-0 mr-0 mr-sm-1">Save
              changes</button>
          @endcan
            <button type="reset" class="btn btn-light">Reset</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

{{-- page scripts --}}
@section('page-scripts')
@include('deep._partials.checkbox-js')
<script type="text/javascript">
  $('.module-chk').on('click', function() {
    $(this).closest('tr').find(':checkbox').prop('checked', this.checked);
  });
</script>
@endsection