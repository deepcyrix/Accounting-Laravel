@extends('_layouts.deep')

@section('title', 'Cash Advance Details')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/dropdown-tree.css') }}">
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
@include('_partials.solarform-style')
@endsection

@section('content')
  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <!-- statuses -->
        <div class="row m-0 p-0">
          <div class="col-12 text-center">
            @include('_partials.displays.activity-steps', ['steps' => $steps, 'model' => $advanceEntry])
          </div>
        </div>
        <!-- /statuses -->
        <div class="card card-lg">
          <div class="card-body p-3" id="form-printable">
            @include('_partials.displays.org-info', ['organization' => $organization])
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
                          {{ monefy($advanceEntry->budget_amt) }}
                        </td>
                      </tr>
                      @if($advanceEntry->actual_amt > 0)
                        <tr>
                          <td class="col-4 trlabel ps-2">Actual Amount:</td>
                          <td class="col-8 p-1">
                            {{ monefy($advanceEntry->actual_amt) }}
                          </td>
                        </tr>
                        <tr>
                          <td class="col-4 trlabel ps-2">(Over)/Under:</td>
                          <td class="col-8 p-1">
                            @if($advanceEntry->variance_value < 0)
                              <span class="text-danger"><i class="ti ti-arrow-narrow-up me-1"></i>({{ monefy(abs($advanceEntry->variance_value)) }}) For Reimbursement</span>
                            @elseif($advanceEntry->variance_value > 0)
                              <span class="text-success"><i class="ti ti-arrow-narrow-down me-1"></i>({{ monefy(abs($advanceEntry->variance_value)) }}) For Return</span>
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

            @if($advanceEntry->liquidations()->count() > 0)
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
                        @foreach($advanceEntry->liquidations as $lq)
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
            @if($advanceEntry->actual_amt > 0)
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
                        @foreach($advanceEntry->liquidations as $lq)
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
                    </div>
                  </div>
                  <div class="col-1"></div>
                </div>
                @if($advanceEntry->reimbursemnt || $advanceEntry->cashReturn)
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
                      @if($advanceEntry->variance_value < 0)
                        <dt class="col-sm-4 trline">Cash Reimbursed</dt>
                        <dd class="col-sm-8">{{ monefy($advanceEntry->reimbursement->cash_reimbursed) }}</dd>
                        <dt class="col-sm-4 trline">Reimbursed By</dt>
                        <dd class="col-sm-8">{{ $advanceEntry->reimbursement->reimbursed_by }}</dd>
                        <dt class="col-sm-4 trline">Reimbursed Date</dt>
                        <dd class="col-sm-8">{{ date('M d, Y', strtotime($advanceEntry->reimbursement->reimbursed_date)) }}</dd>
                        <dt class="col-sm-4 trline">Variance</dt>
                        <dd class="col-sm-8">{{ monefy(abs($advanceEntry->reimbursement->variance_value)) }}</dd>
                      @else
                        <dt class="col-sm-4 trline">Cash Returned</dt>
                        <dd class="col-sm-8">{{ monefy($advanceEntry->cashReturn->cash_returned) }}</dd>
                        <dt class="col-sm-4 trline">Received By</dt>
                        <dd class="col-sm-8">{{ $advanceEntry->cashReturn->received_by }}</dd>
                        <dt class="col-sm-4 trline">Cash Returned Date</dt>
                        <dd class="col-sm-8">{{ date('M d, Y', strtotime($advanceEntry->cashReturn->returned_date)) }}</dd>
                        <dt class="col-sm-4 trline">Variance</dt>
                        <dd class="col-sm-8">{{ monefy(abs($advanceEntry->cashReturn->variance_value)) }}</dd>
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
                  @foreach($advanceEntry->liquidations as $lq)
                    @if(!is_null($lq->attachments()->count() > 0))
                      <h3>CA{{ $advanceEntry->code }}.{{ $advanceEntry->liquidations()->count() > 0? 'LQ'.$advanceEntry->code:'' }}.SD{{ $lq->code }}</h3>

                      @foreach($lq->attachments as $atmt)
                        @php
                          $extension = pathinfo($atmt->name, PATHINFO_EXTENSION);
                          $isImage = in_array($extension, ['jpeg', 'jpg', 'png', 'gif']);
                          $isDocument = in_array($extension, ['pdf', 'doc', 'docx']);
                        @endphp
                        @if ($isImage)
                          <img src="{{ route('deep.media-files.retrieveImg', $atmt->uuid) }}">
                        @elseif ($isDocument)
                          <a href="{{ route('deep.media-files.retrieve', $atmt->uuid) }}"
                            target="_blank"><i class="ti ti-external-link icon me-1"></i>View {{$atmt->name}}</a>
                        @endif
                      @endforeach
                    @endif
                    @if(!$loop->last)
                    <hr class="mb-3 mt-1">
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
                            <strong>{{ $advanceEntry->creator->full_name }}</strong>
                          </td>
                        </tr>
                      </table>
                    </td>
                    <td class="block p-2">
                      <table>
                        <tr>
                          <td>
                            <label class="form-label mb-4">Approved By: </label>
                            <strong>{{ $advanceEntry->approved_by ?? '' }}</strong>
                          </td>
                        </tr>
                      </table>
                    </td>
                    <td class="block p-2">
                      <table>
                        <tr>
                          <td>
                            <label class="form-label mb-4">Released By: </label>
                            <strong>{{ $advanceEntry->released_by ?? '' }}</strong>
                          </td>
                        </tr>
                      </table>
                    </td>
                    <td class="block p-2">
                      <table>
                        <tr>
                          <td>
                            <label class="form-label mb-4">Validated By: </label>
                            <strong>{{ $advanceEntry->validated_by ?? '' }}</strong>
                          </td>
                        </tr>
                      </table>
                    </td>
                    <td class="block p-2">
                      <table>
                        <tr>
                          <td>
                            <label class="form-label mb-4">Liquidated By: </label>
                            <strong>{{ $advanceEntry->liquidated_by ?? '' }}</strong>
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
        @if($advanceEntry->status == 'draft')
          @include('_particles.outflows-cta.ca-draft', ['side' => 'deep'])
        @endif

        @if($advanceEntry->status == 'liquidated')
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <label class="form-label">For CALF Closing Requirements</label>
              @include('_partials.displays.span-check', ['log' => 'Payment Request exists'])
              @if($advanceEntry->reimbursement || $advanceEntry->cashReturn)
                @include('_partials.displays.span-check', ['log' => 'Cash Return/Reimbursement exists'])
              @else
                @include('_partials.displays.span-x', ['log' => 'Cash Return/Reimbursement does not exist'])
              @endif
            </div>
          </div>
        @endif

        @if($advanceEntry->status == 'liquidated' && $advanceEntry->paymentRequest && $advanceEntry->paymentRequest->status == 'Closed' && $advanceEntry->liquidations->whereNotNull('actual_amt')->count() > 0)
          @if($advanceEntry->reimbursement || $advanceEntry->cashReturn)
            @include('_partials.forms.approve-entry', [
              'url' => route('deep.cash-advances.approve', $cipher)
            ])
          @endif
        @else
          @if($advanceEntry->status == 'uploaded')
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <label class="form-label">For Liquidation Requirements</label>
                @if($advanceEntry->paymentRequest)
                  @include('_partials.displays.span-check', ['log' => 'Payment Request exists'])
                  @if($advanceEntry->paymentRequest->status != 'Closed')
                    @include('_partials.displays.span-x', ['log' => 'Payment Request is not yet closed'])
                    @include('_particles.outflows-cta.ca-switcher', ['ca' => $advanceEntry])
                  @else
                    @include('_partials.displays.span-check', ['log' => 'Payment Request is closed'])
                    @include('_particles.outflows-cta.ca-switcher', ['ca' => $advanceEntry])
                  @endif
                @else
                  @include('_partials.displays.span-x', ['log' => 'Payment Request does not exist'])
                @endif
              </div>
            </div>
          @endif
        @endif

        @if($advanceEntry->payment_request_id)
          @include('_particles.related-prf', [
            'side' => 'deep',
            'pr' => $advanceEntry->paymentRequest
          ])
        @else
          @if($advanceEntry->status == 'uploaded')
            @include('_partials.forms.prf-create', ['side' => 'deep'])
          @endif
        @endif

        @if($advanceEntry->status == 'submitted')
          @include('_partials.forms.file-upload', [
            'url' => route('deep.cash-advances.upload', $cipher),
            'entity' => 'Cash Advance'
          ])
        @endif

        @if($advanceEntry->status == 'liquidated')
          {{-- @if($advanceEntry->reimbursement || $advanceEntry->cashReturn)
            @include('_partials.forms.approve-entry', [
              'url' => route('deep.cash-advances.approve', vaultin($advanceEntry->code))
            ])
          @else
          @endif --}}
          @include('_partials.forms.cash-end', ['ca' => $advanceEntry, 'side' => 'deep'])
        @endif

        @if($advanceEntry->status == 'uploaded')
          @if($advanceEntry->creator_id == auser()->id)
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <div class="d-grid gap-2">
                  @if($advanceEntry->paymentRequest && $advanceEntry->paymentRequest->status == 'Closed')
                  <a id="attach-liquidation-link" href="{{ route('deep.cash-advances.liquidize', $cipher) }}" class="btn btn-outline-primary mb-1"><i class="ti ti-layout-grid-add icon"></i> <span>{{ $advanceEntry->status == 'liquidated'? 'Edit':'Attach' }} Liquidation</span>
                  </a>
                  @else
                  @endif
                </div>
              </div>
            </div>
          @endif
        @endif

        @include('_partials.multiple-uploads', [
          'folder' => 'Outflows',
          'model' => $advanceEntry
        ])

        @if($advanceEntry->status != 'draft')
          @include('_particles.print-doc')
        @endif

        @include('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Cash Advance'])
      </div>
    </div>
  </div>
@endsection

@section('vendor-scripts')
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
@endsection

@section('page-scripts')
<script type="text/javascript">
  $(".prselect").select2({
    dropdownAutoWidth: true,
    width: '100%'
  });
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
