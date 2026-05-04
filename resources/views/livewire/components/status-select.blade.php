<div class="mb-3">
    <div class="form-floating">
        <select name="{{ $name }}"
                id="{{ $name }}"
                class="form-select"
                wire:model.live="selected">
            @foreach($options as $value => $label)
                <option value="{{ $value }}">{{ $label }}</option>
            @endforeach
        </select>
        <label for="{{ $name }}">{{ $label_name }}</label>
    </div>
</div>
