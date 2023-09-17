<script type="text/javascript">
  var select2Element = $('#customer-select');
  select2Element.select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Customer",
    ajax: {
      url: '/get-customers',
      dataType: 'json',
      processResults: function (data) {
        return {
          results: data
        };
      }
    }
  });

  @if(isset($order))
    const customer_id = {{ $order->customer_id }};
    $.ajax({
        type: 'GET',
        url: '/get-customer-details/' + customer_id,
    }).then(function (data) {
      var selectedOption = new Option(data.customer.entry, data.customer.id, true, true);
      select2Element.append(selectedOption).trigger('change');
    });
  @endif

  $(document).on('click', '.store-customer', function () {
    var url = route('core.customers.ajaxStore');
    var modal = $('#modal-create');
    var form = $('#create-customer-form');
    form[0].reset();
    form.attr('action', url);
    modal.find('.modal-title').text('Create Customer with Address');
    modal.find('#form-submit-btn').text('Create Customer');

    //Clears out the whole inputs in the form
    $(':input','#modal-create')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });

  $(document).on('click', '.update-project', function () {
    var url = route('core.projects.ajaxUpdate');
    var project_id = $('#project-select').val();
    var form = $('#create-project-form');
    form[0].reset();
    form.attr('action', url);
    form.find('input[name="project_edit_id"]').remove();

    var modal = $('#modal-create');
    modal.find('.modal-title').text('Update Project Details');
    modal.find('#form-submit-btn').text('Update Project');

    $.get(route('customers.getDetails', project_id), function (data) {
      var hiddenInput = $('<input>')
        .attr({ type: 'hidden', name: 'project_edit_id', value: project_id });
      form.append(hiddenInput);
      if(data.customer.company_name && data.customer.first_name == null) {
        modal.find('#customer-type').val('corp').trigger('change');
        modal.find('#company_name').val(data.customer.company_name);
      } else {
        modal.find('#customer-type').val('ind').trigger('change');
        modal.find('#first_name').val(data.customer.first_name);
        modal.find('#middle_name').val(data.customer.middle_name);
        modal.find('#last_name').val(data.customer.last_name);
      }
      modal.find('#tin').val(data.customer.tin);
      modal.find('#email_address').val(data.customer.email);
      modal.find('#contact_num').val(data.customer.contact_num);
      modal.find('#line').val(data.customer.line);
      modal.find('#city').val(data.customer.city);
      modal.find('#region').val(data.customer.region);
      modal.find('#country').val(data.customer.country);
      modal.find('#zip').val(data.customer.zip);
    });
  });

  $('.customerselect').on('select2:select', function (e) {
    const selectedValue = e.params.data.id;
    var editLink = $('#edit-link');
    if (!editLink.is(":visible")) {
        editLink.toggle(true);
    }
    $.ajax({
      url: '/get-customer-details/' + selectedValue,
      type: 'GET',
      success: function (response) {

      },
      error: function (error) {
        console.error(error);
      }
    });
  });
</script>
