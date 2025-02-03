@extends('_layouts.portal')

@section('title', 'Feedback')

@section('vendor-styles')
@endsection

@section('page-styles')
  @include('_partials.tables.styles.header-dark')
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.forms.search')
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  <div id="tag_container">
    @include('core.feedbacks.table')
  </div>
</div>
@endsection

@section('page-scripts')
@include('_partials.forms.search-js')

@endsection
