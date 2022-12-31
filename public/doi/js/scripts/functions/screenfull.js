$(".nav-link-expand").on("click", function (e) {
  if (typeof screenfull != "undefined") {
    if (screenfull.isEnabled) {
      screenfull.toggle()
    }
  }
})
if (typeof screenfull != "undefined") {
  if (screenfull.isEnabled) {
    $(document).on(screenfull.raw.fullscreenchange, function () {
      if (screenfull.isFullscreen) {
        $(".nav-link-expand")
          .find("i")
          .toggleClass("ti-minimize ti-maximize")
          .attr('title', 'Minimize')
        $("html").addClass("full-screen")
      } else {
        $(".nav-link-expand")
          .find("i")
          .toggleClass("ti-maximize ti-minimize")
          .attr('title', 'Maximize')
        $("html").removeClass("full-screen")
      }
    })
  }
}