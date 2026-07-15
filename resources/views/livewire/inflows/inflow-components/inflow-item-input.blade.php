<div x-data>
  {{-- Loader Overlay --}}
  <div class="invoice-calculations position-relative" >

  
  <div wire:loading.delay wire:target="loadItemData,selectProductItem,selectServiceItem">
    <div
      class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center"
      style="background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(4px); border-radius: inherit; z-index: 1000;">
      <div class="text-center">
        <div class="spinner-border text-primary mb-3" role="status">
          <span class="visually-hidden">Loading...</span>
        </div>
        <p class="text-muted fw-semibold">Recalculating VAT breakdown...</p>
      </div>
    </div>
  </div>
  <table class="table">
    <thead>
      <tr>
        <th style="background: #fff; color: #206bc4; width: 25%;">Item</th>
        <th style="background: #fff; color: #206bc4; width: 35%;">Description</th>
        @if ($type !== 'progress_billing')
          <th style="background: #fff; color: #206bc4; width: 10%;">Quantity</th>
          <th style="background: #fff; color: #206bc4; width: 15%;">Amount</th>
        @endif
        @if ($type == 'progress_billing')
          <th style="background: #fff; color: #206bc4; width: 10%;">Project Contract Amount</th>
          <th style="background: #fff; color: #206bc4; width: 15%;">Contract Payment Terms</th>
        @endif
        <th style="background: #fff; color: #206bc4; width: 10%;" class="text-end">Subtotal</th>
        <th style="background: #fff; color: #206bc4; width: 5%;" class="text-center">Actions</th>
      </tr>
    </thead>
    <tbody>
      @foreach($items as $index => $item)
      <tr>

        <td style="vertical-align: top;">
          @livewire('task-select', [
            'name'        => "product_select_{$index}",
            'placeholder' => "Select Item..",
            'required'    => true,
            'searchable'  => true,
            'clearable'   => false,
            // 'disabled'    => true, // Sample option to disable/enable
            'options'     => $productItems,
            'preselected' => $item['item_id'] ?? null,
          ], key('task-select-'.$index.'-'.$taskSelectRefreshKey))

          <input type="hidden"
            name="item_group[{{ $index }}][id]"
            value="{{ $item['id'] ?? '' }}">
          <input type="hidden"
            name="item_group[{{ $index }}][item_id]"
            value="{{ $item['item_id'] ?? '' }}">
          <input type="hidden"
            name="item_group[{{ $index }}][item_name]"
            value="{{ $item['item_name'] ?? '' }}">
          @if(isset($validationErrors['items.' . $index . '.item_name']))
            <div class="invalid-feedback d-block">{{ $validationErrors['items.' . $index . '.item_name'] }}</div>
          @endif

          <select
            name="item_group[{{ $index }}][vat_type]"
            class="form-control @if(isset($validationErrors['items.' . $index . '.vat_type'])) is-invalid @endif"
            wire:model.live="items.{{ $index }}.vat_type"
            data-cy="vat_type"
            style="margin-bottom: 4px;">
            <option value="">Select VAT Type</option>
            <option value="VATable"        @selected(($item['vat_type'] ?? '') === 'VATable')>VAT Sales</option>
            <option value="VAT Zero_Rated" @selected(($item['vat_type'] ?? '') === 'VAT Zero_Rated')>Zero Rated</option>
            <option value="VAT Exempt"     @selected(($item['vat_type'] ?? '') === 'VAT Exempt')>VAT Exempt</option>
            <option value="NVS"            @selected(($item['vat_type'] ?? '') === 'NVS')>NVS</option>
          </select>
          @if(isset($validationErrors['items.' . $index . '.vat_type']))
            <div class="invalid-feedback d-block">{{ $validationErrors['items.' . $index . '.vat_type'] }}</div>
          @endif
        </td>

        <td style="vertical-align: top;">
          <textarea
            name="item_group[{{ $index }}][description]"
            class="form-control @if(isset($validationErrors['items.' . $index . '.description'])) is-invalid @endif"
            wire:model.live="items.{{ $index }}.description"
            rows="2"
            placeholder="Enter item description.."
            data-cy="description"
            style="margin-bottom: 8px;"></textarea>
          @if(isset($validationErrors['items.' . $index . '.description']))
            <div class="invalid-feedback d-block">{{ $validationErrors['items.' . $index . '.description'] }}</div>
          @endif

          @if(!empty($item['breakdowns']))
            <table style="width: 100%; margin-bottom: 8px;">
              <tbody>
                @foreach($item['breakdowns'] as $bIndex => $breakdown)
                  <tr>
                    <td style="padding-right: 4px; width: 55%;">
                      <input
                        type="text"
                        name="item_group[{{ $index }}][breakdowns][{{ $bIndex }}][description]"
                        class="form-control form-control-sm"
                        wire:model.live="items.{{ $index }}.breakdowns.{{ $bIndex }}.description"
                        placeholder="description"
                        data-cy="brk_desc"
                        style="width: 100%;">
                    </td>
                    <td style="padding-right: 4px; width: 35%;">
                      <input
                        type="text"
                        name="item_group[{{ $index }}][breakdowns][{{ $bIndex }}][quantity]"
                        class="form-control form-control-sm"
                        wire:model.live="items.{{ $index }}.breakdowns.{{ $bIndex }}.quantity"
                        placeholder="quantity"
                        data-cy="brk_qty"
                        style="width: 100%;">
                    </td>
                    <td style="width: 10%; text-align: center;">
                      <a href="javascript:void(0);" class="icon" wire:click="removeBreakdown({{ $index }}, {{ $bIndex }})">
                        <i class="ti ti-trash text-danger"></i>
                      </a>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          @endif

          <a href="javascript:void(0);" wire:click="addBreakdown({{ $index }})" data-cy="add-breakdown-btn" style="font-size: 0.875rem; text-decoration: none;">
            <small>Add Breakdown</small>
          </a>
        </td>

        @if ($type !== 'progress_billing')
          <td style="vertical-align: top;">
            <input
              type="text"
              name="item_group[{{ $index }}][quantity]"
              class="form-control comma_event @if(isset($validationErrors['items.' . $index . '.quantity'])) is-invalid @endif"
              x-mask:dynamic="$money($input)"
              wire:model.live="items.{{ $index }}.quantity"
              placeholder="Quantity"
              data-cy="quantity"
              style="width: 100px;">
            @if(isset($validationErrors['items.' . $index . '.quantity']))
              <div class="invalid-feedback d-block">{{ $validationErrors['items.' . $index . '.quantity'] }}</div>
            @endif
          </td>

          <td style="vertical-align: top;">
            <div class="input-group" style="width: 170px;">
              <span class="input-group-text" style="height: 36px; background-color: transparent; padding: 0 8px;">
                {{ getCurrencySymbol() }}
              </span>
              <input
                type="text"
                name="item_group[{{ $index }}][unit_cost]"
                class="form-control comma_event input-right-radius @if(isset($validationErrors['items.' . $index . '.unit_cost'])) is-invalid @endif"
                x-mask:dynamic="$money($input)"
                wire:model.live.debounce.200ms="items.{{ $index }}.unit_cost"
                placeholder="0.00"
                style="flex: 1;">
            </div>
            @if(isset($validationErrors['items.' . $index . '.unit_cost']))
              <div class="invalid-feedback d-block">{{ $validationErrors['items.' . $index . '.unit_cost'] }}</div>
            @endif
            <div style="margin-top: 4px;">
              <i id="vat-sales-info">
                <small><i class="ti ti-info-circle"></i> If VAT type is VAT Sales, include tax on amount.</small>
              </i>
            </div>
          </td>

          <td class="text-end" style="vertical-align: top; padding-top: 10px;">
            <input type="hidden"
              name="item_group[{{ $index }}][subtotal]"
              {{-- value="{{ $item['totals'] ?? 0 }}" --}}
              value="{{ $total[$index] ?? 0 }}"
              >
            <h4 class="mt-2 text-end" data-cy="sub_total" style="white-space: nowrap;">
              {{-- {{ getCurrencySymbol() }} {{ number_format($item['totals'] ?? 0, 2) }} --}}
              {{ getCurrencySymbol() }} {{ number_format($total[$index] ?? 0, 2) }}
            </h4>
          </td>
        @endif

        @if ($type === 'progress_billing')
          <!-- Project Contract Amount -->
          <td>
            <div class="input-group" style="width: 170px;">
              <span class="input-group-text" style="height: 36px; background-color: transparent; padding: 0 8px;">
                {{ getCurrencySymbol() }}
              </span>
              <input
                type="text"
                name="item_group[{{ $index }}][amount]"
                class="form-control input-right-radius @if(isset($validationErrors['items.' . $index . '.amount'])) is-invalid @endif"
                x-mask:dynamic="$money($input)"
                wire:model.live="items.{{ $index }}.amount"
                placeholder="0.00"
                style="flex: 1;"
                readonly>
            </div>
          </td>
          <!-- Contract Payment Terms -->
          <td>
            <select
              name="item_group[{{ $index }}][percentage]"
              class="form-control termSelect"
              wire:change="selectContractTerm({{ $index }}, $event.target.value)"
              data-cy="term_select">
              <option value="" disabled selected>Select %</option>
              @foreach($contractTerms as $termId => $termData)
                <option value="{{ $termId }}"
                @selected(($item['percentage'] ?? null) == $termId)
                @disabled($termData['invoice_id'] != null || $termData['invoice_id'] != null ? $termData['invoice_id'] != $invoice_id : false)
                >
                  {{ $termData['name'] }} : {{ $termData['percentage'] }}%
                </option>
              @endforeach
            </select>
          </td>
          <!-- Subtotal -->
          <td class="text-end" style="vertical-align: top; padding-top: 10px;">
            <div class="input-group" style="width: 170px;">
              <span class="input-group-text" style="height: 36px; background-color: transparent; padding: 0 8px;">
                {{ getCurrencySymbol() }}
              </span>
              <input
                type="text"
                name="item_group[{{ $index }}][unit_cost]"
                class="form-control comma_event input-right-radius @if(isset($validationErrors['items.' . $index . '.unit_cost'])) is-invalid @endif"
                x-mask:dynamic="$money($input)"
                wire:model.live="items.{{ $index }}.unit_cost"
                placeholder="0.00"
                style="flex: 1;"
                readonly>

              <input type="hidden"
                name="item_group[{{ $index }}][subtotal]"
                {{-- value="{{ $item['totals'] ?? 0 }}" --}}
                value="{{ $total[$index] ?? 0 }}"
                >
              <input type="hidden"
                name="item_group[{{ $index }}][quantity]"
                value="{{ $item['quantity'] ?? 0 }}">
            </div>
            <i id="vat-sales-info"><small><i class="ti ti-info-circle"></i> ExVAT.</small></i>
          </td>
        @endif

        <td class="text-center" style="vertical-align: middle;">
          @if(count($items) > 1)
          <a href="javascript:void(0);" class="me-1 icon" wire:click="removeItem({{ $index }})" data-cy="item-remove-btn">
            <i class="ti ti-trash text-danger"></i>
          </a>
          @endif
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
  </div>

  <div class="row">
    <div class="col-12">
      <button type="button" class="btn btn-primary me-1" wire:click="addItem" data-cy="add-item-btn">
        Add Item
      </button>
      @can('list product-items')
      <a href="{{ route('portal.product-items.index') }}" target="_blank">
        <i class="ti ti-external-link"></i> Manage Product Items
      </a>
      @endcan
    </div>
  </div>
</div>

@can('list product-items')
<script>
  document.addEventListener('livewire:init', function() {
    function handleSelectItem(index, value) {
      if (@this.type === 'sales') {
        @this.call('selectProductItem', index, value);
      } else if (@this.type === 'services') {
        @this.call('selectServiceItem', index, value);
      }
      else if (@this.type === 'progress_billing') {
        @this.call('selectProgressBillingItem', index, value);
      }
    }

    Livewire.on('taskSelectChanged', function (payload) {
      const data = Array.isArray(payload) ? payload[0] : payload;
      if (data.name == 'project_id') return;
      if (data.name == 'customer_id') return;
      if (data.name == 'tax_code_id') return;
      const index = data.name.split('_').pop();

      handleSelectItem(index, data.value);
    });

    document.addEventListener('livewire:initialized', () => {
      // Trigger breakdown calculation on component initialization
      Livewire.dispatch('dispatchItemsUpdatedEvent');
    });

    Livewire.on('input_event', function (payload) {
      document.querySelectorAll('.comma_event').forEach(el => {
        // el.dispatchEvent(new Event('input', { bubbles: false }));
      });
    });
  })
</script>
@endcan
