// /* Ensures all the styles && scripts are loaded before enabling print */
//   $(document).ready(function() {
//     var printButton = $('#btn-print');
//     var spinner = $('#spinner');

//     printButton.on('click', function() {

//       spinner.show();

//       printButton.prop('disabled', true);

//       setTimeout(function() {
//         $("#form-printable").print({
//           addGlobalStyles : true,
//           stylesheet : null,
//           rejectWindow : true,
//           noPrintSelector : ".no-print",
//           iframe : true,
//           append : null,
//           prepend : null,
//         });

//         spinner.hide();

//         printButton.prop('disabled', false);
//       }, 500); 
//     });
//   });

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
