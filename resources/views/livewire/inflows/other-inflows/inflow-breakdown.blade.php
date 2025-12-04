<div>
  <div>
    <div class="row">
      <div class="col-12 mb-1">
        <button class="btn btn-sm-new-variation btn-outline-primary" type="button" wire:click.prevent="addrowDefault"></i>Add inflow Item</button>
      </div>
    </div>
    @foreach ($itemArray as $itemIndex => $item)
      <div class="row mb-1">
        <div class="col-md-11 col-11">
          <div class="input-group row">
            <div class="col-8">
              <input type="text" wire:model.live="itemArray.{{ $itemIndex }}.inflow_item" aria-label="Inflow Item" class="form-control @error('inflow_item') is-invalid @enderror" placeholder="Inflow Item" required>
              @include('_partials.validation', [
                'invalid' => 'enter inflow item'
              ])
            </div>
            <div class="col">
              <div class="input-group">
                  <span class="input-group-text" style="height: 36px; background-color: transparent;">
                    {{ getCurrencySymbol() }}
                  </span>
                  {{-- <input class="maskedInput form-control input-right-radius display_cost" data-bind="value: displayCost, event: { input: updateMaskedNumber }" required/>
                  <input type="hidden" data-bind='value: expected_amt, valueUpdate: "afterkeydown"' name="expected_amt"> --}}
                  <input x-mask:dynamic="$money($input)"
                    class="form-control input-right-radius"
                    placeholder="0.00" required
                    wire:model.blur="itemArray.{{ $itemIndex }}.expected_amt"
                    id="expected_amt{{ $itemIndex }}"
                  >
                  @include('_partials.validation', [
                    'invalid' => 'enter amount'
                  ])
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-1 col-1">
          <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" id="item-delete" wire:click.prevent="removeItem({{ $itemIndex }})">
            <i class="ti ti-trash icon"></i>
          </button>
        </div>
      </div>
    @endforeach
  </div>
  <div class="mb-2">
    <input type="hidden" name="total_amt_breakdown_inp" id="total_amt_breakdown_inp" value="{{ $total }}" >
    <input type="hidden" name="brk_lines" value="{{ json_encode($itemArray) }}">
    <div class="d-flex">
      <strong class="me-2">Total:</strong>
      <strong id="total_amt_breakdown" style="border-bottom-style: double;">
        <h4>
          {{ number_format($total, 2, '.', ',') }}
        </h4>
      </strong>
    </div>
    <strong id="breakdown_cta"></strong>
  </div>
</div>

@push('scripts')
@endpush
