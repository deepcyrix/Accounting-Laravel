<div>
  <table class="table table-bordered align-middle" id="journalRepeater">
    <thead class="table-light">
      <tr>
        <th class="dtheader" style="width: 45%">Account</th>
        @if ($hasCustomer)
          <th class="dtheader" style="width: 25%">Customer</th>
        @elseif ($hasVendor)
          <th class="dtheader" style="width: 25%">Vendor</th>
        @endif
        {{-- <th class="dtheader" style="width: 20%">Remarks</th> --}}
        <th class="dtheader" 
          @if ($hasCustomer || $hasVendor)
          style="width: 15%"
          @else
          style="width: 22.5%"
          @endif
          >
          Debit
        </th>
        <th class="dtheader"
          @if ($hasCustomer || $hasVendor) 
          style="width: 15%"
          @else
          style="width: 22.5%"
          @endif
          >
          Credit
        </th>
        <th style="width: 10%" class="dtheader text-center">Action</th>
      </tr>
    </thead>

    <tbody>
      @foreach ($itemArray as $itemIndex => $item)
        <tr>
          <td>
            <input type="hidden" name="journal_lines[{{ $loop->iteration }}][particular_id]" value="{{ $item['id'] ?? '' }}">
            <div wire:ignore>
              <select 
                class="form-select itemselect" 
                name="journal_lines[{{ $loop->iteration }}][account_id]"
                required>
                <option value="">Select Account</option>
                @foreach ($account_options as $option)
                  <option value="{{ $option['value'] }}" {{ $option['value'] == $item['account_id'] ? 'selected' : '' }}>
                    {{ $option['label'] }}
                  </option>
                @endforeach
              </select>
              @include('_partials.validation', [])
            </div>
          </td>
          <!-- Customer/Vendor -->
          @if ($hasCustomer || $hasVendor)
          <td>
            @if ($hasVendor)
              <div wire:ignore>
                <select 
                  class="form-select itemselect"
                  name="journal_lines[{{ $loop->iteration }}][relate_id]" 
                  required
                  >
                  <option value="" selected disabled>Select Vendor</option>
                  <option value="na-selected"
                    {{ $item['relate_id'] == 'na-selected' ? 'selected' : '' }}>
                    (None)
                  </option>
                  @foreach ($vendor_options as $option)
                    <option value="{{ $option['value'] }}"
                      {{ $option['value'] == $item['relate_id'] ? 'selected' : ( $option['value'] == ($model?->payee_id ?? $model->vendor_id) && $item['relate_id'] == null ? 'selected' : '') }}>
                      {{ $option['label'] }}
                    </option>
                  @endforeach
                </select>
                @include('_partials.validation', [])
              </div>
            @endif
            @if ($hasCustomer)
              <div wire:ignore>
                <select 
                  class="form-select itemselect"
                  name="journal_lines[{{ $loop->iteration }}][relate_id]" 
                  required
                  >
                  <option value="" selected disabled>Select Customer</option>
                  <option value="na-selected"
                    {{ $item['relate_id'] == 'na-selected' ? 'selected' : '' }}>
                    (None)
                  </option>
                  @foreach ($customer_options as $option)
                    <option value="{{ $option['value'] }}"
                      {{ $option['value'] == $item['relate_id'] ? 'selected' : ( $option['value'] == $model->customer_id && $item['relate_id'] == null ? 'selected' : '') }}>
                      {{ $option['label'] }}
                    </option>
                  @endforeach
                </select>
                @include('_partials.validation', [])
              </div>
            @endif
          </td>
          @endif
          <!-- Debit -->
          <td>
            <input 
              x-mask:dynamic="$money($input)"
              name="journal_lines[{{ $loop->iteration }}][debit]"
              class="form-control debit" 
              placeholder="0.00" 
              min="0"
              wire:model.blur="itemArray.{{ $itemIndex }}.debit" value="{{ $item['debit'] }}"
              @if(!empty($item['credit'])) readonly @endif
              @if(empty($item['credit'])) required @endif>
              @include('_partials.validation', [])
          </td>
          <!-- Credit -->
          <td>
            <input 
              x-mask:dynamic="$money($input)"
              class="form-control credit" 
              name="journal_lines[{{ $loop->iteration }}][credit]"
              placeholder="0.00" 
              min="0"
              wire:model.blur="itemArray.{{ $itemIndex }}.credit" value="{{ $item['credit'] }}"
              @if(!empty($item['debit'])) readonly @endif
              @if(empty($item['debit'])) required @endif>
              @include('_partials.validation', [])
          </td>
          <!-- Action -->
          <td class="text-center">
            {{-- @if (!$loop->first && $loop->iteration != 2) --}}
            @if (count($itemArray) > 2)
              <a href="#" class="btn btn-outline-danger remove-row" 
                wire:click.prevent="removeItem({{ $itemIndex }})"
                data-item_index="{{ $itemIndex }}">
                <i class="ti ti-trash"></i>
              </a>
            @endif
          </td>
        </tr>
      @endforeach
    </tbody>

    
    <tfoot>
      <tr>
        <td colspan="5">
          <button type="button" class="btn btn-outline-primary new-item" id="addRow" wire:click.prevent="addrowDefault">
            <i class="ti ti-plus"></i> Add Line
          </button>
        </td>
      </tr>

      <tr class="table-light">
        <td colspan="2" class="text-end total-field">Total:</td>
        <td>
          <input 
            class="form-control text-end total-field" 
            id="totalDebit" 
            name="total_debit"
            value="{{ number_format($total_debit, 2, '.', ',') }}" 
            readonly>
        </td>
        <td>
          <input 
            class="form-control text-end total-field" 
            id="totalCredit" 
            name="total_credit"
            value="{{ number_format($total_credit, 2, '.', ',') }}" 
            readonly>
        </td>
        <td></td>
      </tr>

      @if ($total_debit !== $total_credit)
        <tr>
          <td colspan="5">
            <div class="alert alert-warning mt-2 mb-0 p-2 text-center">
              ⚠️ The total debit and total credit should be equal.
            </div>
          </td>
        </tr>
      @endif
    </tfoot>
  </table>
</div>

@push('scripts')
  <script>
    $('.itemselect').select2({
      dropdownAutoWidth: true,
    });

    $(document).on('click', '.new-item', function() {
      setTimeout(function() {
        $('.itemselect').select2({
          dropdownAutoWidth: true,
        })
      }, 500)
    });
  </script>
@endpush
