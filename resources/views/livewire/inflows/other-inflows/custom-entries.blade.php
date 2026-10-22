<div>
  <div class="row">
    <div class="col-12 mb-2">
      <button class="btn btn-sm-new-variation btn-outline-primary" type="button" wire:click.prevent="addBlock">
        <i class="ti ti-plus me-1"></i>Add Entry
      </button>
    </div>
  </div>

  @foreach ($blocks as $blockIndex => $block)
    <div class="card mb-2" wire:key="block-{{ $blockIndex }}">
      <div class="card-body p-2">
        <div class="row mb-2 align-items-end">
          <div class="col-md-9 col-9">
            <label class="form-label mb-1">Entry Date:</label>
            <input type="date"
              wire:model.live="blocks.{{ $blockIndex }}.date"
              class="form-control @error('blocks.'.$blockIndex.'.date') is-invalid @enderror"
              required>
          </div>
          <div class="col-md-3 col-3 text-end">
            @if (count($blocks) > 1)
              <button class="btn btn-icon btn-ghost-danger" type="button"
                wire:click.prevent="removeBlock({{ $blockIndex }})">
                <i class="ti ti-trash icon"></i>
              </button>
            @endif
          </div>
        </div>

        @foreach ($block['items'] as $itemIndex => $item)
          <div class="row mb-1">
            <div class="col-md-11 col-11">
              <div class="input-group row">
                <div class="col-8">
                  <input type="text"
                    wire:model.live="blocks.{{ $blockIndex }}.items.{{ $itemIndex }}.inflow_item"
                    aria-label="Inflow Item"
                    class="form-control @error('blocks.'.$blockIndex.'.items.'.$itemIndex.'.inflow_item') is-invalid @enderror"
                    placeholder="Inflow Item" required>
                </div>
                <div class="col">
                  <div class="input-group">
                    <span class="input-group-text" style="height: 36px; background-color: transparent;">
                      {{ getCurrencySymbol() }}
                    </span>
                    <input x-mask:dynamic="$money($input)"
                      class="form-control input-right-radius"
                      placeholder="0.00" required
                      wire:model.blur="blocks.{{ $blockIndex }}.items.{{ $itemIndex }}.expected_amt"
                      id="expected_amt{{ $blockIndex }}_{{ $itemIndex }}">
                  </div>
                </div>
              </div>
            </div>
            @if (count($block['items']) > 1)
              <div class="col-md-1 col-1">
                <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button"
                  wire:click.prevent="removeItem({{ $blockIndex }}, {{ $itemIndex }})">
                  <i class="ti ti-trash icon"></i>
                </button>
              </div>
            @endif
          </div>
        @endforeach

        <div class="row mt-1">
          <div class="col-12">
            <button class="btn btn-sm-new-variation btn-outline-primary" type="button"
              wire:click.prevent="addItem({{ $blockIndex }})">
              <i class="ti ti-plus me-1"></i>Add Inflow Item
            </button>
          </div>
        </div>

        <div class="d-flex justify-content-end mt-2">
          <strong class="me-2">Entry Subtotal:</strong>
          <strong style="border-bottom-style: double;">
            {{ number_format($this->blockTotal($blockIndex), 2, '.', ',') }}
          </strong>
        </div>
      </div>
    </div>
  @endforeach

  <div class="mb-2">
    <input type="hidden" name="total_amt_breakdown_inp" id="total_amt_breakdown_inp" value="{{ $total }}">
    <input type="hidden" name="entries" value="{{ json_encode($blocks) }}">
    <div class="d-flex">
      <strong class="me-2">Total:</strong>
      <strong id="total_amt_breakdown" style="border-bottom-style: double;">
        <h4>{{ number_format($total, 2, '.', ',') }}</h4>
      </strong>
    </div>
  </div>
</div>
