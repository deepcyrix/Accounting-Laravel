{{-- ============= This Component is for the create and edit blade form of the Invoices ============= --}}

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
  switch($category)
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

@push('modals-push')
{{-- Send Email Modal Start --}}
  <div class="modal modal-blur fade scroll-out" id="modal-sendemail" tabindex="-1" role="dialog" aria-labelledby="sendtoemailpopup" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Send to Client</h5>
          <button type="button" class="btn-close" data-bs-toggle="modal" data-bs-target="#modal-cancel" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="scroll-track-visible">
  {{-- ================================== FORM START ================================== --}}
      <form method="POST" id="invoice-email-form">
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
                <p class="px-2 mb-1 text-muted"><span class="fw-500">Note:</span> [Invoice Code] is where the Invoice Code will be placed.</p>
              </div>
            </div>
            <div class="mb-3">
              <div class="form-label">Email Template:</div>
              <div>
                <label class="form-check form-check-inline">
                  <input id="temp-opt1" class="form-check-input" value="initial" type="radio" name="template_option" checked>
                  <span class="form-check-label">Initial Email</span>
                </label>
                {{-- <label class="form-check form-check-inline">
                  <input id="temp-opt2" class="form-check-input" value="payment" type="radio" name="template_option">
                  <span class="form-check-label">Payment Reminder</span>
                </label>
                <label class="form-check form-check-inline">
                  <input id="temp-opt3" class="form-check-input" value="taxcert" type="radio" name="template_option">
                  <span class="form-check-label">Tax-Cert Reminder</span>
                </label> --}}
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
                    <iframe id="iframe-preview1" class="border rounded" src="{{ route("portal.{$type}.invoice-initial", ['isForm' => true]) }}"></iframe>
                </div>
                {{-- <div id="preview2" class="email-preview" style="display: none;">
                    <p class="px-2 mb-1 text-muted"><span class="fw-500">Note:</span> This template is for reminding clients about their pending payments. Use it to notify them of their due dates and outstanding balances.</p>
                    <iframe id="iframe-preview2" class="border rounded" src="{{ route("portal.{$type}.invoice-reminder", ['isForm' => true]) }}"></iframe>
                </div>
                <div id="preview3" class="email-preview" style="display: none;">
                    <p class="px-2 mb-1 text-muted"><span class="fw-500">Note:</span> This template is for following up the tax certificate (Form 2307) from clients. It's a friendly reminder to help them comply with tax regulations.</p>
                    <iframe id="iframe-preview3" class="border rounded" src="{{ route("portal.{$type}.invoice-taxcert", ['isForm' => true]) }}"></iframe>
                </div> --}}
            </div>
            </div>
          </div>
        </div>
        <div class="modal-footer border-top">
          <button id="btn-close-send" type="button" class="btn mt-3" data-bs-toggle="modal" data-bs-target="#modal-cancel">Cancel</button>
          <button data-bind='click: submitForm' id="submit-btn" type="button" class="btn btn-primary px-4 mt-3 submit-btnx"><i class="ti ti-send icon"></i> Send to Client</button>
        </div>
      </form>
  {{-- ================================== FORM END ================================== --}}
      </div>
    </div>
  </div>
{{-- Send Email Modal End --}}


{{-- Send Email Confirmation Modal Start --}}
  <div class="modal modal-blur fade" id="modal-cancel" tabindex="-1" role="dialog" aria-hidden="true">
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

@endpush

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
            var invoice_code = "[Invoice Code]";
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
	      $('#modal-cancel').modal('show');
	    }
	  });

	  // Handle the confirmation button click
	  $('#btn-cancel-send').on('click', function() {
	    isConfirming = true;
	    $('#modal-cancel').modal('hide');
	  });

	  // Handle the cancel button click on the confirmation modal
	  $('#btn-go-back').on('click', function() {
	    $('#modal-cancel').modal('hide');
	    $('#modal-sendemail').modal('show');
	  });

	  // Handle modal hidden events to maintain state
	  $('#modal-cancel').on('hidden.bs.modal', function() {
	    if (isConfirming) {
	      // Do nothing, keep both modals closed
	      isConfirming = false;
	    } else {
	      $('#modal-sendemail').modal('show');
	    }
	  });
	});
	</script>
  <script>
    $(document).ready(function () {
      $('.submit-btnx').on('click',function(e){
        e.preventDefault();
        // $('#invoice-form').on('submit', function (e) {
          // e.preventDefault();
    
          // Collect form data
          var formDataArray = {
            recipient_email: $('select[name="recipient_email[]"]').val(),
            cc_email: $('select[name="cc_email[]"]').val(),
            bcc_email: $('select[name="bcc_email[]"]').val(),
          };

          var formData = {
            subject: $('input[name="subject"]').val(),
            template_option: $('input[name="template_option"]:checked').val()
          };
    
          // Create and append hidden inputs dynamically
          $.each(formDataArray, function (name, values) {
            $.each(values, function(index, value){
              $('<input>')
                .attr('type', 'hidden')
                .attr('name', name + '[]')
                .val(value)
                .appendTo('#invoice-form');
            });
          });
          $.each(formData, function (name, values) {
            $('<input>')
              .attr('type', 'hidden')
              .attr('name', name)
              .val(values)
              .appendTo('#invoice-form');
          });

          $('input[name="invStatus"]').val('direct');

          // Submit the form
          $('#invoice-form').unbind('submit').submit();
        // });
      });
    });
  </script>
  
@endpush
