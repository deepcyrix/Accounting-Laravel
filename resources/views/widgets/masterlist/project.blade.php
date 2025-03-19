
<div id="project-widgets" class="row">
  @foreach ($layouts as $layout)
    @include('widgets.abstract_minimal_layout', ['item' => $layout])
  @endforeach
</div>

