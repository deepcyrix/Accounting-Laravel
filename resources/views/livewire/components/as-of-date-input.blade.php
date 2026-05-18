<div class="mb-3" x-data="{
    value: $wire.entangle('value')
}">
    <div class="input-group">
        {{-- Left button — triggers the native date picker --}}
        <button
            class="btn btn-outline-secondary"
            type="button"
            onclick="document.getElementById('{{ $name }}_date').showPicker()"
            title="Open calendar">
            <i class="ti ti-calendar"></i>
        </button>

        {{-- Native date input with floating label --}}
        <div class="form-floating flex-grow-1 position-relative">
            <input
                type="date"
                name="{{ $name }}"
                id="{{ $name }}_date"
                class="form-control no-native-icon"
                x-model="value"
                @change="$wire.setValue($event.target.value)"
            >
            <label for="{{ $name }}_date">{{ $label_name }}</label>

            {{-- Clear button - shows only when there's a value --}}
            <template x-if="value">
                <button
                    type="button"
                    class="btn btn-sm btn-link position-absolute end-0 top-50 translate-middle-y me-2"
                    style="z-index: 10; color: inherit;"
                    @click.stop="$wire.clear()"
                    title="Clear"
                >
                    <i class="ti ti-x"></i>
                </button>
            </template>
        </div>
    </div>
    <style>
        /* Remove the native calendar icon */
        .no-native-icon::-webkit-calendar-picker-indicator {
            display: none !important;
            -webkit-appearance: none !important;
        }

        /* For Firefox */
        .no-native-icon {
            appearance: none;
            -moz-appearance: none;
        }
    </style>
</div>
