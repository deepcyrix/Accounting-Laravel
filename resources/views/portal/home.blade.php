@extends('_layouts.portal')

@section('title', 'Dashboard')

@section('vendor-styles')
  <link href="{{ asset('css/tabler-flags.min.css') }}" rel="stylesheet"/>
  <link href="{{ asset('css/tabler-payments.min.css') }}" rel="stylesheet"/>
  <link href="{{ asset('css/tabler-vendors.min.css') }}" rel="stylesheet"/>
@endsection

@section('page-styles')
  <link rel="stylesheet" href="{{ asset('doi/css/styles/interface/contents/avatar.css')}}">
<style>
  .cc-widget {
    position: relative;
  }
  .cc-widget > i {
    font-size: 4rem;
    position: absolute;
    bottom: 0px;
    right: 0px;
  }
  a.app-item:hover {
    border: 1px solid var(--tblr-primary);
  }
</style>
@endsection

@section('content')
  <div class="container-fluid">
    <div class="row">
      <div class="col-3">
        {{-- <div class="card"> --}}
          {{-- <div class="card-body"> --}}
            <h2>Hi, <b>{{ auser()->first_name }}!</b></h2>
            @include('portal.timezone')
          {{-- </div> --}}
        {{-- </div> --}}
      </div>
    </div>
  </div>
@endsection

@section('modals')
@endsection

@section('vendor-scripts')
@endsection

@section('page-scripts')
@endsection



