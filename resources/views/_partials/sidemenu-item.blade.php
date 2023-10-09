<a href="{{ route($route) }}" class="list-group-item list-group-item-action d-flex align-items-center {{ activeSideMenu($route, strtolower($label)) }}">
  <div class="row">
    <div class="col-auto">
        <div class="sw-9 sh-10 d-inline-block d-flex justify-content-center align-items-center">
            <i class="ti ti-{{ $icon }} icon text-primary"></i>
        </div>
    </div>
    <div class="col">
      <div class="d-flex flex-column ps-0 pt-0 pb-0 h-100 justify-content-center d-none d-md-block">
          <div class="d-flex flex-column">
          <div class="text-alternate">{{ $label }}</div>
          <div class="text-small text-muted">{{ $description }}</div>
          </div>
      </div>
    </div>
  </div>
</a>
