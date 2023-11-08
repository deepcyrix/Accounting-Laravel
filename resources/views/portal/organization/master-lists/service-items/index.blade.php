@extends('_layouts.portal')

@section('title', $organization->name. ' Service Items')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/modals.css') }}">
<link href="{{asset('doi/css/styles/forms/form-elements.css')}}" rel="stylesheet"/>
<style type="text/css">
  .dtheader {
    background: #fff !important; color: #1ea1f1 !important; /*206bc4*/
  }
</style>
@endsection

@section('header-actions')
@endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="row g-0">
      <div class="col-2 d-md-block border-end">
        @include('portal.organization._partials.masterlist-sidemenu')
      </div>
      <div class="col d-flex flex-column mb-4">
        <div class="card-body">
          {{-- <h2 class="mt-1 mb-4">Service Items</h2> --}}
          <div class="row mb-3">
            <div class="col-4">
              @include('_partials.forms.search')
            </div>
            <div class="col-auto ms-auto">
              <div class="d-flex align-items-center">
                <a class="store-service-item btn btn-primary store-record me-2" id="service-item-create" data-bs-toggle="modal" data-bs-target="#service-item-create-modal">
                  <i class="ti ti-plus icon"></i>
                  Add
                </a>
                @include('_partials.drop-actions', [
                  'xlxs' => route('portal.master-lists.customers-xlsx')
                ])
              </div>
            </div>
          </div>
          <div id="tag_container">
            @include('portal.organization.master-lists.service-items.table')
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('modals')
@include('_partials.modals.batch-delete', ['url' => route('portal.service-items.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Service Item'])
<div class="modal modal-right fade" id="service-item-create-modal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="form-title">Add Service Item</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="" class="needs-validation" novalidate id="modal-form" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        <div class="modal-body">
          <div class="mb-3">
            <div class="d-flex py-1 align-items-center">
              <div class="flex-fill">
                <div class="form-label required">Name</div>
                <input type="text" id="service-name" name="name" placeholder="enter name.." class="form-control" required/>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <div class="d-flex py-1 align-items-center">
              <div class="flex-fill">
                <div class="form-label required">Description</div>
                <input type="text" id="service-desc" name="description" placeholder="write description.." class="form-control" required/>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <div class="row">
              <div class="col-7">
                <div class="d-flex py-1 align-items-center">
                  <div class="flex-fill">
                    <div class="form-label">Unit</div>
                    <input type="text" id="service-unit" name="unit" placeholder="enter unit.." class="form-control"/>
                  </div>
                </div>
              </div>
              <div class="col">
                <div class="d-flex py-1 align-items-center">
                  <div class="flex-fill">
                    <div class="form-label">Duration</div>
                    <input type="text" id="service-duration" name="duration" placeholder="enter duration.." class="form-control" />
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <div class="d-flex py-1 align-items-center">
              <div class="flex-fill">
                <div class="form-label required">Amount</div>
                <input type="text" id="service-amount" name="amount" min="0.00" id="amount" placeholder="Enter total amount.." class="form-control">
              </div>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label required">Kind</label>
            <select class="form-select" id="service-kind" name="kind" required>
              <option value="" disabled selected>Select</option>
              <option value="exvat">Ex VAT</option>
              <option value="incvat">Inc VAT</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label required">VAT Type</label>
            <select class="form-select" id="service-vat-type" name="vat_type" required>
              <option value="" disabled selected>Select</option>
              <option value="VATable">VAT Sales</option>
              <option value="VAT Exempt">VAT Exempt</option>
              <option value="VAT Zero_Rated">VAT Zero Rated</option>
              <option value="Non-VAT">Non VAT</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" id="form-submit-btn" class="btn btn-primary">Save changes</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('doi/js/vendors/imask.js') }}"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.tables.ajax-table-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')

<script type="text/javascript">
  var currencyMask = IMask(
  document.getElementById('service-amount'),
  {
    mask: [
        {
          mask: 'num',
          lazy: false,
          blocks: {
              num: {
                mask: Number,
                scale: 2,
                thousandsSeparator: ',',
                padFractionalZeros: true,
                radix: '.',
                mapToRadix: ['.'],
              }
          }
        }
    ]
  });
  $(document).on('click', '#form-submit-btn', function () {
    var amount = currencyMask.unmaskedValue;
    $('#service-amount').val(amount);
  });
</script>

<script type="text/javascript">
  $('.projectselect').select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Project",
    dropdownParent: $('#service-item-create-modal')
  });
</script>

<script>
  $(document).on('click', '.store-record', function () {
    var url = route('portal.service-items.store');
    var modal = $('#modal-form');

    $('#form-title').text('Add Service Item');

    modal.attr('action', url);
    modal.find('input[name=_method]').val('POST');``

    //Clears out the whole inputs in the form
    $(':input', '#modal-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>

<script>
  $(document).on('click', '.update-record', function () {
    var mod_id = $(this).data('id');
    var modal = $('#modal-form');
    var url = route('portal.service-items.update', mod_id);

    $('#form-title').text('Edit Bank');
    modal.attr('action', url);
    modal.find('input[name=_method]').val('PATCH');

    $.get(route('portal.service-items.edit', mod_id), function (data) {
      modal.find('#service-name').val(data.name);
      modal.find('#service-desc').val(data.description);
      modal.find('#service-unit').val(data.unit);
      modal.find('#service-duration').val(data.duration);
      modal.find('#service-amount').val(data.amount);
      modal.find('#service-kind').val(data.kind);
      modal.find('#service-vat-type').val(data.vat_type);
      modal.find('#form-submit-btn').text('UPDATE');
    });
  });
</script>
@endsection
