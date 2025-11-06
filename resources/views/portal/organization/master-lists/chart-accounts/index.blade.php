@extends('_layouts.portal')

@section('title','Chart Of Accounts')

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
        @include('portal.organization._partials.masterlist-sidemenu')
      </div>
      <div class="col d-flex flex-column mb-4">
        <div class="card-body">
          <!-- Header -->
          <div class="card mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
              <div>
                <h3 class="card-title mb-1"><i class="ti ti-hierarchy-3 me-1"></i> Chart of Accounts</h3>
                <small class="text-muted">List of all accounts used in the accounting system.</small>
              </div>
              <div>
                <a href="#" 
                  class="btn btn-primary store-record"
                  data-bs-toggle="modal" 
                  data-bs-target="#modal-coa-form">
                  <i class="ti ti-plus me-1"></i> Create New Account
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
          <!-- Sample Layout -->
          {{-- <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h4 class="mb-0"><i class="ti ti-table me-1"></i> Accounts Listing</h4>
              <span class="badge bg-secondary">Total Accounts: 12</span>
            </div>

            <div class="card-body p-0">
              <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                  <thead class="table-light">
                    <tr>
                      <th class="dtheader" style="width: 10%">Code</th>
                      <th class="dtheader" style="width: 25%">Account Name</th>
                      <th class="dtheader" style="width: 25%">Description</th>
                      <th class="dtheader" style="width: 10%">Normal Balance</th>
                      <th style="width: 10%" class="dtheader text-center">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>1000</td>
                      <td>Cash on Hand</td>
                      <td>Resources owned by the organization</td>
                      <td>Debit</td>
                      <td class="text-center">
                        <!-- Dropdown inside the accordion button -->
                        <div class="dropdown ms-2">
                          <a href="#" class="text-muted" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="ti ti-dots-vertical icon"></i>
                          </a>
                          <div class="dropdown-menu dropdown-menu-end">
                            <a 
                              href="#" 
                              class="dropdown-item update-record"
                              data-bs-toggle="modal" 
                              data-bs-target="#modal-coa-form"
                              >
                              <i class="ti ti-pencil"></i> Edit
                            </a>
                            <a href="#" 
                              class="dropdown-item text-danger delete-btn"
                              data-bs-toggle="modal" 
                              data-bs-target="#entity-delete"
                              >
                              <i class="ti ti-trash"></i> Delete
                            </a>
                          </div>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <td>1100</td>
                      <td>Accounts Receivable</td>
                      <td>Obligations or debts owed to outsiders</td>
                      <td>Debit</td>
                      <td class="text-center">
                        <!-- Dropdown inside the accordion button -->
                        <div class="dropdown ms-2">
                          <a href="#" class="text-muted" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="ti ti-dots-vertical icon"></i>
                          </a>
                          <div class="dropdown-menu dropdown-menu-end">
                            <a 
                              href="#" 
                              class="dropdown-item update-record"
                              data-bs-toggle="modal" 
                              data-bs-target="#modal-coa-form"
                              >
                              <i class="ti ti-pencil"></i> Edit
                            </a>
                            <a href="#" 
                              class="dropdown-item text-danger delete-btn"
                              data-bs-toggle="modal" 
                              data-bs-target="#entity-delete"
                              >
                              <i class="ti ti-trash"></i> Delete
                            </a>
                          </div>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <td>2000</td>
                      <td>Accounts Payable</td>
                      <td>Owner’s residual interest in the organization.</td>
                      <td>Credit</td>
                      <td class="text-center">
                        <!-- Dropdown inside the accordion button -->
                        <div class="dropdown ms-2">
                          <a href="#" class="text-muted" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="ti ti-dots-vertical icon"></i>
                          </a>
                          <div class="dropdown-menu dropdown-menu-end">
                            <a 
                              href="#" 
                              class="dropdown-item update-record"
                              data-bs-toggle="modal" 
                              data-bs-target="#modal-coa-form"
                              >
                              <i class="ti ti-pencil"></i> Edit
                            </a>
                            <a href="#" 
                              class="dropdown-item text-danger delete-btn"
                              data-bs-toggle="modal" 
                              data-bs-target="#entity-delete"
                              >
                              <i class="ti ti-trash"></i> Delete
                            </a>
                          </div>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <td>3000</td>
                      <td>Owner’s Capital</td>
                      <td>Revenue earned from business operations</td>
                      <td>Credit</td>
                      <td class="text-center">
                        <!-- Dropdown inside the accordion button -->
                        <div class="dropdown ms-2">
                          <a href="#" class="text-muted" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="ti ti-dots-vertical icon"></i>
                          </a>
                          <div class="dropdown-menu dropdown-menu-end">
                            <a 
                              href="#" 
                              class="dropdown-item update-record"
                              data-bs-toggle="modal" 
                              data-bs-target="#modal-coa-form"
                              >
                              <i class="ti ti-pencil"></i> Edit
                            </a>
                            <a href="#" 
                              class="dropdown-item text-danger delete-btn"
                              data-bs-toggle="modal" 
                              data-bs-target="#entity-delete"
                              >
                              <i class="ti ti-trash"></i> Delete
                            </a>
                          </div>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <td>5000</td>
                      <td>Construction Expense</td>
                      <td>Costs incurred in earning revenue.</td>
                      <td>Debit</td>
                      <td class="text-center">
                        <!-- Dropdown inside the accordion button -->
                        <div class="dropdown ms-2">
                          <a href="#" class="text-muted" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="ti ti-dots-vertical icon"></i>
                          </a>
                          <div class="dropdown-menu dropdown-menu-end">
                            <a 
                              href="#" 
                              class="dropdown-item update-record"
                              data-bs-toggle="modal" 
                              data-bs-target="#modal-coa-form"
                              >
                              <i class="ti ti-pencil"></i> Edit
                            </a>
                            <a href="#" 
                              class="dropdown-item text-danger delete-btn"
                              data-bs-toggle="modal" 
                              data-bs-target="#entity-delete"
                              >
                              <i class="ti ti-trash"></i> Delete
                            </a>
                          </div>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div> --}}


          <!-- The Real Deal -->
          <div id="tag_container">
            @livewire('core.chart-account.masterlist.list-table')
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
