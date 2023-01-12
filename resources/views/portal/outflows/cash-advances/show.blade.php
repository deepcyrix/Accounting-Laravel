@extends('_layouts.portal')

@section('title', 'Cash Advance Details')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/dropdown-tree.css') }}">
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<style type="text/css">
  /* Chrome, Safari, Edge, Opera */
  input::-webkit-outer-spin-button,
  input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }

  /* Firefox */
  input[type=number] {
    -moz-appearance: textfield;
  }
  
  input {
    height:40px;
    margin-bottom: 2px;
    border-width: 1px;
    border-color: gray;
  }
  input:focus {
    border-color: #1ea1f1;
    border-width: 1px;
  }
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
  /*@media print {*/
    /*.pagebreak {*/
      /*page-break-before: always;*/
    /*}*/
    /* page-break-after works, as well */
  /*}*/
</style>
@endsection

@section('content')
  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <!-- statuses -->
        <div class="row m-0 p-0">
          <div class="col-12 text-center">
            {{-- @include('portal.outflows._partials.ca-steps', ['ca' => $ca]) --}}
          </div>
        </div>
        <!-- /statuses -->
        <div class="card card-lg">
          <div class="card-body p-3" id="form-printable">
            <div class="row">
              <div class="col-4">
              </div>
              <div class="col-5"></div>
              <div class="col-3">
                <img id="client_logo" src="{{ getAwsFile($organization->logo) }}">
              </div>
            </div>
            <div class="row">
              <div class="col-3">
              </div>
              <div class="col-6 text-center">
                <h1 style="font-weight:800">CASH ADVANCE FORM</h1>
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
                 <strong class="trlabel">CALF No. {{ $ca->code }}</strong>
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
                        <td class="col-8 p-1">
                          {{ $ca->requestor }}
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Request Date:</td>
                        <td class="col-8 p-1">
                          {{ date('Y-m-d', strtotime($ca->request_date)) }}
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Purpose:</td>
                        <td class="col-8 p-1">
                          {{ $ca->purpose }}
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Budget Amount:</td>
                        <td class="col-8 p-1">
                          {{ monefy($ca->budget_amt) }}
                        </td>
                      </tr>
                      @if($ca->actual_amt > 0)
                        <tr>
                          <td class="col-4 trlabel ps-2">Actual Amount:</td>
                          <td class="col-8 p-1">
                            {{ monefy($ca->actual_amt) }}
                          </td>
                        </tr>
                        <tr>
                          <td class="col-4 trlabel ps-2">(Over)/Under:</td>
                          <td class="col-8 p-1">
                            @if($ca->variance_value < 0)
                              <span class="text-danger"><i class="ti ti-arrow-narrow-up me-1"></i>({{ monefy(abs($ca->variance_value)) }}) For Reimbursement</span>
                            @elseif($ca->variance_value > 0)
                              <span class="text-success"><i class="ti ti-arrow-narrow-down me-1"></i>({{ monefy(abs($ca->variance_value)) }}) For Return</span>
                            @else
                              -
                            @endif
                          </td>
                        </tr>
                      @endif
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-1"></div>
            </div>

            @if($ca->liquidations()->count() > 0 && $ca->actual_amt == null)
            <div id="liquidation-formx">
              <div class="row mt-3">
                <div class="col-3">
                </div>
                <div class="col-6 text-center">
                  <h1 style="font-weight:800">BUDGET BREAKDOWN</h1>
                </div>
                <div class="col-3">
                </div>
              </div>
              <div class="row mb-3">
                <div class="col-1"></div>
                <div class="col-10">
                  <div class="card-table table-responsive">
                    <table class="table table-bordered table-vcenter" style="border-color:black;">
                      <thead>
                        <tr>
                          {{-- <th>ID</th> --}}
                          <th>Budget Item</th>
                          <th>Budget Amount</th>
                          <th>Purpose</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($ca->liquidations as $lq)
                        <tr>
                          {{-- <td>{{ $lq->id }}</td> --}}
                          <td>{{ $lq->budget_item ?? '-' }}</td>
                          <td>{{ monefy($lq->budget_amt) }}</td>
                          <td>{{ $lq->purpose ?? '-' }}</td>
                        </tr>
                        @endforeach
                      </tbody>
                    </table>
                  </div>
                </div>
                <div class="col-1"></div>
              </div>
            </div>
            @endif
            @if($ca->actual_amt > 0)
              <div id="liquidation-form">
                <div class="row mt-3">
                  <div class="col-3">
                  </div>
                  <div class="col-6 text-center">
                    <h1 style="font-weight:800">LIQUIDATION BREAKDOWN</h1>
                  </div>
                  <div class="col-3">
                  </div>
                </div>
                <div class="row mb-3">
                  <div class="col-1"></div>
                  <div class="col-10">
                    <div class="card-table table-responsive">
                      <table class="table table-bordered table-vcenter" style="border-color:black;">
                        <tbody>
                          
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <div class="col-1"></div>
                </div>
                <div class="row mb-3">
                  <div class="col-1"></div>
                  <div class="col-10">
                    <div class="card-table table-responsive">
                      <table class="table table-bordered table-vcenter" style="border-color:black;">
                        <thead>
                          <tr>
                            {{-- <th>ID</th> --}}
                            <th style="background: #fff; color: #206bc4;">Budget Item</th>
                            <th style="background: #fff; color: #206bc4;">Purpose</th>
                            <th style="background: #fff; color: #206bc4;">Supplier</th>
                            <th style="background: #fff; color: #206bc4;">Date</th>
                            <th style="background: #fff; color: #206bc4;">Budget Amount</th>
                            <th style="background: #fff; color: #206bc4;">Actual Amount</th>
                            <th style="background: #fff; color: #206bc4;">(Over)/Under Budget</th>
                            <th style="background: #fff; color: #206bc4;">Ref No</th>
                            <th style="background: #fff; color: #206bc4;">File ID</th>
                            <th class="no-print" style="background: #fff; color: #206bc4;">File</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach($ca->liquidations as $lq)
                          <tr>
                            {{-- <td>{{ $lq->id }}</td> --}}
                            <td>{{ $lq->budget_item }}</td>
                            <td>{{ $lq->purpose }}</td>
                            <td>{{ $lq->supplier }}</td>
                            <td>{{ date('d-m-Y', strtotime($lq->date)) }}</td>
                            <td>{{ monefy($lq->budget_amt) }}</td>
                            <td>{{ monefy($lq->actual_amt) }}</td>
                            <td>
                              @if($lq->variance_value < 0)
                                <span class="text-danger"><i class="ti ti-arrow-narrow-up me-1"></i>({{ monefy(abs($lq->variance_value)) }})</span>
                              @elseif($lq->variance_value > 0)
                                <span class="text-success"><i class="ti ti-arrow-narrow-down me-1"></i>({{ monefy(abs($lq->variance_value)) }})</span>
                              @else
                                -
                              @endif
                            </td>
                            <td>{{ $lq->ref_no }}</td>
                            <td>SD{{ $lq->code }}</td>
                            <td class="no-print">
                              @if(is_null($lq->attachment))
                              -
                              @else
                              <a href="{{ route('portal.liquidations.retrieve', $lq->uuid) }}" target="_blank"><i class="ti ti-file-download"></i></a>
                              @endif
                            </td>
                          </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <div class="col-1"></div>
                </div>
                @if($ca->status == 'validated' || $ca->status == 'liquidated')
                <div class="row mt-3 pagebreak">
                  <div class="col-3">
                  </div>
                  <div class="col-6 text-center">
                    <h1 style="font-weight:800">CALF VALIDATION</h1>
                  </div>
                  <div class="col-3">
                  </div>
                </div>
                <div class="row mt-3 mb-3">
                  <div class="col-1"></div>
                  <div class="col-10">
                    <dl class="row mt-2">
                      @if($ca->variance_value < 0)
                        <dt class="col-sm-4 trline">Cash Reimbursed</dt>
                        <dd class="col-sm-8">{{ monefy($ca->reimbursement->cash_reimbursed) }}</dd>
                        <dt class="col-sm-4 trline">Reimbursed By</dt>
                        <dd class="col-sm-8">{{ $ca->reimbursement->reimbursed_by }}</dd>
                        <dt class="col-sm-4 trline">Reimbursed Date</dt>
                        <dd class="col-sm-8">{{ date('Y-m-d', strtotime($ca->reimbursement->reimbursed_date)) }}</dd>
                        <dt class="col-sm-4 trline">Variance</dt>
                        <dd class="col-sm-8">{{ monefy(abs($ca->reimbursement->variance_value)) }}</dd>
                      @else
                        <dt class="col-sm-4 trline">Cash Returned</dt>
                        <dd class="col-sm-8">{{ monefy($ca->cashReturn->cash_returned) }}</dd>
                        <dt class="col-sm-4 trline">Received By</dt>
                        <dd class="col-sm-8">{{ $ca->cashReturn->received_by }}</dd>
                        <dt class="col-sm-4 trline">Cash Returned Date</dt>
                        <dd class="col-sm-8">{{ date('Y-m-d', strtotime($ca->cashReturn->returned_date)) }}</dd>
                        <dt class="col-sm-4 trline">Variance</dt>
                        <dd class="col-sm-8">{{ monefy(abs($ca->cashReturn->variance_value)) }}</dd>
                      @endif
                    </dl>
                  </div>
                  <div class="col-1"></div>
                </div>
                @endif
                <div class="row mt-3 pagebreak">
                  <div class="col-3">
                  </div>
                  <div class="col-6 text-center">
                    <h1 style="font-weight:800">LIQUIDATION ATTACHMENTS</h1>
                  </div>
                  <div class="col-3">
                  </div>
                </div>
                <div class="row mt-3 mb-3">
                  <div class="col-1"></div>
                  <div class="col-10">
                  @foreach($ca->liquidations as $lq)
                    @if(!is_null($lq->attachment))
                      <h3>CA{{ $ca->code }}.{{ $ca->liquidations()->count() > 0? 'LQ'.$ca->code:'' }}.SD{{ $lq->code }}</h3>
                      <img src="{{ route('portal.liquidations.retrieve', $lq->uuid) }}">
                      @if(!$loop->last)
                      <hr class="mb-3 mt-1">
                      @endif
                    @endif
                  @endforeach
                  </div>
                  <div class="col-1"></div>
                </div>
              </div>
            @else
              <div class="row mb-3 no-print">
                <div class="col-1"></div>
                <div class="col-10">
                  {{-- No Official Liquidation Form associated with this cash advance entry.. --}}
                </div>
                <div class="col-1"></div>
              </div>
            @endif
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
                            <strong>{{ $ca->creator->full_name }}</strong>
                          </td>
                        </tr>
                      </table>
                    </td>
                    <td class="block p-2">
                      <table>
                        <tr>
                          <td>
                            <label class="form-label mb-4">Approved By: </label>
                            {{-- @if($ca->approved_date) --}}
                            <strong>{{ $ca->approved_by ?? '' }}</strong>
                            {{-- @endif --}}
                          </td>
                        </tr>
                      </table>
                    </td>
                    <td class="block p-2">
                      <table>
                        <tr>
                          <td>
                            <label class="form-label mb-4">Released By: </label>
                            {{-- @if($ca->released_date) --}}
                            <strong>{{ $ca->released_by ?? '' }}</strong>
                            {{-- @endif --}}
                          </td>
                        </tr>
                      </table>
                    </td>
                    <td class="block p-2">
                      <table>
                        <tr>
                          <td>
                            <label class="form-label mb-4">Validated By: </label>
                            {{-- @if($ca->validated_date) --}}
                            <strong>{{ $ca->validated_by ?? '' }}</strong>
                            {{-- @endif --}}
                          </td>
                        </tr>
                      </table>
                    </td>
                    <td class="block p-2">
                      <table>
                        <tr>
                          <td>
                            <label class="form-label mb-4">Liquidated By: </label>
                            {{-- @if($ca->liquidated_date) --}}
                            <strong>{{ $ca->liquidated_by ?? '' }}</strong>
                            {{-- @endif --}}
                          </td>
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
      
      <div class="col-lg-3">
        <!-- status CTA switcher -->
        {{-- @switch($ca->status)
          @case($ca->status)
            @include('_particles.outflows.ca-'.$ca->status, ['ca' => $ca])
            @break
        @endswitch --}}

        @if($ca->status == 'draft')
          @include('_particles.outflows.ca-draft-cta')
        @endif

        @if($ca->status == 'submitted')
          @include('_particles.create-prf', [
            'ca' => $ca
          ])
          @include('_particles.outflows.ca-submitted-cta')
        @endif

        @include('_particles.attach-tags')

        @if($ca->status == 'uploaded')
          @include('_particles.outflows.ca-uploaded-cta')
        @endif

        @if($ca->payment_request_id)
          @include('_particles.related-prf', ['pr' => $ca->paymentRequest])
        @endif

        @if($ca->status != 'draft')
          @include('_particles.print-doc')
        @endif

        <h3>Document Activity</h3>
        <div class="card">
          <div class="card-body">
            {{-- @include('portal.outflows._partials.ca-activity', ['ca' => $ca]) --}}
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('vendor-scripts')
<script src="{{ asset('doi/js/scripts/forms/dropdown-tree.js') }}"></script>
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
<script src="{{ asset('doi/js/vendors/jQuery.print.min.js') }}"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
@endsection

