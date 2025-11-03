<div>
  <div class="card">
    
    <div class="card-body">
      @forelse ($chart_accounts as $parent)
        @livewire('core.chart-account.masterlist.row-tree', [
          'chart_account' => $parent ,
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
      {!! $chart_accounts->render() !!}
      {{-- {!! $categories->links(data: ['scrollTo' => false]) !!}   --}}
    </div>
  </div>
</div>
