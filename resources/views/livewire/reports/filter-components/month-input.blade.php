<div>
    <div class="form-floating mb-3">
        <input
            id="{{ $name }}"
            type="month"
            name="{{ $name }}"
            class="form-control"
            value="{{ request()->get($name, now()->format('Y-m')) }}"
        />
        <label for="{{ $name }}">{{ $label_name }}</label>
    </div>
</div>
