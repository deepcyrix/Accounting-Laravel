@extends('_layouts.portal')

@section('title','Chart Of Account Configurations')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<style type="text/css">
  .dtheader {
    background: #fff !important; color: #1ea1f1 !important; /*206bc4*/
  }
  .alert-container .alert{
    width: 448px;
    margin-bottom: 0px;
  }
</style>
@endsection

@section('header-actions')
<div class="col-auto ms-auto">
  <div class="alert-container p-0" id="alert-con" >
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
        @include('portal.organization._partials.sidemenu')
      </div>
      <div class="col d-flex flex-column mb-4">
        <div class="card-body">
          <!-- Header -->
          <div class="card mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
              <div>
                <h3 class="card-title mb-1"><i class="ti ti-hierarchy-3 me-1"></i> Chart of Account Configurations</h3>
                <small class="text-muted">List of all account groups used in the chart of accounts.</small>
              </div>
              <div>
                <a href="#" 
                  class="btn btn-primary store-record"
                  data-url="{{ route('portal.organization.chart-accounts.store') }}"
                  data-bs-toggle="modal" 
                  data-bs-target="#modal-coa-form">
                  <i class="ti ti-plus me-1"></i> Create New Account Group
                </a>
                <a href="{{ route('portal.organization.chart-accounts.archives') }}" 
                  id="archive-btn" 
                  class="btn btn-outline-primary ms-2">
                  <i class="ti ti-archive icon mx-0"></i>
                </a>
              </div>
            </div>
          </div>

          <!-- Filters -->
          <div class="card mb-3">
            <div class="card-body">
              <div class="col-md-4">
                @include('_partials.forms.search')
              </div>
            </div>
          </div>

          <!-- Chart of Accounts Table -->
          <div class="mb-3">
            <ul class="nav nav-tabs">
              
              <!-- All Tab -->
              <li class="nav-item cursor-pointer">
                <a 
                  class="nav-link {{ !$filter ? 'active' : '' }}" 
                  href="{{ route('portal.organization.chart-accounts.index', ['filter' => '']) }}"
                >
                  All
                </a>
              </li>

              <!-- Dynamic Parent Tabs -->
              @foreach($roots as $root)
                <li class="nav-item cursor-pointer">
                  <a
                    class="nav-link {{ $filter === $root->label_name ? 'active' : '' }}"
                    href="{{ route('portal.organization.chart-accounts.index', ['filter' => $root->label_name]) }}"
                  >
                    {{ $root->label_name }}
                  </a>
                </li>
              @endforeach

            </ul>
          </div>

          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h4 class="mb-0"><i class="ti ti-table me-1"></i> </h4>
              <span class="badge bg-secondary">Total Accounts: {{ $chart_accounts->count() }}</span>
            </div>

            <div class="tag_container">
              @include('portal.organization.chart-account-configurations.table')
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</div>
@endsection


@section('modals')

  <div class="modal modal-blur fade" id="modal-coa-form" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title coa-title">New Chart of Account (COA)</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="" id="coa-form" novalidate class="needs-validation" method="POST" enctype="multipart/form-data">
          @csrf
          @method("PATCH")
          <div class="modal-body">
            @livewire('core.chart-account.modal-form.form-input')
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-success">Save</button>
          </div>
        </form>

      </div>
    </div>
  </div>

@include('_partials.modals.delete', ['entity' => 'Chart Of Account'])
{{-- @include('_partials.modals.batch-delete', ['url' => route(userSide().'.customers.batchDelete')])
@include('_partials.modals.export', ['url' => route('portal.customers.export')]) --}}
@endsection

@section('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('doi/js/vendors/regex.js') }}"></script>
@endsection

@section('page-scripts')

@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
@include('_partials.modals.delete-js')

<script>
  $(document).on('click', ".store-record", function() {
    var url =  $(this).data('url');
    var form = $("#coa-form");
    form.attr('action', url);
    form.find('input[name=_method]').val('POST');
    $('.coa-title').html('New Chart of Account (COA)');

    Livewire.dispatch(`loadForm`,  ['create']);
  });
  $(document).on('click', ".update-record", function () {
    var url =  $(this).data('url');
    var form = $("#coa-form");
    var coa_id = $(this).data('id');
    $('.coa-title').html('Update Chart of Account');

    form.attr('action', url);
    form.find('input[name=_method]').val('PATCH');
    Livewire.dispatch(`loadForm`,  ['update',coa_id]);
  });
</script>

@endsection
