@extends('_layouts.guest-user')

@section('title', 'View Sales Invoice')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
<style>
  .alert-container .alert{
    width: 100%;
  }
</style>
@endsection

@section('content')
<div class="   px-md-4">
  <div class="row">
    <div class="col-md-12 col-lg-9 mb-3">
      <!-- statuses -->
      <div class="row">
        <div class="col-12 text-center px-2">
          @include('_partials.steps', ['statuses' => $statuses, 'model' => $invoice])
        </div>
      </div>
      <!-- /statuses -->
      <div id="salesinvoice-doc" class="doc-preview card border-0 mb-3">
        <div id="form-printable" class="card-body">
          @include('_partials.displays.org-info', ['organization' => $organization, 'invoice' => $invoice])
          <section id="doc-header">
            <div class="d-flex justify-content-between">
              @include('_partials.displays.customer-info', ['customer' => $invoice->customer, 'document' => $invoice])
              <div class="invoice-info px-4" style="margin-top:-6px;">
                <span class="fw-bold form-title">SALES INVOICE</span>
                @unless (($viewType ?? null) === 'pdf' && $invoice->shouldHideDocumentId())
                <div class="mb-2">
                  <span class="me-1">ID:</span>
                  <span id="form-control-no"><strong>{{ $invoice->code }}</strong></span>
                </div>
                @endunless
                @if ($invoice->code_optional)
                  <div class="mb-2">
                    <span class="me-1">Reference Code:</span>
                    <span id="form-control-no"><strong>{{ $invoice->code_optional }}</strong></span>
                  </div>
                @endif
                <div class="mb-2">
                  <span class="me-1">Date Issued:</span>
                  <span class="fw-semibold">{{ date('M d, Y', strtotime($invoice->inv_date)) }}</span>
                </div>
                <div class="mb-2">
                  <span class="me-1">Date Due:</span>
                  <span class="fw-semibold">{{ date('M d, Y', strtotime($invoice->due_date)) }}</span>
                </div>

                @if($invoice->project)
                <div class="mb-2">
                  <span class="me-1">Project:</span>
                  <span class="fw-semibold">{{ $invoice->project?->name }}</span>
                </div>
                @endif

              </div>
            </div>
          </section>

          <section id="" class="pt-4">
            <div class="table-responsive px-2">
              <table id="" class="table border-top">
                <thead>
                  <tr>
                    <th style="background: #fff; color: #206bc4;">Item</th>
                    <th style="background: #fff; color: #206bc4;">Description</th>
                    <th style="background: #fff; color: #206bc4;" class="text-center">Qty</th>
                    <th style="background: #fff; color: #206bc4;" class="text-end">Unit Price</th>
                    @if($invoice->discounts->isNotEmpty())
                      <th style="background: #fff; color: #206bc4;" class="text-end">Discount</th>
                    @endif
                    <th style="background: #fff; color: #206bc4;" class="text-end">Amount</th>
                  </tr>
                </thead>
                <tbody>
                  @php($invoice->loadMissing('invoiceItems.taxCode'))
                  @foreach($invoice->invoiceItems as $invi)
                    <tr>
                      <!-- Item --> 
                      <td>
                        {{ $invi->item }} <br>
                        @switch($invi->vat_type)
                          @case('VATable')
                            <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">VAT Sales</span>
                            @break
                          @case('VAT Exempt')
                            <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">VAT Exempt</span>
                            @break
                          @case('VAT Zero_Rated')
                            <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">VAT Zero Rated</span>
                            @break
                          @case('NVS')
                            <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">Non VAT</span>
                            @break
                        
                          @default
                            
                        @endswitch
                        @if($invi->taxCode)
                          <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">{{ $invi->taxCode->atc_entry }}</span>
                        @endif
                      </td>
                      <!-- Description -->
                      @if($invi->itemBreakdowns()->count() > 0)
                        <td>
                          <div class="main-item fw-bold">{{ $invi->description }}</div>
                          @foreach($invi->itemBreakdowns as $sb)
                          <div class="sub-item">{{ $sb->description }}</div>
                          @endforeach
                        </td>
                      @else
                        <td>{{ $invi->description }}</td>
                      @endif
                      <!-- Qty -->
                      @if($invi->itemBreakdowns()->count() > 0)
                        <td class="text-center">
                          <div class="main-item">{{ remDec($invi->qty) }}</div>
                          @foreach($invi->itemBreakdowns as $sb)
                          <div class="sub-item">{{ $sb->qty }}</div>
                          @endforeach
                        </td>
                      @else
                        <td class="text-center">{{ remDec($invi->qty) }}</td>
                      @endif
                      <!-- Unit Price -->
                      <td class="text-end">{{ monefy($invi->unit_cost, getCurrencySymbol()) }}</td>
                      <!-- Discount -->
                      @if($invoice->discounts->isNotEmpty())
                        <td class="text-end text-danger">
                          -{{ monefy($invi->discount, getCurrencySymbol()) }}
                        </td>
                      @endif
                      <!-- Amount -->
                      <td class="text-end">{{ monefy($invi->subtotal, getCurrencySymbol()) }}</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </section>

          <section id ="payment-info">
            <div class="row d-flex justify-content-md-between">
              <div id="doc-notes" class="col-12 col-md-6 order-3 order-md-1 mt-md-5 ps-md-3 pe-md-4">
                @include('_partials.forms.fields.sanitized-tags', ['content' => $invoice->public_notes])
              </div>
              <hr class="order-2 d-md-none" />
              <div id="total-breakdown" class="col-12 col-md-6 order-1 order-md-2 pt-2 pt-md-4 px-md-2 ps-md-4">
                <table id="breakdowns" class="table text-end ps-md-5 mb-4 mb-md-5">
                  <tbody>
                    <tr>
                      <td>Subtotal Amount:</td>
                      <td>{{ monefy($invoice->subtotal, getCurrencySymbol()) }}</td>
                    </tr>
                    @if($invoice->firstDiscount)
                    <tr>
                      <td>Discount{{ $invoice->firstDiscount->type == 'percent'? '('. format2Dec($invoice->firstDiscount->amount) .'%):':':' }}</td>
                      <td class="text-red">-{{ monefy($invoice->discount, getCurrencySymbol()) }}</td>
                    </tr>
                    <tr>
                      <td><span class="w-px-100">Discounted Subtotal Amount:</span></td>
                      <td>{{ monefy( $invoice->subtotal - $invoice->discount, getCurrencySymbol()) }}</td>
                    </tr>
                    @endif
                    <tr>
                      <td>VAT Sales:</td>
                      <td>{{ monefy($invoice->vatable, getCurrencySymbol()) }}</td>
                    </tr>
                    <tr>
                      <td>Non VAT:</td>
                      <td>{{ monefy($invoice->total_non_vat, getCurrencySymbol()) }}</td>
                    </tr>
                    <tr>
                      <td>VAT Zero-Rated:</td>
                      <td>{{ monefy($invoice->vatz, getCurrencySymbol()) }}</td>
                    </tr>
                    <tr>
                      <td>VAT Exempt:</td>
                      <td>{{ monefy($invoice->vatx, getCurrencySymbol()) }}</td>
                    </tr>
                    <tr>
                      <td>Subtotal Sales:</td>
                      <td>{{ monefy($invoice->subtotal_sales, getCurrencySymbol()) }}</td>
                    </tr>
                    <tr>
                      <td>VAT:</td>
                      <td>{{ monefy($invoice->vat, getCurrencySymbol()) }}</td>
                    </tr>
                    <tr id="total-1">
                      <td>Total Amount Due for Non withholding <br />Tax Agent:</td>
                      <td>{{ monefy($invoice->total, getCurrencySymbol()) }}</td>
                    </tr>
                    <tr>
                      @if($invoice->tax_code_id || $invoice->ewt > 0)
                      <td id="less-withholding-title">Less: Withholding Tax, If Withholding Agent (ATC Code: <strong>{{ $invoice->withholding_atc_label ?: 'N/A' }}</strong>):</td>
                      @endif
                      <td>@if($invoice->tax_code_id || $invoice->ewt > 0){{ monefy($invoice->ewt, getCurrencySymbol()) }}@endif</td>
                    </tr>
                    @if($invoice->tax_code_id || $invoice->ewt > 0)
                    @foreach($invoice->invoiceItems as $invi)
                      @if($invi->taxCode)
                      <tr class="small text-muted">
                        <td>{{ $invi->item }} ({{ $invi->taxCode->atc_entry }}): {{ monefy($invi->ewtTaxableBase, getCurrencySymbol()) }} &times; {{ $invi->taxCode->rate }}</td>
                        <td>{{ monefy($invi->ewtAmount, getCurrencySymbol()) }}</td>
                      </tr>
                      @endif
                    @endforeach
                    <tr id="total-2">
                      <td>Total Amount Due For Withholding Tax Agent:</td>
                      <td>{{ monefy($invoice->total_lewt, getCurrencySymbol()) }}</td>
                    </tr>
                    @endif
                    <tr><td class="pt-4 pt-md-5"></td></tr>
                    <tr>
                      <td>Paid to Date:</td>
                    <td>{{ monefy($invoice->ptd ?? 0, getCurrencySymbol()) }}</td>
                    </tr>
                    @if ($invoice->debitNotes->count() > 0)
                      @if ($invoice->total_decrease > 0)
                        <tr>
                          <td>Debit Deducted:</td>
                          <td>{{ monefy($invoice->total_decrease ?? 0, getCurrencySymbol()) }}</td>
                        </tr>
                      @endif
                      @if ($invoice->total_increase > 0)
                        <tr>
                          <td>Debit Increase:</td>
                          <td>{{ monefy($invoice->total_increase ?? 0, getCurrencySymbol()) }}</td>
                        </tr>
                      @endif
                    @endif
                    <tr>
                      <td>Balance:</td>
                      <td>{{ monefy($invoice->balance ?? 0, getCurrencySymbol()) }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </section>
        </div>
      </div>
      {{-- @include('_partials.displays.private-notes') --}}
    </div>

    <div class="col-md-12 col-lg-3">
      <div class="row">

        {{-- add cta that will send to customer's email, add email to customer primecc structure --}}
        {{-- @if($invoice->sales_order_id)
        <div class="col-md-6 col-lg-12">
          @include('_particles.related-order', [
            'url' => route('portal.sales-orders.show', encrypt($invoice->salesOrder->code)),
            'order' => $invoice->salesOrder
          ])
        </div>
        @endif --}}

        <div class="col-md-6 col-lg-12">
          @include('_particles.print-doc')

          {{-- !! This is the payment instruction view output !! --}}
          @if (isset($organization->invoiceEmailSetting->instruction))
            @include('_partials.components.payment-instruct')
          @endif

          @include('_partials.displays.collection-log', [
            'histories' => $invoice->histories,
            'entity' => $invoice,
            'module' => 'sales-invoices'
          ])

        {{-- @include('_partials.displays.activity-log', ['activities' => $activities, 'entity' => 'Sales Invoice']) --}}
        </div>
      </div>
    </div>
  </div>
</div>
@endsection


@section('vendor-scripts')
@endsection

@section('page-scripts')
<script src="{{ asset('doi/js/scripts/functions/doc-loadprint.js') }}"></script>
<script src="{{ asset('doi/js/scripts/functions/doc-dynamic-text.js') }}"></script>
@endsection
