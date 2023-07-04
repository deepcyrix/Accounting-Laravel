@extends('_layouts.portal')

@section('title', 'Acknowledgement Receipt Details')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css')}}">
<style type="text/css">
#ack-report-preview h1.doc-title {
  font-weight: 800;
}
#ack-code {
  font-size: 1.15em;
  font-weight: 500;
}
#ack-rep-body {
  padding: 0 4em;
}
#ack-footer {
  border-top: 2px dotted grey;
  color: grey;
}
</style>
@endsection

@section('content')
<div class="container-fluid px-4">
  <div class="row">
    <div class="col-md-12 col-lg-9">
      <div id="ack-report-preview" class="card border-0 mb-3">
        <div class="card-body" id="form-printable">
          @include('_particles.org-info', ['organization' => $org])
          <section id="doc-header" class="text-center pb-3">
            <h1 class="doc-title">ACKNOWLEDGEMENT RECEIPT</h1>
            <div id="ack-code"><strong>AR#230629000003</strong></div>
          </section>
          <div id="ack-rep-body">
            <section id="ar-content" class="mt-3">
              <p>Received from <strong>{{ $receipt->received_from }}</strong> the total amount of <strong>{{ wordify($receipt->amount) }} ({{ monefy($receipt->amount) }})</strong> Philippine Currency ({{ $receipt->bank->alias ?? '' }} {{ $receipt->branch ?? '' }} #{{ $receipt->reference }}) received on {{ date('M d, Y', strtotime($receipt->received_date)) }} representing the payment of <strong><u>{{ $receipt->terms ?? 'No terms found..' }}</u></strong> for <u>{{ $receipt->purpose ?? 'No purpose found..' }}.</u></p>
            </section>

            <section id="ar-receiver" class="pt-3">
              <p>Received by:</p>
              <div class="d-flex">
                <div class="me-auto text-center">
                  <div class="name mt-4 px-4 border-top border-secondary fw-bold">{{ $receipt->receiver }}</div>
                  <div class="position">{{ $receipt->receiver_position ?? '' }}</div>
                </div>
              </div>
            </section>

            <section id="ack-date-received" class="mt-4 mb-5">
              Date Received: <span id="ack-date-received" class="fw-bold">{{ date('M d, Y', strtotime($receipt->received_date)) }}</span>
            </section>
          </div>

          <section id="ack-footer">
            <p class="pt-2"> Note: This Acknowledgement Receipt can be used as proof of payment. This document is not valid for claim of Input Taxes.</p>
          </section>
        </div>
      </div>
    </div>
    <div class="col-md-12 col-lg-3">
      <div class="row">
        <div class="col-md-6 col-lg-12">
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <div class="col-12">
                <div class="d-grid gap-2">
                  <a href="{{ route('portal.acknowledgement-receipts.edit', vaultin($receipt->code)) }}" class="btn btn-outline-primary mb-1"><i class="ti ti-edit icon"></i> <span>Edit Receipt</span></a>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <div class="col-md-6 col-lg-12">
          @if(!$receipt->hasFormFile())
            @include('_particles.upload-file', [
                      'url' => route('portal.acknowledgement-receipts.upload', vaultin($receipt->code)),
                      'entity' => 'Acknowledgement Receipt'
                    ])
          @endif
        </div>
        
        <div class="card border-0 mb-3">
          <div class="card-body row">
            <div class="col">
              <div class="form-label">Multiple Upload</div>
              <a href="{{ route('core.media-files.index', ['folder'=>'Inflows','model'=> class_basename($receipt),'id' => vaultin($receipt->code)]) }}"
                class="btn btn-primary">Upload</a>
            </div>
          </div>
        </div>
        
        <div class="card border-0 mb-3">
          <div class="card-body row m-1">
            <div class="d-grid gap-2">
              <div class="mt-1">
                <div class="form-label">List of Files</div>
                  <span class="text-center">
                    @if($receipt->hasFormFile())
                      <a href="{{ route('deep.media-files.retrieve', $receipt->uuid) }}" target="_blank"><i class="ti ti-external-link icon me-1"></i>View uploaded Form File</a>
                    @endif
                    <hr>
                    <div class="form-label">Supporting Files</div>
                    @foreach($receipt->attachments as $file)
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
          </div>
        </div>
        <div class="card border-0 mb-3">
          <div class="card-body row m-1">
            <div class="col-12">
              <div class="d-grid gap-2">
                <div class="mt-1">
                  <div class="form-label">Print Options</div>
                  <div class="col-md-6 col-lg-12">
                    @include('_particles.print-doc')
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <div class="col-md-12">
          <!--Start of Activity Log -->
          <h3>Document Activity</h3>
          <div class="card" style="max-height: 35rem">
            <div class="card-body card-body-scrollable card-body-scrollable-shadow">
              @include('_partials.activity-log', ['activities' => $activities, 'entity' => 'Acknowledgement Receip'])
            </div>
          </div>
          <!--End of Activity Log -->
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('vendor-scripts')
<script src="{{ asset('doi/js/vendors/jQuery.print.min.js') }}"></script>
@endsection

@section('page-scripts')
<script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
<script src="{{ asset('doi/js/scripts/functions/doc-dynamic-text.js') }}"></script>
@endsection
