@extends('_layouts.portal')

@section('title', ' Overpayments')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/tabs.css') }}">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/modals.css') }}">
@include('portal.reports.aging-report.ar-layout')
@endsection

@section('header-actions')
@endsection

@section('content')
<div class="container-fluid">
  <h3 class="fw-normal mb-2">Customer Overpayments</h3>
  sss
  <div id="tag_container">
    @include('portal.reports.overpayments.table')
  </div>
</div>
@endsection

@section('modals')
<!-- Update Customer Overpayments: Status && Remarks -->
  <div class="modal modal-right fade" id="modal-edit-co" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Overpayment Status</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Status</label>
              <select class="form-select">
                <option value="1">Unapplied</option>
                <option value="2">Refund</option>
                <option value="3">Unclaimed</option>
              </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Remarks</label>
            <textarea class="form-control" name="arc-remarks" rows="3" placeholder="Remarks"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary">Save changes</button>
        </div>
      </div>
    </div>
  </div>
@endsection

