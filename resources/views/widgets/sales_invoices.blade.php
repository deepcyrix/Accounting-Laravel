
<div>
  <div id="si-widgets" class="row mb-0">
    @foreach ($layouts as $layout)
      @include('widgets.abstract_widget', ['item' => $layout])
    @endforeach
  </div>
</div>
