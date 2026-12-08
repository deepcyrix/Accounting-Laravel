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
@include('reports.accounting.journal-entry-summary._flat-grid-styles')
<style>
  .alert-container .alert{
    width: 100%;
  }
</style>
@endsection

@section('header-actions')
<div class="d-flex col-auto ms-auto align-items-center">
  <div class="me-2">
    @include('_partials.drop-actions-journaling', [
      'can_delete' => true,
      'can_for_posting' => true,
      'can_post' => true,
      'can_unpost' => true
    ])
  </div>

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
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="ti ti-list-details me-1"></i> Journal Entries Linked to this Document</h4>
        <div class="d-flex align-items-center">
          {{-- @if ($model->remainingJournalEntryAmount($model->journal_amount_column) != 0)
            <span class="badge badge-outline text-warning me-3 fs-5">
              Remaining Balance: {{ format2Dec($model->remainingJournalEntryAmount($model->journal_amount_column)) }}
            </span>
          @endif --}}
          @php
            $allJournalEntries = $model->journalEntries
              ->merge($model->linkedJournalEntries())
              ->unique('id');
          @endphp
          @if ($allJournalEntries->count() > 0)
            <span class="badge badge-outline text-success me-3 fs-5">
              Total Debit: {{ format2Dec($allJournalEntries->sum('debit_amount')) }}
            </span>
            <span class="badge badge-outline text-danger me-3 fs-5">
              Total Credit: {{ format2Dec($allJournalEntries->sum('credit_amount')) }}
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

    <div class="hr-text fs-3 text-muted">Journal Entries Linked from different Documents</div>

    @livewire('core.journal-entry.table.linked-table', [
      'model' => $model,
      'modelClass' => $modelClass,
    ])

    @if (!$model instanceof \App\Models\Banking\BankTransaction)
      <div class="hr-text fs-3 text-muted">Linked Bank Reconciliation Entries</div>

      @if ($model->bankTransactions?->count() > 0)
        <!-- Reference Table -->
        @livewire('core.journal-entry.table.reference-table', [
          'model' => $model,
          'modelClass' => $modelClass,
        ])
      @else
        <div class="card border-0 shadow-sm">
          <div class="card-body text-center">
              <h5 class="mb-2">This document has not been reconciled yet.</h5>
              <p class="text-muted mb-0">
                  No linked bank reconciliation entries were found for the associated journal entries.
              </p>
          </div>
      </div>
      @endif

    @endif
    

  </div>
@endsection

@section('modals')
  @include('_partials.modals.delete', ['entity' => 'Journal Entry'])

  @include('_partials.modals.batch-delete', ['url' => route('portal.journal-entries.batchDelete', ['model' => encrypt($modelClass), 'id' => encrypt($model->code)])])
  <x-modal.bulk-action id="batch-post" bulkids="bulkids" color="success" icon="ti ti-check"
  message="Do you really want to post the selected entries?" button="Post">
    <form id="bulk-batch-form" action="{{ route('portal.journal-entries.batchPost', ['model' => encrypt($modelClass), 'id' => encrypt($model->code)]) }}"
      method="POST" enctype="multipart/form-data">
      @csrf
  </x-modal.bulk-action>

  <x-modal.bulk-action id="batch-unpost" bulkids="bulkids" color="danger" icon="ti ti-restore"
  message="Do you really want to unpost the selected entries?" button="Unpost">
    <form id="bulk-batch-form" action="{{ route('portal.journal-entries.batchUnpost', ['model' => encrypt($modelClass), 'id' => encrypt($model->code)]) }}"
      method="POST" enctype="multipart/form-data">
      @csrf
  </x-modal.bulk-action>

  <x-modal.bulk-action id="batch-for-posting" bulkids="bulkids" color="primary" icon="ti ti-message-2-share"
  message="Do you really want to for posting the selected entries?" button="For Posting">
    <form id="bulk-batch-form" action="{{ route('portal.journal-entries.batchForPosting', ['model' => encrypt($modelClass), 'id' => encrypt($model->code)]) }}"
      method="POST" enctype="multipart/form-data">
      @csrf
  </x-modal.bulk-action>
@endsection

@section('page-scripts')
  @include('_partials.checkbox-js')
  @include('_partials.modals.delete-js')
  @include('_partials.modals.batch-delete-js')
@endsection