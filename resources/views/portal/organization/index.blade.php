@extends('_layouts.portal')

@section('title', $organization->name. ' Invoice Settings')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<style>
  .alert-container .alert{
    width: 448px;
    margin-bottom: 0px;
  }
  .ck-editor__main .ck-editor__editable{
    height: 180px;
  }
  .text-muted-sub { color: #7e8592; }

  .logs-datetime { font-size: 0.865em; }

  .dropzone-card {
    border: 2px dashed var(--tblr-border-color, #c9ced6);
    border-radius: 0.75rem;
    background: var(--tblr-bg-surface-secondary, #f5f7fb);
    min-height: 150px;
    padding: 1.25rem;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    cursor: pointer;
    position: relative;
    overflow: hidden;
    transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
  }
  .dropzone-card:hover,
  .dropzone-card.dragover {
    border-color: var(--tblr-primary, #206bc4);
    background: rgba(var(--tblr-primary-rgb, 32, 107, 196), 0.06);
    box-shadow: 0 0 0 0.2rem rgba(var(--tblr-primary-rgb, 32, 107, 196), 0.1);
  }
  .dropzone-card:focus-visible {
    outline: none;
    border-color: var(--tblr-primary, #206bc4);
    box-shadow: 0 0 0 0.2rem rgba(var(--tblr-primary-rgb, 32, 107, 196), 0.15);
  }
  .dropzone-card.dropzone-readonly {
    cursor: default;
    background: var(--tblr-bg-surface, #fff);
  }
  .dropzone-card.dropzone-readonly:hover {
    border-color: var(--tblr-border-color, #c9ced6);
    box-shadow: none;
    background: var(--tblr-bg-surface, #fff);
  }
  .dropzone-icon-wrap {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: rgba(var(--tblr-primary-rgb, 32, 107, 196), 0.12);
    color: var(--tblr-primary, #206bc4);
    font-size: 1.5rem;
    margin-bottom: 0.65rem;
    transition: transform 0.15s ease;
  }
  .dropzone-card:hover .dropzone-icon-wrap,
  .dropzone-card.dragover .dropzone-icon-wrap {
    transform: translateY(-2px) scale(1.05);
  }
  .dropzone-title {
    font-weight: 600;
    margin: 0;
    color: var(--tblr-body-color, #1e293b);
  }
  .dropzone-hint {
    font-size: 0.8rem;
    color: var(--tblr-secondary, #7e8592);
    margin: 0.15rem 0 0;
  }
  .dropzone-dims {
    display: inline-block;
    margin-top: 0.6rem;
    padding: 0.15rem 0.55rem;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.02em;
    background: rgba(var(--tblr-primary-rgb, 32, 107, 196), 0.1);
    color: var(--tblr-primary, #206bc4);
  }
  .dropzone-preview {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    width: 100%;
  }
  .dropzone-preview img {
    max-width: 100%;
    max-height: 110px;
    width: auto;
    object-fit: contain;
    border-radius: 0.375rem;
    background: #fff;
    padding: 0.35rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
  }
  .dropzone-icon-card .dropzone-preview img,
  .dropzone-icon-card.dropzone-readonly img {
    max-height: 90px;
    max-width: 90px;
    border-radius: 0.5rem;
  }
  .dropzone-readonly img {
    max-width: 100%;
    max-height: 110px;
    width: auto;
    object-fit: contain;
    border-radius: 0.375rem;
    background: #fff;
    padding: 0.35rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
  }
  .dropzone-file-row {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    max-width: 100%;
  }
  .dropzone-file-name {
    font-size: 0.78rem;
    color: var(--tblr-secondary, #7e8592);
    max-width: 220px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }
  .dropzone-replace-hint {
    font-size: 0.72rem;
    color: var(--tblr-primary, #206bc4);
    font-weight: 500;
    opacity: 0;
    transition: opacity 0.15s ease;
    margin: 0;
  }
  .dropzone-card:hover .dropzone-replace-hint,
  .dropzone-card.dragover .dropzone-replace-hint {
    opacity: 1;
  }
  .dropzone-note {
    font-size: 0.78rem;
    color: var(--tblr-secondary, #7e8592);
    margin-top: 0.4rem;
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
      <div class="col-3 d-md-block border-end">
        @include('portal.organization._partials.sidemenu')
      </div>
      <div class="col d-flex flex-column">
        <div class="card-body">
          <div class="d-flex mb-4">
            <div>
              <h2 class="mt-1">Billing Invoice Settings</h2>
              <p>All information here will be shown in your Organization's Invoice as headings</p>
            </div>
            @if ($activities->count() > 0)
              <div class="ms-auto">
                <a href="" class="btn btn-outline-primary mb-1" data-bs-toggle="modal" data-bs-target="#mdl-activityLog"><i class="ti ti-list-details icon"></i> <span>Show Logs</span></a>
              </div>
            @endif
          </div>
          <div class="px-3">
            <div class="row g-3 mb-3">
              <div class="col-12 col-lg-7">
                <label class="form-label fw-semibold" for="logo">Upload Business Logo</label>
                <form id="upload-logo-form" action="{{ route('portal.uploadLogo') }}" method="post"
                  enctype="multipart/form-data">
                  @csrf
                  @can('update organizations')
                    <div class="dropzone-card dropzone-logo" id="logo-dropzone" role="button" tabindex="0"
                      aria-label="Upload business logo">
                      <input type="file" class="d-none" name="logo" id="logo" accept="image/*">
                      <div class="dropzone-empty" id="logo-empty">
                        <div class="dropzone-icon-wrap"><i class="ti ti-photo-plus"></i></div>
                        <p class="dropzone-title">Click to browse <span class="fw-normal text-muted">or drag &amp; drop</span></p>
                        <span class="dropzone-dims">690 &times; 176 px</span>
                      </div>
                      <div class="dropzone-preview logo-preview @unless($organization->logo) d-none @endunless"
                        id="logo-preview">
                        @if($organization->logo)
                          <img id="attachment-img-tag" src="{{ getSftpStaticFile($organization->logo) }}" alt="Business logo">
                          <div class="dropzone-file-row">
                            <span class="dropzone-file-name" id="logo-file-name">Current logo</span>
                          </div>
                        @else
                          <img id="attachment-img-tag" alt="Business logo">
                          <div class="dropzone-file-row">
                            <span class="dropzone-file-name" id="logo-file-name"></span>
                          </div>
                        @endif
                        <p class="dropzone-replace-hint">Click or drop a new image to replace</p>
                      </div>
                    </div>
                  @else
                    <div class="dropzone-card dropzone-readonly logo-preview">
                      @if($organization->logo)
                        <img src="{{ getSftpStaticFile($organization->logo) }}" alt="Business logo">
                      @else
                        <div>
                          <div class="dropzone-icon-wrap"><i class="ti ti-photo-off"></i></div>
                          <p class="dropzone-hint">No logo uploaded</p>
                        </div>
                      @endif
                    </div>
                  @endcan
                </form>
                <div class="dropzone-note">Recommended dimensions: <strong>690 &times; 176 px</strong>. Kindly upload a PNG file with no background for your logo.</div>
              </div>

              <div class="col-12 col-lg-5">
                <label class="form-label fw-semibold" for="icon">Upload Business Icon</label>
                <form id="upload-icon-form" action="{{ route('portal.uploadIcon') }}" method="post"
                  enctype="multipart/form-data">
                  @csrf
                  @can('update organizations')
                    <div class="dropzone-card dropzone-icon-card" id="icon-dropzone" role="button" tabindex="0"
                      aria-label="Upload business icon">
                      <input type="file" class="d-none" name="icon" id="icon" accept="image/*">
                      <div class="dropzone-empty" id="icon-empty">
                        <div class="dropzone-icon-wrap"><i class="ti ti-photo-plus"></i></div>
                        <p class="dropzone-title">Click to browse <span class="fw-normal text-muted">or drag &amp; drop</span></p>
                        <span class="dropzone-dims">150 &times; 150 px</span>
                      </div>
                      <div class="dropzone-preview icon-preview @unless($organization->icon_logo) d-none @endunless"
                        id="icon-preview">
                        @if($organization->icon_logo)
                          <img id="icon-attachment-img-tag" src="{{ getSftpStaticFile($organization->icon_logo) }}" alt="Business icon">
                          <div class="dropzone-file-row">
                            <span class="dropzone-file-name" id="icon-file-name">Current icon</span>
                          </div>
                        @else
                          <img id="icon-attachment-img-tag" alt="Business icon">
                          <div class="dropzone-file-row">
                            <span class="dropzone-file-name" id="icon-file-name"></span>
                          </div>
                        @endif
                        <p class="dropzone-replace-hint">Click or drop a new image to replace</p>
                      </div>
                    </div>
                  @else
                    <div class="dropzone-card dropzone-readonly dropzone-icon-card icon-preview">
                      @if($organization->icon_logo)
                        <img src="{{ getSftpStaticFile($organization->icon_logo) }}" alt="Business icon">
                      @else
                        <div>
                          <div class="dropzone-icon-wrap"><i class="ti ti-photo-off"></i></div>
                          <p class="dropzone-hint">No icon uploaded</p>
                        </div>
                      @endif
                    </div>
                  @endcan
                </form>
                <div class="dropzone-note">Recommended dimensions: <strong>150 &times; 150 px</strong>. Kindly upload a PNG file with no background for your icon.</div>
              </div>
            </div>
            <form class="row g-3 mt-4 mb-3 needs-validation" novalidate action="{{ route('portal.organization.update', encrypt($organization->id)) }}" method="POST">
              @csrf
              @method('PUT')
              <h3 class="card-title text-primary mb-0">Billing Information</h3>
              <input type="hidden" name="org_id" value="{{ encrypt($organization->id) }}">
              <div class="col-12 col-md-6 px-3">
                <div class="form-group mb-2">
                  <div class="form-label required">Billing Name: </div>
                  <input type="text" class="form-control" placeholder="Billing Name" name="organization_name"
                    value="{{ $organization->name ?? old('organization_name') }}" required
                    @cannot('update organizations') disabled @endcannot>
                    @include('_partials.validation', [
                      'invalid' => 'Enter Billing Name'
                    ])
                </div>
                <div class="form-group mb-2">
                  <div class="form-label">TIN No.: </div>
                  <input type="text" class="form-control" placeholder="TIN No." value="{{ $profile->tin ?? old('tin') }}" name="tin" @cannot('update organizations') disabled @endcannot>
                </div>
                <div class="form-group mb-2">
                  <div class="form-label">Website: </div>
                  <input type="text" class="form-control" placeholder="Website" value="{{ $profile->website ?? old('website') }}" name="website" @cannot('update organizations') disabled @endcannot>
                </div>
                <div class="form-group mb-2">
                  <div class="form-label">Billing Email: </div>
                  <input type="text" class="form-control" placeholder="Billing Email"
                    value="{{ $profile->email ?? old('email') }}" name="email"
                    @cannot('update organizations') disabled @endcannot>
                </div>
                <div class="form-group mb-2">
                  <div class="form-label">Company Contact No.:</div>
                  <input type="text" class="form-control" placeholder="Company Contact No."
                    value="{{ $profile->telephone ?? old('contact_number') }}" name="contact_number"
                    @cannot('update organizations') disabled @endcannot>
                </div>
                @php
                  $fiscalYearDates = $profile?->fiscalYearDates();
                @endphp
                <div class="form-group mb-2">
                  <div class="form-label">Fiscal Year Start:</div>
                  <input type="date" class="form-control" name="fiscal_year_start"
                    value="{{ old('fiscal_year_start', $fiscalYearDates ? $fiscalYearDates['fiscal_year_start']->format('Y-m-d') : '') }}"
                    @cannot('update organizations') disabled @endcannot>
                  @if ($fiscalYearDates)
                    <small class="text-muted">
                      Fiscal year: Start {{ $fiscalYearDates['fiscal_year_start']->format('M j') }} - End {{ $fiscalYearDates['fiscal_year_end']->format('M j') }}
                    </small>
                  @endif
                </div>
              </div>
              {{-- If Billing Address is Philippines --}}
              <div class="col-12 col-md-6 px-3">
                <div class="form-group mb-2">
                  <div class="form-label">Address Line 1: </div>
                  <input type="text" class="form-control address-input" placeholder="Line One" name="line_one" value="{{ $primaryAddress?->line ?? old('line_one') }}" @cannot('update organizations') disabled @endcannot>
                  @include('_partials.validation', [
                    'invalid' => 'Enter line 1'
                  ])
                </div>
                <div class="form-group mb-2">
                  <div class="form-label">Address Line 2: </div>
                  <input type="text" class="form-control" placeholder="Line Two" name="line_two" value="{{ $primaryAddress?->line2 ?? old('line_two') }}" @cannot('update organizations') disabled @endcannot>
                </div>
                <div class="form-group mb-2">
                  <div class="form-label">Country: </div>
                  <select class="form-select address-input" name="country" id="country" @cannot('update organizations') disabled @endcannot>
                    @if ($hasAddress)
                    @foreach ($countries as $country)
                    <option value="{{ $country->name }}" @selected($primaryAddress?->country == $country->name)>{{
                      $country->name }}</option>
                    @endforeach
                    @endif
                  </select>
                  @include('_partials.validation', [
                    'invalid' => 'Select Country'
                  ])
                </div>
                <div class="form-group mb-2">
                  <div class="form-label">Region: </div>
                  <select class="form-select address-input" name="region" id="region" @cannot('update organizations') disabled @endcannot>
                    @if ($hasAddress)
                    @foreach ($regions as $region)
                    <option value="{{ $region->name }}" @selected($primaryAddress?->region == $region->name)>
                      {{ $region->name }}
                    </option>
                    @endforeach
                    @endif
                  </select>
                  @include('_partials.validation', [
                    'invalid' => 'Select Region'
                  ])
                </div>
                <div class="form-group mb-2">
                  <div class="form-label">City: </div>
                  <select class="form-select address-input" name="city" id="city" @cannot('update organizations') disabled @endcannot>
                    @if ($hasAddress)
                    @foreach ($cities as $city)
                    <option value="{{ $city->name }}" @selected($hasAddress && $primaryAddress?->city == $city->name)>
                      {{ $city->name }}
                    </option>
                    @endforeach
                    @endif
                  </select>
                  @include('_partials.validation', [
                    'invalid' => 'Select City'
                  ])
                </div>
                <div class="form-group mb-2">
                  <div class="form-label">Zip: </div>
                  <input type="text" name="zip" class="form-control address-input" placeholder="Zip code"
                    value="{{ $primaryAddress?->zip ?? '' }}" @cannot('update organizations') disabled @endcannot>
                    @include('_partials.validation', [
                      'invalid' => 'Enter zip'
                    ])
                </div>
              </div>
              <h3 class="card-title text-primary mt-3 mb-0">Invoice Email Settings</h3>
              <div class="col-12 col-md-6 px-3">
                <div class="form-group mb-3">
                  <div class="form-label">Sender Email: </div>
                  <small class="form-hint">Enter the email address that will appear as the reply to of the invoice. This is the address your customers will see when they receive the invoice.</small>
                  <input type="text" class="form-control" placeholder="Sender Email"
                    value="{{ $organization->invoiceEmailSetting?->sender_email }}" name="sender_email"
                    @cannot('update organizations') disabled @endcannot>
                </div>
                <div class="form-group mb-3">
                  <div class="form-label">Sender Name:</div>
                  <small class="form-hint mt-1">Enter the name that will appear as the sender of the invoice email. This could be your organization’s name or a specific person’s name, ensuring your customers recognize who the invoice is from.</small>
                  <input type="text" class="form-control" placeholder="Sender Name" name="sender_name"
                  value="{{ $organization->invoiceEmailSetting?->sender_name }}"
                  @cannot('update organizations') disabled @endcannot>
                  @include('_partials.validation', [
                    'invalid' => 'Enter Billing Name'
                  ])
                </div>
              </div>
              <div class="col-12 col-md-6 px-3">
                <div class="form-group mb-3">
                  <div class="form-label">Payment Details/Instructions: </div>
                  <small class="form-hint mb-2">Enter any additional payment details or instructions you want to show in invoices. This can include bank account information, payment terms, or any other specific instructions for your customers.</small>
                  <textarea class="editor form-control border-0 " name="instruction" id="payment-email-editor" placeholder="Payment Details/Instructions to show on the email content">{!! $organization->invoiceEmailSetting?->instruction !!}</textarea>
                </div>
              </div>
              <div class="col-12 justify-content-end px-3 pt-3">
                @can('update organizations')
                <div class="bg-transparent mt-auto">
                  <div class="btn-list justify-content-end">
                    <input type="submit" value="Update" class="btn btn-primary">
                  </div>
                </div>
                @endcan
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('modals')
{{-- Activity Log Modal Start --}}
@if ($activities->count() > 0)
  <div class="modal modal-right fade" id="mdl-activityLog" tabindex="-1" role="dialog" aria-labelledby="activityLog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header d-flex align-items-center">
          <h5 class="modal-title" id="staticBackdropLabel">Billing Invoice Logs</h5>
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
                        {{ ucfirst($activity->event) }} {{ ucwords(str_replace('_', ' ', $activity->properties['column'])) }}
                      </div>
                      <div class="text-alternate">
                        {{-- Aug 7, 2024 05:36 PM --}}
                        {{ date('M d, Y h:i A', strtotime($activity->created_at)) }}
                      </div>
                      <div class="text-muted-sub fs-5 pt-1">
                        {{-- 6 days ago --}}
                        {{ $activity->created_at->diffForHumans() }}
                      </div>
                      <div class="text-muted mt-1">
                        @if($activity->event == 'updated')
                          @if ($activity->description == 'updated')
                            {{ $activity->causer->full_name }} {{ $activity->description }} the
                            {{ ucwords(str_replace('_', ' ', $activity->properties['column'])) }} from
                            <b>{{ $activity->properties['old'] ?? 'No Entry' }}</b>
                            to <b>{{ $activity->properties['new'] }} </b>
                          @else
                            {{-- Cyrix Joshua Corpuz cleared the <b> Sender Email </b> --}}
                            {{ $activity->causer->full_name }} {{ $activity->description }} the
                            <b>{{ ucwords(str_replace('_', ' ', $activity->properties['column'])) }} </b>
                          @endif

                        @endif
                        @if ($activity->description == 'added')
                          {{-- Jane Doe added the <b> Email </b> --}}
                          {{ $activity->causer->full_name }} {{ $activity->description }} the
                          <b>
                            {{ ucwords(str_replace('_', ' ', $activity->properties['column'])) }}
                            : {{ $activity->properties['new'] }}
                          </b>
                        @endif
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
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
<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
@include('_partials.validation-js')
@endsection

@section('page-scripts')
{{-- ckeditor5 --}}
<script>
  ClassicEditor
    .create( document.querySelector( '#payment-email-editor' ),{
      toolbar: {
        removeItems: [ 'imageUpload','uploadImage','mediaEmbed','insertTable','heading' ]
      }
    } )
    .catch( error => {
        console.error( error );
    }
  );
</script>
<script type="text/javascript">
  $("#currency_id").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select primary currency",
  });
  $("#secondary_currency_id").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select secondary currency",
  });
  $("#country").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select a country",
  });
  $("#region").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select a region",
  });
  $("#city").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select a city",
  });

</script>
@if (!$hasAddress)
<script>
  var country = $('#country');
  $.get(route('countries.fetch'), function (data) {
    country.find('option')
      .remove()
      .end()
      .append('<option></option>')
    data.forEach(element => {
      country.append(
        $('<option></option>').val(element.name).html(element.name)
      )
    });
  })
</script>
@endif
<script>
  // Function to populate options for Select2
  function populateSelect2($select2,params, data) {
      $select2.empty(); // Clear existing options
      $select2.append('<option></option>'); // Add an empty option
      data.forEach(function (element) {
          $select2.append($('<option></option>').val(element.name).html(element.name));
      });
      $select2.trigger('change'); // Trigger change event to update Select2
      if(params){
        $select2.val(params).trigger('change');
      }
  }

  // Function to make an Ajax request and populate Select2
  function populateSelect2Options(route, params, $select2) {
      $.get(route, params, function (data) {
        populateSelect2($select2,params, data);
      });
  }
  // Country change event
  $('#country').change(function () {
      var country = this.value;
      var $region = $('#region');
      var $city = $('#city');
      var params = $('#hidden-region').val();

      if (country) {
        // Make an Ajax request to get regions for the selected country
        populateSelect2Options(route('regions.fetch', country), params, $region);
      } else {
        // If no country is selected, clear and trigger change for dependent dropdowns
        $region.empty().trigger('change');
        $city.empty().trigger('change');
      }
  });

  // Region change event
  $('#region').change(function () {
      var region = this.value;
      var country = $('#country').val();
      var $city = $('#city');
      var params = $('#hidden-city').val();

      if (country && region) {
        // Make an Ajax request to get cities for the selected country and region
        populateSelect2Options(route('cities.fetch', region), params, $city);
      } else {
          // If no country or region is selected, clear and trigger change for dependent dropdown
          $city.empty().trigger('change');
      }
  });
</script>

<script>
  $(document).ready(function() {
    // Function to update the required attribute based on input values
    function updateRequired() {
      // Check if any of the fields have a value
      var anyFieldValue = false;
      $('.address-input').each(function() {
        // Check if the element is a select element
        if ($(this).is('select')) {
          var selectedOption = $(this).val();
          if (selectedOption !== null && selectedOption.trim() !== '') {
            anyFieldValue = true;
            return false; // Break out of the loop once a non-empty and non-disabled field is found
          }
        } else {
          // For other input elements, use .val().trim() as before
        if ($(this).val().trim() !== '') {
          anyFieldValue = true;
          return false; // Break out of the loop once a non-empty field is found
          }
        }
      });

      // Set or unset the required attribute based on the result
      $('.address-input').prop('required', anyFieldValue);
    }

    // Attach the event listener to input fields
    $('.address-input').on('input', updateRequired);
  });
</script>


<script>
  $(document).ready(function() {
    var staged = { logo: null, icon: null };
    var objectUrls = { logo: null, icon: null };
    var uploading = false;

    function showAlertSuccess(message) {
      var alert = document.getElementById('alert-success');
      if (!alert) return;
      alert.classList.remove('d-none');
      alert.classList.remove('fade-out');
      document.getElementById('success-msg').innerHTML = message;
      setTimeout(function() {
        alert.classList.add('fade-out');
      }, 1100);
    }

    function showAlertError(message) {
      var errorToast = `
        <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert">
          <div class="d-flex">
            <div class="me-1">
              <i class="ti ti-alert-circle icon"></i>
            </div>
            <div class="error-msg">
              ${message}
            </div>
          </div>
          <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
      `;
      $('#alert-con').append(errorToast);
    }

    function stageFile(key) {
      var input = document.getElementById(key);
      if (!input) return;
      var file = input.files && input.files[0];
      if (!file) return;

      staged[key] = file;
      if (objectUrls[key]) {
        URL.revokeObjectURL(objectUrls[key]);
      }
      objectUrls[key] = URL.createObjectURL(file);

      $('#' + key + '-preview img').attr('src', objectUrls[key]);
      $('#' + key + '-file-name').text(file.name);
      $('#' + key + '-preview').removeClass('d-none');
      $('#' + key + '-empty').addClass('d-none');
    }

    function setupDropzone(zoneId, inputId) {
      var zone = document.getElementById(zoneId);
      var input = document.getElementById(inputId);
      if (!zone || !input) return;

      zone.addEventListener('click', function(e) {
        if (e.target === input || uploading) return;
        input.click();
      });

      zone.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          if (!uploading) input.click();
        }
      });

      zone.addEventListener('dragover', function(e) {
        e.preventDefault();
        if (!uploading) zone.classList.add('dragover');
      });

      zone.addEventListener('dragleave', function() {
        zone.classList.remove('dragover');
      });

      zone.addEventListener('drop', function(e) {
        e.preventDefault();
        zone.classList.remove('dragover');
        if (uploading) return;
        if (e.dataTransfer.files && e.dataTransfer.files.length) {
          input.files = e.dataTransfer.files;
          stageFile(inputId);
        }
      });
    }

    setupDropzone('logo-dropzone', 'logo');
    setupDropzone('icon-dropzone', 'icon');

    $('#logo').on('change', function() { stageFile('logo'); });
    $('#icon').on('change', function() { stageFile('icon'); });

    function uploadOne(formSelector, key, successMessage, errorMessage) {
      return new Promise(function(resolve, reject) {
        $.ajax({
          url: $(formSelector).attr('action'),
          type: 'POST',
          data: new FormData($(formSelector)[0]),
          processData: false,
          contentType: false,
          success: function(response) {
            if (response.success) {
              $('#' + key + '-preview img').attr('src', response.path);
              $('#' + key + '-file-name').text('Uploaded just now');
              staged[key] = null;
              showAlertSuccess(successMessage);
              resolve(response);
            } else {
              showAlertError(errorMessage);
              reject(new Error(errorMessage));
            }
          },
          error: function() {
            showAlertError('An error occurred while uploading the ' + key + '.');
            reject(new Error(errorMessage));
          }
        });
      });
    }

    function uploadStaged() {
      var tasks = [];
      if (staged.logo) {
        tasks.push(uploadOne('#upload-logo-form', 'logo',
          'The logo was uploaded successfully.',
          'Logo file not uploaded'));
      }
      if (staged.icon) {
        tasks.push(uploadOne('#upload-icon-form', 'icon',
          'The icon was uploaded successfully.',
          'Icon file not uploaded'));
      }
      return Promise.all(tasks);
    }

    var $updateForm = $('form.needs-validation');

    $updateForm.find('input[type="submit"]').on('click', function(e) {
      if (uploading) {
        e.preventDefault();
        return;
      }
      if (!staged.logo && !staged.icon) return;

      var form = $updateForm[0];
      if (!form.checkValidity()) return;

      e.preventDefault();
      uploading = true;
      var btn = this;

      uploadStaged().then(function() {
        uploading = false;
        if (typeof form.requestSubmit === 'function') {
          form.requestSubmit(btn);
        } else {
          form.submit();
        }
      }).catch(function() {
        uploading = false;
      });
    });
  });
</script>

@endsection
