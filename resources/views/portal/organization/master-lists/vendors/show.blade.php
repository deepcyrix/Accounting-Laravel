@extends('_layouts.portal')

@section('title', 'Vendor Profile')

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
            @include('_partials.displays.activity-log-detailed', ['activities' => $activities, 'entity' => 'Vendor'])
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