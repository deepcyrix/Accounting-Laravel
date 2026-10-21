<div class="card" style="border:none;">
    <div class="d-flex variants-option">
      <a href="#" class="btn btn-sm-new-variation btn-outline-primary me-2"
         wire:click.prevent="addRow" data-cy="particulars-add-row">
        <i class="ti ti-plus"></i> New Order Item
      </a>
      @can($this->catalogPermission())
        <a class="btn btn-sm-new-variation btn-outline-primary" href="{{ $this->masterListUrl() }}" target="_blank">
          Manage {{ $this->masterListLabel() }}
        </a>
      @endcan
    </div>

  <div class="con">
    <table class="table">
      <thead>
        <tr>
          <th style="background: #fff; color: #206bc4;">Item</th>
          <th style="background: #fff; color: #206bc4;">Description</th>
          <th style="background: #fff; color: #206bc4;">Quantity</th>
          <th style="background: #fff; color: #206bc4;">Unit Cost</th>
          <th style="background: #fff; color: #206bc4;">Subtotal</th>
          <th style="background: #fff; color: #206bc4;" width="10%">Actions</th>
        </tr>
      </thead>

      <tbody class="repeater">
        @foreach ($items as $index => $item)
          <tr class="default-pos" wire:key="order-item-{{ $index }}" valign="top"
              x-data="orderItemRow({{ $index }}, {{ $item['quantity'] }}, '{{ $item['unit_cost_display'] }}', '{{ number_format($item['subtotal'] ?? 0, 2, '.', ',') }}')">
            {{-- Item --}}
            <td style="vertical-align: top;">
              <div class="grow-wrap">
                {{-- Item picker: all users see the dropdown. Users WITH catalog permission
                     can also CRUD in the masterlist via the "Manage" link above. Users
                     WITHOUT permission can only select from the list. --}}
                @livewire('task-select', [
                  'name'        => "order_item_select_{$index}",
                  'placeholder' => 'Select Item..',
                  'required'    => true,
                  'searchable'  => true,
                  'clearable'   => false,
                  {{-- task-select wants an id => label map, not the list shape the
                       component publishes. See task-6-report.md section 2.1. --}}
                  'options'     => collect($itemOptions)->pluck('name', 'id')->toArray(),
                  'preselected' => $item['item_id'] ?? null,
                ], key("order-item-{$index}-{$pickerEpoch}"))

                {{-- The posted id is the trusted value; the picker only tells the
                     component about it. --}}
                <input type="hidden"
                  name="item_group[{{ $index }}][item_id]"
                  value="{{ $item['item_id'] ?? '' }}">

                {{-- Item name is always derived from the selected item (or free-text
                     before selection). Stored as hidden since the dropdown is the source
                     of truth for all users. --}}
                <input type="hidden" name="item_group[{{ $index }}][item]" value="{{ $item['item'] }}">
              </div>
              {{-- item is required by OrderStoreRequest. Both the picker branch and the
                   free-text branch post it, so the message renders either way. --}}
              @error('item_group.'.$index.'.item')
                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
              @enderror
              @error('item_group.'.$index.'.item_id')
                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
              @enderror
            </td>

            {{-- Description, with nested breakdown rows --}}
            <td style="vertical-align: top;">
              <input type="hidden" name="item_group[{{ $index }}][id]" value="{{ $item['id'] ?? '' }}">

              <input type="text"
                name="item_group[{{ $index }}][description]"
                class="form-control"
                wire:model.live="items.{{ $index }}.description"
                value="{{ $item['description'] }}"
                placeholder="Enter description.."
                required>
              @error('item_group.'.$index.'.description')
                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
              @enderror

              <table>
                <tbody>
                  @foreach ($item['breakdowns'] as $bIndex => $breakdown)
                    <tr wire:key="break-{{ $index }}-{{ $bIndex }}-{{ $pickerEpoch }}">
                      <td>
                        <input type="hidden"
                          name="item_group[{{ $index }}][breakdowns][{{ $bIndex }}][id]"
                          value="{{ $breakdown['id'] ?? '' }}">
                        <input type="text"
                          name="item_group[{{ $index }}][breakdowns][{{ $bIndex }}][description]"
                          class="form-control form-control-sm"
                          style="width: 100%"
                          wire:model.live="items.{{ $index }}.breakdowns.{{ $bIndex }}.description"
                          value="{{ $breakdown['description'] ?? '' }}"
                          placeholder="description">
                      </td>
                      <td>
                        <input type="text"
                          name="item_group[{{ $index }}][breakdowns][{{ $bIndex }}][qty]"
                          class="form-control form-control-sm d-inline"
                          style="width: 100%"
                          wire:model.live="items.{{ $index }}.breakdowns.{{ $bIndex }}.qty"
                          value="{{ $breakdown['qty'] ?? '' }}"
                          placeholder="quantity">
                      </td>
                      <td class="text-center">
                        <a href="#" class="icon"
                          wire:click.prevent="removeBreakRow({{ $index }}, {{ $bIndex }})">
                          <i class="ti ti-trash text-danger"></i>
                        </a>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>

              <a href="#" wire:click.prevent="addBreakRow({{ $index }})" data-cy="particulars-add-breakdown">
                <small>Add Breakdown</small>
              </a>
            </td>

            {{-- Quantity: wire:model.blur, mirroring Unit Cost below.

                 wire:model.live sent a request per keystroke and the morph
                 wrote the server-parsed value back into the input mid-typing:
                 "1." returns as "1", deleting the decimal point and any digit
                 typed before the response landed. Alpine recalc() updates the
                 subtotal live from the DOM; the server owns the value on
                 blur/submit. --}}
            <td style="vertical-align: top;">
              <input type="number"
                name="item_group[{{ $index }}][quantity]"
                class="form-control qty-input"
                wire:model.blur="items.{{ $index }}.quantity"
                placeholder="Quantity"
                step="0.01"
                min="0.01"
                required
                x-on:input="recalc()"
                x-on:blur="recalc()">
              @error('item_group.'.$index.'.quantity')
                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
              @enderror
            </td>

            {{-- Unit Cost: the display string is all the browser supplies.

                     wire:model.blur -- the server only reads on blur/submit; no live
                     round-trip while typing. x-mask:dynamic is inert (see comment below);
                     parseMoney() strips commas server-side.

                     Alpine recalc() reads the raw value (commas stripped) from this
                     input and the quantity input, computes subtotal, and updates the
                     subtotal display instantly -- zero round-trips. --}}
            <td style="vertical-align: top;">
              <div class="input-group">
                <span class="input-group-text" style="height: 36px; background-color: transparent;">
                  {{ getCurrencySymbol() }}
                </span>
                <input type="text"
                  name="item_group[{{ $index }}][unit_cost_display]"
                  class="form-control input-right-radius cost-input"
                  x-mask:dynamic="$money($input)"
                  wire:model.blur="items.{{ $index }}.unit_cost_display"
                  placeholder="0.00"
                  inputmode="decimal"
                  required
                  x-on:input="recalc()"
                  x-on:blur="recalc()">
              </div>
              @error('item_group.'.$index.'.unit_cost_display')
                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
              @enderror
            </td>

            {{-- Subtotal: display only. Never posted; the server derives it.
                 Initial value from server; Alpine recalc() updates it live. --}}
            <td style="vertical-align: top;">
              <h4 class="mt-2 text-end subtotal-display" x-text="formatSubtotal(subtotal)">{{ number_format($item['subtotal'] ?? 0, 2, '.', ',') }}</h4>
            </td>

            {{-- Actions --}}
            <td style="vertical-align: top;">
              <button type="button"
                class="btn btn-icon btn-ghost-danger delete_row"
                wire:key="row-remove-{{ $index }}-{{ $pickerEpoch }}"
                data-bs-toggle="modal"
                data-bs-target="#modal-order-item-delete"
                data-index="{{ $index }}"
                data-cy="particulars-remove-row">
                <i class="ti ti-trash icon"></i>
              </button>
            </td>
          </tr>
        @endforeach
      </tbody>

      <tfoot>
        <tr>
          <td colspan="4" class="text-end">Total Amount:</td>
          <td class="text-end">
            <h4 style="border-bottom-style: double;" data-cy="particulars-total">{{ number_format($total, 2, '.', ',') }}</h4>
          </td>
          <td></td>
        </tr>
      </tfoot>
    </table>
  </div>

  {{-- Staged delete. Nothing is destroyed until the surrounding form is saved:
       confirming only dispatches an event that unsets the row from component
       state. --}}
  <div class="modal modal-blur fade" id="modal-order-item-delete" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-danger"></div>
        <div class="modal-body text-center py-4">
          <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24"
               viewBox="0 0 24 24" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" />
            <path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" />
          </svg>
          <h3>Are you sure to delete this item?</h3>
          <div class="text-muted">The line is removed when you save this order. Until then nothing is lost.</div>
          <input type="hidden" class="order-item-delete-index">
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col">
                <a href="#" class="btn w-100" data-bs-dismiss="modal">No, cancel!</a>
              </div>
              <div class="col">
                <a href="#" id="order-item-delete-confirm" class="btn btn-danger w-100" data-bs-dismiss="modal">Yes!</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@can('list product-items')
