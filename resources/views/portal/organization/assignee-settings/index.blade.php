@extends('_layouts.' . userside())

@section('title', "$organization->name Review & Approval Setting")

@section('page-styles')
<link rel="stylesheet" href="{{ asset('doi/css/styles/pages/timeline.css') }}">
@include('_partials.tables.styles.header-dark')
<style>
  .alert-container .alert {
    width: 448px;
    margin-bottom: 0px;
  }
</style>
@endsection

@section('header-actions')
<div class="col-auto ms-auto">
  <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
    @include('_partials.error-alert')
    @include('_partials.warning-alert')
    @include('_partials.danger-alert')
    @include('_partials.info-alert')
  </div>
</div>
@endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="row g-0">
      <div class="col-3 d-md-block border-end">
        @include('portal.organization._partials.sidemenu')
      </div>

      <div class="col d-flex flex-column">
        <div class="card-body">

          <h2 class="mt-1 mb-4">Review & Approval Settings</h2>
          <p class="text-muted mb-4">Configure default reviewers, approvers, and approval rules for each transactional module within the organization.</p>

          <div class="row">
            <!-- TABS -->
            <div class="col-lg-3 border-end">
              <div class="nav flex-column nav-pills" data-bs-toggle="tabs">
                @foreach ($modules as $module)
                  <a class="nav-link tab-button 
                    {{-- @if ($loop->first) active @endif --}}
                    @if (request()->get('moduleTab') == $module->slug_name) active @endif
                    "
                    href="{{ 
                      route('portal.organization.assignee-settings.index', [
                        'moduleTab' => $module->slug_name,
                        'modelClass' => $module->model_class
                      ]) 
                    }}"
                    {{-- href="#doc-{{ $module->slug_name }}" --}}
                    {{-- data-bs-toggle="tab" --}}
                    {{-- data-module="{{ $module->slug_name }}"
                    onclick="Livewire.dispatch('tab-activated', { activeModule: '{{ $module->slug_name }}' })" --}}
                    >
                    {{ $module->label_name }}
                  </a>
                @endforeach
              </div>
            </div>

            <!-- TAB CONTENT -->
            <div class="col-lg-9">

              <div class="tab-content">
                {{-- @foreach ($modules as $module)
                  <div
                    class="tab-pane fade @if ($loop->first) active show @endif"
                    id="doc-{{ $module->slug_name }}">
                    @livewire(
                      'core.settings.default-assignee.tab-content',
                      [
                        'documentType' => $module->slug_name
                      ],
                      key($module->slug_name)
                    )
                  </div>

                @endforeach --}}

                <div
                  class="tab-pane fade @if (request()->get('moduleTab')) active show @endif"
                  id="doc-{{ request()->get('moduleTab') }}">
                  @livewire(
                    'core.settings.default-assignee.tab-content',
                    [
                      'documentType' => request()->get('moduleTab'),
                      'modelClass' => request()->get('modelClass')
                    ],
                    key(request()->get('moduleTab'))
                  )
                </div>
              </div>

          </div>

        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('vendor-scripts')
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection

@section('page-scripts')
{{-- Additional JavaScript if needed --}}

{{-- @php
  $firstModule = $modules->first();
@endphp

@if ($firstModule)
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      Livewire.dispatch('tab-activated', {
        activeModule: '{{ $firstModule->slug_name }}'
      });
    });
  </script>
@endif --}}

@endsection
