<div>
  <div class="form-floating mb-3">
    <select 
      class="form-control"
      name="{{ $name }}"
      id="select-period"
      wire:ignore
      x-data 
      x-init="$el.addEventListener('change', e => Livewire.dispatch('periodChanged', { value: e.target.value }))"
    >
      @foreach ($options as $key => $label)
        <option value="{{ $key }}" @selected($selected === $key)>
          {{ $label }}
        </option>
      @endforeach
    </select>
    <label for="select-period">{{ $label_name ?? 'Period' }}</label>
  </div>
</div>
