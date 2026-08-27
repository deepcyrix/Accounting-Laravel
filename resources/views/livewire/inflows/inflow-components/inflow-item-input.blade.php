{{-- AI-CONTEXT-NOTE:{"R":"Livewire view rendering the invoice items input rows for sales, service and progress billing invoices with item task-select wiring.","IDD":[{"?":"Item selection is driven by a global taskSelectChanged JS listener whitelisted to product_select_{index} names only, so unrelated selects (e.g. organization_branch_id) cannot trigger item methods"}],"A":[{"!!!":"App\\Livewire\\Inflows\\InflowComponents\\InflowItemInput","CRITICAL":"JS calls selectProductItem/selectServiceItem/selectProgressBillingItem on this component; renaming item select names or methods breaks row autofill"},{"!!":"portal/inflows service-invoices, sales-invoices, progress-billing-invoices create/edit views","Render this component"},{"!":"resources/views/_partials/displays/org-branch.blade.php","Its organization_branch_id task-select dispatches taskSelectChanged which this script must ignore"}],"AB":[{"?":"app/Livewire/TaskSelect.php","Dispatches taskSelectChanged payloads consumed here"}],"E":[{"!!!":"On Service Billing / Progress Billing Invoice create+edit, selecting a branch code must not throw an internal server error (selectServiceItem string index TypeError)"},{"!!":"Selecting a product/service/progress item still autofills quantity, unit cost, vat type and breakdowns"},{"!":"Add item / remove item still recalculate totals"},{"?":"Contract term wire:change still sets unit cost per percentage"}],"*":"Verify no console/Laravel log TypeError from InflowItemInput after any select changes"}} --}}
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

    <div class="table-responsive">
      <table class="table table-bordered mb-3">
        <thead>
          <tr>
            <th style="background: #fff; color: #206bc4;">Item</th>
            <th style="background: #fff; color: #206bc4;">Description</th>
            @if ($type !== 'progress_billing')
              <th style="background: #fff; color: #206bc4;">Quantity</th>
              <th style="background: #fff; color: #206bc4;">Amount</th>
            @endif
            @if ($type == 'progress_billing')
              <th style="background: #fff; color: #206bc4;">Project Contract Amount</th>
              <th style="background: #fff; color: #206bc4;">Contract Payment Terms</th>
            @endif
            <th style="background: #fff; color: #206bc4;">Discount</th>
            <th style="background: #fff; color: #206bc4;" class="text-end">Subtotal</th>
            <th style="background: #fff; color: #206bc4;" class="text-center">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($items as $index => $item)
          <tr>

            <!-- Item -->
            <td style="vertical-align: top;" data-label="Item">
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

            <!-- Description -->
            <td style="vertical-align: top;" data-label="Description">
              <textarea
                name="item_group[{{ $index }}][description]"
                class="form-control @if(isset($validationErrors['items.' . $index . '.description'])) is-invalid @endif"
                wire:model.live="items.{{ $index }}.description"
                rows="2"
                cols="40"
                placeholder="Enter item description.."
                data-cy="description"
                style="margin-bottom: 8px; resize: none;"></textarea>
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
                        <td style=" text-align: center;">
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

            <!-- Quantity/Project Amount -->
            @if ($type !== 'progress_billing')
              <td style="vertical-align: top;" data-label="Quantity">
                <input
                  type="text"
                  name="item_group[{{ $index }}][quantity]"
                  class="form-control comma_event @if(isset($validationErrors['items.' . $index . '.quantity'])) is-invalid @endif"
                  x-mask:dynamic="$money($input)"
                  wire:model.live="items.{{ $index }}.quantity"
                  placeholder="Quantity"
                  data-cy="quantity"
                  style="width: 100px;"
                  @if(!empty($item['discounts'])) readonly @endif
                  >
                @if(isset($validationErrors['items.' . $index . '.quantity']))
                  <div class="invalid-feedback d-block">{{ $validationErrors['items.' . $index . '.quantity'] }}</div>
                @endif
              </td>

              <!-- Amount -->
              <td style="vertical-align: top;" data-label="Amount">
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
                    style="flex: 1;"
                    @if(!empty($item['discounts'])) readonly @endif
                    >
                </div>
                @if(isset($validationErrors['items.' . $index . '.unit_cost']))
                  <div class="invalid-feedback d-block">{{ $validationErrors['items.' . $index . '.unit_cost'] }}</div>
                @endif
                <div style="margin-top: 4px;">
                  <i id="vat-sales-info">
                    <small>
                      <i class="ti ti-info-circle"></i>
                      If VAT type is VAT Sales,<br> include tax on amount.
                    </small>
                  </i>
                </div>
              </td>

              <!-- Discount -->
              <td data-label="Discount">
                <div class="d-flex flex-column gap-2">
                  <button
                    type="button"
                    class="btn btn-outline-secondary btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#discount-modal-{{ $index }}"
                    @if(($total[$index] ?? 0) <= 0) disabled @endif
                  >
                    Set discounts
                  </button>

                  @if(!empty($item['discounts']))

                    @foreach ($item['discounts'] as $dIndex => $discount )
                      <input type="hidden" name="item_group[{{ $index }}][discounts][{{ $dIndex }}][discount_name]" value="{{ $discount['discount_name'] }}">
                      <input type="hidden" name="item_group[{{ $index }}][discounts][{{ $dIndex }}][discount_type]" value="{{ $discount['discount_type'] }}">
                      <input type="hidden" name="item_group[{{ $index }}][discounts][{{ $dIndex }}][discount_amount]" value="{{ $discount['discount_amount'] }}">
                      <input type="hidden" name="item_group[{{ $index }}][discounts][{{ $dIndex }}][discount_value]" value="{{ $discount['discount_value'] }}">
                    @endforeach
                    <div class="d-flex flex-column gap-1 mt-1">
                      <div class="small d-flex gap-2 align-items-center text-truncate">
                        <span class="badge bg-light text-dark border">
                          Total Discount:
                        </span>
                        <span class="text-danger">
                          {{ number_format(array_sum(array_column($item['discounts'], 'discount_amount')), 2) }}
                        </span>
                      </div>
                    </div>
                  @endif
                  @if (!empty($item['discounts']))
                    <button
                      type="button"
                      class="btn btn-outline-danger btn-sm"
                      wire:click="removeItemDiscounts({{ $index }})"
                    >
                      Remove Discount
                    </button>
                  @endif
                </div>
              </td>

              <!-- Subtotal -->
              <td class="text-end" style="vertical-align: top; padding-top: 10px;" data-label="Subtotal">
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
              <td data-label="Project Contract Amount">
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
              <td data-label="Contract Payment Terms">
                <select
                  name="item_group[{{ $index }}][percentage]"
                  class="form-control termSelect"
                  wire:change="selectContractTerm({{ $index }}, $event.target.value)"
                  data-cy="term_select"
                  @if(!empty($item['discounts'])) disabled @endif>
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
                <input type="hidden" 
                  name="item_group[{{ $index }}][percentage]"
                  value="{{ $item['percentage'] ?? '' }}"
                  id="">
              </td>

              <!-- Discount -->
              <td class="text-end" style="vertical-align: top; padding-top: 10px;" data-label="Subtotal">
                <div class="d-flex flex-column gap-2">
                  <button
                    type="button"
                    class="btn btn-outline-secondary btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#discount-modal-{{ $index }}"
                    @if(($total[$index] ?? 0) <= 0) disabled @endif
                  >
                    Set discounts
                  </button>

                  @if(!empty($item['discounts']))

                    @foreach ($item['discounts'] as $dIndex => $discount )
                      <input type="hidden" name="item_group[{{ $index }}][discounts][{{ $dIndex }}][discount_name]" value="{{ $discount['discount_name'] }}">
                      <input type="hidden" name="item_group[{{ $index }}][discounts][{{ $dIndex }}][discount_type]" value="{{ $discount['discount_type'] }}">
                      <input type="hidden" name="item_group[{{ $index }}][discounts][{{ $dIndex }}][discount_amount]" value="{{ $discount['discount_amount'] }}">
                      <input type="hidden" name="item_group[{{ $index }}][discounts][{{ $dIndex }}][discount_value]" value="{{ $discount['discount_value'] }}">
                    @endforeach
                    <div class="d-flex flex-column gap-1 mt-1">
                      <div class="small d-flex gap-2 align-items-center text-truncate">
                        <span class="badge bg-light text-dark border">
                          Total Discount:
                        </span>
                        <span class="text-danger">
                          {{ number_format(array_sum(array_column($item['discounts'], 'discount_amount')), 2) }}
                        </span>
                      </div>
                    </div>
                  @endif
                  @if (!empty($item['discounts']))
                    <button
                      type="button"
                      class="btn btn-outline-danger btn-sm"
                      wire:click="removeItemDiscounts({{ $index }})"
                    >
                      Remove Discount
                    </button>
                  @endif
                </div>
              </td>

              <!-- Subtotal -->
              <td class="text-end" style="vertical-align: top; padding-top: 10px;" data-label="Subtotal">
                <div class="input-group" style="width: 170px;">
                  <span class="input-group-text" style="height: 36px; background-color: transparent; padding: 0 8px;">
                    {{ getCurrencySymbol() }}
                  </span>
                  <input
                    type="text"
                    name="item_group[{{ $index }}][subtotal]"
                    class="form-control comma_event input-right-radius @if(isset($validationErrors['items.' . $index . '.unit_cost'])) is-invalid @endif"
                    x-mask:dynamic="$money($input)"
                    wire:model.live="total.{{ $index }}"
                    placeholder="0.00"
                    style="flex: 1;"
                    readonly
                  >
                  <input type="hidden"
                    name="item_group[{{ $index }}][unit_cost]"
                    value="{{ $item['unit_cost'] ?? 0 }}"
                    >
                  <input type="hidden"
                    name="item_group[{{ $index }}][quantity]"
                    value="{{ $item['quantity'] ?? 0 }}">
                </div>
              </td>
            @endif

            <!-- Actions -->
            <td class="text-center" style="vertical-align: middle;" data-label="Actions">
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

      @php
        $hasActiveDiscounts = collect($items)->contains(fn ($item) => !empty($item['discounts']));
      @endphp

      @if ($hasActiveDiscounts)
        <div class="alert alert-warning small mt-3 mb-3">
          Discounts are currently applied to one or more items. Remove the discount from an item to enable editing its quantity or unit cost again.
        </div>
      @endif

      @foreach($items as $index => $item)
        @livewire('inflows.inflow-components.item-discount-modal', [
          'itemIndex' => $index,
          'discounts' => $item['discounts'] ?? [],
          'subtotal' => $item['totals'] ?? 0,
        ], key('item-discount-modal-'.$index.'-'.$taskSelectRefreshKey))
      @endforeach

    </div>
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
      // Only react to item row selects; ignore other selects on the page
      // (e.g. organization_branch_id, customer_id, project_id, tax_code_id).
      const match = /^product_select_(\d+)$/.exec(data.name ?? '');
      if (!match) return;

      handleSelectItem(match[1], data.value);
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
