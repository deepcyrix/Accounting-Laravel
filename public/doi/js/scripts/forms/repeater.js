$('.note-repeater, .contact-repeater, .project-repeater, .multiple-repeater, .skill-repeater, .repeater-default, .cv-form').repeater({
  show: function () {
    $(this).slideDown();
  },
  hide: function (deleteElement) {
    if (confirm('Are you sure you want to delete this element?')) {
      $(this).slideUp(deleteElement);
    }
  }
});