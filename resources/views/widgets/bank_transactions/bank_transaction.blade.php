<div class="row pt-0 mt-0" id="ca-widgets">
  @foreach ($layouts as $layout)
    @include('widgets.abstract_widget', ['item' => $layout])
  @endforeach
</div>

@push('scripts')
{{-- <script>
  function setMargin(target, width) {
    $(target).css({
      "margin-right": width,
      "margin-left": width
    })
  }

  $(document).ready(function(){
    $(window).resize(function () {
      if($(window).width() <= 992) {
        setMargin('#ca-widgets', '0em');
      } else {
        setMargin('#ca-widgets', '15em');
      }
    })

    if($(window).width() <= 992) {
      setMargin('#ca-widgets', '0em');
    } else {
      setMargin('#ca-widgets', '15em');
    }
  })
</script> --}}
@endpush