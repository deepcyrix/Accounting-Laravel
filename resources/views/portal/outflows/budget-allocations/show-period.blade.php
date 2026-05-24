@extends('_layouts.portal')

@section('title', 'Budget Allocation Details')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<style>
  .alert-container .alert{
    width: 100%;
  }
</style>
@endsection

@section('content')
<div class="container-fluid px-4">
  <div class="row">

    <div class="col-md-12 col-lg-9 mb-3">

      <!-- Journal Entry Manage -->
      @if (
        // hasReachedStatus('Approved', $invoice, $statuses)
        $period->latestStatus->name !== 'Draft'
      )
      <div class="row">
        <div class="col-12 mb-3">
          @include('_partials.journal-entry-button',[
            'url' => route('portal.journal-entries.documentIndex', [
              'model' => encrypt(\App\Models\Outflows\BudgetAllocationPeriod::class), 
              'id' => encrypt($period->code), 
            ])
          ])
        </div>
      </div>
      @endif

      <!-- statuses -->
      <div class="row">
        <div class="col-12 text-center px-2">
          {{-- @include('_partials.steps', ['statuses' => $statuses, 'model' => $pr]) --}}
        </div>
      </div>
      <!-- /statuses -->
      @include('portal.outflows.budget-allocations.document-period')
    </div>
    <div class="col-md-12 col-lg-3">
      <div class="alert-container d-flex justify-content-end p-0 m-0" id="alert-con">
        @include('_partials.error-alert')
        @include('_partials.warning-alert')
        @include('_partials.danger-alert')
        @include('_partials.info-alert')
      </div>
      <div class="col-md-6 col-lg-12">

        {{-- @if($period->latestStatus->name == 'Active')
          @can('approver budget-allocations')
            @include('_partials.forms.file-upload', [
              // 'url' => route('portal.budget-allocations.upload', $cipher),
              'entity' => 'Budget Allocation',
              'approveUrl' => route(userSide().'.budget-allocations.approve', $cipher),
            ])
          @endcan
          @cannot('approver budget-allocations')
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <div class="fs-3 text-primary">
                  Please wait for this document to be approved.
                </div>
              </div>
            </div>
          @endcannot
        @endif --}}
        @if($period->latestStatus->name == 'Draft' || $period->latestStatus->name == 'Active')
          @can('approver budget-allocations')
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">

                <div class="col-12">
                  <div class="d-grid gap-2">
                    <a href="{{ route('portal.budget-allocations.edit', ['id' => encrypt($period->code), 'type' => $period->period]) }}" 
                      class="btn btn-outline-primary mb-1">
                      <i class="ti ti-edit icon"></i> <span>Edit Budget Allocation</span>
                    </a>
                  </div>
                </div>
                @if ( $period->latestStatus->name != 'Active')

                <div class="col-12">
                  <div class="d-grid gap-2">
                    <form action="{{ route(userside() .'.budget-allocations.submit', ['status' => 'active', 'cipher' => encrypt($period->code)]) }}" method="POST">
                      @csrf
                      <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success mb-1">
                          <i class="ti ti-file-like icon"></i> 
                          <span>Mark as Approved</span>
                        </button>
                      </div>
                    </form>
                  </div>
                </div>
                @endif

              </div>
            </div>
          @endcan
          @cannot('approver budget-allocations')
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <div class="fs-3 text-primary">
                  Please wait for this document to be approved.
                </div>
              </div>
            </div>
          @endcannot
        @endif

        {{-- @include('_partials.multiple-uploads', [
          'folder' => 'Outflows',
          'model' => $period
        ]) --}}

        <!-- Attach Category -->
        @livewire('core.category.attach-card', ['module' => $period])

        @can('print budget-allocations')
          {{-- @include('_particles.print-doc', ['routePrefix' => 'budget-allocations', 'cipher' => $cipher]) --}}
        @endcan
        @include('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Budget Allocation'])
      </div>
    </div>
  </div>
</div>
@endsection

@section('vendor-scripts')
@endsection

@section('page-scripts')
@include('_partials.validation-js')
  <script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
  <script src="{{ asset('doi/js/scripts/functions/doc-dynamic-text.js') }}"></script>
@endsection
