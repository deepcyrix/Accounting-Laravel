<div class="card-body">
  <h4 class="subheader d-none d-md-block">Settings</h4>
  <div class="list-group list-group-transparent">

    {{-- @can('list customers') --}}
      @include('_partials.sidemenu-item', [
        'route' => 'portal.master-lists.customers',
        'label' => 'Customers',
        'description' => 'List of all the organizations customer',
        'icon' => 'users'
      ])
    {{-- @endcan --}}

    {{-- @can('list projects') --}}
      @include('_partials.sidemenu-item', [
        'route' => 'portal.master-lists.projects',
        'label' => 'Projects',
        'description' => 'List of all the organizations project',
        'icon' => 'checklist'
      ])
    {{-- @endcan --}}

    {{-- @can('list product-items') --}}
      @include('_partials.sidemenu-item', [
        'route' => 'portal.master-lists.product-items',
        'label' => 'Product Items',
        'description' => 'List of all the product items',
        'icon' => 'dice'
      ])
    {{-- @endcan --}}

    {{-- @can('list service-items') --}}
      @include('_partials.sidemenu-item', [
        'route' => 'portal.master-lists.service-items',
        'label' => 'Service Items',
        'description' => 'List of all the service items',
        'icon' => 'dice'
      ])
    {{-- @endcan --}}

    {{-- @can('list vendors') --}}
      @include('_partials.sidemenu-item', [
        'route' => 'portal.master-lists.vendors',
        'label' => 'Vendors',
        'description' => 'List of all the vendors',
        'icon' => 'building-store'
      ])
    {{-- @endcan --}}

    {{-- @can('list approvers') --}}
      @include('_partials.sidemenu-item', [
        'route' => 'portal.master-lists.approvers',
        'label' => 'Approvers',
        'description' => 'List of all the document approvers',
        'icon' => 'signature'
      ])
    {{-- @endcan --}}
  </div>
</div>
