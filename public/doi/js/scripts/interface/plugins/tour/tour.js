/*=========================================================================================
	File Name: ext-component-tour.js
	Description: extra component tour for webpage guide
	----------------------------------------------------------------------------------------
	Item Name: Frest HTML Admin Template
	Version: 1.0
	Author: Pixinvent
	Author URL: hhttp://www.themeforest.net/user/pixinvent
==========================================================================================*/


$(function () {
  'use strict';
  var startBtn = $('#tour');
  function setupTour(tour) {
    var backBtnClass = 'btn btn-outline-primary',
      nextBtnClass = 'btn btn-outline-primary btn-next',
      prevBtnText = '<i class="ti ti-chevron-left me-2"></i> Previous',
      nextBtnText = 'Next <i class="ti ti-chevron-right ms-2"></i>',
      doneBtnText = 'Finish <i class="ti ti-check ms-2"></i>';
    tour.addStep({
      title: 'Navbar',
      text: 'This is your navbar',
      attachTo: { element: '.navbar', on: 'bottom' },
      buttons: [
        {
          action: tour.cancel,
          classes: backBtnClass + 's disabled',
          text: prevBtnText
        },
        {
          text: nextBtnText,
          classes: nextBtnClass,
          action: tour.next
        }
      ]
    });

    tour.addStep({
      title: 'Page Header',
      text: 'This is an example of Page Header',
      attachTo: { element: '#sample-tour .page-header', on: 'top' },
      buttons: [
        {
          text: prevBtnText,
          classes: backBtnClass,
          action: tour.back
        },
        {
          text: nextBtnText,
          classes: nextBtnClass,
          action: tour.next
        }
      ]
    });

    tour.addStep({
      title: 'Card',
      text: 'This is a chart card that uses ApexCharts default type',
      attachTo: { element: '#chart-tour-1 .card', on: 'right' },
      buttons: [
        {
          text: prevBtnText,
          classes: backBtnClass,
          action: tour.back
        },
        {
          text: nextBtnText,
          classes: nextBtnClass,
          action: tour.next
        }
      ]
    });

    tour.addStep({
      title: 'Card',
      text: 'This is a chart card that uses ApexCharts "area" type',
      attachTo: { element: '#chart-area', on: 'top' },
      buttons: [
        {
          text: prevBtnText,
          classes: backBtnClass,
          action: tour.back
        },
        {
          text: nextBtnText,
          classes: nextBtnClass,
          action: tour.next
        }
      ]
    });

    tour.addStep({
      title: 'Card',
      text: 'This is a chart card that uses ApexCharts "line" type',
      attachTo: { element: '#chart-line', on: 'top' },
      buttons: [
        {
          text: prevBtnText,
          classes: backBtnClass,
          action: tour.back
        },
        {
          text: nextBtnText,
          classes: nextBtnClass,
          action: tour.next
        }
      ]
    });

    tour.addStep({
      title: 'Card',
      text: 'This is a chart card that uses ApexCharts "bar" type',
      attachTo: { element: '#chart-bar', on: 'left' },
      buttons: [
        {
          text: prevBtnText,
          classes: backBtnClass,
          action: tour.back
        },
        {
          text: nextBtnText,
          classes: nextBtnClass,
          action: tour.next
        }
      ]
    });
    tour.addStep({
      title: 'Card',
      text: 'This is a series of card',
      attachTo: { element: '#chart-tour-2', on: 'top' },
      buttons: [
        {
          text: prevBtnText,
          classes: backBtnClass,
          action: tour.back
        },
        {
          text: nextBtnText,
          classes: nextBtnClass,
          action: tour.next
        }
      ]
    });

    tour.addStep({
      title: 'Traffic Summary',
      text: 'This is a traffic summary card that uses ApexCharts "bar" type with multiple series',
      attachTo: { element: '#chart-tour-3', on: 'top' },
      buttons: [
        {
          text: prevBtnText,
          classes: backBtnClass,
          action: tour.back
        },
        {
          text: nextBtnText,
          classes: nextBtnClass,
          action: tour.next
        }
      ]
    });

    tour.addStep({
      title: 'Location',
      text: 'This is a card that uses jsVectorMap',
      attachTo: { element: '#chart-tour-4', on: 'top' },
      buttons: [
        {
          text: prevBtnText,
          classes: backBtnClass,
          action: tour.back
        },
        {
          text: nextBtnText,
          classes: nextBtnClass,
          action: tour.next
        }
      ]
    });
    
    tour.addStep({
      title: 'Footer',
      text: 'This is the footer',
      attachTo: { element: '.footer', on: 'top' },
      buttons: [
        {
          text: prevBtnText,
          classes: backBtnClass,
          action: tour.back
        },
        {
          text: doneBtnText,
          classes: nextBtnClass,
          action: tour.cancel
        }
      ]
    });
    

    return tour;
  }

  if (startBtn.length) {
    startBtn.on('click', function () {
      var tourVar = new Shepherd.Tour({
        defaultStepOptions: {
          classes: 'shadow-lg',
          scrollTo: true,
          cancelIcon: {
            enabled: true
          },
          modalOverlayOpeningPadding : 12,
          modalOverlayOpeningRadius: 4,
          useModalOverlay: true

        },
        useModalOverlay: true
      });

      setupTour(tourVar).start();
    });
  }
});
