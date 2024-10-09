@extends('_layouts.portal')

@section('title', 'Petty Cash Voucher Details')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<style>
  .alert-container .alert{
    width: 100%;
  }
</style>
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css')}}">
<style>
  table td {
    padding: 0 !important;
    margin: 0 !important;
  }
  table td textarea {
    height: 100%;
    width: 100%;
    border: none;
  }
  table td input {
    height: 100%;
    width: 100%;
    border: none;
  }
  .table-hover>tbody>tr:hover>*{
    --tblr-table-accent-bg: none;
  }
  @media only screen and (max-device-width: 600px),
	        only screen and (max-width: 600px) {
  .block{
					display: block !important;
					margin-bottom: 20px;
				}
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
            @include('_partials.displays.activity-steps', ['steps' => $steps, 'model' => $voucher])
          </div>
        </div>
        <!-- /statuses -->
        <div class="card card-lg">
          <div class="card-body p-3" id="form-printable">
            <div class="row d-flex justify-content-between">
              @include('_partials.displays.org-info', ['organization' => $organization])
              <div class="col-lg-6 col-md-4 col order-2 my-auto">
                <div class="d-flex">
                  <label class="form-label ms-2 me-3">To:</label>
                  <div class="col">
                    <strong>{{ strtoupper($voucher->payee?->entry) }}</strong>
                    <label class="form-label">
                      {{ $voucher->payee?->primaryAddress()?->entry_display }}
                    </label>
                  </div>
                </div>
              </div>
              <div class="col-lg-4 col-md-4 col order-last my-auto">
                <h1 class="text-center">PETTY CASH VOUCHER</h1>
                <div class="form-group row">
                  <label class="form-label col-2 ms-2">No.</label>
                  <div class="col">
                    <b>{{ $voucher->code }}</b>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="form-label col-2 ms-2">Date: </label>
                  <div class="col">
                    <strong>{{ date('M d, Y', strtotime($voucher->date)) }}</strong>
                  </div>
                </div>
              </div>
            </div>
            <table class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th class="col-md-1">Item ID:</th>
                  <th class="col-md-7">Particulars:</th>
                  <th class="col-md-4 text-end">Amount:</th>
                </tr>
              </thead>
                @foreach($voucher->pettyCashItems as $cashItem)
                <tr>
                  <td class="p-2">{{ $cashItem->code }}</td>
                  <td class="p-2">{{ $cashItem->name }}</td>
                  <td class="p-2"><span style="float:right;">{{ monefy($cashItem->amt, getDocSymbol($cashItem)) }}</span></td>
                </tr>
                @endforeach
                <tr>
                  <td class="p-2"></th>
                  <td class="text-end fw-bold p-2">TOTAL:</th>
                  <td class="p-2"><span style="float:right;"><strong>{{ monefy($voucher->total_amt, getDocSymbol($voucher)) }}</strong></span></td>
                </tr>
            </table>

            <table class="table table-borderless">
              <tr>
                <td class="block p-2">
                  <table>
                    <tr>
                      <td>
                        <label class="form-label">Approved For Payment By:</label>
                        <strong>
                          {{ $voucher->approvedPaymentBy?->name ?? $voucher->payment_approver }}
                        </strong>
                      </td>
                    </tr>
                  </table>
                </td>
                <td class="block p-2">
                  <table>
                    <tr>
                      <td>
                        <label class="form-label">Released Payment By: </label>
                        <strong>{{ $voucher->releasedPaymentBy?->name ?? $voucher->payment_releaser }}</strong>
                      </td>
                    </tr>
                  </table>
                </td>
                <td class="block p-2">
                  <table>
                    <tr>
                      <td class="text-end">
                        <label class="form-label">Received Payment By: </label>
                        <strong>{{ $voucher->receivedPaymentBy?->full_name ?? $voucher->payment_receiver }}</strong>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
            </table>
            @if($voucher->pettyCashItems()->count() > 0)
              <div class="row mt-4">
                <div class="col-3">
                </div>
                <div class="col-6 text-center">
                  <h1 style="font-weight:800">ATTACHMENTS</h1>
                </div>
                <div class="col-3">
                </div>
              </div>
              <div class="row mt-3 mb-3">
                <div class="col-1"></div>
                <div class="col-10">
                  @foreach($voucher->pettyCashItems as $pci)
                    @php
                      $attachments = $pci->attachments;
                    @endphp
                    @if(count($attachments) > 0)
                      <h3>PCV No. {{ $voucher->code }}.{{ $pci->code }}
                        <small class="no-print">
                          <a class="me-1 repd-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-replacepd" data-uuid="{{ $attachments->first()?->uuid }}"><i class="ti ti-refresh text-danger" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Reupload"></i>
                          </a>
                          <a class="me-1 rename-record" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#atmt-rename" data-url="{{ route('portal.media-files.rename', $attachments->first()?->uuid) }}" data-filename="{{ $attachments->first()?->name }}"><i class="ti ti-edit text-danger" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rename Filename"></i>
                          </a>
                        </small>
                      </h3>
                      @php
                        $extension = pathinfo($attachments->first()->attachment, PATHINFO_EXTENSION);
                        $isImage = isImage($extension);
                        $isDocument = isDocument($extension);
                      @endphp
                      <form action="{{ route('portal.media-files.replacepd', $attachments->first()->uuid) }}" method="POST" enctype="multipart/form-data" id="replacementpd-form-{{ $attachments->first()->uuid }}" style="display:none;">
                        @csrf
                        <input type="file" name="replacementFile" accept=".docx, .pdf, .png, .jpg" id="file-inputpd-{{ $attachments->first()->uuid }}" style="display: none;" required>
                        <input type="hidden" name="modelFolder" value="Outflows">
                        <input type="hidden" name="modelClass" value="{{ class_basename($pci) }}">
                        <input type="hidden" name="modelCode" value="{{ encrypt($pci->code) }}">
                      </form>
                      @if ($isImage)
                        @php
                          $hasImage = true;
                        @endphp
                        <div class="item">
                          <a href="{{ route('portal.media-files.retrieve', $attachments->first()->uuid) }}" class="imageLink">
                            <i class="ti ti-external-link icon me-1"></i>View {{ $attachments->first()->name }}
                          </a>
                          <img class="image" src="{{ route('portal.media-files.retrieveImg', $attachments->first()->uuid) }}" style="display: none;" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="{{ $attachments->first()->name }}">
                      </div>
                      @elseif ($isDocument)
                        <a href="{{ route('portal.media-files.retrieve', $attachments->first()->uuid) }}">
                          <i class="ti ti-external-link icon me-1"></i>View {{ $attachments->first()->name }}
                        </a>
                      @endif
                      @if(!$loop->last)
                      <hr class="mb-3 mt-1">
                      @endif
                    @endif
                  @endforeach
                </div>
                <div class="col-1"></div>
              </div>
            @endif
            <!--DOCUMENT STAMP COMPONENT -->
            @if($voucher->approvers)
              @include('_partials.displays.document-stamp', [
                'entity' => $voucher
              ])
            @endif
            <div class="row d-flex justify-content-center">
              @include('_partials.signatories.show-page', ['entry' => $voucher])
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
        @if($voucher->status == 'draft')
          @include('_particles.outflows-cta.pr-draft',[
            'entry' => $voucher,
            'edit_url' => route('portal.petty-cash-vouchers.edit',$cipher),
            'submit_url'=> route('portal.petty-cash-vouchers.submit',$cipher)
          ])
        @endif

        @if($voucher->status == 'submitted')
          @can('approver petty-cash-vouchers')
            @include('_partials.forms.file-upload', [
              // 'url' => (! $voucher->hasFormFile()) ? route(userside(). '.petty-cash-vouchers.upload', $cipher) : null,
              'entity' => 'Petty Cash Voucher',
              'approveUrl' => route(userSide().'.petty-cash-vouchers.approve', $cipher),
            ])
          @endcan
          @cannot('approver petty-cash-vouchers')
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <div class="fs-3 text-primary">
                  Please wait for this document to be approved.
                </div>
              </div>
            </div>
          @endcannot
        @endif

        @if ($voucher->paymentRequests->count() > 0)
          @if($voucher->paymentRequest?->type == 'ca')
            @include('_particles.related-ca', [
              'side' => 'portal',
              'ca' => $voucher->paymentRequest?->cashAdvance
            ])
          @endif

          @if($voucher->paymentRequest?->type == 'pca')
            @include('_particles.related-pca', [
              'side' => 'portal',
              'ca' => $voucher->paymentRequest?->projectCashAdvance
            ])
          @endif
          @include('_particles.related-prf', [
            'side' => 'portal',
            'prs' => $voucher->paymentRequests
          ])
        @else
          @if($voucher->status == 'uploaded' || $voucher->status == 'approved')
            @include('_partials.forms.prf-attach', [
              'side' => 'portal',
              'entry' => $voucher,
              'mop' => 'Petty Cash Voucher',
              'model_type' => encrypt("PettyCashVoucher"),
              'paymentRequests' => $paymentRequests,
            ])
          @endif
        @endif

        @if($voucher->status == 'uploaded' && $voucher->paymentRequests->count() > 0)
            @include('_partials.forms.approve-entry', ['url' => route('portal.petty-cash-vouchers.close', $cipher)])
        @endif

        @include('_partials.multiple-uploads', [
          'folder' => 'Outflows',
          'model' => $voucher
        ])

        @can('print petty-cash-vouchers')
          @include('_particles.print-doc', ['tgi' => $hasImage ?? false])
        @endcan
        @include('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Petty Cash Voucher'])
      </div>
    </div>
  </div>
@endsection

@section('vendor-scripts')
@endsection

@section('page-scripts')
<script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
<script src="{{ asset('doi/js/scripts/functions/doc-dynamic-text.js') }}"></script>
@include('_partials.validation-js')
<script>
  $('#form-submit-btn').click(function() {
    document.getElementById('entityUploadForm').dispatchEvent(new Event('submit'));
  });
</script>
@endsection
