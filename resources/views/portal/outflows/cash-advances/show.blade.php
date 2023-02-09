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
@include('_partials.solarform-style')
@endsection

@section('content')
  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <!-- statuses -->
        <div class="row m-0 p-0">
          <div class="col-12 text-center">
            @include('_partials.activity-steps', ['steps' => $steps, 'model' => $ca])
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
                <img id="client_logo" src="{{ getPrimeFile($organization->logo) }}">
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
                          <td class="text-end">{{ monefy($lq->budget_amt) }}</td>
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
                @if($ca->reimbursemnt || $ca->cashReturn)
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
                            <strong>{{ $ca->released_by ?? '' }}</strong>
                          </td>
                        </tr>
                      </table>
                    </td>
                    <td class="block p-2">
                      <table>
                        <tr>
                          <td>
                            <label class="form-label mb-4">Validated By: </label>
                            <strong>{{ $ca->validated_by ?? '' }}</strong>
                          </td>
                        </tr>
                      </table>
                    </td>
                    <td class="block p-2">
                      <table>
                        <tr>
                          <td>
                            <label class="form-label mb-4">Liquidated By: </label>
                            <strong>{{ $ca->liquidated_by ?? '' }}</strong>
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
        @if($ca->status == 'draft')
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <div class="col-12">
                <div class="d-grid gap-2">
                  <a href="{{ route('portal.cash-advances.edit', vaultin($ca->code)) }}" class="btn btn-outline-primary mb-1"><i class="ti ti-edit icon"></i> <span>Edit Cash Advance</span></a>
                </div>
              </div>
            </div>
          </div>
          @if($ca->creator_id == auser()->id)
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <form action="{{ route('portal.cash-advances.submit', vaultin($ca->code)) }}" method="POST">
                @csrf
                <div class="d-grid gap-2">
                  <button type="submit" class="btn btn-success mb-1"><i class="ti ti-printer icon"></i> <span>Save For Printing</span></button>
                </div>
              </form>
            </div>
          </div>
          @endif
        @endif

        @if($ca->paymentRequest && $ca->paymentRequest->status == 'approved' && $ca->liquidations->whereNotNull('actual_amt')->count() > 0)
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <form action="{{ route('portal.cash-advances.submit', vaultin($ca->code)) }}" method="POST">
                @csrf
                <div class="d-grid gap-2">
                  <button type="submit" class="btn btn-outline-success mb-1"><i class="ti ti-lock-access icon"></i> <span>Close Status</span></button>
                </div>
              </form>
            </div>
          </div>
        @else
          @if($ca->status == 'uploaded')
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <label class="form-label">For Liquidation Requirements</label>
                @if($ca->paymentRequest)
                  @include('_particles.span-check', ['log' => 'Payment Request exists'])
                  @if($ca->paymentRequest->status != 'approved')
                    @include('_particles.span-x', ['log' => 'Payment Request is not yet closed'])
                    @switch($ca->paymentRequest->mop)
                      @case('cav')
                        @if($ca->paymentRequest->cashVoucher)
                          @include('_particles.span-check', ['log' => 'Related Cash Voucher exists'])
                          @if($ca->paymentRequest->cashVoucher->status == 'approved')
                            @include('_particles.span-x', ['log' => 'Related Cash Voucher is not closed'])
                          @else
                            @include('_particles.span-check', ['log' => 'Related Cash Voucher is closed'])
                          @endif
                        @else
                          @include('_particles.span-x', ['log' => 'Related Cash Voucher does not exist'])
                        @endif
                        @break
                      @case('chv')
                        @if($ca->paymentRequest->checkVoucher)
                          @include('_particles.span-check', ['log' => 'Related Check Voucher exists'])
                          @if($ca->paymentRequest->checkVoucher->status == 'approved')
                            @include('_particles.span-x', ['log' => 'Related Check Voucher is not closed'])
                          @else
                            @include('_particles.span-check', ['log' => 'Related Check Voucher is closed'])
                          @endif
                        @else
                          @include('_particles.span-x', ['log' => 'Related Check Voucher does not exist'])
                        @endif
                        @break
                      @case('pcv')
                        @if($ca->paymentRequest->pettyCashVoucher)
                          @include('_particles.span-check', ['log' => 'Related Petty Cash Voucher exists'])
                          @if($ca->paymentRequest->pettyCashVoucher->status == 'closed')
                            @include('_particles.span-x', ['log' => 'Related Petty Cash Voucher is not closed'])
                          @else
                            @include('_particles.span-check', ['log' => 'Related Petty Cash Voucher is closed'])
                          @endif
                        @else
                          @include('_particles.span-x', ['log' => 'Related Petty Cash Voucher does not exist'])
                        @endif
                        @break
                      @case('wt')
                        @if($pr->hasWtFile())
                          @include('_particles.span-check', ['log' => 'Bank/Wire Transfer file exists'])
                        @else
                          @include('_particles.span-x', ['log' => 'Bank/Wire Transfer file not found'])
                        @endif
                        @break
                    @endswitch
                  @else
                    @include('_particles.span-check', ['log' => 'Payment Request is closed'])
                  @endif
                @else
                  @include('_particles.span-x', ['log' => 'Payment Request does not exist'])
                @endif
                @if($ca->liquidations->whereNotNull('actual_amt')->count() > 0)
                  @include('_particles.span-check', ['log' => 'Liquidation items exist'])
                @else
                  @include('_particles.span-x', ['log' => 'Liquidation items do not exist'])
                @endif
              </div>
            </div>
          @endif
        @endif

        @if($ca->payment_request_id)
          @include('_particles.related-prf', ['pr' => $ca->paymentRequest])
        @else
          @if($ca->status == 'uploaded')
            @include('_particles.create-prf')
          @endif
        @endif

        @if($ca->status == 'submitted')
          @include('_particles.upload-file', [
            'url' => route('portal.cash-advances.upload', vaultin($ca->code)),
            'entity' => 'Cash Advance'
          ])
        @endif

        @if($ca->status == 'liquidated')
          @if($ca->reimbursement || $ca->cashReturn)
            @include('_particles.approve-entry', [
              'url' => route('portal.cash-advances.approve', vaultin($ca->code))
            ])
          @endif
          @include('_partials.cash-end', ['ca' => $ca])
        @endif

        {{-- @include('_particles.attach-tags') --}}

        @if($ca->status == 'uploaded')
          @if($ca->creator_id == auser()->id)
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <div class="d-grid gap-2">
                  @if($ca->paymentRequest && $ca->paymentRequest->status == 'approved')
                  <a href="{{ route('portal.cash-advances.liquidize', vaultin($ca->code)) }}" class="btn btn-outline-primary mb-1"><i class="ti ti-layout-grid-add icon"></i> <span>{{ $ca->status == 'liquidated'? 'Edit':'Attach' }} Liquidation</span>
                  </a>
                  @else
                  @endif

                  <span class="text-center">
                    <a href="{{ route('portal.media-files.retrieve', $ca->uuid) }}" target="_blank"><i class="ti ti-external-link icon me-1"></i>View uploaded PDF File</a>
                  </span>
                </div>
              </div>
            </div>
          @endif
        @endif

        @if($ca->status != 'draft')
          @include('_particles.print-doc')
        @endif

        <h3>Document Activity</h3>
        <div class="card">
          <div class="card-body">
            @include('_partials.activity-log', ['activities' => $activities, 'entity' => 'Cash Advance'])
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('vendor-scripts')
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
@endsection