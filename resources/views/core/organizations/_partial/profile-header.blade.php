<header class="navbar navbar-expand-md navbar-light d-print-none">
  <div class="container-fluid">
    <div class="d-flex justify-content-start">
      <h1 class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3" data-cy="organization-title">
        @if($organization->logo)
          <img src="{{ getSftpStaticFile($organization->logo) }}" height="35" alt="{{ ucfirst($organization->name) }}" class="me-2">
          {{ $organization->name }} </a>
        @else
          {{ $organization->name }}
          {{-- <span class="avatar avatar-xs rounded-circle">{{ initials($organization->name) }}</span> --}}
        @endif
      </h1>
      <div class="d-flex align-items-center">
        <div class="me-3" data-bs-toggle="tooltip" data-bs-placement="top" title="Total Users">
          <i class="ti ti-users fw-bold me-1"></i> {{ $organization->users()->count() }}
        </div>
      </div>
    </div>
    <div class="navbar-nav order-md-last">
      <div class="d-flex align-items-center">

        {{-- =============== !!! Organization Types !!! ===============--}}
        @php
          $typeClasses = [
            'local' => ['blue-lt', 'ti ti-world-download', 'Local'],
            'foreign' => ['primary-lt', 'ti ti-world-upload', 'Foreign'],
          ];
        @endphp

        <div class="badge bg-{{ $typeClasses[$organization->type][0] ?? 'cyan-lt' }} d-inline-flex align-items-center me-2">
          <i class="{{ $typeClasses[$organization->type][1] ?? 'ti ti-home-heart' }} icon me-2"></i>
          <span>{{ $typeClasses[$organization->type][2] ?? 'Deep' }}</span>
        </div>
        {{-- =============== !!! END Organization Types !!! ===============--}}

        {{-- =============== !!! Organization Status !!! ===============--}}
        @php
          $statusClasses = [
            'local' => ['azure', 'ti ti-heart-handshake', 'Onboarding'],
            'active' => ['green', 'ti ti-circle-check', 'Active'],
            'inactive' => ['muted', 'ti ti-zzz', 'Inactive'],
            'deactivated' => ['red', 'ti ti-circle-off', 'Deactivated'],
          ];
        @endphp

        <div class="badge bg-{{ $statusClasses[$organization->status][0] ?? 'orange' }} d-inline-flex align-items-center">
          <i class="{{ $statusClasses[$organization->status][1] ?? 'ti ti-archive' }} icon me-2"></i>
          <span>{{ $statusClasses[$organization->status][2] ?? 'Archived' }}</span>
        </div>
        {{-- =============== !!! END Organization Status !!! ===============--}}

        {{-- <div class="dropdown ms-2">
          <a href="#" class="btn-action dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="ti ti-dots-vertical icon"></i>
          </a>
          <div class="dropdown-menu dropdown-menu-end">
            <a class="dropdown-item text-green" data-bs-toggle="modal" data-bs-target="#editOrg"><i class="ti ti-pencil me-2"></i>Edit</a>
            <a class="dropdown-item text-danger" href="#"><i class="ti ti-trash me-2"></i>Delete</a>
          </div>
        </div> --}}
      </div>
    </div>
  </div>
</header>

@livewire('core.organization.profile-tabs', ['organization' => $organization])