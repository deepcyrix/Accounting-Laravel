@extends('_layouts.portal')

@section('title', 'Budget Allocation Details')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/forms/uploader.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link href="{{asset('doi/css/styles/forms/form-elements.css')}}" rel="stylesheet"/>
@include('_partials.solarform-style')
@endsection

@section('content')
<div class="container-fluid px-4">
  <div class="row">
    <div class="col-lg-9 mb-3">
      <!-- statuses -->
      <div class="row m-0 p-0 no-print">
        <div class="col-12 text-center">
          {{-- @include('_partials.activity-steps', ['steps' => $steps, 'model' => $allocation]) --}}
        </div>
      </div>
      <!-- /statuses -->
      <div class="card card-lg">
        <div class="card-body p-3">
          <div class="row">
            <div class="col-4">
            </div>
            <div class="col-5"></div>
            <div class="col-3">
              <img id="client_logo" src="{{ getPrimeFile($org->logo) }}" style='height: 100%; width: 100%; object-fit: contain'>
            </div>
          </div>
          <div class="row">
            <div class="col-3">
            </div>
            <div class="col-6 text-center">
              <h1 style="font-weight:800">BUDGET ALLOCATION FORM</h1>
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
                {{-- <input type="hidden" name="prf_no" value="{{ $prf_no }}"> --}}
                <strong class="trlabel">PRF No. <u>{{ $allocation->code }}</u></strong>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-1"></div>
            <div class="col-10">
              <div class="card-table table-responsive">
                <table class="table table-bordered table-vcenter" style="border-color:black;">
                  <tbody>
                    <tr>
                      <td class="col-4 trlabel ps-2">Requested By:</td>
                      <td class="col-8 ps-2">
                        <span>{{ $allocation->requestor }}</span>
                      </td>
                    </tr>
                    <tr>
                      <td class="col-4 trlabel ps-2">Request Date:</td>
                      <td class="col-8 p-1">
                        <span>{{ date('M d, Y', strtotime($allocation->request_date)) }}</span>
                      </td>
                    </tr>
                    <tr>
                      <td class="col-4 trlabel ps-2">Approximate Date:</td>
                      <td class="col-8 p-1">
                        <span>{{ date('M d, Y', strtotime($allocation->approx_date)) }}</span>
                      </td>
                    </tr>
                    <tr>
                      <td class="col-4 trlabel ps-2">Purpose of Request:</td>
                      <td class="col-8 ps-2">
                        <span>{{ $allocation->purpose }}</span>
                      </td>
                    </tr>
                    <tr>
                      <td class="col-4 trlabel ps-2">Payee Name:<br><i class="trnorm"><small>(Who will receive the payment? i.e., Name on Check)</small></i></td>
                      <td class="col-8 ps-2">
                        <span>{{ $allocation->payee->entry }}</span>
                      </td>
                    </tr>
                    @switch($allocation->type)
                      @case('ca')
                        <tr>
                          <td class="col-4 trlabel ps-2">Total Amount Requested:</td>
                          <td class="col-8 p-2">
                            <div class="row">
                              <div class="col-5 fw-bold">Budget Item</div>
                              <div class="col-5 fw-bold">Purpose</div>
                              <div class="col-2 fw-bold text-end">Amount</div>
                            </div>
                            <hr class="m-0 mt-0">
                            @if($allocation->cashAdvance)
                            @foreach($allocation->cashAdvance->liquidations as $lq)
                            <div class="row">
                              <div class="col-5">{{ $lq->budget_item }}</div>
                              <div class="col-5">SD{{ $lq->purpose }}</div>
                              <div class="col-2 text-end">{{ monefy($lq->budget_amt) }}</div>
                            </div>
                            @endforeach
                            @endif
                            <hr class="m-0 mt-0">
                            <div class="row">
                              {{-- <div class="col-6"></div> --}}
                              <div class="col-9 fw-bold text-end">Total Amount Requested:</div>
                              <div class="col-3 text-end" style="border-bottom-style: double;">
                                {{ monefy($allocation->cashAdvance->budget_amt) }}
                              </div>
                            </div>
                          </td>
                        </tr>
                        @break
                      @case('pca')
                        <tr>
                          <td class="col-4 trlabel ps-2">Total Amount Requested:</td>
                          <td class="col-8 p-2">
                            <div class="row">
                              <div class="col-5 fw-bold">Budget Item</div>
                              <div class="col-5 fw-bold">Purpose</div>
                              <div class="col-2 fw-bold text-end">Amount</div>
                            </div>
                            <hr class="m-0 mt-0">
                            @if($allocation->projectCashAdvance)
                            @foreach($allocation->projectCashAdvance->liquidations as $lq)
                            <div class="row">
                              <div class="col-5">{{ $lq->budget_item }}</div>
                              <div class="col-5">SD{{ $lq->purpose }}</div>
                              <div class="col-2 text-end">{{ monefy($lq->budget_amt) }}</div>
                            </div>
                            @endforeach
                            @endif
                            <hr class="m-0 mt-0">
                            <div class="row">
                              {{-- <div class="col-6"></div> --}}
                              <div class="col-9 fw-bold text-end">Total Amount Requested:</div>
                              @if($allocation->projectCashAdvance)
                              <div class="col-3 text-end" style="border-bottom-style: double;">
                                {{ monefy($allocation->projectCashAdvance->budget_amt) }}
                              </div>
                              @endif
                            </div>
                          </td>
                        </tr>
                        @break
                      @default
                        <tr>
                          <td class="col-4 trlabel ps-2">Expense Description and Breakdown:<br><i class="trnorm">(as applicable)</i></td>
                          <td class="col-8 m-0 pb-0 pt-0">
                            <div class="row">
                              <div class="col-6 fw-bold">Budget Item</div>
                              <div class="col-3 fw-bold">SD ID</div>
                              <div class="col-3 fw-bold text-end">Amount</div>
                            </div>
                            <hr class="m-0 mt-0">
                            @foreach($allocation->allocationItems as $pri)
                            <div class="row">
                              <div class="col-6">{{ $pri->budget_item }}</div>
                              <div class="col-3">SD{{ $pri->code }}</div>
                              <div class="col-3 text-end">{{ monefy($pri->budget_amt) }}</div>
                            </div>
                            @endforeach
                            <hr class="m-0 mt-0">
                            <div class="row">
                              {{-- <div class="col-6"></div> --}}
                              <div class="col-9 fw-bold text-end">Total Amount Requested:</div>
                              <div class="col-3 text-end" style="border-bottom-style: double;">
                                {{ monefy($allocation->total_amt) }}

                              </div>
                            </div>
                          </td>
                        </tr>
                        @break
                    @endswitch
                    <tr>
                      <td class="col-4 trlabel ps-2">Notes:<br><i class="trnorm">(add bank details, etc.)</i></td>
                      <td class="col-8 p-1">
                        {{ $allocation->notes }}
                      </td>
                    </tr>
                    <tr>
                      <td class="col-4 trlabel ps-2">Project/Client Name:</td>
                      <td class="col-8 p-1">
                        {{ $allocation->project->name }} /{{ $org->name }}
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="col-1"></div>
          </div>

          <div class="row mb-3">
            <div class="col-1"></div>
            <div class="col-10">
              <table class="table table-borderless">
                <tr>
                  <td class="block p-2">
                    <table>
                      <tr>
                        <td>
                          <label class="form-label">Prepared By:</label>
                          <strong>{{ $allocation->creator->full_name }}</strong>
                        </td>
                      </tr>
                    </table>
                  </td>
                  <td class="block p-2">
                    <table>
                      <tr>
                        <td>
                          <label class="form-label">Certified Correct By: </label>
                          {{-- @if($allocation->reviewed_date)
                          <strong>{{ $allocation->reviewer->full_name }}</strong>
                          @endif --}}
                        </td>
                      </tr>
                    </table>
                  </td>
                  <td class="block p-2">
                    <table>
                      <tr>
                        {{-- <td>
                          @if($allocation->approved_date)
                          <label class="form-label">Approved By: </label>
                          <strong>{{ $allocation->approver->full_name }}</strong>
                          @endif
                          @if($allocation->rejected_date)
                          <label class="form-label">Rejected By: </label>
                          <strong>{{ $allocation->approver->full_name }}</strong>
                          @endif
                        </td> --}}
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>
            </div>
            <div class="col-1"></div>
          </div>
        </div>
      </div>
    </div>
    
    <div class="col-lg-3 no-print">
      <!-- status CTA switcher -->
      {{-- @switch($allocation->status)
        @case($allocation->status)
          @include('portal.outflows._particles.allocation-'.$allocation->status, ['allocation' => $allocation])
          @break
      @endswitch --}}

      {{-- @if($allocation->type == 'ca')
        @include('portal.outflows._particles.related-ca', ['ca' => $allocation->cashAdvance])
      @endif

      @if($allocation->type == 'pca')
        @include('portal.outflows._particles.related-pca', ['pca' => $allocation->projectCashAdvance])
      @endif --}}

      @if($allocation->status == 'submitted')
        @include('_particles.upload-file', [
          'url' => route('portal.budget-allocations.upload', $cipher),
          'entity' => 'Budget Allocation'
        ])
      @endif

      @if($allocation->hasFormFile())
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <div class="d-grid gap-2">
                <span class="text-center">
                    <a href="{{ route('core.media-files.retrieve', $allocation->uuid) }}" target="_blank"><i class="ti ti-external-link icon me-1"></i>View uploaded Form File</a>
                    <hr>
                    <div class="form-label">Supporting Files</div>
                    @foreach($allocation->attachments as $file)
                      @if($file->type == 'sf')
                        <a href="{{ route('deep.media-files.retrieve', $file->uuid) }}"
                          target="_blank"><i class="ti ti-external-link icon me-1"></i>View {{$file->name}}</a>
                          <br>
                      @endif  
                    @endforeach  
                </span>
              </div>
            </div>
          </div>
        @endif

      <div class="card border-0 mb-3">
        <div class="card-body row m-1">
          <div class="col-12">
            <div class="d-grid gap-2">
              <div class="mt-1">
                <div class="form-label">Multiple Upload</div>
              </div>
              <a href="{{ route('core.media-files.index', 
              ['folder'=>'Outflows','model'=> class_basename($allocation),
              'id' => vaultin($allocation->code)]) }}" 
              class="btn btn-primary">Upload</a>
            </div>
          </div>
        </div>
      </div>

      @if($allocation->status != 'draft')
        @include('_particles.print-doc')
      @endif

      <h3>Document Activity</h3>
      <div class="card">
        <div class="card-body">
          @include('_partials.activity-log', ['activities' => $activities, 'entity' => ' Budget Allocation'])
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('vendor-scripts')
<script src="{{ asset('doi/js/vendors/jQuery.print.min.js') }}"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
@endsection

@section('page-scripts')
<script type="text/javascript">
  $('#btn-doc-print').click(function() {
    docprint();
  });
  function docprint(){
    $("#form-printable").print({
      addGlobalStyles : true,
      stylesheet : null,
      rejectWindow : true,
      noPrintSelector : ".no-print",
      iframe : true,
      append : null,
      prepend : null,
      title: '{{ 'BA'.$org->code .' '.$org->name }}',
    });
  }
</script>
@endsection