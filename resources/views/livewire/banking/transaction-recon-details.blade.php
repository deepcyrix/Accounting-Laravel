<div>
  {{-- HEADER ACTIONS START --}}
  <div class="px-3 m-1">
    @if ($state == 'readonly')
      <div class="d-flex align-item-center pt-2">
        <h4 class="card-title">Reconciled Transactions</h4>
        <div class="ms-auto">
          <button id="btn-edit-bankrecon" class="btn btn-sm-new-variation btn-outline-primary px-2" type="button"
          onclick="Livewire.dispatch('editMode')">
            <i class="ti ti-edit fs-4 me-1 pe-0"></i> Edit
          </button>
        </div>
      </div>
    @endif
    
    @if ($state == 'edit')
      <div class="d-flex align-item-center pt-2">
        <h4 class="card-title">Edit Reconciliation</h4>
        <div class="ms-auto">
          <button class="btn-cancel-bankrecon btn btn-sm-new-variation btn-outline-red px-2 me-1" type="button"
          data-bs-toggle="modal" data-bs-target="#mdl-recon-cancel">
            <i class="ti ti-x fs-4 me-1 pe-0"></i>
            Cancel Edit
          </button>
          <button class="btn-submit-bankrecon btn btn-sm-new-variation btn-primary px-2" type="button">
          <i class="ti ti-check fs-4 me-1 pe-0"></i>Confirm</button>
        </div>
      </div>
    @endif
  </div>
  {{-- HEADER ACTIONS END --}}

  {{-- HEADER TITLE START--}}
  <div>
    @if ($bank_transaction?->recon_status == 'reconciled')
    {{-- RECONCILED STATUS START --}}
      <div class="card bg-green-lt mb-3">
        <div class="card-body py-1">
          <div class="d-flex align-items-center">
            <div>
              <div class="text-muted fs-6">Bank Recon ID:</div>
              <div id="id-bank-recon">
                <a class="fs-3 text-teal fw-500">PNB0958J00001</a>
                <span class=""></span>
              </div>
            </div>
            <div class="ms-auto"><a href="#" class="text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Copy"><i class="ti ti-copy icon"></i></a></div>
          </div>
        </div>
      </div>
    {{-- RECONCILED STATUS END --}}
    @endif
    @if ($bank_transaction?->recon_status == 'unreconciled')
    {{-- UNRECONCILED STATUS START --}}
      <div class="bankdetails-section bg-yellow-lt p-3 border-bottom">
        <h4 class="fw-500 text-black">Bank Transaction for Reconciliation</h4>
        <div class="list-group-item bg-yellow-lt">
          <div class="row">
            <div class="col text-truncate">
              <div class="d-flex">
                <div class="text-body d-block fw-500 fs-3">
                  @php
                    $label = 'Deposit';
                    $amount = 0;
                    if ($bank_transaction->deposit > 0 ){
                      $label = 'Deposit';
                      $amount = $bank_transaction?->deposit;
                    }
                    else if ($bank_transaction->withdrawal > 0){
                      $label = 'Withdrawal';
                      $amount = $bank_transaction?->withdrawal;
                    }
                  @endphp
                  <span class="text-yellow">{{ $label }} Amount</span> 
                  - ₱ {{ format2Dec($amount) }}
                  <a href="#" class="text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Copy Amount">
                    <i class="ti ti-copy"></i>
                  </a>
                </div>
                <div class="ms-auto text-muted">{{ date('M d, Y', strtotime($bank_transaction?->date)) }}</div>
              </div>
              <div class="text-muted text-truncate mt-n1">
                Reference ID: 
                <span class="badge badge-pill bg-dark-lt fw-normal fs-5">
                  {{ $bank_transaction?->reference }}
                </span> 
                <a href="#" class="text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Copy Reference ID">
                  <i class="ti ti-copy"></i>
                </a>
              </div>
              <div class="text-muted text-truncate mt-n1">
                Description: 
                {{ $bank_transaction?->desc }}
                <a href="#" class="text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Copy Description">
                  <i class="ti ti-copy"></i>
                </a>
              </div>
              <div class="text-muted text-truncate mt-n1">
                Remarks: 
                {{ $bank_transaction?->remarks }}
                <a href="#" class="text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Copy Remarks">
                  <i class="ti ti-copy"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
      {{-- UNRECONCILED STATUS END --}}
    @endif
  </div>
  {{-- HEADER TITLE END--}}

  {{-- RECONCILED LIST DETAILS START --}}
  <div>
    @if ($state == 'edit')
      <div id="reconciled-section" class="bg-green-lt p-3 border-bottom border-success border-2 border-green">
        <h4 class="fw-500 text-black">Reconciled Entries</h4>
        @forelse ($selectedReconcileds as $selectedReconciled)
          <div class="list-group-item multiple-match border-top">
            <div class="row">
              <div id="recon-check-marker"></div>
              <div class="col text-truncate">
                <span href="#" class="text-body d-block fw-500 fs-3">
                  {{-- Code and amount --}}
                  <a href="#" target="_blank" id="recon-doc-id">
                    {{-- {{ $transaction->code }} --}}
                    {{ $selectedReconciled['code'] }}
                  </a> 
                  - ₱
                  {{ format2Dec($selectedReconciled['amount']) }}
                </span>
                {{-- Transaction Detatils Start --}}
                @foreach ($selectedReconciled['details'] as $key => $value)
                  <div class="text-muted text-truncate mt-n1">{{ ucfirst($key) }}: {{ $value }}</div>
                @endforeach
              </div>
              <div class="col-auto align-self-center">
                <button class="btn btn-sm-new-variation btn-muted btn-select" type="button"
                wire:click.prevent="removeReconcile('{{ $selectedReconciled['code'] }}')">
                  Remove
                </button>
              </div>
            </div>
          </div>
        @empty
          <div id="no-entry-marker" class="list-group-item bg-teal-lt">
            <div class="row text-center text-muted">
              <div class="fw-bold">No entries reconciled yet. </div>
              <div><u>Match</u> or <u>Select</u> from the items below to reconcile this transaction.</div>
            </div>
          </div>
        @endforelse
        
      </div>
    @endif

    @if ($state == 'readonly')
      <div id="view-recon-section" class="px-3 m-1">
        <div section="recon-stats" class="d-flex">
          @if ($bank_transaction?->recon_status == 'reconciled')
            <div class="badge badge-pill bg-green d-inline-flex align-items-center mr-2 mb-2">
              <i class="ti ti-circle-check icon me-2"></i>
              <span>Reconciled</span>
            </div>
          @endif
          @if ($bank_transaction?->recon_status == 'unreconciled')
            <div class="badge badge-pill bg-yellow d-inline-flex align-items-center mr-2 mb-2">
              <i class="ti ti-alert-circle icon me-2"></i>
              <span>Unreconciled</span>
            </div>
          @endif
          <div class="ms-auto fs-3">
            Amount: 
            <span class="{{ $bank_transaction?->recon_status == 'reconckled' ? 'text-green' : 'text-yellow' }} fw-bold">
              ₱ 10,000.00
            </span>
          </div>
        </div>
        @forelse ($reconcileds as $reconciled)
          <div class="list-group-item mb-3">
            <div class="row">
              <div class="col text-truncate">
                <span class="text-body d-block fw-500 fs-3"><a href="#" target="_blank" class="text-teal">PR240322000001</a> - ₱10,000.00</span>
                <div class="text-muted text-truncate mt-n1">Project: Truxton Property Management</div>
                <div class="text-muted text-truncate mt-n1">Purpose: Scaffolding</div>
              </div>
            </div>
          </div>
        @empty
          <div class="mb-3">
            <div id="no-entry-marker" class="list-group-item bg-teal-lt">
              <div class="row text-center text-muted">
                <div class="fw-bold">No entries reconciled yet. </div>
                <div><u>Match</u> or <u>Select</u> from the items below to reconcile this transaction.</div>
              </div>
            </div>
          </div>
        @endforelse
        
      </div>
    @endif
  </div>
  {{-- RECONCILED LIST DETAILS END --}}


  {{-- UNRECON STATUS OR EDIT START --}}
  @if ($state == 'edit')
    <div id="edit-recon-section" class="">
      <div id="possible-exact-section" class="border-bottom border-primary border-1">
        <div class="accordion bg-primary-lt">
          <div class="accordion-item rounded-0">
            <h2 class="accordion-header" id="heading-1">
              <button class="accordion-button " type="button" data-bs-toggle="collapse" data-bs-target="#collapse-1" aria-expanded="true">
                <h4 class="text-black fw-500 mb-0">Possible Exact Matches</h4>
                <div class="col-auto align-self-center ms-2">
                  <span class="form-help" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="Select the exact match if available." data-bs-html="true" data-bs-trigger="hover focus">?</span>
                </div>
              </button>
            </h2>
            <div id="collapse-1" class="accordion-collapse collapse show" data-bs-parent="#accordion-example">
              <div class="accordion-body pt-0">
                <div class="search-categories mb-3">
                  <form id="search-model" >
                    <span class="input-icon">
                      <input id="indexSearch" type="text" class="form-control form-control" placeholder="Search" name="search" value="{{ request()->search ?? '' }}">
                      <span class="input-icon-addon me-3">
                        <i class="ti ti-search icon"></i>
                      </span>
                    </span>
                  </form>
                </div>
                <div class="list-group-item exact-match border-top">
                  <div class="row">
                    <div id="recon-check-marker"></div>
                    <div class="col text-truncate">
                      <span href="#" class="text-body d-block fw-500 fs-3"><a href="#" target="_blank" id="recon-doc-id">BA240315000052</a> - ₱10,000.00</span>
                      <div class="text-muted text-truncate mt-n1">Project: Scarlett</div>
                      <div class="text-muted text-truncate mt-n1">Purpose: Employee's Bonuses</div>
                    </div>
                    <div class="col-auto align-self-center">
                      <button class="btn btn-sm-new-variation btn-match btn-primary" type="button">
                        Match
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div id="match-multiple-section" class="p-3">
        <div class="d-flex align-items-center mb-3">
          <h4 class="fw-500 mb-0">Match Multiple Transactions</h4>
          <div class="col-auto ms-2">
            <span class="form-help" data-bs-toggle="popover" data-bs-placement="top"
            data-bs-content="Multiple transactions can be selected to match the transaction amount."
            data-bs-html="true" data-bs-trigger="hover focus">?</span>
          </div>
          <div class="ms-auto">
            <div class="search-categories">
              <form id="search-model" >
                <span class="input-icon">
                  <input id="indexSearch" type="text" class="form-control form-control" placeholder="Search" name="search" value="{{ request()->search ?? '' }}"
                  wire:model.live="searchTransactions">
                  <span class="input-icon-addon me-3">
                    <i class="ti ti-search icon"></i>
                  </span>
                </span>
              </form>
            </div>
          </div>
        </div>
        @forelse ($transactions as $transaction)
          <div class="list-group-item multiple-match border-top">
            <div class="row">
              <div id="recon-check-marker"></div>
              <div class="col text-truncate">
                <span href="#" class="text-body d-block fw-500 fs-3">
                  {{-- Code and amount --}}
                  <a href="#" target="_blank" id="recon-doc-id">
                    {{-- {{ $transaction->code }} --}}
                    {{ $transaction['code'] }}
                  </a> 
                  - ₱{{ format2Dec($transaction['amount']) }}
                </span>
                {{-- Transaction Detatils Start --}}
                @foreach ($transaction['details'] as $key => $value)
                    <div class="text-muted text-truncate mt-n1">{{ ucfirst($key) }}: {{ $value }}</div>
                @endforeach
                {{-- <div class="text-muted text-truncate mt-n1">
                  Project: PR1J
                </div>
                <div class="text-muted text-truncate mt-n1">Vendor: Scarlet Reyes</div>
                <div class="text-muted text-truncate mt-n1">Purpose: Sample purpose stated here</div> --}}
                {{-- Transaction Detatils End --}}
              </div>
              <div class="col-auto align-self-center">
                <button class="btn btn-sm-new-variation btn-outline-primary btn-select" type="button"
                wire:click.prevent="selectReconcile('{{ $transaction['code'] }}')">
                  Select
                </button>
              </div>
            </div>
          </div>
        @empty
          <div id="no-entry-marker" class="list-group-item bg-teal-lt">
            <div class="row text-center text-muted">
              <div class="fw-bold">No entries found... </div>
              {{-- <div><u>Match</u> or <u>Select</u> from the items below to reconcile this transaction.</div> --}}
            </div>
          </div>
        @endforelse
        {{-- Pagination Links --}}
        <div class="mt-3">
            {{ $transactions->links() }} {{-- This will render pagination controls --}}
        </div>
      </div>
    </div>
  @endif

  @if ($state == 'edit')
    <div id="edit-recon-buttons" class="modal-footer border-top pt-2">
      <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Confirm Recon</button>
      <button type="button" class="btn btn-red btn-cancel-bankrecon"
      data-bs-toggle="modal" data-bs-target="#mdl-recon-cancel">
        Cancel
      </button>
      {{-- Use this class if the amount is 0.00 meaning entries completely matched the transaction amount being reconciled --}}
      {{-- <div class="ms-auto fs-3">
        Pending: <span class="text-green fw-bold">₱ 0.00</span>
      </div> --}}

      {{-- Used this class if there is still pending amount --}}
      <div class="ms-auto fs-3">
        Pending: 
        <span class="text-orange fw-bold">
          ₱ {{ format2Dec($amount) }}
        </span>
      </div>
    </div>
  @endif
  {{-- UNRECON STATUS OR EDIT END --}}
