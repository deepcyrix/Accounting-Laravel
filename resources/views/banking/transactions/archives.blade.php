@extends('_layouts.portal')

@section('title', 'Archived Bank Transactions')

@section('vendor-styles')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/tabs.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
<style>
	#bank-views .nav-link.active { background: #fff !important }
	.checked-recon {
		background: var(--tblr-teal);
		padding: 2px 3px 0px 3px;
		border-radius: 20px;
	}
	.checked-recon > i {
		font-size: 1.11em;
		color: white;
		font-weight: 800;
	}
	.fs-autogen { font-size: 1.12em; }
	.icon-copy { 
		font-size:1.3em;
		font-weight: 200 !important;
	}
	#mdl-banktrans-info .list-group-item {
		background: transparent !important;
	}

</style>
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @include('_partials.forms.search')
      {{-- @canany(['batch-restore sales-orders','batch-permanent-delete sales-orders'])
      @include('_partials.drop-actions-archives')
      @endcanany --}}
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  <div class="alert-container p-0 m-0" id="alert-con">
    @include('_partials.error-alert')
    @include('_partials.warning-alert')
    @include('_partials.danger-alert')
    @include('_partials.info-alert')
  </div>
  @include('banking.transactions.table-archives')
  {{-- <div id="tag_container">
  </div> --}}
</div>
@endsection

@section('modals')
<!--RESTORE MODAL -->
<x-modal.restore id="entity-restore" form="entity-restore-form">
  <!--message variable optional message="message" -->
</x-modal.restore>

@include('_partials.modals.delete', ['entity' => 'Bank Account'])
@endsection

@section('offcanvas')
@endsection

@section('vendor-scripts')
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
{{-- @include('_partials.tables.ajax-table-js') --}}
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')
@endsection
