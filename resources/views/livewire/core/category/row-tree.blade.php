<div class="card">
  <div class="card-body">
    <!-- Accordion trigger and details -->
    <div class="d-flex justify-content-between">

      <div class="d-flex justify-content-center p-1">
        <div class="pe-3">
          @if ($childrens->isNotEmpty())
            <button class="accordion-button d-flex align-items-center p-0 border-0 bg-transparent shadow-none collapsed"
              type="button"
              data-bs-toggle="collapse"
              data-bs-target="#collapse-{{ $category->code }}"
              aria-expanded="true"
              style="box-shadow: none !important;">
            </button>
          @endif
        </div>

        <div>
          <span class="badge badge-outline text-capitalize fw-normal fs-5" style="color: {{ $category->color }}">
            {{ $category->name }}
          </span>
        </div>
      </div>
      

      <div>
        <span class="text-muted small flex-grow-1 text-center">
          {!! nl2br($category->description) !!}
        </span>
      </div>

      <div>
        <!-- Dropdown inside the accordion button -->
        <div class="dropdown ms-2">
          <a href="#" class="text-muted" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="ti ti-dots-vertical icon"></i>
          </a>
          <div class="dropdown-menu dropdown-menu-end">
            <a 
              href="#" 
              class="dropdown-item update-record"
              data-id="{{ encrypt($category->id) }}"
              data-url="{{ route('portal.categories.update', encrypt($category->id)) }}"
              data-bs-toggle="modal" 
              data-bs-target="#modal-category-form"
              >
              <i class="ti ti-pencil"></i> Edit
            </a>
            <a href="#" 
              class="dropdown-item text-danger delete-btn"
              data-url="{{ route('portal.categories.destroy', encrypt($category->id)) }}"
              data-bs-toggle="modal" 
              data-bs-target="#entity-delete"
              >
              <i class="ti ti-trash"></i> Delete
            </a>
          </div>
        </div>
      </div>

    </div>
  </div>

  <div id="collapse-{{ $category->code }}" class="accordion-collapse collapse">
    <div class="accordion-body pt-0">
      @if ($childrens->isNotEmpty())
        @foreach ($childrens as $child)
          @livewire('core.category.row-tree', [
            'category' =>  $child,
            // 'all-categories' => $allCategories ,
            'level' =>  $level + 1 ,
            'key' => $child->id,
          ])
        @endforeach
      @endif
    </div>
  </div>

</div>

@push('scripts')
@endpush
