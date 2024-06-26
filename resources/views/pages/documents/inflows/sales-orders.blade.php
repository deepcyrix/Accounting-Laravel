@extends('_layouts.auth')

@section('title', 'Sales Order Details')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/sales-order.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css')}}">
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
      <div class="col-md-12 col-lg-12 mb-3">
        <!-- statuses -->
        <div class="row">
          <div class="col-12 text-center px-2">
            @include('_partials.steps', ['statuses' => $statuses, 'model' => $order])
          </div>
        </div>
        <!-- /statuses -->
        <div id="salesorder-doc" class="doc-preview card border-0 mb-3">
          <div id="form-printable" class="card-body">
            @include('_partials.displays.org-info', ['organization' => $organization])
            <section id="doc-header">
              <div class="d-flex justify-content-between">
                @include('_partials.displays.customer-info', ['customer' => $order->customer])
                <div class="invoice-info px-4" style="margin-top:-6px;">
                  <span class="fw-bold form-title">SALES ORDER</span>
                  <div class="mb-2">
                    <span class="me-1">ID:</span>
                    <span id="form-control-no"><strong>{{ $order->code }}</strong></span>
                  </div>
                  <div class="mb-2">
                    <span class="me-1">Date Issued:</span>
                    <span class="fw-semibold">{{ date('M d, Y', strtotime($order->date)) }}</span>
                  </div>

                  <div class="mb-2">
                    <span class="me-1">Project:</span>
                    <span class="fw-semibold">{{ $order->project?->name }}</span>
                  </div>
                  <div class="mb-2">
                    <span class="me-1">Status:</span>
                    <span class="fw-semibold">{{ $order->currentStatus()->name }}</span>
                  </div>
                </div>
              </div>
            </section>

            @if($order->salesOrderItems()->count() > 0)
            <section id="doc-items" class="pt-4">
              <div class="table-responsive px-2">
                <table id="doc-items-list" class="table border-top">
                  <thead>
                    <tr>
                      <th>Item</th>
                      <th>Description</th>
                      <th class="text-center">Qty</th>
                      <th class="text-center">Unit Price</th>
                      <th class="text-center">Amount</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($order->salesOrderItems as $soi)
                      @if($soi->itemBreakdowns()->count() > 0)
                      <tr>
                        <td class="fw-bold">{{ $soi->item }}</td>
                        <td>
                          <div class="main-item fw-bold">{{ $soi->description }}</div>
                          @foreach($soi->itemBreakdowns as $sb)
                          <div class="sub-item">{{ $sb->description }}</div>
                          @endforeach
                        </td>
                        <td class="text-center">
                          <div class="main-item fw-bold">{{ decToWhole($soi->qty) }} {{ $soi->unit_type }}</div>
                          @foreach($soi->itemBreakdowns as $sb)
                          <div class="sub-item">{{ $sb->qty }}</div>
                          @endforeach
                        </td>
                        <td class="text-center">{{ monefy($soi->unit_cost, getDocSymbol($soi)) }}</td>
                        <td class="text-end">{{ monefy($soi->amount, getDocSymbol($soi)) }}</td>
                      </tr>
                      @else
                        <tr>
                          <td class="fw-bold">{{ $soi->item }}</td>
                          <td>{{ $soi->description ?? '-' }}</td>
                          <td class="text-center">{{ decToWhole($soi->qty) }} {{ $soi->unit_type }}</td>
                          <td class="text-center">{{ monefy($soi->unit_cost, getDocSymbol($soi)) }}</td>
                          <td class="text-end">{{ monefy($soi->amount, getDocSymbol($soi)) }}</td>
                        </tr>
                      @endif
                    @endforeach
                  </tbody>
                </table>
              </div>
            </section>
            @endif

            <section id="payment-info">
              <div class="d-flex justify-content-between">
                <div id="total-breakdown" class="ms-auto pt-4 px-2">
                  <table id="breakdowns" class="ms-auto text-end ps-5 mb-5">
                    <tbody>
                      <tr id="total-1">
                        <td>Total Amount:</td>
                        <td>{{ monefy($order->amount, $order->moneyable?->symbol) }}</span></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </section>
          </div>
        </div>
      </div>
      <div class="col-md-12 col-lg-3">
      </div>
    </div>
  </div>
@endsection
