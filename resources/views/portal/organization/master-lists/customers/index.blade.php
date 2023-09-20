@extends('_layouts.portal')

@section('title', $organization->name. ' MasterList Customers')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('header-actions')
@endsection

@section('content')
{{-- <div class="container-fluid">
  My  {{ auser()->organization->name }} permissions:<br><br>
  @foreach(auser()->getAllPermissions() as $perm)
    <li>{{ $perm->name }}</li>
  @endforeach
</div> --}}
<div class="container-xl">
  <div class="card">
    <div class="row g-0">
      <div class="col-3 d-md-block border-end">
        @include('portal.organization._partials.masterlist-sidemenu')
      </div>
      <div class="col d-flex flex-column mb-4">
        <div class="card-body">
          <h2 class="mt-1 mb-4">Customers</h2>
          <div class="row mb-3">
            <div class="col-4">
              @include('_partials.forms.search')
            </div>
            <div class="col-auto ms-auto">
              <a class="store-customer btn btn-primary store-record" data-bs-toggle="modal" data-bs-target="#modal-create">
                  <i class="ti ti-tag icon"></i>
                Add Customer
              </a>
            </div>
          </div>
          <div id="tag_container">
            @include('portal.organization.master-lists.customers.table')
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection


@section('modals')
@include('_partials.modals.batch-delete', ['url' => route('portal.customers.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Customer'])
@include('_partials.modals.customer-create-nullable')
@endsection

@section('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@include('_partials.modals.customer-create-js')
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.tables.ajax-table-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')

<script>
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

  $(document).on('click', '.update-customer', function () {
    var url = route('core.customers.ajaxUpdate');
    var cust_id = $(this).data('id');
    var form = $('#create-customer-form');
    form[0].reset();
    form.attr('action', url);
    form.find('input[name="customer_edit_id"]').remove();

    var modal = $('#modal-create');
    modal.find('.modal-title').text('Update Customer Details');
    modal.find('#form-submit-btn').text('Update Customer');

    $.get(route('customers.getDetails', cust_id), function (data) {
      var hiddenInput = $('<input>')
        .attr({ type: 'hidden', name: 'customer_edit_id', value: cust_id });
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

  $(document).on('click','#form-submit-btn', function(){
    window.location.reload();
  });
</script>
@endsection
