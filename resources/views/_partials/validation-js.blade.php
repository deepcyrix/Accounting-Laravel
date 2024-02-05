{{-- <script>
  (function () {
    'use strict'
    var forms = document.querySelectorAll('.needs-validation');
    Array.prototype.slice.call(forms)
      .forEach(function (form) {
        form.addEventListener('submit', function (event) {
          var ajax = $(this).data('ajax');
          if (!form.checkValidity()) {
            event.preventDefault();
          }
          else{
            if(!ajax){
              form.submit();
            }

          }
          form.classList.add('was-validated')
          //Remove existing custom style tags
        }, false)
      })
  })()
</script> --}}

<script>
(function () {
  'use strict'
  var forms = document.querySelectorAll('.needs-validation');
  Array.prototype.slice.call(forms)
    .forEach(function (form) {
      form.addEventListener('submit', function (event) {
        var ajax = $(this).data('ajax');
        var missingFields = [];
        
        // Loop through form elements to check for missing fields
        
        Array.from(form.elements).forEach(function (element) {
          var closestParent = element.parentNode;
          // var closestTd = element.closest('td');
          
          if (closestParent && closestParent.style.display === 'none') {
              console.log("This is a hidden field");
              if (element.required && !element.value && element.type === 'hidden') {
                missingFields.push(element.name);
              }
          }
          else{
            if (element.required && !element.value && element.type === 'hidden') {
              missingFields.push(element.name);
            }
          }
          
         
        });

        if (missingFields.length > 0) {
          event.preventDefault();
          flashAlert('Missing fields: ' + missingFields, 'error');
        } else {
          if (!ajax) {
            form.submit();
          }
        }

        form.classList.add('was-validated');
        // Remove existing custom style tags
      }, false)
    })
})()
</script>
