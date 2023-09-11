@extends('_layouts.deep')

@section('title', 'Users')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
@endsection

@section('page-styles')
  @include('_partials.tables.styles.header-dark')
@endsection

@section('header-actions')

@endsection

@section('content')
<div class="container-fluid">
  @include('_partials.user-header-menu')
  <div class="card mb-3">
    <div class="card-body">
      <h4 class="card-title">Organizations</h4>
      <div class="card-text">
        <div class="row row-cards row-deck">
          @forelse($user->organizations as $organization)
            <div class="col-lg-4">
              <a @class(['card', 'border-success' => $organization->id === $user->active_organization_id]) href="{{ route('deep.organizations.show', vaultin($organization->code)) }}">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center">
                    <h4 class="card-title">
                      {{ $organization->name }}
                    </h4>
                    <h5 class="">Status: {{ $organization->status }} </h5>
                  </div>
                  <div class="d-flex justify-content-between">
                    <div>
                      @if($organization->icon_logo)
                        <span class="avatar avatar" style="background-image: url({{ getLocalFile($organization->logo) }})">
                        </span>
                      @else
                        <span class="avatar avatar" style="background-image: url({{ asset('/doi/assets/branding/fw-logo-icon.png') }})">
                        </span>
                      @endif
                    </div>
                    <div>{{ $organization->code }}</div>
                  </div>
                </div>
              </a>
            </div>
          @empty
          <p class="card-text">
            No organizations found
          </p>
          @endforelse
        </div>
      </div>
    </div>
  </div>
  <div class="card">
    <div class="card-body">
      <div class="card-title">Platforms</div>
      <div class="card-text">
        <div class="row row-cards">
          @forelse($user->platforms as $platform)
          <div class="dip-link col-lg-4 col-md-6 mb-3 d-flex align-items-stretch">
          <div class="card dip-item w-100">
            <div class="card-header align-items-start border-0">
              <div>
                <div class="card-title">
                  <a href="{{ $platform->url }}" target="_blank">{{ $platform->name ?? '-' }} ({{ $platform->alias ?? '-' }})
                  </a>
                </div>
              </div>
            </div>
            <div class="card-body d-flex flex-column pt-0">
              <div class="row g-2 align-items-center">
                <div class="col-auto">
                  @if($platform->uuid && $platform->logo)
                    <span class="avatar avatar" style="background-image: url({{ getLocalFile($platform->logo) }})">
                    </span>
                  @else
                    <span class="avatar avatar" style="background-image: url({{ asset('/doi/assets/branding/fw-logo-icon.png') }})">
                    </span>
                  @endif
                </div>
                <div class="col">
                  {{-- <h4 class="card-title m-0">
                    <a href="{{ $platform->url }}" target="_blank">{{ $platform->code ?? '-' }}</a>
                  </h4> --}}
                  <div class="text-muted">
                    {{ $platform->description ?? '-' }}
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        @empty
        <p class="card-text">
          No platforms found
        </p>
        @endforelse
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('modals')
<div class="modal fade scroll-out align-top" id="inviteUsers" tabindex="-1" role="dialog" aria-labelledby="overlayInviteUsersLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable short">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="overlayInviteUsersLabel"><i class="ti ti-user-plus icon"></i> Update user</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form class="needs-validation" id="offcanvas-form" novalidate action="{{ route('deep.users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
      <div class="modal-body">
        <div class="scroll-track-visible">
            <div class="row">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label required">First Name</label>
                  <input type="text" class="form-control" name="first_name" placeholder="First Name" required value="{{ $user->first_name }}">
                  <div class="valid-feedback">
                    Looks good!
                  </div>
                  <div class="invalid-feedback">
                    Please enter first name
                  </div>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label required">Last Name</label>
                  <input type="text" class="form-control" name="last_name" placeholder="Last Name" required value="{{ $user->last_name }}">
                  <div class="valid-feedback">
                    Looks good!
                  </div>
                  <div class="invalid-feedback">
                    Please enter last name
                  </div>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label required">Email</label>
                  <input type="email" class="form-control" name="email" placeholder="Email" required value="{{ $user->email }}">
                  <div class="valid-feedback">
                    Looks good!
                  </div>
                  <div class="invalid-feedback">
                    Please enter valid email
                  </div>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Position</label>
                  <input type="text" class="form-control" name="position" placeholder="Position" value="{{ $user->position ?? '' }}">
                  <div class="valid-feedback">
                    Looks good!
                  </div>
                  <div class="invalid-feedback">
                    Please enter position
                  </div>
                </div>
              </div>
              <div class="col-6 mt-1 mb-3">
                <label class="form-label required">Organizations <i>(can select multiple)</i></label>
                <select id="org-select" class="orgselect" name="organizations[]" multiple required>
                  @foreach($organizations as $organization)
                    <option value="{{ $organization->id }}" @selected($user->organizations->contains('name', $organization->name))>{{ $organization->name }}</option>
                  @endforeach
                </select>
                <div class="valid-feedback">
                  Looks good!
                </div>
                <div class="invalid-feedback">
                  Please select organizations
                </div>
               <small class="form-hint mt-1">If you cannot find the Organization, kindly <a href="">Add New</a> entry</small>
              </div>
              <div class="col-6 mb-3">
                <label class="form-label required">Roles <i>(can select multiple)</i></label>
                <select id="role-select" class="roleselect" name="roles[]" multiple required>
                  @foreach($roles as $role)
                    <option value="{{ $role->id }}" @selected($user->hasRole($role->name))>{{ $role->name }}</option>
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
        <button type="submit" class="btn btn-primary" id="form-submit-btn">Edit</button>
      </div>
      </form>
    </div>
  </div>
</div>


<div class="modal modal-blur fade" id="entity-delete" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-danger"></div>
      <div class="modal-body text-center py-4">
        <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
        <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
        <h3>Are you sure?</h3>
        <div class="text-muted">Do you really want to remove this user?</div>
      </div>
      <div class="modal-footer">
        <div class="w-100">
          <div class="row">
            <div class="col">
              <a href="#" class="btn w-100" data-bs-dismiss="modal">
                Cancel
              </a>
            </div>
            <div class="col">
              <form id="entity-delete-form" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger w-100">
                  Delete
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('offcanvas')
@endsection

@section('vendor-scripts')
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.tables.ajax-table-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')

<script type="text/javascript">
  $(".orgselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Organizations..",
    dropdownParent: $('#inviteUsers')
  });
  $(".roleselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Roles..",
    dropdownParent: $('#inviteUsers')
  });
</script>
<script>
  $(document).on('click', '.update-record', function () {
    var user_id = $(this).data('id');
    var offcanvas = $('#offcanvas-form');
  });
</script>

<script type="text/javascript">
  $('#entity-delete').on('show.bs.modal', function(e) {
    var link = $(e.relatedTarget),
      url = link.data('url'),
      modal = $(this);
    $('#entity-delete-form').attr('action', url);
  });
</script>
@endsection
