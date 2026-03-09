<div>
  <div>
    <div class="row">
      <div class="col-12 mb-1">
        <button class="btn btn-sm-new-variation btn-outline-primary" type="button" wire:click.prevent="addrowDefault"></i>Add Expense Item</button>
      </div>
    </div>
    @foreach ($itemArray as $itemIndex => $item)
      <div class="row mb-1">
        <div class="col-md-11 col-11">
          <div class="d-flex flex-row">
            <div class="d-flex flex-column me-1">
              <input type="text" wire:model.live="itemArray.{{ $itemIndex }}.budget_item" aria-label="Expense Item" class="form-control @error('budget_item') is-invalid @enderror" placeholder="Expense Item" required>
              @include('_partials.validation', [
                'invalid' => 'enter item'
              ])
            </div>
            <div class="input-group">
              <span class="input-group-text" style="height: 36px; background-color: transparent;">
                {{ getCurrencySymbol() }}
              </span>
              <input 
                x-mask:dynamic="$money($input)"
                type="text" 
                wire:model.live="itemArray.{{ $itemIndex }}.budget_amt" 
                class="form-control budget_amt @error('budget_amt') is-invalid @enderror
                input-right-radius" 
                placeholder="Amount" 
                step="0.01"
                required>
              @include('_partials.validation', [
                'invalid' => 'enter amount'
              ])
            </div>
          </div>
        </div>
        @if (!$loop->first)
          <div class="col-md-1 col-1">
            <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" wire:click.prevent="removeItem({{ $itemIndex }})">
              <i class="ti ti-trash icon"></i>
            </button>
          </div>
        @endif
      </div>
    @endforeach
  </div>
  <div class="mb-2">
    <input type="hidden" name="total_amt_breakdown_inp" id="total_amt_breakdown_inp" value="{{ $total }}">
    <input type="hidden" name="so_lines" value="{{ json_encode($itemArray) }}">
    <div class="d-flex">
      <strong class="me-1">Total:</strong>
      <strong id="total_amt_breakdown" style="border-bottom-style: double;">
        <h4>
          {{ number_format($total, 2, '.', ',') }}
        </h4>
      </strong>
    </div>
    <strong id="breakdown_cta"></strong>
  </div>
</div>
