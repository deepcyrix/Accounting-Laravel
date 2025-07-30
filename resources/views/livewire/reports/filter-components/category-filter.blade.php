<div class="mb-3">
  <label class="form-label fw-bold">Categories</label>

  <div class="border rounded p-2">
    <input type="text" class="form-control form-control-sm mb-2" placeholder="Search categories..." wire:model.live="search">

    <div class="list-group list-group-flush" style="max-height: 300px; overflow-y: auto;">
      @foreach ($categories as $category)
        @include('livewire.reports.filter-components.partials.category-checkbox', [
          'category' => $category,
          'depth' => 0,
        ])
      @endforeach
    </div>
  </div>

  <!-- You can optionally add hidden inputs for form submission -->
  @foreach ($selectedCategories as $categoryId)
    <input type="hidden" name="categories[]" value="{{ $categoryId }}">
  @endforeach
</div>
