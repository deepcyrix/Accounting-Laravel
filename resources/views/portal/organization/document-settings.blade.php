@extends('_layouts.portal')

@section('title', $organization->name. ' Document Settings')

@section('page-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
@endsection

@section('content')
<div class="container-xl">
  <div class="card">
    <div class="row g-0">
      <div class="col-3 d-md-block border-end">
        @include('portal.organization._partials.sidemenu')
      </div>
      <div class="col d-flex flex-column">
        <div class="card-body">
          <div class="mb-4">
            <h2 class="mt-1">Document Setting</h2>
            <p>All information here will be shown in your Organization's Document</p>
          </div>
          <div class="px-3">
            @forelse($defaultSignatories->groupBy('document_type') as $documentType => $signatoryGroup)
              <h3 class="card-title mt-4 text-primary">{{ $documentType }}</h3>
              <section id="outflows-footer" class="mb-3">
                <div class="row d-flex justify-content-center text-center">
                  @foreach($signatoryGroup as $signatory)
                  <div class="signatory-entry col-4">
                    <div class="sign-title">{{ $signatory->title }}:</div>
                    <div id="prep-by" class="fw-bold mt-4">{{ $signatory->name }}</div>
                    <div id="position">{{ $signatory->position }}</div>
                  </div>
                  @endforeach
                </div>
              </section>
            @empty
            <h3 class="card-title mt-4 text-primary">No settings yet..</h3>
            @endforelse
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection

@section('page-scripts')
@endsection
