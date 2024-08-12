@push('styles')
	<style>
		#preview-label {
	    font-size:1.13em;
	  }
	  #iframe-preview1 {
	    width: 100%; 
	    height: 750px; 
	  }
	  #iframe-preview2 {
	    width: 100%; 
	    height: 770px; 
	  }
	  #iframe-preview3 {
	    width: 100%; 
	    height: 880px; 
	  }
	  /* Apply red border when invalid for select2 */
	  .is-invalid-sel2 + .select2-container .select2-selection--multiple {
	    border: 1px solid #d63939 !important;
	    position: relative;
	    padding-right: 25px; /* Make space for the icon */
	  }
	  /* Add x icon inside the Select2 field */
	  .is-invalid-sel2 + .select2-container .select2-selection--multiple::after {
	    content: "\eb55";
	    font-family: 'tabler-icons';
	    position: absolute;
	    margin: auto;
	    top: 50%;
	    right: 8px; 
	    transform: translateY(-50%);
	    color: #d63939;
	    font-size: 1.1rem;
	    stroke-width: 1.5;
	  }
	</style>
@endpush
@php
  $type = 'sales-invoices';
  switch($invoice->category)
  {
    case 'service':
      $type = 'service-invoices';
      break;
    case 'progress-billing':
      $type = 'progress-billing-invoices';
      break;
    default:
      $type = 'sales-invoices';
  }
@endphp
@php
  $latestEmailHistory = $invoice->emailHistories()->latest('date')->first();
@endphp
@if ($latestEmailHistory)
{{-- ============= Email Invoice Card Component Start ============= --}}
	<div class="card border-0 mb-3">
	  <div class="card-body row m-1">
	    <div class="d-grid gap-2">
	      <div class="mt-1">
	        <div class="form-label">Email Invoice</div>
	      </div> 
        

        {{-- ~~~~~~~~ Last sent email ~~~~~~~~ --}}
        @if ($latestEmailHistory->status == 'success')
          <div class="alert alert-important bg-info-lt mb-0 p-2" role="alert">
            <div class="d-flex">
              <div class="me-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-check" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                  <path d="M5 12l5 5l10 -10"></path>
                </svg>
              </div>
              <div>
                <b>Last email sent:</b>
                <div class="text-muted">
                  <span class="fw-500">{{ date('M d, Y', strtotime($latestEmailHistory->date)) }}</span> {{ date('h:i A', strtotime($latestEmailHistory->date)) }} 
                <span class="text-primary fw-500 fs-5">{{ \Carbon\Carbon::parse($latestEmailHistory->date)->diffForHumans() }}</span>
                </div>
              </div>
            </div>
          </div>
        {{-- ~~~~~~~~ Email error message ~~~~~~~~ --}}
        @elseif ($latestEmailHistory->status == 'failed')  
          <div class="alert alert-important bg-danger-lt mb-0" role="alert">
            <div class="d-flex">
              <div class="me-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-alert-circle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                  <circle cx="12" cy="12" r="9"></circle>
                  <line x1="12" y1="8" x2="12" y2="12"></line>
                  <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
              </div>
              <div>
              <div class="fs-5 mb-2"><span class="fw-500">{{ date('M d, Y', strtotime($latestEmailHistory->date)) }}</span> {{ date('h:i A', strtotime($latestEmailHistory->date)) }}</div>
                <b>Sending Failed:</b> An unexpected error occurred on the server. Please contact support for assistance.
              </div>
            </div>
          </div>
        @endif

	      {{-- ~~~~~~~~ Warning message ~~~~~~~~ --}}

	      {{-- <div class="alert alert-important bg-warning-lt mb-0" role="alert">
	        <div class="d-flex">
	          <div class="me-1">
	            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-alert-triangle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
	              <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
	              <path d="M12 9v2m0 4v.01"></path>
	              <path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75"></path>
	            </svg>
	          </div>
	          <div>
	            <div class="fs-5 mb-2"><span class="fw-500">Aug 21, 2024</span> 02:00PM</div>
	            <b>Sending Failed:</b> Network timeout occurred. Please check your internet connection and try again.
	          </div>
	        </div>
	      </div> --}}

	      <button class="btn btn-primary mt-1 mb-1" data-bs-toggle="modal" data-bs-target="#modal-sendemail"><i class="ti ti-mail icon"></i> <span>Resend Email Invoice</span></button>
	      <button id="btn-print" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modal-emailhistory">
	        <span id="button-text">
	          <i class="ti ti-eye icon"></i>
	          Show Email History
	        </span>
	        <div id="spinner" class="spinner-border text-white text-center" role="status" style="display: none;"></div>
	      </button>

	    </div>
	  </div>
	</div>
{{-- ============= Email Invoice Card Component End ============= --}}
@else
{{-- ============= Upload Invoice Card Component Start ============= --}}
@if ($invoice->currentStatus()->name !== 'Draft')
  <div class="card border-0 mb-3">
    <div class="card-body row m-1">
      <div class="d-grid gap-2">
        <div class="mt-1">
          <div class="form-label">Email Invoice</div>
        </div> 
        <button id="btn-print" class="btn btn-primary mt-1 mb-1" data-bs-toggle="modal" data-bs-target="#modal-emailupload"><i class="ti ti-mail icon"></i> <span>Upload Email Invoice</span></button>
          {{-- <a href="{{ route(userside() .'.media-files.email-record', [
            'folder'=> "Inflows", 'model'=> class_basename($invoice),'id' => encrypt($invoice->code)
          ]) }}"
          class="btn btn-outline-primary">Upload</a> --}}
      </div>
    </div>
  </div>
