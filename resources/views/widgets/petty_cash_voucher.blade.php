
<div id="ca-widgets" class="row">
  @foreach ($layouts as $layout)
    @include('widgets.abstract_widget', ['item' => $layout])
  @endforeach
</div>

