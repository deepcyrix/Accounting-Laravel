<div class="card-body">
  <h4 class="subheader d-none d-md-block">Settings</h4>
  <div class="list-group list-group-transparent">
    <a href="{{ route('portal.organization.index') }}" class="list-group-item list-group-item-action d-flex align-items-center {{ activeMenu('portal.organization.index') }}">
      <div class="row">
        <div class="col-auto">
            <div class="sw-9 sh-10 d-inline-block d-flex justify-content-center align-items-center">
                <i class="ti ti-file-invoice icon text-primary"></i>
            </div>
        </div>
        <div class="col">
          <div class="d-flex flex-column ps-0 pt-0 pb-0 h-100 justify-content-center d-none d-md-block">
              <div class="d-flex flex-column">
              <div class="text-alternate">Invoice Settings</div>
              <div class="text-small text-muted">Setup billing invoice information</div>
              </div>
          </div>
        </div>
      </div>
    </a>
    <a href="{{ route('portal.organization.document-settings.index') }}" class="list-group-item list-group-item-action d-flex align-items-center {{ activeMenu('portal.organization.document-settings.index') }}">
      <div class="row">
        <div class="col-auto">
            <div class="sw-9 sh-10 d-inline-block d-flex justify-content-center align-items-center">
                <i class="ti ti-file icon text-primary"></i>
            </div>
        </div>
        <div class="col">
          <div class="d-flex flex-column ps-0 pt-0 pb-0 h-100 justify-content-center d-none d-md-block">
              <div class="d-flex flex-column">
              <div class="text-alternate">Document Settings</div>
              <div class="text-small text-muted">Setup document-related settings</div>
              </div>
          </div>
        </div>
      </div>
    </a>
    @can('list organizations')
    <a href="{{ route('portal.organization.logs') }}" class="list-group-item list-group-item-action d-flex align-items-center {{ activeMenu('portal.organization.logs') }}">
      <div class="row">
        <div class="col-auto">
          <div class="sw-9 sh-10 d-inline-block d-flex">
            <i class="ti ti-activity icon text-primary"></i>
          </div>
        </div>
        <div class="col">
          <div class="d-flex flex-column ps-0 pt-0 pb-0 h-100 justify-content-center d-none d-md-block">
            <div class="d-flex flex-column">
              <div class="text-alternate">Activity Log</div>
              <div class="text-small text-muted">View all activities and audit trail</div>
            </div>
          </div>
        </div>
      </div>
    </a>
    @endcan
    @can('list users')
    <a href="{{ route('portal.organization.users') }}" class="list-group-item list-group-item-action d-flex align-items-center {{ activeMenu('portal.organization.users') }}">
      <div class="row">
        <div class="col-auto">
          <div class="sw-9 sh-10 d-inline-block d-flex">
            <i class="ti ti-users icon text-primary"></i>
          </div>
        </div>
        <div class="col">
          <div class="d-flex flex-column ps-0 pt-0 pb-0 h-100 justify-content-center d-none d-md-block">
            <div class="d-flex flex-column">
              <div class="text-alternate">Users</div>
              <div class="text-small text-muted">Manage all organization's user</div>
            </div>
          </div>
        </div>
      </div>
    </a>
    @endcan
  </div>
</div>
