<div class="card-body">
  @canany([
    'view organizations',
    'list chart-of-accounts',
  ])
  <h4 class="subheader d-none d-md-block">Settings</h4>
  <div class="list-group list-group-transparent">

    @can('view organizations')
      @include('_partials.sidemenu-item', [
        'route' => 'portal.organization.index',
        'label' => 'Invoice Settings',
        'description' => 'Setup billing invoice information',
        'icon' => 'file-invoice'
      ])
    @endcan
    @can('view organizations')
      @include('_partials.sidemenu-item', [
        'route' => 'portal.organization.bank-settings.index',
        'label' => 'Currency Settings',
        'description' => 'Currency Settings',
        'icon' => 'coin'
      ])
    @endcan
    @can('view organizations')
      @include('_partials.sidemenu-item', [
        'route' => 'portal.organization.payment-terms.index',
        'label' => 'Payment Terms',
        'description' => 'Payment Terms',
        'icon' => 'calendar'
      ])
    @endcan
    @can('view organizations')
      @include('_partials.sidemenu-item', [
        'route' => 'portal.organization.disbursement-settings.index',
        'label' => 'Disbursement Settings',
        'description' => 'Disbursement Settings',
        'icon' => 'cash-register'
      ])
    @endcan
    @can('view organizations')
      @include('_partials.sidemenu-item', [
        'route' => 'portal.organization.assignee-settings.index',
        'label' => 'Review & Approval Settings',
        'description' => 'Setup reviewer and approver for documents',
        'icon' => 'rubber-stamp'
      ])
    @endcan

    @can('view organizations')
      @include('_partials.sidemenu-item', [
        'route' => 'portal.organization.document-settings.index',
        'label' => 'Manual Approval Setting',
        'description' => 'Manage manual approval and signature rules for printed documents',
        'icon' => 'signature'
      ])
    @endcan

    @can('view organizations')
      @include('_partials.sidemenu-item', [
        'route' => 'portal.organization.journal-entry-settings.index',
        'label' => 'Journal Entry Settings',
        'description' => 'Set Preselected Debit/Credit Accounts for Journal Entries',
        'icon' => 'file-invoice'
      ])
    @endcan

    @can('list chart-of-accounts')
      @include('_partials.sidemenu-item', [
        'route' => 'portal.organization.chart-accounts.index',
        'label' => 'Chart Account Configurations',
        'description' => 'Setup the leveling depth of Chart of Accounts',
        'icon' => 'hierarchy-3'
      ])
    @endcan
  </div>

  @endcanany

    {{-- @include('_partials.sidemenu-item', [
      'route' => 'portal.organization.data-management.index',
      'label' => 'Media Assets Management',
      'description' => 'View uploaded media assets',
      'icon' => 'photo'
    ]) --}}

    {{-- @include('_partials.sidemenu-item', [
      'route' => 'portal.organization.data-management.index',
      'label' => 'Export Data',
      'description' => 'View data-related options',
      'icon' => 'database'
    ]) --}}

  <hr>
  <h4 class="subheader d-none d-md-block mt-4">Document Settings</h4>
  <div class="list-group list-group-transparent">
    @can('view organizations')
      @include('_partials.sidemenu-item', [
        'route' => 'portal.organization.pdf-document-settings.index',
        'label' => 'PDF Settings',
        'description' => 'Setup PDF document settings',
        'icon' => 'file-type-pdf'
      ])
    @endcan
  </div>
  <hr>
  @canany([
    'list organizations',
  ])
  <h4 class="subheader d-none d-md-block mt-4">Logs</h4>
  <div class="list-group list-group-transparent">
    @can('list organizations')
    @include('_partials.sidemenu-item', [
      'route' => 'portal.organization.activity-logs',
      'label' => 'Activity Log',
      'description' => 'View all activities and audit trail',
      'icon' => 'activity'
    ])
    @endcan
    @can('list organizations')
    @include('_partials.sidemenu-item', [
      'route' => 'portal.organization.approved-entries',
      'label' => 'Approved Entries',
      'description' => 'List of all approved entries',
      'icon' => 'circle-dashed-check'
    ])
    @endcan
    @can('list organizations')
    @include('_partials.sidemenu-item', [
      'route' => 'portal.organization.reviewed-entries',
      'label' => 'Reviewed Entries',
      'description' => 'List of all reviewed entries',
      'icon' => 'eye-check'
    ])
    @endcan
  </div>
  @endcanany
  <hr>
  @canany([
    'list users',
    'list roles'
  ])
  <h4 class="subheader d-none d-md-block mt-4">User Management</h4>
  <div class="list-group list-group-transparent">
    @can('list users')
    @include('_partials.sidemenu-item', [
      'route' => 'portal.organization.users',
      'label' => 'Users',
      'description' => 'Manage all organization users',
      'icon' => 'users'
    ])
    @endcan
    @can('list roles')
    @include('_partials.sidemenu-item', [
      'route' => 'portal.organization.roles.index',
      'label' => 'Roles',
      'description' => 'Manage all organization roles',
      'icon' => 'user-square'
    ])
    @endcan
  </div>
  @endcanany
</div>
