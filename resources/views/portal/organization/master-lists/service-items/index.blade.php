@extends('_layouts.portal')

@section('title','Service Item')

@section('page-styles')
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/modals.css') }}">
<link href="{{asset('doi/css/styles/forms/form-elements.css')}}" rel="stylesheet"/>
<style type="text/css">
  .dtheader {
    background: #fff !important; color: #1ea1f1 !important; /*206bc4*/
  }
  .alert-container .alert{
    width: 448px;
    margin-bottom:0px;
  }
</style>
@endsection

@section('header-actions')
<div class="col-auto ms-auto">
  <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
    @include('_partials.error-alert')
    @include('_partials.warning-alert')
    @include('_partials.danger-alert')
    @include('_partials.info-alert')
  </div>
</div>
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
                @can('create service-items')
                  <a class="store-service-item btn btn-primary store-service me-2" id="service-item-create" data-bs-toggle="modal" data-bs-target="#modal-edit-service">
                    <i class="ti ti-plus icon"></i>
                    New
                  </a>
                @endcan
                @canany(['export service-items', 'batch-delete service-items'])
                  @include('_partials.drop-actions', [
                    // 'xlxs' => route('portal.master-lists.customers-xlsx')
                  ])
                @endcanany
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
@include('_partials.modals.repeater-delete') 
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
            <div class="d-flex py-1 align-items-center">
              <div class="flex-fill">
                <label class="form-label required">Kind</label>
                <select class="form-select" id="service-kind" name="kind" required>
                  <option value="" disabled selected>Select</option>
                  <option value="exvat">Ex VAT</option>
                  <option value="incvat">Inc VAT</option>
                </select>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <div class="d-flex py-1 align-items-center">
              <div class="flex-fill">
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
<div class="modal modal-right large fade" id="modal-edit-service" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="form-title">Add Service Item</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="" class="needs-validation" novalidate id="service-form" method="POST" enctype="multipart/form-data">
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
                <textarea id="service-desc" class="form-control" name="description" rows="1" placeholder="Write description.." required></textarea>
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
                <input class="maskedInput form-control" id="service-amount" data-hidden-input="service-amountx" max="100" min="0" placeholder="Amount" required />
                <input type="hidden" id="service-amountx" name="amount" />
              </div>
            </div>
          </div>
          <div class="mb-3">
            <div class="d-flex py-1 align-items-center">
              <div class="flex-fill">
                <label class="form-label required">Kind</label>
                <select class="form-select" id="service-kind" name="kind" required>
                  <option value="" disabled selected>Select</option>
                  <option value="exvat">Ex VAT</option>
                  <option value="incvat">Inc VAT</option>
                </select>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <div class="d-flex py-1 align-items-center">
              <div class="flex-fill">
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
          </div>
          <div class="serviceitem-repeater">
            <button class="btn btn-sm-new-variation btn-outline-primary mb-1" type="button" data-repeater-create><i class="ti ti-plus"></i>Add Item</button>
            <div data-repeater-list="service_breakdown_group">
              <div class="row mb-1" data-repeater-item>
                <div class="col-7 mb-2">
                  <textarea type="text" id="description_field" class="form-control" name="breakdown_description" rows="1" placeholder="Write description.." required></textarea>
                </div>
                <div class="col-4 mb-2">
                  <input type="text" class="regexInput form-control" name="qty" placeholder="enter quantity.." id="term_field" required>
                </div>
                <div class="col-1 mb-2 pr-item-delete">
                  {{-- <button class="btn btn-icon btn-ghost-danger pr-item-delete" data-bs-toggle="modal" data-bs-target="#modal-repeater-delete" type="button" data-repeater-delete>
                    <i class="ti ti-trash icon"></i>
                  </button> --}}
                  <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" data-repeater-delete>
                    <i class="ti ti-trash icon"></i>
                  </button>
                </div>
              </div>
            </div>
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
<script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.tables.ajax-table-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')
@include('_partials.amount-masking-js')
<script type="text/javascript">
  if ($(".serviceitem-repeater").length) {
    $(".serviceitem-repeater").repeater({
      isFirstItemUndeletable: false,
      show: function () {
        $(this).slideDown();
      },
      hide: function(deleteElement) {
        $(this).slideUp(deleteElement);
        // document.getElementById('repeater-delete').addEventListener('click', function(){
        //   deleteElement();
        // })
      }
    });
  }
