<script type = "text/javascript" >
  var edit_form = {{ isset($edit_form) ? 'true' : 'false' }};
  var projElmt = $('select[name="project_id"]');
  document.addEventListener('livewire:init', function() {
    Livewire.on('taskSelectChanged', function (payload) {
      const data = Array.isArray(payload) ? payload[0] : payload;
      if (data.name !== 'project_id') return;

      var id = data.value;
      $('#term-add').removeClass('d-none');
      termPopulate(id);
    })
  });

  function termPopulate(id, onSuccess = null){
    if(id){
      $('.termSelect').trigger('change');
      $.ajax({
        type: 'GET',
        url: route('project.terms', id),
      }).then(function (response) {
        var element = document.getElementById('project_amt');
        if (element !== null) {
          if(response.terms) {
            var $select = $('.termSelect');
            $select.each(function(index) {
              var self = $(this);
              self.empty();
              self.append($('<option>', {
                  value: "",
                  text: "Select %",
                  disabled: true,
                  selected: true
            }));
            $.each(response.terms, function(index, term) {
              
              // var prefix = 'PB';
              // if (index === 0) {
              //     prefix = 'DP';
              // } else if (index === response.terms.length - 1) {
              //     prefix = 'FB';
              // }

              // if (prefix === 'PB') {
              //     prefix = 'PB' + (index + 1);
              // }

              prefix = term.term;

              if(edit_form){
                var disabled = true;
                if(term.invoice_id == {{ isset($invoice) ? $invoice->id : 'null' }} || term.invoice_id == null){
                  disabled = false;
                }
                self.append($('<option>', {
                  // value: term.percentage,
                  value: term.id,
                  text: prefix + ": " + term.percentage + "%",
                  // selected: selected,
                  disabled: disabled,
                  'data-id': term.id
                }));
                if (term.invoice_item_id == self.data('item_id')) {
                  self.val(term.id).trigger('change')
                }
              }
              else{
                self.append($('<option>', {
                  // value: term.percentage,
                  value: term.id,
                  text: prefix + ": " + term.percentage + "%",
                  disabled: term.invoice_id !== null,
                  'data-id': term.id
                }));
              }

            });
            });
            let alert = document.getElementById("alert-success")
            alert.classList.remove("d-none");
            document.getElementById("success-msg").innerHTML = 'Project amount and billing progress percentage loaded.., Success!'
            setTimeout(function() {
              alert.classList.add('fade-out');
            }, 1100);

            if(onSuccess) {
              onSuccess();
            }
          }
        }
      })
    }
  }
</script>
