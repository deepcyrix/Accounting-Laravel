document.addEventListener('DOMContentLoaded', function () {

  const tourSteps = [
    {
      element: document.getElementById('container-tour'),
      popover: {
        className: 'scoped-driver-popover',
        title: 'This is a Container',
        description: 'This is just one use-case, make sure to check out the rest of the docs below.',
        nextBtnText: 'Start!',
        
      },
    }, 
    {
      element: '#logo_img',
      popover: {
        title: 'Here is the Icon Logo',
        description: 'With Driver.js we can use it to highlight literally anything, images, text, div, span, li etc.',
      },
    }, 
    {
      element: '#name_driver',
      popover: {
        title: 'This is a the Title',
        description: 'Because it lets you drive the user across the page',
      }
    }, 
    {
      element: '#description-tour',
      popover: {
        title: 'This is a the Description',
        description: 'lorem ipsum chuhcuahcuahd hauiawsd ouwduwad',
        position: 'bottom'
      }
    }, 
    {
      element: '#card-tour',
      popover: {
        title: 'This is the whole card',
        description: 'View all of the contents that the card has',
        position: 'bottom'
      }
    },
    {
      element: '#container-tour',
      popover: {
        title: 'Let\'s talk features',
        description: 'You may leave your mouse and use the <strong>arrow keys</strong> to move next and back or <strong>escape key</strong> anytime to close this',
        position: 'bottom'
      }
    }
  ];

  const animatedTourDriver = new Driver({
    animate: true,
    opacity: 0.8,
    padding: 5,
    showButtons: true,
    closeBtnText: 'Skip',
    nextBtnText: 'Next <i class="ti ti-chevron-right"></i>',
    prevBtnText: '<i class="ti ti-chevron-left"></i> Previous', 
  });

  const boringTourDriver = new Driver({
    animate: false,
    opacity: 0.8,
    padding: 5,
    showButtons: true,
    className: 'boring-scope',
    closeBtnText: 'Skip',
    nextBtnText: 'Next <i class="ti ti-chevron-right"></i>',
    prevBtnText: '<i class="ti ti-chevron-left"></i> Previous', 
  });

  boringTourDriver.defineSteps(tourSteps);
  animatedTourDriver.defineSteps(tourSteps);

  document.querySelector('#animated-tour')
    .addEventListener('click', () => {
      if (boringTourDriver.isActivated) {
        boringTourDriver.reset(true);
      }

      animatedTourDriver.start () ;;
    });

  document.querySelector('#boring-tour')
    .addEventListener('click', () => {
      if (animatedTourDriver.isActivated) {
        animatedTourDriver.reset(true);
      }

      boringTourDriver.start();
    });


  try {
    document.querySelectorAll('pre code')
      .forEach((element) => {
        hljs.highlightBlock(element);
      });
  } catch (e) {
    // Silently ignore the highlight errors
  }


/////////////////////////////////////////////
// First example – highlighting without popover
/////////////////////////////////////////////
  const singleDriverNoPopover = new Driver();
  document.querySelector('#run-single-element-no-popover')
    .addEventListener('click', (e) => {
      e.preventDefault();
      singleDriverNoPopover.highlight('#single-element-no-popover');
    });

/////////////////////////////////////////////
// Form focus examples
/////////////////////////////////////////////
const focusDriver = new Driver({ padding: 0 });
  const inputIds = ['creation-input', 'creation-input-2', 'creation-input-3'];
  inputIds.forEach(inputId => {
    // Highlight the section on focus
    document.getElementById(inputId).addEventListener('focus', (e) => {
        focusDriver.highlight(`#${inputId}`);
      });
  });

/////////////////////////////////////////////
// Highlighting single element with popover
/////////////////////////////////////////////
  const singleDriverWithPopover = new Driver();
  document.querySelector('#run-single-element-with-popover')
    .addEventListener('click', (e) => {
      e.preventDefault();
      singleDriverWithPopover.highlight({
        element: '#single-element-with-popover',
        showButtons: false,
        popover: {
          title: 'Did you know?',
          description: 'You can add HTML in title or description also!',
          position: 'top'
        }
      });
    });


//     const driver = new Driver();
// driver.highlight({
//   element: '#some-element',
//   popover: {
//     title: 'Title for the Popover',
//     description: 'Description for it',
//     // position can be left, left-center, left-bottom, top,
//     // top-center, top-right, right, right-center, right-bottom,
//     // bottom, bottom-center, bottom-right, mid-center
//     position: 'left',
//   }
// });

/////////////////////////////////////////////////////
// Highlighting single element with popover position
/////////////////////////////////////////////////////
  // const singleDriverWithPopoverPosition = new Driver();
  // document.querySelector('#run-single-element-with-popover-position')
  //   .addEventListener('click', (e) => {
  //     e.preventDefault();

  //     singleDriverWithPopoverPosition.highlight({
  //       element: '#single-element-with-popover-position',
  //       showButtons: false,
  //       popover: {
  //         title: 'Did you know?',
  //         description: 'You can add HTML in title or description also!',
  //         position: 'top'
  //       }
  //     });
  //   });

/////////////////////////////////////////////////////
// Highlighting single element with popover position
/////////////////////////////////////////////////////
  const positionBtnsDriver = new Driver({
    padding: 0,
  });

  document.querySelector('#position-btns')
    .addEventListener('click', (e) => {
      e.preventDefault();

      let id = e.target.id;
      let alignment = e.target.dataset.alignment;

      if (!alignment) return;

      positionBtnsDriver.highlight({
        element: `#${id}`,
        showButtons: false,
        popover: {
          title: 'Did you know?',
          description: 'You can add HTML in title or description also!',
          position: alignment
        }
      });
    })

/////////////////////////////////////////////////////
// Highlighting single element with popover position
/////////////////////////////////////////////////////
  const htmlDriver = new Driver();

  document.querySelector('#run-single-element-with-popover-html')
    .addEventListener('click', (e) => {
      e.preventDefault();

      htmlDriver.highlight({
        element: '#single-element-with-popover-html',
        showButtons: false,
        popover: {
          title: '<em>Tags</em> in title or <u>body</u>',
          description: 'Body can also have <strong>html tags</strong>!',
          position: 'top'
        }
      });
    });

/////////////////////////////////////////////////////
// Without Overlay Example
/////////////////////////////////////////////////////
  const withoutOverlay = new Driver({
    opacity: 0,
    padding: 0
  });

  document.querySelector('#run-element-without-popover')
    .addEventListener('click', (e) => {
      e.preventDefault();

      withoutOverlay.highlight({
        element: '#run-element-without-popover',
        popover: {
          title: 'Title for the Popover',
          description: 'Description for it',
          position: 'top', // can be `top`, `left`, `right`, `bottom`
        }
      });
    });

/////////////////////////////////////////////
// Single no close demo
/////////////////////////////////////////////
  const singleNoClose = new Driver({
    allowClose: false,
    position: 'top'
  });

  singleNoClose.defineSteps([{
    element: '#single-element-no-close',
    popover: {
      title: 'Uh-huh!',
      description: 'You cannot close by clicking outside'
    }
  }, {
    element: '#walkthrough',
    popover: {
      title: 'Walktrough',
      description: 'Last tour of driver.js',
      position: 'top'
    }
  }]);

  document.querySelector('#run-single-element-no-close')
    .addEventListener('click', function (e) {
      e.preventDefault();
      singleNoClose.start();
    });
});
