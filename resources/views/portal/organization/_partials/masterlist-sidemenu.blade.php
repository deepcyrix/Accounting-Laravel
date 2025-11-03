<div class="card-body">
  <h4 class="subheader d-none d-md-block">Settings</h4>
  <div class="list-group list-group-transparent">

    {{-- @can('list customers') --}}
      @include('_partials.sidemenu-item', [
        'route' => 'portal.customers.index',
        'label' => 'Customers',
        'description' => 'List of all the organizations customer',
        'icon' => 'users'
      ])
    {{-- @endcan --}}

    {{-- @can('list projects') --}}
      @include('_partials.sidemenu-item', [
        'route' => 'portal.projects.index',
        'label' => 'Projects',
        'description' => 'List of all the organizations project',
        'icon' => 'briefcase'
      ])
    {{-- @endcan --}}

    {{-- @can('list product-items') --}}
      @include('_partials.sidemenu-item', [
        'route' => 'portal.product-items.index',
        'label' => 'Product Items',
        'description' => 'List of all the product items',
        'icon' => 'package'
      ])
    {{-- @endcan --}}

    {{-- @can('list service-items') --}}
      @include('_partials.sidemenu-item', [
        'route' => 'portal.service-items.index',
        'label' => 'Service Items',
        'description' => 'List of all the service items',
        'icon' => 'heart-handshake'
      ])
    {{-- @endcan --}}

    {{-- @can('list vendors') --}}
      @include('_partials.sidemenu-item', [
        'route' => 'portal.vendors.index',
        'label' => 'Vendors',
        'description' => 'List of all the vendors',
        'icon' => 'building-store'
      ])
    {{-- @endcan --}}

    @include('_partials.sidemenu-item', [
      'route' => 'portal.categories.index',
      'label' => 'Categories',
      'description' => 'List of all the organization category setting',
      'icon' => 'tag'
    ])

    @include('_partials.sidemenu-item', [
      'route' => 'portal.chart-accounts.index',
      'label' => 'Chart Of Accounts',
      'description' => 'List of all the organization COA setting',
      'icon' => 'notebook'
    ])

    {{-- @can('list approvers') --}}
      @include('_partials.sidemenu-item', [
        'route' => 'portal.approvers.index',
        'label' => 'Approvers',
        'description' => 'List of all the document approvers',
        'icon' => 'rubber-stamp'
      ])
    {{-- @endcan --}}
  </div>
</div>
