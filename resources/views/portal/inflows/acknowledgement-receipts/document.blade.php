<div id="ack-report-preview" class="card border-0 mb-3" >
  <div class="card-body" id="form-printable">
    @include('_partials.displays.org-info', ['organization' => $organization, 'receipt' => $receipt])
    <section id="doc-header" class="text-center pb-3">
      <h1 class="doc-title">ACKNOWLEDGEMENT RECEIPT</h1>
      <div id="ack-code"><strong>AR No. <u>{{ $receipt->code }}</u></strong></div><br>
      @if ($receipt->code_optional)
        <div id="ack-code" class="fs-5"><strong>Reference Code <u>{{ $receipt->code_optional }}</u></strong></div>
      @endif
    </section>
    <div id="ack-rep-body">
      <section id="ar-content" class="mt-3">
        <p>Received from <strong>{{ $receipt->received_from }}</strong> the total amount of <strong>{{ wordify($receipt->amount) }} ({{ monefy($receipt->amount, getDocSymbol($receipt)) }})</strong> Philippine Currency @if ($receipt->bank_account_id) ({{ $receipt->bank->alias ?? '' }} {{ $receipt->branch ?? '' }} #{{ $receipt->reference }}) @endif received on {{ date('M d, Y', strtotime($receipt->received_date)) }} <strong><u>{{ $receipt->terms ? 'representing the payment of '. $receipt->terms : '' }}</u></strong> <u>{{ $receipt->purpose ? ' for '.$receipt->purpose . '.': '' }}</u></p>
      </section>

      @if ($receipt->isCategorySettings())
        <section class="pt-3">
          <p>Categories: @livewire('core.document.pdf-category-display', ['document' => $receipt])</p>
        </section>
      @endif
      @if ($receipt->project)
        <section id="ar-project" class="pt-3">
          <p>Project: <b>{{ $receipt->project?->name }}</b> </p>
          <p>Type: 
            <b>
              @switch($receipt->type)
                @case('guarantee_deposit')
                  Guarantee Deposit
                  @break
              
                @case('downpayment')
                  Downpayment
                  @break

                @case('customer_deposit')
                  Customer Deposit
                  @break

                @case('border_payments')
                  Boarder Payments
                  @break

                @case('rental')
                  Rental
                  @break

                @case('milestone_payment')
                  Milestone Payment
                  @break
                @default
                  None
              @endswitch
              
            </b> 
          </p>
        </section>
      @endif

      <section id="ar-receiver" class="pt-3">
        {{-- @if ($receipt->latestStatus->name == 'Received') --}}
          @if (isset($viewType))
            @if ($viewType === 'pdf')
              @if(isset($include_document_stamp) && $include_document_stamp && $receipt->approvers)
                @include('_partials.displays.document-stamp', [
                  'entity' => $receipt,
                  'isCustom' => true,
                  'customTitle' => 'RECEIVED',
                ])
              @endif
            @endif
          @else
            @if ($receipt->approvers->count() > 0)
              @include('_partials.displays.document-stamp', [
                'entity' => $receipt,
                'isCustom' => true,
                'customTitle' => 'RECEIVED',
              ])
            @else
              <div class="alert alert-info">
                This document is marked as received but has no receiver information.
              </div>
            @endif
          @endif
          
        {{-- @endif --}}
        
      </section>

      {{-- <section id="ack-date-received" class="mt-4 mb-5">
        Date Received: <span id="ack-date-received" class="fw-bold">{{ date('M d, Y', strtotime($receipt->received_date)) }}</span>
      </section> --}}
    </div>
    <section id="ack-footer">
      <p class="pt-2"> Note: This Acknowledgement Receipt can be used as proof of payment. This document is not valid for claim of Input Taxes.</p>
    </section>
    <div class="row d-flex justify-content-center text-center px-1">
      @include('_partials.signatories.show-page', ['entry' => $receipt])
    </div>
  </div>
</div>

@push('modals-push')
  
@endpush