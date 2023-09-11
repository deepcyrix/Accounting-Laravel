@extends('_layouts.custom-header')

@section('title', 'Organization Profile')

@section('vendor-styles')
@endsection

@section('header-actions')
@endsection

@section('content')
<div class="container-fluid">
  @include('_partials.org-header-menu', ['organization' => $organization])

  <div class="row row-cards">
    @forelse($organization->platforms as $platform)
    <div class="col-md-6 col-xl-3">
      <div class="card">
        <div class="card-body text-center">
          <div class="mb-2">
            @if($platform->uuid && $platform->logo)
            <span class="avatar avatar" style="background-image: url({{ getLocalFile($platform->logo) }})">
            </span>
            @else
            <span class="avatar avatar"
              style="background-image: url({{ asset('/doi/assets/branding/fw-logo-icon.png') }})">
            </span>
            @endif
          </div>
          <div class="text-blue fw-bold fs-4sub mb-3">{{ $platform->name }}</div>
          <a class="h4 badge bg-green d-inline-flex align-items-center me-2">
            <span>Active</span>
          </a>
        </div>
        <a href="{{ $platform->url }}" class="card-btn">Go to Profile</a>
      </div>
    </div>
    @empty
    <p class="card-text text-center">
      No platforms found
    </p>
    @endforelse
  </div>
</div>
@endsection

@section('modals')
@endsection

@section('offcanvas')
</div>
@endsection

@section('vendor-scripts')
@endsection

@section('page-scripts')
@endsection
