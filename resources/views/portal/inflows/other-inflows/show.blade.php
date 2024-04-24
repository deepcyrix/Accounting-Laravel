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
</style>
@endsection

@section('content')
  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <div class="card card-lg">
          <div class="card-body p-3" id="form-printable">
            @include('_partials.displays.org-info', ['organization' => $organization])
            <div class="row">
              <div class="col-3">
              </div>
              <div class="col-6 text-center">
                <h1 style="font-weight:800">OTHER INFLOW</h1>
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
                 <strong class="trlabel">OT No. {{ $ot->code }}</strong>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-1"></div>
              <div class="col-10">
                <div class="card-table">
                  <table class="table table-bordered table-vcenter" style="border-color:black;">
                    <tbody>
                      <tr>
                        <td class="col-4 trlabel ps-2">Project:</td>
                        <td class="col-8 p-1">
                          {{ $ot->project?->name }}
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Customer:</td>
                        <td class="col-8 p-1">
                          {{ $ot->customer?->entry ?? '-' }}
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Description:</td>
                        <td class="col-8 p-1">
                          {{ $ot->description }}
                        </td>
                      </tr>
                      @if($ot->frequency == 'onetime')
                      <tr>
                        <td class="col-4 trlabel ps-2">Expected Date:</td>
                        <td class="col-8 p-1">
                          {{ date('M d, Y', strtotime($ot->expected_date)) }}
                        </td>
                      </tr>
                      @else
                      <tr>
                        <td class="col-4 trlabel ps-2">Applicable Period:</td>
                        <td class="col-8 p-1">
                          {{ date('M d, Y', strtotime($ot->start_date)) }} -
                          {{ date('M d, Y', strtotime($ot->end_date)) }}
                        </td>
                      </tr>
                      @endif
                      <tr>
                        <td class="col-4 trlabel ps-2">Inflow Breakdown:</td>
                        <td class="col-8 p-1">
                          <div class="row">
                            <div class="col-6 fw-bold">Item</div>
                            <div class="col-3 fw-bold">SD ID</div>
                            <div class="col-3 fw-bold text-end">Amount</div>
                          </div>
                          <hr class="m-0 mt-0">
                          @foreach($ot->items as $pri)
                            <div class="row">
                              <div class="col-6">{{ $pri->inflow_item }}</div>
                              <div class="col-3">SD{{ $pri->code }}</div>
                              <div class="col-3 text-end">{{ monefy($pri->expected_amt, getDocSymbol($pri)) }}</div>
                            </div>
                          @endforeach
                          <hr class="m-0 mt-0">
                          <div class="row">
                            {{-- <div class="col-6"></div> --}}
                            <div class="col-9 fw-bold text-end">Total Amount Requested:</div>
                            <div class="col-3 text-end" style="border-bottom-style: double;">
                              {{ monefy($ot->total_expected_amt, getDocSymbol($ot)) }}
                            </div>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Frequency:</td>
                        <td class="col-8 p-1">
                          {{ ucfirst($ot->frequency) }}
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Notes:</td>
                        <td class="col-8 p-1">
                          {{ $ot->notes }}
                        </td>
                      </tr>
                      @if($ot->actual_amt > 0)
                        <tr>
                          <td class="col-4 trlabel ps-2">Actual Amount:</td>
                          <td class="col-8 p-1">
                            {{ monefy($ot->actual_amt, getDocSymbol($ot)) }}
                          </td>
                        </tr>
                      @endif
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-1"></div>
            </div>

            <div class="row mb-3 mt-4">
              <div class="col-1"></div>
              <div class="col-10">
                <table class="table table-borderless">
                  <tr>
                    <td class="block p-2">
                      <table>
                        <tr>
                          <td>
                            <label class="form-label mb-4">Prepared By:</label>
                            <strong>{{ $ot->creator?->full_name }}</strong>
                          </td>
                        </tr>
                      </table>
                    </td>
                    <td class="block p-2">
                      <table>
                        <tr>
                          <td>
                            <label class="form-label mb-4">Status: </label>
                            <strong>{{ ucfirst($ot->status) }}</strong>
                          </td>
                        </tr>
                      </table>
                    </td>
                    <td class="block p-2">
                      <table>
                        <tr>
                          <td>
                            <label class="form-label mb-4">Received date: </label>
                            <strong>{{ $ot->formattedReceivedDate }}</strong>
                          </td>
                        </tr>
                      </table>
                    </td>
                  </tr>
                </table>
              </div>
              <div class="col-1"></div>
            </div>

            <div class="row d-flex justify-content-center text-center">
              @include('_partials.signatories.show-page', ['entry' => $ot])
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-3">
        <div class="alert-container d-flex justify-content-end p-0 m-0" id="alert-con">
          @include('_partials.error-alert')
          @include('_partials.warning-alert')
          @include('_partials.danger-alert')
          @include('_partials.info-alert')
        </div>
        @if($ot->status == 'active')
          @include('_partials.forms.file-upload', [
            'url' => route('portal.other-inflows.upload',encrypt($ot->code)),
            'entity' => 'Other Inflow'
          ])
        @elseif ($ot->status == 'received' && $ot->received_date == null)
          @include('_partials.forms.mark-as-received', [
            'url' => route('portal.other-inflows.received',encrypt($ot->code)),
            'entity' => 'Other Inflow'
          ])
        @endif

        @if($ot->status == 'draft')
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <div class="col-12">
                <div class="d-grid gap-2">
                  <a href="{{ route('portal.other-inflows.edit', ['cipher' => encrypt($ot->code), 'type' => $ot->frequency]) }}"
                    class="btn btn-outline-primary mb-1 update-record">
                    <i class="ti ti-edit icon"></i>
                    <span>
                        Edit Entry
                    </span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        @endif

        @include('_partials.multiple-uploads', [
          'folder' => 'Inflows',
          'model' => $ot
        ])

        @can('print other-inflows')
          @include('_particles.print-doc')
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
