
<div>
  <div class="row">
    <div class="col-12">
      <div class="card" style="border:none;">
        <div class="d-flex variants-option">
          <a href="#" class="btn btn-sm-new-variation btn-outline-primary me-2 new-item" wire:click.prevent="addrowDefault">
            <!-- Download SVG icon from http://tabler-icons.io/i/brand-facebook -->
            <i class="ti ti-plus"></i> New Item
          </a>
          @include('_partials.error-alert')
        </div>
      </div>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table">
      <thead>
        <th style="background: #fff; color: #206bc4;">Item</th>
        <th style="background: #fff; color: #206bc4;">Description<x-req /></th>
        <th style="background: #fff; color: #206bc4;">Quantity<x-req /></th>
        <th style="background: #fff; color: #206bc4;">Unit Cost<x-req /></th>
        <th style="background: #fff; color: #206bc4;">Subtotal</th>
        <th style="background: #fff; color: #206bc4;" width='10%'>Actions</th>
      </thead>
      <tbody wire:sortable="updateOrder" class="repeater">
        @foreach($itemArray as $itemIndex => $item)
          <tr>
            <!-- Item -->
            <td>
              <div wire:ignore>
                <select name="item" class="itemselect form-select form-control mt-1" required
                  data-index="{{ $itemIndex }}">
                  <option value="" selected disabled>Select Item</option>
                  <option value="na-selected"
                    {{ $item['item'] == 'na-selected' ? 'selected' : '' }}>
                    (None)
                  </option>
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
            </td>
            <!-- Description -->
            <td>
              <input class="description form-control" wire:model="itemArray.{{ $itemIndex }}.description" value="{{ $item['description'] }}" placeholder="Enter description.." required>
              @include('_partials.validation', [
                'invalid' => 'Enter Description',
              ])
            </td>
            <!-- Quantity -->
            <td>
              <input type="number" class="form-control" wire:model.blur="itemArray.{{ $itemIndex }}.quantity" value="{{ $item['quantity']}}" placeholder="Quantity" required min="1">
              @include('_partials.validation', [
                'invalid' => 'Enter Quantity',
              ])
            </td>
            <!-- Unit Cost -->
            <td>
              <input 
                x-mask:dynamic="$money($input)"
                class="form-control input-right-radius"
                placeholder="0.00" required
                wire:model.blur="itemArray.{{ $itemIndex }}.unit_cost_display" value="{{ $item['unit_cost'] }}"
                id="unit_cost{{ $itemIndex }}"
              >
              @include('_partials.validation', [
                'invalid' => 'Enter Unit Cost',
              ])
            </td>
            <!-- Subtotal -->
            <td>
              <input type="hidden" name="total" value="{{ $item['subtotal'] }}">
              <h4 class="mt-2 text-end">{{ number_format($item['subtotal'],2,'.',',') ?? 0 }} </h4>
            </td>
            <!-- Actions -->
            <td>
              {{-- @if ($loop->first)
                <!-- No Delete Button -->
              @else --}}
                <button 
                {{-- data-bs-toggle="modal" 
                data-bs-target="#modal-repeater-delete"  --}}
                wire:click.prevent="removeItem({{ $itemIndex }})"
                class="btn btn-icon btn-ghost-danger delete_modal" type="button"
                data-item_index="{{ $itemIndex }}">
                  <i class="ti ti-trash icon"></i>
                </button>
              {{-- @endif --}}
              
            </td>
          </tr>
        @endforeach
      </tbody>
      <tfoot>
        <td colspan="4" class="text-end">Total Debit Amount:</td>
        <td class="text-end">
          <h4 style="border-bottom-style: double;">{{ number_format($total, 2, '.', ',') }}</h4>
          <input type="hidden" name="total_amount" id="total_amount" value="{{ $total }}">
        </td>
        <td></td>
      </tfoot>
    </table>
  </div>
  <input type="hidden" name="repeater_debit_items" value="{{ json_encode($itemArray) }}">
</div>

@push('scripts')
<script>
  $('.itemselect').select2({
    dropdownAutoWidth: true,
    // templateSelection: optionFormat,
    // templateResult: optionFormat,
    // matcher: customMatcher 
  });
  $(document).on('click', '.new-item', function() {
    setTimeout(function() {
      $('.itemselect').select2({
        dropdownAutoWidth: true,
        // templateSelection: optionFormat,
        // templateResult: optionFormat,
      });
      
      // Livewire.on('fetch_input', function (index) {
      //   console.log('trigger');
      //   var inputElement = $('#unit_cost' + index);
      //   if (inputElement) {
      //     inputElement.trigger('input');
      //   }
      // });
    }, 1000);
  });
  $(document).on('change', '.itemselect', function(){
    var item_id = $(this).val();
    var index = $(this).data('index');
    Livewire.dispatch('fetch-description', {id: item_id, index: index});
  });
</script>
@endpush

@script
<script>
  $wire.on('fetch_input', (index) => {
    var inputElement = $('#unit_cost' + index);
    if (inputElement) {
      inputElement.trigger('input');
    }
  });
</script>
@endscript
