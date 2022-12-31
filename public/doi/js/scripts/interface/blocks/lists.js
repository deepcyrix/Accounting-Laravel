// {{-- CIRCULAR BAR START --}}

//   {{-- CIRCULAR 1 START--}}

    // progressbar.js@1.0.0 version is used
    // Docs: http://progressbarjs.readthedocs.org/en/1.0.0/

    var bar = new ProgressBar.Circle(circular1, {
      color: '#aaa',
      // This has to be the same size as the maximum width to
      // prevent clipping
      strokeWidth: 4,
      trailWidth: 1,
      easing: 'easeInOut',
      duration: 1400,
      text: {
        autoStyleContainer: false
      },
      from: { color: '#1ea1f1', width: 1 },
      to: { color: '#1ea1f1', width: 4 },
      // Set default step function for all animate calls
      step: function(state, circle) {
        circle.path.setAttribute('stroke', state.color);
        circle.path.setAttribute('stroke-width', state.width);

        var value = Math.round(circle.value() * 100);
        if (value === 0) {
          circle.setText('');
        } else {
          circle.setText(value + "%");
        }

      }
    });
    bar.text.style.fontSize = '0.6rem';

    bar.animate(0.56);  // Number from 0.0 to 1.0
//   {{-- CIRCULAR 1 END --}}

//   {{-- CIRCULAR 2 START--}}
    // progressbar.js@1.0.0 version is used
    // Docs: http://progressbarjs.readthedocs.org/en/1.0.0/

    var bar = new ProgressBar.Circle(circular2, {
      color: '#aaa',
      // This has to be the same size as the maximum width to
      // prevent clipping
      strokeWidth: 4,
      trailWidth: 1,
      easing: 'easeInOut',
      duration: 1400,
      text: {
        autoStyleContainer: false
      },
      from: { color: '#1ea1f1', width: 1 },
      to: { color: '#1ea1f1', width: 4 },
      // Set default step function for all animate calls
      step: function(state, circle) {
        circle.path.setAttribute('stroke', state.color);
        circle.path.setAttribute('stroke-width', state.width);

        var value = Math.round(circle.value() * 100);
        if (value === 0) {
          circle.setText('');
        } else {
          circle.setText(value + "%");
        }

      }
    });
    bar.text.style.fontSize = '0.6rem';

    bar.animate(0.1);  // Number from 0.0 to 1.0
//   {{-- CIRCULAR 2 END --}}

//   {{-- CIRCULAR 3 START--}}
  
    // progressbar.js@1.0.0 version is used
    // Docs: http://progressbarjs.readthedocs.org/en/1.0.0/

    var bar = new ProgressBar.Circle(circular3, {
      color: '#aaa',
      // This has to be the same size as the maximum width to
      // prevent clipping
      strokeWidth: 4,
      trailWidth: 1,
      easing: 'easeInOut',
      duration: 1400,
      text: {
        autoStyleContainer: false
      },
      from: { color: '#1ea1f1', width: 1 },
      to: { color: '#1ea1f1', width: 4 },
      // Set default step function for all animate calls
      step: function(state, circle) {
        circle.path.setAttribute('stroke', state.color);
        circle.path.setAttribute('stroke-width', state.width);

        var value = Math.round(circle.value() * 100);
        if (value === 0) {
          circle.setText('');
        } else {
          circle.setText(value + "%");
        }

      }
    });
    bar.text.style.fontSize = '0.6rem';

    bar.animate(0.6);  // Number from 0.0 to 1.0
//   {{-- CIRCULAR 3 END --}}

//   {{-- CIRCULAR 4 START--}}

    // progressbar.js@1.0.0 version is used
    // Docs: http://progressbarjs.readthedocs.org/en/1.0.0/

    var bar = new ProgressBar.Circle(circular4, {
      color: '#aaa',
      // This has to be the same size as the maximum width to
      // prevent clipping
      strokeWidth: 4,
      trailWidth: 1,
      easing: 'easeInOut',
      duration: 1400,
      text: {
        autoStyleContainer: false
      },
      from: { color: '#1ea1f1', width: 1 },
      to: { color: '#1ea1f1', width: 4 },
      // Set default step function for all animate calls
      step: function(state, circle) {
        circle.path.setAttribute('stroke', state.color);
        circle.path.setAttribute('stroke-width', state.width);

        var value = Math.round(circle.value() * 100);
        if (value === 0) {
          circle.setText('');
        } else {
          circle.setText(value + "%");
        }

      }
    });
    bar.text.style.fontSize = '0.6rem';

    bar.animate(0.9);  // Number from 0.0 to 1.0
//   {{-- CIRCULAR 4 END --}}

//   {{-- CIRCULAR 5 START--}}

    // progressbar.js@1.0.0 version is used
    // Docs: http://progressbarjs.readthedocs.org/en/1.0.0/

    var bar = new ProgressBar.Circle(circular5, {
      color: '#aaa',
      // This has to be the same size as the maximum width to
      // prevent clipping
      strokeWidth: 4,
      trailWidth: 1,
      easing: 'easeInOut',
      duration: 1400,
      text: {
        autoStyleContainer: false
      },
      from: { color: '#1ea1f1', width: 1 },
      to: { color: '#1ea1f1', width: 4 },
      // Set default step function for all animate calls
      step: function(state, circle) {
        circle.path.setAttribute('stroke', state.color);
        circle.path.setAttribute('stroke-width', state.width);

        var value = Math.round(circle.value() * 100);
        if (value === 0) {
          circle.setText('');
        } else {
          circle.setText(value + "%");
        }

      }
    });
    bar.text.style.fontSize = '0.6rem';

    bar.animate(0.3);  // Number from 0.0 to 1.0
    
