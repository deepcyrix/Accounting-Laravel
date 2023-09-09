@extends('_layouts.portal')

@section('title', 'Acknowledgement Receipts')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
@endsection

@section('page-styles')
  @include('_partials.tables.styles.header-dark')
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.forms.search')
      @can('create acknowledgmentreceipts')
      <a href="{{ route('portal.acknowledgement-receipts.create') }}" id="create-btn" class="btn btn-primary store-record">
        <i class="ti ti-plus icon"></i>
        New Receipt
      </a>
      @endcan
      @canany(['delete acknowledgmentreceipts','restore acknowledgmentreceipts','permanent-delete acknowledgmentreceipts'])
      <a href="{{ route('portal.acknowledgement-receipts.archives') }}" id="archive-btn" class="btn btn-outline-primary">
        <i class="ti ti-archive icon"></i>
        Archive
      </a>
      @endcanany
      @canany(['batch-delete acknowledgmentreceipts','export acknowledgmentreceipts'])
      @include('_partials.drop-actions', [
        'xlxs' => route('portal.reports.receipts-xlsx')
      ])
      @endcanany
      @include('_partials.filter-anchor')
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  @widget('acknowledgement_receipt')
  <div id="tag_container">
    @include('portal.inflows.acknowledgement-receipts.table')
  </div>
</div>
@endsection

@section('modals')
@include('_partials.modals.batch-delete', ['url' => route('portal.acknowledgement-receipts.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Acknowledgement Receipts'])
@endsection

@section('offcanvas')
@include('_partials.filter-offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="add-org" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-building-skyscraper me-1"></i><span id="form-title">Add Organization</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
    <div class="offcanvas-body">
      @csrf
      @method('PATCH')
      <div class="row">
        <div class="mb-3">
          <label class="form-label required">Platforms <i>(can select multiple)</i></label>
          <select id="platform-select" class="platformselect" name="platforms[]" multiple required>
            {{-- @foreach($platforms as $platform)
              <option value="{{ $platform->id }}">{{ $platform->name }}</option>
            @endforeach --}}
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter platform name
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Organization Name</label>
          <input type="text" class="form-control" name="name" placeholder="Enter organization name" id="validationName" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter organization name
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Type</label>
          <select class="basic tblr-input-round" name="type" id="org-type" required>
            <option></option>
            <option value="local">Local</option>
            <option value="foreign">Foreign</option>
            <option value="deep">deep</option>
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please select organization type
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Status</label>
          <select class="basic tblr-input-round" name="status" id="org-status" required>
            <option></option>
            <option value="onboarding" selected>Onboarding</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
            <option value="archived">Archived</option>
          </select>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please select status
          </div>
        </div>
        <div class="mb-3">
          <div class="d-flex py-1 align-items-center">
            <span id="logo-span" class="avatar avatar-lg me-2" style="background-image: url({{ asset('doi/assets/branding/fw-logo-icon.png')  }})"></span>
              <div class="flex-fill">
                <div class="form-label">Logo <i>(Optional)</i></div>
                <input type="file" name="logo" class="form-control" />
                <span>Please upload image less than 5MB.</span>
              </div>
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

@section('vendor-scripts')
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.tables.ajax-table-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')

@include('_partials.calendar-js')
<script type="text/javascript">
  $(".platformselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Platforms..",
    dropdownParent: $('#add-org')
  });
  $("#org-status").select2({
    placeholder: "Select Status",
    dropdownAutoWidth: true,
    allowClear: true,
    width: '100%',
    dropdownParent: $('#add-org')
  });
  $("#org-type").select2({
    placeholder: "Select Type",
    dropdownAutoWidth: true,
    allowClear: true,
    width: '100%',
    dropdownParent: $('#add-org')
  });
</script>
@endsection
