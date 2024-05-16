<script>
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
</script>
<?php /**PATH /Users/shepherdscribe/Codelab/Nexus/max11/resources/views/_partials/validation-js.blade.php ENDPATH**/ ?>