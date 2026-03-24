<div>
  {{-- <div wire:loading> 
    <div class="position-absolute top-50 start-50 translate-middle" id="select-loader">
      <div class="spinner-border" role="status"></div>
    </div>
  </div> --}}


  <div>
    <!-- Preview -->
    <div class="mb-3 d-flex justify-content-center">
      <span class="badge badge-outline text-capitalize fw-normal fs-5" style="color: {{ $color }}; padding: 6px 12px;">
        {{ $name ?: 'Category preview' }}
      </span>
    </div>

    {{-- <div class="mb-3">
      <label class="form-label required">Code</label>
      <input type="text" 
        class="form-control @error('user_code') is-invalid @enderror" 
        name="user_code"
        maxlength="20"
        wire:model.live="user_code" 
        placeholder="Code"
        required>
      @error('name') <small class="text-danger">{{ $message }}</small> @enderror
    </div> --}}

    <div class="mb-3">
      <label class="form-label required">Name</label>
      <input type="text" 
        class="form-control @error('name') is-invalid @enderror" 
        name="name"
        maxlength="30"
        wire:model.live="name" 
        placeholder="Category name"
        required>
      @error('name') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
      <label class="form-label">Description</label>
      <textarea class="form-control @error('description') is-invalid @enderror" name="description" wire:model="description" placeholder="Optionally add a description"></textarea>
      @error('description') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
      <label class="form-check form-switch">
        <input 
          class="form-check-input" 
          type="checkbox" 
          wire:model.live="hasParent"
        >
        <span class="form-check-label">Has Parent Category</span>
      </label>
    </div>

    <div class="mb-3">
      <label class="form-label">Parent Category</label>
      <select class="form-control select2" name="parent_id" id="parent_id" wire:model="parent_id" @disabled(!$hasParent)>
        <option value="" disabled {{ $parent_id === '' ? 'selected' : '' }}>Select Parent Category</option>
          @include('livewire.core.category.components.category-option', [
            'categories' => $categories,
            'depth' => 0,
            'selectedParentId' => $parent_id ?? null
          ])
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label required">Color</label>
      <div class="d-flex flex-wrap gap-2">
        @foreach([
          '#206bc4', '#4299e1', '#4263eb', '#ae3ec9', '#d6336c',
          '#d63a3a', '#f76605', '#f59f00', '#74b816', '#2fb444',
          '#0da678', '#16a2b8', '#616875', '#1f2a3d'
        ] as $preset)
          <button 
            type="button" 
            class="border-0 rounded-circle" 
            style="width: 32px; height: 32px; background-color: {{ $preset }};"
            wire:click="$set('color', '{{ $preset }}')"
            title="{{ $preset }}"
          >
            @if($color === $preset)
              <span class="visually-hidden">Selected</span>
            @endif
          </button>
        @endforeach
        <input type="hidden" name="color" value="{{ $color }}">
      </div>
      <small class="form-text text-muted">Choose one of the preset colors</small>
    </div>
  </div>
</div>

@script
<script>
  $wire.on('init_select2', (value) => {
    let parent = value[0].parent_id;
    $('#parent_id').val(value[0].parent_id).trigger('change');
  });
</script>
@endscript