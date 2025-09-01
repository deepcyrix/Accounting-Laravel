<div>
  <div class="form-floating mb-3">
    <select name="{{ $name }}" class="form-control" id="range-select-{{ $name }}">
      @foreach ($options as $key => $label)
        <option value="{{ $key }}" @selected($selected == $key)>
          {{ $label }}
        </option>
      @endforeach
    </select>
    <label for="range-select-{{ $name }}">{{ ucfirst($label_name) }}</label>
  </div>
</div>
