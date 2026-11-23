@extends('_layouts.portal')

{{-- @section('title', 'Create Debit Note') --}}

@section('title', ($form_type == 'edit' ? 'Edit' : 'Create') . ' Debit Note')

@section('vendor-styles')
  @include('_partials.solarform-style')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<style>
  .alert-container .alert{
    width: 100%;
  }
  .ck-editor__main .ck-editor__editable{
    height: 120px;
  }
</style>
@endsection

@section('content')
<div class="container-fluid px-4">
  <div class="row">
    <div class="col-lg-9 col-sm-12 mb-3">
      <div class="row">
        <div class="card card-lg">
          <form id="debit-form" action="{{ $action_url }}" class="needs-validation" method="POST" enctype="multipart/form-data">
            @csrf
            @if ($form_type == 'edit')
              @method('PATCH')
            @endif
            <div class="card-body">
              @include('_partials.displays.org-info', ['organization' => $organization])
              <section id="doc-title">
                <h1 class="text-center">DEBIT NOTE FORM</h1>
              </section>
              <div class="row">
                <div class="col-md-6 my-2">
                  <div class="row">
                    <div class="col-md-3 col-sm-12 mb-sm-2">
                      <h4>DEBIT No: </h4>
                    </div>
                    <div class="col-md-9 col-sm-12">
                      <span class="text-muted fs-4 fw-bold"><<<span> Auto <span>>></span>
                    </div>
                  </div>
                </div>
                <div class="col-md-6 my-2">
                  <div class="row">
                    <div class="col-md-3 col-sm-12 mb-sm-0 text-lg-end py-2">
                      <h4>DATE: </h4>
                    </div>
                    <div class="col-md-9 col-sm-12">
                      <input type="date" 
                        id="debit_date_field" 
                        name="debit_date" 
                        class="form-control" 
                        value="{{ old('debit_date') ?? (isset($debit_note) ? $debit_note->date?->format('Y-m-d') : date('Y-m-d')) }}"
                        required/>
                      @include('_partials.validation', [
                        'invalid' => 'Enter invoice date',
                      ])
                    </div>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-8 my-2">
                  <div class="row">
                    <strong>TO:</strong>
                  </div>
                  <div class="row px-2 my-1">
                    {{-- @include('_partials.displays.customer-info', ['customer' => $invoice->customer]) --}}
                  </div>
                  <div class="row px-2 my-1">
                    <span>
                      <span class="text-muted form-text my-0">(Name of the Receiver)<x-req /></span>
                      <input type="text" name="receiver_name" class="form-control" placeholder="Person Name/Trade name"
                      {{-- value="{{ $invoice->organization->name }}" --}}
                      value="{{ old('receiver_name') ?? ($debit_note->receiver_name ?? $invoice->customer->entry) }}"
                      required
                      >
                      @include('_partials.validation', [
                        'invalid' => 'enter a name'
                      ])
                    </span>
                  </div>
                  <div class="row px-2 my-1">
                    <span>
                      <span class="text-muted form-text my-0">(Address of the Receiver)</span>
                      {{-- <textarea name="receiver_address" class="form-control" placeholder="Address Line">{{ old('receiver_address', strip_tags(str_replace('<br>', "\n", $invoice->customer->activeAddress()->entry ?? ''))) }}</textarea> --}}
                      <textarea name="receiver_address" class="form-control" placeholder="Address Line">{{ old('receiver_address') ?? ($debit_note->receiver_address ?? strip_tags(str_replace('<br>', "\n", $invoice->customer->activeAddress()->entry ?? ''))) }}</textarea>
                      @include('_partials.validation', [
                        'invalid' => 'enter address'
                      ])
                    </span>
                  </div>
                </div>
              </div>
              
              <div class="row my-2">
                <div class="col-md-6">
                  <strong>Debit amount to:</strong> <br>
                  <span class="text-muted form-text my-0">
                    (NOTE: Select 'Decrease' if you are deducting an amount from the invoice. Select 'Increase' if you are adding an adjustment to the total amount.)<x-req />
                  </span>
                  <div class="row my-2">
                    <div class="col-lg-6">
                      <label class="form-check form-check-inline text-danger mx-2">
                        <input type="radio" name="amount_type" class="form-check-input" required
                          value="decrease"
                          {{ (old('amount_type') ?? ($debit_note->amount_type ?? 'decrease')) === 'decrease' ? 'checked' : '' }}
                          {{ $form_type == 'edit' ? 'disabled' : '' }}>
                        <h4 class="form-check-label fs-3">
                          <i class="ti ti-trending-down"></i>Decrease
                        </h4>
                      </label>
                    </div>
                    <div class="col-lg-6">
                      <label class="form-check form-check-inline text-success mx-2">
                        <input type="radio" name="amount_type" class="form-check-input" required
                          value="increase"
                          {{-- {{ old('amount_type') === 'increase' ? 'checked' : '' }}> --}}
                          {{ (old('amount_type') ?? ($debit_note->amount_type ?? 'decrease')) === 'increase' ? 'checked' : '' }}
                          {{ $form_type == 'edit' ? 'disabled' : '' }}>
                        <h4 class="form-check-label fs-3">
                          <i class="ti ti-trending-up"></i>Increase
                        </h4>
                      </label>
                    </div>                    
                  </div>
                  
                </div>
              </div>

              <div class="row my-2">
                <div class="col-md-6">
                  <strong>
                    Reason for Debit:<x-req />
                  </strong>
                </div>
                <div class="col-md-12">
                  <textarea class="editor form-control border-0" name="reason" id="reason-editor" placeholder="Enter the reason here..">{!! old('reason') ?? ($debit_note->reason ?? '') !!}</textarea>
                </div>
              </div>

              <div class="row my-2">
                <div class="col-md-6">
                  <div class="row">
                    <strong>DETAILS:</strong>
                  </div>
                  <div class="row px-2 my-1">
                    <div class="col-lg-4 col-sm-12"><strong>Invoice No.:</strong></div>
                    <div class="col-lg-8 col-sm-12"> {{ $invoice->code }} </div>
                  </div>
                  <div class="row px-2 my-1">
                    <div class="col-lg-4 col-sm-12"><strong>Invoice Date:</strong></div>
                    <div class="col-lg-8 col-sm-12"> {{ date('M d Y', strtotime($invoice->inv_date)) }} </div>
                  </div>
                  <div class="row px-2 my-1">
                    <div class="col-lg-4 col-sm-12"><strong>Invoice Amount:</strong></div>
                    @if($invoice->tax_code_id || $invoice->ewt > 0)
                      <div class="col-lg-8 col-sm-12"> {{ format2Dec($invoice->total_lewt) }} </div>
                    @else
                      <div class="col-lg-8 col-sm-12"> {{ format2Dec($invoice->total) }} </div>
                    @endif
                  </div>
                  {{-- <div class="row px-2 my-1">
                    <div class="col-lg-4 col-sm-12"><strong>Debit Amount:</strong></div>
                    <div class="col-lg-8 col-sm-12">
                      <input type="text"
                      class="form-control maskedInput"
                      required>
                      <input type="hidden" name="debit_amount">
                      @include('_partials.validation', [
                        'invalid' => 'enter amount'
                      ])
                    </div>
                  </div> --}}
                </div>
              </div>

              <div class="row my-2">
                <div class="col-md-12">
                  <strong>
                    Please review the details below:
                  </strong>
                </div>
              </div>

              <div class="row">
                <div class="col-lg-12 my-2">
                  @livewire('inflows.debit-note-item', [
                    'category' => $invoice->category,
                    'debit_note_id' => isset($debit_note) ? $debit_note->id : null
                  ])
                </div>
              </div>

              <div class="row my-3">
                <div class="col-lg-12 my-2">
                  Thank you for your immediate attention.
                </div>
              </div>

              <div class="row my-3">
                <div class="col-lg-12 my-2">
                  Sincerely,
                </div>
              </div>

              {{-- <div class="row my-2">
                <div class="col-lg-7 col-sm-12">
                  <div class="row">
                    <div class="col-md-6 col-sm-12 me-2">
                      <input type="text" name="issuer_first_name" id="" class="form-control" placeholder="Enter First Name" required>
                    </div>
                    <div class="col-md-6 col-sm-12 me-2">
                      <input type="text" name="issuer_last_name" id="" class="form-control" placeholder="Enter Last Name" required>
                    </div>
                  </div>
                </div>
              </div> --}}

              <div class="row">
                <div class="col-lg-6 my-2">
                  <label for="" class="required"><strong>Your Name:<x-req /></strong></label>
                  <div class="row">
                    <div class="col-lg-6 col-sm-12">
                      <input type="text" name="issuer_first_name"
                        id="" 
                        class="form-control" 
                        placeholder="Enter First Name"
                        @auth
                          value="{{ old('issuer_first_name') ?? ($debit_note->issuer_first_name ?? auser()->first_name) }}"
                        @endauth
                        @guest value="{{ old('issuer_first_name') }}" @endguest
                        required>
                    </div>
                    <div class="col-lg-6 col-sm-12">
                      <input type="text" name="issuer_last_name" 
                        id="" 
                        class="form-control" 
                        placeholder="Enter Last Name" 
                        @auth
                          value="{{ old('issuer_last_name') ?? ($debit_note->issuer_last_name ?? auser()->last_name) }}"
                        @endauth
                        @guest value="{{ old('issuer_first_name') }}" @endguest
                        required>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-6 my-2">
                  <label for="" class="required"><strong>Your Title/Position:</strong></label>
                  <div class="row">
                    <div class="col-lg-12 col-sm-12">
                      <input type="text" 
                        name="issuer_title" 
                        id="" 
                        class="form-control" 
                        placeholder="Enter Title/Position"
                        value="{{ old('issuer_title') ?? ($debit_note->issuer_title ?? '') }}">
                    </div>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-lg-6 my-2">
                  <label for="" class="required"><strong>Your Company:</strong></label>
                  <div class="row">
                    <div class="col-lg-12 col-sm-12">
                      <input type="text" 
                        name="issuer_organization" 
                        id="" 
                        class="form-control" 
                        placeholder="Enter Company"
                        value="{{ old('issuer_organization') ?? ($debit_note->issuer_organization ?? auser()->organization->name) }}">
                    </div>
                  </div>
                </div>
              </div>

            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-sm-12 mb-3">
      <div class="alert-container p-0 m-0" id="alert-con">
        @include('_partials.error-alert')
        @include('_partials.warning-alert')
        @include('_partials.danger-alert')
        @include('_partials.info-alert')
      </div>
      <div class="card border-0 mb-3">
        <div class="card-body row m-1">
          <div class="col-12">
            <div class="d-grid gap-2">
              <button
                id="draft-btn"
                class="btn btn-outline-secondary"
              >
                <i class="ti ti-vocabulary icon"></i>
                Save as Draft
              </button>
              {{-- @if($hasDirectEmail ?? false)
                <div class="d-grid gap-2">
                  <button class="btn btn-outline-success mt-1 mb-2" data-bs-toggle="modal" data-bs-target="#modal-sendemail"><i class="ti ti-send icon"></i> <span>Send to Client</span></button>
                </div>
              @endif --}}
              <button
                id="submit-btn"
                class="btn btn-outline-primary"
              >
                <i class="ti ti-device-floppy icon"></i>
                Save for Approval
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection


@section('vendor-scripts')
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="//cdnjs.cloudflare.com/ajax/libs/numeral.js/2.0.6/numeral.min.js"></script>
  <script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
  @include('_partials.amount-masking-js')
  @include('_partials.validation-js')
@endsection

@section('page-scripts')
<script>
  $('#draft-btn').click(function() {
    addHiddenInput('submit_status', 'draft');
    document.getElementById('debit-form').dispatchEvent(new Event('submit'));
  });
  $('#submit-btn').click(function() {
    addHiddenInput('submit_status', 'for_approval');
    document.getElementById('debit-form').dispatchEvent(new Event('submit'));
  });
  function addHiddenInput(name, value) {
    let input = $('#debit-form').find('input[name="' + name + '"]');
    
    if (input.length === 0) {
      $('#debit-form').append('<input type="hidden" name="' + name + '" value="' + value + '">');
    } else {
      input.val(value);
    }
  }
</script>
<script>
  ClassicEditor
    .create( document.querySelector( '#reason-editor' ),{
      toolbar: {
        removeItems: [ 'imageUpload','uploadImage','mediaEmbed','insertTable','heading' ]
      }
    })
    .catch( error => {
      console.error( error );
  });
</script>
@endsection
