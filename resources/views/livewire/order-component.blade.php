
<div class="container">
  <div class="row">
    <div class="col-12">
      <div class="card" style="border:none;">
        <div class="con">
          <table class="table">
            <thead>
              <th></th>
              <th>Item</th>
              <th>Description</th>
              <th>Quantity</th>
              <th>Unit Cost</th>
              <th style="text-align: right; padding-right:5em;">Subtotal</th>
            </thead>
            <tbody wire:sortable="updateOrder">
              @foreach($itemArray as $itemIndex => $item)
                <tr class="default-pos" wire:key="{{ $itemIndex }}" valign="top">
                  <td>
                    <div style="display: flex; flex-direction: column; justify-content: center;">
                        <button class="btn btn-icon btn-ghost-danger" type="button" wire:click.prevent="removeItem({{ $itemIndex }})">
                          <i class="ti ti-trash icon"></i>
                        </button>
                        {{-- <button class="btn-drag">
                        <i class="ti ti-menu-2 icon"></i>
                        </button> --}}
                    </div>
                  </td>
                  <td>
                    <div class="grow-wrap">
                      <input class="description form-control" wire:model="itemArray.{{ $itemIndex }}.item" value="{{ $item['item'] }}">
                    </div>
                  </td>
                  <td>
                    <div class="grow-wrap">
                      <input class="description form-control" wire:model="itemArray.{{ $itemIndex }}.description" value="{{ $item['description'] }}">
                      <table>
                        <tbody>
                          @foreach ($item['breakdowns'] as $breakIndex => $break)
                            <tr>
                              <td>
                                <input placeholder="description"
                                class="form-control form-control-sm d-inline" style="width: 100%"
                                wire:model="itemArray.{{ $itemIndex }}.breakdowns.{{ $breakIndex }}.brk_desc" value="{{ $break['brk_desc'] }}"/>
                              </td>
                              <td>
                                <input type="text" placeholder="quantity"
                                class="form-control form-control-sm d-inline" style="width: 100%"
                                wire:model="itemArray.{{ $itemIndex }}.breakdowns.{{ $breakIndex }}.brk_qty"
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
                    <input type="text" class="form-control" wire:model="itemArray.{{ $itemIndex }}.quantity" value="{{ $item['quantity']}}">
                  </td>
                  <td>
                    <input type="text" class="form-control" wire:model="itemArray.{{ $itemIndex }}.unit_cost" value="{{ $item['unit_cost'] }}">
                  </td>
                  <td>
                    <input type="text" class="form-control" value="{{ $item['subtotal'] }}" readonly>
                  </td>
                </tr>
              @endforeach
              <tr>
                <td colspan="12" style="text-align: right; padding-right:5em;">
                  <span style="color: rgb(32,107,196); font-size: 20px;">Total: <span>{{ $total }}</span></span>
                  <input type="hidden" name="total_amount" id="total_amount" value="{{ $total }}">
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <input type="hidden" name="so_lines" value="{{ json_encode($itemArray) }}">
        <div class="d-flex variants-option">
          <a href="#" class="btn btn-sm-new-variation btn-outline-primary" wire:click.prevent="addrowDefault">
            <!-- Download SVG icon from http://tabler-icons.io/i/brand-facebook -->
            <i class="ti ti-square-rounded-plus icon"></i>
            New Line
          </a>
        </div>

      </div>
    </div>
  </div>
</div>




