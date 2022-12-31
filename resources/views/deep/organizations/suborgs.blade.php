@extends('_layouts.custom-header')

@section('title', 'Organization Profile')

@section('vendor-styles')
@endsection

@section('header-actions')
@endsection

@section('content')
<div class="container-fluid">
  @include('deep._partials.org-header-menu', ['org' => $org])
  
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