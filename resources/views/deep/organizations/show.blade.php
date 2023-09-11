@extends('_layouts.custom-header')

@section('title', 'Organization Profile')

@section('vendor-styles')
@endsection

@section('header-actions')
@endsection

@section('content')
<div class="container-fluid">
  @include('_partials.org-header-menu', ['organization' => $organization])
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
