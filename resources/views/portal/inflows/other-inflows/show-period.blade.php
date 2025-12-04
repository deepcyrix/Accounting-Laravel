@extends('_layouts.portal')

@section('title', 'Other Inflow Period Details')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/dropdown-tree.css') }}">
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
  h1.doc-title {
    font-weight: 800;
  }
  #doc-code {
    font-size: 1.2em;
    font-weight: 500;
  }
</style>
@endsection

@section('content')
  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        @if (
          // hasReachedStatus('Approved', $invoice, $statuses)
          $period->latestStatus->name !== 'Draft'
        )
        <!-- Journal Entry Manage -->
        <div class="row">
          <div class="col-12 mb-3">
            @include('_partials.journal-entry-button',[
              'url' => route('portal.journal-entries.documentIndex', [
                'model' => encrypt(\App\Models\Inflows\OtherInflowPeriod::class), 
                'id' => encrypt($period->code), 
              ])
            ])
          </div>
        </div>
        @endif
        @include('portal.inflows.other-inflows.document-period')
      </div>

      <div class="col-lg-3">
        <div class="alert-container d-flex justify-content-end p-0 m-0" id="alert-con">
          @include('_partials.error-alert')
          @include('_partials.warning-alert')
          @include('_partials.danger-alert')
          @include('_partials.info-alert')
        </div>
        {{-- @if($ot->status == 'active')
          @include('_partials.forms.file-upload', [
            'url' => route('portal.other-inflows.upload',encrypt($ot->code)),
            'entity' => 'Other Inflow'
          ])
        @elseif ($ot->status == 'received' && $ot->received_date == null)
          @include('_partials.forms.mark-as-received', [
            'url' => route('portal.other-inflows.received',encrypt($ot->code)),
            'entity' => 'Other Inflow'
          ])
        @endif --}}
        @if($period->latestStatus->name == 'Draft' || $period->latestStatus->name == 'Active')
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">

              <div class="col-12">
                <div class="d-grid gap-2">
                  <a href="{{ route('portal.other-inflows.edit', ['cipher' => encrypt($period->code), 'type' => $period->period]) }}" 
                    class="btn btn-outline-primary mb-1">
                    <i class="ti ti-edit icon"></i> <span>Edit Other Inflow</span>
                  </a>
                </div>
              </div>

              @if ( $period->latestStatus->name != 'Active')
                <div class="col-12">
                  <div class="d-grid gap-2">
                    <form action="{{ route(userside() .'.other-inflows.submit', ['status' => 'active', 'cipher' => encrypt($period->code)]) }}" method="POST">
                      @csrf
                      <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-outline-primary mb-1">
                          <i class="ti ti-device-floppy icon"></i> 
                          <span>Mark as Save</span>
                        </button>
                      </div>
                    </form>
                  </div>
                </div>
              @endif

            </div>
          </div>
        @endif

        {{-- @include('_partials.multiple-uploads', [
          'folder' => 'Inflows',
          'model' => $period
        ]) --}}

      <!-- Attach Category -->
      @livewire('core.category.attach-card', ['module' => $period])

        @can('print other-inflows')
          @include('_particles.print-doc', ['routePrefix' => 'other-inflows', 'cipher' => $cipher])
        @endcan
        @include('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Other Inflow'])
      </div>
    </div>
  </div>
@endsection


@section('vendor-scripts')
<script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
<script src="{{ asset('doi/js/scripts/functions/doc-dynamic-text.js') }}"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
<script type="text/javascript">
  $("#project_id").select2({
    dropdownAutoWidth: true,
    width: '100%'
  });
</script>
@endsection
