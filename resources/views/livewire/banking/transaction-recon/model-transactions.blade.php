<div wire:key="{{ $this->getId() }}-{{ $mode }}" class="position-relative">
  <div wire:loading.flex
    class="position-absolute top-0 start-0 w-100 h-100 align-items-center justify-content-center bg-white bg-opacity-75"
    style="z-index: 10; min-height: 160px;">
    <div class="spinner-border text-primary" role="status" aria-label="Loading"></div>
  </div>

  <div class="d-flex justify-content-between align-items-center mb-2">
    <input type="search" class="form-control" placeholder="Search" wire:model.live="search">
    <span class="ms-2 text-muted">{{ $transactions->total() }}</span>
  </div>

  @forelse ($transactions as $transaction)
    <div class="list-group-item border-top">
      <div class="row align-items-center">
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
            @continue($key === 'url')
            <div class="text-muted">{{ ucfirst($key) }}: {{ $value }}</div>
          @endforeach
        </div>
        <div class="col-auto">
          <button class="btn btn-sm-new-variation {{ $mode === 'exact' ? 'btn-primary' : 'btn-outline-primary' }}"
            type="button"
            wire:click="select('{{ $transaction['code'] }}')"
            @disabled($allocationAmount <= 0)>
            {{ $mode === 'exact' ? 'Match' : 'Select' }}
          </button>
        </div>
        @if ($transaction['bank_transactions']->isNotEmpty())
          <div section="recon-stats" class="d-flex">
            <div class="ms-auto text-body text-end">
              @php
                $totalAllocatedAmount = collect($transaction['bank_transactions'])
                  ->sum(function ($transaction) {
                      return $transaction['pivot']['allocated_amount'];
                  });
                $totalOutstandingAmount = floatval($transaction['amount']) - $totalAllocatedAmount;
              @endphp 
              <div>Amount Allocated: 
                <span class="text-green fw-bold">₱ {{ format2Dec($totalAllocatedAmount) }}</span>
              </div>
              <div class="text-end">Outstanding Amount: 
                <span class="text-yellow fw-bold">₱ {{ format2Dec($totalOutstandingAmount) }}</span>
              </div>
            </div>
          </div>
        @endif

      </div>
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
      @if ($transaction['bank_transactions']->isNotEmpty())
        <div class="row mt-1 mb-0">
          <div class="accordion p-0">
            <div class="accordion-item border-0">
              <h2 class="accordion-header" id="heading-parReconSection-reconBank-{{ $transaction['code'] }}">
                <button class="accordion-button px-2 p-0 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accordion-parReconSection-reconBank-{{ $transaction['code'] }}" aria-expanded="true">
                  <div class="badge badge-pill bg-green d-inline-flex align-items-center mr-2">
                    <i class="ti ti-circle-check icon me-2"></i>
                      <span>Reconciled Bank Transactions:</span>
                  </div>
                </button>
              </h2>
              <div id="accordion-parReconSection-reconBank-{{ $transaction['code'] }}" class="accordion-collapse collapse">
                <div class="accordion-body pt-0 px-3">
                  {{-- Breakdown of Bank Transactions Start --}}
                  @foreach ($transaction['bank_transactions'] as $bankTransaction)
                    <div class="card bg-green-lt mt-2">
                      <div class="card-body ">
                        <div class="row">
                          <div class="col">
                              <div class="text-body fw-500 d-block">{{ $bankTransaction->bankAccount?->bank_filter ?? '-' }}</div>
                            <div class="d-flex">
                              <div class="text-body d-block fw-500 fs-3">
                                @php
                                  $label = 'Deposit';
                                  $bank_balance = 0;
                                  if ($bankTransaction->deposit > 0 ){
                                    $label = 'Deposit';
                                    $bank_balance = $bankTransaction->deposit;
                                  }
                                  else if ($bankTransaction->withdrawal > 0){
                                    $label = 'Withdrawal';
                                    $bank_balance = $bankTransaction->withdrawal;
                                  }
                                @endphp
                                <span class="text-green">{{ $label }} Amount</span>
                                - ₱ {{ format2Dec($bank_balance) }}
                              </div>
                              <div class="ms-auto text-muted">{{ date('M d, Y', strtotime($bankTransaction->date)) }}</div>
                            </div>
                            <div class="text-green mt-n1">
                              Amount Allocated: {{ format2Dec($bankTransaction->pivot->allocated_amount) }}
                            </div>
                            <div class="text-muted">Reference ID:
                              <span class="badge badge-pill bg-dark-lt fw-normal fs-5">
                                {{ $bankTransaction->reference }}
                              </span>
                            </div>
                            <div class="text-muted">
                              Description:
                              {{ $bankTransaction->desc }}
                            </div>
                            <div class="text-muted">
                              Remarks:
                              {{ $bankTransaction->remarks }}
                            </div>
                            {{-- @if ($bankTransaction['id'] == $bank_transaction->id)
                              <div class="text-danger">
                                <b>Warning:</b> This reconciled Bank Transaction is about to be <b>detach</b> upon confirmation.
                              </div>
                            @endif --}}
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
  @empty
    <div class="list-group-item text-center text-muted">No entries found</div>
  @endforelse

  <div class="mt-3">
    {{ $transactions->links(data: ['scrollTo' => false]) }}
  </div>
</div>
