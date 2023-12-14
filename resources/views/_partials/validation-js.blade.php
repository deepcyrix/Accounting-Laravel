<script>
  (function () {
    'use strict'

    var forms = document.querySelectorAll('.needs-validation');
    Array.prototype.slice.call(forms)
      .forEach(function (form) {
        form.addEventListener('submit', function (event) {
          if (!form.checkValidity()) {
            event.preventDefault();
          }
          else{
            form.submit();
          }
          form.classList.add('was-validated')
          //Remove existing custom style tags
        }, false)
      })
  })()
</script>