@section('page-styles')
  <link rel="stylesheet" href="{{ asset('doi/css/styles/interface/contents/avatar.css')}}">
  <link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
  <link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
  <style>
    .card {
      border: transparent;
    }
  </style>
  @include('_partials.tables.styles.header-dark')
@endsection

<div class="mb-3">
  <header class="navbar navbar-expand-md navbar-light d-print-none">
    <div class="container-fluid">
      <div class="d-flex justify-content-start">
        <h1 class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
          {{ $user->full_name }} </a>
        </h1>
        <div class="d-flex align-items-center">
          <div class="me-3" data-bs-toggle="tooltip" data-bs-placement="top" title="Position">
            <i class="ti ti-building-factory fw-bold me-1"></i> {{ $user->position ?? 'Not set...' }}
          </div>
        </div>
      </div>
      <div class="navbar-nav order-md-last">
        <div class="d-flex align-items-center">
          @forelse ($user->getRoleNames() as $role)
            <div class="badge bg-primary d-inline-flex align-items-center me-2">
              <i class="ti ti-user-check icon me-2"></i>
              <span>{{ $role }}</span>
            </div>
          @empty
            <div class="badge bg-warning d-inline-flex align-items-center me-2">
              <i class="ti ti-user-exclamation icon me-2"></i><i class=""></i>
              <span>No role</span>
            </div>
          @endforelse
          @if ($user->isOnline() == 'online')
            <div class="badge bg-warning d-inline-flex align-items-center">
              <i class="ti ti-circle-check icon me-2"></i>
              <span>Online</span>
            </div>
          @else
            <div class="badge bg-muted d-inline-flex align-items-center">
              <i class="ti ti-zzz icon me-2"></i>
              <span>Offline</span>
            </div>
          @endif
          <div class="dropdown ms-2">
            <a href="#" class="btn-action dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="ti ti-dots-vertical icon"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-end">
              <a class="dropdown-item text-green" data-id="{{ $user->id }}" data-bs-toggle="modal" href="#inviteUsers" role="button" aria-controls="offcanvasEnd"><i class="ti ti-pencil me-2"></i>Edit</a>
              <a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('deep.users.destroy', $user->id) }}"><i class="ti ti-trash me-2"></i>Delete</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>
</div>
