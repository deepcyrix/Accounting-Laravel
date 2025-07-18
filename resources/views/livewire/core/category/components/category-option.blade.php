<!-- THIS COMPONENT DOES NOT HAVE CLASS -->

@foreach ($categories as $category)
  <option value="{{ $category->id }}" @selected((old('parent_id') ?? $selectedParentId ?? null) == $category->id)>
    {!! str_repeat('-', $depth) !!} {{ $category->name }}
  </option>

  @if ($category->childrens->isNotEmpty())
    @include('livewire.core.category.components.category-option', [
        'categories' => $category->children,
        'depth' => $depth + 1,
        'selectedParentId' => $selectedParentId ?? null,
    ])
  @endif
@endforeach