@section('page-scripts')
<script type="text/javascript">
  $(".prselect").select2({
    dropdownAutoWidth: true,
    width: '100%'
  });
  // Select2 Client with Logo
  $(".approverselect").select2({
    templateResult: formatResult,
    templateSelection: formatSelect,
    dropdownAutoWidth: true,
    width: '100%'
  });
  function formatSelect (avatar) {
    if (!avatar.id) {
      return avatar.text;
    }

    var clientlogo = avatar.element.dataset.logo;
    var $avatar = $(`<span class="d-flex align-items-center"><img src="` +clientlogo +`" class="avatar avatar-xs me-2" /> `+avatar.text+` </span>`);
    return $avatar;
  };
  function formatResult (avatar) {
    if (!avatar.id) {
      return avatar.text;
    }
    var clientlogo = avatar.element.dataset.logo;
    var $avatar = $(`<span class="d-flex align-items-center"><img src="` +clientlogo +`" class="avatar avatar-xs me-2" /> `+avatar.text+` </span>`);
    return $avatar;
  };
</script>
<script type="text/javascript">
  function docprint(){
    $("#form-printable").print({
      addGlobalStyles : true,
      stylesheet : null,
      rejectWindow : true,
      noPrintSelector : ".no-print",
      iframe : true,
      append : null,
      prepend : null,
      title: '{{ 'CA'.$organization->code .' '.$organization->name }}',
    });
  }