</div>

@push('modals-push')
{{-- Alert Mismatch Modal: Modal for alerting users for Mismatch Balances in Reconciliation --}}
	<div class="modal modal-blur fade" id="mdl-recon-mismatch" tabindex="-1" role="dialog" aria-hidden="true">
	  <div class="modal-dialog modal-dialog-centered" role="document">
	    <div class="modal-content">
	      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
	      <div class="modal-status bg-danger"></div>
	      <div class="modal-body text-center py-4">
	        <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
	        <h3>Warning: The amounts you are trying to reconcile do not match.</h3>
	        <div class="text-muted">
						<p>Please review the discrepancy and ensure the transactions are correctly matched before proceeding.</p>
						<p><b>Note:</b> Reconciliation cannot be completed until the discrepancies are resolved.</p>
					</div>
	      </div>
	      <div class="modal-footer">
	        <div class="w-100">
	          <div class="row">
	            <div class="col"><a href="#" class="btn w-100" data-bs-toggle="modal" data-bs-target="#mdl-banktrans-info">
                Go Back
              </a>
	            </div>
	            <div class="col">
                <a id="btn-confirmed-cancelrecon" href="#" class="btn btn-danger w-100" data-bs-toggle="modal"
                data-bs-target="#mdl-banktrans-info"
                onclick="Livewire.dispatch('readMode')">
                  Cancel Reconciliation
                </a>
	            </div>
	          </div>
	        </div>
	      </div>
	    </div>
	  </div>
	</div>
{{-- Alert Mismatch Modal End --}}

