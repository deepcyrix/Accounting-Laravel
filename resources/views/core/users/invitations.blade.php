@extends('_layouts.deep')

@section('title', 'Invited Users')

@section('page-styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css">
<link href="https://cdn.datatables.net/rowgroup/1.0.2/css/rowGroup.dataTables.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')
<div class="container-xl">
  <div class="row">
    <div class="col-12">
      @include('_layouts.sections.misc.notif-alerts')
      <div class="card border-0">
        <div class="card-body">
          <div class="container-xl">
            <div class="row row-deck row-cards">
              <div class="table-responsive">
                <table class="table table-border table-striped datatable zero-configuration filter_table">
                    <thead class="text-md-center">
                        <tr>
                            <th><input class="form-check-input m-0 align-middle checkAll" 
                              type="checkbox" aria-label="Select all invoices"></th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Token</th>
                            <th>Role</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="entitybody">
                      @foreach ($invitations as $invitation)
                        <tr>
                          <td>
                            <input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select invoice" 
                            value="{{ $invitation->id }}">
                        </td>
                          <td>{{ $invitation->first_name }} {{ $invitation->last_name }}</td>
                          <td>{{ $invitation->email }}</td>
                          <td>{{ $invitation->token }}</td>
                          <td>{{ $invitation->role }}</td>
                          <td>{{ $invitation->created_at->diffForHumans() }}</td>
                          <td>
                            <div class="dropdown">
                              <button class="btn dropdown-toggle align-text-top" data-bs-boundary="viewport" data-bs-toggle="dropdown">Actions</button>
                              <div class="dropdown-menu dropdown-menu-end" >
                                <a class="dropdown-item"
                                href="#" class="btn btn-info"
                                data-bs-toggle="modal"
                                data-bs-target="#modal-resend"
                                data-url="{{ route('core.invitations.resend', $invitation->token) }}">
                                <i class="ti ti-repeat me-2"></i> Resend 
                                </a>
                                <a class="dropdown-item"
                                data-bs-toggle="modal"
                                data-bs-target="#modal-delete"
                                data-url="{{ route('core.invitations.destroy', $invitation->id) }}">
                                <i class="ti ti-trash me-2"></i> Delete
                                </a>
                              </div>
                            </div>
                            {{-- <a href="#" class="btn btn-info"
                              data-bs-toggle="modal"
                              data-bs-target="#modal-resend"
                              data-url="{{ route('core.invitations.resend', $invitation->token) }}">
                              Resend 
                            </a>
                            <a href="#" class="btn btn-danger"
                              data-bs-toggle="modal"
                              data-bs-target="#modal-delete"
                              data-url="{{ route('core.invitations.destroy', $invitation->id) }}">
                              Delete
                            </a> --}}
                          </td>
                        </tr>
                      @endforeach
                    </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('modals')

<!--DELETE -->
<x-modal.delete id="modal-delete" form="delete-user-form">
</x-modal.delete>

<!--RESEND -->
<div class="modal modal-blur fade" id="modal-resend" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <form id="inv-resend-form" method="POST" enctype="multipart/form-data">
      @csrf
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-primary"></div>
      <div class="modal-body  py-4">
        <div class="text-center">
        <i class="ti ti-mail-fast icon text-primary icon-lg" style="font-size: 50px"></i>
        <h3 class="mt-3">Are you sure?</h3>
        <div class="text-muted">Do you really want to <b>resend</b> user invitation?</div>
        </div>
        
      </div>
      <div class="modal-footer">
        <div class="w-100">
          <div class="row">
            <div class="col">
              <a href="#" class="btn w-100" data-bs-dismiss="modal">
                Cancel
              </a></div>
            <div class="col">
              <button type="submit" class="btn btn-primary w-100">
                <span>Resend</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
    </form>
  </div>
</div>

<!-- RESEND All -->
<div class="modal modal-blur fade" id="resend-all" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <form action="{{route('core.invitations.resendAll')}}" method="POST" enctype="multipart/form-data">
      @csrf
    <div class="modal-content">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <div class="modal-status bg-primary"></div>
      <div class="modal-body  py-4">
        <div class="text-center">
        <i class="ti ti-mail-fast icon text-primary icon-lg" style="font-size: 50px"></i>
        <h3 class="mt-3">Are you sure?</h3>
        <div class="text-muted">Do you really want to <b>resend ALL</b> user invitation?</div>
        </div>
        
      </div>
      <div class="modal-footer">
        <div class="w-100">
          <div class="row">
            <div class="col">
              <a href="#" class="btn w-100" data-bs-dismiss="modal">
                Cancel
              </a></div>
            <div class="col">
              <button type="submit" class="btn btn-primary w-100">
                <span>Resend ALL</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
    </form>
  </div>
</div>

<!--BULK RESEND MANUALLY -->
<x-modal.bulk-action id="resend-manual" bulkids="bulkids" color="primary" icon="ti ti-mail"
message="Do you really want to resend the selected entries?" button="Resend">
  <form id="bulk-resend-form" action="{{ route('core.invitations.bulkResend') }}" method="POST" enctype="multipart/form-data">
    @csrf
</x-modal.bulk-action>

@endsection

@section('page-scripts')
<script type="text/javascript">
  $('#modal-resend').on('show.bs.modal', function(e) {
    var link     = $(e.relatedTarget),
        url = link.data('url'),
        modal = $(this);
    $('#inv-resend-form').attr('action', url);
  });
</script>

<script type="text/javascript">
  $("td .form-check-input").click(function () {
      $('.selected').removeClass('selected');
      $(this).find("td").addClass("selected");
  });
  $('.checkAll').change(function(e){
      $(".form-check-input").prop("checked", this.checked);
  });
</script>
{{-- start datatables --}}
<script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/rowgroup/1.0.2/js/dataTables.rowGroup.min.js"></script>
{{-- Datatables with ButtonTools --}}
<script>
  $('.zero-configuration').DataTable( {
    dom: '<"row"<"col-12 col-md-4 d-flex justify-content-start"f><"col-12 col-md-4"l><"col-12 col-md-4 d-flex justify-content-end"<"toolbar">>>t<"row"<"col-12 col-md-6"i><"col-12 col-md-6"p>>',
    // dom: '<"top"<"row"<"col-6"<"row d-flex justify-content-between"<"col-6"f><"col-6"l>>><"col-6 d-flex justify-content-end"<"toolbar mb-0">>>>t<"bottom"ip><"clear">',
    "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]]
    } );
    var tool = `
    <ul class="list-inline mb-0">
      <li class="list-inline-item">
        <div class="dropdown">
          <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
            <i class="ti ti-command me-2"></i> Bulk Actions
          </button>
          <div class="dropdown-menu">
            <a class="dropdown-item" data-bs-target="#modal-delete" data-bs-toggle="modal">
              <i class="ti ti-trash me-2"></i> Delete Selected
            </a>
            <a class="dropdown-item" data-bs-target="#resend-all" data-bs-toggle="modal">
              <i class="ti ti-mail-fast me-2"></i> Resend All Queue
            </a>
            <a class="dropdown-item" data-bs-target="#resend-manual" data-bs-toggle="modal">
              <i class="ti ti-mail-fast me-2"></i> Resend Selected (Manual)
            </a>
          </div>
        </div>
      </li>
    </ul>`;
    $("div.toolbar").html(tool);
    $('div.dataTables_filter input').removeClass('form-control-sm');
    $('div.dataTables_length select').removeClass('form-control-sm');
    $('div.dataTables_length select').removeClass('form-select-sm');
    $('div.dataTables_filter').addClass('dtables-length');


</script>
{{-- end datatables --}}
@endsection
