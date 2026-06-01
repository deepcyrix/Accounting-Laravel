<div class="mb-3">
    {{-- @livewire('task-select', [
        'name'        => $name,
        'label'       => $label_name . (!empty($valueColumnBadge)
            ? ' <span class="small text-muted ms-1"><i class="ti ti-info-circle"></i> ' . $valueColumnBadge . '</span>'
            : ''),
        'options'     => collect($displayValues)
                            ->mapWithKeys(fn ($item) => [(string) $item['id'] => $item['label']])
                            ->toArray(),
        'selected'    => $selectedValue,
        'placeholder' => '-- Select ' . $label_name . ' --',
        'searchable'  => true,
        'clearable'   => true,
        'allowClear'  => true,
    ], key('entity-select-' . $name)) --}}

    <div class="mb-3" wire:ignore>
      <div class="form-floating">
          <select name="{{ $name }}"
                  id="{{ $name }}"
                  class="form-select entity_select2"
                  {{-- wire:model.live="selectedValue" --}}
                  data-display-column="{{ $displayColumn }}">
              <option value="" disabled selected>-- Select {{ $label_name }} --</option>
              @foreach($displayValues as $item)
                <option value="{{ $item['id'] }}"
                @if((string)$item['id'] === (string)$selectedValue) selected @endif>
                  {{ $item['label'] }}
                </option>
              @endforeach
          </select>
          @if($selectedValue)
              <button type="button"
                      class="btn btn-sm btn-link position-absolute end-0 top-50 translate-middle-y me-3"
                      style="z-index: 10; color: black;"
                      wire:click="resetSelection"
                      title="Clear filter">
                  <i class="ti ti-x"></i>
              </button>
          @endif
      </div>
    </div>
</div>

@push('scripts')
  <script>
    function initEntitySelect() {
        $('.entity_select2').select2({
            dropdownParent: $('#filtercanvas'),
            width: '100%',
            // placeholder: '-- Select {{ $label_name }} --',
            allowClear: true,
        });

        $('.entity_select2').off('change').on('change', function () {
            @this.set('selectedValue', $(this).val());
        });
    }

    initEntitySelect();

    Livewire.hook('morph.updated', () => {
        initEntitySelect();
    });
  </script>
@endpush