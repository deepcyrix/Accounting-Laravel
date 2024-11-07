@if(!$advanceEntry->cashReturn && !$advanceEntry->reimbursement)
  @if($advanceEntry->liquidations->whereNotNull('actual_amt')->count() > 0)
        @if($advanceEntry->variance_value < 0)
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
          <!-- reimbursement form here -->
          <!-- code, caid, type, cash reimbursed, reimbursed by, reimbursed date, variance, variance value -->
          <form class="mt-1" action="{{ route($side .'.reimbursements.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="cacode" value="{{ $advanceEntry->code }}">
            <input type="hidden" name="type" value="{{ isset($type) ? $type : 'ca' }}" readonly>
            <label class="form-label">Cash Reimbursed <x-req /></label>
            <div class="input-icon mb-1">
              <span class="input-icon-addon" style="width:10px">
                {{ getCurrencySymbol() }}
              </span>
              <input type="number" name="cash_reimbursed" class="form-control @error('cash_reimbursed') is-invalid @enderror" placeholder="Cash Reimbursed" value="{{ abs($advanceEntry->variance_value) }}" step="0.01" autocomplete="off" required>
              @error('cash_reimbursed')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
              @enderror
            </div>

            <label class="form-label">Reimbursed By <x-req /></label>
            <input type="text" aria-label="Reimbursed By" name="reimburser" class="form-control @error('reimburser') is-invalid @enderror" placeholder="Reimbursed by.." required>
            @error('reimburser')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
            @enderror

            <label class="form-label">Cash Reimbursed Date <x-req /></label>
            <input type="date" class="form-control @error('reimbursed_date') is-invalid @enderror" name="reimbursed_date" required value="{{ date('Y-m-d') }}">
            @error('reimbursed_date')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
            @enderror

            <label class="form-label">Proof of Reimbursement <x-req /></label>
            <input type="file" class="form-control @error('atttachment') is-invalid @enderror" name="attachment" required
            accept="image/png, image/jpeg, .pdf, .docx">
            @error('attachment')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
            @enderror

            <div class="d-grid gap-2 mt-2">
              <button type="submit" id="cash-rei-btn" class="btn btn-primary mb-1"><i class="ti ti-send icon"></i> <span>Submit Reimbursement</span></button>
            </div>
          </form>
            </div>
          </div>
        @elseif($advanceEntry->variance_value > 0)
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
          <form class="mt-1" action="{{ route($side .'.cash-returns.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="cacode" value="{{ $advanceEntry->code }}">
            <input type="hidden" name="type" value="{{ isset($type) ? $type : 'ca' }}" readonly>
            <label class="form-label required">Cash Returned</label>
            <div class="input-icon mb-2">
              <span class="input-icon-addon" style="width:10px">
                {{ getCurrencySymbol() }}
              </span>
              <input type="number" name="cash_returned" class="form-control @error('cash_returned') is-invalid @enderror" placeholder="Cash Returned" value="{{ abs($advanceEntry->variance_value) }}" step="0.01" autocomplete="off" required>
              @error('cash_returned')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
              @enderror
            </div>

            <label class="form-label required">Received By</label>
            <input type="text" aria-label="Received By" name="receiver" class="form-control mb-2 @error('receiver') is-invalid @enderror" placeholder="Receiver name.." required>
            @error('receiver')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
            @enderror

            <label class="form-label">Cash Return Date <x-req /></label>
            <input type="date" class="form-control @error('returned_date') is-invalid @enderror mb-2" name="returned_date" required value="{{ date('Y-m-d') }}">
            @error('returned_date')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
            @enderror

            <label class="form-label">Proof of Cash Return <x-req /></label>
            <input type="file" class="form-control @error('attachment') is-invalid @enderror mb-2" name="attachment" required
            accept="image/png, image/jpeg, .pdf, .docx">
            @error('attachment')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
            @enderror

            <div class="d-grid gap-2 mt-2">
              <button type="submit" id="cash-ret-btn" class="btn btn-primary mb-1"><i class="ti ti-send icon"></i> <span>Submit Cash Return</span></button>
            </div>
          </form>
            </div>
          </div>
        @else
        @endif
    {{-- </div>
  </div> --}}
  @endif
@endif
