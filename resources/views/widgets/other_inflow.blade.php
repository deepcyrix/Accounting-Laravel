<div>
  <div id="si-widgets" class="row mb-0" style="margin-left: 15em; margin-right: 15em">
    @foreach ($layouts as $layout)
      @include('widgets.abstract_widget', ['item' => $layout])
    @endforeach
  </div>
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
        setMargin('#si-widgets', '0em');
      } else {
        setMargin('#si-widgets', '15em');
      }
    })

    if($(window).width() <= 992) {
      setMargin('#si-widgets', '0em');
    } else {
      setMargin('#si-widgets', '15em');
    }
  })
</script>
@endpush
