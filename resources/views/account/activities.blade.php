@extends('_layouts.' . userSide())

@section('title', 'Account Activity Logs')

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
@livewireStyles
@endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="row g-0">
      <div class="col-3 d-md-block border-end">
        @include('account.partials.settings-sidemenu')
      </div>
      <div class="col d-flex flex-column">
        <div class="card-body">
          <h2 class="mt-1 mb-4">Activity Logs</h2>
            <div class="d-flex py-1 align-items-center">
              @livewire('user-logs')
            </div>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection


@section('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@livewireScripts
@endsection

@section('page-scripts')

@endsection
