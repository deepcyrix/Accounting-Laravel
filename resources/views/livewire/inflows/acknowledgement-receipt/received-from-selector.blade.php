<div>
    <div class="mb-2">
        {{-- <label class="form-label fw-semibold">Received From</label> --}}
        @livewire('task-select', [
            'name'        => 'selectedOption',
            'label'       => 'Received From',
            'options'     => $options,
            'selected'    => $selectedOption,
            'searchable'  => true,
            'clearable'   => true,
            'allowClear'  => true,
            'placeholder' => 'Select customer or vendor...',
        ], key('received-from-select'))
    </div>

    <div>
        <input
            type="text"
            name="{{ $name }}"
            wire:model.live="value"
            value="{{ $value }}"
            class="form-control"
            placeholder="Enter sender name"
            @if($isLocked) readonly @endif
            required
        >
    </div>
</div>

<script>
    document.addEventListener('livewire:initialized', function () {
        Livewire.on('taskSelectChanged', function (payload) {
            const data = Array.isArray(payload) ? payload[0] : payload;
            if (!data || data.name !== 'selectedOption') {
                return;
            }

            @this.set('selectedOption', data.value ?? '');
        });
    });
</script>
