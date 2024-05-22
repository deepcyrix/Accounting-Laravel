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
          <img src="{{ getSftpStaticFile($organization->icon_logo) }}" height="35" alt="company-name" class="me-2">
          {{ $organization->name }} </a>
        </h1>
        <div class="d-flex align-items-center">
         {{--  <button type="button" class="btn btn-primary" data-bs-toggle="tooltip" data-bs-placement="top" title="Tooltip on top">
              Tooltip on top
            </button> --}}
          {{-- Industry Type --}}
          <div class="me-3" data-bs-toggle="tooltip" data-bs-placement="top" title="Industry Type">
            <i class="ti ti-building-factory fw-bold me-1"></i> Consulting Services
          </div>
          {{-- Total Number of Users --}}
          <div class="me-3" data-bs-toggle="tooltip" data-bs-placement="top" title="Total Users">
            <i class="ti ti-users fw-bold me-1"></i> {{ $organization->users()->count() }}
          </div>
        </div>
      </div>
      <div class="navbar-nav order-md-last">
        <div class="d-flex align-items-center">

          {{-- =============== !!! Organization Types !!! ===============--}}
          @if($organization->type == 'local')
          <div class="badge bg-blue-lt d-inline-flex align-items-center me-2">
            <i class="ti ti-world-download icon me-2"></i>
            <span>Local</span>
          </div>
          @elseif($organization->type == 'foreign')
          <div class="badge bg-primary-lt d-inline-flex align-items-center me-2">
            <i class="ti ti-world-upload icon me-2"></i>
            <span>Foreign</span>
          </div>
          @else
          <div class="badge bg-cyan-lt d-inline-flex align-items-center me-2">
            <i class="ti ti-home-heart icon me-2"></i>
            <span>Deep</span>
          </div>
          @endif
          {{-- =============== !!! END Organization Types !!! ===============--}}


          {{-- =============== !!! Organization Status !!! ===============--}}
          @if($organization->status == 'local')
          <div class="badge bg-azure d-inline-flex align-items-center">
            <i class="ti ti-heart-handshake icon me-2"></i>
            <span>Onboarding</span>
          </div>
          @elseif($organization->status == 'active')
          <div class="badge bg-green d-inline-flex align-items-center">
            <i class="ti ti-circle-check icon me-2"></i>
            <span>Active</span>
          </div>
          @elseif($organization->status == 'inactive')
          <div class="badge bg-muted d-inline-flex align-items-center">
            <i class="ti ti-zzz icon me-2"></i>
            <span>Inactive</span>
          </div>
          @elseif($organization->status == 'deactivated')
          <div class="badge bg-red d-inline-flex align-items-center">
            <i class="ti ti-circle-off icon me-2"></i>
            <span>Deactivated</span>
          </div>
          @else
          <div class="badge bg-orange d-inline-flex align-items-center">
            <i class="ti ti-archive icon me-2"></i>
            <span>Archived</span>
          </div>
          @endif

          {{-- =============== !!! END Organization Status !!! ===============--}}

          <div class="dropdown ms-2">
            <a href="#" class="btn-action dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="ti ti-dots-vertical icon"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-end">
              <a class="dropdown-item text-green" data-bs-toggle="modal" data-bs-target="#editOrg"><i class="ti ti-pencil me-2"></i>Edit</a>
              <a class="dropdown-item text-danger" href="#"><i class="ti ti-trash me-2"></i>Delete</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>
  <div class="navbar-expand-md">
    <div class="collapse navbar-collapse" id="navbar-menu">
      <div class="navbar navbar-light">
        <div class="container-fluid">
          <ul class="navbar-nav">
            {{-- <li class="nav-item {{ activeMenu('deep.organizations.show', $cipher) }}">
              <a class="nav-link" href="" >
                <span class="nav-link-title px-2">
                  Profile
                </span>
              </a>
            </li> --}}
            <li class="nav-item{{--  {{ (strpos(Route::currentRouteName(), 'deep.org-suborgs') == 0) ? 'active' : '' }} --}}">
              <a class="nav-link" href="{{ route('deep.organizations.sub-orgs', $cipher) }}">
                <span class="nav-link-title px-2">
                  Sub Organizations
                </span>
              </a>
            </li>
            <li class="nav-item {{-- {{ (strpos(Route::currentRouteName(), 'deep.org-subscribed-apps') == 0) ? 'active' : '' }} --}}">
              <a class="nav-link" href="">
                <span class="nav-link-title px-2">
                  Subscribed Apps
                </span>
              </a>
            </li>
            <li class="nav-item {{ activeMenu('deep.org-users.index') }}">
              <a class="nav-link" href="{{ route('deep.org-users.index', $cipher) }}">
                <span class="nav-link-title px-2">
                  Users
                </span>
              </a>
            </li>
            <li class="nav-item {{ activeMenu('deep.org-roles.index') }}">
              <a class="nav-link" href="{{ route('deep.org-roles.index', $cipher) }}">
                <span class="nav-link-title px-2">
                  Roles
                </span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{-- {{ route('deep.') }} --}}" >
                <span class="nav-link-title px-2">
                  Settings
                </span>
              </a>
            </li>
          </ul>
          <div class="my-2 my-md-0 flex-grow-1 flex-md-grow-0 order-first order-md-last">
            <form id="search-model">
              <span class="input-icon">
                <input id="indexSearch" type="text" class="form-control" placeholder="Search…" name="search" value="{{ $search ?? '' }}">
                <span class="input-icon-addon me-3">
                  <!-- Download SVG icon from http://tabler-icons.io/i/search -->
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="10" cy="10" r="7" /><line x1="21" y1="21" x2="15" y2="15" /></svg>
                </span>
              </span>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


