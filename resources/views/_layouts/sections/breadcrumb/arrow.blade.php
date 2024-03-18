@php
  [$docRouteUrl, $docRouteTitle] = docRoute();
@endphp
<div class="container-fluid">
    <!-- Page title -->
    <div class="page-header d-print-none" style="padding-top: 55px">
      <div class="row align-items-center">
        <div class="{{-- col-sm --}} col-auto">
          <h2 class="page-title mb-0" data-cy="page-title">
            @yield('title')
            <a href="{{ $docRouteUrl }}" target="_blank" class="form-help-title" data-bs-toggle="tooltip" data-bs-placement="bottom" title="{{ $docRouteTitle }}">?</a>
          </h2>
          <div class="breadcrumb-wrapper d-none d-sm-block">
            <ol class="breadcrumb breadcrumb-arrows p-0 mb-0 pl-1" aria-label="breadcrumbs">
              @isset($breadcrumbs)
              @foreach ($breadcrumbs as $breadcrumb)
              <li class="breadcrumb-item {{ !isset($breadcrumb['link']) ? 'active' :''}}">
                @if(isset($breadcrumb['link']))
                <a href="{{asset($breadcrumb['link'])}}">
                  {{-- <span style="color:#1ea1f1;"> --}}
                    {{ $breadcrumb['name'] }}
                  {{-- </span> --}}
                </a>
                @else{{$breadcrumb['name']}}@endif
              </li>
              @endforeach
              @endisset
            </ol>
          </div>
        </div>
        @yield('header-actions')
      </div>
    </div>
  </div>
