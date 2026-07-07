@extends('_layouts.portal')

@section('title', 'Other Inflow Details')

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
            $ot->latestStatus->name !== 'Draft'
          )
          <!-- Journal Entry Manage -->
          <div class="row">
            <div class="col-12 mb-3">
              @include('_partials.journal-entry-button',[
                'url' => route('portal.journal-entries.documentIndex', [
                  'model' => encrypt(\App\Models\Inflows\OtherInflow::class), 
                  'id' => encrypt($ot->code), 
                ])
              ])
            </div>
          </div>
        @endif
        <!-- statuses -->
        <div class="row">
          <div class="col-12 text-center px-2">
            @include('_partials.steps', ['statuses' => $statuses, 'model' => $ot])
          </div>
        </div>
        <!-- /statuses -->
        @include('portal.inflows.other-inflows.document')
      </div>

      <div class="col-lg-3">
        <div class="alert-container d-flex justify-content-end p-0 m-0" id="alert-con">
          @include('_partials.error-alert')
          @include('_partials.warning-alert')
          @include('_partials.danger-alert')
          @include('_partials.info-alert')
        </div>

        @if ($ot->bankTransactions->count() > 0)
          @include('_particles.related-bank-recons', [
            'module' => 'other-inflows', 
            'cipher' => $cipher,
            'bankTransactions' => $ot->bankTransactions
          ])
        @endif

        @if($ot->latestStatus->name == 'Active')
          {{-- @include('_partials.forms.file-upload', [
              'url' => route('portal.other-inflows.upload', ['status' => 'received', 'cipher' => encrypt($ot->code)]),
              'entity' => 'Other Inflow',
              'hasDate' => true
            ]) --}}

          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <div class="fs-3 text-primary">
                Reconcile to a Bank Transaction. <br>
                <a href="{{ route('portal.bank-transactions.index') }}" target="_blank">
                  <i class="ti ti-external-link icon"></i> Click Here
                </a>
              </div>
            </div>
          </div>
        @endif

        @if($ot->latestStatus->name == 'Draft')
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <div class="fs-3 text-primary">
                Please set this period as save first.
              </div>
            </div>
          </div>
        @endif
        @if ($ot->otherInflowPeriod)
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <div class="col-12">
                <div class="fs-3">Related Period No.:</div>
                <div class="fs-3">
                  <a href="{{ route("portal.other-inflows.showPeriod", encrypt($ot->otherInflowPeriod->code)) }}">
                  <i class="ti ti-external-link me-1"></i>{{ $ot->otherInflowPeriod->code }}</a><br>
                  < {{ $ot->otherInflowPeriod->creator->full_name }} >: {{ format2Dec($ot->otherInflowPeriod->grand_total) }}
                </div>
              </div>
            </div>
          </div>
        @endif

        @include('_partials.multiple-uploads', [
          'folder' => 'Inflows',
          'model' => $ot,
          'hasDate' => true
        ])

        <!-- Attach Category -->
        @livewire('core.category.attach-card', ['module' => $ot])

        @can('print other-inflows')
          @include('_particles.print-doc', ['routePrefix' => 'other-inflows', 'cipher' => $cipher, 'optionsEnable' => false])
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
