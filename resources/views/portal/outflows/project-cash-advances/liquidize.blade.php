@extends('_layouts.portal')

@section('title', 'Manage Project Liquidation Items')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<style type="text/css">
  input::-webkit-outer-spin-button,
  input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }

  /* Firefox */
  input[type=number] {
    -moz-appearance: textfield;
  }
  /*input{}*/
  input {
    height:40px;
    /*padding: 0;*/
    margin-bottom: 2px;
    /*outline: 0;*/
    border-width: 1px;
    border-color: gray;
  }
  input:focus {
    border-color: #1ea1f1;
    border-width: 1px;
  }
  /*input {height:30px;border:0;outline:0;}
  input:focus {outline:none!important;}*/
  textarea {
    width: 314px;
    height: 100px;
  }
  .trlabel {
    text-align: left;
    font-weight: 800;
    font-size: 16px;
  }
  .trstrong {
    text-align: left;
    font-weight: 500;
    font-size: 15px;
  }
  .trline {
    text-align: left;
    font-weight: 500;
    font-size: 16px;
  }
  .trnorm {
    line-height: -10px;
    font-weight: 400;
  }
  .trhead {
    text-align: center;
    font-weight: 600;
    font-size: 16px;
  }
  .cb-custom{
    width: 18px !important;
    height: 18px !important;
    background-size: 18px !important;
    border-width: 4px !important;
    border-radius: 0px !important;
  }
  #organization_logo{
    max-width: 200px;
    width: auto;
    height: auto;
    max-height: 75px
  }
  .alert-container .alert{
    width: 100%;
  }
</style>
@endsection

@section('content')

  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <!-- statuses -->
        <div class="row m-0 p-0">
          <div class="col-12 text-center">
          </div>
        </div>
        <!-- /statuses -->
        <div class="card card-lg">
          <div class="card-body p-3" id="form-printable">
            @include('_partials.displays.org-info', ['organization' => $organization])

            <!-- Details -->
            <div class="row">
              <div class="col-3">
              </div>
              <div class="col-6 text-center">
                <h1 style="font-weight:800">PROJECT CASH ADVANCE FORM</h1>
              </div>
              <div class="col-3">
              </div>
            </div>
            <div class="row">
              <div class="col-4">
              </div>
              <div class="col-4">
              </div>
              <div class="col-4 text-right">
                 <strong class="trlabel">CALF No. {{ $advanceEntry->code }}</strong>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-1"></div>
              <div class="col-10">
                <div class="card-table table-responsive">
                  <table class="table table-bordered table-vcenter" style="border-color:black;">
                    <tbody>
                      <tr>
                        <td class="col-4 trlabel ps-2">Project Name:</td>
                        <td class="col-8 p-1">
                          {{ $advanceEntry->project?->name }}
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Requested By:</td>
                        <td class="col-8 p-1">
                          {{ $advanceEntry->requestor }}
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Request Date:</td>
                        <td class="col-8 p-1">
                          {{ date('M d, Y', strtotime($advanceEntry->request_date)) }}
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Purpose:</td>
                        <td class="col-8 p-1">
                          {{ $advanceEntry->purpose }}
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Budget Amount:</td>
                        <td class="col-8 p-1">
                          {{ monefy($advanceEntry->budget_amt, getDocSymbol($advanceEntry)) }}
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-1"></div>
            </div>

            <hr>
            <!-- Liquidation Form -->
              @livewire('outflows.project-cash-advance.liquidation-breakdown-input', [
                'projectCashAdvance' => $advanceEntry,
                'budget_amount_from_entry' => $advanceEntry->budget_amt,
                // 'total_actual' => $advanceEntry->actual_amt,
              ])

          </div>
        </div>
      </div>

      <div class="col-lg-3">
        <div class="alert-container p-0" id="alert-con">
          @include('_partials.error-alert')
          @include('_partials.warning-alert')
          @include('_partials.danger-alert')
          @include('_partials.info-alert')
        </div>
        <div class="card border-0 mb-3">
          <div class="card-body row m-1">
            <form 
              id="liquidation-form"
              action="{{ route('portal.project-liquidations.submit', encrypt($advanceEntry->id)) }}" 
              method="POST">
              @csrf
              <div class="d-grid gap-2 mb-3">
                <button type="submit" id="approve-entry-btn" class="btn btn-primary mb-1">
                  <i class="ti ti-send icon me-1"></i> Submit Liquidation
                </button>
              </div>
              <div class="d-grid gap-2">
                <a href="{{ route('portal.project-cash-advances.show', encrypt($advanceEntry->code)) }}" class="btn btn-outline-secondary">
                  <i class="ti ti-arrow-left icon me-1"></i> Go back
                </a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('modals')
  @include('_partials.modals.repeater-delete')
@endsection

@section('vendor-scripts')
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.amount-masking-repeater-js')
<script>
  $('#lq-submit').click(function() {
    alert('sample');
    document.getElementById('liquidation-form').dispatchEvent(new Event('submit'));
  });
</script>
@endsection
