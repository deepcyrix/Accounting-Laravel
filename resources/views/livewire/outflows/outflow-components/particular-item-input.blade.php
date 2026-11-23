<div>
  <table class="table table-hover">
    <div class="text-end mb-1">
      <button class="btn btn-sm-new-variation btn-outline-primary" type="button" wire:click.prevent="addrowDefault">
        <i class="ti ti-code-plus"></i>Add Item
      </button>
    </div>
    <thead>
      <tr>
        <th class="col-md-5" style="background: #fff; color: #206bc4;">Particulars(Describe nature of transaction):</th>
        <th class="col-md-3" style="background: #fff; color: #206bc4;">ATC:</th>
        <th class="col-md-3 text-end" style="background: #fff; color: #206bc4;">Amount:</th>
        <th class="col-md-1" style="background: #fff; color: #206bc4;"></th>
      </tr>
    </thead>
    <tbody>
      @foreach($itemArray as $itemIndex => $item)
        <tr>
          <td class="p-2">
            <input type="hidden" name="cv_item_group[{{ $itemIndex }}][particular_id]" value="{{ $item['particular_id'] ?? '' }}">
            <input type="text"
              aria-label="Particular Item"
              wire:model.live="itemArray.{{ $itemIndex }}.particular_item"
              name="cv_item_group[{{ $itemIndex }}][particular_item]"
              class="form-control @error('particular_item') is-invalid @enderror"
              placeholder="Particular Item"
              required>
            @include('_partials.validation', [
              'invalid' => 'enter item'
            ])
            <select
              name="cv_item_group[{{ $itemIndex }}][vat_type]"
              id="vat_type"
              class="form-control mt-1"
              wire:model.live="itemArray.{{ $itemIndex }}.vat_type"
              wire:change="dispatchBreakdownEvent"
              required>
              <option value="" selected disabled>Select VAT Type</option>
              <option value="VATable">VAT Sales</option>
              <option value="VAT Zero_Rated">Zero Rated</option>
              <option value="VAT Exempt">VAT Exempt</option>
              <option value="NVS">NVS</option>
            </select>
            @include('_partials.validation', [
              'invalid' => 'select a vat type'
            ])
          </td>
          <td class="p-2">
            @livewire('task-select', [
              'name'        => "cv_item_group[{$itemIndex}][tax_code_id]",
              'placeholder' => 'Select ATC',
              'required'    => false,
              'searchable'  => true,
              'clearable'   => true,
              'options'     => $taxCodeOptions,
              'preselected' => $item['tax_code_id'] ?? null,
            ], key('particular-at-'.$itemIndex.'-'.$taskSelectRefreshKey))
          </td>
          <td class="py-2 ps-2">
            <div class="input-group">
              <span class="input-group-text" style="height: 36px; background-color: transparent;">
                {{ getCurrencySymbol() }}
              </span>
              <input
                class="form-control particular_amt @error('particular_amt') is-invalid @enderror text-end input-right-radius"
                x-mask:dynamic="$money($input)"
                wire:model.live="itemArray.{{ $itemIndex }}.particular_amt"
                name="cv_item_group[{{ $itemIndex }}][particular_amt]"
                {{-- wire:change="$dispatch('vat-item-updated', { items: @js($itemArray) })" --}}
                wire:change="dispatchBreakdownEvent"
                placeholder="Amount"
                step="0.01"
                style="padding-right:1.5em"
                required >
              {{-- <input type="hidden"  class="cva" id="cva" name="particular_amt" required/> --}}
              @include('_partials.validation', [
                'invalid' => 'enter amount'
              ])
            </div>
          </td>
          <td class="py-2">
            @if (!$loop->first)
              <button class="btn btn-icon btn-ghost-danger cv-item-delete" type="button" wire:click="removeItem({{ $itemIndex }})">
                <i class="ti ti-trash icon"></i>
              </button>
            @endif
          </td>
        </tr>
      @endforeach
    </tbody>

    <tfoot>
      <!-- EWT -->
      {{-- <tr class="align-middle">
        <td class="text-end fw-bold">
          <span class="me-2">EWT Amount</span>
        </td>
        <td class="text-end">
          <div class="input-group">
            <span class="input-group-text" style="height: 36px; background-color: transparent;">
              {{ getCurrencySymbol() }}
            </span>
            <input type="text" name="ewt" id="ewt_amount" class="maskedInput form-control" placeholder="Amount" step="0.01">
            @include('_partials.validation', [
              'invalid' => 'enter amount'
            ])
          </div>
        </td>
      </tr> --}}
      <tr>
        <td class="text-end fw-bold" colspan="2">
          <span class="me-2">TOTAL:</span>
        </td>
        <td class="text-end" style="font-size: 15px;">
          @if($payment_request_id)
            <input type="hidden" name="prid" value="{{ $payment_request_id }}">
          @endif
          <input type="hidden" name="total_amt" id="total_amt" value="{{ $total }}">
          <span id="total_amt_breakdown" class="me-2">
            {{ getCurrencySymbol() }} {{ format2Dec($total) }}
          </span>
          <input type="hidden" name="status" value="draft" id="cv_status">
        </td>
        <th class="col"></th>
      </tr>
    </tfoot>

  </table>
</div>

@script
  <script>
    document.addEventListener('livewire:initialized', () => {
      // Trigger breakdown calculation on component initialization
      Livewire.dispatch('dispatchBreakdownEvent');
    });

    // Also trigger on page visibility change to handle browser back
    document.addEventListener('visibilitychange', () => {
      if (!document.hidden) {
        Livewire.dispatch('dispatchBreakdownEvent');
      }
    });
  </script>
@endscript