@section('modals')

  <!-- =========================== Add Organization modal ========================= -->
  <div class="modal fade scroll-out align-top" id="editOrg" tabindex="-1" role="dialog" aria-labelledby="overlayEditOrgLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable short">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="overlayEditOrgLabel">Add Organization</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="scroll-track-visible">
            <form>
              <div class="row">
                <div class="col-md-12 mb-3">
                  <label class="form-label required">Organization Name</label>
                  <input type="text" class="form-control" name="user-name" placeholder="Organization Name">
                </div>
                <div class="col-md-3 mb-3">
                  <label class="form-label required">Organization Type</label>
                    <div {{-- class="pt-2" --}}>
                      <label class="form-check form-check-inline">
                        <input id="type-local" class="form-check-input" type="radio" name="org-type" value="local">
                        <span class="form-check-label">Local</span>
                      </label>
                      <label class="form-check form-check-inline">
                        <input id="type-foreign" class="form-check-input" type="radio" name="org-type" value="local">
                        <span class="form-check-label">Foreign</span>
                      </label>
                      <label class="form-check form-check-inline">
                        <input id="type-deep" class="form-check-input" type="radio" name="org-type" value="local">
                        <span class="form-check-label">Deep</span>
                      </label>
                    </div>
                </div>
                <div class="col-md-5 mb-3">
                  <label class="form-label">Industry Type</label>
                  <select class="basic tblr-input-round" id="industry-type">
                    <option></option>
                    <option value="01">Agriculture; plantations;other rural sectors</option>
                    <option value="02">Basic Metal Production</option>
                    <option value="03">Chemical industries</option>
                    <option value="04">Commerce</option>
                  </select>
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label">Organization Status</label>
                  <select class="basic tblr-input-round" id="org-status">
                    <option></option>
                    <option value="01">Onboarding</option>
                    <option value="02">Active</option>
                    <option value="03">Inactive</option>
                    <option value="04">Archived</option>
                  </select>
                </div>
                <div class="col-md-12 mb-3">
                  <label class="form-label required">Platform Subscriptions</label>
                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <div class="form-selectgroup form-selectgroup-boxes d-flex flex-column">
                        <label class="form-selectgroup-item flex-fill">
                          <input type="checkbox" name="platform-subs" value="filewell" class="form-selectgroup-input">
                          <div class="form-selectgroup-label d-flex align-items-center p-3">
                            <div class="me-3">
                              <span class="form-selectgroup-check"></span>
                            </div>
                            <div>
                              <span><img src="{{ asset('doi/assets/branding/maxima.ico') }}" height="40px" class="me-3  "></span>
                              <span class="text-primary">Filewell</span>
                            </div>
                          </div>
                        </label>
                      </div>
                    </div>
                    <div class="col-md-6 mb-3">
                      <div class="form-selectgroup form-selectgroup-boxes d-flex flex-column">
                        <label class="form-selectgroup-item flex-fill">
                          <input type="checkbox" name="platform-subs" value="filewell" class="form-selectgroup-input">
                          <div class="form-selectgroup-label d-flex align-items-center p-3">
                            <div class="me-3">
                              <span class="form-selectgroup-check"></span>
                            </div>
                            <div>
                              <span><img src="{{ asset('doi/assets/branding/maxima.ico') }}" height="40px" class="me-3  "></span>
                              <span class="text-primary">Prime91</span>
                            </div>
                          </div>
                        </label>
                      </div>
                    </div>
                    <div class="col-md-6 mb-3">
                      <div class="form-selectgroup form-selectgroup-boxes d-flex flex-column">
                        <label class="form-selectgroup-item flex-fill">
                          <input type="checkbox" name="platform-subs" value="filewell" class="form-selectgroup-input">
                          <div class="form-selectgroup-label d-flex align-items-center p-3">
                            <div class="me-3">
                              <span class="form-selectgroup-check"></span>
                            </div>
                            <div>
                              <span><img src="{{ asset('doi/assets/branding/maxima.ico') }}" height="40px" class="me-3  "></span>
                              <span class="text-primary">{{ env('APP_NAME') }}</span>
                            </div>
                          </div>
                        </label>
                      </div>
                    </div>
                    <div class="col-md-6 mb-3">
                      <div class="form-selectgroup form-selectgroup-boxes d-flex flex-column">
                        <label class="form-selectgroup-item flex-fill">
                          <input type="checkbox" name="platform-subs" value="filewell" class="form-selectgroup-input">
                          <div class="form-selectgroup-label d-flex align-items-center p-3">
                            <div class="me-3">
                              <span class="form-selectgroup-check"></span>
                            </div>
                            <div>
                              <span><img src="{{ asset('doi/assets/branding/maxima.ico') }}" height="40px" class="me-3  "></span>
                              <span class="text-primary">Velocity</span>
                            </div>
                          </div>
                        </label>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary">Invite User</button>
          </form>
        </div>
      </div>
    </div>
  </div>

@endsection