</script>
<script type="text/javascript">
  var SampleJSONData = [
    {
        id: 0,
        title: 'Horse'
    }, {
        id: 1,
        title: 'Birds',
        isSelectable: false,
        subs: [
            {
                id: 10,
                title: 'Pigeon',
                isSelectable: false
            }, {
                id: 11,
                title: 'Parrot'
            }, {
                id: 12,
                title: 'Owl'
            }, {
                id: 13,
                title: 'Falcon'
            }
        ]
    }, {
        id: 2,
        title: 'Rabbit'
    }, {
        id: 3,
        title: 'Fox'
    }, {
        id: 5,
        title: 'Cats',
        subs: [
            {
                id: 50,
                title: 'Kitty'
            }, {
                id: 51,
                title: 'Bigs',
                subs: [
                    {
                        id: 510,
                        title: 'Cheetah'
                    }, {
                        id: 511,
                        title: 'Jaguar'
                    }, {
                        id: 512,
                        title: 'Leopard'
                    }
                ]
            }
        ]
    }, {
        id: 6,
        title: 'Fish'
    }
  ];
  var SampleJSONData2 = [
      {
        id: 1,
        title: 'Four Wheels',
      subs: [
        {
          id: 10,
          title: 'Car'
        }, {
          id: 11,
          title: 'Truck'
        }, {
          id: 12,
          title: 'Transporter'
        }, {
          id: 13,
          title: 'Dozer'
        }
      ]
      }, {
        id: 2,
        title: 'Two Wheels',
        subs: [
          {
            id: 20,
            title: 'Cycle'
          }, {
            id: 21,
            title: 'Motorbike'
          }, {
            id: 22,
            title: 'Scooter'
          }
        ]
      }, {
        id: 2,
        title: 'Van'
      }, {
        id: 3,
        title: 'Bus'
      }
  ];
  jQuery(document).ready(function($) {
      comboTree3 = $('#justAnInputBox1').comboTree({
        source : SampleJSONData,
        isMultiple: true,
        cascadeSelect: true,
        collapse: false
      });
      comboTree3.setSource(SampleJSONData2);
  });
</script>
@endsection