@php
  $isDisabled = in_array($category->id, $this->disabledCategoryIds);
@endphp

<div 
  @if (!$isDisabled)
    wire:click="attachCategory({{ $category->id }})"
  @endif
  class="list-group-item d-flex justify-content-between align-items-start px-2 py-1 hover-bg-light"
  style="cursor: {{ $isDisabled ? 'not-allowed' : 'pointer' }}; opacity: {{ $isDisabled ? 0.5 : 1 }}"
>
  <div>
    <strong 
      class="badge badge-outline text-capitalize fw-normal fs-5" 
      style="color: {{ $category->color }}; margin-left: {{ $depth * 12 }}px"
    >
      {{ $category->name }}
    </strong>
    @if ($category->description)
      <div class="text-muted small mt-1">{{ $category->description }}</div>
    @endif
  </div>

  @if (in_array($category->id, $attachedCategoryIds ?? []))
    <i class="ti ti-check text-success"></i>
  @endif
</div>

@if ($category->childrens && $category->childrens->isNotEmpty())
  @foreach ($category->childrens as $child)
    @include('livewire.core.category.components.attach-category-option', [
        'category' => $child,
        'depth' => $depth + 1
    ])
  @endforeach
@endif
