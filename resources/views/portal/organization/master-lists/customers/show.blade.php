@extends('_layouts.portal')

@section('title', 'Customer Profile')

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/badge.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<meta name="csrf-token" content="{{ csrf_token() }}">
<style type="text/css">
  .dtheader {
    background: #fff !important; color: #1ea1f1 !important; /*206bc4*/
  }
  .dtheader-sub {
    background: #f4f7fa !important;
    color: var(--tblr-primary) !important;
  }
</style>
<style>
  .circle-check-marker {
    /*background: var(--tblr-primary);*/
    padding: 2px 3px 0px 3px;
    border-radius: 20px;
  }
  .circle-check-marker  > i {
    font-size: 1.11em;
    color: white;
    font-weight: 800;
  }
</style>
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
      @include('_partials.error-alert')
      @include('_partials.warning-alert')
      @include('_partials.danger-alert')
      @include('_partials.info-alert')
    </div>
  </div>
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
          {{-- Customer Information Start --}}
          <div class="row">
            <div class="col-lg-4 mt-3 mb-2">
              <div class="row mb-2">
              <div class="card">
                <div class="card-body">
                  <h2 class="mt-1 mb-4">{{ $customer->entry }}'s Profile</h2>
                  <!-- Active Payment Term Card Start-->
                  <div class="row mb-3 align-items-center">
                    @if ($customer->paymentTerm)
                      <div class="d-flex justify-content-center">
                        <div class="card card-sm card-active">
                          <div class="card-body py-2">
                            <div class="row align-items-center">
                              <div class="col-auto d-none d-lg-flex d-print-none">
                                <span class="circle-check-marker bg-primary">
                                  <i class="ti ti-check"></i>
                                </span>
                              </div>
                              <div class="col-lg mb-2">
                                <div class="text-muted">Active Payment Term:</div>
                                <div class="font-weight-medium fs-3">
                                  {{ $customer->paymentTerm?->name }}
                                </div>
                              </div>
                              <div class="col-lg-auto text-center">
                                <div class="bg-yellow-lt border rounded text-white fs-3 py-2 px-3">
                                  {{ $customer->paymentTerm?->number_in_days }}
                                </div>
                                <div class="subheader">DAYS</div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    @endif
                  </div>
                  <!-- Active Payment Term Card End-->
                  <div class="row mb-3 align-items-center">
                    <div class="d-flex justify-content-center">
                      <span class="badge badge-outline text-nowrap text-{{ $customer->is_active? 'green':'muted' }} text-capitalize">
                        {{ $customer->is_active? 'Active':'Deactivated' }}
                      </span>
                    </div>
                  </div>                  
                </div>
              </div>
              </div>
              <!-- Projects list Start -->
              <div class="row">
                <div class="card overflow-auto" style="max-height: 285px">
                  <div class="card-header">
                    <h3>Projects</h3>
                  </div>
                  <div class="card mb-2">
                    <div class="table-responsive">
                      <table class="table card-table table-vcenter text-nowrap datatable">
                        <thead>
                          <tr>
                            <th class="dtheader">Code</th>
                            <th class="dtheader">Name</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach ($customer->projects as $project)
                            <tr>
                              <td>
                                <a href="{{ route('portal.projects.show', encrypt($project->code)) }}" target="_blank">
                                  {{ $project->code }}
                                </a>
                              </td>
                              <td>{{ $project->name }}</td>
                            </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
              <!-- Projects list End -->
            </div>
            <div class="col-lg-8 mt-3 mb-2">
              <div class="row">
                <!-- Customer Details -->
                <div class="col-lg-12">
                  <div class="card">
                    {{-- <div class="card-header">
                      <h2>Basic Info</h2>
                    </div> --}}
                    <div class="card-body">
                      <div class="col">
                        <div class="mb-2">
                          <span class="me-1">TIN:</span>
                          @if ($customer?->tin)
                            {{ $customer?->tin}}
                          @else
                          <span id="span-tin" class="badge badge-outline text-pink text-capitalize fw-normal fs-6">
                            No TIN found
                          </span>
                          @endif
                        </div>
                        <div class="mb-1">
                          <span class="me-1">Email:</span>
                          @if ($customer->email)
                            {{ $customer->email }}
                          @else
                            <span id="span-email" class="badge badge-outline text-pink text-capitalize fw-normal fs-6">No Email Address Found</span>
                          @endif
                        </div>
                        <div class="mb-1">
                          <span class="me-1">Contact:</span>
                          @if ($customer->email)
                            {{ $customer->contact_num }}
                          @else
                            <span id="span-contact" class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">No Contact Number Found</span>
                          @endif
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- Address Book -->
              <div class="row mt-3 mb-2">
                <div class="col-lg-12">
                  <div class="card overflow-auto" style="max-height: 325px">
                    <div class="card-header">
                      <div class="col-lg-auto">
                        <h3>Address Book</h3>
                      </div>
                      <div class="ms-sm-auto">
                        <a href="{{ route(userSide().'.addresses.book' , [ 'model'=> class_basename($customer) ,'id'=> encrypt($customer->code), 'storeurl' => true]) }}"
                          class="btn btn-outline-primary">
                          <i class="ti ti-address-book mx-1"></i>
                          Manage Address
                        </a>
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="card">
                        <div class="table-responsive">
                          <table class="table card-table table-vcenter text-nowrap datatable">
                            <thead>
                              <tr>
                                <th class="dtheader">Type</th>
                                <th class="dtheader">Entry</th>
                                <th class="dtheader">Action</th>
                              </tr>
                            </thead>
                            <tbody>
                              @forelse ($customer->addresses as $address)
                                <tr>
                                  <td>{{ ucfirst($address->type) }}</td>
                                  <td>
                                    <div class="row">
                                      {!! $address?->entry ?? '-' !!}
                                    </div>
                                    @if ($address->is_active == true)
                                      <span class="badge bg-blue text-capitalize mt-2">
                                        Default
                                      </span>
                                    @endif
                                  </td>
                                  <td>
                                    <div class="d-flex flex-column align-items-start">
                                      <!-- Edit and Delete Buttons -->
                                      <span class="text-nowrap mb-2">
                                        @if ($address->is_active == false)
                                          <a class="text-decoration-none text-hover cursor-pointer" 
                                              data-bs-toggle="modal" 
                                              data-bs-target="#entity-delete" 
                                              data-url="{{ route(userSide().'.addresses.destroy', $address->id) }}">
                                            <i class="ti ti-trash"></i>
                                          </a>
                                        @endif
                                      </span>
                                      <!-- Set as Default Button -->
                                      @if ($address->is_active == false)
                                        <form action="{{ route(userSide().'.addresses.setActive', [ 'model'=> class_basename($customer) ,'id'=> encrypt($customer->code)]) }}" method="POST">
                                          @csrf
                                          <input type="hidden" name="address_id" id="address_id" value="{{ $address->id }}">
                                          <span class="text-nowrap">
                                            <button type="submit" class="btn btn-primary">Set as Default</button>
                                          </span>
                                        </form>
                                      @endif
                                    </div>
                                  </td>                                  
                                </tr>
                              @empty
                                <tr>
                                  <td colspan="3">
                                    @include('_partials.empty-state')
                                  </td>
                                </tr>
                              @endforelse
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          {{-- Customer Information End --}}

          <!-- Contract Files -->
          <div class="row">

            <div class="col-lg-12 mb-3">
              @livewire('masterlist.customers.contract-file-list', [$customer->code])
            </div>

          </div>

          <!-- Unpaid Invoices Start -->

          <!-- Unpaid Invoices End -->

          <div class="row">
            <!-- Sales Order List Start -->
            @livewire('masterlist.customers.sales-order-list', [$customer->code])
            <!-- Sales Order List End -->

            <!-- Job Order List Start -->
            @livewire('masterlist.customers.job-order-list', [$customer->code])
            <!-- Job Order List End -->
          </div>
          
          <!-- Sales Invoices List Start -->
            @livewire('masterlist.customers.sales-invoice-list', [$customer->code])
          <!-- Sales Invoices List Start -->

          <!-- Service Invoices List Start -->
            @livewire('masterlist.customers.service-invoice-list', [$customer->code])
          <!-- Sales Invoices List Start -->

          <!-- Progress Billing Invoices List Start -->
            @livewire('masterlist.customers.progress-billing-invoice-list', [$customer->code])
          <!-- Sales Invoices List Start -->

          <!-- Acknowledgement Receipts List Start -->
            @livewire('masterlist.customers.acknowledgement-receipt-list', [$customer->code])
          <!-- Acknowledgement Receipts List End -->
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
          <h5 class="modal-title" id="staticBackdropLabel">Customer Logs</h5>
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
                      {{ ucfirst($event) }} Customer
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
                        Customer has been created by <b>{{ $causer }}</b>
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
@include('_partials.modals.delete', ['entity' => 'Address'])
@endsection

@section('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection

@section('page-scripts')
@include('_partials.modals.delete-js')
<script>

</script>
@endsection
