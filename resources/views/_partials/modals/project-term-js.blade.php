<script type = "text/javascript" >
  var edit_form = {{ isset($edit_form) ? 'true' : 'false' }};
  var projElmt = $('#project-select');
  projElmt.on('change', function () {
    var id = $(this).find(':selected').val();
    $('#term-add').removeClass('d-none');
    $.ajax({
        type: 'GET',
        url: route('project.terms', id),
    }).then(function (response) {
      var element = document.getElementById('project_amt');
      if (element !== null) {
        if(response.terms) {
          var $select = $('#termSelect');
          $select.empty();
          $select.append($('<option>', {
                value: "",
                text: "Select %",
                disabled: true,
                selected: true
          }));
          $.each(response.terms, function(index, term) {
            var prefix = 'PB';
            if (index === 0) {
                prefix = 'DP';
            } else if (index === response.terms.length - 1) {
                prefix = 'FB';
            }

            if (prefix === 'PB') {
                prefix = 'PB' + (index + 1);
            }
            
            if(edit_form){
              $select.append($('<option>', {
                // value: term.percentage,
                value: term.id,
                text: prefix + ": " + term.percentage + "%",
                selected: term.invoice_id !== null,
                disabled: term.invoice_id !== null,
                'data-id': term.id
              }));
            }
            else{
              $select.append($('<option>', {
                // value: term.percentage,
                value: term.id,
                text: prefix + ": " + term.percentage + "%",
                disabled: term.invoice_id !== null,
                'data-id': term.id
              }));
            }
            
          });
          let alert = document.getElementById("alert-success")
          alert.classList.remove("d-none");
          document.getElementById("success-msg").innerHTML = 'Project amount and billing progress percentage loaded.., Success!'
          setTimeout(function() {
            alert.classList.add('fade-out');
          }, 1100);
        }
      }
    })

  });
</script>