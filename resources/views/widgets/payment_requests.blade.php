
<div id="ca-widgets" class="d-flex justify-content-center row">
  @foreach ($layouts as $layout)
    @include('widgets.abstract_widget', ['item' => $layout])
  @endforeach
  @if(auser()->type == 'deepend')
  @foreach ($deepLayouts as $layout)
    @include('widgets.abstract_widget', ['item' => $layout])
  @endforeach
  @endif
</div>
