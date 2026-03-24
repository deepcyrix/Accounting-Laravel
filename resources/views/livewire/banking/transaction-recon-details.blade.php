@push('scripts')
<style>
  .wrap-requestor {
      white-space: normal !important;
      word-break: break-word;
      min-width: 280px;
   }
</style>
@endpush


<div>
  <div wire:loading wire:target="editMode, confirmReconciliation, confirmUnreconciliation"> 
    <div class="position-absolute top-50 start-50 translate-middle" id="select-loader">
      <div class="spinner-border" role="status"></div>
    </div>
  </div>
  <div wire:loading.remove wire:target="editMode, confirmReconciliation, confirmUnreconciliation">
  {{-- HEADER ACTIONS START --}}
  <div class="px-3">
    @if ($state == 'readonly')
      <div class="d-flex align-item-center pt-2">
        <h4 class="card-title">Reconciled Transactions</h4>
        <div class="ms-auto">
          <button id="btn-edit-bankrecon" class="btn btn-sm-new-variation btn-outline-primary px-2" type="button"
          {{-- onclick="Livewire.dispatch('editMode')" --}}
          wire:click="editMode"
          >
            <i class="ti ti-edit fs-4 me-1 pe-0"></i> Edit
          </button>
        </div>
      </div>
    @endif
    
    @if ($state == 'edit')
      <div class="d-flex align-item-center pt-2">
        <h4 class="card-title">Edit Reconciliation</h4>
        @if ($bank_transaction?->recon_status == 'reconciled')
          <div class="ms-auto">
            <button class="btn-cancel-bankrecon btn btn-sm-new-variation btn-outline-yellow px-2 me-1"
            wire:click.prevent="confirmUnreconciliation(
              @js(route(userSide().'.bank-transactions.unreconciled', ['cipher' => encrypt($bank_transaction?->code)])),
              {{ json_encode($selectedReconcileds) }}
            )">
              <i class="ti ti-x fs-4 me-1 pe-0"></i>
              Unreconcile
            </button>

            {{-- <button class="btn-submit-bankrecon btn btn-sm-new-variation btn-primary px-2" type="button">
            <i class="ti ti-check fs-4 me-1 pe-0"></i>Confirm</button> --}}
          </div>
        @endif
      </div>
    @endif
  </div>
  {{-- HEADER ACTIONS END --}}

  {{-- HEADER TITLE START--}}
  <div>
    @if ($bank_transaction?->recon_status == 'reconciled')
    {{-- RECONCILED STATUS START --}}
      <div class="card bg-green-lt mb-3 mx-3">
        <div class="card-body py-1">
          <div class="d-flex align-items-center">
            <div>
              <div class="text-muted fs-6">Bank Recon ID:</div>
              <div id="id-bank-recon">
                <a class="fs-3 text-teal fw-500">
                  {{-- PNB0958J00001 --}}
                  {{ $bank_transaction?->bankRecon->code }}
                </a>
                <span class=""></span>
              </div>
            </div>
            <div class="ms-auto"><a href="#" class="text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Copy"><i class="ti ti-copy icon"></i></a></div>
          </div>
        </div>
      </div>
      <div class="bankdetails-section bg-green-lt p-3 border-bottom">
        <h4 class="fw-500 text-black">Bank Transaction Reconciled</h4>
        <div class="list-group-item bg-green-lt">
          <div class="row">
            <div class="col">
              <div class="d-flex">
                <div class="text-body d-block fw-500 fs-3">
                  @php
                    $label = 'Deposit';
                    $unrecon_amount = 0;
                    if ($bank_transaction->deposit > 0 ){
                      $label = 'Deposit';
                      $unrecon_amount = $bank_transaction?->deposit;
                    }
                    else if ($bank_transaction->withdrawal > 0){
                      $label = 'Withdrawal';
                      $unrecon_amount = $bank_transaction?->withdrawal;
                    }
                  @endphp
                  <span class="text-green">{{ $label }} Amount</span> 
                  - ₱ {{ format2Dec($unrecon_amount) }}
                  <a href="#" class="text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Copy Amount">
                    <i class="ti ti-copy"></i>
                  </a>
                </div>
                <div class="ms-auto text-muted">{{ date('M d, Y', strtotime($bank_transaction?->date)) }}</div>
              </div>
              <div class="text-muted">
                Reference ID: 
                <span class="badge badge-pill bg-dark-lt fw-normal fs-5">
                  {{ $bank_transaction?->reference }}
                </span> 
                <a href="#" class="text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Copy Reference ID">
                  <i class="ti ti-copy"></i>
                </a>
              </div>
              <div class="text-muted">
                Description: 
                {{ $bank_transaction?->desc }}
                <a href="#" class="text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Copy Description">
                  <i class="ti ti-copy"></i>
                </a>
              </div>
              <div class="text-muted">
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
    {{-- RECONCILED STATUS END --}}
    @endif
    @if ($bank_transaction?->recon_status == 'unreconciled')
    {{-- UNRECONCILED STATUS START --}}
      <div class="bankdetails-section bg-yellow-lt p-3 border-bottom">
        <h4 class="fw-500 text-black">Bank Transaction for Reconciliation</h4>
        <div class="list-group-item bg-yellow-lt">
          <div class="row">
            <div class="col">
              <div class="d-flex">
                <div class="text-body d-block fw-500 fs-3">
                  @php
                    $label = 'Deposit';
                    $unrecon_amount = 0;
                    if ($bank_transaction->deposit > 0 ){
                      $label = 'Deposit';
                      $unrecon_amount = $bank_transaction?->deposit;
                    }
                    else if ($bank_transaction->withdrawal > 0){
                      $label = 'Withdrawal';
                      $unrecon_amount = $bank_transaction?->withdrawal;
                    }
                  @endphp
                  <span class="text-yellow">{{ $label }} Amount</span> 
                  - ₱ {{ format2Dec($unrecon_amount) }}
                  <a href="#" class="text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Copy Amount">
                    <i class="ti ti-copy"></i>
                  </a>
                </div>
                <div class="ms-auto text-muted">{{ date('M d, Y', strtotime($bank_transaction?->date)) }}</div>
              </div>
              <div class="text-muted">
                Reference ID: 
                <span class="badge badge-pill bg-dark-lt fw-normal fs-5">
                  {{ $bank_transaction?->reference }}
                </span> 
                <a href="#" class="text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Copy Reference ID">
                  <i class="ti ti-copy"></i>
                </a>
              </div>
              <div class="text-muted">
                Description: 
                {{ $bank_transaction?->desc }}
                <a href="#" class="text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Copy Description">
                  <i class="ti ti-copy"></i>
                </a>
              </div>
              <div class="text-muted">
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
            <div class="wrap-requestor">
              <div id="recon-check-marker"></div>
              <div class="col">
                <span href="#" class="text-body d-block fw-500 fs-3">
                  {{-- Code and amount --}}
                  <a href="{{ $selectedReconciled['details']['url'] }}" target="_blank" id="recon-doc-id">
                    {{-- {{ $transaction->code }} --}}
                    {{ $selectedReconciled['code'] }}
                  </a> 
                  - ₱
                  {{ format2Dec($selectedReconciled['amount']) }}
                </span>
                {{-- Transaction Detatils Start --}}
                @foreach ($selectedReconciled['details'] as $key => $value)
                  @if ($key === 'url')
                    @continue
                  @endif
                  <div class="text-muted">{{ ucfirst($key) }}: {{ $value }}</div>
                @endforeach
              </div>
              <div class="col-auto align-self-center">
                <button class="btn btn-sm-new-variation btn-muted btn-select" type="button"
                wire:click.prevent="removeReconcile('{{ $selectedReconciled['code'] }}')">
                  Remove
                </button>
              </div>
              <div class="ms-auto text-body text-end">
                <div>
                  Amount Allocated: <span class="text-green fw-bold">{{ format2Dec($selectedReconciled['allocated_amount']) }}</span>
                </div>
                <div>
                  Outstanding Amount: <span class="text-yellow fw-bold">{{ format2Dec($selectedReconciled['outstanding_balance']) }}</span>
                </div>
              </div>

              @if (!empty($selectedReconciled['acknowledgement_receipts']))
                <div class="row mt-1 mb-0">
                  <div class="accordion p-0">
                    <div class="accordion-item border-0">
                      <h2 class="accordion-header" id="heading-matchSection-relVouchers-{{ $selectedReconciled['code'] }}">
                        <button class="accordion-button px-2 py-0 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accordion-matchSection-relVouchers-{{ $selectedReconciled['code'] }}" aria-expanded="true">
                          <div class="badge badge-pill bg-azure d-inline-flex align-items-center mr-2 ">
                            <i class="ti ti-files icon me-2"></i>
                              <span>Related Acknowledgement Receipts:</span>
                          </div>
                        </button>
                      </h2>
                      <div id="accordion-matchSection-relVouchers-{{ $selectedReconciled['code'] }}" class="accordion-collapse collapse">
                        <div class="accordion-body py-0 px-3">
                          {{-- Related Something Start --}}
                            @foreach ($selectedReconciled['acknowledgement_receipts'] as $receipt)
                              <div class="card bg-azure-lt mt-2">
                                <div class="card-body ">
                                  <div class="row">
                                    <div class="col">
                                      <span href="#" class="text-body d-block fw-500 fs-3">
                                        <!-- Code and amount -->
                                        <a href="#" id="recon-doc-id">
                                          {{ $receipt['code'] }}
                                        </a> 
                                        - ₱{{ format2Dec($receipt['amount']) }}
                                      </span>
                                      <!-- Transaction Detatils Start -->
                                      @foreach ($receipt['details'] as $key => $value)
                                        @if ($key === 'url')
                                          @continue
                                        @endif
                                        <div class="text-muted">{{ ucfirst($key) }}: {{ $value }}</div>
                                      @endforeach
                                    </div>
                                  </div>
                                </div>
                              </div>
                            @endforeach
                          {{-- Related Something End --}}
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              @endif

              @if ($selectedReconciled['vouchers'])
              <div class="row mb-1 pe-0">
                <div class="accordion p-0">
                  <div class="accordion-item border-0">
                    <h2 class="accordion-header" id="heading-reconSection-relVouchers-{{ $selectedReconciled['code'] }}">
                      <button class="accordion-button ps-2 p-0" type="button" data-bs-toggle="collapse" data-bs-target="#accordion-reconSection-relVouchers-{{ $selectedReconciled['code'] }}" aria-expanded="true">
                          <div class="badge badge-pill bg-azure d-inline-flex align-items-center">
                            <i class="ti ti-files icon me-2"></i>
                              <span>Related Vouchers:</span>
                          </div>
                      </button>
                    </h2>
                    <div id="accordion-reconSection-relVouchers-{{ $selectedReconciled['code'] }}" class="accordion-collapse collapse show">
                      <div class="accordion-body ps-3 pe-2 pt-0">
                        @foreach ($selectedReconciled['vouchers'] as $voucher)
                          <div class="card bg-azure-lt mt-2">
                            <div class="card-body">
                              <div class="row">
                                <div class="col">
                                  <span href="#" class="text-body d-block fw-500 fs-3">
                                    {{-- Code and amount --}}
                                    <a href="#" id="recon-doc-id">
                                      {{-- {{ $transaction->code }} --}}
                                      {{ $voucher['code'] }}
                                    </a> 
                                    - ₱{{ format2Dec($voucher['amount']) }}
                                  </span>
                                  {{-- Transaction Detatils Start --}}
                                  @foreach ($voucher['details'] as $key => $value)
                                    @if ($key === 'url')
                                      @continue
                                    @endif
                                    <div class="text-muted">{{ ucfirst($key) }}: {{ $value }}</div>
                                  @endforeach
                                </div>
                              </div>
                            </div>
                          </div>
                        @endforeach
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              @endif

              @if ($selectedReconciled['bank_transactions'])
              <div class="row pe-0">
                <div class="accordion p-0">
                  <div class="accordion-item border-0">
                    <h2 class="accordion-header" id="heading-reconSection-reconBank-{{ $selectedReconciled['code'] }}">
                      <button class="accordion-button ps-2 p-0" type="button" data-bs-toggle="collapse" data-bs-target="#accordion-reconSection-reconBank-{{ $selectedReconciled['code'] }}" aria-expanded="true">
                        <div class="badge badge-pill bg-green d-inline-flex align-items-center mr-2">
                          <i class="ti ti-circle-check icon me-2"></i>
                            <span>Reconciled Bank Transactions:</span>
                        </div>
                      </button>
                    </h2>
                    <div id="accordion-reconSection-reconBank-{{ $selectedReconciled['code'] }}" class="accordion-collapse collapse show">
                      <div class="accordion-body ps-3 pe-2 pt-0">
                        {{-- Breakdown of Bank Transactions Start --}}
                          @foreach ($selectedReconciled['bank_transactions'] as $bankTransaction)
                          <div class="card bg-green-lt mt-2">
                            <div class="card-body ">
                              <div class="row">
                                <div class="col">
                                    <div class="text-body fw-500 d-block">{{ $bankTransaction['bank_account']['bank_filter'] ?? '-' }}</div>
                                  <div class="d-flex">
                                    <div class="text-body d-block fw-500 fs-3">
                                      @php
                                        $label = 'Deposit';
                                        $bank_balance = 0;
                                        if ($bankTransaction['deposit'] > 0 ){
                                          $label = 'Deposit';
                                          $bank_balance = $bankTransaction['deposit'];
                                        }
                                        else if ($bankTransaction['withdrawal'] > 0){
                                          $label = 'Withdrawal';
                                          $bank_balance = $bankTransaction['withdrawal'];
                                        }
                                      @endphp
                                      <span class="text-green">{{ $label }} Amount</span> 
                                      - ₱ {{ format2Dec($bank_balance) }}
                                    </div>
                                    <div class="ms-auto text-muted">{{ date('M d, Y', strtotime($bankTransaction['date'])) }}</div>
                                  </div>
                                  <div class="text-green mt-n1">
                                    Amount Allocated: {{ format2Dec($bankTransaction['pivot']['allocated_amount']) }}
                                  </div>
                                  <div class="text-muted">Reference ID: 
                                    <span class="badge badge-pill bg-dark-lt fw-normal fs-5">
                                      {{ $bankTransaction['reference'] }}
                                    </span> 
                                  </div>
                                  <div class="text-muted">
                                    Description: 
                                    {{ $bankTransaction['desc'] }}
                                  </div>
                                  <div class="text-muted">
                                    Remarks: 
                                    {{ $bankTransaction['remarks'] }}
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          @endforeach
                        {{-- Breakdown of Bank Transactions End --}}
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              @endif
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
            <div class="badge badge-pill bg-green d-inline-flex align-items-center mt-3 mr-2 mb-2">
              <i class="ti ti-circle-check icon me-2"></i>
              <span>Reconciled</span>
            </div>
          @endif
          @if ($bank_transaction?->recon_status == 'unreconciled')
            <div class="badge badge-pill bg-yellow d-inline-flex align-items-center mr-2 mt-3 mb-2">
              <i class="ti ti-alert-circle icon me-2"></i>
              <span>Unreconciled</span>
            </div>
          @endif
          <div class="ms-auto fs-3 mt-3">
            Allocated Amount: 
            <span class="{{ $bank_transaction?->recon_status == 'reconciled' ? 'text-green' : 'text-yellow' }} fw-bold">
              ₱ {{ format2Dec($reconcileds->sum('allocated_amount')) }}
            </span>
          </div>
        </div>
        @forelse ($reconcileds as $reconciled)
          <div class="list-group-item mb-3">
            <div class="row">
              <div class="col">
                <span class="d-block fw-500 fs-3">
                  <a href="{{ $reconciled['details']['url'] }}" target="_blank" class="text-teal">
                    {{ $reconciled['code'] }}
                  </a> 
                  - ₱{{ format2Dec($reconciled['amount']) }}
                </span>
                @foreach ($reconciled['details'] as $key => $value)
                  @if ($key === 'url')
                    @continue
                  @endif
                  <div class="wrap-requestor text-muted">{{ ucfirst($key) }}: {{ $value }}</div>
                @endforeach


                <div section="recon-stats" class="d-flex pt-2">
                  <div class="ms-auto text-body text-end">
                    <div>Amount Allocated: <span class="text-green fw-bold">₱ {{ format2Dec($reconciled['allocated_amount']) }}</span></div>
                    <div class="text-end">Outstanding Amount: <span class="text-yellow fw-bold">₱ {{ format2Dec($reconciled['outstanding_balance']) }}</span></div>
                  </div>
                </div>
              </div>
            </div>
            @if (!empty($reconciled['acknowledgement_receipts']))
              <div class="row mt-1 mb-2">
                <div class="accordion p-0">
                  <div class="accordion-item border-0">
                    <h2 class="accordion-header" id="heading-matchSection-relVouchers-{{ $reconciled['code'] }}">
                      <button class="accordion-button px-2 py-0 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accordion-matchSection-relVouchers-{{ $reconciled['code'] }}" aria-expanded="true">
                        <div class="badge badge-pill bg-azure d-inline-flex align-items-center mr-2 ">
                          <i class="ti ti-files icon me-2"></i>
                            <span>Related Acknowledgement Receipts:</span>
                        </div>
                      </button>
                    </h2>
                    <div id="accordion-matchSection-relVouchers-{{ $reconciled['code'] }}" class="accordion-collapse collapse">
                      <div class="accordion-body py-0 px-3">
                        {{-- Related Something Start --}}
                          @foreach ($reconciled['acknowledgement_receipts'] as $receipt)
                            <div class="card bg-azure-lt mt-2">
                              <div class="card-body ">
                                <div class="row">
                                  <div class="col">
                                    <span href="#" class="text-body d-block fw-500 fs-3">
                                      <!-- Code and amount -->
                                      <a href="#" id="recon-doc-id">
                                        {{ $receipt['code'] }}
                                      </a> 
                                      - ₱{{ format2Dec($receipt['amount']) }}
                                    </span>
                                    <!-- Transaction Detatils Start -->
                                    @foreach ($receipt['details'] as $key => $value)
                                      @if ($key === 'url')
                                        @continue
                                      @endif
                                      <div class="text-muted">{{ ucfirst($key) }}: {{ $value }}</div>
                                    @endforeach
                                  </div>
                                </div>
                              </div>
                            </div>
                          @endforeach
                        {{-- Related Something End --}}
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            @endif
            @if ($reconciled['vouchers'])
            <div class="row mb-1">
              <div class="accordion p-0">
                <div class="accordion-item border-0">
                  <h2 class="accordion-header" id="heading-reconOutput-relVouchers-{{ $reconciled['code'] }}">
                    <button class="accordion-button px-2 p-0 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accordion-reconOutput-relVouchers-{{ $reconciled['code'] }}" aria-expanded="true">
                        <div class="badge badge-pill bg-azure d-inline-flex align-items-center ">
                          <i class="ti ti-files icon me-2"></i>
                            <span>Related Vouchers:</span>
                        </div>
                    </button>
                  </h2>
                  <div id="accordion-reconOutput-relVouchers-{{ $reconciled['code'] }}" class="accordion-collapse collapse">
                    <div class="accordion-body pt-0 px-3">
                    {{-- Related Vouchers Start --}}
                    @foreach ($reconciled['vouchers'] as $voucher)
                      <div class="card bg-azure-lt mt-2">
                        <div class="card-body ">
                          <div class="row">
                            <div class="col">
                              <span href="#" class="text-body d-block fw-500 fs-3">
                                {{-- Code and amount --}}
                                <a href="#" id="recon-doc-id">
                                  {{-- {{ $transaction->code }} --}}
                                  {{ $voucher['code'] }}
                                </a> 
                                - ₱{{ format2Dec($voucher['amount']) }}
                              </span>
                              {{-- Transaction Detatils Start --}}
                              @foreach ($voucher['details'] as $key => $value)
                                @if ($key === 'url')
                                  @continue
                                @endif
                                <div class="text-muted">{{ ucfirst($key) }}: {{ $value }}</div>
                              @endforeach
                            </div>
                          </div>
                        </div>
                      </div>
                    @endforeach
                    {{-- Related Vouchers End --}}
                    </div>
                  </div>
                </div>
              </div>
            </div>
            @endif

            @if ($reconciled['bank_transactions'])
            <div class="row">
              <div class="accordion p-0">
                <div class="accordion-item border-0">
                  <h2 class="accordion-header" id="heading-reconOutput-reconBank-{{ $reconciled['code'] }}">
                    <button class="accordion-button px-2 p-0 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accordion-reconOutput-reconBank-{{ $reconciled['code'] }}" aria-expanded="true">
                      <div class="badge badge-pill bg-green d-inline-flex align-items-center">
                        <i class="ti ti-circle-check icon me-2"></i>
                          <span>Reconciled Bank Transactions:</span>
                      </div>
                    </button>
                  </h2>
                  <div id="accordion-reconOutput-reconBank-{{ $reconciled['code'] }}" class="accordion-collapse collapse">
                    <div class="accordion-body pt-0 px-3">
                      {{-- Breakdown of Bank Transactions Start --}}
                      @foreach ($reconciled['bank_transactions'] as $bankTransaction)
                        <div class="card bg-green-lt mt-2">
                          <div class="card-body ">
                            <div class="row">
                              <div class="col">
                                  <div class="text-body fw-500 d-block">{{ $bankTransaction['bank_account']['bank_filter'] ?? '-' }}</div>
                                <div class="d-flex">
                                  <div class="text-body d-block fw-500 fs-3">
                                    @php
                                      $label = 'Deposit';
                                      $bank_balance = 0;
                                      if ($bankTransaction['deposit'] > 0 ){
                                        $label = 'Deposit';
                                        $bank_balance = $bankTransaction['deposit'];
                                      }
                                      else if ($bankTransaction['withdrawal'] > 0){
                                        $label = 'Withdrawal';
                                        $bank_balance = $bankTransaction['withdrawal'];
                                      }
                                    @endphp
                                    <span class="text-green">{{ $label }} Amount</span> 
                                    - ₱ {{ format2Dec($bank_balance) }}
                                  </div>
                                  <div class="ms-auto text-muted">{{ date('M d, Y', strtotime($bankTransaction['date'])) }}</div>
                                </div>
                                <div class="text-green mt-n1">
                                  Amount Allocated: {{ format2Dec($bankTransaction['pivot']['allocated_amount']) }}
                                </div>
                                <div class="text-muted">Reference ID: 
                                  <span class="badge badge-pill bg-dark-lt fw-normal fs-5">
                                    {{ $bankTransaction['reference'] }}
                                  </span> 
                                </div>
                                <div class="text-muted">
                                  Description: 
                                  {{ $bankTransaction['desc'] }}
                                </div>
                                <div class="text-muted">
                                  Remarks: 
                                  {{ $bankTransaction['remarks'] }}
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      @endforeach
                    </div>
                  </div>
                </div>
              </div>
            </div>
            @endif
          </div>
        @empty
          <div class="mb-3">
            <div id="no-entry-marker" class="list-group-item bg-teal-lt">
              <div class="row text-center text-muted">
                <div class="fw-bold">No entries reconciled yet. </div>
                <div>Click the <u>Edit</u> button to reconcile this transaction.</div>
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
      {{-- POSSIBLE EXACT SECTION START --}}
      <div id="possible-exact-section" class="border-bottom border-primary border-1">
        <div class="accordion bg-primary-lt">
          <div class="accordion-item rounded-0">
            <h2 class="accordion-header" id="heading-matchParent">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accordion-matchParent" aria-expanded="true">
                <h4 class="text-black fw-500 mb-0">Possible Exact Matches</h4>
                <div class="col-auto align-self-center ms-2">
                  <span class="form-help" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="Select the exact match if available." data-bs-html="true" data-bs-trigger="hover focus">?</span>
                </div>
              </button>
            </h2>
            <div id="accordion-matchParent" class="accordion-collapse collapse show" data-bs-parent="#accordion-matchParent">
              <div class="accordion-body pt-0">
                <div class="search-categories mb-3">
                  <form id="search-model" >
                    <span class="input-icon">
                      <input id="indexSearch" type="text" class="form-control form-control" placeholder="Search" name="search" value="{{ request()->search ?? '' }}"
                      wire:model.live="searchMatchTransactions">
                      <span class="input-icon-addon me-3">
                        <i class="ti ti-search icon"></i>
                      </span>
                    </span>
                  </form>
                </div>
                <div class="d-flex justify-content-center align-items-center">
                  <div wire:loading wire:target="searchMatchTransactions">
                    <div class="spinner-border text-primary" role="status">
                      <span class="visually-hidden">Loading...</span>
                    </div>
                  </div>
                </div>

                <div wire:loading.remove wire:target="searchMatchTransactions">

                @forelse ($matchTransactions as $transaction)
                  <div class="list-group-item exact-match border-top">
                    <div class="row">
                      <div id="recon-check-marker"></div>
                      <div class="col">
                        <span href="#" class="text-body d-block fw-500 fs-3">
                          {{-- Code and amount --}}
                          <a href="{{ $transaction['details']['url'] }}" target="_blank" id="recon-doc-id">
                            {{-- {{ $transaction->code }} --}}
                            {{ $transaction['code'] }}
                          </a> 
                          - ₱{{ format2Dec($transaction['amount']) }}
                        </span>
                        @foreach ($transaction['details'] as $key => $value)
                          @if ($key === 'url')
                            @continue
                          @endif
                          <div class="text-muted">{{ ucfirst($key) }}: {{ $value }}</div>
                        @endforeach
                      </div>
                      <div class="col-auto align-self-center">
                        <button class="btn btn-sm-new-variation btn-match btn-primary" type="button"
                        wire:click.prevent="selectReconcile('{{ $transaction['code'] }}')"
                        {{ $amount == 0 ? 'disabled' : '' }}>
                          Match
                        </button>
                      </div>
                    </div>
                    
                    @if (!empty($transaction['acknowledgement_receipts']))
                      <div class="row mt-1 mb-0">
                        <div class="accordion p-0">
                          <div class="accordion-item border-0">
                            <h2 class="accordion-header" id="heading-matchSection-relVouchers-{{ $transaction['code'] }}">
                              <button class="accordion-button px-2 py-0 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accordion-matchSection-relVouchers-{{ $transaction['code'] }}" aria-expanded="true">
                                <div class="badge badge-pill bg-azure d-inline-flex align-items-center mr-2 ">
                                  <i class="ti ti-files icon me-2"></i>
                                    <span>Related Acknowledgement Receipts:</span>
                                </div>
                              </button>
                            </h2>
                            <div id="accordion-matchSection-relVouchers-{{ $transaction['code'] }}" class="accordion-collapse collapse">
                              <div class="accordion-body py-0 px-3">
                                {{-- Related Something Start --}}
                                  @foreach ($transaction['acknowledgement_receipts'] as $receipt)
                                    <div class="card bg-azure-lt mt-2">
                                      <div class="card-body ">
                                        <div class="row">
                                          <div class="col">
                                            <span href="#" class="text-body d-block fw-500 fs-3">
                                              <!-- Code and amount -->
                                              <a href="#" id="recon-doc-id">
                                                {{ $receipt['code'] }}
                                              </a> 
                                              - ₱{{ format2Dec($receipt['amount']) }}
                                            </span>
                                            <!-- Transaction Detatils Start -->
                                            @foreach ($receipt['details'] as $key => $value)
                                              @if ($key === 'url')
                                                @continue
                                              @endif
                                              <div class="text-muted">{{ ucfirst($key) }}: {{ $value }}</div>
                                            @endforeach
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                  @endforeach
                                {{-- Related Something End --}}
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    @endif


                    @if ($transaction['vouchers'])
                      <div class="row mt-1 mb-0">
                        <div class="accordion p-0">
                          <div class="accordion-item border-0">
                            <h2 class="accordion-header" id="heading-matchSection-relVouchers-{{ $transaction['code'] }}">
                              <button class="accordion-button px-2 py-0 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accordion-matchSection-relVouchers-{{ $transaction['code'] }}" aria-expanded="true">
                                  <div class="badge badge-pill bg-azure d-inline-flex align-items-center mr-2 ">
                                    <i class="ti ti-files icon me-2"></i>
                                      <span>Related Vouchers:</span>
                                  </div>
                              </button>
                            </h2>
                            <div id="accordion-matchSection-relVouchers-{{ $transaction['code'] }}" class="accordion-collapse collapse">
                              <div class="accordion-body py-0 px-3">
                                 {{-- Related Vouchers Start --}}
                                  @foreach ($transaction['vouchers'] as $voucher)
                                    <div class="card bg-azure-lt mt-2">
                                      <div class="card-body ">
                                        <div class="row">
                                          <div class="col">
                                            <span href="#" class="text-body d-block fw-500 fs-3">
                                              {{-- Code and amount --}}
                                              <a href="#" id="recon-doc-id">
                                                {{-- {{ $transaction->code }} --}}
                                                {{ $voucher['code'] }}
                                              </a> 
                                              - ₱{{ format2Dec($voucher['amount']) }}
                                            </span>
                                            {{-- Transaction Detatils Start --}}
                                            @foreach ($voucher['details'] as $key => $value)
                                              @if ($key === 'url')
                                                @continue
                                              @endif
                                              <div class="text-muted">{{ ucfirst($key) }}: {{ $value }}</div>
                                            @endforeach
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                  @endforeach
                                  {{-- Related Vouchers End --}}
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    @endif
                  </div>
                @empty
                  <div id="no-entry-marker" class="list-group-item bg-teal-lt">
                    <div class="row text-center text-muted">
                      <div class="fw-bold">No entries found </div>
                    </div>
                  </div>
                @endforelse
                {{-- Pagination Links --}}
                <div class="mt-3">
                  {!! $matchTransactions->links(data: ['scrollTo' => false]) !!} 
                  {{-- {{ $matchTransactions->links() }} --}}
                </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      {{-- POSSIBLE EXACT SECTION END --}}

      {{-- MATCH MULTIPLE SECTION START --}}
      <div id="match-multiple-section">
        <div class="accordion">
          <div class="accordion-item rounded-0">
            <h2 class="accordion-header" id="heading-multipleParent">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accordion-multipleParent" aria-expanded="true">
                <h4 class="text-black fw-500 mb-0">Match Multiple Transactions</h4>
                <div class="col-auto align-self-center ms-2">
                  <span class="form-help" data-bs-toggle="popover" data-bs-placement="top"
                  data-bs-content="Multiple transactions can be selected to match the transaction amount."
                  data-bs-html="true" data-bs-trigger="hover focus">?</span>
                </div>
              </button>
            </h2>
            <div id="accordion-multipleParent" class="accordion-collapse collapse show">
              <div class="accordion-body pt-0">
                <div class="search-categories mb-3">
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
                <div class="d-flex justify-content-center align-items-center">
                  <div wire:loading wire:target="searchTransactions">
                    <div class="spinner-border text-primary" role="status">
                      <span class="visually-hidden">Loading...</span>
                    </div>
                  </div>
                </div>
                <div wire:loading.remove wire:target="searchTransactions">
                @forelse ($transactions as $transaction)
                  <div class="list-group-item multiple-match border-top">
                    <div class="row">
                      <div id="recon-check-marker"></div>
                      <div class="col">
                        <span href="#" class="text-body d-block fw-500 fs-3">
                          {{-- Code and amount --}}
                          <a href="{{ $transaction['details']['url'] }}" target="_blank" id="recon-doc-id">
                            {{-- {{ $transaction->code }} --}}
                            {{ $transaction['code'] }}
                          </a> 
                          - ₱{{ format2Dec($transaction['amount']) }}
                        </span>
                        {{-- Transaction Detatils Start --}}
                        @foreach ($transaction['details'] as $key => $value)
                          @if ($key === 'url')
                            @continue
                          @endif
                          <div class="wrap-requestor text-muted">{{ ucfirst($key) }}: {{ $value }}</div>
                        @endforeach
                      </div>
                      <div class="col-auto align-self-center">
                        <button class="btn btn-sm-new-variation btn-outline-primary btn-select" type="button"
                        wire:click.prevent="selectReconcile('{{ $transaction['code'] }}')"
                        {{ $amount == 0 ? 'disabled' : '' }}>
                          Select
                        </button>
                      </div>

                      @if (!empty($transaction['acknowledgement_receipts']))
                        <div class="row mt-1 mb-0">
                          <div class="accordion p-0">
                            <div class="accordion-item border-0">
                              <h2 class="accordion-header" id="heading-matchSection-relVouchers-{{ $transaction['code'] }}">
                                <button class="accordion-button px-2 py-0 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accordion-matchSection-relVouchers-{{ $transaction['code'] }}" aria-expanded="true">
                                  <div class="badge badge-pill bg-azure d-inline-flex align-items-center mr-2 ">
                                    <i class="ti ti-files icon me-2"></i>
                                      <span>Related Acknowledgement Receipts:</span>
                                  </div>
                                </button>
                              </h2>
                              <div id="accordion-matchSection-relVouchers-{{ $transaction['code'] }}" class="accordion-collapse collapse">
                                <div class="accordion-body py-0 px-3">
                                  {{-- Related Something Start --}}
                                    @foreach ($transaction['acknowledgement_receipts'] as $receipt)
                                      <div class="card bg-azure-lt mt-2">
                                        <div class="card-body ">
                                          <div class="row">
                                            <div class="col">
                                              <span href="#" class="text-body d-block fw-500 fs-3">
                                                <!-- Code and amount -->
                                                <a href="#" id="recon-doc-id">
                                                  {{ $receipt['code'] }}
                                                </a> 
                                                - ₱{{ format2Dec($receipt['amount']) }}
                                              </span>
                                              <!-- Transaction Detatils Start -->
                                              @foreach ($receipt['details'] as $key => $value)
                                                @if ($key === 'url')
                                                  @continue
                                                @endif
                                                <div class="text-muted">{{ ucfirst($key) }}: {{ $value }}</div>
                                              @endforeach
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    @endforeach
                                  {{-- Related Something End --}}
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      @endif

                      @if ($transaction['vouchers'])
                      <div class="row mt-1 mb-0 pe-0">
                        <div class="accordion p-0">
                          <div class="accordion-item border-0">
                            <h2 class="accordion-header pe-0" id="heading-multipleSection-relVouchers-{{ $transaction['code'] }}">
                              <button class="accordion-button ps-2 p-0 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accordion-multipleSection-relVouchers-{{ $transaction['code'] }}" aria-expanded="true">
                                <div class="badge badge-pill bg-azure d-inline-flex align-items-center">
                                  <i class="ti ti-files icon me-2"></i>
                                    <span>Related Vouchers:</span>
                                </div>
                              </button>
                            </h2>
                            <div id="accordion-multipleSection-relVouchers-{{ $transaction['code'] }}" class="accordion-collapse collapse">
                              <div class="accordion-body ps-3 pe-2 py-0">
                                {{-- Related Vouchers Start --}}
                                @foreach ($transaction['vouchers'] as $voucher)
                                  <div class="card bg-azure-lt mt-2">
                                    <div class="card-body ">
                                      <div class="row">
                                        <div class="col">
                                          <span href="#" class="text-body d-block fw-500 fs-3">
                                            {{-- Code and amount --}}
                                            <a href="#" id="recon-doc-id">
                                              {{-- {{ $transaction->code }} --}}
                                              {{ $voucher['code'] }}
                                            </a> 
                                            - ₱{{ format2Dec($voucher['amount']) }}
                                          </span>
                                          {{-- Transaction Detatils Start --}}
                                          @foreach ($voucher['details'] as $key => $value)
                                            @if ($key === 'url')
                                              @continue
                                            @endif
                                            <div class="text-muted">{{ ucfirst($key) }}: {{ $value }}</div>
                                          @endforeach
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                @endforeach
                                {{-- Related Vouchers End --}}
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      @endif
                      
                    </div>
                  </div>
                @empty
                  <div id="no-entry-marker" class="list-group-item bg-teal-lt">
                    <div class="row text-center text-muted">
                      <div class="fw-bold">No entries found </div>
                    </div>
                  </div>
                @endforelse
                {{-- Pagination Links --}}
                <div class="mt-3">
                  {!! $transactions->links(data: ['scrollTo' => false]) !!} 
                  {{-- {{ $transactions->links() }} --}}
                </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      {{-- MATCH MULTIPLE SECTION END --}}

      {{-- PARTIAL RECON START --}}
      <div id="partial-recon-section" class="border-top border-warning p-3">
        <div class="d-flex align-items-center mb-3">
          <h4 class="fw-500 mb-0">Partial Reconciled Transactions</h4>
          <div class="col-auto ms-2">
            <span class="form-help" data-bs-toggle="popover" data-bs-placement="top"
            data-bs-content="Partially reconciled transactions list."
            data-bs-html="true" data-bs-trigger="hover focus">?</span>
          </div>
          <div class="ms-auto">
            <div class="search-categories">
              <form id="search-model" >
                <span class="input-icon">
                  {{-- <input id="indexSearch" type="text" class="form-control form-control" placeholder="Search" name="search" value="{{ request()->search ?? '' }}"> --}}
                  <input id="indexSearch" type="text" class="form-control form-control" placeholder="Search" name="search" value="{{ request()->search ?? '' }}"
                    wire:model.live="searchPartialTransactions">
                  <span class="input-icon-addon me-3">
                    <i class="ti ti-search icon"></i>
                  </span>
                </span>
              </form>
            </div>
          </div>
        </div>

        <div class="d-flex justify-content-center align-items-center">
          <div wire:loading wire:target="searchPartialTransactions">
            <div class="spinner-border text-primary" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
          </div>
        </div>

        <div wire:loading.remove wire:target="searchPartialTransactions">
        @forelse ($partialReconTransactions as $partialReconTransaction)
          <div class="list-group-item bg-yellow-lt multiple-match border-top">
            <div class="row">
              <div id="recon-check-marker"></div>
              <div class="col">
                <span href="#" class="text-body d-block fw-500 fs-3">
                  {{-- Code and amount --}}
                  <a href="{{ $partialReconTransaction['details']['url'] }}" target="_blank" id="recon-doc-id">
                    {{-- {{ $transaction->code }} --}}
                    {{ $partialReconTransaction['code'] }}
                  </a> 
                  - ₱{{ format2Dec($partialReconTransaction['amount']) }}
                </span>
                {{-- Transaction Detatils Start --}}
                @foreach ($partialReconTransaction['details'] as $key => $value)
                  @if ($key === 'url')
                    @continue
                  @endif
                  <div class="wrap-requestor text-muted">{{ ucfirst($key) }}: {{ $value }}</div>
                @endforeach
              </div>

              <div class="col-auto align-self-center">
                <button class="btn btn-sm-new-variation btn-outline-primary btn-select" type="button"
                wire:click.prevent="selectReconcile('{{ $partialReconTransaction['code'] }}')"
                {{ $amount == 0 ? 'disabled' : '' }}>
                  Select
                </button>
              </div>

              <div section="recon-stats" class="d-flex">
                <div class="ms-auto text-body text-end">
                  @php
                    $totalAllocatedAmount = collect($partialReconTransaction['bank_transactions'])
                      ->sum(function ($partialReconTransaction) {
                          return $partialReconTransaction['pivot']['allocated_amount'];
                      });
                    $totalOutstandingAmount = floatval($partialReconTransaction['amount']) - $totalAllocatedAmount;
                  @endphp 
                  <div>Amount Allocated: 
                    <span class="text-green fw-bold">₱ {{ format2Dec($totalAllocatedAmount) }}</span>
                  </div>
                  <div class="text-end">Outstanding Amount: 
                    <span class="text-yellow fw-bold">₱ {{ format2Dec($totalOutstandingAmount) }}</span>
                  </div>
                </div>
              </div>
            </div>

            @if (!empty($partialReconTransaction['acknowledgement_receipts']))
              <div class="row mt-1 mb-0">
                <div class="accordion p-0">
                  <div class="accordion-item border-0">
                    <h2 class="accordion-header" id="heading-matchSection-relVouchers-{{ $partialReconTransaction['code'] }}">
                      <button class="accordion-button px-2 py-0 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accordion-matchSection-relVouchers-{{ $partialReconTransaction['code'] }}" aria-expanded="true">
                        <div class="badge badge-pill bg-azure d-inline-flex align-items-center mr-2 ">
                          <i class="ti ti-files icon me-2"></i>
                            <span>Related Acknowledgement Receipts:</span>
                        </div>
                      </button>
                    </h2>
                    <div id="accordion-matchSection-relVouchers-{{ $partialReconTransaction['code'] }}" class="accordion-collapse collapse">
                      <div class="accordion-body py-0 px-3">
                        {{-- Related Something Start --}}
                          @foreach ($partialReconTransaction['acknowledgement_receipts'] as $receipt)
                            <div class="card bg-azure-lt mt-2">
                              <div class="card-body ">
                                <div class="row">
                                  <div class="col">
                                    <span href="#" class="text-body d-block fw-500 fs-3">
                                      <!-- Code and amount -->
                                      <a href="#" id="recon-doc-id">
                                        {{ $receipt['code'] }}
                                      </a> 
                                      - ₱{{ format2Dec($receipt['amount']) }}
                                    </span>
                                    <!-- Transaction Detatils Start -->
                                    @foreach ($receipt['details'] as $key => $value)
                                      @if ($key === 'url')
                                        @continue
                                      @endif
                                      <div class="text-muted">{{ ucfirst($key) }}: {{ $value }}</div>
                                    @endforeach
                                  </div>
                                </div>
                              </div>
                            </div>
                          @endforeach
                        {{-- Related Something End --}}
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            @endif

            @if ($partialReconTransaction['vouchers'])
            <div class="row mb-1">
              <div class="accordion p-0">
                <div class="accordion-item border-0">
                  <h2 class="accordion-header" id="heading-parReconSection-relVouchers-{{ $partialReconTransaction['code'] }}">
                    <button class="accordion-button ps-2 pe-2 p-0 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accordion-parReconSection-relVouchers-{{ $partialReconTransaction['code'] }}" aria-expanded="true">
                      <div class="badge badge-pill bg-azure d-inline-flex align-items-center">
                        <i class="ti ti-files icon me-2"></i>
                          <span>Related Vouchers:</span>
                      </div>
                    </button>
                  </h2>
                  <div id="accordion-parReconSection-relVouchers-{{ $partialReconTransaction['code'] }}" class="accordion-collapse collapse">
                    <div class="accordion-body pt-0 px-3">
                      {{-- Related Vouchers Start --}}
                      @foreach ($partialReconTransaction['vouchers'] as $voucher)
                        <div class="card bg-azure-lt mt-2">
                          <div class="card-body ">
                            <div class="row">
                              <div class="col">
                                <span href="#" class="text-body d-block fw-500 fs-3">
                                  {{-- Code and amount --}}
                                  <a href="#" id="recon-doc-id">
                                    {{-- {{ $transaction->code }} --}}
                                    {{ $voucher['code'] }}
                                  </a> 
                                  - ₱{{ format2Dec($voucher['amount']) }}
                                </span>
                                {{-- Transaction Detatils Start --}}
                                @foreach ($voucher['details'] as $key => $value)
                                  @if ($key === 'url')
                                    @continue
                                  @endif
                                  <div class="text-muted">{{ ucfirst($key) }}: {{ $value }}</div>
                                @endforeach
                              </div>
                            </div>
                          </div>
                        </div>
                      @endforeach
                      {{-- Related Vouchers End --}}
                    </div>
                  </div>
                </div>
              </div>
            </div>
            @endif
            <div class="row">
              <div class="accordion p-0">
                <div class="accordion-item border-0">
                  <h2 class="accordion-header" id="heading-parReconSection-reconBank-{{ $partialReconTransaction['code'] }}">
                    <button class="accordion-button px-2 p-0 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accordion-parReconSection-reconBank-{{ $partialReconTransaction['code'] }}" aria-expanded="true">
                      <div class="badge badge-pill bg-green d-inline-flex align-items-center mr-2">
                        <i class="ti ti-circle-check icon me-2"></i>
                          <span>Reconciled Bank Transactions:</span>
                      </div>
                    </button>
                  </h2>
                  <div id="accordion-parReconSection-reconBank-{{ $partialReconTransaction['code'] }}" class="accordion-collapse collapse">
                    <div class="accordion-body pt-0 px-3">
                      {{-- Breakdown of Bank Transactions Start --}}
                      @foreach ($partialReconTransaction['bank_transactions'] as $bankTransaction)
                        <div class="card bg-green-lt mt-2">
                          <div class="card-body ">
                            <div class="row">
                              <div class="col">
                                  <div class="text-body fw-500 d-block">{{ $bankTransaction['bank_account']['bank_filter'] ?? '-' }}</div>
                                <div class="d-flex">
                                  <div class="text-body d-block fw-500 fs-3">
                                    @php
                                      $label = 'Deposit';
                                      $bank_balance = 0;
                                      if ($bankTransaction['deposit'] > 0 ){
                                        $label = 'Deposit';
                                        $bank_balance = $bankTransaction['deposit'];
                                      }
                                      else if ($bankTransaction['withdrawal'] > 0){
                                        $label = 'Withdrawal';
                                        $bank_balance = $bankTransaction['withdrawal'];
                                      }
                                    @endphp
                                    <span class="text-green">{{ $label }} Amount</span> 
                                    - ₱ {{ format2Dec($bank_balance) }}
                                  </div>
                                  <div class="ms-auto text-muted">{{ date('M d, Y', strtotime($bankTransaction['date'])) }}</div>
                                </div>
                                <div class="text-green mt-n1">
                                  Amount Allocated: {{ format2Dec($bankTransaction['pivot']['allocated_amount']) }}
                                </div>
                                <div class="text-muted">Reference ID: 
                                  <span class="badge badge-pill bg-dark-lt fw-normal fs-5">
                                    {{ $bankTransaction['reference'] }}
                                  </span> 
                                </div>
                                <div class="text-muted">
                                  Description: 
                                  {{ $bankTransaction['desc'] }}
                                </div>
                                <div class="text-muted">
                                  Remarks: 
                                  {{ $bankTransaction['remarks'] }}
                                </div>
                                @if ($bankTransaction['id'] == $bank_transaction->id)
                                  <div class="text-danger">
                                    <b>Warning:</b> This reconciled Bank Transaction is about to be <b>detach</b> upon confirmation.
                                  </div>
                                @endif
                              </div>
                            </div>
                          </div>
                        </div>
                      @endforeach
                      {{-- Breakdown of Bank Transactions End --}}
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        @empty
          <div id="no-entry-marker" class="list-group-item bg-teal-lt">
            <div class="row text-center text-muted">
              <div class="fw-bold">No entries found </div>
            </div>
          </div>
        @endforelse
        {{-- Pagination Links --}}
        <div class="mt-3">
          {!! $partialReconTransactions->links(data: ['scrollTo' => false]) !!} 
          {{-- {{ $partialReconTransactions->links() }} --}}
        </div>

        </div>

        
      </div>
      {{-- PARTIAL RECOND END --}}
    </div>
  @endif

  @if ($state == 'edit')
    <div id="edit-recon-buttons" class="modal-footer fixed-footer border-top pt-2">
      <button type="button" class="btn btn-primary" 
        wire:click.prevent="confirmReconciliation(
          @js(route(userSide().'.bank-transactions.reconciled', ['cipher' => encrypt($bank_transaction?->code)])),
          {{ json_encode($selectedReconcileds) }}
        )"
      >
        Confirm Recon
      </button>
      <button type="button" class="btn btn-red btn-cancel-bankrecon"
      data-bs-toggle="modal" data-bs-target="#mdl-recon-cancel">
        Cancel
      </button>
      {{-- Use this class if the amount is 0.00 meaning entries completely matched the transaction amount being reconciled --}}
      {{-- <div class="ms-auto fs-3">
        Pending: <span class="text-green fw-bold">₱ 0.00</span>
      </div> --}}

      @php
        $colorClass = 'text-orange';
        if ($amount > 0) {
          $colorClass = 'text-orange';
        }
        else if ($amount == 0) {
          $colorClass = 'text-green';
        }
        else {
          $colorClass = 'text-pink';
        }
      @endphp
      <div class="ms-auto fs-3">
        <div>
          For Allocation Amount: 
        </div>
        {{-- <p> --}}
          <span class="{{ $colorClass }} fw-bold">
            ₱ {{ format2Dec($amount) }}
          </span>
        {{-- </p> --}}
      </div>
    </div>
  @endif
  {{-- UNRECON STATUS OR EDIT END --}}
  </div>
