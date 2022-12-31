@extends('_layouts.deep')

@section('title', 'Timezone Settings')

@section('page-styles')
<link rel="stylesheet" type="text/css" href="{{asset('css/select2.css')}}">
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
                        <th>
                          <input class="form-check-input m-0 align-middle checkAll" 
                              type="checkbox" aria-label="Select All Timezone">
                        </th>
                        <th>Country</th>
                        <th>City</th>
                        <th>Timezone</th>
                        <th>Actions</th>
                      </tr>
                  </thead>
                  <tbody id="entitybody" class="align-middle">
                    @foreach ($timezones as $timezone)
                    <tr class="text-center">
                      <td>
                        <input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select Timezone" value="{{ $timezone->id }}">
                      </td>
                      <td>{{$timezone->country}}</td>
                      <td>{{$timezone->city}}</td>
                      <td>{{$timezone->timezone}}</td>
                      <td>
                        <div class="dropdown">
                          <button class="btn dropdown-toggle align-text-top" data-bs-boundary="viewport" data-bs-toggle="dropdown">Actions</button>
                          <div class="dropdown-menu dropdown-menu-end" >
                            <a class="dropdown-item"
                            href="#" class="btn btn-info"
                            data-bs-toggle="modal"
                            data-bs-target="#modal-resend"
                            data-url="">
                            <i class="ti ti-repeat icon me-2"></i> Resend 
                            </a>
                            <a class="dropdown-item"
                            data-bs-toggle="modal"
                            data-bs-target="#modal-delete"
                            data-url="">
                            <i class="ti ti-trash icon me-2"></i> Delete
                            </a>
                          </div>
                        </div>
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

<x-modal.form id="modal-timezone" title="New Timezone" button="Add Timezone">
  <form action="{{route('core.timezones.store')}}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row">
      <div class="col-12">
        <div class="mb-3">
          <label class="form-label required">Country</label>
          <select class="basic form-select" name="country">
            @foreach ($countries as $country)
                  <option>
                    {{$country}}
                  </option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="col-12">
        <div class="mb-3">
          <label class="form-label required">City</label>
          <input type="text" class="form-control" name="city" placeholder="City..">
        </div>
      </div>

      <div class="col-12">
        <div class="mb-3">
          <label class="form-label required">Timezone</label>
          {!! $timezone_select !!}
        </div>
      </div>
    </div>
  
</x-modal.form>

<!--DELETE -->
<x-modal.delete id="modal-delete" form="delete-user-form">
</x-modal.delete>

@endsection

@section('vendor-scripts')


{{-- start datatables --}}
<script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/rowgroup/1.0.2/js/dataTables.rowGroup.min.js"></script>

@endsection
@section('page-scripts')
<script src="{{asset('js/select2.full.min.js')}}"></script>
<script>
    $('.basic').select2({
        dropdownAutoWidth: true,
        dropdownParent: $("#modal-timezone .modal-content"),
        width: '100%'
    });
</script>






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
      <a data-bs-toggle="modal" data-bs-target="#modal-timezone" class="btn btn-outline-primary">
          <i class="ti ti-plus me-1"></i> Timezone
        </a>
    </li>
      <li class="list-inline-item">
        <div class="dropdown">
          <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
            <i class="ti ti-command me-2"></i> Bulk Actions
          </button>
          <div class="dropdown-menu">
            <a class="dropdown-item" data-bs-target="#modal-delete" data-bs-toggle="modal">
              <i class="ti ti-trash me-2"></i> Delete Selected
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
