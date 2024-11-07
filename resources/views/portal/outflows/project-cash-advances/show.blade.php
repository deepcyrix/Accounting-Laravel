@extends('_layouts.portal')

@section('title', 'Project Cash Advance Details')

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

@section('modals')
  @include('_partials.modals.replacepd', ['entity' => 'Media File'])
  @include('_partials.modals.rename')
@endsection

@section('content')
<div class="container-fluid px-4">
  <div class="row">
    <div class="col-md-12 col-lg-9 mb-3">
        <!-- statuses -->
      <div class="row">
        <div class="col-12 text-center px-2">
            @include('_partials.displays.activity-steps', ['steps' => $steps, 'model' => $advanceEntry])
        </div>
        </div>
        <!-- /statuses -->
        <div id="outflows-doc" class="doc-preview card border-0 mb-3">
          <div id="form-printable" class="card-body">
              @include('_partials.displays.org-info', ['organization' => $organization])
            <section id="doc-title">
              <h1 class="text-center">PROJECT CASH ADVANCE FORM</h1>
              <div id="doc-id" class="text-center mb-3">
                <strong>PCALF No. <u>{{ $advanceEntry->code }}</u></strong>
                </div>
            </section>

            <section id="calf-body" class="outflow-body px-5 mb-3">
              <div class="table-responsive px-2">
                <table id="tbl-info" class="table-vcenter w-100">
                      <tbody>
                    <tr class="row">
                      <td class="col-3"><label class="form-label mb-0">Project Name:</label></td>
                      <td class="col">{{ $advanceEntry->project?->name }}</td>
                        </tr>
                    <tr class="row">
                      <td class="col-3"><label class="form-label mb-0">Requested By:</label></td>
                      <td class="col">{{ $advanceEntry->requestor }}</td>
                        </tr>
                    <tr class="row">
                      <td class="col-3"><label class="form-label mb-0">Request Date:</label></td>
                      <td class="col">{{ date('M d, Y', strtotime($advanceEntry->request_date)) }}</td>
                        </tr>
                    <tr class="row">
                      <td class="col-3"><label class="form-label mb-0">Purpose of Request:</label></td>
                      <td class="col">{{ $advanceEntry->purpose }}</td>
                        </tr>
                    <tr class="row">
                      <td class="col-3"><label class="form-label mb-0">Budget Amount:</label></td>
                      <td class="col">{{ monefy($advanceEntry->budget_amt, getDocSymbol($advanceEntry)) }}</td>
                        </tr>
                        @if($advanceEntry->actual_amt > 0)
                    <tr class="row">
                      <td class="col-3"><label class="form-label mb-0">Actual Amount:</label></td>
                      <td class="col">{{ monefy($advanceEntry->actual_amt, getDocSymbol($advanceEntry)) }}</td>
                          </tr>
                    <tr class="row">
                      <td class="col-3"><label class="form-label mb-0">(Over)/Under:</label></td>
                      <td class="col">
                              @if($advanceEntry->variance_value < 0)
                                <span class="text-danger"><i class="ti ti-arrow-narrow-up me-1"></i>({{ monefy(abs($advanceEntry->variance_value), getDocSymbol($advanceEntry)) }}) For Reimbursement</span>
                              @elseif($advanceEntry->variance_value > 0)
                                <span class="text-success"><i class="ti ti-arrow-narrow-down me-1"></i>({{ monefy(abs($advanceEntry->variance_value), getDocSymbol($advanceEntry)) }}) For Return</span>
                              @else
                                -
                              @endif
                            </td>
                          </tr>
                        @endif
                      </tbody>
                    </table>
                  </div>
            </section>

            @if($advanceEntry->projectBudgetItems()->count() > 0 && $advanceEntry->status != 'liquidated')
              <section id="doc-title">
                <h1 class="text-center">BUDGET BREAKDOWN</h1>
              </section>

              <section id="prf-body" class="outflow-body px-5">
            <div class="card-table table-responsive px-2">
                  <table class="table-bordered table-vcenter w-100">
                    <thead>
                      <tr>
                        <th class="p-2">ID</th>
                        <th class="p-2">Budget Item</th>
                        <th class="p-2 text-center">Budget Amount</th>
                        <th class="p-2">Purpose</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($advanceEntry->projectBudgetItems as $lq)
                      <tr>
                        <td class="p-2">SD{{ $lq->code }}</td>
                        <td class="p-2">{{ $lq->budget_item }}</td>
                        <td class="p-2 text-center">{{ monefy($lq->budget_amt, getDocSymbol($lq)) }}</td>
                        <td class="p-2">{{ $lq->purpose }}</td>
                      </tr>
                      @empty
                      <tr><td colspan="4" class="text-center">No budget breakdown</td></tr>
                      @endforelse
                      @if ($advanceEntry->projectBudgetItems->count() > 0)
                        <tr>
                          <td class="p-2" colspan="2"><b>Total</b></td>
                          <td class="p-2 text-center" colspan="2">
                            <b>{{ format2Dec($advanceEntry->projectBudgetItems->sum('budget_amt')) }}</b>
                          </td>
                        </tr>
                      @endif
                    </tbody>
                  </table>
                </div>
              </section>
            @endif

            <section class="outflow-body px-5 mt-3">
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
                          <strong>Date:</strong> {{ date('M d Y', strtotime($lq->date)) }}<br>
                          <strong>Budget Amount:</strong> {{ monefy($lq->budget_amt, getDocSymbol($lq)) }}<br>
                          <strong>Actual Amount:</strong> {{ monefy($lq->actual_amt, getDocSymbol($lq)) }}<br>
                          <strong>(Over)/Under Budget:</strong>
                          @if($lq->variance_value < 0)
                            <span class="text-danger"><i class="ti ti-arrow-narrow-up me-1"></i>({{ monefy(abs($lq->variance_value), getDocSymbol($lq)) }})</span>
                          @elseif($lq->variance_value > 0)
                            <span class="text-success"><i class="ti ti-arrow-narrow-down me-1"></i>({{ monefy(abs($lq->variance_value), getDocSymbol($lq)) }})</span>
                          @else
                            -
                          @endif
                          <br>
                          <strong>Ref No:</strong> {{ $lq->ref_no }}<br>
                            <strong>SD ID:</strong> SD{{ $lq->code }}<br>
                        </li>
                        @endforeach
                      </ol>
                    </div>
                  </div>
                  <div class="col-1"></div>
                </div>
                  @if($advanceEntry->reimbursement || $advanceEntry->cashReturn)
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
                          <dd class="col-sm-8">{{ monefy($advanceEntry->reimbursement?->cash_reimbursed, getDocSymbol($advanceEntry->reimbursement)) }}</dd>
                          <dt class="col-sm-4 trline">Reimbursed By</dt>
                          <dd class="col-sm-8">{{ $advanceEntry->reimbursement?->reimbursed_by }}</dd>
                          <dt class="col-sm-4 trline">Reimbursed Date</dt>
                          <dd class="col-sm-8">{{ date('M d, Y', strtotime($advanceEntry->reimbursement?->reimbursed_date)) }}</dd>
                          <dt class="col-sm-4 trline">Variance</dt>
                          <dd class="col-sm-8">{{ monefy(abs($advanceEntry->reimbursement?->variance_value), getDocSymbol($advanceEntry->reimbursement)) }}</dd>
                          <dt class="col-sm-4 trline">Proof of Reimbursement</dt>
                          <dd class="col-sm-8">
                            @if($advanceEntry->reimbursement->attachments()->count() > 0)
                              <h3>
                                {{ $advanceEntry->reimbursement->code }}
                                <small class="no-print">
                                  <a class="me-1 repd-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-replacepd" data-uuid="{{ $advanceEntry->reimbursement->attachments()->first()?->uuid }}"><i class="ti ti-refresh text-danger" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Reupload"></i>
                                  </a>
                                  <a class="me-1 rename-record" href="javascript:void(0);" data-bs-toggle="modal" 
                                  data-bs-target="#atmt-rename" 
                                  data-url="{{ route('portal.media-files.rename', $advanceEntry->reimbursement->attachments()->first()?->uuid) }}" 
                                  data-filename="{{ $advanceEntry->reimbursement->attachments()->first()?->name }}">
                                    <i class="ti ti-edit text-danger" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rename Filename"></i>
                                  </a>
                                </small>
                              </h3>
                              @foreach($advanceEntry->reimbursement->attachments as $atmt)
                                @php
                                  $extension = pathinfo($atmt->attachment, PATHINFO_EXTENSION);
                                  $isImage = in_array($extension, ['jpeg', 'jpg', 'png', 'gif']);
                                  $isDocument = in_array($extension, ['pdf', 'doc', 'docx', 'txt']);
                                @endphp
                                <form action="{{ route('portal.media-files.replacepd', $atmt->uuid) }}" method="POST" enctype="multipart/form-data" id="replacementpd-form-{{ $atmt->uuid }}" style="display:none;">
                                  @csrf
                                  <input type="file" name="replacementFile" accept=".docx, .pdf, .png, .jpg" id="file-inputpd-{{ $atmt->uuid }}" style="display: none;" required>
                                  <input type="hidden" name="modelFolder" value="Outflows">
                                  <input type="hidden" name="modelClass" value="{{ class_basename($advanceEntry->reimbursement) }}">
                                  <input type="hidden" name="modelCode" value="{{ encrypt($advanceEntry->reimbursement->code) }}">
                                </form>
                                @if ($isImage)
                                  @php
                                    $hasImage = true;
                                  @endphp
                                  <div class="item">
                                    <a href="{{ route('portal.media-files.retrieve', $atmt->uuid) }}" class="imageLink">
                                      <i class="ti ti-external-link icon me-1"></i>View {{ $atmt->name }}
                                    </a>
                                    <img class="image" src="{{ route('portal.media-files.retrieveImg', $atmt->uuid) }}" style="display: none;" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="{{ $atmt->name }}">
                                  </div>
                                @elseif ($isDocument)
                                  <a href="{{ route('portal.media-files.retrieve', $atmt->uuid) }}">
                                    <i class="ti ti-external-link icon me-1"></i>View {{$atmt->name}}
                                  </a>
                                @endif
                              @endforeach
                            @endif
                          </dd>
                        @else
                          <dt class="col-sm-4 trline">Cash Returned</dt>
                          <dd class="col-sm-8">{{ monefy($advanceEntry->cashReturn?->cash_returned, getDocSymbol($advanceEntry->cashReturn)) }}</dd>
                          <dt class="col-sm-4 trline">Received By</dt>
                          <dd class="col-sm-8">{{ $advanceEntry->cashReturn->received_by }}</dd>
                          <dt class="col-sm-4 trline">Cash Returned Date</dt>
                          <dd class="col-sm-8">{{ date('M d, Y', strtotime($advanceEntry->cashReturn->returned_date)) }}</dd>
                          <dt class="col-sm-4 trline">Variance</dt>
                          <dd class="col-sm-8">{{ monefy(abs($advanceEntry->cashReturn?->variance_value), getDocSymbol($advanceEntry->cashReturn)) }}</dd>
                          <dt class="col-sm-4 trline">Proof of Cash Return</dt>
                          <dd class="col-sm-8">
                            @if($advanceEntry->cashReturn->attachments()->count() > 0)
                              <h3>
                                {{ $advanceEntry->cashReturn->code }}
                                <small class="no-print">
                                  <a class="me-1 repd-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-replacepd" data-uuid="{{ $advanceEntry->cashReturn->attachments()->first()?->uuid }}"><i class="ti ti-refresh text-danger" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Reupload"></i>
                                  </a>
                                  <a class="me-1 rename-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#atmt-rename" data-url="{{ route('portal.media-files.rename', $advanceEntry->cashReturn->attachments()->first()?->uuid) }}" data-filename="{{ $advanceEntry->cashReturn->attachments()->first()?->name }}"><i class="ti ti-edit text-danger" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rename Filename"></i>
                                  </a>
                                </small>
                              </h3>
                              @foreach($advanceEntry->cashReturn->attachments as $atmt)
                                @php
                                  $extension = pathinfo($atmt->attachment, PATHINFO_EXTENSION);
                                  $isImage = in_array($extension, ['jpeg', 'jpg', 'png', 'gif']);
                                  $isDocument = in_array($extension, ['pdf', 'doc', 'docx', 'txt']);
                                @endphp
                                <form action="{{ route('portal.media-files.replacepd', $atmt->uuid) }}" method="POST" enctype="multipart/form-data" id="replacementpd-form-{{ $atmt->uuid }}" style="display:none;">
                                  @csrf
                                  <input type="file" name="replacementFile" accept=".docx, .pdf, .png, .jpg" id="file-inputpd-{{ $atmt->uuid }}" style="display: none;" required>
                                  <input type="hidden" name="modelFolder" value="Outflows">
                                  <input type="hidden" name="modelClass" value="{{ class_basename($advanceEntry->cashReturn) }}">
                                  <input type="hidden" name="modelCode" value="{{ encrypt($advanceEntry->cashReturn->code) }}">
                                </form>
                                @if ($isImage)
                                  @php
                                    $hasImage = true;
                                  @endphp
                                  <div class="item">
                                    <a href="{{ route('portal.media-files.retrieve', $atmt->uuid) }}" class="imageLink">
                                      <i class="ti ti-external-link icon me-1"></i>View {{ $atmt->name }}
                                    </a>
                                    <img class="image" src="{{ route('portal.media-files.retrieveImg', $atmt->uuid) }}" style="display: none;" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="{{ $atmt->name }}">
                                  </div>
                                @elseif ($isDocument)
                                  <a href="{{ route('portal.media-files.retrieve', $atmt->uuid) }}">
                                    <i class="ti ti-external-link icon me-1"></i>View {{$atmt->name}}
                                  </a>
                                @endif
                              @endforeach
                            @endif
                          </dd>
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
                      @if($lq->attachments()->count() > 0)
                      <h3>
                        {{ $advanceEntry->code }}.{{ $advanceEntry->liquidations()->count() > 0? 'LQ'.$advanceEntry->code:'' }}.SD{{ $lq->code }}
                        <small class="no-print">
                          <a class="me-1 repd-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-replacepd" data-uuid="{{ $lq->attachments()->first()?->uuid }}"><i class="ti ti-refresh text-danger" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Reupload"></i>
                          </a>
                          <a class="me-1 rename-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#atmt-rename" data-url="{{ route('portal.media-files.rename', $lq->attachments()->first()?->uuid) }}" data-filename="{{ $lq->attachments()->first()?->name }}"><i class="ti ti-edit text-danger" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rename Filename"></i>
                          </a>
                        </small>
                      </h3>
                        @foreach($lq->attachments as $atmt)
                          @php
                            $extension = pathinfo($atmt->attachment, PATHINFO_EXTENSION);
                            $isImage = in_array($extension, ['jpeg', 'jpg', 'png', 'gif']);
                            $isDocument = in_array($extension, ['pdf', 'doc', 'docx']);
                          @endphp
                          <form action="{{ route('portal.media-files.replacepd', $atmt->uuid) }}" method="POST" enctype="multipart/form-data" id="replacementpd-form-{{ $atmt->uuid }}" style="display:none;">
                            @csrf
                            <input type="file" name="replacementFile" accept=".docx, .pdf, .png, .jpg" id="file-inputpd-{{ $atmt->uuid }}" style="display: none;" required>
                            <input type="hidden" name="modelFolder" value="Outflows">
                            <input type="hidden" name="modelClass" value="{{ class_basename($lq) }}">
                            <input type="hidden" name="modelCode" value="{{ encrypt($lq->code) }}">
                          </form>
                          @if ($isImage)
                            @php
                              $hasImage = true;
                            @endphp
                            <div class="item">
                              <a href="{{ route('portal.media-files.retrieve', $atmt->uuid) }}" class="imageLink">
                                <i class="ti ti-external-link icon me-1"></i>View {{ $atmt->name }}
                              </a>
                              <img class="image" src="{{ route('portal.media-files.retrieveImg', $atmt->uuid) }}" style="display: none;" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="{{ $atmt->name }}">
                          </div>
                          @elseif ($isDocument)
                            <a href="{{ route('portal.media-files.retrieve', $atmt->uuid) }}">
                              <i class="ti ti-external-link icon me-1"></i>View {{$atmt->name}}
                            </a>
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
              @endif
            </section>
            <!--DOCUMENT STAMP COMPONENT -->
            @if($advanceEntry->approvers)
              @include('_partials.displays.document-stamp', [
                'entity' => $advanceEntry
              ])
            @endif

            @include('_partials.signatories.show-page', ['entry' => $advanceEntry])
            </div>
          </div>
        </div>
        <div class="col-md-12 col-lg-3">
          <div class="alert-container d-flex justify-content-end p-0 m-0" id="alert-con">
            @include('_partials.error-alert')
            @include('_partials.warning-alert')
            @include('_partials.danger-alert')
            @include('_partials.info-alert')
          </div>
        <div class="col-md-6 col-lg-12">
          @if($advanceEntry->status == 'draft')
            @include('_particles.outflows-cta.pca-draft', ['side' => 'portal'])
          @endif

        @if($advanceEntry->liquidations()->whereNotNull('actual_amt')->count() > 0)
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <label class="form-label">For CALF Closing Requirements</label>
                @include('_partials.displays.span-check', ['log' => 'Payment Request exists'])
                @if($advanceEntry->reimbursement || $advanceEntry->cashReturn || $advanceEntry->variance_value == 0)
                  @include('_partials.displays.span-check', ['log' => 'Cash Return/Reimbursement exists'])
                @else
                  @include('_partials.displays.span-x', ['log' => 'Cash Return/Reimbursement does not exist'])
                @endif
              </div>
            </div>
          @endif

          @if($advanceEntry->status == 'liquidated' && $advanceEntry->paymentRequest && $advanceEntry->paymentRequest->status == 'Closed' && $advanceEntry->liquidations->whereNotNull('actual_amt')->count() > 0)
            @if($advanceEntry->reimbursement || $advanceEntry->cashReturn || $advanceEntry->variance_value == 0)
              @include('_partials.forms.approve-entry', [
              'url' => route('portal.project-cash-advances.close', $cipher)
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
                'side' => 'portal',
                'prs' => collect([$advanceEntry->paymentRequest])
              ])
            @else
              @if($advanceEntry->status == 'uploaded')
                @include('_partials.forms.prf-create', [
                  'side' => 'portal',
                  'entry' => $advanceEntry,
                  'model_type' => encrypt("ProjectCashAdvance")
                ])
              @endif
            @endif

            @if($advanceEntry->status == 'submitted')
              @can('approver project-cash-advances')
                @include('_partials.forms.file-upload', [
                  // 'url' => route('portal.project-cash-advances.upload', $cipher),
                  'entity' => 'Project Cash Advance',
                  'approveUrl' => route('portal.project-cash-advances.approve', $cipher),
                ])
              @endcan
              @cannot('approver project-cash-advances')
                <div class="card border-0 mb-3">
                  <div class="card-body row m-1">
                    <div class="fs-3 text-primary">
                      Please wait for this document to be approved.
                    </div>
                  </div>
                </div>
              @endcannot
            @endif

            @if($advanceEntry->liquidations()->whereNotNull('actual_amt')->count() > 0)
              @include('_partials.forms.cash-end', ['ca' => $advanceEntry, 'type' => 'pca' , 'side' => 'portal'])
            @endif

            {{-- @if($advanceEntry->status == 'uploaded') --}}
                @if($advanceEntry->paymentRequest && $advanceEntry->paymentRequest->status == 'Closed')
                @if($advanceEntry->status == 'uploaded' || $advanceEntry->status == 'liquidated')
                @if(empty($advanceEntry->reimbursement) && empty($advanceEntry->cashReturn))
                  <div class="card border-0 mb-3">
                    <div class="card-body row m-1">
                      <div class="d-grid gap-2">
                        @php
                          $liquidation_url = route('portal.project-cash-advances.liquidize', $cipher);
                          if ($advanceEntry->status == 'liquidated') {
                            $liquidation_url = route('portal.project-liquidations.edit', $cipher);
                          }
                        @endphp
                        <a id="attach-liquidation-link" href="{{ $liquidation_url }}" class="btn btn-outline-primary mb-1">
                          <i class="ti ti-layout-grid-add icon"></i> 
                          <span>
                            {{ $advanceEntry->status == 'liquidated'? 'Edit':'Attach' }} Liquidation
                          </span>
                        </a>
                      </div>
                    </div>
                  </div>
                @endif
                @endif
                @endif
            {{-- @endif --}}

            @include('_partials.multiple-uploads', [
              'folder' => 'Outflows',
              'model' => $advanceEntry
            ])

        @can('print project-cash-advances')
            @include('_particles.print-doc', ['tgi' => $hasImage ?? false])
            @endcan
        @include('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Project Cash Advance'])
        </div>
      </div>
  </div>
</div>
@endsection

@section('vendor-scripts')
@endsection

@section('page-scripts')
@include('_partials.validation-js')
  <script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
  <script src="{{ asset('doi/js/scripts/functions/doc-dynamic-text.js') }}"></script>

  <script>
    $(document).ready(function() {
      $('#entity-replacepd').on('show.bs.modal', function(e) {
        var link = $(e.relatedTarget),
          uuid = link.data('uuid'),
          modal = $(this);

          $('#replacepd-btn').on('click', function () {
            $('#file-inputpd-' + uuid).click();
          });

          $('#file-inputpd-' + uuid).on('change', function () {
              $('#replacementpd-form-' + uuid).submit();
          });
      });
    });
  </script>

  <script>
    $(document).ready(function() {
      $('#atmt-rename').on('show.bs.modal', function(e) {
        var link = $(e.relatedTarget),
          url = link.data('url'),
          modal = $(this);

          $('#rename-file-field').val(link.data('filename'));
          $('#atmt-rename-form').attr('action', url);
      });
    });
  </script>

  <script>
    $('#form-submit-btn').click(function() {
      document.getElementById('entityUploadForm').dispatchEvent(new Event('submit'));
    });
  </script>
@endsection
