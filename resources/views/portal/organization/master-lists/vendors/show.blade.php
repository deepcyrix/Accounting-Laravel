@extends('_layouts.portal')

@section('title', $organization->name. ' MasterList Vendors')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<style type="text/css">
  .dtheader {
    background: #fff !important; color: #1ea1f1 !important; /*206bc4*/
  }
</style>
@endsection

@section('header-actions')
@endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="row g-0">
      <div class="col-2 d-md-block border-end">
        @include('portal.organization._partials.masterlist-sidemenu')
      </div>
      <div class="col d-flex flex-column mb-4">
        <div class="card-body">
          <h2 class="mt-1 mb-4">{{ $vendor->entry }}'s Profile</h2>
          <div class="row mb-3">
            <div class="col-4">
              <div class="mb-2">
                <span class="me-1">TIN:</span>
                @if ($vendor?->tin)
                  {{ $vendor?->tin}}
                @else
                <span id="span-tin" class="badge badge-outline text-pink text-capitalize fw-normal fs-6">
                  No TIN found
                </span>
                @endif
              </div>
              <div class="mb-2">
                <span class="me-1">Address:</span>
                @if ($vendor->activeAddress())
                  {!! $vendor->activeAddress()->entry ?? 'No active Address Found'!!}
                @else
                  <span id="span-address" class="badge badge-outline text-pink text-capitalize fw-normal fs-6">
                    No active Address Found
                  </span>
                @endif
              </div>
              <div class="mb-1">
                <span class="me-1">Email:</span>
                @if ($vendor->email)
                  {{ $vendor->email }}
                @else
                  <span id="span-email" class="badge badge-outline text-pink text-capitalize fw-normal fs-6">No Email Address Found</span>
                @endif
              </div>
              <div class="mb-1">
                <span class="me-1">Contact:</span>
                @if ($vendor->email)
                  {{ $vendor->contact_num }}
                @else
                  <span id="span-contact" class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">No Contact Number Found</span>
                @endif
              </div>
            </div>
            <div class="col-auto ms-auto">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection


@section('modals')
@endsection

@section('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection

@section('page-scripts')

<script>

</script>
@endsection
