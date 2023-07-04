@extends('_layouts.deep')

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
    <div class="col-9">
      <div class="card" id="form-printable">
        <div class="card-body px-4">
          <p align="center" style="margin:0 50px; ">&nbsp;</p>
            <p align="center" style="margin:0 50px; ">&nbsp;</p>
            <h1 align="center" style="margin:0 50px; ">
                <div class="d-flex svg-illustration mb-2 gap-2">
                    <span class="app-brand-text h3 mb-0 fw-bold">
                       <img width="50%" id="client_logo" src="{{ getPrimeFile($org->logo) }}">
                    </span>
                  </div>
                <b style="font-weight:800">ACKNOWLEDGEMENT RECEIPT</b>
              </h1>
            <p align="center" style="margin:0 50px;"><h3 align="center">AR#{{ $receipt->code }}</h3></p>
            <p align="left" style="margin:0 50px; ">Received from <b>{{ $receipt->received_from }}</b> the amount of <b>{{ wordify($receipt->amount) }} ({{ monefy($receipt->amount) }})</b> Philippine Currency ({{ $receipt->bank->alias ?? '' }} {{ $receipt->branch ?? '' }} # {{ $receipt->reference }}) representing the payment of: </p>
            <p align="left" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
            <p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:75px"> {{ $receipt->terms ?? 'No terms found..' }} </p>
            <p align="left" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
            <p align="left" style="margin:0 50px; ">for the {{ $receipt->purpose ?? 'No purpose found..' }} </p>
            <p align="left" style="margin:0 50px; ">&nbsp;</p>
            <p align="left" style="margin:0 50px; ">&nbsp;</p>
            <p align="left" style="margin:0 50px; ">Received by:</p>
            <p align="left" style="margin:0 50px; ">&nbsp;</p><br>
            {{-- <p align="left" style="margin:0 50px; ">_______________</p> --}}
            <p align="left" style="margin:0 50px; ">
              <b style="border-top: 1px solid black;">{{ $receipt->receiver }}</b>
            </p>
            <p align="left" style="margin:0 50px; ">
              <b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </b>&nbsp;{{ $receipt->receiver_position ?? '' }}
            </p>
            <p align="left" style="margin:0 50px; ">&nbsp;</p>
            <p align="left" style="margin:0 50px; ">Date Received:</p>
            {{-- <p align="left" style="margin:0 50px; ">&nbsp;</p> --}}
            <p align="left" style="margin:0 50px;"><span class="text-center ms-2" style="border-bottom: 1px solid black;">{{ date('Y-m-d', strtotime($receipt->received_date)) }}</span></p>
            {{-- <p align="left" style="margin:0 50px; "><span style="border-top: 1px solid black;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></p> --}}
            <font face="Bookman Old Style" size="2">
              <p align="left" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
              <p align="left" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
            </font>
            <font face="Verdana" size="2" color="#808080">
              <p align="left" style="margin-top: 0; margin-bottom: 0; border-top: 2px dotted grey;"> Note: The Acknowledgement Receipt can be used as proof of payment for: services rendered, rental payments, partial payments or for any other payment that needs acknowledgement.</p>
            </font>
        </div>
      </div>
    </div>
    <div class="col-3">
      <div class="card border-0 mb-3">
        <div class="card-body row m-1">
          <div class="col-12">
            <div class="d-grid gap-2">
              <a href="{{ route('deep.acknowledgement-receipts.edit', vaultin($receipt->code)) }}" class="btn btn-outline-primary mb-1"><i class="ti ti-edit icon"></i> <span>Edit Receipt</span></a>
            </div>
          </div>
        </div>
      </div>
      {{-- <x-cardBorder.sent url="{{ route('deep.acknowledgement-receipts.upload', vaultin($receipt->code)) }}"
        message="Acknowledge Receipt">
      </x-cardBorder.sent> --}}
      @if(!$receipt->hasFormFile())
        @include('_particles.upload-file', [
                  'url' => route('deep.acknowledgement-receipts.upload', vaultin($receipt->code)),
                  'entity' => 'Acknowledgement Receipt'
                ])
      @endif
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
            </div>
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
      
      <div class="card border-0 mb-3">
        <div class="card-body row m-1">
          <div class="col-12">
            <div class="d-grid gap-2">
              <div class="mt-1">
                <div class="form-label">Print Options</div>
                {{-- <label class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" id="print-wlq" checked>
                  <span class="form-check-label">Print With Liquidation</span>
                </label> --}}
              </div>
              <button onclick="docprint();" class="btn btn-primary"><i class="ti ti-printer icon"></i> <span>Print Document</span></button>
            </div>
          </div>
        </div>
      </div>

      <!--Start of Activity Log -->
      <h3>Document Activity</h3>
      <div class="card">
        <div class="card-body">
          @include('_partials.activity-log', ['activities' => $activities, 'entity' => 'Acknowledgement Receipt'])
        </div>
      </div>
      <!--End of Activity Log -->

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