@extends('_layouts.portal')

@section('title', 'Acknowledgement Receipt Details')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css')}}">
@endsection

@section('content')
<div class="container-fluid px-4">
  <div class="row">
    <div class="col-9">
      <div class="card" id="form-printable">
        <div class="card-body px-4">
          <div class="company text-center mt-3">
            <h3>RADICAL MOTORSPORTS PHILIPPINES INC.</h3>
            <span class="company-id py-0">136 Chateau Verde Kaimito St. Valle Verde I Ugoing 1604 Pasig City, NCR</span><br/>
            <span class="company-tin py-0">VAT REG. TIN: 615-842-029-00000</span>
          </div>
          <!--section id="company-header">
            <div class="row mb-0">
              <div id="company-identity" class="col-xs-6 d-flex align-items-center my-2 pe-5">
                {{-- !! Note !! If there is logo set up in Invoice Settings, show this --}}
                <img id="print-logo" class="client-logo" src="{{ asset('doi/images/branding/doi-logo.png') }}{{-- {{ getPrimeFile($org->logo) }} --}}">

                {{-- If there is no image set up in Invoice Settings, set this as default: --}}
                {{-- <span id="company-name">DeepOffice, Inc.</span> --}}
              </div>
              <div id="company-info" class="col-xs-6 my-2">
                <div>TIN: <strong>010-088-875</strong></div>
                <div>https://deepofficegroup.com</div>
                <div>cfo@deepofficegroup.com</div>
                <div>+632 683 7565</div>
              </div>
              <div id="company-address" class="col-xs-6 my-2">
                <div>7th Flr 8 Rockwell, Hidalgo Drive, Rockwell Center</div>
                <div>Makati, Metro Manila 1210</div>
                <div>Philippines</div>
              </div>
            </div>
          </section>
          <hr class="mt-2"-->
          <p align="center" style="margin:0 50px; ">&nbsp;</p>
            <p align="center" style="margin:0 50px; ">&nbsp;</p>
            <h1 align="center" style="margin:0 50px; ">
                {{-- <div class="d-flex svg-illustration mb-2 gap-2">
                  <span class="app-brand-text h3 mb-0 fw-bold">
                     <img width="50%" id="client_logo" src="{{ getPrimeFile($org->logo) }}">
                  </span>
                </div> --}}
                <b style="font-weight:800">ACKNOWLEDGEMENT RECEIPT</b>
              </h1>
            <p align="center" style="margin:0 40px;"><h3 align="center">AR#{{ $receipt->code }}</h3></p>
            <p align="left" style="margin:0 40px; ">Received from <b>{{ $receipt->received_from }}</b> the amount of <b>{{ wordify($receipt->amount) }} ({{ monefy($receipt->amount) }})</b> Philippine Currency ({{ $receipt->bank->alias ?? '' }} {{ $receipt->branch ?? '' }} # {{ $receipt->reference }}) received on June 29, 2023{{-- Insert received date here --}} representing the payment of:{{--  </p> --}}
            {{-- <p align="left" style="margin-top: 0; margin-bottom: 0">&nbsp;</p> --}}
            {{-- <p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:75px">  --}}<span class="fw-bold"><u>{{ $receipt->terms ?? 'No terms found..' }}</u></span>{{--  </p> --}}
            {{-- <p align="left" style="margin-top: 0; margin-bottom: 0">&nbsp;</p> --}}
            {{-- <p align="left" style="margin:0 50px; "> --}}for the {{ $receipt->purpose ?? 'No purpose found..' }}{{--  </p> --}}
            <p align="left" style="margin:0 40px; ">&nbsp;</p>
            <p align="left" style="margin:0 40px; ">&nbsp;</p>
            <p align="left" style="margin:0 40px; ">Received by:</p>
            <p align="left" style="margin:0 40px; ">&nbsp;</p><br>
            {{-- <p align="left" style="margin:0 50px; ">_______________</p> --}}
            <p align="left" style="margin:0 40px; ">
              <b style="border-top: 1px solid black;" class="px-3">{{ $receipt->receiver }}</b>
            </p>
            <p align="left" style="margin:0 25px; ">
              <b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </b>&nbsp;{{ $receipt->receiver_position ?? '' }}
            </p>
            <p align="left" style="margin:0 40px; ">&nbsp;</p>
            <p align="left" style="margin:0 40px; ">Date Received:</p>
            {{-- <p align="left" style="margin:0 50px; ">&nbsp;</p> --}}
            <p align="left" style="margin:0 40px;"><span class="text-center ms-2" style="border-bottom: 1px solid black;">{{ date('Y-m-d', strtotime($receipt->received_date)) }}</span></p>
            {{-- <p align="left" style="margin:0 50px; "><span style="border-top: 1px solid black;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></p> --}}
            <font face="Bookman Old Style" size="2">
              <p align="left" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
              <p align="left" style="margin-top: 0; margin-bottom: 0">&nbsp;</p>
            </font>
            <font face="Verdana" size="2" color="#808080">
              <p style="border-top: 2px dotted grey;"> Note: This Acknowledgement Receipt can be used as proof of payment. This document is not valid for claim of Input Taxes.{{-- Note: The Acknowledgement Receipt can be used as proof of payment for: services rendered, rental payments, partial payments or for any other payment that needs acknowledgement. --}}</p>

            </font>
        </div>
      </div>
    </div>
    <div class="col-3">
      <div class="card border-0 mb-3">
        <div class="card-body row m-1">
          <div class="col-12">
            <div class="d-grid gap-2">
              <a href="{{ route('portal.acknowledgement-receipts.edit', vaultin($receipt->code)) }}" class="btn btn-outline-primary mb-1"><i class="ti ti-edit icon"></i> <span>Edit Receipt</span></a>
            </div>
          </div>
        </div>
      </div>
      {{-- <x-cardBorder.sent url="{{ route('portal.acknowledgement-receipts.upload', vaultin($receipt->code)) }}"
        message="Acknowledge Receipt">
      </x-cardBorder.sent> --}}
      @if(!$receipt->hasFormFile())
        @include('_particles.upload-file', [
                  'url' => route('portal.acknowledgement-receipts.upload', vaultin($receipt->code)),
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
                <a href="{{ route('portal.media-files.retrieve', $receipt->uuid) }}" target="_blank"><i class="ti ti-external-link icon me-1"></i>View uploaded Form File</a>
              @endif
              <hr>
              <div class="form-label">Supporting Files</div>
              @foreach($receipt->attachments as $file)
              @if($file->type == 'sf')
                <a href="{{ route('portal.media-files.retrieve', $file->uuid) }}"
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
      title: '{{ 'CA'.$org->code .' '.$org->name }}',
    });
  }
</script>
@endsection