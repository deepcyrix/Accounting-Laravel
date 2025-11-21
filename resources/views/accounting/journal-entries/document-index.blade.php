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
        </div>
      </div>

      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
              <tr>
                <th class="dtheader">#</th>
                <th class="dtheader">Date</th>
                <th class="dtheader">JEID</th>
                <th class="dtheader">Description</th>
                <th class="dtheader"> Debit Amount</th>
                <th class="dtheader">Credit Amount</th>
                <th class="dtheader">Status</th>
                <th class="dtheader text-center">Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($journalEntries as $entry)
                <tr>
                  <!-- # -->
                  <td>
                    {{ $loop->iteration }}
                  </td>
                  <!-- Date -->
                  <td>
                    {{ date('F d, Y', strtotime($entry->journal_date)) }}
                  </td>
                  <!-- Journal Code -->
                  <td>
                    <a 
                      href="{{ route('portal.journal-entries.show', ['journal_entry' => $entry, 'model' => encrypt($modelClass), 'id' => encrypt($model->code)]) }}"
                      >
                      {{ $entry->code }}
                    </a>
                  </td>
                  <!-- Description --> 
                  <td>
                    {!!  nl2br($entry->description) !!}
                  </td>
                  <!-- Debit Amount --> 
                  <td>
                    {{ format2Dec($entry->debit_amount) }}
                  </td>
                  <!-- Credit Amount --> 
                  <td>
                    {{ format2Dec($entry->credit_amount) }}
                  </td>
                  <!-- Status -->
                  <td>
                    @switch($entry->latestStatus->name)
                      @case('Draft')
                        <span class="badge badge-outline text-muted text-capitalize fw-normal fs-6">Draft</span>
                        @break
                      @case('For Review')
                        <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">For Review</span>
                        @break
                      @case('For Posting')
                        <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">For Posting</span>
                        @break
                      @case('Posted')
                        <span class="badge badge-outline text-green text-capitalize fw-normal fs-6">Posted</span>
                        @break
                      @break
                      @default
                        <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
                    @endswitch
                  </td>
                  <!-- Actions -->
                  <td class="text-center">
                    @canany(['update journal-entries', 'delete journal-entries'])
                      <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                        <i class="ti ti-dots-vertical"></i>
                      </a>
                      <ul class="dropdown-menu dropdown-menu-end">
                        @can('update journal-entries')
                          <li>
                            <a class="dropdown-item text-decoration-none" 
                              href="{{ route('portal.journal-entries.edit', ['journal_entry' => $entry, 'model' => encrypt($modelClass), 'id' => encrypt($model->code)]) }}"
                              >
                              <i class="ti ti-edit me-1"></i>Edit
                            </a>
                          </li>
                        @endcan
                        @can('delete journal-entries')
                          <li>
                            <a 
                              class="dropdown-item text-decoration-none delete-record" 
                              data-bs-toggle="modal" data-bs-target="#entity-delete"
                              data-url="{{ route('portal.journal-entries.destroy', ['journal_entry' => $entry, 'model' => encrypt($modelClass), 'id' => encrypt($model->code)]) }}">
                              <i class="ti ti-trash me-1"></i>Delete
                            </a>
                          </li>
                        @endcan
                      </ul>
                    @endcanany
                  </td>

                </tr>
              @empty
                <tr>
                  <td colspan="12">
                    @include('_partials.empty-with-add')
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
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