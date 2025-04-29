<div class="container-fluid">
    <!-- Page title -->
    <div class="page-header d-print-none" style="padding-top: 55px">
      <div class="row align-items-center mb-0 pb-0">
        <div class="{{-- col-sm --}} col-auto">
          <h2 class="page-title mb-0" data-cy="page-title">
            @yield('title')
            {{-- @if (empty($noGuideLine))
              <a href="{{ docRoute() }}" target="_blank" class="form-help-title" data-bs-toggle="tooltip" data-bs-placement="bottom" title="View Guide">?</a>
            @else
            @endif --}}
            @if (!empty($guideLink))
              <a href="{{ $guideLink }}" target="_blank" class="form-help-title" data-bs-toggle="tooltip" data-bs-placement="bottom" title="View Guide">?</a>
            @endif
          </h2>
          @if(!empty($breadcrumbs))
            @include('_layouts.sections.breadcrumb.arrow')
          @endif
        </div>
        @yield('header-actions')
      </div>
    </div>
  </div>
