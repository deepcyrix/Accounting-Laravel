@extends('_layouts.portal')

@section('title', 'Organization Roles Management')

@section('vendor-styles')
@endsection

@section('page-styles')
@endsection

@section('header-actions')
  {{-- <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.forms.search')
      <div class="dropdown">
        <button id="create-dropdown" class="btn btn-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
          <i class="ti ti-user-plus icon"></i>Invite User
        </button>
        <div class="dropdown-menu dropdown-menu-end">
          <a class="dropdown-item" id="avail-record" href="#availableUser" role="button"
            data-bs-toggle="modal">
            <i class="ti ti-user-up me-2"></i>Add to Organization
          </a>
        </div>
      </div>
    </div>
  </div> --}}
@endsection

@section('content')
<div class="container-fluid">
  <!-- Organization Based -->
  {{-- <div class="row row-cards">
    @foreach ($organizations as $organization)
      <div class="col-md-6 col-lg-3">
        <div class="card">
          <div class="card-body p-4 text-center">
            @if($organization->icon_logo)
              <img class="avatar-xl mb-3 rounded" height="113" width="auto"
              src="{{ getSftpStaticFile($organization->icon_logo) }}" 
              alt="{{ "{$organization->name}-Logo" }}"/>
            @else
              <span class="avatar avatar-xl mb-3 rounded"
              id="attachment-span-tag">{{ ucfirst($organization->name[0]) }}</span>
            @endif
            <h3 class="m-0 mb-1"> {{ $organization->name }} </h3>
            <div class="text-secondary"> {{ $organization->industry?->name ?? '' }} </div>
            <div class="mt-3">
              <span class="badge bg-purple-lt">{{ $organization->users->count() }} Users</span>
            </div>
          </div>
          <div class="d-flex">
            <a href="{{ route('core.organization-roles.show', encrypt($organization->code)) }}" class="card-btn">
              <i class="ti ti-edit me-2"></i>
              Manage User Roles
            </a>
          </div>
        </div>
      </div>
    @endforeach
  </div>
  <div class="d-flex mt-4">
    <div class="ms-auto">
      {!! $organizations->links() !!}
    </div>
  </div> --}}

  <!-- User Based --> 
  <div class="row row-cards">
    @foreach ($users as $user)
      <div class="col-md-6 col-lg-3">
        <div class="card">
          <div class="card-body p-4 text-center">
            @if($user->avatar)
              <img class="avatar-xl mb-3 rounded" height="113" width="auto"
              src="{{ getSftpStaticFile($user->avatar) }}" 
              alt="{{ "{$user->full_name}-image" }}"/>
            @else
              <span class="avatar avatar-xl mb-3 rounded"
              id="attachment-span-tag">{{ ucfirst($user->initialName()) }}</span>
            @endif
            <h3 class="m-0 mb-1"> {{ $user->full_name }} </h3>
            <div class="text-secondary"> {{ $user->email ?? '' }} </div>
            <div class="mt-3">
              @if ($user->type == 'deepend')
                <span class="badge bg-primary-lt">
                  Deep
                </span>
              @else
                <span class="badge bg-purple-lt">
                  Client
                </span>
              @endif
              
            </div>
          </div>
          <div class="d-flex">
            {{-- <a href="#" class="card-btn">
              <i class="ti ti-mail me-2"></i>
              Email
            </a> --}}
            <a href="{{ route('core.organization-roles.show', encrypt($user->id)) }}" class="card-btn">
              <i class="ti ti-edit me-2"></i>
              Manage User Roles
            </a>
          </div>
        </div>
      </div>
    @endforeach
  </div>
  <div class="d-flex mt-4">
    <div class="ms-auto">
      {!! $organizations->links() !!}
    </div>
  </div>
  {{-- <div id="tag_container">
    @include('core.org-roles.table')
  </div> --}}
</div>
@endsection

@section('modals')
@endsection

@section('offcanvas')
@endsection

@section('vendor-scripts')
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
{{-- @include('_partials.tables.ajax-table-js') --}}
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')


<script type="text/javascript">
  $('#entity-delete').on('show.bs.modal', function(e) {
    var link = $(e.relatedTarget),
      url = link.data('url'),
      modal = $(this);
    $('#entity-delete-form').attr('action', url);
  });
</script>
@endsection
