<div class="card-body">
  <h4 class="subheader d-none d-md-block">Settings</h4>
  <div class="list-group list-group-transparent">

    @include('_partials.sidemenu-item', [
      'route' => 'portal.master-lists.customers',
      'label' => 'Customers',
      'description' => 'List of all the organizations customer',
      'icon' => 'friends'
    ])

    {{-- @include('_partials.sidemenu-item', [
      'route' => 'portal.master-lists.projects',
      'label' => 'Projects',
      'description' => 'List of all the organizations project',
      'icon' => 'writing'
    ]) --}}
  </div>
</div>
