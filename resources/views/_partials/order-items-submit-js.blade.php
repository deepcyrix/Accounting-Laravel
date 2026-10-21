{{-- Draft / Submit wiring shared by the Sales Order and Job Order create and
     edit pages.

     $submitStatus is the value written into #so-status when Submit is clicked.
     Draft always sends 'draft' on every page and is not parameterised.

     All four call sites pass 'sent' today. The parameter is kept because the
     partial's own default is also 'sent', which means an omitted or misspelled
     include key is invisible -- exactly the failure the caller-side assertions
     in tests/Unit/View/OrderParticularsMountTest.php exist to catch.

     History: sales-orders/edit.blade.php used to pass 'draft' here, so it could
     not send an order to the client; it was changed to 'sent' to match Job Order.

     There is deliberately no reset handler: the reset button is commented out
     of _partials/form-group-buttons.blade.php:38-51, so all four pages were
     binding a handler against a button that is never rendered. --}}
@php
    $submitStatus = $submitStatus ?? 'sent';
@endphp

<script type="text/javascript">
  $(document).ready(function () {
    var form = document.getElementById('so-form');
    var status = document.getElementById('so-status');

    function submitWith(value) {
      if (status) {
        status.value = value;
      }
      form.dispatchEvent(new Event('submit'));
    }

    $('#draft-btn').on('click', function () {
      submitWith('draft');
    });

    $('#submit-btn').on('click', function () {
      submitWith(@json($submitStatus));
    });
  });
</script>
