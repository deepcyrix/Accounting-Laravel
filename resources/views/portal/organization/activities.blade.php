@extends('_layouts.portal')

@section('title', $organization->name. ' Activity Log')

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
@livewireStyles
@endsection

@section('content')
  <div class="container-xl">
    <div class="card">
      <div class="row g-0">
        <div class="col-3 d-md-block border-end">
          @include('portal.organization._partials.sidemenu')
        </div>
        <div class="col d-flex flex-column">
          <div class="card-body">
            <h2 class="mt-1 mb-4">Activity Log</h2>
						<div class="px-3 mb-3">
							@livewire('organization-logs')
	          </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('vendor-scripts')
  @livewireScripts
@endsection
