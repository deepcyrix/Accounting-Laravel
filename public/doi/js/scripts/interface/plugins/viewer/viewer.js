var galley = document.getElementById('docs-galley');
var viewer = new Viewer(galley, {
  // inline: true,
  url: 'data-original',
  toolbar: {
    zoomIn: 4,
    zoomOut: 4,
    oneToOne: 4,
    reset: 4,
    prev: 4,
    play: {
      show: 4,
      size: 'large',
    },
    next: 4,
    rotateLeft: 4,
    rotateRight: 4,
    flipHorizontal: 4,
    flipVertical: 4,
    download: function() {
      const a = document.createElement('a');

      a.href = viewer.image.src;
      a.download = viewer.image.alt;
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
    }
  },
});