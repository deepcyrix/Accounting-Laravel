@extends('_layouts.portal')

@section('title', 'Two-Factor Authentication')

@section('page-styles')
<style>
  .nav-tabs .tabs{
    padding: 10px;
    margin-bottom: 10px;
    transition: .3s;
  }
  .nav-tabs .nav-link{
    background-color: white;
  }
  .nav-tabs .nav-link.active{
    border: 1px solid #206bc4;
    background-color: white;
    border-radius: 4px;
  }
  .theme-dark .nav-tabs .nav-link{
    border: 1px solid inherit;
    background-color: transparent;
    color: white;
  }
  .theme-dark .nav-tabs .nav-link.active{
    border: 1px solid #2aa4f2;
    background-color: transparent;
    color: white;
  }
  .theme-dark .card .card-body .bg-qr-white{
    background-color: white !important;
    border-radius: 10px !important;
  }

  /* Recovery Code Style */
  .list-column{
    column-count: 2;
  }

  @media only screen and (max-device-width: 600px), only screen and (max-width: 600px) {
    .list-column{
      column-count: 1;
    }
  }

</style>
@endsection

@section('content')
<div class="container-xl">
  <div class="card">
    <div class="row g-0">
      <div class="col-3 d-md-block border-end">
        @include('account.partials.account-settings-sidemenu')
      </div>
      <div class="col d-flex flex-column">
        <form method="POST" action="{{route('two-factor.enable')}}" id="ajaxform">
          @csrf
        <div class="card-body">
          <h2 class="mt-1 mb-4">Two Factor Authentication</h2>
          <p>
            Add an extra layer of security to your account by using a one-time security code. Each time you login into your account, you'll need your password and your security code.
          </p>
          @if (auth()->user()->two_factor_secret)
            @method("DELETE")
            {{-- If 2FA is enabled: --}}
            <div class="d-lg-flex d-md-block align-items-center justify-content-center">
              <div class="">
              <h4>Google Authenticator</h4>
              <p>Download and Install Google Authenticator to access your code<br>
                Scan the QR Code.
              </p>
              <p>
                <a href="https://chrome.google.com/webstore/detail/authenticator/bhghoamapcdpbohphigoooaddinpkbai"
                    class="btn btn-light mb-1">
                  <i class="ti ti-puzzle me-1"></i>
                  Google Extention
                </a>

                <a href="https://play.google.com/store/apps/details?id=com.google.android.apps.authenticator2&gl=US"
                    class="btn btn-light mb-1">
                  <i class="ti ti-brand-google-play me-1"></i>
                  Play Store
                </a>

                <a href="https://apps.apple.com/us/app/google-authenticator/id388497605"
                    class="btn btn-light mb-1">
                  <i class="ti ti-brand-apple me-1"></i>
                  App Store
                </a>
              </p>
              </div>
              <div class="text-center m-md-3">
                <p class="p-3 bg-qr-white">{!! auth()->user()->twoFactorQrCodeSvg() !!}</p>
              </div>
            </div>
            <div class="card border-0 mb-3">
              <div class="card-body">
                <h3>Recovery Codes:</h3>
                <p>If you lose your account or can't retrieve a code via authentication app, you can use use these codes to get back into your account. <b>Save them in a safe place.</b>
                </p>
                <div class="d-flex justify-content-center">
                  <div>
                    <div class="border p-2">
                      <ul class="list-column  m-0">
                        @foreach (json_decode(decrypt(auth()->user()->two_factor_recovery_codes)) as $code)
                        <li class="m-1">{{$code}}</li>
                        @endforeach
                      </ul>
                    </div>
                    <p class="text-muted text-center"> Each code can only be used <b>once</b>.</p>
                  </div>
                </div>
                <div class="alert alert-important bg-info-lt" role="alert">
                  <div class="d-flex">
                    <div class="me-2">
                      <i class="ti ti-alert-circle"></i>
                    </div>
                    <div class="">
                      Make sure to store these codes where you can easily retrieve them.
                      You'll need them to log in if you can't access you account.
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <p>Two Factor Authentication is currently <strong>enabled</strong>.</p>
            <div class="btn-list justify-content-center">
              <button type="submit" class="btn btn-outline-danger px-4">
                Disable
              </button>
            </div>
          @else
          {{-- If 2FA is disabled (DEFAULT): --}}
            <p>Two Factor Authentication is currently <strong>disabled</strong>.</p>
            <div class="btn-list justify-content-center">
              <button type="submit" class="btn btn-primary px-4">
                Enable
              </button>
            </div>
          @endif
          {{-- If 2FA is disabled (DEFAULT): --}}
          {{-- <p>Two Factor Authentication is currently <strong>disabled</strong>.</p>
          <div class="btn-list justify-content-center">
            <a href="#" class="btn btn-primary px-4">
              Enable
            </a>
          </div> --}}
          
        </div>
        </form>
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
