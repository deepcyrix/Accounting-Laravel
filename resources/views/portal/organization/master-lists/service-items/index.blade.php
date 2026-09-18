@extends('_layouts.portal')

@section('title','Service Item')

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/badge.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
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
          @cannot('list service-items')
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
          @can('list service-items')
          {{-- <h2 class="mt-1 mb-4">Service Items</h2> --}}
          <div class="row mb-3">
            <div class="col-4">
              @include('_partials.forms.search')
            </div>
            <div class="col-auto ms-auto">
              <div class="d-flex align-items-center">
                @can('create service-items')
                  <a class="store-service-item btn btn-primary store-service me-2" id="service-item-create" data-bs-toggle="modal" data-bs-target="#modal-edit-service">
                    <i class="ti ti-plus icon"></i>
                    New
                  </a>
                @endcan
                @can('import service-items')
                  <a data-bs-toggle="modal" data-bs-target="#entity-import"
                  class="btn btn-outline-primary me-2">
                    Import
                  </a>
                @endcan
                @can('export service-items')
                  <a data-bs-toggle="modal" data-bs-target="#entity-export"
                  class="btn btn-outline-primary me-2">
                    Export
                  </a>
                @endcan
                @canany(['export service-items', 'delete service-items'])
                  @include('_partials.drop-actions', [
                    // 'xlxs' => route('portal.master-lists.customers-xlsx')
                  ])
                @endcanany
              </div>
            </div>
            <div class="col-auto">
              @if ($activities->count() > 0)
                <a href="" class="btn btn-outline-primary mb-1" data-bs-toggle="modal" data-bs-target="#mdl-activityLog"><i class="ti ti-list-details icon"></i> <span>Show Logs</span></a>
              @endif
            </div>
          </div>
          <div id="tag_container">
            @include('portal.organization.master-lists.service-items.table')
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
@include('_partials.modals.batch-delete', ['url' => route('portal.service-items.batchDelete')])
@include('_partials.modals.delete', ['entity' => 'Service Item'])
@include('_partials.modals.export', ['url' => route('portal.service-items.export')])

<div class="modal modal-blur fade" id="entity-import" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <form id="batch-approve-form" action="{{ route('portal.service-items.import') }}" method="POST" enctype="multipart/form-data">
    @csrf
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-primary"></div>
        <div class="modal-body text-center py-3">
          <h3 class="text-start mt-1">Import to Service Items </h4>
          <div class="modal-body py-0 mt-3">
            <h4 class="text-start">Import Guidelines:</h4>
            <div class="d-flex guide-1 text-start mt-3">
              <span class="me-1">1.</span>
              <span>Ensure that your import file adheres to the correct format. To assist you, you may download our sample import file for comparison or directly input your data into the provided template.</span>
            </div>
            <div class="alert alert-important bg-warning-lt mt-3">
              <div class="d-flex">
                <div class="me-1">
                <i class="ti ti-alert-triangle icon text-yellow"></i>

                </div>
                <div class="text-start text-muted">
                  Note: If the import file is in incorrect format, it may result in data corruption or processing errors, leading to inaccurate information in your account.
                </div>
              </div>
            </div>
            <a class="btn btn-primary w-50 my-3" href="{{ asset('doi/import-templates/Sample-ServiceItem-Template.xlsx') }}" download="Sample-ServiceItem-Template.xlsx">Download Template</a>
            <div class="input-group custom-file-button py-3 px-4">
              <label class="input-group-text" for="inputGroupFile"><i class="ti ti-cloud-upload icon"></i></label>
              <input type="file" class="form-control rounded-end" name="importfile" id="inputGroupFile">
              <small class="text-muted form-text text-center w-100">Please upload a file less than 30 MB. Supported File Formats: XLS, XLSX</small>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <div class="w-100">
            <div class="row">
              <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                  Cancel
                </a></div>
              <div class="col"><button type="submit" class="btn btn-primary w-100" data-bs-dismiss="modal">
                  <i class="ti ti-file-import me-1"></i> Upload
                </button></div>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
