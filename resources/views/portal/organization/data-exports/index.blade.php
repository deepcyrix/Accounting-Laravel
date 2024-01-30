@extends('_layouts.portal')

@section('title', $organization->name. ' Data Management')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
@endsection

@section('page-styles')
  @include('_partials.tables.styles.header-dark')
  <style>
    .icon-sm {
      font-size: 14px;
    }
  </style>
@endsection

@section('header-actions')
<div class="col-auto ms-auto">
  <div class="btn-list">
    @include('_partials.forms.search')
    @canany(['batch-delete sales-orders','export sales-orders'])
    @include('_partials.drop-actions', ['xlxs' => route('portal.reports.sales-xlsx'), 'import' => route('portal.sales-orders.import')])
    @endcanany
    <a class="btn btn-outline-primary" data-bs-toggle="offcanvas" href="#filtercanvas" role="button" aria-controls="offcanvasEnd"><i class="ti ti-filter icon ms-1"></i>
    </a>
  </div>
</div>
@endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="row g-0">
      <div class="col-3 d-md-block border-end">
        @include('portal.organization._partials.sidemenu')
      </div>
      <div class="col d-flex flex-column">
        <div class="card-body">
          <div class="mb-3">
            <h2 class="mt-1">
              Data Management
            </h2>
            <p>Here you can manage your export request history..</p>
            <form action="{{ route('portal.organization.data-management.store') }}" method="POST">
              @csrf
              <div class="row mb-0">
                <div class="col-4">
                  <label for="modules" class="form-label required">Modules</label>
                  <select id="modules-select" class="form-control" multiple name="modules[]" required>
                    <option value="select-all">Select All</option>
                    <option value="inflows">Inflows</option>
                    <option value="outflows">Outflows</option>
                    @foreach($modules as $module)
                      <option>{{ $module }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="col">
                  <label for="start_date" class="form-label required">Start Date</label>
                  <input type="date" value="{{ date('Y-m-d') }}" class="form-control" id="start_date" name="start_date" required>
                </div>
                <div class="col">
                  <label for="end_date" class="form-label required">End Date</label>
                  <input type="date" value="{{ date('Y-m-d') }}" class="form-control" id="end_date" name="end_date" required>
                </div>
                <div class="col">
                  <label for="submit" class="form-label">&nbsp;</label>
                  <button type="submit" class="btn btn-primary">
                    <i class="ti ti-download icon"></i>Process Download
                  </button>
                </div>
              </div>
            </form>
            <small>Processing time may take long when range is too big and too many data in selected modules..</small>
          </div>
          <div class="px-3 border">
            @include('portal.organization.data-exports.table')
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('modals')
@include('_partials.modals.batch-delete', ['url' => route('portal.sales-invoices.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Sales Invoice'])
@endsection

@section('offcanvas')
@endsection

@section('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.tables.ajax-table-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')
{{-- @include('_partials.calendar-js') --}}
<script type="text/javascript">
  var $modulesSelect = $('#modules-select');
  $modulesSelect.select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Module"
  });

  // Event handler for "inflows"
  $modulesSelect.on('select2:select', function(e) {
    if (e.params.data.id === 'inflows') {
      $modulesSelect.val([
        'acknowledgement-receipts',
        'sales-orders',
        'job-orders',
        'sales-invoices',
        'service-invoices',
        'progress-billing-invoices',
        'other-inflows'
      ]).trigger('change');
    }
  });

  // Event handler for "outflows"
  $modulesSelect.on('select2:select', function(e) {
    if (e.params.data.id === 'outflows') {
      $modulesSelect.val([
        'payment-requests',
        'budget-allocations',
        'cash-advances',
        'project-cash-advances',
        'cash-vouchers',
        'check-vouchers',
        'petty-cash-vouchers',
        'telex-vouchers'
      ]).trigger('change');
    }
  });

  $modulesSelect.on('select2:select', function(e) {
    if (e.params.data.id === 'select-all') {
      var optionValues = $modulesSelect.find('option').map(function() {
        return this.value;
      }).get();
      optionValues = optionValues.filter(function(value) {
        return value !== 'select-all' && value !== 'inflows' && value !== 'outflows';
      });
      $modulesSelect.val(optionValues).trigger('change');
    }
  });

  $modulesSelect.on('select2:unselect', function(e) {
    if (e.params.data.id === 'select-all') {
      $modulesSelect.val([]).trigger('change');
    }
  });
</script>
@endsection
