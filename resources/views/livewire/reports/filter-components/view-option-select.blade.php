<div>
  <div class="form-floating mb-3">
    <select class="form-control" name="{{ $name }}" id="">
      @foreach ($options as $key => $label)
        <option value="{{ $key }}" @selected($selected === $key)>
          {{ $label }}
        </option>
      @endforeach
    </select>
    <label for="floating-input">{{ ucfirst($label_name) }}</label>
  </div>
</div>
