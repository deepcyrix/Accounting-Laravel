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

          <!-- Vendor Information Start -->
          <div class="row">
            <div class="col-lg-4 mt-3 mb-2">
              <div class="row mb-2">
              <div class="card">
                <div class="card-body">
                  <h2 class="mt-1 mb-4">{{ $vendor->entry }}'s Profile</h2>
                  <div class="row mb-3 align-items-center">
                    <div class="d-flex justify-content-center">
                      <span class="badge badge-outline text-nowrap text-{{ $vendor->is_active? 'green':'muted' }} text-capitalize">
                        {{ $vendor->is_active? 'Active':'Deactivated' }}
                      </span>
                    </div>
                  </div>                  
                </div>
              </div>
              </div>
              <!-- Projects list Start -->
              <div class="row">
                <div class="card overflow-auto" style="max-height: 285px; height: 285px;">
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
                          @foreach ($vendor->projects as $project)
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
                <div class="col-lg-12">
                  <div class="card">
                    {{-- <div class="card-header">
                      <h2>Basic Info</h2>
                    </div> --}}
                    <div class="card-body">
                      <div class="col">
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
                        @if ($vendorBankDetails['hasDetails'])
                          <div class="mb-1">
                            <span class="me-1">Bank Type:</span>
                            {{ $vendorBankDetails['bankType'] ?: 'N/A' }}
                          </div>
                          <div class="mb-1">
                            <span class="me-1">Bank Name:</span>
                            {{ $vendorBankDetails['bankName'] ?: 'N/A' }}
                          </div>
                          <div class="mb-1 d-flex align-items-center gap-2">
                            <span class="me-1">Bank Number:</span>
                            <strong>{{ $vendorBankDetails['maskedAccountNumber'] ?: 'N/A' }}</strong>
                            @if ($vendorBankDetails['maskedAccountNumber'])
                              <button
                                type="button"
                                class="btn btn-sm btn-outline-secondary copy-vendor-bank-number"
                                data-url="{{ route('portal.vendors.bank-number', $cipher) }}"
                                aria-label="Copy full vendor bank account number"
                                title="Copy full bank account number"
                              >
                                <i class="ti ti-copy" aria-hidden="true"></i>
                                <span>Copy</span>
                              </button>
                            @endif
                          </div>
                        @endif
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row mt-3 mb-2">
                <div class="col-lg-12">
                  <div class="card overflow-auto" style="max-height: 325px">
                    <div class="card-header">
                      <div class="col-lg-auto">
                        <h3>Address Book</h3>
                      </div>
                      <div class="ms-sm-auto">
                        <a href="{{ route(userSide().'.addresses.book' , [ 'model'=> class_basename($vendor) ,'id'=> encrypt($vendor->code), 'storeurl' => true]) }}"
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
                              @forelse ($vendor->addresses as $address)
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
                                        <span class="text-nowrap">
                                          <button type="submit" class="btn btn-primary">Set as Default</button>
                                        </span>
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
          <!-- Vendor Information End -->

          <!-- Contract Files -->
          <div class="row">

            <div class="col-lg-12 mb-3">
              @livewire('masterlist.vendors.contract-file-list', [$vendor->code])
            </div>

          </div>

          <div class="row mb-3">
            <!-- Acknowledgement Receipt List Start -->
            @livewire('masterlist.vendors.acknowledgement-receipt-list', [$vendor->code])
            <!-- Acknowledgement Receipt List End -->
          </div>

          <div class="row">
            <!-- Cash Voucher List Start -->
              @livewire('masterlist.vendors.cash-voucher-list', [$vendor->code])
            <!-- Cash Voucher List End -->

            <!-- Check Voucher List Start -->
              @livewire('masterlist.vendors.check-voucher-list', [$vendor->code])
            <!-- Check Voucher List End -->

            <!-- Petty Cash Voucher List Start -->
              @livewire('masterlist.vendors.petty-cash-voucher-list', [$vendor->code])
            <!-- Petty Cash Voucher List End -->

            <!-- Telex Voucher List Start -->
              @livewire('masterlist.vendors.telex-voucher-list', [$vendor->code])
            <!-- Telex Voucher List End -->

            <!-- Disbursement Voucher List Start -->
              @livewire('masterlist.vendors.disbursement-voucher-list', [$vendor->code])
            <!-- Disbursement Voucher List End -->
          </div>

          <!-- Payment Request List Start -->
            @livewire('masterlist.vendors.payment-request-list', [$vendor->code])
          <!-- Payment Request List End -->

          <!-- Budget Allocation List Start -->
            @livewire('masterlist.vendors.budget-allocation-list', [$vendor->code])
          <!-- Budget Allocation List End -->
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

@section('page-scripts')
  <script>
    $(document).on('click', '.copy-vendor-bank-number', async function() {
      const button = this;
      const originalContent = button.innerHTML;

      try {
        const response = await fetch(button.dataset.url, {
          method: 'POST',
          credentials: 'same-origin',
          headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          },
        });

        if (!response.ok) {
          throw new Error('Unable to retrieve the vendor bank account number.');
        }

        const { bank_number: bankNumber } = await response.json();
        if (navigator.clipboard?.writeText) {
          await navigator.clipboard.writeText(bankNumber);
        } else {
          const temporaryInput = document.createElement('textarea');
          temporaryInput.value = bankNumber;
          temporaryInput.setAttribute('readonly', '');
          temporaryInput.style.position = 'absolute';
          temporaryInput.style.left = '-9999px';
          document.body.appendChild(temporaryInput);
          temporaryInput.select();

          let copied;
          try {
            copied = document.execCommand('copy');
          } finally {
            temporaryInput.remove();
          }

          if (!copied) {
            throw new Error('Clipboard copy was not successful.');
          }
        }

        button.innerHTML = '<i class="ti ti-check" aria-hidden="true"></i><span>Copied</span>';
      } catch (error) {
        button.innerHTML = '<i class="ti ti-alert-circle" aria-hidden="true"></i><span>Copy failed</span>';
      }

      button.disabled = true;
      window.setTimeout(function() {
        button.innerHTML = originalContent;
        button.disabled = false;
      }, 2000);
    });
  </script>
@endsection

@section('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection