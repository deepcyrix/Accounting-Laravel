@extends('_layouts.portal')

@section('title', $organization->name. ' Roles')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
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
            <div class="row mb-3">
              <div class="col-4">
                @include('_partials.forms.search')
              </div>
              <div class="col-auto ms-auto">
                <div class="btn-list">
                  <a href="{{ route('portal.organization.roles.create') }}" class="btn btn-primary">
                    <i class="ti ti-plus icon me-2"></i>New
                  </a>
                  @if ($activities->count() > 0)
                    <a href="" class="btn btn-outline-primary mb-1" data-bs-toggle="modal" data-bs-target="#mdl-roleLog"><i class="ti ti-list-details icon"></i> <span>Show Logs</span></a>
                  @endif
                </div>
              </div>
            </div>
            <div id="tag_container">
              @include('portal.organization.roles.table')
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('modals')
@include('_partials.modals.batch-delete', ['url' => route('portal.organization.roles.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Role'])
{{-- Activity Log Modal Start --}}
@if ($activities->count() > 0)
  <div class="modal modal-blur fade scroll-out" id="mdl-roleLog" tabindex="-1" role="dialog" aria-labelledby="emailhistorypopup" aria-hidden="true">
    <div class="modal-dialog modal-full-width modal-dialog-scrollable pt-5" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Role Logs</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-0">
          <div class="scroll-track-visible">
            <div class="card-table table-responsive">
              <table id="tbl-email-hist" class="table table-vcenter">
                <thead>
                  <tr>
                    <th class="dtheader">Timestamp</th>
                    <th class="dtheader">Action</th>
                    <th class="dtheader">Role Name</th>
                    <th class="dtheader">Change</th>
                    <th class="dtheader">Module & Permissions</th>
                    <th class="dtheader">User</th>
                  </tr>
                </thead>
                <tbody class="bg-white">
                  @foreach($activities as $activity)
                    <tr>
                      <td>
                        <div>
                          {{-- Sep 10, 2024 10:35 PM --}}
                          {{ date('M d, Y h:i A', strtotime($activity->created_at)) }}
                        </div>
                        <div class="text-muted-sub fs-5">
                          {{-- 6 days ago --}}
                          {{ $activity->created_at->diffForHumans() }}
                        </div>
                      </td>
                      <td>
                        @switch($activity->event)
                          @case('created')
                            <span class="badge badge-link bg-green-lt">Added</span>
                            @break
                          @case('deleted')
                            <span class="badge badge-link bg-red-lt">Deleted</span>
                            @break
                          @case('updated')
                            <span class="badge badge-link bg-blue-lt">Updated</span>
                            @break
                          @default
                          <span class="badge badge-link bg-primary-lt">None</span>
                        @endswitch
                      </td>
                      <td>
                        {{-- User Demo --}}
                        {{ $activity->properties['new']['role_name'] }}
                      </td>
                      <td>
                        @if ($activity->event == 'created')
                          New role created
                        @endif
                        @if ($activity->event == 'updated')
                          <ul class="ul-circle">
                            @if ($activity->properties['added_permissions'] || $activity->properties['revoked_permissions'])
                              <li>Permissions Updated</li>
                            @endif
                            @if ($activity->properties['new']['role_name'] !== $activity->properties['old']['old_role_name'])
                              @php
                                $oldValue = $activity->properties['old']['old_role_name'];
                                $newValue = $activity->properties['new']['role_name']
                              @endphp
                              {{-- Role name changed from "Manager" to <b>"Deep Demo Mgr"</b> --}}
                              <li>
                                Role name changed
                                from {{ $oldValue ?? 'No Entry' }} to <b>{{ $newValue ?? 'No Entry' }}</b>
                              </li>
                            @endif
                          </ul>
                        @endif
                        @if ($activity->event == 'deleted')
                          Role Deleted
                        @endif
                      </td>
                      <td>
                        @if ($activity->event == 'created' || $activity->event == 'deleted')
                          @php
                            // Initialize an empty array to store permissions grouped by modules
                            $groupedPermissions = [];
                            // Iterate over each permission
                            foreach ($activity->properties['new']['permissions'] as $permission) {
                                $permissionParts = explode(' ', $permission);

                                $verb = $permissionParts[0];  // e.g., list, view, create
                                $module = $permissionParts[1]; // e.g., Acknowledgement Receipts, Sales Orders

                                // Add the verb to the correct module in the groupedPermissions array
                                $groupedPermissions[$module][] = ucfirst($verb);
                            }
                          @endphp
                          <ul class="ul-circle">
                            @forelse ($groupedPermissions as $module => $verbs)
                              <li>
                                <b>{{ ucfirst(str_replace('-', ' ', $module)) }}:</b>
                                {{ implode(', ', $verbs) }}
                              </li>
                            @empty
                            <span class="badge badge-outline text-muted">N/A</span>
                            @endforelse
                          </ul>
                        @endif
                        @if ($activity->event == 'updated')
                          @php
                              // Group added permissions
                              $groupedAddedPermissions = [];
                              if (!empty($activity->properties['added_permissions'])) {
                                foreach ($activity->properties['added_permissions'] as $permission) {
                                  if ($permission) {
                                    $permissionParts = explode(' ', $permission);
                                    $verb = $permissionParts[0];
                                    $module = $permissionParts[1];
                                    $groupedAddedPermissions[$module][] = ucfirst($verb);
                                  }
                                }
                              }
                      
                              // Group revoked permissions
                              $groupedRevokedPermissions = [];
                              if (!empty($activity->properties['revoked_permissions'])) {
                                foreach ($activity->properties['revoked_permissions'] as $permission) {
                                  if ($permission) {
                                    $permissionParts = explode(' ', $permission);
                                    $verb = $permissionParts[0];
                                    $module = $permissionParts[1];
                                    $groupedRevokedPermissions[$module][] = ucfirst($verb);
                                  }
                                }
                              }
                          @endphp
                      
                          <strong>Added:</strong>
                          <ul class="ul-circle">
                              @forelse ($groupedAddedPermissions as $module => $verbs)
                                  <li>
                                      <b>{{ ucfirst(str_replace('-', ' ', $module)) }}:</b>
                                      {{ implode(', ', $verbs) }}
                                  </li>
                              @empty
                                  <span class="badge badge-outline text-muted">N/A</span>
                              @endforelse
                          </ul>
                      
                          <strong>Revoked:</strong>
                          <ul class="ul-circle">
                              @forelse ($groupedRevokedPermissions as $module => $verbs)
                                  <li>
                                      <b>{{ ucfirst(str_replace('-', ' ', $module)) }}:</b>
                                      {{ implode(', ', $verbs) }}
                                  </li>
                              @empty
                                  <span class="badge badge-outline text-muted">N/A</span>
                              @endforelse
                          </ul>
                        @endif
                      </td>
                      <td>
                        {{-- Cyrix Joshua Corpuz --}}
                        {{ $activity->causer->full_name }}
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="modal-footer border-top">
          <button type="button" class="btn mt-3 px-4" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
@endif
{{-- Activity Log Modal End --}}
@endsection

@section('vendor-scripts')
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.tables.ajax-table-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')
@endsection
