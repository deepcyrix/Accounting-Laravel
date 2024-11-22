@extends('_layouts.portal')

@section('title', $organization->name. ' Document Settings')

@section('page-styles')
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">

<style>
  .alert-container .alert{
    width: 448px;
  }
</style>
@endsection

@section('header-actions')
  <div class="col-auto ms-auto">
    <div class="btn-list">
      @can('create approvers')
      <a class="ms-1 store-record-approver btn btn-outline-primary" href="javascript:void(0);"
         data-bs-toggle="modal" data-bs-target="#entity-add-approver">
          <i class="ti ti-plus icon"></i> New Approver
      </a>
      @endcan
      <a class="ms-1 store-record btn btn-primary" href="javascript:void(0);"
         data-bs-toggle="modal" data-bs-target="#entity-add">
          <i class="ti ti-plus icon"></i> New Signatory
      </a>
    </div>
  </div>
@endsection

@section('content')
<div class="container-fluid">
  <div class="alert-container p-0" id="alert-con" >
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
      <div class="col d-flex flex-column">
        <div class="card-body">
          <div class="d-flex mb-4">
            <div>
              <h2 class="mt-1">Signatories Setting</h2>
              <p>All information here will be shown in your Organization's Document footer</p>
            </div>
            <div class="ms-auto">
              @if ($activities->count() > 0)
                <a href="" class="btn btn-outline-primary mb-1" data-bs-toggle="modal" data-bs-target="#mdl-activityLog"><i class="ti ti-list-details icon"></i> <span>Show Logs</span></a>
              @endif
            </div>
          </div>
          <div class="px-3">
            @forelse($defaultSignatories->groupBy('document_type') as $documentType => $signatoryGroup)
              <h3 class="card-title mt-4 text-primary">{{ kebabToWords($documentType) }}</h3>
              <section id="outflows-footer" class="mb-3">
                <div class="row d-flex justify-content-center text-center">
                  @foreach($signatoryGroup as $signatory)
                  <div class="signatory-entry col-4 mb-3">
                    <div class="sign-title prim">{{ $signatory->title }}:
                      <a class="ms-1 update-record text-decoration-none cursor-pointer" href="javascript:void(0);"
                      data-id="{{ encrypt($signatory->id) }}"
                      data-bs-toggle="modal" data-bs-target="#entity-add">
                        <i class="ti ti-edit"></i>
                      </a>
                      <a class="text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.organization.document-settings.destroy', encrypt($signatory->id)) }}"><i class="ti ti-trash"></i>
                      </a>
                    </div>
                    <div>
                      <div id="prep-by" class="fw-bold mt-4">{{ $signatory->name }}</div>
                      <small class="text-danger existential">
                        @if (!$approvers->contains('name', $signatory->name))
                          Approver does not exist.
                        @endif
                      </small>
                    </div>
                    <div id="position">{{ $signatory->position }}</div>
                  </div>
                  @endforeach
                </div>
              </section>
              @if(!$loop->last)
              <hr />
              @endif
            @empty
            <h3 class="card-title mt-4 text-primary">No settings yet..</h3>
            @endforelse
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('modals')
@include('_partials.modals.delete', ['entity' => 'Signatory Settings'])
<div class="modal modal-right fade" id="entity-add" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title" id="offcanvasEndLabel"><span id="form-title">Add Signatory For </span><span id="doc_model">model</span></h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="#" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
        <div class="modal-body">
          @csrf
          @method('PATCH')
          <div class="mb-3">
            <label class="form-label">Apply to:</label>
            <select id="mod-select" class="form-select modselect" name="document_type" required>
              <option value="">None</option>
              @foreach($modules as $module)
                <option value="{{ \Illuminate\Support\Str::kebab(\Illuminate\Support\Str::plural($module->name)) }}">
                    {{ \Illuminate\Support\Str::plural(ucwords($module->name)) }}
                </option>
              @endforeach
            </select>
            @include('_partials.validation', [
                'invalid' => 'select module'
              ])
          </div>
          <div class="mb-3">
            <label class="form-label required">Signatory Role Title</label>
            <small class="form-hint">example: Prepared By, Reviewied By, Approved By, etc.</small>
            <input type="text" class="form-control" name="title" placeholder="Enter title" id="validationTitle" required>
            @include('_partials.validation', [
              'invalid' => 'enter title'
            ])
          </div>
          <div class="mb-3">
            <label class="form-label required">Name</label>
            {{-- <input type="text" class="form-control" name="name" placeholder="Enter name" id="validationName" required> --}}

            <select name="name" id="validationName" class="form-select" required>
              <option value="" disabled selected>Select Approver</option>
              @foreach ($approvers as $approver)
                <option value="{{ $approver->name }}"
                  data-position="{{ $approver->position }}">
                  {{ $approver->name }}
                </option>
              @endforeach
            </select>
            @include('_partials.validation', [
              'invalid' => 'select signatory'
            ])
          </div>
          <div class="mb-3">
            <label class="form-label required">Position</label>
            <input type="text" class="form-control" name="position" placeholder="Position" id="validationPosition" required readonly>
            @include('_partials.validation', [
              'invalid' => 'enter position'
            ])
          </div>
          <div class="mb-3">
            <label class="form-label">Level (Optional)
              <span class="form-help" data-bs-toggle="popover" data-bs-placement="top"
              data-bs-content="<p>The hierarchy level determines the order in which the signatories will appear in the document (1 - means they will show first, 2 means second and so on and so forth). If no number is entered, it will automatically increment from the latest entry level. <br>
                (Sample entry: 1, 2, 3)</p>
              "
              data-bs-html="true">?</span>

            </label>
            {{-- <small class="form-hint"></small> --}}
            <input type="number" step="1" min="0" class="form-control" name="level" placeholder="Enter level" id="validationLevel">
            @include('_partials.validation', [
              'invalid' => 'enter level'
            ])
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn ms-auto" type="button" data-bs-dismiss="modal" aria-label="Close">
            Cancel
          </button>
          <button id="form-submit-btn" class="btn btn-primary me-auto" type="submit">
            Save
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

