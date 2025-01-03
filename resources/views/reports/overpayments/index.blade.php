@extends('_layouts.'.userside())

@section('title', ' Overpayments')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/tabs.css') }}">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/modals.css') }}">
<style>
  .alert-container .alert{
    width: 448px;
    margin-bottom: 0px;
  }
</style>
@include('reports.aging-report.ar-layout')
@endsection

@section('header-actions')
<div class="col-auto ms-auto">
  <div class="alert-container d-flex justify-content-end p-0 m-0" id="alert-con">
    @include('_partials.error-alert')
    @include('_partials.warning-alert')
    @include('_partials.danger-alert')
    @include('_partials.info-alert')
  </div>
  {{-- <div class="btn-list">
    <button onclick="exportToExcel()" class="btn btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Export table to excel">
      <i class="ti ti-file-analytics icon"></i> Export
    </button>
  </div> --}}
  <div class="dropdown ps-2">
    <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
      <i class="ti ti-file-export me-2 icon"></i> Export
    </button>
    <div class="dropdown-menu dropdown-menu-end">
      <a class="dropdown-item cursor-pointer" data-bs-target="#entity-export" data-bs-toggle="modal">
        <i class="ti ti-file-type-xls icon me-2"></i> Excel
      </a>
      <a class="dropdown-item" href="{{ route('portal.overpayments.generatePdf', request()->all()) }}" target="_blank">
        <i class="ti ti-file-type-pdf icon me-2"></i> PDF
      </a>
    </div>
  </div>
</div>
@endsection

@section('content')
<div class="container-fluid">
  <h3 class="fw-normal mb-2">Customer Overpayments</h3>
  <div id="tag_container">
    @include('reports.overpayments.table')
  </div>
</div>
@endsection

@section('modals')
<!-- Update Customer Overpayments: Status && Remarks -->
  <div class="modal modal-right fade" id="modal-edit-overpayments" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Edit Overpayment Status</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form id="overpayments-form" method="POST">
            @csrf
            <input type="hidden" name="amount" id="credit-amount" required>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Status</label>
                <select class="form-select" id="op-status" name="status" required>
                  <option value="unapplied">Unapplied</option>
                  <option value="refund">Refund</option>
                  <option value="unclaimed">Unclaimed</option>
                </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Remarks</label>
              <textarea class="form-control" id="op-remarks" name="remarks" rows="3" placeholder="Remarks">
              </textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Save changes</button>
          </div>
        </form>
        </div>
    </div>
  </div>
@endsection

@section('page-scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script>
<script type="text/javascript">
  $('#modal-edit-overpayments').on('show.bs.modal', function(e) {
    var link = $(e.relatedTarget),
      url = link.data('url'),
      credit = link.data('credit'),
      status = link.data('status'),
      remarks = link.data('remarks'),
      modal = $(this);
    $('#overpayments-form').attr('action', url);
    $('#credit-amount').val(credit);
    if(status != ''){
      $('#op-status').val(status);
    }
    if(remarks != ''){
      $('#op-remarks').val(remarks);
    }
  });
</script>
<script>
  function exportToExcel() {
    const tables = document.querySelectorAll('table');
    const wb = XLSX.utils.book_new();

    tables.forEach((table, index) => {
      const ws = XLSX.utils.table_to_sheet(table);
      XLSX.utils.book_append_sheet(wb, ws, 'Table ' + (index + 1));
    });

    XLSX.writeFile(wb, 'quick_export_overpayments.xlsx');
  }
</script>
@endsection
