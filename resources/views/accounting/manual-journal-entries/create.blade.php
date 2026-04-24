@extends('_layouts.portal')

@if ($form_type == 'edit')
  @section('title', "Edit Journal Entry")
@else
  @section('title', "Create Journal Entry")
@endif


@section('vendor-styles')
<link rel="stylesheet" href="{{ asset('doi/css/styles/forms/repeater.css') }}">
@include('_partials.tables.styles.header-dark')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" href="{{ asset('doi/css/styles/pages/inflows/forms.css') }}">
<link rel="stylesheet" href="{{ asset('doi/css/styles/pages/outflows.css') }}">
@include('_partials.solarform-style')
<style>
  .table td, .table th {
    vertical-align: middle;
  }
  .total-field {
    font-weight: 600;
    font-size: 1rem;
  }
</style>
@endsection

@section('content')
<div class="container-fluid px-4">

  <!-- Journal Entry Form -->
  <div class="row">
    <div class="col-lg-9 mb-3">
      <form id="journalEntryForm"
        novalidate
        class="needs-validation"
        action="{{ $action_url }}"
        method="POST"
        enctype="multipart/form-data">
        @csrf
        @if ($form_type == 'edit')
          @method('PATCH')
        @endif
        <div class="card shadow-sm mb-4">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="mb-0"><i class="ti ti-file-text me-1"></i> New Journal Entry</h3>
            {{-- <a
              href="{{ route('portal.journal-entries.documentIndex', ['model' => encrypt($modelClass), 'id' => $cipher]) }}"
              class="btn btn-outline-secondary">
              <i class="ti ti-arrow-left me-1"></i> Back to Journal Entry List
            </a> --}}
          </div>

          <div class="card-body">
            <div class="row mb-3">
              <div class="col-md-6">
                <label for="description" class="form-label required">Description</label>
                <textarea
                  class="form-control"
                  name="description"
                  id="description"
                  rows="2"
                  placeholder="Enter journal entry description..."
                  required> {{ old('description') ?? ($journalEntry->description ?? '') }} </textarea>
                @include('_partials.validation', [])
              </div>
              <div class="col-md-3">
                <label class="form-label required">Date</label>
                <input type="date"
                  name="journal_date"
                  class="form-control"
                  value="{{ old('journal_date') ?? (isset($journalEntry) ? $journalEntry->journal_date->format('Y-m-d') : date('Y-m-d')) }}"
                  required>
                @include('_partials.validation', [])
              </div>
              <div class="col-md-3">
                <label for="project_id" class="form-label">Project</label>
                @livewire('masterlist.projects.component.select-input', [
                  'notDisabled' => true,
                  'req' => false,
                  'defaultValue' => old('project_id') ?? (isset($journalEntry) ? $journalEntry?->project_id : null),
                ])
                @include('_partials.validation', [])
              </div>
            </div>

            <hr>

            <!-- Repeater Table for Journal Items -->
            <div>
              @livewire('core.journal-entry.form.journal-entry-line-repeater', [
                'journal_entry_id' => isset($journalEntry) ? $journalEntry->id : null,
                'model' => $model,
                'hasCustomer' => $hasCustomer,
                'hasVendor' => $hasVendor,
              ])
            </div>

            {{-- <div class="text-end mt-3">
              <button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-1"></i> Save Journal Entry</button>
            </div> --}}
          </div>
        </div>
      </form>
    </div>

    <div class="col-lg-3">
      <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
        @include('_partials.error-alert')
        @include('_partials.warning-alert')
        @include('_partials.danger-alert')
        @include('_partials.info-alert')
      </div>
      @include('_partials.form-group-buttons', [
        // 'submitText' => 'Set For Approval',
        // 'submitIcon' => 'circle-dashed-check',
        'removeSubmit' => false
      ])
    </div>
  </div>


</div>

@endsection

@section('vendor-scripts')
  @include('_partials.validation-js')
@endsection

@section('page-scripts')
<script>
  $('#draft-btn').click(function() {
    addHiddenInput('submit_status', 'draft');
    const form = document.getElementById('journalEntryForm');
    const event = new Event('submit', { bubbles: true, cancelable: true });
    form.dispatchEvent(event);
  });

  function addHiddenInput(name, value) {
    let input = $('#journalEntryForm').find('input[name="' + name + '"]');

    if (input.length === 0) {
      $('#journalEntryForm').append('<input type="hidden" name="' + name + '" value="' + value + '">');
    } else {
      input.val(value);
    }
  }
</script>
@endsection