<div class="modal modal-right large fade" id="modal-edit-service" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="form-title"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="" class="needs-validation" novalidate id="service-form" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        <div class="modal-body">
          <div class="mb-3">
            <div class="d-flex py-1 align-items-center">
              <div class="flex-fill">
                <div class="form-label required">Name</div>
                <input type="text" id="service-name" name="name" placeholder="enter name.." class="form-control" required/>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <div class="d-flex py-1 align-items-center">
              <div class="flex-fill">
                <div class="form-label required">Description</div>
                <textarea id="service-desc" class="form-control" name="description" rows="1" placeholder="Write description.." required></textarea>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <div class="row">
              <div class="col-7">
                <div class="d-flex py-1 align-items-center">
                  <div class="flex-fill">
                    <div class="form-label">Unit</div>
                    <input type="text" id="service-unit" name="unit" placeholder="enter unit.." class="form-control"/>
                  </div>
                </div>
              </div>
              <div class="col">
                <div class="d-flex py-1 align-items-center">
                  <div class="flex-fill">
                    <div class="form-label">Duration</div>
                    <input type="text" id="service-duration" name="duration" placeholder="enter duration.." class="form-control" />
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <div class="d-flex py-1 align-items-center">
              <div class="flex-fill">
                <div class="form-label required">Amount</div>
                <input class="maskedInput form-control" id="service-amount" data-hidden-input="service-amountx" max="100" min="0" placeholder="Amount" required />
                <input type="hidden" id="service-amountx" name="amount" />
              </div>
            </div>
          </div>
          <div class="mb-3">
            <div class="d-flex py-1 align-items-center">
              <div class="flex-fill">
                <label class="form-label required">Kind</label>
                <select class="form-select" id="service-kind" name="kind" required>
                  <option value="" disabled selected>Select</option>
                  <option value="exvat">Ex VAT</option>
                  <option value="incvat">Inc VAT</option>
                </select>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <div class="d-flex py-1 align-items-center">
              <div class="flex-fill">
                <label class="form-label required">VAT Type</label>
                <select class="form-select" id="service-vat-type" name="vat_type" required>
                  <option value="" disabled selected>Select</option>
                  <option value="VATable">VAT Sales</option>
                  <option value="VAT Exempt">VAT Exempt</option>
                  <option value="VAT Zero_Rated">VAT Zero Rated</option>
                  <option value="Non-VAT">Non VAT</option>
                </select>
              </div>
            </div>
          </div>
          <div class="serviceitem-repeater">
            <button class="btn btn-sm-new-variation btn-outline-primary mb-1" type="button" data-repeater-create><i class="ti ti-plus"></i>Add Item</button>
            <div data-repeater-list="service_breakdown_group">
              <div class="row mb-1" data-repeater-item>
                <div class="col-7 mb-2">
                  <textarea type="text" id="description_field" class="form-control" name="breakdown_description" rows="1" placeholder="Write description.."></textarea>
                </div>
                <div class="col-4 mb-2">
                  <input type="text" class="regexInput form-control" name="qty" placeholder="enter quantity.." id="term_field">
                </div>
                <div class="col-1 mb-2 pr-item-delete">
                  {{-- <button class="btn btn-icon btn-ghost-danger pr-item-delete" data-bs-toggle="modal" data-bs-target="#modal-repeater-delete" type="button" data-repeater-delete>
                    <i class="ti ti-trash icon"></i>
                  </button> --}}
                  <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" data-repeater-delete>
                    <i class="ti ti-trash icon"></i>
                  </button>
                </div>
              </div>
            </div>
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

{{-- Activity Log Modal Start --}}
@if ($activities->count() > 0)
  <div class="modal modal-right fade" id="mdl-activityLog" tabindex="-1" role="dialog" aria-labelledby="activityLog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header d-flex align-items-center">
          <h5 class="modal-title" id="staticBackdropLabel">Product Item Logs</h5>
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
                      <div class="text-primary">{{ ucfirst($activity->event) }} Product Item</div>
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
                              $label = ucfirst(str_replace('_', ' ', $key));
                              if ($key == 'kind') {
                                if ($oldValue == 'exvat' || $newValue == 'exvat') {
                                  $value = 'Ex VAT';
                                  $oldValue = $oldValue == 'exvat' ? "Ex VAT" : $oldValue;
                                  $newValue = $newValue == 'exvat' ? "Ex VAT" : $newValue;
                                }
                                if ($oldValue == 'incvat' || $newValue == 'incvat') {
                                  $value = 'Inc VAT';
                                  $oldValue = $oldValue == 'incvat' ? "Inc VAT" : $oldValue;
                                  $newValue = $newValue == 'incvat' ? "Inc VAT" : $newValue;
                                }
                              }
                              if ($key == 'vat_type') {
                                $label = "VAT Type";
                                if ($oldValue == 'VAT Zero_Rated' || $newValue == 'VAT Zero_Rated') {
                                  $value = "VAT Zero Rated";
                                  $oldValue = $oldValue == 'VAT Zero_Rated' ? "VAT Zero Rated" : $oldValue;
                                  $newValue = $newValue == 'VAT Zero_Rated' ? "VAT Zero Rated" : $newValue;
                                }
                              }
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
                          {{-- Cyrix Joshua Corpuz created the entry:  --}}
                          {{ $activity->causer->full_name }} created the entry:
                        </div>
                        <ul class="mt-2 ul-circle">
                          @foreach ($activity->properties['new'] as $key => $value)
                            @php
                              $label = ucfirst(str_replace('_', ' ', $key));
                              if ($key == 'kind') {
                                if ($value == 'exvat') {
                                  $value = 'Ex VAT';
                                }
                                if ($value == 'incvat') {
                                  $value = 'Inc VAT';
                                }
                              }
                              if ($key == 'vat_type') {
                                $label = "VAT Type";
                                if ($value == 'VAT Zero_Rated') {
                                  $value = "VAT Zero Rated";
                                }
                              }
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
@include('_partials.amount-masking-js')
<script type="text/javascript">
  if ($(".serviceitem-repeater").length) {
    $(".serviceitem-repeater").repeater({
      isFirstItemUndeletable: false,
      show: function () {
        $(this).slideDown();
      },
      hide: function(deleteElement) {
        $(this).slideUp(deleteElement);
        // document.getElementById('repeater-delete').addEventListener('click', function(){
        //   deleteElement();
        // })
      }
    });
  }
