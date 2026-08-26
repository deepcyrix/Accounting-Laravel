<div class="d-flex">
    @if (!empty($categoryGroups))
        {{-- <label class="fs-5 ms-2 me-3">Categories:</label> --}}
        <div class="col">
            @foreach ($categoryGroups as $categoryGroup)
              <div class="fw-bold" style="color: {{ $categoryGroup['parent']->color }};">
                {{ $categoryGroup['parent']->name }}
              </div>
              <div class="ms-3">
                @foreach ($categoryGroup['children'] as $childCategory)
                  <span class="badge badge-outline" style="color: {{ $childCategory->color }};">
                    <div>
                      {{ $childCategory->name }}
                    </div>
                  </span>
                @endforeach
              </div>
            @endforeach
        </div>
    @endif
</div>