@endif
{{-- ============= Upload Invoice Card Component End ============= --}}
@endif

@section('modals')
{{-- Send Email Modal Start --}}
  <div class="modal modal-blur fade scroll-out" id="modal-sendemail" tabindex="-1" role="dialog" aria-labelledby="sendtoemailpopup" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Send to Client</h5>
          <button type="button" class="btn-close" data-bs-toggle="modal" data-bs-target="#modal-confirm" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="scroll-track-visible">
  {{-- ================================== FORM START ================================== --}}
      <form action="{{ route("portal.{$type}.invoice-email", $cipher) }}" method="POST">
        @csrf
            <div id="to-field" class="form-group mb-3 row">
              <label class="form-label col-1 col-form-label required">To:</label>
              <div class="send-to col ps-3 pe-1">
                <select class="to-email tblr-input-round @error('recipient_email')
                  'is-invalid is-invalid-sel2'
                @enderror" 
                name="recipient_email[]" multiple="multiple" required>
                </select>
                <small id="key-email" class="form-hint"></small>
                @error('recipient_email')
                  <div class="invalid-feedback">Please enter a valid email address. Ensure it includes an @ and a domain name like <b><i>"sample@email.com"</i></b>. Avoid spaces and special characters. </div>
                @enderror
              </div>
              <div id="btn-cc" class="col-auto px-0">
                <a href="#" class="btn btn-ghost-muted px-2">Cc</a>
              </div>
              <div id="btn-bcc" class="col-auto ps-0">
                <a href="#" class="btn btn-ghost-muted px-2">Bcc</a>
              </div>
            </div>
            <!--{{-- ~~~~~~~~~~~~~~~~~~~~ sample error message only for select2 ~~~~~~~~~~~~~~~~~~~~ 
                  NOTE: add the "is-invalid" and "is-invalid-sel2" classes to the select2 field plus the invalid-feedback div for the validation message/s --}}

            <p class="text-muted mb-0">Sample validation error state: </p> {{-- !! Please delete after !! --}}
            <div id="to-field" class="form-group mb-3 row">
              <label class="form-label col-1 col-form-label required">To:</label>
              <div class="send-to col ps-3 pe-1">
                <select class="to-email tblr-input-round is-invalid is-invalid-sel2" name="recipient-email" multiple="multiple" required>
                </select>
                <small id="key-email" class="form-hint"></small>
                <div class="invalid-feedback">Please enter a valid email address. Ensure it includes an @ and a domain name like <b><i>"sample@email.com"</i></b>. Avoid spaces and special characters. </div>
              </div>
            </div> -->
            <div id="cc-field" class="form-group mb-3 row" style="display:none">
              <label class="form-label col-1 col-form-label">Cc:</label>
              <div class="send-to col ps-3 pe-1">
                <select class="to-email tblr-input-round" name="cc_email[]" multiple="multiple">
                </select>
                <small id="key-email" class="form-hint"></small>
              </div>
            </div>
            <div id="bcc-field" class="form-group mb-3 row" style="display:none">
              <label class="form-label col-1 col-form-label">Bcc:</label>
              <div class="send-to col ps-3 pe-1">
                <select class="to-email tblr-input-round" name="bcc_email[]" multiple="multiple">
                </select>
                <small id="key-email" class="form-hint"></small>
              </div>
            </div>
            <div class="form-group mb-4 row">
              <label class="form-label col-1 col-form-label required">Subject:</label>
              <div class="col ps-3">
                <input id="email-subject" type="text" name="subject" class="form-control" aria-describedby="recipient" placeholder="Email Subject" value="New Invoice: [Invoice ID] from [Client Name]" required>
              </div>
            </div>
            <div class="mb-3">
              <div class="form-label">Email Template:</div>
              <div>
                <label class="form-check form-check-inline">
                  <input id="temp-opt1" class="form-check-input" value="initial" type="radio" name="template_option" checked>
                  <span class="form-check-label">Initial Email</span>
                </label>
                <label class="form-check form-check-inline">
                  <input id="temp-opt2" class="form-check-input" value="payment" type="radio" name="template_option">
                  <span class="form-check-label">Payment Reminder</span>
                </label>
                <label class="form-check form-check-inline">
                  <input id="temp-opt3" class="form-check-input" value="taxcert" type="radio" name="template_option">
                  <span class="form-check-label">Tax-Cert Reminder</span>
                </label>
              </div>
            </div>
            <div>
              <div class="d-flex justify-content-between mb-1">
                <h3 id="preview-label" class="form-label mb-0">Email Preview:</h3>
                <label class="ms-auto form-check form-switch mb-0">
                  <input id="btn-toggle-preview" class="form-check-input" type="checkbox" checked>
                  <span class="form-label">Show/Hide Email Preview</span>
                </label>
              </div>

              
              <div id="preview-container">
                <div id="preview1" class="email-preview">
                    <p class="px-2 mb-1 text-muted"><span class="fw-500">Note:</span> This template is for informing clients about their new invoice.</p>
                    <iframe id="iframe-preview1" class="border rounded" src="{{ route("portal.{$type}.invoice-initial", encrypt($invoice->code)) }}"></iframe>
                </div>
                <div id="preview2" class="email-preview" style="display: none;">
                    <p class="px-2 mb-1 text-muted"><span class="fw-500">Note:</span> This template is for reminding clients about their pending payments. Use it to notify them of their due dates and outstanding balances.</p>
                    <iframe id="iframe-preview2" class="border rounded" src="{{ route("portal.{$type}.invoice-reminder", encrypt($invoice->code)) }}"></iframe>
                </div>
                <div id="preview3" class="email-preview" style="display: none;">
                    <p class="px-2 mb-1 text-muted"><span class="fw-500">Note:</span> This template is for following up the tax certificate (Form 2307) from clients. It's a friendly reminder to help them comply with tax regulations.</p>
                    <iframe id="iframe-preview3" class="border rounded" src="{{ route("portal.{$type}.invoice-taxcert", encrypt($invoice->code)) }}"></iframe>
                </div>
            </div>
            </div>
          </div>
        </div>
        <div class="modal-footer border-top">
          <button id="btn-close-send" type="button" class="btn mt-3" data-bs-toggle="modal" data-bs-target="#modal-confirm">Cancel</button>
          <button type="submit" class="btn btn-primary px-4 mt-3"><i class="ti ti-send icon"></i> Send to Client</button>
        </div>
      </form>
  {{-- ================================== FORM END ================================== --}}
      </div>
    </div>
  </div>
{{-- Send Email Modal End --}}

