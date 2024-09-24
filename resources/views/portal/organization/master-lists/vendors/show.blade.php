@extends('_layouts.portal')

@section('title', 'Vendor Profile')

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/badge.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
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
          <div class="btn-list d-flex justify-content-end">
            @if ($activities->count() > 0)
              <a href="" class="btn btn-outline-primary mb-1" data-bs-toggle="modal" data-bs-target="#mdl-activityLog"><i class="ti ti-list-details icon"></i> <span>Show Logs</span></a>
            @endif
          </div>
          <h2 class="mt-1 mb-4">{{ $vendor->entry }}'s Profile</h2>
          <div class="row mb-3">
            <div class="col-4">
              <div class="mb-2">
                <span class="me-1">TIN:</span>
                @if ($vendor?->tin)
                  {{ $vendor?->tin }}
                @else
                <span id="span-tin" class="badge badge-outline text-pink text-capitalize fw-normal fs-6">
                  No TIN found
                </span>
                @endif
              </div>
              <div class="mb-2">
                <span class="me-1">Address:</span>
                @if ($vendor->activeAddress())
                  {!! $vendor->activeAddress()->entry ?? 'No active Address Found' !!}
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
                @if ($vendor->contact_num)
                  {{ $vendor->contact_num }}
                @else
                  <span id="span-contact" class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">No Contact Number Found</span>
                @endif
              </div>
            </div>
            <div class="col-auto ms-auto">
            </div>
          </div>
          <div id="tag_container">
            <h3>Payment Requests and Vouchers</h3>
            <div class="card">
              <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap datatable">
                  <thead>
                    <tr>
                      <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
                      <th class="dtheader">PRFID</th>
                      <th class="dtheader">Status</th>
                      <th class="dtheader">Requestor</th>
                      <th class="dtheader">Type</th>
                      <th class="dtheader">Voucher</th>
                      <th class="dtheader text-center">Created At</th>
                    </tr>
                  </thead>
                  <tbody id="entitybody">
                    <tr class="group group-start">
                      <td colspan="14" style="background-color: rgb(217, 231, 243); left: 0px; position: sticky;">
                        <div class="d-flex fw-bolder">
                          <div class="text-blue">
                            {{ $paymentRequests->first()?->project?->name }}
                          </div>
                        </div>
                      </td>
                    </tr>
                    @forelse ($paymentRequests as $record)
                      <tr>
                        <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $record->id }}">
                        </td>
                        <td>
                          <a href="{{ route('portal.payment-requests.show', encrypt($record->code)) }}">
                            {{ $record->code }}
                          </a>
                        </td>
                        <td>
                          @switch($record->currentStatus()->name)
                            @case('Draft')
                              <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">Draft</span>
                              @break
                            @case('For Printing')
                              <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">For Approval</span>
                              @break
                            @case('Uploaded PDF')
                              <span class="mt-2 badge badge-outline text-primary text-capitalize fw-normal fs-6 mb-2">Uploaded PDF</span>
                              @break
                            @case('Approved')
                              <span class="badge badge-outline text-lime text-capitalize fw-normal fs-6">Approved</span>
                              @break
                            @case('Closed')
                              <span class="badge badge-outline text-teal text-capitalize fw-normal fs-6">Closed</span>
                              @break
                            @case('WT File Uploaded')
                              <span class="badge badge-outline text-success text-capitalize fw-normal fs-6">WT File Uploaded</span>
                              @break
                            @case('Document Reviewed')
                              <span class="badge badge-outline text-success text-capitalize fw-normal fs-6">Doc Reviewed</span>
                              @break
                            @case('EWT File Uploaded')
                              <span class="badge badge-outline text-teal text-capitalize fw-normal fs-6">With CWT File</span>
                              @break
                            @default
                              <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
                          @endswitch
                        </td>
                        <td>{{ ucwords($record->requestor) }}</td>
                        <td>
                          @switch($record->type)
                            @case('ca')
                              <span class="text-capitalize">Cash Advance</span>
                              @break
                            @case('pca')
                              <span class="text-capitalize">Project Cash Advance</span>
                              @break
                            @case('re')
                              <span class="text-capitalize">Reimbursement</span>
                              @break
                            @case('ip')
                              <span class="text-capitalize">Invoice Payment</span>
                              @break
                            @default
                              <span class="text-capitalize">None</span>
                          @endswitch
                        </td>
                        <td>
                          @switch($record->mop)
                            @case('cav')
                              <a href="{{ route('portal.cash-vouchers.show', encrypt($record->cashVoucher?->code)) }}" target="_blank">
                                {{ $record->cashVoucher?->code }}
                              </a>
                              @break
                            @case('chv')
                              <a href="{{ route('portal.check-vouchers.show', encrypt($record->checkVoucher?->code)) }}" target="_blank">
                                {{ $record->checkVoucher?->code }}
                              </a>
                              @break
                            @case('pcv')
                              <a href="{{ route('portal.petty-cash-vouchers.show', encrypt($record->pettyCashVoucher?->code)) }}" target="_blank">
                                {{ $record->pettyCashVoucher?->code }}
                              </a>
                              @break
                            @case('txv')
                              <a href="{{ route('portal.telex-vouchers.show', encrypt($record->telexVoucher?->code)) }}" target="_blank">
                                {{ $record->telexVoucher?->code }}
                              </a>
                              @break
                            @case('wt')
                              <a href="{{ route('portal.vouchers.show', encrypt($record->disbursementVoucher?->code)) }}" target="_blank">
                                {{ $record->disbursementVoucher?->code }}
                              </a>
                              @break
                            @default
                              -
                          @endswitch
                        </td>
                        <td class="text-center">{{ $record->created_at?->diffForHumans() }}</td>
                      </tr>
                    @empty
                    <tr>
                      <td colspan="10" class="text-center">
                        @include('_partials.empty-with-add')
                      </td>
                    </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
              <div class="px-3">
                {!! $paymentRequests->render() !!}
              </div>
            </div>
          </div>
          <div class="col-lg-12 mt-3">
            {{-- @include('_partials.displays.activity-log-detailed', ['activities' => $activities, 'entity' => 'Vendor']) --}}
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('modals')
{{-- Activity Log Modal Start --}}
@if ($activities->count() > 0)
  <div class="modal modal-right fade" id="mdl-activityLog" tabindex="-1" role="dialog" aria-labelledby="activityLog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header d-flex align-items-center">
          <h5 class="modal-title" id="staticBackdropLabel">Vendor Logs</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          @foreach ($activities as $activity)
            @php
              $round_color = 'bg-primary';
              if ($activity->event == 'updated') {
                if ($activity->description == 'cleared') {
                  $round_color = 'bg-red';
                }
                else{
                  $round_color = 'bg-primary';
                }
              }
              else if ($activity->event == 'added' || $activity->event == 'created') {
                $round_color = 'bg-success';
              }
              else if ($activity->event == 'deleted' || $activity->event == 'removed') {
                $round_color = 'bg-red';
              }
            @endphp
            <div class="row g-0">
              @if($loop->first)
                <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
                  <div class="w-100 d-flex sh-1"></div>
                  <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                    <div class="{{ $round_color }} sw-1 sh-1 rounded-xl position-relative"></div>
                  </div>
                  <div class="w-100 d-flex h-100 justify-content-center position-relative">
                    <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                  </div>
                </div>
              @elseif($loop->last)
                <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
                  <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                    <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                  </div>
                  <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                    <div class="{{ $round_color }} sw-1 sh-1 rounded-xl position-relative"></div>
                  </div>
                  <div class="w-100 d-flex h-100 justify-content-center position-relative"></div>
                </div>
              @else
                <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
                  <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                    <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                  </div>
                  <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                    <div class="{{ $round_color }} sw-1 sh-1 rounded-xl position-relative"></div>
                  </div>
                  <div class="w-100 d-flex h-100 justify-content-center position-relative">
                    <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                  </div>
                </div>
              @endif
              <div class="col mb-4">
                <div class="h-100">
                  <div class="d-flex flex-column">
                    <div class="text-primary">
                      @php
                        if ($activity->event == 'created') {
                          $event = "Added";
                        }
                        else if ($activity->event == 'removed') {
                          $event = "Removed";
                          if ($activity->description == 'deactivate') {
                            $event = 'Deactivated';
                          }
                        }
                        else{
                          $event = ucfirst($activity->event);
                        }
                      @endphp
                      {{ ucfirst($event) }} Vendor
                    </div>
                    <div class="text-alternate">
                      {{-- Aug 7, 2024 05:36 PM --}}
                      {{ date('M d, Y h:i A', strtotime($activity->created_at)) }}
                    </div>
                    <div class="text-muted-sub fs-5 pt-1">
                      {{-- 6 days ago --}}
                      {{ $activity->created_at->diffForHumans() }}
                    </div>
                    @php
                      $causer = $activity->causer && $activity->causer_type == 'App\\Models\\User'? $activity->causer?->full_name:'the system';
                    @endphp
                    @if ($activity->event == 'created')
                      <div class="text-muted mt-1">
                        Vendor has been created by <b>{{ $causer }}</b>
                      </div>
                    @endif
                    @if($activity->event == 'updated')
                      <div class="text-muted mt-1">
                        {{-- Cyrix Joshua Corpuz updated the entry:  --}}
                        {{ $causer }} updated the entry:
                      </div>
                      <ul class="mt-2 ul-circle">
                        @foreach ($activity->properties['new'] as $key => $newValue)
                          @php
                            $oldValue = $activity->properties['old'][$key] ?? null;
                            $label = ucfirst(str_replace('_', ' ', $key));
                          @endphp
                          <li>
                            <span class="text-yellow"> {{ $label }} </span> 
                            from {{ $oldValue ?? 'No Entry' }} to <b>{{ $newValue ?? 'No Entry' }}</b>
                          </li>
                        @endforeach
                      </ul>
                    @endif
                    @if ($activity->event == 'deleted')
                      <div class="text-muted mt-1">
                        {{-- Cyrix Joshua Corpuz removed(or set to inactive) the entry:  --}}
                        {{ $causer }} deleted
                        the entry:
                      </div>
                      <ul class="mt-2 ul-circle">
                        @foreach ($activity->properties['old'] as $key => $oldValue)
                          @php
                            $label = ucfirst(str_replace('_', ' ', $key));
                          @endphp
                          <li>
                            <span class="text-muted">{{ $label }}:</span>
                            {{ $oldValue }}
                          </li>
                        @endforeach
                      </ul>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
        <div class="modal-footer border-top pt-2">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close Activity Logs</button>
        </div>
      </div>
    </div>
  </div> 
@endif
{{-- Activity Log Modal End --}}
@endsection

@section('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection

@section('page-scripts')
<script>

</script>
@endsection