</div>

@push('modals-push')
{{-- Alert Confirm Modal: Modal for alerting users for Confirming the balances in Reconciliation --}}
  <div class="modal modal-blur fade" id="mdl-recon-confirm" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-primary"></div>
        <div class="modal-body text-center py-4">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-primary icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
          <h3>Confirm Reconciliation</h3>
          <div class="text-muted">
            <p>You are about to reconcile the selected transactions. Please confirm that the transactions are correct and ready for reconciliation.</p>
            <p><b>Note:</b> Once confirmed, these transactions will be marked as reconciled and no further changes can be made.</p>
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
                <form action="" class="confirm-form" method="POST" enctype="multipart/form-data">
                  @csrf
                  <input type="hidden" name="selectedReconcileds" id="selectedReconcileds">
                  <button class="btn btn-primary w-100" type="submit">
                    Confirm Reconciliation
                  </button>
                </form>
                {{-- <a id="btn-confirmed-cancelrecon" href="#" class="btn btn-danger w-100">
                  Cancel Reconciliation
                </a> --}}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
{{-- Alert Confirm Modal End --}}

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



{{-- Alert Unrecon Modal: Modal for alerting users for Unreconciliation process --}}
<div class="modal modal-blur fade" id="mdl-unrecon-confirm" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-warning"></div>
        <div class="modal-body text-center py-4">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-warning icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
          <h3>Confirm Unreconciliation</h3>
          <div class="text-muted">
            <p>You are about to unreconcile the the whole transactions. Please confirm that the transactions will unreconciled.</p>
            <p><b>Note:</b> Once confirmed, these transactions will be marked as unreconciled and no further changes can be made.</p>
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
                <form action="" class="confirm-form" method="POST" enctype="multipart/form-data">
                  @csrf
                  {{-- <input type="hidden" name="selectedReconcileds" id="selectedReconcileds"> --}}
                  <button class="btn btn-warning w-100" type="submit">
                    Confirm Unreconciliation
                  </button>
                </form>
                {{-- <a id="btn-confirmed-cancelrecon" href="#" class="btn btn-danger w-100">
                  Cancel Reconciliation
                </a> --}}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endpush
{{-- Alert Unrecon Modal End --}}

