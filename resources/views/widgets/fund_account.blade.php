
<div class="row" id="ba-widgets">
  @foreach ($layouts as $layout)
    @include('widgets.abstract_widget', ['item' => $layout])
  @endforeach
  <div class="legend-popup"></div>
</div>

@push('scripts')
<script>
  function setMargin(target, width) {
    $(target).css({
      "margin-right": width,
      "margin-left": width
    })
  }

  $(document).ready(function(){
    $(window).resize(function () {
      if($(window).width() <= 992) {
        setMargin('#ba-widgets', '0em');
      } else {
        setMargin('#ba-widgets', '15em');
      }
    })

    if($(window).width() <= 992) {
      setMargin('#ba-widgets', '0em');
    } else {
      setMargin('#ba-widgets', '15em');
    }
  })
</script>
@endpush

