<div>
  <div id="sales-invoice-widgets" class="row mb-0">
    @foreach ($layouts as $layout)
    @include('widgets.abstract_widget', [
      'item' => $layout,
      'url' => ($layout['header'] != 'Total Entries') ? route(userside() . '.sales-orders.index') . '?search=' . $layout['header'] : null
    ])
    @endforeach
  </div>
</div>