@push('scripts')

<script>
  // Listen for Livewire events and toggle the modals
  document.addEventListener('livewire:init', function () {
      // var confirmModal = new bootstrap.Modal(document.getElementById('mdl-recon-confirm'));
      Livewire.on('show-confirm-modal', function (index) {
        var confirmModal = $('#mdl-recon-confirm');
        $('#mdl-banktrans-info').modal('hide');
        confirmModal.modal('show');

        var codes = JSON.stringify(index.params.datas);
        // $.each(index.params.datas, function(index,value){
        //   codes.push(value);
        // });
        $('.confirm-form').attr('action', index.params.url);
        $('#selectedReconcileds').val(codes)
      });

      Livewire.on('show-unrecon-modal', function (index) {
        var confirmModal = $('#mdl-unrecon-confirm');
        $('#mdl-banktrans-info').modal('hide');
        confirmModal.modal('show');

        var codes = JSON.stringify(index.params.datas);

        $('.confirm-form').attr('action', index.params.url);
        $('#selectedReconcileds').val(codes)
      });
      
  });

  window.addEventListener('show-mismatch-modal', function (e) {
      // var mismatchModal = new bootstrap.Modal(document.getElementById('mdl-recon-mismatch'));
      var mismatchModal = $('#mdl-recon-mismatch');
      $('#mdl-banktrans-info').modal('hide');
      mismatchModal.modal('show');
  });

</script>

@endpush
