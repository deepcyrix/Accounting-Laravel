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
            <div class="ms-auto">
              <a href="" class="btn btn-outline-primary mb-1" data-bs-toggle="modal" data-bs-target="#mdl-activityLog"><i class="ti ti-list-details icon"></i> <span>Show Logs</span></a>
            </div>
          </div>
          <div class="px-3">
            <div class="d-flex py-1 align-items-center mb-3">
              <form id="upload-logo-form" action="{{ route('portal.uploadLogo') }}" method="post"
                enctype="multipart/form-data">
                @csrf
                @can('update organizations')
                  <div class="me-3">
                    <label class="form-label">Upload Business Logo</label>
                    <input type="file" class="form-control" name="logo" id="logo" accept="image/*" required>
                    <small class="text-muted">Kindly upload a PNG file with no background for your logo</small>
                  </div>
                @endcan
              </form>

              <div class="logo-preview">
                @if($organization->logo)
                  {{-- avatar avatar-xl --}}
                  <img class="" id="attachment-img-tag" src="{{ getSftpStaticFile($organization->logo) }}" height="40" width="auto">
                @else
                  <a href="javascript::void(0);"><img src="https://via.placeholder.com/300x112/cfd2d5/fff?text=No+Image+Uploaded"></a>
                @endif
              </div>
            </div>

            <div class="d-flex py-1 align-items-center mb-3">
              <form id="upload-icon-form" action="{{ route('portal.uploadIcon') }}" method="post"
                enctype="multipart/form-data">
                @csrf
                @can('update organizations')
                  <div class="me-3">
                    <label class="form-label">Upload Business Icon</label>
                    <input type="file" class="form-control" name="icon" id="icon" accept="image/*" required>
                    <small class="text-muted">Kindly upload a PNG file with no background for your icon</small>
                  </div>
                @endcan
              </form>

              <div class="icon-preview">
                @if($organization->icon_logo)
                  <img class="avatar avatar-lg" id="icon-attachment-img-tag" src="{{ getSftpStaticFile($organization->icon_logo) }}" height="40">
                @else
                  <a href="javascript::void(0);"><img src="https://via.placeholder.com/112/cfd2d5/fff?text=No+Image+Uploaded"></a>
                @endif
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
                  <small class="form-hint mb-2">Enter any additional payment details or instructions you want to show in the email content. This can include bank account information, payment terms, or any other specific instructions for your customers.</small>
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
  <div class="modal modal-right fade" id="mdl-activityLog" tabindex="-1" role="dialog" aria-labelledby="activityLog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header d-flex align-items-center">
          <h5 class="modal-title" id="staticBackdropLabel">Billing Invoice Logs</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row g-0">
            <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
              <div class="w-100 d-flex sh-1"></div>
              <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                <div class="bg-primary sw-1 sh-1 rounded-xl position-relative"></div>
              </div>
              <div class="w-100 d-flex h-100 justify-content-center position-relative">
                <div class="line-w-1 bg-separator h-100 position-absolute"></div>
              </div>
            </div>
            <div class="col mb-4">
              <div class="h-100">
                <div class="d-flex flex-column justify-content-start">
                  <div class="d-flex flex-column">
                    <div class="text-primary">Updated Sender Name</div>
                    <div class="text-alternate">Aug 7, 2024 05:36 PM</div>
                    <div class="text-muted-sub fs-5 pt-1">6 days ago</div>
                    <div class="text-muted mt-1">
                      Cyrix Joshua Corpuz updated the Sender Name to <b>Alpha Corporation</b>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row g-0">
            <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
              <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                <div class="line-w-1 bg-separator h-100 position-absolute"></div>
              </div>
              <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                <div class="bg-red sw-1 sh-1 rounded-xl position-relative"></div>
              </div>
              <div class="w-100 d-flex h-100 justify-content-center position-relative">
                <div class="line-w-1 bg-separator h-100 position-absolute"></div>
              </div>
            </div>
            <div class="col mb-4">
              <div class="h-100">
                <div class="d-flex flex-column justify-content-start">
                  <div class="d-flex flex-column">
                    <div class="text-primary">Cleared Sender Email</div>
                    <div class="text-alternate">Aug 17, 2024 02:18 PM</div>
                    <div class="text-muted-sub fs-5 pt-1">6 days ago</div>
                    <div class="text-muted mt-1">
                      Cyrix Joshua Corpuz cleared the <b>Sender Email</b>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row g-0">
            <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
              <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                <div class="line-w-1 bg-separator h-100 position-absolute"></div>
              </div>
              <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                <div class="bg-primary sw-1 sh-1 rounded-xl position-relative"></div>
              </div>
              <div class="w-100 d-flex h-100 justify-content-center position-relative">
                <div class="line-w-1 bg-separator h-100 position-absolute"></div>
              </div>
            </div>
            <div class="col mb-4">
              <div class="h-100">
                <div class="d-flex flex-column justify-content-start">
                  <div class="d-flex flex-column">
                    <div class="text-primary">Updated Company Name</div>
                    <div class="text-alternate">Aug 17, 2024 02:18 PM</div>
                    <div class="text-muted-sub fs-5 pt-1">6 days ago</div>
                    <div class="text-muted mt-1">
                      Cyrix Joshua Corpuz updated the Company Name from <b>DeepOffice, Inc.</b> to <b>Alpha Corporation</b>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row g-0">
            <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
              <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                <div class="line-w-1 bg-separator h-100 position-absolute"></div>
              </div>
              <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                <div class="bg-primary sw-1 sh-1 rounded-xl position-relative"></div>
              </div>
              <div class="w-100 d-flex h-100 justify-content-center position-relative">
                <div class="line-w-1 bg-separator h-100 position-absolute"></div>
              </div>
            </div>
            <div class="col mb-4">
              <div class="h-100">
                <div class="d-flex flex-column justify-content-start">
                  <div class="d-flex flex-column">
                    <div class="text-primary">Updated Country</div>
                    <div class="text-alternate">Aug 17, 2024 02:18 PM</div>
                    <div class="text-muted-sub fs-5 pt-1">6 days ago</div>
                    <div class="text-muted mt-1">
                      Cyrix Joshua Corpuz updated the Country from <b>Afghanistan</b> to <b>Philippines</b>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row g-0">
            <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
              <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                <div class="line-w-1 bg-separator h-100 position-absolute"></div>
              </div>
              <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                <div class="bg-primary sw-1 sh-1 rounded-xl position-relative"></div>
              </div>
              <div class="w-100 d-flex h-100 justify-content-center position-relative">
                <div class="line-w-1 bg-separator h-100 position-absolute"></div>
              </div>
            </div>
            <div class="col mb-4">
              <div class="h-100">
                <div class="d-flex flex-column justify-content-start">
                  <div class="d-flex flex-column">
                    <div class="text-primary">Updated Website</div>
                    <div class="text-alternate">Aug 17, 2024 02:18 PM</div>
                    <div class="text-muted-sub fs-5 pt-1">6 days ago</div>
                    <div class="text-muted mt-1">
                      Cyrix Joshua Corpuz updated the Website to <b>https://deepofficegroup.com/</b>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row g-0">
            <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
              <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                <div class="line-w-1 bg-separator h-100 position-absolute"></div>
              </div>
              <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                <div class="bg-primary sw-1 sh-1 rounded-xl position-relative"></div>
              </div>
              <div class="w-100 d-flex h-100 justify-content-center position-relative">
                <div class="line-w-1 bg-separator h-100 position-absolute"></div>
              </div>
            </div>
            <div class="col mb-4">
              <div class="h-100">
                <div class="d-flex flex-column justify-content-start">
                  <div class="d-flex flex-column">
                    <div class="text-primary">Updated TIN No</div>
                    <div class="text-alternate">Aug 17, 2024 02:18 PM</div>
                    <div class="text-muted-sub fs-5 pt-1">6 days ago</div>
                    <div class="text-muted mt-1">
                      Cyrix Joshua Corpuz updated the TIN No. to <b>143-341-413</b>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row g-0">
            <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
              <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                <div class="line-w-1 bg-separator h-100 position-absolute"></div>
              </div>
              <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                <div class="bg-primary sw-1 sh-1 rounded-xl position-relative"></div>
              </div>
              <div class="w-100 d-flex h-100 justify-content-center position-relative">
                <div class="line-w-1 bg-separator h-100 position-absolute"></div>
              </div>
            </div>
            <div class="col mb-4">
              <div class="h-100">
                <div class="d-flex flex-column justify-content-start">
                  <div class="d-flex flex-column">
                    <div class="text-primary">Updated Billing Name</div>
                    <div class="text-alternate">Aug 17, 2024 02:18 PM</div>
                    <div class="text-muted-sub fs-5 pt-1">6 days ago</div>
                    <div class="text-muted mt-1">
                      Cyrix Joshua Corpuz updated the Billing Name to <b>DeepOffice, Inc.</b>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row g-0">
            <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
              <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                <div class="line-w-1 bg-separator h-100 position-absolute"></div>
              </div>
              <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                <div class="bg-primary sw-1 sh-1 rounded-xl position-relative"></div>
              </div>
              <div class="w-100 d-flex h-100 justify-content-center position-relative">
                <div class="line-w-1 bg-separator h-100 position-absolute"></div>
              </div>
            </div>
            <div class="col mb-4">
              <div class="h-100">
                <div class="d-flex flex-column justify-content-start">
                  <div class="d-flex flex-column">
                    <div class="text-primary">Updated Business Icon</div>
                    <div class="text-alternate">Aug 17, 2024 02:18 PM</div>
                    <div class="text-muted-sub fs-5 pt-1">6 days ago</div>
                    <div class="text-muted mt-1">
                      Cyrix Joshua Corpuz updated the business icon from
                      <span class="px-1"><img src="{{ asset('doi/assets/branding/doi-icon.png') }}" height="14"/></span> to 
                      <span class="px-1"><img src="{{ asset('doi/assets/branding/maxima-icon.png') }}" height="14"/></span> 
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row g-0">
            <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
              <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                <div class="line-w-1 bg-separator h-100 position-absolute"></div>
              </div>
              <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                <div class="bg-primary sw-1 sh-1 rounded-xl position-relative"></div>
              </div>
              <div class="w-100 d-flex h-100 justify-content-center position-relative">
                <div class="line-w-1 bg-separator h-100 position-absolute"></div>
              </div>
            </div>
            <div class="col mb-4">
              <div class="h-100">
                <div class="d-flex flex-column justify-content-start">
                  <div class="d-flex flex-column">
                    <div class="text-primary">Updated Business Logo</div>
                    <div class="text-alternate">Aug 17, 2024 02:18 PM</div>
                    <div class="text-muted-sub fs-5 pt-1">6 days ago</div>
                    <div class="text-muted mt-1">
                      Cyrix Joshua Corpuz updated the business logo from
                      <span class="px-1"><img src="{{ asset('doi/assets/branding/doi-logo.png') }}" height="14"/></span> to 
                      <span class="px-1"><img src="{{ asset('doi/assets/branding/maxima.png') }}" height="14"/></span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row g-0">
            <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
              <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                <div class="line-w-1 bg-separator h-100 position-absolute"></div>
              </div>
              <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                <div class="bg-green sw-1 sh-1 rounded-xl position-relative"></div>
              </div>
              <div class="w-100 d-flex h-100 justify-content-center position-relative">
                <div class="line-w-1 bg-separator h-100 position-absolute"></div>
              </div>
            </div>
            <div class="col mb-4">
              <div class="h-100">
                <div class="d-flex flex-column justify-content-start">
                  <div class="d-flex flex-column">
                    <div class="text-primary">Uploaded Business Icon</div>
                    <div class="text-alternate">Aug 7, 2024 05:36 PM</div>
                    <div class="text-muted-sub fs-5 pt-1">6 days ago</div>
                    <div class="text-muted mt-1">
                      Cyrix Joshua Corpuz uploaded a new business icon:
                      <span class="px-1"><img src="{{ asset('doi/assets/branding/doi-icon.png') }}" height="14"/></span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row g-0">
            <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
              <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                <div class="line-w-1 bg-separator h-100 position-absolute"></div>
              </div>
              <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                <div class="bg-green sw-1 sh-1 rounded-xl position-relative"></div>
              </div>
              <div class="w-100 d-flex h-100 justify-content-center position-relative"></div>
            </div>
            <div class="col">
              <div class="h-100">
                <div class="d-flex flex-column justify-content-start">
                  <div class="d-flex flex-column">
                    <div class="text-primary">Uploaded Business Logo</div>
                    <div class="text-alternate">Aug 7, 2024 05:36 PM</div>
                    <div class="text-muted-sub fs-5 pt-1">6 days ago</div>
                    <div class="text-muted mt-1">
                      Cyrix Joshua Corpuz uploaded a new business logo:
                      <span class="px-1"><img src="{{ asset('doi/assets/branding/doi-logo.png') }}" height="14"/></span>
                    </div>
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
    // AJAX for logo upload
    $('#logo').change(function() {
      var formData = new FormData($('#upload-logo-form')[0]);

      $.ajax({
        url: $('#upload-logo-form').attr('action'),
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
          if(response.success) {
            $('.logo-preview img').attr('src', response.path);
            let alert = document.getElementById("alert-success")
            alert.classList.remove("d-none");
            document.getElementById("success-msg").innerHTML = 'The logo was uploaded successfully.'
            setTimeout(function() {
              alert.classList.add('fade-out');
            }, 1100);
          } else {
            var errorToast = `
            <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" >
                  <div class="d-flex">
                  <div class="me-1">
                      <i class="ti ti-alert-circle icon"></i>
                  </div>
                  <div id="error-msg" class="error-msg">
                    Logo file not uploaded
                  </div>
                  </div>
                  <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
              </div>
            `;
            $('#alert-con').append(errorToast);
          }
        },
        error: function(xhr, status, error) {
          var errorToast = `
            <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" >
              <div class="d-flex">
              <div class="me-1">
                  <i class="ti ti-alert-circle icon"></i>
              </div>
              <div id="error-msg" class="error-msg">
                An error occurred while uploading the logo.
              </div>
              </div>
              <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
            `;
            $('#alert-con').append(errorToast);
        }
      });
    });

    // AJAX for icon upload
    $('#icon').change(function() {
      var formData = new FormData($('#upload-icon-form')[0]);

      $.ajax({
        url: $('#upload-icon-form').attr('action'),
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
          if (response.success) {
            $('.icon-preview img').attr('src', response.path);
            let alert = document.getElementById("alert-success")
            alert.classList.remove("d-none");
            document.getElementById("success-msg").innerHTML = 'The icon was uploaded successfully.'
            setTimeout(function() {
              alert.classList.add('fade-out');
            }, 1100);
          } else {
            var errorToast = `
            <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" >
                <div class="d-flex">
                <div class="me-1">
                    <i class="ti ti-alert-circle icon"></i>
                </div>
                <div id="error-msg" class="error-msg">
                  Icon file not uploaded
                </div>
                </div>
                <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
            `;
            $('#alert-con').append(errorToast);
          }
        },
        error: function(xhr, status, error) {
          var errorToast = `
          <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" >
              <div class="d-flex">
              <div class="me-1">
                  <i class="ti ti-alert-circle icon"></i>
              </div>
              <div id="error-msg" class="error-msg">
                An error occurred while uploading the icon.
              </div>
              </div>
              <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
          </div>
          `;
          $('#alert-con').append(errorToast);
        }
      });
    });
  });
</script>

@endsection
