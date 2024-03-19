<div class="container-fluid">
  <!-- Page title -->
  <div class="page-header d-print-none" style="padding-top: 55px">
    <div class="row align-items-center">
      <div class="col {{-- col-auto --}}">
        <h2 class="page-title" data-cy="page-title">
          @yield('title')
          <a href="{{ docRoute() }}" target="_blank" class="form-help-title" data-bs-toggle="tooltip" data-bs-placement="bottom" title=""View @yield('title') Guide">?</a>
        </h2>
      </div>
    </div>
  </div>
</div>
