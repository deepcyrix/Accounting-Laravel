@extends('_layouts.custom-header')

@section('title', 'Organization Profile')

@section('vendor-styles')
@endsection

@section('header-actions')
@endsection

@section('content')
<div class="container-fluid">
  @include('_partials.org-header-menu', ['organization' => $organization])

  <div class="row">
    @forelse ($organization->children as $subOrg)
    <div class="col-md-3">
      <div class="row row-cards">
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              <div class="text-center">
                @if($subOrg->uuid && $subOrg->logo)
                <span class="avatar avatar" style="background-image: url({{ getLocalFile($subOrg->logo) }})">
                </span>
                @else
                <span class="avatar avatar"
                  style="background-image: url({{ asset('/doi/assets/branding/fw-logo-icon.png') }})">
                </span>
                @endif
                <h3 class="mb-0">{{ $subOrg->name }}</h3>
                <p class="mb-3">
                  <span class="badge bg-green-lt">Active</span>
                </p>
              </div>
              <hr />
              <dl class="row">
                <dt class="col-5">Industry: </dt>
                <dd class="col-7">{{ $subOrg->industry->name }}</dd>
                <dt class="col-5">Type:</dt>
                <dd class="col-7">{{ ucfirst($subOrg->type) }}</dd>
                <dt class="col-5">Total Users:</dt>
                <dd class="col-7">{{ $subOrg->users_count }}</dd>
              </dl>
            </div>
          </div>
        </div>
      </div>
    </div>
    @empty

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
