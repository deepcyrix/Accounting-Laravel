@extends('_layouts.portal')

@section('title','Approver')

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
          @cannot('list approvers')
            <div id="error-section">
              <div class="empty">
                <div class="mb-4">
                  <img src="{{ asset('doi/images/illustrations/403.png') }}" height="128" alt="Restricted Access">
                </div>
                <p class="empty-title">Access Denied</p>
                <p class="empty-subtitle text-muted">
                    Your account has restricted access to this page. <br>Please contact your organization admin or customer support for assistance.
                </p>
              </div>
            </div>
          @endcannot
          @can('list approvers')
          {{-- <h2 class="mt-1 mb-4">Approvers</h2> --}}
          <div class="row mb-3">
            <div class="col-4">
              @include('_partials.forms.search')
            </div>
            <div class="col-auto ms-auto">
              <div class="d-flex align-items-center">
                @can('create approvers')
                  <a class="btn btn-primary store-approver me-2" data-bs-toggle="modal" data-bs-target="#modal-edit-approver">
                    <i class="ti ti-plus icon"></i>
                    New
                  </a>
                @endcan
                @canany(['export approvers', 'batch-delete approvers'])
                  @include('_partials.drop-actions', [
                    // 'xlxs' => route('portal.master-lists.customers-xlsx')
                  ])
                @endcanany
              </div>
            </div>
          </div>
          <div id="tag_container">
            @include('portal.organization.master-lists.approvers.table')
          </div>
          @endcan
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('modals')
@include('_partials.modals.repeater-delete')
@include('_partials.modals.batch-delete', ['url' => route('portal.approvers.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Approver'])
<div class="modal modal-right large fade" id="modal-edit-approver" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="form-title">Add Approver</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="" class="needs-validation" novalidate id="approver-form" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        <div class="modal-body">
          <div class="mb-3">
            <div class="d-flex py-1 align-items-center">
              <div class="flex-fill">
                <div class="form-label required">Name</div>
                <input type="text" id="approver-name" name="name" placeholder="enter name.." class="form-control" required/>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <div class="d-flex py-1 align-items-center">
              <div class="flex-fill">
                <div class="form-label required">Position</div>
                <input type="text" id="approver-pos" name="position" placeholder="write position.." class="form-control" required/>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Remarks</label>
            <textarea class="form-control" name="remarks" rows="3" placeholder="Remarks"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn flex-grow-1" data-bs-dismiss="modal">Close</button>
          <button type="submit" id="form-submit-btn" class="btn btn-primary flex-grow-1">Save</button>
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
<script>
  $(document).on('click', '.store-approver', function () {
    var url = route('portal.approvers.store');
    var modal = $('#approver-form');

    $('#form-title').text('Add Approver');

    modal.attr('action', url);
    modal.find('input[name=_method]').val('POST');
    // console.log(modal.find('input[name=_method]').val());

    //Clears out the whole inputs in the form
    $(':input', '#approver-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>

<script>
  $(document).on('click', '.update-approver', function () {
    var apv_id = $(this).data('id');
    var modal = $('#approver-form');
    var url = route('portal.approvers.update', apv_id);

    $('#form-title').text('Edit Approver');
    modal.attr('action', url);
    modal.find('input[name=_method]').val('PATCH');

    $.get(route('portal.approvers.edit', apv_id), function (data) {
      modal.find('#approver-name').val(data.name);
      modal.find('#approver-pos').val(data.position);
      modal.find("textarea[name='remarks']").val(data.remarks);
      modal.find('#form-submit-btn').text('Update');
    });
  });
</script>
@endsection
