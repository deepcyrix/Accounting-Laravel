<script type="text/javascript">
  function delay(callback, ms) {
    var timer = 0;
    return function() {
      var context = this, args = arguments;
      clearTimeout(timer);
      timer = setTimeout(function () {
        callback.apply(context, args);
      }, ms || 0);
    };
  }

  $('#indexSearch').keypress(delay(function (e) {
    var searchv = $(this).val();
    if (searchv.length > 2) {
      $('#search-model').submit();
    }
  }, 500));
</script><?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/forms/search-js.blade.php ENDPATH**/ ?>