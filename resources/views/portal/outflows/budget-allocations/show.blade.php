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
        $allocation->latestStatus->name !== 'Draft'
      )
        <div class="row">
          <div class="col-12 mb-3">
            @include('_partials.journal-entry-button',[
              'url' => route('portal.journal-entries.documentIndex', [
                'model' => encrypt(\App\Models\Outflows\BudgetAllocation::class), 
                'id' => encrypt($allocation->code), 
              ])
            ])
          </div>
        </div>
      @endif

      <!-- statuses -->
      <div class="row">
        <div class="col-12 text-center px-2">
          @include('_partials.steps', ['statuses' => $statuses, 'model' => $allocation])
        </div>
      </div>
      <!-- /statuses -->
      @include('portal.outflows.budget-allocations.document')
    </div>
    <div class="col-md-12 col-lg-3">
      <div class="alert-container d-flex justify-content-end p-0 m-0" id="alert-con">
        @include('_partials.error-alert')
        @include('_partials.warning-alert')
        @include('_partials.danger-alert')
        @include('_partials.info-alert')
      </div>

      <div class="col-md-6 col-lg-12">
        @livewire('banking.bank-recon.recon-list-card',[
          'model' => $allocation,
        ])
      </div>
      <div class="col-md-6 col-lg-12">

        {{-- @if($allocation->latestStatus->name == 'Active')
          @can('approver budget-allocations')
            @include('_partials.forms.file-upload', [
              // 'url' => route('portal.budget-allocations.upload', $cipher),
              'entity' => 'Budget Allocation',
              'approveUrl' => route(userSide().'.budget-allocations.approve', ['status' => 'processed','cipher' =>$cipher]),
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
        @if($allocation->latestStatus->name == 'Draft')
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <div class="fs-3 text-primary">
                Please set this period as approved first.
              </div>
            </div>
          </div>
        @endif
        @if ($allocation->budgetAllocationPeriod)
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <div class="col-12">
                <div class="fs-3">Related Period No.:</div>
                <div class="fs-3">
                  <a href="{{ route("portal.budget-allocations.showPeriod", encrypt($allocation->budgetAllocationPeriod->code)) }}">
                  <i class="ti ti-external-link me-1"></i>{{ $allocation->budgetAllocationPeriod->code }}</a><br>
                  < {{ $allocation->budgetAllocationPeriod->creator->full_name }} >: {{ format2Dec($allocation->budgetAllocationPeriod->grand_total) }}
                </div>
              </div>
            </div>
          </div>
        @endif

        @if (
          // $allocation->latestStatus->name == 'Payment Request Initiated' 
          // && 
          $allocation->paymentRequests->count() > 0)
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <div class="col-12">
                <div class="fs-3">Related PRF No.:</div>
                <div class="list-group list-group-flush list-group-hoverable">
                  @foreach ($allocation->paymentRequests as $payment_request)
                    <div class="list-group-item">
                      <div class="row align-items-center">
                        <div class="col-auto"><span class="badge"></span></div>
                        <div class="col text-truncate">
                          <a href="{{ route("portal.payment-requests.show", encrypt($payment_request->code)) }}" target="_blank">
                            <i class="ti ti-external-link me-1"></i>{{ $payment_request->code }}
                          </a>
                          <small class="d-block text-muted text-truncate mt-n1">Allocated Amount:</small>
                          <h4 class="d-block text-muted text-truncate mt-n1">{{ decimy($payment_request->pivot->amount) }}</h4>
                        </div>
                      </div>
                    </div>
                  @endforeach
                </div>
              </div>
            </div>
          </div>
        @endif
        
        @if ($allocation->bankTransactions->count() > 0)
          @include('_particles.related-bank-recons', [
            'module' => 'budget-allocations', 
            'cipher' => $cipher,
            'bankTransactions' => $allocation->bankTransactions
          ])
        @endif

        @if ($allocation->latestStatus->name == 'Active')
          @if ($allocation->bankTransactions->count() == 0)
            @include('_partials.forms.prf-attach', [
              'entry' => $allocation,
              'mop' => 'Budget Allocation',
              'model_type' => encrypt("BudgetAllocation"),
              'paymentRequests' => $paymentRequests,
              'isCustomAmount' => true,
              'isManyToMany' => true
            ])
          @endif

          @if ($allocation->bankTransactions->count() == 0 && $allocation->paymentRequests->count() == 0)
            <div class="hr-text">Or</div>
          @endif

          @if ($allocation->paymentRequests->count() == 0)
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
          
        @endif

        @include('_partials.multiple-uploads', [
          'folder' => 'Outflows',
          'model' => $allocation
        ])

        <!-- Attach Category -->
        @livewire('core.category.attach-card', ['module' => $allocation])

        @can('print budget-allocations')
          @include('_particles.print-doc', ['routePrefix' => 'budget-allocations', 'cipher' => $cipher, 'optionsEnable' => false])
        @endcan
        @include('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Budget Allocation'])
      </div>
    </div>
  </div>
</div>
@endsection

@section('vendor-scripts')
@include('_partials.amount-masking-js')
@endsection

@section('page-scripts')
@include('_partials.validation-js')
  <script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
  <script src="{{ asset('doi/js/scripts/functions/doc-dynamic-text.js') }}"></script>
@endsection
