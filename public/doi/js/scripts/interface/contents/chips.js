$(document).ready(function(){
    $('.chip-closeable').on('click', function(){
      $(this).closest('.chip').remove();
    });
  });