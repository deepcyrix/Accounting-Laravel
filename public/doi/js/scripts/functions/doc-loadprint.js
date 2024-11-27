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
    // Add event listener to the download button
    document.getElementById('download-button').addEventListener('click', function (e) {
        // e.preventDefault(); // Prevent the default link behavior

        const spinner = document.getElementById('btn-spinner'); // Spinner element
        const buttonText = document.getElementById('button-text'); // Button text element

        // Ensure the elements exist before manipulating them
        if (spinner && buttonText) {
            // Show spinner and hide button text
            spinner.classList.remove('d-none');
            buttonText.classList.add('d-none');
        }

        // Allow time for download process
        setTimeout(() => {
            // Reset button to its original state (optional for demo purposes)
            spinner.classList.add('d-none');
            buttonText.classList.remove('d-none');
        }, 2000); // Adjust the timeout based on your average download time
    });
});




// document.getElementById('btn-printt').addEventListener('click', function () {
//     const cipher = this.getAttribute('data-cipher'); // Get the cipher from the button

//     fetch(`/sales-orders/${cipher}/print`, {
//         method: 'GET',
//         headers: { 'X-Requested-With': 'XMLHttpRequest' }
//     })
//     .then(response => response.json())
//     .then(data => {
//         if (data.pdf_url) {
//             const printWindow = window.open(data.pdf_url, '_blank');
//             printWindow.onload = function () {
//                 printWindow.print(); // Trigger print dialog
//             };
//         }
//     })
//     .catch(error => {
//         console.error('Error generating the PDF:', error);
//         alert('Failed to generate the print document.');
//     });
// });
