<div class="mb-3">

  <div class="border rounded p-3">
    <input type="text" class="form-control form-control-md mb-2 p-2" placeholder="Search categories..." wire:model.live="search">

    <div class="list-group list-group-flush" style="max-height: 300px; overflow-y: auto;">
      @foreach ($categories as $category)
        @include('livewire.core.category.forms.partials.category-checkbox', [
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
