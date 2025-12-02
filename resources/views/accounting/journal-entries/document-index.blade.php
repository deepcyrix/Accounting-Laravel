@extends('_layouts.portal')

@section('title', 'Journal Entries')

@section('vendor-styles')
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
@include('_partials.tables.styles.header-dark')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
@include('_partials.solarform-style')
<style>
  .alert-container .alert{
    width: 100%;
  }
</style>
@endsection

@section('content')
  <div class="container-fluid px-4">
    <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
      @include('_partials.error-alert')
      @include('_partials.warning-alert')
      @include('_partials.danger-alert')
      @include('_partials.info-alert')
    </div>
    <!-- Document Header -->
    <div class="card mb-4 shadow-sm">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div>
          <h3 class="card-title mb-1">
            Document: {{ $model->class_name }} # <span class="text-primary"> {{ $model->code }} </span>
          </h3>
          <!-- Category Badges -->
          @if($model->categories && $model->categories->count())
            <div class="mb-1">
              @foreach($model->categories as $category)
                <span 
                  class="badge badge-outline text-capitalize fw-normal fs-5" style="color: {{ $category['color'] }};"
                  >
                  {{-- <i class="ti ti-tag me-1"></i> --}}
                  {{ $category->name }}
                </span>
              @endforeach
            </div>
          @endif
          <small class="text-muted">Created on {{ date('F d, Y', strtotime($model->created_at) ) }} • @if($model?->project) Project: {{ $model->project->name }} @endif</small>
        </div>
        <div>
          <a href="{{ $model->route_link ?? '#' }}" class="btn btn-outline-primary">
            <i class="ti ti-arrow-left me-1"></i>Back to Document
          </a>
        </div>
      </div>
    </div>

    <!-- Journal Entries List -->
    <div class="card border-0 shadow-sm">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="ti ti-list-details me-1"></i> Journal Entries Linked to this Document</h4>
        <div class="d-flex align-items-center">
          @if ($model->journalEntries->count() > 0)
            <span class="badge bg-success me-3 fs-6">
              Total: {{ format2Dec($model->journalEntries->sum('debit_amount')) }}
            </span>
          @endif
          @can('create journal-entries')
            <a href="{{ route('portal.journal-entries.create', ['model' => encrypt($modelClass), 'id' => encrypt($model->code)]) }}" class="btn btn-primary">
              <i class="ti ti-plus me-1"></i> Create New Journal Entry
            </a>
          @endcan
          <a href="{{ route('portal.journal-entries.archives', ['model' => encrypt($modelClass), 'id' => encrypt($model->code)]) }}" 
            id="archive-btn" 
            class="btn btn-outline-primary ms-2">
            <i class="ti ti-archive icon mx-0"></i>
          </a>
        </div>
      </div>

      <div class="card-body p-0">
        @include('accounting.journal-entries.table')
      </div>
    </div>

  </div>
@endsection

@section('modals')
  @include('_partials.modals.delete', ['entity' => 'Journal Entry'])
@endsection

@section('page-scripts')
  @include('_partials.modals.delete-js')
@endsection