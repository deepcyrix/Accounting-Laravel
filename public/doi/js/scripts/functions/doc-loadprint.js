/* Ensures all the styles && scripts are loaded before enabling print */
  // $(document).ready(function() {
  //   var printButton = $('#download-button');
  //   var spinner = $('#spinner');

  //   printButton.on('click', function() {

  //     spinner.show();

  //     printButton.prop('disabled', true);

  //     setTimeout(function() {
  //       $("#form-printable").print({
  //         addGlobalStyles : true,
  //         stylesheet : null,
  //         rejectWindow : true,
  //         noPrintSelector : ".no-print",
  //         iframe : true,
  //         append : null,
  //         prepend : null,
  //       });

  //       spinner.hide();

  //       printButton.prop('disabled', false);
  //     }, 500); 
  //   });
  // });

document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('download-button').addEventListener('click', function (e) {

        const spinner = document.getElementById('btn-spinner');
        const buttonText = document.getElementById('button-text'); 

        if (spinner && buttonText) {
            spinner.classList.remove('d-none');
            buttonText.classList.add('d-none');
        }

        setTimeout(() => {
            spinner.classList.add('d-none');
            buttonText.classList.remove('d-none');
        }, 3000);
    });
});