{{-- Upload Email Modal Start --}}
<div class="modal modal-blur fade scroll-out" id="modal-emailupload" tabindex="-1" role="dialog" aria-labelledby="uploademailpopup" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Send to Client</h5>
        <button type="button" class="btn-close" data-bs-toggle="modal" data-bs-target="#modal-confirm" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="scroll-track-visible">
{{-- ================================== FORM START ================================== --}}
    <form action="{{ route("portal.{$type}.invoice-email-upload", $cipher) }}" method="POST">
      @csrf
          <div id="to-field" class="form-group mb-3 row">
            <label class="form-label col-1 col-form-label required">To:</label>
            <div class="send-to col ps-3 pe-1">
              <select class="to-email tblr-input-round @error('recipient_email')
                'is-invalid is-invalid-sel2'
              @enderror" 
              name="recipient_email[]" multiple="multiple" required>
              </select>
              <small id="key-email" class="form-hint"></small>
              @error('recipient_email')
                <div class="invalid-feedback">Please enter a valid email address. Ensure it includes an @ and a domain name like <b><i>"sample@email.com"</i></b>. Avoid spaces and special characters. </div>
              @enderror
            </div>
          </div>
          <div class="form-group mb-3 row">
            <label class="form-label col-1 col-form-label">Cc:</label>
            <div class="send-to col ps-3 pe-1">
              <select class="to-email tblr-input-round" name="cc_email[]" multiple="multiple">
              </select>
              <small id="key-email" class="form-hint"></small>
            </div>
          </div>
          <div class="form-group mb-3 row">
            <label class="form-label col-1 col-form-label">Bcc:</label>
            <div class="send-to col ps-3 pe-1">
              <select class="to-email tblr-input-round" name="bcc_email[]" multiple="multiple">
              </select>
              <small id="key-email" class="form-hint"></small>
            </div>
          </div>
          <div class="form-group mb-4 row">
            <label class="form-label col-1 col-form-label required">Subject:</label>
            <div class="col ps-3">
              <input id="email-subject" type="text" name="subject" class="form-control" aria-describedby="recipient" placeholder="Email Subject" required>
            </div>
          </div>
          <div>
            <div class="d-flex justify-content-between mb-1">
              <h3 id="preview-label" class="form-label mb-0">Email File Upload:</h3>
              <label class="ms-auto form-check form-switch mb-0">
                <input id="btn-toggle-preview" class="form-check-input" type="checkbox" checked>
                {{-- <span class="form-label">Show/Hide Email Preview</span> --}}
              </label>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer border-top">
        <button id="btn-close-send" type="button" class="btn mt-3" data-bs-toggle="modal" data-bs-target="#modal-confirm">Cancel</button>
        <button type="submit" class="btn btn-primary px-4 mt-3"><i class="ti ti-send icon"></i> Send to Client</button>
      </div>
    </form>
{{-- ================================== FORM END ================================== --}}
    </div>
  </div>
