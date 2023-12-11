
<div class="container">
  <div class="row">
    <div class="col-12">
      <div class="card" style="border:none;">
        <div class="con">
          <table class="table">
            <thead>
              <th style="background: #fff; color: #206bc4;">Item</th>
              <th style="background: #fff; color: #206bc4;">Description</th>
              <th style="background: #fff; color: #206bc4;">Project Contract Amount</th>
              <th style="background: #fff; color: #206bc4;">Percentage</th>
              <th style="background: #fff; color: #206bc4;" class="text-end">Subtotal</th>
              {{-- <th style="background: #fff; color: #206bc4;">Subtotal</th> --}}
              {{-- <th class="text-center" style="background: #fff; color: #206bc4;" width='10%'>Actions</th> --}}
            </thead>
            <tbody wire:sortable="updateOrder" class="repeater">
              @foreach($itemArray as $itemIndex => $item)
                <tr class="default-pos" wire:key="{{ $itemIndex }}" valign="top">
                  <td>
                    {{-- <div class="grow-wrap">
                      <input class="description form-control" wire:model.live="itemArray.{{ $itemIndex }}.item" value="{{ $item['item'] }}">
                    </div> --}}
                    <div wire:ignore>
                      <select name="item" class="serviceselect form-control mt-1"
                      wire:model.live="itemArray.{{ $itemIndex }}.itemText"
                      wire:change="autoFill({{ $itemIndex }})">
                        <option value="" selected disabled>Select Item</option>
                      </select>
                    </div>
                    <input type="hidden" name="itemText" class="itemText"
                    wire:model.live="itemArray.{{ $itemIndex }}.item">
                    <select name="vat_type" id="vat_type" class="form-control mt-2 vat_type"
                    wire:model.live="itemArray.{{ $itemIndex }}.vat_type"
                    {{-- wire:change="autoFill({{ $itemIndex }})" --}}
                    >
                      <option value="" selected disabled>Select VAT Type</option>
                      <option value="VATable">VAT Sales</option>
                      <option value="VAT Zero_Rated">Zero Rated</option>
                      <option value="VAT Exempt">VAT Exempt</option>
                      <option value="Non VAT">Non VAT</option>
                    </select>
                  </td>
                  <td>
                    <div class="grow-wrap">
                      <input class="description form-control" wire:model.live="itemArray.{{ $itemIndex }}.description" value="{{ $item['description'] }}">
                      <table>
                        <tbody>
                          @foreach ($item['breakdowns'] as $breakIndex => $break)
                            <tr>
                              <td>
                                <input placeholder="description"
                                class="form-control form-control-sm d-inline" style="width: 100%"
                                wire:model.live="itemArray.{{ $itemIndex }}.breakdowns.{{ $breakIndex }}.brk_desc" value="{{ $break['brk_desc'] }}"/>
                              </td>
                              <td>
                                <input type="text" placeholder="quantity"
                                class="form-control form-control-sm d-inline" style="width: 100%"
                                wire:model.live="itemArray.{{ $itemIndex }}.breakdowns.{{ $breakIndex }}.brk_qty"
                                value="{{ $break['brk_qty'] }}"
                                />
                              </td>
                              <td class="text-center">
                                <a class="icon" href="#" wire:click.prevent="removeBreakRow({{ $itemIndex }}, {{ $breakIndex }})"><i class="ti ti-trash text-danger"></i></a>
                              </td>
                            </tr>
                          @endforeach
                        </tbody>
                      </table>
                      <a href='#' wire:click.prevent="addBreakRow({{ $itemIndex }})">Add Breakdown</a>
                    </div>
                  </td>
                  <td>
                    <div class="input-icon">
                      <span class="input-icon-addon" style="width:10px">
                        ₱
                      </span>
                      <input class="maskedInput form-control" id="project_amt"
                      wire:model.live="itemArray.{{ $itemIndex }}.amount" value="{{ $item['amount']}}"
                      readonly />
                      {{-- <input type="hidden" id="project_amt" name="amount" /> --}}
                    </div>
                    {{-- <input type="number" class="form-control" wire:model.live="itemArray.{{ $itemIndex }}.amount" value="{{ $item['amount']}}" readonly> --}}
                  </td>
                  <td>
                    <select id="termSelect" class="form-control termSelect"
                    wire:model.live="itemArray.{{ $itemIndex }}.percentage"
                    wire:change="autoFill({{ $itemIndex }})"
                    readonly>
                      <!-- dynamic elements -->
                      <option value="" disabled selected>Select %</option>
                      @foreach ($termArray as $index => $term)
                        @php
                          $prefix = 'PB';
                          if ($index === 0) {
                            $prefix = 'DP';
                          } else if ($index === count($termArray) - 1) {
                              $prefix = 'FB';
                          }
                          if ($prefix === 'PB') {
                            $prefix = "PB".($index + 1);
                          }
                        @endphp
                        <option value="{{ $term->id }}"
                        {{ $term->invoice_id !== null ? "disabled" : "" }}>
                          {{ $prefix . ": ". $term->percentage."%" }}
                        </option>
                      @endforeach
                    </select>
                  </td>
                  <td>
                    <div class="input-icon">
                      <span class="input-icon-addon" style="width:10px">
                        ₱
                      </span>
                      <input class="unitcost form-control"
                      wire:model.live="itemArray.{{ $itemIndex }}.unit_cost_display" readonly/>
                      <input type="hidden" class="unitcost" id="unitCost" name="amount"
                      wire:model.live="itemArray.{{ $itemIndex }}.unit_cost" />
                    </div>
                    <i id="vat-sales-info"><small><i class="ti ti-info-circle"></i> ExVAT.</small></i>
                  </td>
                  {{-- <td>
                    <button wire:click.prevent="removeItem({{ $itemIndex }})" class="btn btn-icon btn-ghost-danger" type="button">
                      <i class="ti ti-trash icon"></i>
                    </button>
                  </td> --}}
                </tr>
              @endforeach
            </tbody>
            {{-- <tfoot>
              <td colspan="4" class="text-end">Total Amount:</td>
              <td class="text-end">
                <h4 style="border-bottom-style: double;">{{ number_format($total, 2, '.', ',') }}</h4>
                <input type="hidden" name="total_amount" id="total_amount" value="{{ $total }}">
              </td>
              <td></td>
            </tfoot> --}}
          </table>
        </div>
        <input type="hidden" name="invLines" value="{{ json_encode($itemArray) }}">
        {{-- <div class="d-flex variants-option">
          <a href="#" class="btn btn-sm-new-variation btn-outline-primary" wire:click.prevent="addrowDefault">
            <!-- Download SVG icon from http://tabler-icons.io/i/brand-facebook -->
            <i class="ti ti-square-rounded-plus icon"></i>
            New Line
          </a>
        </div> --}}

      </div>
    </div>
  </div>
</div>


@push('scripts')
<script>
  document.addEventListener('livewire:init', function () {
    $('.serviceselect').select2().on('change.serviceselect', function (e) {
        let index = $(this).closest('tr').index();
        let value = $(this).val();
        @this.set("itemArray." + index + ".itemText", value);
        @this.call('autoFill', index);
    });
  });
</script>

@endpush
