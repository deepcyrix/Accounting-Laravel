@extends('_layouts.portal')

@section('title', 'Archived Journal Entries')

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
@include('reports.accounting.journal-entry-summary._flat-grid-styles')
<style>
  .alert-container .alert{
    width: 100%;
  }
</style>
@endsection

@section('header-actions')
<div class="d-flex col-auto ms-auto align-items-center">
  @php
    $hasFilters = collect([
        request()->has('start_year'),
        request()->has('range'),
    ])->contains(true);
  @endphp
  <div class="me-2">
    @include('_partials.drop-actions-journaling', [
      'can_delete' => false,
      'can_restore' => true,
    ])
  </div>
  <a class="btn {{ $hasFilters ? 'btn-primary' : 'btn-outline-primary' }}"
    data-bs-toggle="offcanvas"
    href="#filtercanvas"
    role="button"
    aria-controls="offcanvasEnd">
    <i class="ti ti-filter icon mx-0"></i>
  </a>

</div>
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
        <h4 class="mb-0"><i class="ti ti-list-details me-1"></i> Archived Journal Entries Linked to this Document</h4>
        <a href="{{ route('portal.journal-entries.documentIndex', ['model' => encrypt($modelClass), 'id' => encrypt($model->code)]) }}"
           class="btn btn-outline-primary"
           title="Back to Journal Entries"
           aria-label="Back to Journal Entries">
          <i class="ti ti-arrow-left icon mx-0"></i>
        </a>
      </div>

      <div class="card-body p-0">
        @include('accounting.journal-entries.table')
      </div>
    </div>

  </div>
@endsection

@section('modals')
  <!--RESTORE MODAL -->
  <x-modal.restore id="entity-restore" form="entity-restore-form">
    <!--message variable optional message="message" -->
  </x-modal.restore>

  <x-modal.bulk-action id="batch-restore" bulkids="bulkids" color="primary" icon="ti ti-restore"
  message="Do you really want to restore the selected entries?" button="Restore">
    <form id="bulk-batch-form" action="{{ route('portal.journal-entries.batchRestore', array_merge(['model' => encrypt($modelClass), 'id' => encrypt($model->code)], request()->all() ) ) }}"
      method="POST" enctype="multipart/form-data">
      @csrf
  </x-modal.bulk-action>

@endsection

@section('page-scripts')
  @include('_partials.checkbox-js')
  @include('_partials.modals.delete-js')
@endsection
