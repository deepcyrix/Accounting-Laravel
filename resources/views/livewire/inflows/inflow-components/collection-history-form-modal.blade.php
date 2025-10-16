<div>
  <div class="modal modal-right fade scroll-out" id="history-add" tabindex="-1" role="dialog" aria-labelledby="overlayScrollLongLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-dialog-scrollable long modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="overlayScrollLongLabel">Add Collection History</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form action="{{ route('portal.collection-histories.store') }}" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="scroll-track-visible">
              <div class="row">
                <input type="hidden" name="cipher" value="{{ $cipher }}">
                <input type="hidden" name="inv_type" value="{{ $module }}">
                <div class="mb-3">
                  <label class="form-label required">Collection Date</label>
                  <input type="date" id="idate" class="form-control" name="date" wire:model.live="date">
                  @include('_partials.validation', [
                    'invalid' => 'enter start date'
                  ])

                  @if($payment_status)
                    <span class="badge fs-5 mt-2 
                      @if($payment_status === 'early') bg-green-lt
                      @elseif($payment_status === 'on-time') bg-cyan-lt
                      @else bg-pink-lt @endif">
                      {{ ucfirst($payment_status) }} Payment
                    </span>
                  @endif
                </div>

                <div class="border mb-3">

                  <div class="mb-3 mt-2" wire:ignore>
                    <label class="form-label">Acknowledgement Receipt</label>
                    <select name="receipt_id" id="" class="form-control select_ar" wire:model.live="selected_receipt_id">
                      {{-- <option value="null" disabled selected>
                        Select Acknowledgement Receipt
                      </option> --}}
                      @foreach ($receipts as $receipt)
                        <option value="{{ $receipt->id }}">
                          {{ $receipt->code }} : {{ format2Dec($receipt->remaining_amount) }}
                        </option>
                      @endforeach

                    </select>
                    <small class="text-muted">Acknowledgement Receipts that has the same project as invoice will only appear in the options.</small>
                  </div>

                  @if($is_readonly)
                    <div class="mb-3">
                      <label class="form-label">Amount to Allocate</label>
                      <input type="text" x-mask:dynamic="$money($input)" wire:model.live="amount_to_allocate" class="form-control" name="amount_to_allocate" id="" placeholder="0.00" />
                      <small class="text-muted">
                        Set how much of this receipt to allocate.
                      </small>
                    </div>
                  @endif

                </div>

                <div class="mb-3">
                  <label class="form-label required">Amount Paid</label>
                  <input class="form-control" x-mask:dynamic="$money($input)" name="amount" id="amount-entered" wire:model.live="amount_entered" placeholder="0.00" min="0"  @if($is_readonly) readonly @endif/>
                  @include('_partials.validation', [
                    'invalid' => 'enter amount'
                  ])
                </div>

                <div class="mb-3" wire:ignore>
                  <label class="form-label required">Mode of Payment</label>
                  <select class="mop form-control" name="type" >
                      @foreach (App\Models\Inflows\CollectionHistory::ALLOWED_COLLECTIBLE_TYPES as $type)
                        <option value="{{ $type }}">{{ parseCollectibleType($type) }}</option>
                      @endforeach
                    </select>
                  @include('_partials.validation', [
                    'invalid' => 'select collection type'
                  ])
                </div>
                <div class="mb-3">
                  <label class="form-label required">Reference No.</label>
                  <input type="text" class="form-control" name="reference" placeholder="Reference ID" required>
                  @include('_partials.validation', [
                    'invalid' => 'enter reference'
                  ])
                </div>
                <div class="mb-3">
                  <label class="form-label">Remarks (Visible to Clients)</label>
                  <small class="text-muted">This message will be visible to the client when they view their invoice online.</small>
                  <textarea class="form-control" name="remarks" rows="2" placeholder="Remarks"></textarea>
                  @include('_partials.validation', [
                    'invalid' => 'write remarks..'
                  ])
                </div>
                <div class="mb-3">
                  <label class="form-label">Proof of Payment</label>
                  <small class="text-muted mt-0 pt-0">Upload files:</small>
                  <input type="file" class="form-control" multiple max="5" name="attachments[]" accept="image/png, image/jpeg, .pdf, .xls, .xlsx, .doc, .docx"/>
                  <div class="collection-files">
                    <small class="text-muted mt-3 pt-0 mb-1">Existing files:</small>
                    <div class="actual-collection-file">
                    </div>
                  </div>
                </div>
                <div class="mb-4">
                  <label class="form-label">Other Notes</label>
                  <small class="text-muted">These notes are for internal use only and will not be visible to clients</small>
                  <textarea class="form-control" name="other_notes" rows="2" placeholder="Other Notes"></textarea>
                </div>

                <div class="mb-3">
                  <div class="d-flex flex-column">
                    <input type="hidden" name="amount_paid" class="form-control" value="{{ $amount_paid }}" id="amount-inp" readonly>
                    <div class="data-field data-field-amount me-2">
                      <span id="amount-inp-dis" class="maskedInput">{{ format2Dec($amount_paid) }}</span>
                    </div>
                    <input type="hidden" name="credit" id="credit-inp" value="{{ $credit }}" class="form-control" readonly>
                    <div class="data-field data-field-credit">
                      <span id="credit-inp-dis">{{ format2Dec($credit) }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" id="save-collection" class="btn btn-primary">Save</button>
        </div>
      </div>
    </div>
  </div>

</div>

@push('scripts')
<script>
  document.addEventListener('livewire:init', function () {
    Livewire.on('render_select2', function(){
      initSelect2();
    });
    Livewire.on('update_amount_entered', function(){
      $("input[name='amount']").trigger('input');
    });
  });
  document.addEventListener('livewire:initialized', () => {
    initSelect2();
    $('.select_ar').val(null).trigger('change');
  });

  function initSelect2() {
      $('.select_ar').select2({
        placeholder: 'Select Acknowledgement Receipt...',
        dropdownParent: $('#history-add'),
        width: '100%',
        allowClear: true,
      })
      .on('change', function (e) {
          // Sync to Livewire
          const value = $(this).val();
          Livewire.find($('.select_ar').closest('[wire\\:id]').attr('wire:id'))
              .set('selected_receipt_id', value);
          // Livewire.dispatch('computeTotalEwt');
      });

      $('.mop').select2({
          dropdownParent: $('#history-add'),
          width: '100%',
      });
  }

  $(document).ready(function() {
    $('#save-collection').on('click', function(e) {
      e.preventDefault();
      $('#offcanvas-form').submit();
    });
  });
</script>
@endpush
