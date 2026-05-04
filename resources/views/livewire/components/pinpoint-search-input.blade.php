<div class="mb-3">
    <div class="input-group">
        <button class="btn btn-outline-secondary dropdown-toggle"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
                style="min-width: 100px;">
            @if($selectedType && isset($searchTypeOptions[$selectedType]))
                {{ $searchTypeOptions[$selectedType] }}
            @else
                Select Field
            @endif
        </button>
        <ul class="dropdown-menu">
            @foreach($searchTypeOptions as $value => $label)
                <li>
                    <a class="dropdown-item {{ $selectedType === $value ? 'active' : '' }}"
                      href="#"
                      wire:click.prevent="$set('selectedType', '{{ $value }}')">
                        {{ $label }}
                    </a>
                </li>
            @endforeach
        </ul>

        <span class="input-group-text">
            <i class="ti ti-search"></i>
        </span>

        <div class="form-floating flex-grow-1">
            <input type="text"
                  name="{{ $name }}_value"
                  id="{{ $name }}"
                  class="form-control"
                  placeholder="{{ $this->dynamicPlaceholder }}"
                  value="{{ $searchValue }}"
                  wire:model.live.debounce.{{ $debounce }}ms="searchValue"
                  autocomplete="off"
                  @if(!$selectedType) disabled @endif>
            <label for="{{ $name }}">{{ $this->dynamicPlaceholder }}</label>
        </div>

        @if($searchValue)
            <button class="btn btn-outline-secondary"
                    type="button"
                    wire:click="resetSearch"
                    title="Clear search">
                <i class="ti ti-x"></i>
            </button>
        @endif
    </div>

    @if($selectedType && $searchValue)
        <div class="small text-success mt-1 ms-1">
            <i class="ti ti-filter"></i>
            Filtering: {{ $searchTypeOptions[$selectedType] }} = "{{ $searchValue }}"
        </div>
    @endif
</div>
