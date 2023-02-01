@extends('_layouts.portal')

@section('title', 'Project Cash Advances')

@section('vendor-styles')
@endsection

@section('page-styles')
  @include('_partials.table-header-dark')
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.search-form')
      <a href="{{ route('portal.project-cash-advances.create') }}" class="btn btn-primary store-record">
        <i class="ti ti-plus icon"></i>New
      </a>
      <a href="{{ route('portal.project-cash-advances.archives') }}" class="btn btn-outline-primary store-record">
        <i class="ti ti-archive icon"></i>
        Archive
      </a>
      @include('_partials.drop-actions')
    </div>
  </div>     
@endsection

@section('content')
<div class="container-fluid">
  @widget('pca_widget')
  <div id="tag_container">
    @include('portal.outflows.project-cash-advances.table')
  </div>
</div>
@endsection

@section('modals')
@include('_partials.search-form')
@include('_partials.batch-delete-modal', ['url' => route('portal.project-cash-advances.batchDelete')])
@include('_partials.delete-modal', ['entity' => 'Project Cash Advance'])
@endsection

@section('vendor-scripts')
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.ajax-table-js')
@include('_partials.search-js')
@include('_partials.batch-delete-js')
@include('_partials.delete-js')
@endsection
