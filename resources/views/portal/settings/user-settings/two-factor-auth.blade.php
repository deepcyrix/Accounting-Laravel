@extends('_layouts.portal')

@section('title', 'Account Settings')

@section('content')
  <div class="container-xl">
    <div class="card">
      <div class="row g-0">
        <div class="col-3 d-md-block border-end">
          @include('portal.settings.user-settings.account-settings-sidemenu')
        </div>
        <div class="col d-flex flex-column">
          <div class="card-body">
            <h2 class="mt-1 mb-4">Two Factor Authentication</h2>
            <p>
              Add an extra layer of security to your account by using a one-time security code. Each time you login into your account, you'll need your password and your security code.
            </p>

            {{-- If 2FA is disabled (DEFAULT): --}}
            {{-- <p>Two Factor Authentication is currently <strong>disabled</strong>.</p>
            <div class="btn-list justify-content-center">
              <a href="#" class="btn btn-primary px-4">
                Enable
              </a>
            </div> --}}
            {{-- If 2FA is enabled: --}}
            <p>Two Factor Authentication is currently <strong>enabled</strong>.</p>
            <div class="btn-list justify-content-center">
              <a href="#" class="btn btn-outline-danger px-4">
                Disable
              </a>
            </div>
          </div>
          {{-- <div class="card-footer bg-transparent mt-auto">
            <div class="btn-list justify-content-end">
              <a href="#" class="btn btn-primary">
                Enable
              </a>
            </div>
          </div> --}}
        </div>
      </div>
    </div>
  </div>

@endsection

@section('page-scripts')
  
@endsection