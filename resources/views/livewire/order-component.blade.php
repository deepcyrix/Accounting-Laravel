
<div class="container">
  <div class="row">
    <div class="col"></div>
    <div class="col-10">
      <div class="card" style="border:none;">
        <div class="d-flex variants-option">
          <a href="#" class="btn btn-sm-new-variation btn-outline-primary me-2 new-order" wire:click.prevent="addrowDefault">
            <!-- Download SVG icon from http://tabler-icons.io/i/brand-facebook -->
            <i class="ti ti-plus"></i> New Order Item
          </a>
          @can('list product-items')
            <a class="btn btn-sm-new-variation btn-outline-primary" href="{{ route(userside(). '.product-items.index') }}" target="_blank">Manage Product Items
            </a>
          @endcan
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
                  @can('list product-items')
                    {{-- @if($orderId == null) --}}
                    <td>
                      <div class="grow-wrap">
                        {{-- <input class="description form-control" wire:model.live="itemArray.{{ $itemIndex }}.item" value="{{ $item['item'] }}" placeholder="Enter item.." required> --}}
                        <div wire:ignore>
                        <select name="item" class="productselect form-select form-control mt-1" required
                        data-index="{{ $itemIndex }}">
                          <option value="" selected disabled>Select Item</option>
                          @foreach ($options as $id => $text)
                            <option value="{{ $text->id }}" {{ $text->id == $item['item_id'] ? 'selected' : '' }}
                              data-code="{{ $text->code }}">
                              {{ $text->name }}
                            </option>
                          @endforeach
                        </select>
                        @include('_partials.validation', [
                          'invalid' => 'Select Item'
                        ])
                        </div>
                        <input type="hidden" name="itemText" class="itemText"
                        wire:model.live="itemArray.{{ $itemIndex }}.item">
                        <input type="hidden" name="item_id" class="item_id"
                        wire:model.live="itemArray.{{ $itemIndex }}.item_id">
                      </div>
                    </td>
                    {{-- @else
                      <td>
                        <div class="grow-wrap">
                          <input class="description form-control" wire:model.live="itemArray.{{ $itemIndex }}.item" value="{{ $item['item'] }}" placeholder="Enter item.." required>
                          @include('_partials.validation', [
                          'invalid' => 'Enter Item',
                        ])
                        </div>
                      </td>
                    @endif --}}
                  @endcan
                  @cannot('list product-items')
                    <td>
                      <div class="grow-wrap">
                        <input class="description form-control" wire:model="itemArray.{{ $itemIndex }}.item" value="{{ $item['item'] }}" placeholder="Enter item.." required>
                        @include('_partials.validation', [
                        'invalid' => 'Enter Item',
                      ])
                      </div>
                    </td>
                  @endcannot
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
                    <input type="number" class="form-control" wire:model.blur="itemArray.{{ $itemIndex }}.quantity" value="{{ $item['quantity']}}" placeholder="Quantity" required min="1">
                    @include('_partials.validation', [
                      'invalid' => 'Enter Quantity',
                    ])
                  </td>
                  <td>
                    <div class="input-group">
                      <span class="input-group-text" style="height: 36px; background-color: transparent;">
                      {{ getCurrencySymbol() }}
                      </span>

                      {{-- <input class="form-control input-right-radius"
                             placeholder="0.00" required
                             wire:model="itemArray.{{ $itemIndex }}.unit_cost"/> --}}
                      <input x-mask:dynamic="$money($input)"
                        class="form-control input-right-radius"
                        placeholder="0.00" required
                        wire:model.blur="itemArray.{{ $itemIndex }}.unit_cost_display" value="{{ $item['unit_cost'] }}"
                        id="unit_cost_display{{ $itemIndex }}"
                      >
                      {{-- <input class="maskedInput form-control input-right-radius"
                      data-hidden-input="unit_cost" placeholder="0.00" required
                      wire:model.blur="itemArray.{{ $itemIndex }}.unit_cost_display" value="{{ $item['unit_cost'] }}"
                      id="unit_cost_display{{ $itemIndex }}"
                      /> --}}
                      {{-- <input type="hidden" id="unit_cost" name="unit_cost"
                      wire:model.blur="itemArray.{{ $itemIndex }}.unit_cost"
                      value="{{ $item['unit_cost'] }}" /> --}}
                      @include('_partials.validation', [
                        'invalid' => 'Enter Unit Cost',
                      ])
                    </div>
                  </td>
                  <td>
                    <input type="hidden" value="{{ $item['subtotal'] }}">
                    <h4 class="mt-2 text-end">{{ number_format($item['subtotal'],2,'.',',') ?? 0 }} </h4>
                  </td>
                  <td>
                    <button data-bs-toggle="modal" data-bs-target="#modal-repeater-delete" class="btn btn-icon btn-ghost-danger delete_modal" type="button"
                    data-item_index="{{ $itemIndex }}">
                      <i class="ti ti-trash icon"></i>
                    </button>
                  </td>
                </tr>
              @endforeach

              <div class="modal modal-blur fade" id="modal-repeater-delete" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
                    <div class="modal-content">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="modal-status bg-danger"></div>
                    <div class="modal-body text-center py-4">
                        <input type="hidden" class="hidden_index">
                        <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
                        <h3>Are you sure to delete this item?</h3>
                        @if(isset($msg))
                        <div class="text-muted">{{ $msg }}</div>
                        @else
                        <div class="text-muted">This can never be undone.</div>

                        @endif
                    </div>
                    <div class="modal-footer">
                        <div class="w-100">
                        <div class="row">
                            <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                                No, cancel!
                            </a></div>
                            <div class="col"><a
                              href="#" id="repeater-delete" class="btn btn-danger w-100 repeater-delete" data-bs-dismiss="modal">
                                Yes!
                            </a></div>
                        </div>
                        </div>
                    </div>
                    </div>
                </div>
              </div>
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
  $(document).ready(function() {
    const optionFormat = (item) => {
      if (!item.id) {
          return item.text;
      }
      var code = $(item.element).data('code');

      var template = `
        <div class="d-flex align-items-center">
          <div class="d-flex flex-column">
            <span class="fs-4 fw-bold lh-1">${item.text}</span>
            <span class="badge badge-pill bg-primary text-capitalize fs-6 mt-1">${code}</span>
          </div>
        </div>
      `;
      return $(template);
    }

    function customMatcher(params, data) {
        if ($.trim(params.term) === '') {
            return data;
        }

        if (data.text.toLowerCase().includes(params.term.toLowerCase()) ||
            $(data.element).data('code').toLowerCase().includes(params.term.toLowerCase())) {
            return data;
        }

        return null;
    }

    $('.productselect').select2({
      // dropdownAutoWidth: true,
      // templateSelection: optionFormat,
      // templateResult: optionFormat,
      // matcher: customMatcher 
    });
    @can('list product-items')
      $(document).on('change', '.productselect', function(){
        var item_id = $(this).val();
        var index = $(this).data('index');
        Livewire.dispatch('product-item', {id: item_id, index: index});
      });

      // document.addEventListener('livewire:init', function () {
      //   Livewire.on('select-initialized', function () {
      //       $('.productselect').select2({
      //           dropdownAutoWidth: true,
      //           width: '100%',
      //       });
      //   });
      //   //FIRST VARIANT: Manually trigger input event for maskedInput
      //   Livewire.on('fetch_input', function (index) {
      //     var inputElement = $('#unit_cost_display' + index);
      //       if (inputElement) {
      //         inputElement.trigger('input');
      //       }
      //   });
      // });
    @endcan

    $(document).on('click', '.new-order', function() {
      setTimeout(function() {
        $('.productselect').select2({
          dropdownAutoWidth: true,
          templateSelection: optionFormat,
          templateResult: optionFormat,
        });
          Livewire.on('fetch_input', function (index) {
            var inputElement = $('#unit_cost_display' + index);
            if (inputElement) {
              inputElement.trigger('input');
            }
          });
      }, 1000);
    });

    $(document).on('click', '.delete_modal', function() {
      var itemIndex = $(this).data('item_index');
      $('#modal-repeater-delete').modal('show');
      $('#repeater-delete').attr('data-item_index', itemIndex);
      $('.hidden_index').val(itemIndex);
    });

    $(document).on('click', '#repeater-delete', function() {
      var itemIndex = $('.hidden_index').val();
      Livewire.dispatch('remove-item', {index: itemIndex});
    });
  });
</script>
@endpush
