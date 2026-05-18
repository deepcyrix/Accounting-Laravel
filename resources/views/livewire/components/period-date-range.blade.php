<div class="mb-3 position-relative" x-data="{
    open: false,
    startDate: $wire.entangle('start_date'),
    endDate: $wire.entangle('end_date')
}" @click.away="open = false">

    {{-- Trigger Input with Custom Styling --}}
    <div class="form-floating">
        <input
            type="text"
            id="{{ $name }}"
            class="form-control"
            style="background-color: transparent; cursor: pointer; caret-color: transparent;"
            value="{{ $value }}"
            placeholder=" "
            readonly
            @click="open = !open"
        >
        <label for="{{ $name }}">{{ $label_name }}</label>

        @if($value)
            <button
                type="button"
                class="btn btn-sm btn-link position-absolute end-0 top-50 translate-middle-y me-2"
                style="z-index: 10; color: inherit;"
                wire:click="clear"
                @click.stop
                title="Clear"
            >
                <i class="ti ti-x"></i>
            </button>
        @endif
    </div>

    {{-- Dropdown Panel --}}
    <div
        x-show="open"
        x-cloak
        x-transition
        class="border rounded shadow-sm p-3 bg-white"
        style="position: absolute; z-index: 1000; width: 100%; top: calc(100% + 4px); left: 0;"
    >
        {{-- Custom Native Date Inputs --}}
        <div class="d-flex flex-column gap-2 mb-3">
            {{-- From Date --}}
            <div class="input-group input-group-sm">
                <button
                    class="btn btn-outline-secondary"
                    type="button"
                    onclick="document.getElementById('{{ $name }}_start').showPicker()"
                    title="Open calendar for start date">
                    <i class="ti ti-calendar"></i>
                </button>
                <div class="form-floating flex-grow-1 position-relative">
                    <input
                        type="date"
                        id="{{ $name }}_start"
                        class="form-control no-native-icon"
                        x-model="startDate"
                        :max="endDate || ''"
                        @change="$wire.setStartDate($event.target.value)"
                    >
                    <label for="{{ $name }}_start">From</label>

                    {{-- Clear start date button --}}
                    <template x-if="startDate">
                        <button
                            type="button"
                            class="btn btn-sm btn-link position-absolute end-0 top-50 translate-middle-y me-2"
                            style="z-index: 10; color: inherit;"
                            @click.stop="startDate = ''; $wire.setStartDate('')"
                            title="Clear start date"
                        >
                            <i class="ti ti-x"></i>
                        </button>
                    </template>
                </div>
            </div>

            {{-- To Date --}}
            <div class="input-group input-group-sm">
                <button
                    class="btn btn-outline-secondary"
                    type="button"
                    onclick="document.getElementById('{{ $name }}_end').showPicker()"
                    title="Open calendar for end date">
                    <i class="ti ti-calendar"></i>
                </button>
                <div class="form-floating flex-grow-1 position-relative">
                    <input
                        type="date"
                        id="{{ $name }}_end"
                        class="form-control no-native-icon"
                        x-model="endDate"
                        :min="startDate || ''"
                        @change="$wire.setEndDate($event.target.value)"
                    >
                    <label for="{{ $name }}_end">To</label>

                    {{-- Clear end date button --}}
                    <template x-if="endDate">
                        <button
                            type="button"
                            class="btn btn-sm btn-link position-absolute end-0 top-50 translate-middle-y me-2"
                            style="z-index: 10; color: inherit;"
                            @click.stop="endDate = ''; $wire.setEndDate('')"
                            title="Clear end date"
                        >
                            <i class="ti ti-x"></i>
                        </button>
                    </template>
                </div>
            </div>
        </div>

        <hr class="my-2">

        {{-- Quick Select Buttons --}}
        <div class="d-flex flex-wrap gap-1">
            @foreach([
                'today'        => 'Today',
                'yesterday'    => 'Yesterday',
                'this_week'    => 'This Week',
                'last_week'    => 'Last Week',
                'this_month'   => 'This Month',
                'last_month'   => 'Last Month',
                'this_quarter' => 'This Quarter',
                'last_quarter' => 'Last Quarter',
                'this_year'    => 'This Year',
                'last_year'    => 'Last Year',
            ] as $key => $label)
                <button
                    type="button"
                    class="btn btn-sm btn-outline-secondary"
                    wire:click="setPeriod('{{ $key }}')"
                    @click="open = false"
                >
                    {{ $label }}
                </button>
            @endforeach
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

