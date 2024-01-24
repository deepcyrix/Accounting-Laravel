@extends('_layouts.'. userside())

@section('title', 'Address Book for '. $modelClass->entry)

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" href="{{ asset('doi/css/styles/interface/plugins/sweetalert2.min.css')}}">
@endsection

@section('page-styles')
  @include('_partials.tables.styles.header-dark')
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.forms.search')
      <a data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"
        href="#" class="btn btn-primary store-record">
          <i class="ti ti-map icon"></i>
        Add Address
      </a>
      {{-- @include('_partials.drop-actions') --}}
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  <div class="perspect-list">
    <div class="row">
      @forelse($modelClass->addresses as $address)
        <div class="dip-link col-lg-4 col-md-6 mb-3 d-flex align-items-stretch">
        <div class="card dip-item w-100">
          <div class="card-header align-items-start border-0">
            <div>
              <div class="card-title">
                <a href="" target="_blank">
                  {{ ucfirst($address->type) ?? '-' }}
                  {{-- ({{ $address->is_active == true ? 'default '.$address->type : '-' }}) --}}
                  {{ $address->is_active == true ? '(default address)' : '' }}
                </a>
              </div>
            </div>
            <div class="card-actions" style="z-index: 99">
              <div class="dropdown">
                <a href="javascript:void(0);" class="card-dropdown" data-bs-toggle="dropdown" aria-expanded="false">
                  <i class="ti ti-dots-vertical icon"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-end" style="">
                  <a class="dropdown-item me-1 update-record" data-id="{{ $address->id }}" data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>Edit
                  </a>
                  <a class="dropdown-item" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('core.addresses.destroy', $address->id) }}"><i class="ti ti-trash"></i>Delete
                  </a>
                </div>
              </div>
            </div>
          </div>
          <div class="card-body d-flex flex-column pt-0">
            <div class="row g-2 align-items-center">
              <div class="col">
                <h4 class="card-title m-0">
                  <form action="{{ route('core.addresses.setActive', [ 'model'=> class_basename($modelClass) ,'id'=> encrypt($modelClass->code)]) }}" method="POST">
                    @csrf
                    <input type="hidden" name="address_id" id="address_id" value="{{ $address->id }}">
                    @if( $address->is_active == true )

                    @else
                      <button type="submit" class="btn btn-primary">Set as Default</button>
                    @endif
                  </form>
                  {{-- <a href="#">{{ $address->is_active == true ? '' : 'Set as Default' }}</a> --}}
                </h4>
                <div class="text-muted">
                  {!! $address?->entry ?? '-' !!}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      @empty
        No Items Found
      @endforelse
    </div>
    <div class="text-center mt-4">
      {!! $modelClass->addresses()->paginate()->render() !!}
    </div>
  </div>
  {{-- <div class="card">
    <div class="table-responsive">
      <table class="table card-table table-vcenter text-nowrap datatable">
        <thead>
          <tr>
            <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
            <th class="dtheader">Line 1</th>
            <th class="dtheader">Line 2</th>
            <th class="dtheader">City</th>
            <th class="dtheader">Region</th>
            <th class="dtheader">Country</th>
            <th class="dtheader">Zip/Postal Code</th>
            <th class="dtheader text-center">Created At</th>
            <th class="dtheader text-center">Actions</th>
          </tr>
        </thead>
        <tbody id="entitybody">
          @forelse ($modelClass->addresses as $address)
          <tr>
            <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $address->id }}">
            </td>
            <td>{{ $address->line }}</td>
            <td>{{ $address->line2 }}</td>
            <td>{{ $address->city }}</td>
            <td>{{ $address->region }}</td>
            <td>{{ $address->country }}</td>
            <td>{{ $address->zip }}</td>
            <td class="text-center">{{ $address->created_at?->diffForHumans() }}</td>
            <td class="text-center">
              <span class="text-nowrap">
                <a class="me-1 update-record" data-id="{{ $address->id }}" data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
                </a>
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('core.addresses.destroy', $address->id) }}"><i class="ti ti-trash"></i>
                </a>
              </span>
              <a style="cursor:pointer;" class="px-0 py-2" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
                <i class="ti ti-dots-vertical"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="javascript:void(0);"><i class="ti ti-file-symlink me-1"></i>View PRF</a></li>
                <li><a class="dropdown-item" href="javascript:void(0);"><i class="ti ti-file-report me-1"></i>View Liquidation</a></li>
                <li>
                  <hr class="dropdown-divider">
                </li>
                <li><a class="dropdown-item" href="javascript:void(0);">Separated link</a></li>
              </ul>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="9" class="text-center">
              <div class="empty">
                <div class="mb-3">
                  <i class="ti ti-mood-sad icon" style="font-size: 3rem"></i>
                </div>
                <p class="empty-title">No results found</p>
                <p class="empty-subtitle text-muted">
                  Try adjusting your search or filter to find what you're looking for.
                </p>
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
      </div>
      <div class="px-3">
        {!! $modelClass->addresses()->paginate()->render() !!}
      </div>
  </div>   --}}