<script>
  document.addEventListener('livewire:init', function () {
    // Route the shared task-select event to this row. The name filter is what
    // stops the component reacting to organization_branch_id, customer_id and
    // project_id, which are task-select instances too.
    Livewire.on('taskSelectChanged', function (payload) {
      const data = Array.isArray(payload) ? payload[0] : payload;
      const match = /^order_item_select_(\d+)$/.exec(data.name ?? '');
      if (! match) return;

      @this.call('selectOrderItem', match[1], data.value);
    });

    document.addEventListener('click', function (event) {
      const trigger = event.target.closest('.delete_row');
      if (trigger) {
        document.querySelectorAll('.order-item-delete-index').forEach(function (input) {
          input.value = trigger.dataset.index;
        });
      }

      if (event.target.closest('#order-item-delete-confirm')) {
        const index = document.querySelector('.order-item-delete-index')?.value;
        if (index !== undefined && index !== '') {
          @this.call('removeOrderRow', index);
        }
      }
    });
  });

  // Alpine component for client-side subtotal calculation.
  // Runs entirely in browser -- zero Livewire round-trips while typing.
  // Server still owns authoritative calculation on blur/submit.
  function orderItemRow(index, initialQty, initialCostDisplay, initialSubtotal) {
    return {
      index,
      qty: parseFloat(initialQty) || 0,
      costDisplay: initialCostDisplay || '',
      subtotal: parseFloat(initialSubtotal.replace(/,/g, '')) || 0,

      init() {
        // Watch for Livewire updates to qty/cost from server (e.g. item pick)
        this.$watch('qty', () => this.recalc());
        this.$watch('costDisplay', () => this.recalc());

        // Listen for server-side item selection to trigger recalc.
        // Livewire dispatches browser events on window; listen on document.
        const handler = (e) => {
          if (e.detail?.index === this.index) this.recalc();
        };
        document.addEventListener('orderItemUpdated', handler);
        // Clean up when element is removed (row deleted)
        this.$root._orderItemHandler = handler;
      },

      destroy() {
        if (this.$root._orderItemHandler) {
          document.removeEventListener('orderItemUpdated', this.$root._orderItemHandler);
        }
      },

      // Parse "1,250.00" -> 1250.00
      parseRaw(val) {
        if (!val) return 0;
        return parseFloat(val.toString().replace(/,/g, '')) || 0;
      },

      // Format 1250 -> "1,250.00"
      format(n) {
        return n.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
      },

      recalc() {
        const qtyEl = this.$root.querySelector('.qty-input');
        const costEl = this.$root.querySelector('.cost-input');

        if (qtyEl) this.qty = this.parseRaw(qtyEl.value);
        if (costEl) this.costDisplay = costEl.value;

        const rawCost = this.parseRaw(this.costDisplay);
        this.subtotal = this.qty * rawCost;

        // Update the display element
        const displayEl = this.$root.querySelector('.subtotal-display');
        if (displayEl) displayEl.textContent = this.format(this.subtotal);

        // Also update the grand total
        this.updateGrandTotal();
      },

      formatSubtotal(val) {
        return this.format(val);
      },

      updateGrandTotal() {
        // Sum all subtotal-display elements on the page
        let grand = 0;
        document.querySelectorAll('.subtotal-display').forEach(el => {
          grand += this.parseRaw(el.textContent);
        });
        const grandEl = document.querySelector('[data-cy="particulars-total"]');
        if (grandEl) grandEl.textContent = this.format(grand);
      },
    };
  }
</script>
@endcan