</div>

{{-- Upload Email Modal End --}}

{{-- Send Email Confirmation Modal Start --}}
  <div class="modal modal-blur fade" id="modal-confirm" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-body">
          <div class="modal-title">Are you sure?</div>
          <div>If you proceed, you will lose all your progress.</div>
        </div>
        <div class="modal-footer">
          <button id="btn-go-back" type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Cancel</button>
          <button id="btn-cancel-send" type="button" class="btn btn-danger" data-bs-dismiss="modal">Yes, lose my progress</button>
        </div>
      </div>
    </div>
  </div>
{{-- Send Email Confirmation Modal End --}}

{{-- Email History Modal Start --}}
  <div class="modal modal-blur fade scroll-out" id="modal-emailhistory" tabindex="-1" role="dialog" aria-labelledby="emailhistorypopup" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Email History</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-0">
          <div class="scroll-track-visible">
            <div class="card-table table-responsive">
              <table id="tbl-email-hist" class="table table-vcenter">
                <thead>
                  <tr>
                    <th class="dtheader">Template</th>
                    <th class="dtheader">Subject</th>
                    <th class="dtheader">Sent To</th>
                    <th class="dtheader">CC</th>
                    <th class="dtheader">BCC</th>
                    <th class="dtheader">Date</th>
                    <th class="dtheader">Status</th>
                  </tr>
                </thead>
                @forelse ($invoice->emailHistories as $history)
                  <tr>
                    @switch($history->template)
                      @case('initial')
                        <td class="text-muted">Initial Email</td>
                        @break
                      @case('payment')
                        <td class="text-muted">Payment Reminder</td>
                        @break
                      @case('taxcert')
                        <td class="text-muted">Tax-Cert Reminder</td>
                        @break
                      @default
                        <td class="text-muted">No Template</td>
                    @endswitch
                    <td>{{ $history->subject }}</td>
                    {{-- Sent To --}}
                    <td>
                      @if (isset($history->receiver))
                        @foreach ($history->receiver as $receiver)
                          <span class="badge bg-azure-lt me-2 mb-1">{{ $receiver }}</span>
                        @endforeach
                      @else
                        <span class="badge bg-secondary-lt me-2 mb-1">No Entry</span>
                      @endif
                    </td>
                    {{-- CC --}}
                    <td> 
                      @if (isset($history->cc_receiver))
                        @foreach ($history->cc_receiver as $receiver)
                          <span class="badge bg-azure-lt me-2 mb-1">{{ $receiver }}</span>
                        @endforeach
                      @else
                        <span class="badge bg-secondary-lt me-2 mb-1">No Entry</span>
                      @endif
                    </td>
                    {{-- BCC --}}
                    <td>
                      @if (isset($history->bcc_receiver))
                        @foreach ($history->bcc_receiver as $receiver)
                          <span class="badge bg-azure-lt me-2 mb-1">{{ $receiver }}</span>
                        @endforeach
                      @else
                        <span class="badge bg-secondary-lt me-2 mb-1">No Entry</span>
                      @endif
                    </td>
                    <td>
                      {{ date('M d, Y', strtotime($history->date)) }}
                      <span class="text-muted">
                        {{ date('h:i A', strtotime($history->date)) }}
                      </span>
                    </td>
                    <td>
                      @switch($history->status)
                        @case('success')
                          <span class="badge bg-green-lt">
                            {{ ucfirst($history->status) }}
                          </span>
                          @break
                        @case('failed')
                          <span class="badge bg-danger-lt">
                            {{ ucfirst($history->status) }}
                          </span>
                          @break
                        @default
                          <span class="badge bg-primary-lt">
                            {{ ucfirst($history->status) }}
                          </span>
                          @break
                      @endswitch
                    </td>
                  </tr>
                @empty
                <tr>
                  <td> NO RECORD</td>
                </tr>
                @endforelse
              </table>
            </div>
          </div>
        </div>
        <div class="modal-footer border-top">
          <button type="button" class="btn btn-primary px-4 mt-3" data-bs-toggle="modal" data-bs-target="#modal-sendemail"><i class="ti ti-mail icon"></i> Send Invoice Email</button>
          <button type="button" class="btn mt-3 px-4" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
{{-- Email History Modal End --}}

