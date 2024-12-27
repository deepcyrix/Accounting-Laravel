@extends('_layouts.portal')

@section('title', $organization->name. ' Payment Terms')

@section('page-styles')
  @include('_partials.tables.styles.header-dark')
  <link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
  <link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/tabs.css') }}">
  <style>
    .circle-check-marker {
      /*background: var(--tblr-primary);*/
      padding: 2px 3px 0px 3px;
      border-radius: 20px;
    }
    .circle-check-marker  > i {
      font-size: 1.11em;
      color: white;
      font-weight: 800;
    }
  </style>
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
            <div class="d-flex mb-2">
              <div>
                <h2 class="mt-1">Payment Terms Settings</h2>
                <p>All information here will be shown in your Organization's Invoice as headings</p>
              </div>
              @if ($activities->count() > 0)
                <div class="ms-auto">
                  <a href="" class="btn btn-outline-primary mb-1" data-bs-toggle="modal" data-bs-target="#mdl-activityLog"><i class="ti ti-list-details icon"></i> <span>Show Logs</span></a>
                </div>
              @endif
            </div>
            <div class="row">
              <div class="col">
                <ul class="nav nav-tabs-primary tabs-line mb-3" data-bs-toggle="tabs">
                  <li class="nav-item">
                    <a href="{{ route('portal.organization.payment-terms.index', ['tabView' => 'global']) }}" class="nav-link nav-link-title {{ $tabView == 'global' ? 'active' : '' }}">
                      Global Setup
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ route('portal.organization.payment-terms.index', ['tabView' => 'customer']) }}" class="nav-link nav-link-title {{ $tabView == 'customer' ? 'active' : '' }}">
                      Customer-Specific
                    </a>
                  </li>
                </ul>
              </div>
              <div class="col-4">
                @include('_partials.forms.search')
              </div>
            </div>
            <div class="tab-content">
              {{-- Global Tab Start --}}
              @if($tabView == 'global')
              <div class="tab-pane {{ $tabView == 'global' ? 'active' : '' }}" id="global-pt">
                <div class="text-muted mb-3 ps-3">
                  <i class="ti ti-world icon text-primary me-2"></i>Set a default payment term that applies to all customers unless overridden. Only one global term can be active at a time.
                </div>
                <div class="d-flex align-items-end mb-3 pt-1">

                  @if ($globalTerm)
                    {{-- Active global payment term set card --}}
                    <div class="col-md-6 col-xl-4 me-auto">
                      <div class="card card-sm card-active">
                        <div class="card-body py-2">
                          <div class="row align-items-center">
                            <div class="col-auto">
                              <span class="circle-check-marker bg-primary"><i class="ti ti-check"></i></span>
                            </div>
                            <div class="col">
                              <div class="text-muted">
                                Active Global Payment Term:
                              </div>
                              <div class="font-weight-medium fs-3">
                                {{ $globalTerm->name }}
                              </div>
                            </div>
                            <div class="col-auto text-center">
                              <div class="bg-yellow-lt border rounded text-white fs-3 py-2 px-3">
                                {{ $globalTerm->number_in_days }}
                              </div>
                              <div class="subheader">DAYS</div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    {{-- Active global payment term set card end --}}
                  @else
                    {{-- if no active global payment term is set card --}}
                    <div class="col-md-6 col-xl-4 me-auto">
                      <div class="card card-sm bg-muted-lt">
                        <div class="card-body">
                          <div class="row align-items-center">
                            <div class="col-auto">
                              <span class="circle-check-marker bg-muted"><i class="ti ti-x"></i></span>
                            </div>
                            <div class="col">
                              <div class="text-muted" style="font-size: 13px">
                                No Active Global Payment Term Set
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    {{-- if no active global payment term is set card end --}}
                  @endif
                  
                  <div class="col-auto ms-2">
                    <a data-bs-toggle="offcanvas" href="#entity-add" role="button" aria-controls="offcanvasEnd"
                      href="#" class="btn btn-primary store-record">
                        <i class="ti ti-plus icon me-2"></i>New</a>
                  </div>
                </div>
                <div id="tag_container">
                  @include('portal.organization.payment-terms.table-global')
                </div>
              </div>
              @endif
              {{-- Global Tab End --}}
              {{-- Customer Tab Start --}}
              @if ($tabView == 'customer')
              <div class="tab-pane {{ $tabView == 'customer' ? 'active' : '' }}" id="customer-spec-pt">
                <div class="d-flex align-items-end">
                  <div class="text-muted me-auto mb-4 ps-3 pe-5">
                    <i class="ti ti-users-group icon text-primary me-2"></i>Assign unique payment terms to specific customers. These terms override the global payment term for the selected customers. If no specific term exists for a customer, the global term is applied by default.
                  </div>
                  <div class="text-end mb-3">
                    <a data-bs-toggle="offcanvas" href="#add-custTerm" role="button" aria-controls="offcanvasEnd" class="btn btn-primary assign-record">
                    <i class="ti ti-plus icon me-2"></i>New</a>
                  </div>
                </div>
                <div id="tag_container">
                  @include('portal.organization.payment-terms.table-customer-spec')
                </div>
              </div>
              @endif
              {{-- Customer Tab End --}}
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
          <label class="form-label required">Term Name</label>
          <input type="text" class="form-control" name="name" id="name" placeholder="Enter name" required>
          <span class="form-check-description">
            The Term Name must be unique. Duplicate term names are not allowed.
          </span>
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter name
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Number in Days</label>
          <input type="number" class="form-control" name="number_in_days" id="number_in_days" placeholder="Enter number in days" required
          min="1" max="365">
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter number in days
          </div>
          <span class="form-check-description">
            Note: You can enter up to 365 days only.
          </span>
        </div>
        <div class="mb-3">
          <div class="form-label">Set as Global?</div>
          <label class="form-check form-switch">
            <input class="form-check-input" name="is_global" type="checkbox" value="1">
            <span class="form-check-label">Activate</span>
          </label>
          <span class="form-check-description">
            Note: Activating this toggle will deactivate all other active switches, as only one term can be active at a time.
          </span>
        </div>
      </div>
    </div>
    <div class="offcanvas-footer">
      <button id="form-submit-btn" class="btn btn-primary float-end" type="submit">
        Save
      </button>
    </div>
  </form>
