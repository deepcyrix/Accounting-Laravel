<a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-label="Open user menu">
  @if(auser()->organization->icon_logo)
    <img class="avatar avatar-xs rounded-circle"
    src="{{ getSftpStaticFile(auser()->organization->icon_logo) }}" />
  @else
    <span class="avatar avatar-xs rounded-circle"
    id="attachment-span-tag">{{ ucfirst(auser()->organization->name[0]) }}</span>
  @endif
  <div class="d-none d-xl-block ps-2">
    <div>
      @if(auser()->active_organization_id)
        @foreach(auser()->organizations as $userOrg)
          @if($userOrg->id == auser()->active_organization_id)
            <strong>{{ $userOrg->name }}</strong>
          @endif
        @endforeach
      @endif
    </div>
  </div>
  <span class="ms-1 me-3"><i class="ti ti-chevron-down"></i></span>
</a>

<div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
  @can('view organizations')
    <a href="{{ route('portal.organization.index') }}" class="dropdown-item {{ activeMenu('account.profile') }}"><i class="ti ti-settings me-1"></i>Manage Organization</a>
  @endcan
  @canany(['list customers', 'list projects', 'list product-items', 'list service-items', 'list vendors', 'list approvers'])
    <a href="{{ route('portal.customers.index') }}" class="dropdown-item {{ activeMenu('portal.customers.index') }}"><i class="ti ti-list-details me-1"></i>Manage Masterlist</a>
  @endcanany
  @if(auser()->organizations()->count() > 1)
    <div class="dropdown-divider mt-0"></div>
    <label class="subheader px-3 py-2">Switch Organization</label>
    @if(auser()->active_organization_id)
      @foreach(auser()->organizations->sortBy('name')->take(5) as $userOrg)
        @if($userOrg->id != auser()->active_organization_id)
          <span data-bs-toggle="tooltip" data-bs-placement="left" title="" data-bs-original-title="Set As Active">
            <a href="{{ route('portal.organization.activate', encrypt($userOrg->code)) }}" class="dropdown-item">
              <i class="ti ti-building-skyscraper me-1"></i>
              <strong>{{ $userOrg->name }}</strong>
            </a>
          </span>
        @endif
      @endforeach
    @endif
  @endif
  <div class="card-footer d-flex justify-content-center">
    <a href="{{ route('portal.organization.manage-organizations') }}">
      View All Organizations
    </a>
  </div>
</div>