@can('create approvers')
<div class="modal modal-right fade" id="entity-add-approver" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="form-title">Add Approver</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('portal.approvers.store') }}" data-ajax="true" class="needs-validation" novalidate id="approver-form" method="POST" enctype="multipart/form-data">
        @csrf
        @method('POST')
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
          <button type="button" class="btn" data-bs-dismiss="modal">Close</button>
          <button type="submit" id="form-submit-btn" class="btn btn-primary">Save changes</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endcan

{{-- Activity Log Modal Start --}}
@if ($activities->count() > 0)
  <div class="modal modal-right fade" id="mdl-activityLog" tabindex="-1" role="dialog" aria-labelledby="activityLog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header d-flex align-items-center">
          <h5 class="modal-title" id="staticBackdropLabel">Signatories Logs</h5>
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
                      <div class="text-primary">
                        @php
                          if ($activity->event == 'created') {
                            $event = "Added";
                          }
                          else{
                            $event = ucfirst($activity->event);
                          }
                          $column = $activity->properties['column'] == 'DefaultSignatory' ? 'Signatory' : $activity->properties['column'];
                        @endphp
                        {{ ucfirst($event) ." ". ucwords(preg_replace('/(?<!^)[A-Z]/', ' $0', $column)) }}
                      </div>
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
                          @php
                            $code = $activity->properties['old']['code'] ?? $activity->properties['new']['code'] ?? null;
                            $old = collect($activity->properties['old'])->except('code');
                            $new = collect($activity->properties['new'])->except('code');
                          @endphp
                          @if ($code)
                            <li>
                              <span class="text-muted">Code:</span>
                              {{ $code }}
                            </li>
                          @endif
                          @foreach ($old->merge($new) as $key => $value)
                            @php
                              $oldValue = $old->get($key);
                              $newValue = $new->get($key);
                              $label = $key === 'document_type' ? 'Apply To' : ($key === 'title' ? 'Signatory Role Title' : ucfirst(str_replace('_', ' ', $key)));
                            @endphp
                            @if ($newValue)
                              <li>
                                <span class="text-yellow">{{ $label }}:</span>
                                from {{ $oldValue ?? 'No Entry' }} to <b>{{ $newValue ?? 'No Entry' }}</b>
                              </li>
                            @else
                              <li>
                                <span class="text-muted">{{ $label }}:</span>
                                {{ $oldValue }}
                              </li>
                            @endif
                          @endforeach
                        </ul>
                      @endif
                      @if ($activity->description == 'created')
                        <div class="text-muted mt-1">
                          {{-- Cyrix Joshua Corpuz added the entry:  --}}
                          {{ $activity->causer->full_name }} added the entry:
                        </div>
                        <ul class="mt-2 ul-circle">
                          @php
                            $code = $activity->properties['new']['code'] ?? null;
                            $new = collect($activity->properties['new'])->except('code');
                          @endphp
                          @if ($code)
                            <li>
                              <span class="text-muted">Code:</span>
                              {{ $code }}
                            </li>
                          @endif
                          @foreach ($new as $key => $value)
                            @php
                              $label = $key === 'document_type' ? 'Apply To' : ($key === 'title' ? 'Signatory Role Title' : ucfirst(str_replace('_', ' ', $key)));
                            @endphp
                            <li>
                              <span class="text-muted">{{ $label }}:</span>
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
                          @php
                            $code = $activity->properties['old']['code'] ?? null;
                            $old = collect($activity->properties['old'])->except('code');
                          @endphp
                          @if ($code)
                            <li>
                              <span class="text-muted">Code:</span>
                              {{ $code }}
                            </li>
                          @endif
                          @foreach ($old as $key => $value)
                            @php
                              $label = $key === 'document_type' ? 'Apply To' : ($key === 'title' ? 'Signatory Role Title' : ucfirst(str_replace('_', ' ', $key)));
                            @endphp
                            <li>
                              <span class="text-muted">{{ $label }}:</span>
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

