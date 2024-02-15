@extends('_layouts.portal')

@section('title', 'User Invitations')

@section('vendor-styles')
@endsection

@section('page-styles')
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      <div class="dropdown">
        <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
          <i class="ti ti-command me-1"></i> Bulk Actions
        </button>
        <div class="dropdown-menu dropdown-menu-end">
          <a class="dropdown-item" data-bs-target="#batch-delete" data-bs-toggle="modal">
            <i class="ti ti-trash me-2"></i> Delete Selected
          </a>
          <a class="dropdown-item" data-bs-target="#entity-resend" data-bs-toggle="modal">
            <i class="ti ti-send me-2"></i> Resend Selected
          </a>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
    @include('_partials.error-alert')
    @include('_partials.warning-alert')
    @include('_partials.danger-alert')
    @include('_partials.info-alert')
  </div>
  <div class="card">
    <div class="row g-0">
      <div class="col-3 d-md-block border-end">
        @include('portal.organization._partials.sidemenu')
      </div>
      <div class="col d-flex flex-column mb-4">
        <div class="card-body">
          <div class="row mb-3">
            <div class="col-4">
              @include('_partials.forms.search')
            </div>
          </div>
          <div id="tag_container">
            @include('portal.organization.invitations.table')
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('modals')
<div class="modal modal-blur fade" id="entity-resend" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-info"></div>
      <div class="modal-body text-center py-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-info icon-lg icon-tabler icon-tabler-send" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
          <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
          <line x1="10" y1="14" x2="21" y2="3"></line>
          <path d="M21 3l-6.5 18a0.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a0.55 .55 0 0 1 0 -1l18 -6.5"></path>
        </svg>
        <h3>Are you sure?</h3>
        <div class="text-muted">Do you really want to resend this invitation?</div>
      </div>
      <div class="modal-footer">
        <div class="w-100">
          <div class="row">
            <div class="col">
              <a href="#" class="btn w-100" data-bs-dismiss="modal">
                Cancel
              </a>
            </div>
            <div class="col">
              <form action="{{ route('portal.organization.invitations.batchResend') }}" id="entity-resend-form" method="POST">
                @csrf
                <input type="hidden" name="bulkids" id="bulkids" required>
                <button type="submit" class="btn btn-info w-100">
                  Resend
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@include('_partials.modals.batch-delete', ['url' => route('portal.organization.invitations.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Invited User'])
@endsection

@section('offcanvas')
@endsection

@section('vendor-scripts')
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
  $(function() {
   $('.copy-url').on('click', function () {
    let alert = document.getElementById("alert-success")
      alert.classList.remove("d-none");
      document.getElementById("success-msg").innerHTML = 'Invitation link has been copied to clipboard.' + 'Copy success!'
      setTimeout(function() {
        alert.classList.add('fade-out');
      }, 1100);
    });
  });
</script>
<script type="text/javascript">
  $('.grid-cell-copyable').off('click').on('click', function (e) {
    var content = $(this).data('content');
    var $temp = $('<input>');
    $("body").append($temp);
    $temp.val(content).select();
    document.execCommand("copy");
    $temp.remove();
  });
</script>

<script type="text/javascript">
  $('#entity-resend').on('show.bs.modal', function(e) {
    var link = $(e.relatedTarget),
      url = link.data('url'),
      modal = $(this);
    $('#entity-resend-form').attr('action', url);
  });
</script>
<script type="text/javascript">
  $('#entity-resend').on('show.bs.modal', function(e) {
    var link = $(e.relatedTarget),
      modal = $(this);
      var searchIDs = $("#entitybody input:checkbox:checked").map(function(){
        return $(this).val();
      }).get();
      modal.find('.idLength').html(searchIDs.length);
      modal.find('#bulkids').val(searchIDs);
  });
</script>
@endsection
