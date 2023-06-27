/* Ensures all the styles && scripts are loaded before enabling print */
  $(document).ready(function() {
    var printButton = $('#btn-print');
    var spinner = $('#spinner');

    printButton.on('click', function() {

      spinner.show();

      printButton.prop('disabled', true);

      setTimeout(function() {
        $("#form-printable").print({
          addGlobalStyles : true,
          stylesheet : null,
          rejectWindow : true,
          noPrintSelector : ".no-print",
          iframe : true,
          append : null,
          prepend : null,
        });

        spinner.hide();

        printButton.prop('disabled', false);
      }, 500); 
    });
  });