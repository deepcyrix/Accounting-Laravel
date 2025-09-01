@php
  $isDisabled = in_array($category->code, $this->disabledCategoryCodes);
@endphp

<div 
  class="list-group-item" 
  style="margin-left: {{ $depth * 12 }}px; cursor: {{ $isDisabled ? 'not-allowed' : 'pointer' }}; opacity: {{ $isDisabled ? 0.5 : 1 }}">
  <label class="d-flex align-items-center gap-2" style="cursor: pointer;">
    <input 
      type="checkbox" 
      class="form-check-input"
      wire:click="toggleCategory('{{ $category->code }}')"
      @checked(in_array($category->code, $selectedCategories))
      @disabled(in_array($category->code, $this->disabledCategoryCodes))
    >
    <span class="badge badge-outline text-capitalize fw-normal fs-5" 
    style="color: {{ $category->color }};">
      {{ $category->name }}
    </span>
  </label>
</div>

@if ($category->childrens && $category->childrens->isNotEmpty())
  @foreach ($category->childrens as $child)
    @include('livewire.core.category.forms.partials.category-checkbox', [
      'category' => $child,
      'depth' => $depth + 1,
    ])
  @endforeach
@endif