{{-- Alert Cancel Modal: Modal for alerting users for Cancelling in Reconciliation will lose progress --}}
  <div class="modal modal-blur fade" id="mdl-recon-cancel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-danger"></div>
        <div class="modal-body text-center py-4">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
          <h3>Warning: Canceling Reconciliation</h3>
          <div class="text-muted">
            <p>Canceling the reconciliation will result in losing all progress made so far. Please ensure that you want to proceed.</p>
          </div>
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col"><a href="#" class="btn w-100" data-bs-toggle="modal" data-bs-target="#mdl-banktrans-info">
                Go Back
              </a>
              </div>
              <div class="col">
                <a id="btn-confirmed-cancelrecon" href="#" class="btn btn-danger w-100" data-bs-toggle="modal"
                data-bs-target="#mdl-banktrans-info"
                onclick="Livewire.dispatch('readMode')">
                  Cancel Reconciliation
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
{{-- Alert Cancel Modal End --}}
@endpush

@push('scripts')
  {{-- <script type="text/javascript">
    // Toggling of View & Edit States of Bank Reconciliation
    $(document).ready(function() {
      // Handle the Edit Button click
      // $('#btn-edit-bankrecon').on('click', function() {
      //   $('#view-recon-section').addClass('d-none');
      //   $('#edit-recon-buttons').removeClass('d-none');

      // });
      // Handle the Cancel Button click
      $('.btn-cancel-bankrecon').on('click', function() {
        $('#mdl-recon-mismatch').modal('show');
        $('#mdl-banktrans-info').modal('hide');
      });
      // Reloads the page to refresh the modal once edit recon is cancelled
      $('#btn-confirmed-cancelrecon').on('click', function() {
        location.reload(); 
      });
      // // Handle the Unreconciled Links from the main table Recon Status Column
      // $('.unrecon-entry-link').on('click', function() {
    //     $('#mdl-banktrans-info').modal('show');
      //   $('#edit-recon-section').removeClass('d-none');
      //   $('#view-recon-section').addClass('d-none');
    //   	$('a[href="#tab-recon"]').tab('show');
      //   $('#edit-recon-buttons').removeClass('d-none');
    //   });
      // // Handle the Reconciled Links from the main table Recon Status Column
      // $('.recon-entry-link').on('click', function() {
    //     $('#mdl-banktrans-info').modal('show');
      //   $('#edit-recon-section').addClass('d-none');
      //   $('#view-recon-section').removeClass('d-none');
    //   	$('a[href="#tab-recon"]').tab('show');
      //   $('#edit-recon-buttons').addClass('d-none');
    //   });

    // Handle the Unreconciled Links from the main table Recon Status Column
    // $('.unrecon-entry-link').on('click', function() {
    //     $('#mdl-banktrans-info').modal('show');
    //     $('#edit-recon-section').removeClass('d-none'); // Show edit mode
    //     $('#view-recon-section').addClass('d-none');    // Hide view mode
    //     $('a[href="#tab-recon"]').tab('show');          // Switch to Recon tab
      
    //     manageReconButtons(); // Ensure the buttons are shown or hidden correctly
    // });

    // // Handle the Reconciled Links from the main table Recon Status Column
    // $('.recon-entry-link').on('click', function() {
    //     $('#mdl-banktrans-info').modal('show');
    //     $('#edit-recon-section').addClass('d-none');    // Hide edit mode
    //     $('#view-recon-section').removeClass('d-none'); // Show view mode
    //     $('a[href="#tab-recon"]').tab('show');          // Switch to Recon tab
      
    //     manageReconButtons(); // Ensure the buttons are shown or hidden correctly
    // });

    });
  </script>
  <script type="text/javascript">
    // Handle the reconciliation interactivity in the recon details section
    $(document).ready(function () {
      // Show no-entry-marker initially
      $('#no-entry-marker').show();

      // Handle Match or Select button clicks
      $('.btn-match, .btn-select').on('click', function () {
          let listItem = $(this).closest('.list-group-item');

          // Move the item to the Reconciled Entries section
          $('#reconciled-section').append(listItem);

          // Modify #recon-check-marker to add the checkmark icon
          let checkMarker = listItem.find('#recon-check-marker');
          checkMarker.addClass('col-auto d-flex align-items-center');
          checkMarker.html('<span class="checked-recon"><i class="ti ti-check"></i></span>');

          // Change the #recon-doc-id text color to text-teal
          let docId = listItem.find('#recon-doc-id');
          docId.addClass('text-teal');

          // Change button style from Match/Select to Remove
          $(this).removeClass('btn-primary btn-outline-primary').addClass('btn-muted').text('Remove');

          // Update click event to handle removal
          $(this).off('click').on('click', function () {
              handleRemove(listItem);
          });

          // Hide no-entry-marker since we added an item
          checkReconciledEntries();
      });

      // Handle Remove button click
      function handleRemove(listItem) {
          // Move the item back to its original section (either Exact Matches or Multiple Matches)
          if (listItem.hasClass('exact-match')) {
              $('#possible-exact-section .accordion-body').append(listItem);
          } else if (listItem.hasClass('multiple-match')) {
              $('#match-multiple-section').append(listItem);
          }

          // Remove the checkmark icon from #recon-check-marker
          let checkMarker = listItem.find('#recon-check-marker');
          checkMarker.removeClass('col-auto d-flex align-items-center');
          checkMarker.empty(); // Remove the checkmark content

          // Revert the #recon-doc-id text color by removing text-teal class
          let docId = listItem.find('#recon-doc-id');
          docId.removeClass('text-teal');

          // Change button style back to Match/Select
          let button = listItem.find('.btn-muted');
          if (listItem.hasClass('exact-match')) {
              button.removeClass('btn-muted').addClass('btn-primary').text('Match');
          } else if (listItem.hasClass('multiple-match')) {
              button.removeClass('btn-muted').addClass('btn-outline-primary').text('Select');
          }

          // Rebind the click event for the Match/Select button
          button.off('click').on('click', function () {
              let newListItem = $(this).closest('.list-group-item');
              $('#reconciled-section').append(newListItem);
              handleMatch(newListItem);
          });

          // Check if the reconciled section is empty and show no-entry-marker if needed
          checkReconciledEntries();
      }

      // Handle Match/Select to Reconciled Entries
      function handleMatch(listItem) {
          // Modify #recon-check-marker to add the checkmark icon
          let checkMarker = listItem.find('#recon-check-marker');
          checkMarker.addClass('col-auto d-flex align-items-center');
          checkMarker.html('<span class="checked-recon"><i class="ti ti-check"></i></span>');

          // Change the #recon-doc-id text color to text-teal
          let docId = listItem.find('#recon-doc-id');
          docId.addClass('text-teal');

          // Change button style from Match/Select to Remove
          let button = listItem.find('.btn-primary, .btn-outline-primary');
          button.removeClass('btn-primary btn-outline-primary').addClass('btn-muted').text('Remove');

          // Update click event to handle removal
          button.off('click').on('click', function () {
              handleRemove(listItem);
          });

          // Hide no-entry-marker since we added an item
          checkReconciledEntries();
      }

      // Function to check if there are reconciled entries
      function checkReconciledEntries() {
          if ($('#reconciled-section .list-group-item').length > 1) {
              $('#no-entry-marker').hide();  // Hide marker if we have entries
          } else {
              $('#no-entry-marker').show();  // Show marker if no reconciled entries exist
          }
      }
    });
  </script>
  <script>
  // Opens the Bank Statement Modal onclick to avoid conflict with tooltip
  $(document).ready(function () {
    $('#btn-showBankStmts').on('click', function() {
      $('#mdl-bs-files').modal('show');
    });
  });
  </script> --}}
@endpush
