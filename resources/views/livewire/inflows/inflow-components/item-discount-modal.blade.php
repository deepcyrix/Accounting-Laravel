<div>
  <div wire:ignore.self class="modal fade" id="discount-modal-{{ $itemIndex }}" tabindex="-1" aria-labelledby="discount-modal-label-{{ $itemIndex }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="discount-modal-label-{{ $itemIndex }}">Item Discounts</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="table-responsive">
            <table class="table table-bordered mb-3">
              <thead>
                <tr>
                  <th style="background: #fff; color: #206bc4;">Discount Name</th>
                  <th style="background: #fff; color: #206bc4;">Discount Value</th>
                  <th style="background: #fff; color: #206bc4;">Discount Amount</th>
                  <th style="background: #fff; color: #206bc4;">Discount Type</th>
                  <th style="background: #fff; color: #206bc4;">Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($discounts as $rowIndex => $item)
                  <tr>
                    <!-- Discount Name -->
                    <td>
                      <select
                        class="form-control"
                        wire:model.defer="discounts.{{ $rowIndex }}.discount_name"
                        wire:change="handleDiscountTypeChange({{ $rowIndex }})"
                      >
                        <option value="regular_discount">Regular Discount</option>
                        <option value="special_discount">Special Discount</option>
                        <option value="senior_citizen_discount">Senior Citizen Discount</option>
                        <option value="pwd_discount">PWD Discount</option>
                      </select>
                    </td>
                    <!-- Discount Value -->
                    <td>
                      @if ($item['discount_type'] === 'amount')
                        <input
                          type="text"
                          class="form-control"
                          wire:model.defer="discounts.{{ $rowIndex }}.discount_value"
                          x-mask:dynamic="$money($input)"
                          placeholder="0.00"
                          wire:change="validateDiscounts"
                        />
                      @else
                        <input
                          type="number"
                          class="form-control"
                          wire:model.defer="discounts.{{ $rowIndex }}.discount_value"
                          step="0.01"
                          min="0"
                          max="100"
                          placeholder="0.00"
                          wire:change="handleDiscountTypeChange({{ $rowIndex }})"
                        />
                      @endif
                    </td>
                    <!-- Discount Amount -->
                    <td>
                      <span>
                        <strong>
                          {{ moneyFormat($item['discount_amount'] ?? '0.00', false, true) }}
                        </strong>
                      </span>
                    </td>
                    <!-- Discount Type -->
                    <td>
                      <select
                        class="form-control"
                        wire:model.defer="discounts.{{ $rowIndex }}.discount_type"
                        wire:change="handleDiscountTypeChange({{ $rowIndex }})"
                      >
                        <option value="amount">Fixed Amount</option>
                        <option value="percent">Percentage</option>
                      </select>
                    </td>
                    <!-- Action -->
                    <td class="text-center">
                      @if (!$loop->first)
                        <a class="btn btn-outline-danger" wire:click="removeDiscount({{ $rowIndex }})">
                          <i class="ti ti-trash"></i>
                        </a>
                      @endif
                    </td>
                  </tr>
                @endforeach
              </tbody>
              <tfoot>
                <tr>
                  <td colspan="2" class="text-end"><strong>Total Discount:</strong></td>
                  <td><strong>{{ moneyFormat($totalDiscount, false, true) }}</strong></td>
                  <td colspan="2"></td>
                </tr>
              </tfoot>
            </table>
          </div>

          @if($discountError)
            <div class="alert alert-danger small mb-3">{{ $discountError }}</div>
          @endif

          <button
            type="button"
            class="btn btn-secondary mb-3"
            wire:click="addDiscount"
            @if(count($discounts) >= 5) disabled @endif
          >
            Add Discount
          </button>

          @if(count($discounts) >= 5)
            <div class="text-muted small">You can add up to 5 discounts only.</div>
          @endif

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-primary" wire:click="saveItemDiscounts" @if($discountError) disabled @endif>Save discounts</button>
        </div>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
  document.addEventListener('livewire:init', function () {
    Livewire.on('hide-modal', function(payload) {
      const modal = document.getElementById(payload[0].id);
      if (modal) {
        const modalInstance = bootstrap.Modal.getInstance(modal);
        if (modalInstance) {
          modalInstance.hide();
        }
      }
    });
  });
</script>
@endpush
