<div>
  <div class="card">
    
    <div class="card-body">
      @forelse ($categories as $parent)
        @livewire('core.category.row-tree', [
          'category' => $parent ,
          // 'allCategories' => $categories,
          'level' => "0",
          'key' => $parent->id,
        ])
      @empty
        <div>
          @include('_partials.empty-with-add')
        </div>
      @endforelse
    </div>

    <div class="mb-2 mx-2">
      {!! $categories->render() !!}
      {{-- {!! $categories->links(data: ['scrollTo' => false]) !!}   --}}
    </div>
  </div>
</div>
