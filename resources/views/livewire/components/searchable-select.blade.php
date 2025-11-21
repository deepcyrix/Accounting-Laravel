<div
    x-data="{
        open: false,
        search: '',
        selected: @entangle('selected'),
        disabled: @entangle('disabled'),
        name: '{{ $name ?? 'custom_select' }}',
        get filteredOptions() {
            return {{ json_encode($options) }}.filter(option =>
                option.label.toLowerCase().includes(this.search.toLowerCase())
            )
        },
        selectOption(value) {
            if (this.disabled) return;
            this.selected = value;
            this.open = false;
        }
    }"
    class="position-relative"
>
    <!-- Selected Box -->
    <div
        class="form-select d-flex align-items-center justify-content-between"
        :class="{ 'bg-light text-muted': disabled, 'pe-none': disabled, 'cursor-not-allowed': disabled }"
        role="button"
        @click="if (!disabled) open = !open"
        style="user-select: none;"
    >
        <span x-text="selected
          ? {{ json_encode($options) }}.find(o => o.value === selected)?.label
          : '{{ $placeholder }}'"></span>
        <input 
          type="text" 
          x-model="selected" 
          :name="name" 
          class="d-none" 
          readonly
        >
        {{-- <i class="ti ti-chevron-down" :class="{ 'opacity-50': disabled }"></i> --}}
    </div>

    <!-- Dropdown -->
    <div
        x-show="open"
        @click.outside="open = false"
        x-transition
        class="card mt-1 position-absolute w-100 shadow-sm zindex-10"
        style="
            top: 100%;
            left: 0;
            z-index: 1055; /* Higher than most modals */
            max-height: 250px;
            overflow-y: auto;
            background: white;
        "
    >
        <div class="card-body p-2">
            <!-- Search Box -->
            <input
                type="text"
                class="form-control mb-2"
                placeholder="Search..."
                x-model="search"
                x-bind:disabled="disabled"
            >

            <!-- Options -->
            <template x-for="option in filteredOptions" :key="option.value">
                <div
                    class="dropdown-item d-flex justify-content-between align-items-center"
                    role="button"
                    @click="selectOption(option.value)"
                    :class="{ 'disabled text-muted': disabled }"
                >
                    <span x-text="option.label"></span>
                    <i class="ti ti-check text-primary" x-show="option.value === selected"></i>
                </div>
            </template>

            <div class="text-muted text-center small py-1" x-show="filteredOptions.length === 0">
                No results found
            </div>
        </div>
    </div>
</div>
