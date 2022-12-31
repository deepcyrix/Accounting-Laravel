$('.gallery').magnify({
  headerToolbar: [
    'close'
  ],
  footerToolbar: [
    'zoomIn',
    'zoomOut',
    'prev',
    'fullscreen',
    'next',
    'actualSize',
    'rotateRight'
  ],
  title: false
});

$('.bazel').on("click", function(){
  $('.style').append(`
  <style id="bazel-css">
  .magnify-modal {
    box-shadow: 0 0 6px 2px rgba(0, 0, 0, .3);
  }

  .magnify-header .magnify-toolbar {
    background-color: rgba(255, 255, 255, .5);
  }

  .magnify-stage {
    top: 0;
    right: 0;
    bottom: 0;
    left: 0;
    border-width: 0;
  }

  .magnify-footer .magnify-toolbar {
    background-color: rgba(255, 255, 255, .5);
    border-top-left-radius: 5px;
    border-top-right-radius: 5px;
  }

  .magnify-header,
  .magnify-footer {
    pointer-events: none;
  }

  .magnify-button {
    pointer-events: auto;
  }
</style>
  `)
  $('.theme').remove()
  $('.btn-theme').append(`<span class="theme ms-0"><i class="ti ti-command me-0"></i> Bazel-Less</span>`)
});
$('.default').on("click", function(){
  $('#bazel-css').remove()
  $('.theme').remove()
  $('.btn-theme').append(`<span class="theme ms-0"><i class="ti ti-command me-0"></i> Default</span>`)
})