</script>
<script type="text/javascript">
  var currencyMask = IMask(document.getElementById('service-amount'),
    {
      mask: [
        {
          lazy: false,
          mask: Number,
          scale: 2,
          thousandsSeparator: ',',
          padFractionalZeros: true,
          radix: '.',
          mapToRadix: ['.'],
        }
      ]
    }
  );
  // $(document).on('click', '#form-submit-btn', function () {
  //   var amount = currencyMask.unmaskedValue;
  //   $('#service-amount').val(amount);
  // });
</script>

<script type="text/javascript">
  $('.projectselect').select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select Project",
    dropdownParent: $('#service-item-create-modal')
  });
</script>

<script>
  $(document).on('click', '.store-record', function () {
    var url = route('portal.service-items.store');
    var modal = $('#modal-form');

    $('#form-title').text('Add Service Item');

    modal.attr('action', url);
    modal.find('input[name=_method]').val('POST');``

    //Clears out the whole inputs in the form
    $(':input', '#modal-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>

<script>
  $(document).on('click', '.store-service', function () {
    var url = route('portal.service-items.store');
    var modal = $('#service-form');

    $('#form-title').text('Add Service Item');

    var repeaterList = modal.find('[data-repeater-list="service_breakdown_group"]');
    repeaterList.find('[data-repeater-item]').remove();
    var existingItems = repeaterList.find('[data-repeater-item]').length;

    modal.attr('action', url);
    modal.find('input[name=_method]').val('POST');
    $('#service-form')[0].reset();
  });
</script>
<script>
  $(document).on('click', '.update-service', function () {
    var mod_id = $(this).data('id');
    var modal = $('#service-form');
    var url = route('portal.service-items.update', mod_id);

    $('#form-title').text("Edit Service Item");
    modal.attr('action', url);
    modal.find('input[name=_method]').val('PATCH');

    $.get(route('portal.service-items.edit', mod_id), function (data) {
      modal.find('#service-name').val(data.service_item.name);
      modal.find('#service-desc').val(data.service_item.description);
      modal.find('#service-unit').val(data.service_item.unit);
      modal.find('#service-duration').val(data.service_item.duration);
      modal.find('#service-amount').val(data.service_item.amount).trigger('input');;
      modal.find('#service-amountx').val(data.service_item.amount);
      modal.find('#service-kind').val(data.service_item.kind);
      modal.find('#service-vat-type').val(data.service_item.vat_type);
      modal.find('#form-submit-btn').text('Update');

      var repeaterItems = data.service_breakdown;

      var repeaterList = modal.find('[data-repeater-list="service_breakdown_group"]');
      repeaterList.empty(); // Clear existing repeater items

      repeaterItems.forEach(function (item, index) {
        var qtyValue = item.qty == null ? '' : item.qty;
        var newItem = `
            <div class="row mb-1" data-repeater-item>
                <div class="col-7 mb-2">
                    <textarea type="text" class="form-control" name="service_breakdown_group[${index}][breakdown_description]" rows="1" placeholder="Write description..">${item.description}</textarea>
                </div>
                <div class="col-4 mb-2">
                    <input type="text" class="form-control" name="service_breakdown_group[${index}][qty]" placeholder="enter quantity.." value="${qtyValue}">
                </div>
                <div class="col-1 mb-2">
                    <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" data-repeater-delete>
                        <i class="ti ti-trash icon"></i>
                    </button>
                </div>
            </div>
        `;
        repeaterList.append(newItem);
      });

      var existingItems = repeaterList.find('[data-repeater-item]').length;
      // If no existing items, add an empty item
      if (existingItems === 0) {
        repeaterList.empty()
      }
    });
  });
</script>
@endsection
