@extends('_layouts.portal')

@section('title', 'Budget Allocation Details')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<style>
  .alert-container .alert{
    width: 100%;
  }
</style>
@endsection

@section('content')
<div class="container-fluid px-4">
  <div class="row">

    <div class="col-md-12 col-lg-9 mb-3">
      <!-- statuses -->
      <div class="row">
        <div class="col-12 text-center px-2">
          {{-- @include('_partials.steps', ['statuses' => $statuses, 'model' => $pr]) --}}
        </div>
      </div>
      <!-- /statuses -->
      <div id="outflows-doc" class="doc-preview card border-0 mb-3">
        <div id="form-printable" class="card-body">
          @include('_partials.displays.org-info', ['organization' => $organization])

          <section id="doc-title">
            <h1 class="text-center">BUDGET ALLOCATION FORM</h1>
            <div id="doc-id" class="text-center mb-3"><strong>Allocation No. <u>{{ $allocation->code }}</u></strong></div>
          </section>

          <section id="prf-body" class="outflow-body px-5">
            <div class="table-responsive px-2">
              <table id="tbl-info" class="table-vcenter">
                <tbody>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Requested By:</label></td>
                    <td class="col">{{ $allocation->requestor }}</td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Request Date:</label></td>
                    <td class="col">{{ date('M d, Y', strtotime($allocation->request_date)) }}</td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Approximate Date:</label></td>
                    <td class="col">{{ date('M d, Y', strtotime($allocation->approx_date)) }}</td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Frequency:</label></td>
                    <td class="col">{{ ucfirst($allocation->frequency) }}</td>
                  </tr>
                  @if ($allocation->frequency != 'onetime')
                    <tr class="row">
                      <td class="col-3"><label class="form-label mb-0">Applicable Period:</label></td>
                      <td class="col">
                        {{ date('M d, Y', strtotime($allocation->start_date ?? date('M d, Y'))) }} -
                        {{ date('M d, Y', strtotime($allocation->end_date ?? date('M d, Y'))) }}
                      </td>
                    </tr>
                  @endif
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Purpose of Request:</label></td>
                    <td class="col">{{ $allocation->purpose }}</td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Payee Name:</label></td>
                    <td class="col">{{ $allocation->payee?->entry }}</td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Expense Description and Breakdown:
                      (as applicable)</label>
                    </td>
                    <td class="col">
                      <div class="row px-2">
                        <table id="tbl-exp-breakdown" class="w-100">
                          <thead>
                            <tr>
                              <th>SD ID</th>
                              <th>Expense Item</th>
                              <th>Amount</th>
                            </tr>
                          </thead>
                          <tbody>
                            @forelse($allocation->allocationItems as $ai)
                            <tr>
                              <td>SD{{ $ai->code }}</td>
                              <td>{{ $ai->allocation_item }}</td>
                              <td class="text-end">{{ monefy($ai->approx_amt, getDocSymbol($ai)) }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center">No expense breakdown</td></tr>
                            @endforelse
                          </tbody>
                        </table>
                        <div class="total-amt-req col-auto ms-auto pe-0 py-1">
                          <span class="pe-4">Total Amount Requested:</span>
                          <span id="prf-total-amt">{{ monefy($allocation->total_amt, getDocSymbol($allocation)) }}</span>
                        </div>
                      </div>
                    </td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Status:</label></td>
                    <td class="col">{{ ucfirst($allocation->status) }}</td>
                  </tr>
                  <tr class="row">
                    <td class="col-3"><label class="form-label mb-0">Notes:</label></td>
                    <td class="col">{{ $allocation->notes }}</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </section>
          <!--DOCUMENT STAMP COMPONENT -->
          @if($allocation->approvers)
            @include('_partials.displays.document-stamp', [
              'entity' => $allocation
            ])
          @endif
          <div class="row d-flex justify-content-center">
            @include('_partials.signatories.show-page', ['entry' => $allocation])
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-12 col-lg-3">
<div class="alert-container d-flex justify-content-end p-0 m-0" id="alert-con">
    @include('_partials.error-alert')
    @include('_partials.warning-alert')
    @include('_partials.danger-alert')
    @include('_partials.info-alert')
  </div>
      <div class="col-md-6 col-lg-12">

        @if($allocation->status == 'active')
          @can('approver budget-allocations')
            @include('_partials.forms.file-upload', [
              // 'url' => route('portal.budget-allocations.upload', $cipher),
              'entity' => 'Budget Allocation',
              'approveUrl' => route(userSide().'.budget-allocations.approve', $cipher),
            ])
          @endcan
          @cannot('approver budget-allocations')
            <div class="card border-0 mb-3">
              <div class="card-body row m-1">
                <div class="fs-3 text-primary">
                  Please wait for this document to be approved.
                </div>
              </div>
            </div>
          @endcannot
        @endif
        @if($allocation->status == 'draft')
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <div class="col-12">
                <div class="d-grid gap-2">
                  <a href="{{ route('portal.budget-allocations.edit', ['id' => $cipher, 'type' => $allocation->frequency]) }}"
                    class="btn btn-outline-primary mb-1 update-record">
                    <i class="ti ti-edit icon"></i>
                    <span>
                        Edit Entry
                    </span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        @endif

        @include('_partials.multiple-uploads', [
          'folder' => 'Outflows',
          'model' => $allocation
        ])

        @can('print budget-allocations')
          @include('_particles.print-doc')
        @endcan
        @include('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Budget Allocation'])
      </div>
    </div>
  </div>
</div>
@endsection

@section('vendor-scripts')
@endsection

@section('page-scripts')
@include('_partials.validation-js')
  <script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
  <script src="{{ asset('doi/js/scripts/functions/doc-dynamic-text.js') }}"></script>
@endsection