</script>
<script type="text/javascript">
  var currencyMask = IMask(document.getElementById('service-amount'),
    {
      mask: [
        {
          lazy: false,
          mask: Number,
          scale: 2,
          thousandsSeparator: ',',
          padFractionalZeros: true,
          radix: '.',
          mapToRadix: ['.'],
        }
      ]
    }
  );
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
<script>
  $(document).on('click', '.store-service', function () {
    var url = route('portal.service-items.store');
    var modal = $('#service-form');

    $('#form-title').text('Add Service Item');

    var repeaterList = modal.find('[data-repeater-list="service_breakdown_group"]');
    repeaterList.find('[data-repeater-item]').remove();
    var existingItems = repeaterList.find('[data-repeater-item]').length;

    // If no existing items, add an empty item
    if (existingItems === 0) {
      var emptyItem = `
        <div class="row mb-1" data-repeater-item>
          <div class="col-7 mb-2">
            <textarea type="text" class="form-control" name="breakdown_description" rows="1" placeholder="Write description.." required></textarea>
          </div>
          <div class="col-4 mb-2">
            <input type="text" class="form-control" name="qty" placeholder="enter quantity.." required>
          </div>
          <div class="col-1 mb-2">
            <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" data-repeater-delete>
              <i class="ti ti-trash icon"></i>
            </button>
          </div>
        </div>
      `;
      repeaterList.append(emptyItem);
    }

    modal.attr('action', url);
    modal.find('input[name=_method]').val('POST');
    $('#service-form')[0].reset();
  });
</script>
<script>
  $(document).on('click', '.update-service', function () {
    var mod_id = $(this).data('id');
    var modal = $('#service-form');
    var url = route('portal.service-items.update', mod_id);

    $('#form-title').text('Edit Bank');
    modal.attr('action', url);
    modal.find('input[name=_method]').val('PATCH');

    $.get(route('portal.service-items.edit', mod_id), function (data) {
      modal.find('#service-name').val(data.service_item.name);
      modal.find('#service-desc').val(data.service_item.description);
      modal.find('#service-unit').val(data.service_item.unit);
      modal.find('#service-duration').val(data.service_item.duration);
      modal.find('#service-amount').val(data.service_item.amount);
      modal.find('#service-kind').val(data.service_item.kind);
      modal.find('#service-vat-type').val(data.service_item.vat_type);
      modal.find('#form-submit-btn').text('UPDATE');

      var repeaterItems = data.service_breakdown;

      var repeaterList = modal.find('[data-repeater-list="service_breakdown_group"]');
      repeaterList.empty(); // Clear existing repeater items

      repeaterItems.forEach(function (item) {
        var newItem = `
          <div class="row mb-1" data-repeater-item>
            <div class="col-7 mb-2">
              <textarea type="text" class="form-control" name="breakdown_description" rows="1" placeholder="Write description.." required>${item.description}</textarea>
            </div>
            <div class="col-4 mb-2">
              <input type="text" class="form-control" name="qty" placeholder="enter quantity.." value="${item.qty}" required>
            </div>
            <div class="col-1 mb-2">
              <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" data-repeater-delete>
                <i class="ti ti-trash icon"></i>
              </button>
            </div>
          </div>
        `;
        repeaterList.append(newItem);
      });

      var existingItems = repeaterList.find('[data-repeater-item]').length;
      // If no existing items, add an empty item
      if (existingItems === 0) {
        var emptyItem = `
          <div class="row mb-1" data-repeater-item>
            <div class="col-7 mb-2">
              <textarea type="text" class="form-control" name="breakdown_description" rows="1" placeholder="Write description.." required></textarea>
            </div>
            <div class="col-4 mb-2">
              <input type="text" class="form-control" name="qty" placeholder="enter quantity.." required>
            </div>
            <div class="col-1 mb-2">
              <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" data-repeater-delete>
                <i class="ti ti-trash icon"></i>
              </button>
            </div>
          </div>
        `;
        repeaterList.append(emptyItem);
      }
    });
  });
</script>
@endsection