@section('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.modals.delete-js')
<script type="text/javascript">
  $(".modselect").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Module..",
    dropdownParent: $('#entity-add')
  });
</script>
<script>
  $(document).on('click', '.store-record', function () {
    var url = route('portal.organization.document-settings.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('Add Signatory For ');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');
    offcanvas.find('#form-submit-btn').text('Save');

    $('#offcanvas-form')[0].reset();
    offcanvas.find('#mod-select').val(null).trigger('change');
    offcanvas.find('#validationName').val(null).trigger('change');
    $(':input','#offcanvas-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>
<script>
  $(document).on('click', '.update-record', function () {
    var settings_id = $(this).data('id');
    var offcanvas = $('#offcanvas-form');
    var url = route('portal.organization.document-settings.update', settings_id);

    $('#form-title').text('Edit Signatory For ');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('PATCH');

    $.get(route('portal.organization.document-settings.edit', settings_id), function (data) {
      offcanvas.find('#mod-select').val(data.signatory.document_type).trigger('change');

      offcanvas.find('#validationTitle').val(data.signatory.title);
      offcanvas.find('#validationName').val(data.signatory.name).trigger('change');
      offcanvas.find('#validationPosition').val(data.signatory.position);
      offcanvas.find('#validationLevel').val(data.signatory.level);

      offcanvas.find('#form-submit-btn').text('Save changes');
    });
  });
</script>
<script>
  $("#validationName").select2({
     dropdownAutoWidth: true,
     width: '100%',
     placeholder: "Select Approver",
     // dropdownParent: $('#modal-create')
     dropdownParent: $('#validationName').parent()
   });
   $('#validationName').on('change',function(){
     var offcanvas = $('#offcanvas-form');
     var position = $(this).find(':selected').data('position');
     offcanvas.find('#validationPosition').val(position);
   })
   function appendOption(val) {
     $('#validationName').append(val).trigger('change');
   }
</script>

<script>
  $(document).on('click', '.store-record-approver', function () {
    $('#approver-form')[0].reset();
  })

  $(document).on('submit', '#approver-form', function (event) {
    var e = $('#approver-form')[0]
    event.preventDefault();
    if (e.checkValidity() === false) {
      return;
    }

    var form = new FormData(e);
    $.ajax({
      url: $('#approver-form').attr('action'),
      type: 'POST',
      data: form,
      processData: false,
      contentType: false,
      success: (response) => {
        $('#entity-add-approver').modal('hide');

        appendOption(`<option value="${form.get('name')}" data-position="${form.get('position')}">${form.get('name')}</option>"`)

        let alert = document.getElementById("alert-success")
        alert.classList.remove("d-none", "fade-out"); // Remove both classes
        document.getElementById("success-msg").innerHTML = response.message;
        setTimeout(function() {
          alert.classList.add('fade-out');
        }, 1100);
      }
    })
  });

</script>
@endsection
