/* For resizing company name if it overflows the given max-height */
  $(document).ready(function() {
    var fontSizeScreen = 25; 
    var fontSizePrint = 17; 

    adjustFontSize();

    function adjustFontSize() {
      var divHeight = $('#company-identity').height();
      var textHeight = $('#company-name').height();
      var currentFontSize = parseInt($('#company-name').css('font-size'));

      // Check if the text exceeds the div height
      if (textHeight > divHeight) {
        while (textHeight > divHeight && currentFontSize > fontSizePrint) {
          currentFontSize -= 0.5; // Reduce font size by 0.5 pixels at a time
          $('#company-name').css('font-size', currentFontSize + 'px');
          textHeight = $('#company-name').height();
        }
      } else if (currentFontSize < fontSizeScreen) {
        while (textHeight <= divHeight && currentFontSize < fontSizeScreen) {
          currentFontSize += 0.5; // Increase font size by 0.5 pixels at a time
          $('#company-name').css('font-size', currentFontSize + 'px');
          textHeight = $('#company-name').height();
        }
      } else if (textHeight <= divHeight && currentFontSize > fontSizeScreen) {
        $('#company-name').css('font-size', fontSizeScreen + 'px');
      }
    }
  });