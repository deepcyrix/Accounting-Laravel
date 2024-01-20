
<div class="container">
  <div class="row">
    <div class="col"></div>
    <div class="col-10">
      <div class="card" style="border:none;">
        <div class="d-flex variants-option">
          <a href="#" class="btn btn-sm-new-variation btn-outline-primary" wire:click.prevent="addrowDefault">
            <!-- Download SVG icon from http://tabler-icons.io/i/brand-facebook -->
            <i class="ti ti-plus"></i> New Order Item
          </a>
        </div>
        <div class="con">
          <table class="table">
            <thead>
              <th style="background: #fff; color: #206bc4;">Item</th>
              <th style="background: #fff; color: #206bc4;">Description</th>
              <th style="background: #fff; color: #206bc4;">Quantity</th>
              <th style="background: #fff; color: #206bc4;">Unit Cost</th>
              <th style="background: #fff; color: #206bc4;">Subtotal</th>
              <th style="background: #fff; color: #206bc4;" width='10%'>Actions</th>
            </thead>
            <tbody wire:sortable="updateOrder" class="repeater">
              @foreach($itemArray as $itemIndex => $item)
                <tr class="default-pos" wire:key="{{ $itemIndex }}" valign="top">
                  <td>
                    <div class="grow-wrap">
                      <input class="description form-control" wire:model="itemArray.{{ $itemIndex }}.item" value="{{ $item['item'] }}" placeholder="Enter item.." required>
                      @include('_partials.validation', [
                      'invalid' => 'Enter Item',
                    ])
                    </div>
                  </td>
                  <td>
                    <div class="grow-wrap">
                      <input class="description form-control" wire:model="itemArray.{{ $itemIndex }}.description" value="{{ $item['description'] }}" placeholder="Enter description.." required>
                      @include('_partials.validation', [
                        'invalid' => 'Enter Description',
                      ])
                      <table>
                        <tbody>
                          @foreach ($item['breakdowns'] as $breakIndex => $break)
                            <tr>
                              <td>
                                <input placeholder="description"
                                class="form-control form-control-sm" style="width: 100%"
                                wire:model="itemArray.{{ $itemIndex }}.breakdowns.{{ $breakIndex }}.brk_desc" value="{{ $break['brk_desc'] }}" required/>
                                @include('_partials.validation', [
                                  'invalid' => 'Enter Description',
                                ])
                              </td>
                              <td>
                                <input type="text" placeholder="quantity"
                                class="form-control form-control-sm d-inline" style="width: 100%"
                                wire:model="itemArray.{{ $itemIndex }}.breakdowns.{{ $breakIndex }}.brk_qty"
                                value="{{ $break['brk_qty'] }}" required
                                />
                                @include('_partials.validation', [
                                  'invalid' => 'Enter Quantity',
                                ])
                              </td>
                              <td class="text-center">
                                <a class="icon" href="#" wire:click.prevent="removeBreakRow({{ $itemIndex }}, {{ $breakIndex }})"><i class="ti ti-trash text-danger"></i></a>
                              </td>
                            </tr>
                          @endforeach
                        </tbody>
                      </table>
                      <a href='#' wire:click.prevent="addBreakRow({{ $itemIndex }})"><small>Add Breakdown</small></a>
                    </div>
                  </td>
                  <td>
                    <input type="number" class="form-control" wire:model="itemArray.{{ $itemIndex }}.quantity" value="{{ $item['quantity']}}" placeholder="Quantity" required min="1">
                    @include('_partials.validation', [
                      'invalid' => 'Enter Quantity',
                    ])
                  </td>
                  <td>
                    <div class="input-group">
                      <span class="input-group-text" style="height: 36px; background-color: transparent;">
                      &#8369;
                      </span>
                      <input class="maskedInput form-control input-rigth-radius"
                      data-hidden-input="unit_cost" placeholder="0.00" required
                      wire:model="itemArray.{{ $itemIndex }}.unit_cost_display" value="{{ $item['unit_cost'] }}"
                      oninput="check(this)"
                      />
                      <input type="hidden" id="unit_cost" name="unit_cost"
                      wire:model="itemArray.{{ $itemIndex }}.unit_cost"
                      value="{{ $item['unit_cost'] }}" />
                      @include('_partials.validation', [
                        'invalid' => 'Enter Unit Cost',
                      ])
                    </div>
                    {{-- <input type="text" class="form-control" wire:model="itemArray.{{ $itemIndex }}.unit_cost" value="{{ $item['unit_cost'] }}"> --}}
                  </td>
                  <td>
                    <input type="hidden" value="{{ $item['subtotal'] }}">
                    <h4 class="mt-2 text-end">{{ number_format($item['subtotal'],2,'.',',') ?? 0 }} </h4>
                    {{-- <input type="text" class="form-control" value="{{ $item['subtotal'] }}" readonly> --}}
                  </td>
                  <td>
                    <button wire:click.prevent="removeItem({{ $itemIndex }})" class="btn btn-icon btn-ghost-danger" type="button">
                      <i class="ti ti-trash icon"></i>
                    </button>
                    {{-- <button class="btn-drag">
                    <i class="ti ti-menu-2 icon"></i>
                    </button> --}}
                  </td>
                </tr>
              @endforeach
              {{-- <tr>
                <td colspan="4" style="text-align: right; padding-right:5em;">
                  <span style="color: rgb(42, 91, 152); font-size: 20px;">Total: <span>{{ $total }}</span></span>
                </td>
              </tr> --}}
            </tbody>
            <tfoot>
              <td colspan="4" class="text-end">Total Amount:</td>
              <td class="text-end">
                <h4 style="border-bottom-style: double;">{{ number_format($total, 2, '.', ',') }}</h4>
                <input type="hidden" name="total_amount" id="total_amount" value="{{ $total }}">
              </td>
              <td></td>
            </tfoot>
          </table>
        </div>
        <input type="hidden" name="so_lines" value="{{ json_encode($itemArray) }}">
      </div>
    </div>
    <div class="col"></div>
  </div>
</div>

@push('scripts')
<script>
  function check(input) {
    if (input.value == 0) {
      input.setCustomValidity('The number must not be zero.');
    } else {
      // input is fine -- reset the error message
      input.setCustomValidity('');
    }
  }
</script>
@endpush

