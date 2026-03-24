<div class="card-body p-0">
  <div class="table-responsive">
    <table class="table card-table table-responsive table-hover table-vcenter text-nowrap">
      <thead class="table-light">
        <tr>
          <th class="dtheader">
            <input class="form-check-input align-middle checkAll me-3 my-0" type="checkbox" aria-label="Select all records">
            Category Name
          </th>
          <th class="dtheader">Code</th>
          <th class="dtheader">Description</th>
          <th class="dtheader text-center">Action</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($categories as $category)
          <tr>
            <!-- Category Name -->
            <td>
              <div class="d-flex align-items-center">
                
                <input 
                  class="form-check-input me-3" 
                  type="checkbox" 
                  aria-label="Select row" 
                  value="{{ $category->id }}"
                >

                <div>
                  <div class="fw-semibold">
                    <span class="badge badge-outline text-capitalize fw-normal fs-5" style="color: {{ $category->color }}">
                      {{ $category->name }}
                    </span>
                  </div>

                  @php
                    $path = $category->ancestors->pluck('name')->implode(' > ');
                  @endphp

                  @if($path)
                    <div class="text-muted small">{{ $path }}</div>
                  @endif
                </div>

              </div>
            </td>

            <!-- Code -->
            <td>{{ $category->user_code }}</td>
            
            <!-- Description -->
            <td>{{ $category->description }}</td>
            <!-- Action -->
            <td class="text-center">
              @canany(['delete categories', 'update categories'])
                <div class="dropdown ms-2">
                  <a href="#" class="text-muted" data-bs-toggle="dropdown">
                    <i class="ti ti-dots-vertical icon"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-end">
                    @can('update categories')
                      <a href="#" 
                        class="dropdown-item update-record"
                        data-bs-toggle="modal" 
                        data-bs-target="#modal-category-form"
                        data-id="{{ encrypt($category->id) }}"
                          data-url="{{ route('portal.categories.update', encrypt($category->id)) }}"
                        >
                        <i class="ti ti-pencil"></i> Edit
                      </a>
                    @endcan
                    @can('delete categories')
                      <a href="#"
                        class="dropdown-item text-danger delete-btn"
                        data-bs-toggle="modal"
                        data-bs-target="#entity-delete"
                        data-url="{{ route('portal.categories.destroy', encrypt($category->id)) }}"
                        >
                        <i class="ti ti-trash"></i> Delete
                      </a>
                    @endcan
                  </div>
                </div>
              @endcanany
              
            </td>
          </tr>
        @empty
        <tr>
          <td colspan="6">
            @include('_partials.empty-state')
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="px-3">
    {!! $categories->appends(request()->input())->render() !!}
  </div>
</div>