//   {{-- CIRCULAR 5 END --}}

// {{-- CIRCULAR BAR END --}}


// {{-- LINED BAR START --}}

//   {{-- LINED BAR 1 START --}}

    // progressbar.js@1.0.0 version is used
    // Docs: http://progressbarjs.readthedocs.org/en/1.0.0/

    var bar = new ProgressBar.Line(lined, {
      strokeWidth: 4,
      easing: 'easeInOut',
      duration: 1400,
      color: '#1ea1f1',
      trailColor: '#aaa',
      trailWidth: 1,
      svgStyle: {width: '100%', height: '100%'},
      text: {
        style: {
          // Text color.
          // Default: same as stroke color (options.color)
          color: '#aaa',
          position: 'absolute',
          width: '100%',
          right: '0',
          top: '15px',
          padding: 0,
          margin: 0,
          transform: null
        },
        autoStyleContainer: false
      },
      from: {color: '#FFEA82'},
      to: {color: '#ED6A5A'},
      step: (state, bar) => {
        bar.setText(Math.round(bar.value() * 100) + ' %');
      }
    });

    bar.animate(0.4);  // Number from 0.0 to 1.0

//   {{-- LINED BAR 1 END --}}

//   {{-- LINED BAR 2 START --}}

    // progressbar.js@1.0.0 version is used
    // Docs: http://progressbarjs.readthedocs.org/en/1.0.0/

    var bar = new ProgressBar.Line(lined2, {
      strokeWidth: 4,
      easing: 'easeInOut',
      duration: 1400,
      color: '#1ea1f1',
      trailColor: '#aaa',
      trailWidth: 1,
      svgStyle: {width: '100%', height: '100%'},
      text: {
        style: {
          // Text color.
          // Default: same as stroke color (options.color)
          color: '#aaa',
          position: 'absolute',
          width: '100%',
          right: '0',
          top: '15px',
          padding: 0,
          margin: 0,
          transform: null
        },
        autoStyleContainer: false
      },
      from: {color: '#FFEA82'},
      to: {color: '#ED6A5A'},
      step: (state, bar) => {
        bar.setText(Math.round(bar.value() * 100) + ' %');
      }
    });

    bar.animate(0.2);  // Number from 0.0 to 1.0
    
//   {{-- LINED BAR 2 END --}}

//   {{-- LINED BAR 3 START --}}

    // progressbar.js@1.0.0 version is used
    // Docs: http://progressbarjs.readthedocs.org/en/1.0.0/

    var bar = new ProgressBar.Line(lined3, {
      strokeWidth: 4,
      easing: 'easeInOut',
      duration: 1400,
      color: '#1ea1f1',
      trailColor: '#aaa',
      trailWidth: 1,
      svgStyle: {width: '100%', height: '100%'},
      text: {
        style: {
          // Text color.
          // Default: same as stroke color (options.color)
          color: '#aaa',
          position: 'absolute',
          width: '100%',
          right: '0',
          top: '15px',
          padding: 0,
          margin: 0,
          transform: null
        },
        autoStyleContainer: false
      },
      from: {color: '#FFEA82'},
      to: {color: '#ED6A5A'},
      step: (state, bar) => {
        bar.setText(Math.round(bar.value() * 100) + ' %');
      }
    });

    bar.animate(0.7);  // Number from 0.0 to 1.0
    
//   {{-- LINED BAR 3 END --}}

//   {{-- LINED BAR 4 START --}}

    // progressbar.js@1.0.0 version is used
    // Docs: http://progressbarjs.readthedocs.org/en/1.0.0/

    var bar = new ProgressBar.Line(lined4, {
      strokeWidth: 4,
      easing: 'easeInOut',
      duration: 1400,
      color: '#1ea1f1',
      trailColor: '#aaa',
      trailWidth: 1,
      svgStyle: {width: '100%', height: '100%'},
      text: {
        style: {
          // Text color.
          // Default: same as stroke color (options.color)
          color: '#aaa',
          position: 'absolute',
          width: '100%',
          right: '0',
          top: '15px',
          padding: 0,
          margin: 0,
          transform: null
        },
        autoStyleContainer: false
      },
      from: {color: '#FFEA82'},
      to: {color: '#ED6A5A'},
      step: (state, bar) => {
        bar.setText(Math.round(bar.value() * 100) + ' %');
      }
    });

    bar.animate(0.1);  // Number from 0.0 to 1.0
    
//   {{-- LINED BAR 4 END --}}

//   {{-- LINED BAR 5 START --}}
  
    // progressbar.js@1.0.0 version is used
    // Docs: http://progressbarjs.readthedocs.org/en/1.0.0/

    var bar = new ProgressBar.Line(lined5, {
      strokeWidth: 4,
      easing: 'easeInOut',
      duration: 1400,
      color: '#1ea1f1',
      trailColor: '#aaa',
      trailWidth: 1,
      svgStyle: {width: '100%', height: '100%'},
      text: {
        style: {
          // Text color.
          // Default: same as stroke color (options.color)
          color: '#aaa',
          position: 'absolute',
          width: '100%',
          right: '0',
          top: '15px',
          padding: 0,
          margin: 0,
          transform: null
        },
        autoStyleContainer: false
      },
      from: {color: '#FFEA82'},
      to: {color: '#ED6A5A'},
      step: (state, bar) => {
        bar.setText(Math.round(bar.value() * 100) + ' %');
      }
    });

    bar.animate(0.3);  // Number from 0.0 to 1.0
  
//   {{-- LINED BAR 5 END --}}

// {{-- LINED BAR END --}}