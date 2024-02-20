@extends('_layouts.'.userside())

@section('title', 'Dynamic Reports')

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
</div>
<form id="reportForm">
  <div class="row">
    <div class="col-3 mb-3">
      <label for="mainTable" class="form-label">Select Main Table</label>
      <select class="form-select" id="mainTable" name="mainTable">
        <option selected>Select Module</option>
        <optgroup label="Banking">
          <option value="{{ encrypt('bank_accounts') }}">Bank Accounts</option>
          <option value="{{ encrypt('bank_transactions') }}">Bank Transactions</option>
          <option value="{{ encrypt('bank_balances') }}">Bank Balances</option>
        </optgroup>
        <optgroup label="Inflows">
          <option value="{{ encrypt('sales_orders') }}">Sales Orders</option>
          <option value="{{ encrypt('job_orders') }}">Job Orders</option>
        </optgroup>
        <optgroup label="Outflows">
          <option value="payment_requests">Payment Requests</option>
        </optgroup>
      </select>
    </div>
    <div class="col-3 mb-3">
        <label for="relatedTables" class="form-label">Select Related Tables</label>
        <select multiple class="form-select" id="relatedTables" name="relatedTables[]">
          <optgroup label="Banking">
            <option value="{{ encrypt('bank_accounts') }}">Bank Accounts</option>
            <option value="{{ encrypt('bank_transactions') }}">Bank Transactions</option>
            <option value="{{ encrypt('bank_balances') }}">Bank Balances</option>
          </optgroup>
          <optgroup label="Inflows">
            <option value="{{ encrypt('sales_orders') }}">Sales Orders</option>
            <option value="{{ encrypt('job_orders') }}">Job Orders</option>
          </optgroup>
          <optgroup label="Outflows">
            <option value="payment_requests">Payment Requests</option>
          </optgroup>
        </select>
    </div>
    <div class="col-3 mb-3">
        <label for="mainTableColumns" class="form-label">Select Columns from Main Table</label>
        <select multiple class="form-select" id="mainTableColumns" name="mainTableColumns[]">
            <!-- Options for columns from main table -->
        </select>
    </div>
    <div class="col-3 mb-3">
        <label for="relatedTableColumns" class="form-label">Select Columns from Related Tables</label>
        <select multiple class="form-select" id="relatedTableColumns" name="relatedTableColumns[]">
            <!-- Options for columns from related tables -->
        </select>
    </div>
  </div>
  <button type="submit" class="btn btn-primary">Generate Report</button>
</form>
@endsection

@section('content')
<div class="container-fluid">
  <h3 class="fw-normal mb-2">Dynamic Report</h3>
  <div id="tag_container">
    @include('reports.dynamic.table')
  </div>
</div>
@endsection

@section('page-scripts')
<script>
  $('.form-select').select2();
</script>
<script>
  $('#mainTable').change(function() {
    var mainTable = $(this).val();
    $.ajax({
        url: route('portal.dynamic-reports.fetch'),
        type: 'POST',
        data: {
            table: mainTable
        },
        // success: function(response) {
        //   $('#mainTableColumns').empty();
        //   response.columns.forEach(column => {
        //     $('#mainTableColumns').append(`<option value="${column}">${column}</option>`);
        //   });
        // },
        success: function(response) {
          var columns = response.columns;
          $('#mainTableColumns').empty();
          $.each(columns, function(columnName, formattedName) {
              $('#mainTableColumns').append('<option value="' + columnName + '">' + formattedName + '</option>');
          });
        },
        error: function(xhr, status, error) {
            console.error(error);
        }
    });
  });
</script>
@endsection