</div>
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="entity-add" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-map me-1"></i><span id="form-title">Add Address</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
    <div class="offcanvas-body">
      <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PATCH')
      <div class="row">
        {{-- <div class="mb-3">
          <label class="form-label required">Module</label>
          <select class="module-select" name="module" id="mod-type" required>
            <option></option>
            <option value="User">User</option>
            <option value="Organization">Organization</option>
            <option value="Customer">Customer</option>
            <option value="Vendor">Vendor</option>
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please select module type
          </div>
        </div> --}}
        <div class="mb-3">
          {{-- <label class="form-label">Module</label> --}}
          <input type="hidden" name="selentries[]" value="{{ $modelClass->id }}">
          <input type="hidden" name="module" id="module" class="form-control" value="{{ class_basename($modelClass) }}" readonly>
        </div>
        <div class="mb-3">
          <label class="form-label required">Type</label>
          <select class="basic tblr-input-round" name="type" id="address-type" required>
            <option value=""></option>
            <option value="primary">Primary</option>
            <option value="billing">Billing</option>
            <option value="others">Others</option>
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please select address type
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Line 1</label>
          <textarea class="form-control" id="line" name="line" placeholder="Write address line 1.." rows="3" required></textarea>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter address line 1
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Line 2 (Optional)</label>
          <textarea class="form-control" id="line2" name="line2" placeholder="Write address line 2.." rows="3"></textarea>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter address line 2
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">City</label>
          <input type="text" class="form-control" name="city" placeholder="Enter city name" id="validationCity" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter city name
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Region</label>
          <input type="text" class="form-control" name="region" placeholder="Enter region name" id="validationRegion" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter region name
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Country</label>
          <input type="text" class="form-control" name="country" placeholder="Enter country name" id="validationCountry" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter country name
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Zip/Postal Code</label>
          <input type="number" maxlength="7" class="form-control" name="zip" placeholder="Enter zip code" id="validationZip" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter zip code
          </div>
        </div>
      </div>
    </div>
    <div class="offcanvas-footer">
      <button id="form-submit-btn" class="btn btn-primary float-end" type="submit">
        SAVE
      </button>
    </div>
  </form>
</div>
@endsection

@section('modals')
@include('_partials.modals.delete', ['entity' => 'Address'])
@endsection

@section('vendor-scripts')
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.tables.ajax-table-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')

<script>
  $("#address-type").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Type..",
    dropdownParent: $('#entity-add')
  });
  $(".module-select").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Module..",
    dropdownParent: $('#entity-add')
  });
</script>
<script>
  $(document).on('click', '.store-record', function () {
    var url = route('core.addresses.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Address');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');
    offcanvas.find('#address-type').val('').trigger('change');

    //Clears out the whole inputs in the form
    $(':input','#offcanvas-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>

<script>
  $(document).on('click', '.update-record', function () {
    var mod_id = $(this).data('id');
    var offcanvas = $('#offcanvas-form');
    var url = route('core.addresses.update', mod_id);

    $('#form-title').text('Edit Address');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('core.addresses.edit', mod_id), function (data) {
      offcanvas.find('#address-type').val(data.type).trigger('change');
      offcanvas.find('#line').val(data.line);
      offcanvas.find('#line2').val(data.line2);
      offcanvas.find('input[name="city"]').val(data.city);
      offcanvas.find('input[name="region"]').val(data.region);
      offcanvas.find('input[name="country"]').val(data.country);
      offcanvas.find('input[name="zip"]').val(data.zip);
      offcanvas.find('#form-submit-btn').text('UPDATE');
    });
  });
</script>
@endsection