@endsection

@push('scripts')
	<script>
	  $(document).ready(function() {
	  // select2 email fields initialization
	    $('.to-email').select2({
	      dropdownParent: $('#modal-sendemail'),
	      placeholder: 'Enter recipient email',
	      dropdownAutoWidth: true,
	      tags: true,
	      width: '100%',
	      language: {
	        noResults: function() {
	          return '';
	        }
	      },
	      createTag: function (params) {
	        return {
	          id: params.term,
	            text: params.term,
	            newTag: true
	        };
	      }
	      // Hiding the dropdown options if there are (zero) or no options
	    }).on('select2:open', function() {
	      var resultsContainer = $('.select2-results__options');
	      
	      // Use a MutationObserver to detect changes in the results list
	      var observer = new MutationObserver(function(mutationsList, observer) {
	          mutationsList.forEach(function(mutation) {
	              if (mutation.addedNodes && mutation.addedNodes.length > 0) {
	                  $(mutation.addedNodes).each(function() {
	                      if ($(this).hasClass('select2-results__option') && $(this).text() === '') {
	                          $(this).remove();
	                      }
	                  });
	              }
	          });
	      });

	      // Observe changes in the results container
	      observer.observe(resultsContainer[0], { childList: true });
	    });

	    function checkButtonsVisibility() {
	      if ($('#btn-cc').is(':hidden') && $('#btn-bcc').is(':hidden')) {
	        $('#to-field .send-to').removeClass('pe-1');
	      }
	    }
	  // Show/hide CC and BCC fields
	    $('#btn-cc a').on('click', function(e) {
	        e.preventDefault();
	        $('#cc-field .send-to').removeClass('pe-1');
	        $('#cc-field').show();
	        $('#btn-cc').hide();
	        checkButtonsVisibility();
	    });

	    $('#btn-bcc a').on('click', function(e) {
	        e.preventDefault();
	        $('#bcc-field .send-to').removeClass('pe-1');
	        $('#bcc-field').show();
	        $('#btn-bcc').hide();
	        checkButtonsVisibility();
	    });

	  // Add form guide hint in select2 email fields
	    function showFormHint(element) {
	      $('.form-hint').html(''); // Clear all form hints
	      $('.form-hint').removeClass('mt-1'); // Remove the class from all form hints
	      element.siblings('.form-hint').html('Press <b>Enter</b> to add an email address and press <b>Backspace</b> to edit an existing email address');
	      element.siblings('.form-hint').addClass('mt-1');
	    }

	    function hideFormHint() {
	      $('.form-hint').html(''); // Clear all form hints
	      $('.form-hint').removeClass('mt-1'); // Remove the class from all form hints
	    }

	    // Listen for focus events on Select2 elements
	    $(document).on('focusin', '.select2-container--focus', function() {
	        showFormHint($(this));
	    });

	    // Listen for blur events on Select2 elements
	    $(document).on('focusout', '.select2-container--focus', function() {
	      setTimeout(() => {
	        if (!$(document.activeElement).closest('.select2-container--focus').length) {
	          hideFormHint();
	        }
	      }, 100); // Slight delay to allow class removal
	    });
	  }); 
	</script>
	{{-- Toggle of template options and showing and hiding of email preview --}}
	<script>
    $(document).ready(function() {
        const $toggleButton = $('#btn-toggle-preview');
        const $previewLabel = $('#preview-label');
        const $previewContainer = $('#preview-container');
        const $emailPreviews = $('.email-preview');
        const $emailSubject = $('#email-subject');

        function togglePreview() {
            if ($toggleButton.is(':checked')) {
                $previewLabel.show();
                showIframe(); // Show the appropriate iframe based on the selected radio button
            } else {
                $previewLabel.hide();
                $emailPreviews.hide();
            }
        }
	      // Function to show the appropriate iframe based on the selected radio button
        function showIframe() {
            const selectedOption = $('input[name="template_option"]:checked').attr('id');

            // Hide all iframes
            $emailPreviews.hide();

            // Show the selected iframe if the toggle button is checked
            if ($toggleButton.is(':checked')) {
                if (selectedOption === 'temp-opt1') {
                    $('#preview1').show();
                } else if (selectedOption === 'temp-opt2') {
                    $('#preview2').show();
                } else if (selectedOption === 'temp-opt3') {
                    $('#preview3').show();
                }
            }

            // Update the email subject based on the selected template option
            updateEmailSubject();
        }

        function updateEmailSubject() {
            const selectedOption = $('input[name="template_option"]:checked').attr('id');
            let subject = '';
            var invoice_code = "{{ $invoice->code }}";
            var organization_name = "{{ $organization->name }}";

            if (selectedOption === 'temp-opt1') {
                subject = 'New Invoice: '+ invoice_code +' from '+ organization_name +'';
            } else if (selectedOption === 'temp-opt2') {
                subject = 'Payment Reminder: Invoice '+ invoice_code +' from '+ organization_name +'';
            } else if (selectedOption === 'temp-opt3') {
                subject = 'Tax Certificate for Invoice '+ invoice_code +' from '+ organization_name +'';
            }

            $emailSubject.val(subject);
        }

        // Initialize the preview state based on the default checked state
        togglePreview();

        // Add event listener to toggle the preview when the checkbox state changes
        $toggleButton.on('change', function() {
            togglePreview();
        });

        // Attach change event listener to the radio buttons
        $('input[name="template_option"]').on('change', function() {
            showIframe();
        });
    });
	</script>
	<script>
	  // Script for closing modal confirmation
	 $(document).ready(function() {
	  var isConfirming = false;

	  // Handle the close button click on the parent modal (or the new Cancel button)
	  $('#btn-close-send').on('click', function(e) {
	    if (!isConfirming) {
	      e.preventDefault();
	      $('#modal-sendemail').modal('hide');
	      $('#modal-confirm').modal('show');
	    }
	  });

	  // Handle the confirmation button click
	  $('#btn-cancel-send').on('click', function() {
	    isConfirming = true;
	    $('#modal-confirm').modal('hide');
	  });

	  // Handle the cancel button click on the confirmation modal
	  $('#btn-go-back').on('click', function() {
	    $('#modal-confirm').modal('hide');
	    $('#modal-sendemail').modal('show');
	  });

	  // Handle modal hidden events to maintain state
	  $('#modal-confirm').on('hidden.bs.modal', function() {
	    if (isConfirming) {
	      // Do nothing, keep both modals closed
	      isConfirming = false;
	    } else {
	      $('#modal-sendemail').modal('show');
	    }
	  });
	});
	</script>
@endpush
