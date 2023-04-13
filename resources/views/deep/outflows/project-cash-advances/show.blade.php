@extends('_layouts.deep')

@section('title', 'Project Cash Advance Details')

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
            @include('_partials.activity-steps', ['steps' => $steps, 'model' => $pca])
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
                <img id="client_logo" src="{{ getPrimeFile($org->logo) }}">
              </div>
            </div>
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
                 <strong class="trlabel">PCALF No. {{ $pca->code }}</strong>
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
                          {{ $pca->project->name }}
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Requested By:</td>
                        <td class="col-8 p-1">
                          {{ $pca->requestor }}
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Request Date:</td>
                        <td class="col-8 p-1">
                          {{ date('Y-m-d', strtotime($pca->request_date)) }}
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Purpose:</td>
                        <td class="col-8 p-1">
                          {{ $pca->purpose }}
                        </td>
                      </tr>
                      <tr>
                        <td class="col-4 trlabel ps-2">Budget Amount:</td>
                        <td class="col-8 p-1">
                          {{ monefy($pca->budget_amt) }}
                        </td>
                      </tr>
                      @if($pca->actual_amt > 0)
                        <tr>
                          <td class="col-4 trlabel ps-2">Actual Amount:</td>
                          <td class="col-8 p-1">
                            {{ monefy($pca->actual_amt) }}
                          </td>
                        </tr>
                        <tr>
                          <td class="col-4 trlabel ps-2">(Over)/Under:</td>
                          <td class="col-8 p-1">
                            @if($pca->variance_value < 0)
                              <span class="text-danger"><i class="ti ti-arrow-narrow-up me-1"></i>({{ monefy(abs($pca->variance_value)) }}) For Reimbursement</span>
                            @elseif($pca->variance_value > 0)
                              <span class="text-success"><i class="ti ti-arrow-narrow-down me-1"></i>({{ monefy(abs($pca->variance_value)) }}) For Return</span>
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

            @if($pca->liquidations()->count() > 0 && $pca->actual_amt == null)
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
                        @foreach($pca->liquidations as $lq)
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
            @if($pca->actual_amt > 0)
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
                      <ol>
                        @foreach($pca->liquidations as $lq)
                        <li>
                          <strong>Budget Item:</strong> {{ $lq->budget_item }}<br>
                          <strong>Purpose:</strong> {{ $lq->purpose }}<br>
                          <strong>Supplier:</strong> {{ $lq->supplier }}<br>
                          <strong>Date:</strong> {{ date('d-m-Y', strtotime($lq->date)) }}<br>
                          <strong>Budget Amount:</strong> {{ monefy($lq->budget_amt) }}<br>
                          <strong>Actual Amount:</strong> {{ monefy($lq->actual_amt) }}<br>
                          <strong>(Over)/Under Budget:</strong>
                          @if($lq->variance_value < 0)
                            <span class="text-danger"><i class="ti ti-arrow-narrow-up me-1"></i>({{ monefy(abs($lq->variance_value)) }})</span>
                          @elseif($lq->variance_value > 0)
                            <span class="text-success"><i class="ti ti-arrow-narrow-down me-1"></i>({{ monefy(abs($lq->variance_value)) }})</span>
                          @else
                            -
                          @endif
                          <br>
                          <strong>Ref No:</strong> {{ $lq->ref_no }}<br>
                          <strong>File ID:</strong> SD{{ $lq->code }}<br>
                          <strong>File:</strong>
                          @if(is_null($lq->attachment))
                            -
                          @else
                            <a href="{{ route('deep.liquidations.retrieve', $lq->uuid) }}" target="_blank"><i class="ti ti-file-download"></i></a>
                          @endif
                        </li>
                        @endforeach
                      </ol>

                      {{-- <table class="table table-bordered table-vcenter" style="border-color:black;">
                      <thead>
                        <tr>
                            <th style="background: #fff; color: #206bc4;">Budget Item, Purpose, and Supplier</th>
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
                        @foreach($pca->liquidations as $lq)
                        <tr>
                            <td>{{ $lq->budget_item }}, {{ $lq->purpose }}, {{ $lq->supplier }}</td>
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
                            <a href="{{ route('deep.project-liquidations.retrieve', $lq->uuid) }}" target="_blank"><i class="ti ti-file-download"></i></a>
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
                @if($pca->reimbursemnt || $pca->cashReturn)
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
                      @if($pca->variance_value < 0)
                        <dt class="col-sm-4 trline">Cash Reimbursed</dt>
                        <dd class="col-sm-8">{{ monefy($pca->reimbursement->cash_reimbursed) }}</dd>
                        <dt class="col-sm-4 trline">Reimbursed By</dt>
                        <dd class="col-sm-8">{{ $pca->reimbursement->reimbursed_by }}</dd>
                        <dt class="col-sm-4 trline">Reimbursed Date</dt>
                        <dd class="col-sm-8">{{ date('Y-m-d', strtotime($pca->reimbursement->reimbursed_date)) }}</dd>
                        <dt class="col-sm-4 trline">Variance</dt>
                        <dd class="col-sm-8">{{ monefy(abs($pca->reimbursement->variance_value)) }}</dd>
                      @else
                        <dt class="col-sm-4 trline">Cash Returned</dt>
                        <dd class="col-sm-8">{{ monefy($pca->cashReturn->cash_returned) }}</dd>
                        <dt class="col-sm-4 trline">Received By</dt>
                        <dd class="col-sm-8">{{ $pca->cashReturn->received_by }}</dd>
                        <dt class="col-sm-4 trline">Cash Returned Date</dt>
                        <dd class="col-sm-8">{{ date('Y-m-d', strtotime($pca->cashReturn->returned_date)) }}</dd>
                        <dt class="col-sm-4 trline">Variance</dt>
                        <dd class="col-sm-8">{{ monefy(abs($pca->cashReturn->variance_value)) }}</dd>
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
                  @foreach($pca->liquidations as $lq)
                    @if(!is_null($lq->attachments()->count() > 0))
                      <h3>PCA{{ $pca->code }}.{{ $pca->liquidations()->count() > 0? 'LQ'.$pca->code:'' }}.SD{{ $lq->code }}</h3>
                    @if(!$loop->last)
                    <hr class="mb-3 mt-1">
                    @endif
                      @foreach($lq->attachments as $atmt)
                      <img src="{{ route('deep.media-files.retrieveImg', $atmt->uuid) }}">
                    @endforeach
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
                  {{-- No Official Liquidation Form associated with this project cash advance entry.. --}}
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
                            <strong>{{ $pca->creator->full_name }}</strong>
                          </td>
                        </tr>
                      </table>
                    </td>
                    <td class="block p-2">
                      <table>
                        <tr>
                          <td>
                            <label class="form-label mb-4">Approved By: </label>
                            {{-- @if($pca->approved_date) --}}
                            <strong>{{ $pca->approved_by ?? '' }}</strong>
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
                            <strong>{{ $pca->released_by ?? '' }}</strong>
                          </td>
                        </tr>
                      </table>
                    </td>
                    <td class="block p-2">
                      <table>
                        <tr>
                          <td>
                            <label class="form-label mb-4">Validated By: </label>
                            <strong>{{ $pca->validated_by ?? '' }}</strong>
                          </td>
                        </tr>
                      </table>
                    </td>
                    <td class="block p-2">
                      <table>
                        <tr>
                          <td>
                            <label class="form-label mb-4">Liquidated By: </label>
                            <strong>{{ $pca->liquidated_by ?? '' }}</strong>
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
        @if($pca->status == 'draft')
          @include('_particles.outflows-cta.ca-draft', ['side' => 'deep','ca'=> $pca])
        @endif

        @if($pca->status == 'liquidated')
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <label class="form-label">For CALF Closing Requirements</label>
              @include('_particles.span-check', ['log' => 'Payment Request exists'])
              @if($pca->reimbursement || $pca->cashReturn)
                @include('_particles.span-check', ['log' => 'Cash Return/Reimbursement exists'])
              @else
                @include('_particles.span-x', ['log' => 'Cash Return/Reimbursement does not exist'])
              @endif
            </div>
          </div>
        @endif

        @if($pca->status == 'liquidated' && $pca->paymentRequest && $pca->paymentRequest->status == 'approved' && $pca->liquidations->whereNotNull('actual_amt')->count() > 0)
          @if($pca->reimbursement || $pca->cashReturn)
            @include('_particles.approve-entry', [
              'url' => route('deep.project-cash-advances.approve', $cipher)
            ])
          @endif
        @else
          @if($pca->status == 'uploaded')
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <label class="form-label">For Liquidation Requirements</label>
                @if($pca->paymentRequest)
                  @include('_particles.span-check', ['log' => 'Payment Request exists'])
                  @if($pca->paymentRequest->status != 'approved')
                    @include('_particles.span-x', ['log' => 'Payment Request is not yet closed'])
                    @include('_particles.outflows-cta.ca-switcher', ['ca' => $pca])
                  @else
                    @include('_particles.span-check', ['log' => 'Payment Request is closed'])
                    @include('_particles.outflows-cta.ca-switcher', ['ca' => $pca])
                  @endif
                @else
                  @include('_particles.span-x', ['log' => 'Payment Request does not exist'])
                @endif
              </div>
            </div>
          @endif
        @endif

        @if($pca->payment_request_id)
          @include('_particles.related-prf', [
            'side' => 'deep',
            'pr' => $pca->paymentRequest
          ])
        @else
          @if($pca->status == 'uploaded')
            @include('_particles.create-prf', ['side' => 'deep','ca'=>$pca])
          @endif
        @endif

        @if($pca->status == 'submitted')
          @include('_particles.upload-file', [
            'url' => route('deep.project-cash-advances.upload', $cipher),
            'entity' => 'Project Cash Advance'
          ])
        @endif

        @if($pca->status == 'liquidated')
          {{-- @if($pca->reimbursement || $pca->cashReturn)
            @include('_particles.approve-entry', [
              'url' => route('deep.project-cash-advances.approve', vaultin($pca->code))
            ])
          @else
        @endif --}}
          @include('_partials.cash-end', ['ca' => $pca, 'side' => 'deep'])
        @endif

        @if($pca->status == 'uploaded')
          @if($pca->creator_id == auser()->id)
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <div class="d-grid gap-2">
                  @if($pca->paymentRequest && $pca->paymentRequest->status == 'approved')
                  <a id="attach-liquidation-link" href="{{ route('deep.project-cash-advances.liquidize', $cipher) }}" class="btn btn-outline-primary mb-1"><i class="ti ti-layout-grid-add icon"></i> <span>{{ $pca->status == 'liquidated'? 'Edit':'Attach' }} Liquidation</span>
                  </a>
                  @else
                  @endif
                </div>
              </div>
            </div>
          @endif
        @endif

        @if($pca->hasFormFile())
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <div class="d-grid gap-2">
                <span class="text-center">
                  <a href="{{ route('deep.media-files.retrieve', $pca->uuid) }}" target="_blank"><i class="ti ti-external-link icon me-1"></i>View uploaded Form File</a>
                  <hr>
                  <div class="form-label">Supporting Files</div>
                  @foreach($pca->attachments as $file)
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

        @include('_particles.attach-tags')

        <div class="card border-0 mb-3">
          <div class="card-body row m-1">
            <div class="col-12">
              <div class="d-grid gap-2">
                <div class="mt-1">
                  <div class="form-label">Multiple Upload</div>
                </div>
                <a href="{{ route('core.media-files.index', 
                ['folder'=>'Outflows','model'=> class_basename($pca),
                'id' => vaultin($pca->code)]) }}" 
                class="btn btn-primary">Upload</a>
              </div>
            </div>
          </div>
        </div>

        @if($pca->status != 'draft')
          @include('_particles.print-doc')
        @endif

        <h3>Document Activity</h3>
        <div class="card">
          <div class="card-body">
            @include('_partials.activity-log', ['activities' => $activities, 'entity' => 'Project Cash Advance'])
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
      title: '{{ 'PCA'.$org->code .' '.$org->name }}',
    });
  }
</script>
@endsection