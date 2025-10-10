@php
  $relatedManyToMany = isset($isManyToMany) ?? false;
  switch ($mop){
    case 'Cash Payment':
      $url = 'cash-vouchers';
      break;
    case 'Check Payment':
      $url = 'check-vouchers';
      break;
    case 'Petty Cash Voucher':
      $url = 'petty-cash-vouchers';
      break;
    case 'Telex Voucher':
      $url = 'telex-vouchers';
      break;
    case 'Budget Allocation':
      $url = 'budget-allocations';
      break;
    default:
      $url = 'vouchers';
  }
@endphp
@php
  $remaining_amount = $entry->total_amt - $entry->paymentRequests->sum('pivot.amount');
  $paymentRequests = $paymentRequests->filter(function($value) use($relatedManyToMany){
    if ($relatedManyToMany == true) {
      $totalVouchers = $value->relatedManyToMany()->sum('pivot.amount');
    } else {
      $totalVouchers = $value->relatedVoucher()->sum('pivot.amount');
    }
      
    $remaining_balance = $value->total_amt - $totalVouchers;
    return $remaining_balance > 0;
  });
@endphp
<div class="card border-0 mb-3">
  <div class="card-body row m-1">
    <label class="form-label">Link Payment Request</label>
    <div class="d-grid gap-2">
      <button type="button" id="link-prf-btn" class="btn btn-primary mb-1"
      data-bs-toggle="modal" data-bs-target="#modal-linking-payment-request">
        <i class="ti ti-plus icon"></i>Link
      </button>
    </div>
  </div>
</div>

@push('modals-push')

<div class="modal modal-blur fade" id="modal-linking-payment-request" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <form 
      id="batch-approve-form" 
      action="{{ route(userSide(). '.' . $url . '.attachPrf', ['cipher' => $cipher, 'model_class' => encrypt(get_class($entry)), 'cipher_input' => $cipher, 'is_custom_amount' => isset($isCustomAmount) ]) }}" 
      method="POST" 
      enctype="multipart/form-data">
      @csrf
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-primary"></div>
        <div class="modal-body text-center py-3">
          <h3 class="text-start mt-1">Link an Approved Payment Request</h4>
          <div class="modal-body py-0 mt-3">
            <div class="input-group custom-file-button py-3 px-4">
              <label class="form-label required">Payment Request</label>
              <select name="payment_request" id="select-payment-request-link" class="form-control" required>
                <option value="" selected></option>
                @foreach ($paymentRequests as $paymentRequest)
                  @php
                    if ($relatedManyToMany == true) {
                      $totalVouchers = $paymentRequest->relatedManyToMany()->sum('pivot.amount');
                    } else{
                      $totalVouchers = $paymentRequest->relatedVoucher()->sum('pivot.amount');
                    }
                    $remaining_balance = $paymentRequest->total_amt - $totalVouchers;
                  @endphp
                  <option value="{{ encrypt($paymentRequest->code) }}">
                    {{ $paymentRequest->code }} : {{ format2Dec($remaining_balance) }}
                  </option>
                @endforeach
              </select>
              <small class="text-muted form-text text-center w-100">
                The Payment Request will only appear as an option when it's been approved and the payment method is {{ $mop }}.
                {{-- Only approved Payment Requests sharing this voucher’s ATC code and {{ $mop }} method will be listed. --}}
              </small>
            </div>
            @if (isset($isCustomAmount))
              <div class="form-group py-3 px-4">
                <label for="amount-allocate" class="form-label required">Amount to Allocate:</label>
                <input 
                  type="text" 
                  name="amount_allocate" 
                  id="amount-allocate" 
                  class="form-control maskedInput" 
                  required 
                  placeholder="Enter amount"
                  inputmode="decimal"
                  value="{{ $remaining_amount }}"
                >
              </div>
            @endif
          </div>
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                  Cancel
                </a></div>
              <div class="col"><button type="submit" class="btn btn-primary w-100" data-bs-dismiss="modal">
                  <i class="ti ti-plus me-1"></i> Link
                </button></div>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
@endpush

@push('scripts')
<script>
  $(document).ready(function() {
  // select2 email fields initialization
    $('#select-payment-request-link').select2({
      dropdownParent: $('#modal-linking-payment-request'),
      placeholder: 'Select a Payment Request',
      dropdownAutoWidth: true,
      width: '100%',
    });
  });
</script>
@endpush