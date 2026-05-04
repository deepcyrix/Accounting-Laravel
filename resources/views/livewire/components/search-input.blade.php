<div class="mb-3">
    <div class="input-group">
        <span class="input-group-text">
            <i class="ti ti-search"></i>
        </span>
        <div class="form-floating flex-grow-1">
            <input type="text"
                  name="{{ $name }}"
                  id="{{ $name }}"
                  class="form-control"
                  placeholder="{{ $placeholder }}"
                  value="{{ $value }}"
                  wire:model.live.debounce.{{ $debounce }}ms="value"
                  autocomplete="off">
            <label for="{{ $name }}">{{ $placeholder }}</label>
        </div>
        @if($value)
            <button class="btn btn-outline-secondary"
                    type="button"
                    wire:click="resetSearch"
                    title="Clear search">
                <i class="ti ti-x"></i>
            </button>
        @endif
    </div>
</div>