</div>

<div class="offcanvas offcanvas-end" tabindex="-1" id="add-custTerm" aria-labelledby="offcanvasEndLabel">
  <div class="offcanvas-header">
      <h2 class="offcanvas-title" id="offcanvasEndLabel"><span id="form-title">Assign Payment Term</span></h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <form action="" class="needs-validation" novalidate id="offcanvas-customer-term-form" method="POST" enctype="multipart/form-data">
    <div class="offcanvas-body">
      @csrf
      @method('PATCH')
      <div class="row">
        <div class="mb-3">
          <label class="form-label required">Customer</label>
          <select class="sel-cust tblr-input-round" name="customer_code">
            <option value="" disabled selected>Select Customer</option>
            @foreach($customersOptions as $customer)
              <option value="{{ obfuscate($customer->code) }}">
                {{ $customer->entry }}
              </option>
            @endforeach
          </select>
          {{-- <input type="text" class="form-control" name="name" id="name" placeholder="Enter name" required> --}}
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter name
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label required">Payment Term to be Applied</label>
          <select class="sel-payTerm tblr-input-round" name="payment_term_code">
            <option value="" disabled selected>Select Payment Term</option>
            @foreach ($paymentTerms as $paymentTerm)
              <option value="{{ obfuscate($paymentTerm->id) }}">
                {{ $paymentTerm->name }} ({{ $paymentTerm->number_in_days }} days)
              </option>
            @endforeach
          </select>
          <span class="form-check-description">
            Note: The selected payment term will override the global payment term for this customer.
          </span>
          {{-- <input type="text" class="form-control" name="name" id="name" placeholder="Enter name" required> --}}
          <div class="valid-feedback">
            Looks good!
          </div>
          <div class="invalid-feedback">
            Please enter name
          </div>
        </div>
      </div>
    </div>
    <div class="offcanvas-footer">
      <button id="form-submit-btn" class="btn btn-primary float-end" type="submit">
        Save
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
{{-- @include('_partials.tables.ajax-table-js') --}}
@include('_partials.forms.search-js')
@include('_partials.modals.batch-delete-js')
<script>
  $("#organization-select").select2({
    placeholder: "Select Organization",
    dropdownAutoWidth: true,
    width: '100%'
  });
  $('.sel-cust').select2({
    placeholder: "Select Customer",
    width: '100%',
    dropdownAutoWidth: true,
    dropdownParent: $('#add-custTerm'),
  });
  $('.sel-payTerm').select2({
    placeholder: "Select Payment Term",
    width: '100%',
    dropdownParent: $('#add-custTerm'),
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
      .not(':button, :submit, :reset, :hidden, :checkbox')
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
      if (data.is_global) {
        offcanvas.find('input[name="is_global"]').prop('checked', true);
      } else {
          offcanvas.find('input[name="is_global"]').prop('checked', false);
      }
      offcanvas.find('#form-submit-btn').text('UPDATE');
    });
  });
</script>

<script>
  $(document).on('click', '.assign-record', function () {
    var url = route('portal.organization.payment-terms.assignTerm');
    var offcanvas = $('#offcanvas-customer-term-form');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');

    $(':input','#offcanvas-customer-term-form')
      .not(':button, :submit, :reset, :hidden, :checkbox')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>

<script>
  $(document).on('click', '.update-assign-record', function () {
    var mod_id = $(this).data('id');
    var url = route('portal.organization.payment-terms.assignTerm');
    var offcanvas = $('#offcanvas-customer-term-form');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');

    $.get(route('portal.organization.payment-terms.editAssignTerm', mod_id), function (data) {
      offcanvas.find('select[name="customer_code"]').val(data.customer_code).trigger('change');
      offcanvas.find('select[name="payment_term_code"]').val(data.payment_term_code).trigger('change');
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
