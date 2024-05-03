@extends('_layouts.portal')

@section('title', auser()->organization?->name . ' Currency Settings')

@section('page-styles')
<style>
  .alert-container .alert{
    width: 448px;
    margin-bottom: 0px;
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
          <div class="mb-4">
            <h2 class="mt-1">Currency Settings</h2>
            <p>All information here will be shown in your Organization's Currency settings</p>
          </div>
          <div class="px-3">
            <form class="row g-3 mb-3 needs-validation" novalidate action="{{ route('portal.organization.bank-settings.update') }}" method="POST">
              @csrf
              @method('PATCH')
              <div class="row px-3">
                <div class="col-6 form-group mb-2">
                  <div class="form-label required">Primary Currency</div>
                  <select class="form-select" name="currency_id" id="currency_id" @cannot('update organizations') disabled @endcannot>
                    <option selected disabled>Select Primary Currency</option>
                    @foreach ($currencies as $currency)
                      @php
                        $selectedPrimary = auser()->organization?->currency_id == $currency->id
                          ?? $currency->id == old('currency_id')
                          ?? $currency->id == 111 //PHP
                      @endphp
                      <option value="{{ $currency->id }}" {{ $selectedPrimary? 'selected':'' }}>
                        {{ $currency->iso_code }} {{ $currency->name }}
                      </option>
                    @endforeach
                  </select>
                  @include('_partials.validation', [
                    'invalid' => 'Select Primary Currency'
                  ])
                </div>
                <div class="col-6 form-group mb-2">
                  <div class="form-label">Secondary Currency</div>
                  <select class="form-select" name="other_currency_id" id="secondary_currency_id" @cannot('update organizations') disabled @endcannot>
                    <option selected disabled>Select Secondary Currency</option>
                    @foreach ($currencies as $currency)
                      @php
                        $selectedSecondary = auser()->organization?->other_currency_id == $currency->id
                          ?? $currency->id == old('other_currency_id')
                          ?? $currency->id == 111 //PHP
                      @endphp
                      <option value="{{ $currency->id }}" {{ $selectedSecondary? 'selected':'' }}>
                        {{ $currency->iso_code }} {{ $currency->name }}
                      </option>
                    @endforeach
                  </select>
                  <p class="text-muted form-text mb-0">
                    <a href="{{ route('portal.conversion-rates.index') }}" target="_blank" id="project-create">Click Here</a> to manage conversion rates.
                  </p>
                  @include('_partials.validation', [
                    'invalid' => 'Select Secondary Currency'
                  ])
                </div>
                {{-- <div class="col-6 form-group mb-2">
                  <div class="form-label">Third Currency</div>
                  <select class="form-select" name="third_currency_id" id="third_currency_id" @cannot('update organizations') disabled @endcannot>
                    <option selected disabled>Select Third Currency</option>
                    @foreach ($currencies as $currency)
                      @php
                        $selectedPrimary = auser()->organization?->third_currency_id == $currency->id
                          ?? $currency->id == old('third_currency_id')
                          ?? $currency->id == 111 //PHP
                      @endphp
                      <option value="{{ $currency->id }}" {{ $selectedPrimary? 'selected':'' }}>
                        {{ $currency->iso_code }} {{ $currency->name }}
                      </option>
                    @endforeach
                  </select>
                  @include('_partials.validation', [
                    'invalid' => 'Select Third Currency'
                  ])
                </div>
                <div class="col-6 form-group mb-2">
                  <div class="form-label">Fourth Currency</div>
                  <select class="form-select" name="fourth_currency_id" id="fourth_currency_id" @cannot('update organizations') disabled @endcannot>
                    <option selected disabled>Select Fourth Currency</option>
                    @foreach ($currencies as $currency)
                      @php
                        $selectedPrimary = auser()->organization?->fourth_currency_id == $currency->id
                          ?? $currency->id == old('fourth_currency_id')
                          ?? $currency->id == 111 //PHP
                      @endphp
                      <option value="{{ $currency->id }}" {{ $selectedPrimary? 'selected':'' }}>
                        {{ $currency->iso_code }} {{ $currency->name }}
                      </option>
                    @endforeach
                  </select>
                  @include('_partials.validation', [
                    'invalid' => 'Select Fourth Currency'
                  ])
                </div> --}}
              </div>
              <div class="col-12 col-md-12 px-3">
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

@section('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@include('_partials.validation-js')
@endsection

@section('page-scripts')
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
  $("#third_currency_id").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select third currency",
  });
  $("#fourth_currency_id").select2({
    dropdownAutoWidth: true,
    width: '100%',
    placeholder: "Select fourth currency",
  });
</script>
@endsection
