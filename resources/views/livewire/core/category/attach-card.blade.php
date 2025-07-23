
<div>

  <div class="card border-0 mb-3 shadow-sm">
    <div class="card-body row m-1">
      <div class="col-12">

        <!-- Header with Label and Settings Dropdown -->
        <div class="d-flex justify-content-between align-items-center mb-2">
          <div class="form-label mb-0">Categories</div>

          <!-- Trigger Dropdown via Settings -->
          <div x-data="{ open: false }" class="position-relative">
            <a href="#" @click.prevent="open = !open" class="text-muted">
              <i class="ti ti-settings icon"></i>
            </a>

            <!-- Dropdown Panel -->
            <div 
              x-show="open" 
              x-cloak
              @click.away="open = false"
              class="dropdown-menu show p-2 shadow-sm mt-2"
              style="width: 300px; max-height: 350px; overflow-y: auto; position: absolute; right: 0; z-index: 999;"
            >
              <strong class="px-2">Apply categories</strong>

              <!-- Filter Input -->
              <input type="text" class="form-control form-control-sm my-2 mt-2" placeholder="Filter categories..." wire:model.live="search">

              <!-- Category List -->
              <div class="list-group list-group-flush">
                @foreach ($categories as $category)
                  @include('livewire.core.category.components.attach-category-option', [
                      'category' => $category,
                      'depth' => 0
                  ])
                @endforeach
                {{-- @foreach ($categories as $category)
                  <div
                    wire:click="attachCategory({{ $category->id }})"
                    class="list-group-item d-flex justify-content-between align-items-start px-2 py-1 hover-bg-light" 
                    style="cursor: pointer;">
                    <div>
                      <strong class="badge badge-pill me-2 mt-1" style="background-color: {{ $category->color }}">
                        {{ $category->name }}
                      </strong>
                      <div class="text-muted small mt-3">{{ $category->description }}</div>
                    </div>
                    <!-- Checked if attach to module -->
                    @if (in_array($category->id, $attachedCategoryIds ?? []))
                      <i class="ti ti-check text-success"></i>
                    @endif
                  </div>
                @endforeach --}}
              </div>

              <hr class="my-2">
              @can('create categories')
              <div 
                class="text-center text-muted fs-4 border-top bg-white"
                style="position: sticky; bottom: 0; padding: 0.5rem;">
                  <a href="{{ route('core.categories.index') }}" class="text-muted small d-block text-center">
                    Edit categories
                  </a>
              </div>
                
              @endcan
            </div>
          </div>
        </div>

        <!-- Selected Category Pills -->
        <div class="d-flex flex-wrap gap-2">
          @forelse ($attachedCategories as $category)
            <span 
              class="badge badge-pill me-2 d-flex align-items-center fs-4" 
              style="background-color: {{ $category['color'] }};"
            >
              <span class="me-1 y-1">{{ $category['name'] }}</span>
              <i class="ti ti-x" 
                wire:click="attachCategory({{ $category['id'] }})"
                style="cursor: pointer;"></i>
            </span>
          @empty
            <span class="text-muted fs-5">
              <i>
                No Categories
              </i>
            </span>
          @endforelse
        </div>

      </div>
    </div>
  </div>


</div>