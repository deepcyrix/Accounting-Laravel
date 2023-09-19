<div class="card-body">
  <h4 class="subheader d-none d-md-block">Settings</h4>
  <div class="list-group list-group-transparent">

    @include('_partials.sidemenu-item', [
      'route' => 'portal.aging-reports.index',
      'label' => 'Detailed Report',
      'description' => 'Aging per Invoice order by most days outanding.',
      'icon' => 'file-invoice'
    ])
  </div>
</div>
