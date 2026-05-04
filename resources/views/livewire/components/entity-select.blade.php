<div class="mb-3">
    <div class="form-floating">
        <select name="{{ $name }}"
                id="{{ $name }}"
                class="form-select"
                wire:model.live="selectedValue"
                data-display-column="{{ $displayColumn }}">
            <option value="">-- Select {{ $label_name }} --</option>
            @foreach($displayValues as $item)
                <option value="{{ $item['id'] }}">{{ $item['label'] }}</option>
            @endforeach
        </select>
        <label for="{{ $name }}">
            {{ $label_name }}
            @if(!empty($valueColumn))
                <span class="small text-muted ms-2">
                    <i class="ti ti-info-circle"></i>
                    Showing:
                    @foreach($valueColumn as $field => $condition)
                        @if(!$loop->first) and @endif
                        {{ $field }} = "{{ $condition }}"
                    @endforeach
                </span>
            @endif
        </label>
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
