@extends('_layouts.portal')

@section('title', 'Payment Terms')

@section('vendor-styles')
@endsection

@section('page-styles')
  @include('_partials.tables.styles.header-dark')
  <link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
@endsection

@section('content')
  <div class="container-fluid">
    <div class="card">
      <div class="row g-0">
        <div class="col-3 d-md-block border-end">
          @include('portal.organization._partials.sidemenu')
        </div>
        <div class="col d-flex flex-column mb-4">
          <div class="card-body">
            {{-- <h2 class="mt-1 mb-4">Users</h2> --}}
            <div class="row mb-3">
              <div class="col-4">
                @include('_partials.forms.search')
              </div>
              <div class="col-auto ms-auto">
                <div class="btn-list">
                  <a data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"
                    href="#" class="btn btn-primary store-record">
                      <i class="ti ti-plus me-2"></i>
                    New
                  </a>
                  @if ($activities->count() > 0)
                    <a href="" class="btn btn-outline-primary mb-1" data-bs-toggle="modal" data-bs-target="#mdl-activityLog"><i class="ti ti-list-details icon"></i> <span>Show Logs</span></a>
                  @endif
                </div>
              </div>
            </div>
            <div id="tag_container">
              @include('portal.organization.payment-terms.table')
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('modals')
@include('_partials.modals.batch-delete', ['url' => route('portal.organization.payment-terms.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Payment term'])

{{-- Activity Log Modal Start --}}
@if ($activities->count() > 0)
  <div class="modal modal-right fade" id="mdl-activityLog" tabindex="-1" role="dialog" aria-labelledby="activityLog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header d-flex align-items-center">
          <h5 class="modal-title" id="staticBackdropLabel">Payment Terms</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          @foreach ($activities as $activity)
            @php
              $round_color = 'bg-primary';
              if ($activity->event == 'updated') {
                if ($activity->description == 'cleared') {
                  $round_color = 'bg-red';
                }
                else{
                  $round_color = 'bg-primary';
                }
              }
              else if ($activity->event == 'added' || $activity->event == 'created') {
                $round_color = 'bg-success';
              }
              else if ($activity->event == 'deleted') {
                $round_color = 'bg-red';
              }
            @endphp
            <div class="row g-0">
              @if($loop->first)
                <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
                  <div class="w-100 d-flex sh-1"></div>
                  <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                    <div class="{{ $round_color }} sw-1 sh-1 rounded-xl position-relative"></div>
                  </div>
                  <div class="w-100 d-flex h-100 justify-content-center position-relative">
                    <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                  </div>
                </div>
              @elseif($loop->last)
                <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
                  <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                    <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                  </div>
                  <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                    <div class="{{ $round_color }} sw-1 sh-1 rounded-xl position-relative"></div>
                  </div>
                  <div class="w-100 d-flex h-100 justify-content-center position-relative"></div>
                </div>
              @else
                <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
                  <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                    <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                  </div>
                  <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                    <div class="{{ $round_color }} sw-1 sh-1 rounded-xl position-relative"></div>
                  </div>
                  <div class="w-100 d-flex h-100 justify-content-center position-relative">
                    <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                  </div>
                </div>
              @endif
              <div class="col mb-4">
                <div class="h-100">
                  <div class="d-flex flex-column justify-content-start">
                    <div class="d-flex flex-column">
                      <div class="text-primary">{{ ucfirst($activity->event) }} Payment Term</div>
                      <div class="text-alternate">
                        {{-- Aug 7, 2024 05:36 PM --}}
                        {{ date('M d, Y h:i A', strtotime($activity->created_at)) }}
                      </div>
                      <div class="text-muted-sub fs-5 pt-1">
                        {{-- 6 days ago --}}
                        {{ $activity->created_at->diffForHumans() }}
                      </div>
                      @if($activity->event == 'updated')
                        <div class="text-muted mt-1"> 
                          {{-- Cyrix Joshua Corpuz updated the entry:  --}}
                          {{ $activity->causer->full_name }} updated the entry:
                        </div>
                        <ul class="mt-2 ul-circle">
                          @foreach ($activity->properties['old'] as $key => $oldValue)
                            @php
                              $newValue = $activity->properties['new'][$key] ?? null;
                            @endphp
                            @if ($newValue)
                              <li>
                                <span class="text-yellow">{{ ucfirst(str_replace('_', ' ', $key)) }}:</span> 
                                from {{ $oldValue ?? 'No Entry' }} to <b>{{ $newValue ?? 'No Entry' }}</b>
                              </li>
                            @else
                              <li>
                                <span class="text-muted">{{ ucfirst(str_replace('_', ' ', $key)) }}:</span> 
                                {{ $oldValue }}
                              </li>
                            @endif
                          @endforeach
                        </ul>
                      @endif
                      @if ($activity->description == 'created')
                        <div class="text-muted mt-1"> 
                          {{-- Cyrix Joshua Corpuz created the entry:  --}}
                          {{ $activity->causer->full_name }} created the entry:
                        </div>
                        <ul class="mt-2 ul-circle">
                          @foreach ($activity->properties['new'] as $key => $value)
                            <li>
                              <span class="text-muted">{{ ucfirst(str_replace('_', ' ', $key)) }}:</span> 
                              {{ $value }}
                            </li>
                          @endforeach
                        </ul>
                      @endif
                      @if ($activity->description == 'deleted')
                        <div class="text-muted mt-1"> 
                          {{-- Cyrix Joshua Corpuz created the entry:  --}}
                          {{ $activity->causer->full_name }} deleted the entry:
                        </div>
                        <ul class="mt-2 ul-circle">
                          @foreach ($activity->properties['old'] as $key => $value)
                            <li>
                              <span class="text-muted">{{ ucfirst(str_replace('_', ' ', $key)) }}:</span> 
                              {{ $value }}
                            </li>
                          @endforeach
                        </ul>
                      @endif
                    </div>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
          <div class="row g-0">
            <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
              <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                <div class="line-w-1 bg-separator h-100 position-absolute"></div>
              </div>
              <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                <div class="bg-red sw-1 sh-1 rounded-xl position-relative"></div>
              </div>
              <div class="w-100 d-flex h-100 justify-content-center position-relative"></div>
            </div>
            <div class="col mb-4">
              <div class="h-100">
                <div class="d-flex flex-column justify-content-start">
                  <div class="d-flex flex-column">
                    <div class="text-primary">Deleted Payment Term</div>
                    <div class="text-alternate">Aug 17, 2024 02:18 PM</div>
                    <div class="text-muted-sub fs-5 pt-1">6 days ago</div>
                    <div class="text-muted mt-1">
                      Cyrix Joshua Corpuz deleted the entry: 
                    </div>
                    <ul class="mt-2 ul-circle">
                      <li><span class="text-muted">Name:</span> NET 30</li>
                      <li><span class="text-muted">Number in Days:</span> 30</li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer border-top pt-2">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close Activity Logs</button>
        </div>
      </div>
    </div>
  </div> 
@endif
{{-- Activity Log Modal End --}}
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" tabindex="-1" id="entity-add" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><span id="form-title">Add Payment Term</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <form action="" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
    <div class="offcanvas-body">
      @csrf
      @method('PATCH')
      <div class="row">
        <div class="mb-3">
          <label class="form-label required">Name</label>
          <input type="text" class="form-control" name="name" id="name" placeholder="Enter name" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter name
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Number in Days</label>
          <input type="number" class="form-control" name="number_in_days" id="number_in_days" placeholder="Enter number in days" required>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter number in days
          </div>
        </div>
      </div>
    </div>
    <div class="offcanvas-footer">
      <button id="form-submit-btn" class="btn btn-primary float-end" type="submit">
        SAVE
      </button>
    </div>
  </form>
</div>
@endsection

@section('vendor-scripts')
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.checkbox-js')
@include('_partials.tables.ajax-table-js')
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
<script>
  $("#organization-select").select2({
    placeholder: "Select Organization",
    dropdownAutoWidth: true,
    width: '100%'
  });
</script>
<script>
  $(document).on('click', '.store-record', function () {
    var url = route('portal.organization.payment-terms.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Payment Term');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');
    offcanvas.find('#form-submit-btn').text('SAVE');

    // Clears out the whole inputs in the form
    $(':input','#offcanvas-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>

<script>
  $(document).on('click', '.update-record', function () {
    var mod_id = $(this).data('id');
    var offcanvas = $('#offcanvas-form');
    var url = route('portal.organization.payment-terms.update', mod_id);

    $('#form-title').text('Edit Payment Term');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('portal.organization.payment-terms.edit', mod_id), function (data) {
      offcanvas.find('input[name="name"]').val(data.name);
      offcanvas.find('input[name="number_in_days"]').val(data.number_in_days);
      offcanvas.find('#form-submit-btn').text('UPDATE');
    });
  });
</script>

<script type="text/javascript">
  $('#entity-delete').on('show.bs.modal', function(e) {
    var link = $(e.relatedTarget),
      url = link.data('url'),
      modal = $(this);
    $('#entity-delete-form').attr('action', url);
  });
</script>
@endsection
