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
<div class="container-fluid px-4">
  <div class="row">
    <div class="col-12">
      @include('_layouts.sections.misc.notif-alerts')
      <div class="row">
        <div class="col-md-3 mb-2 mb-md-0">
          @include('account.partials.sidemenu')
        </div>
        <div class="col-md-9 col-12">
          <div class="container">
            {{-- Alerts --}}
            @if (session('status') == "two-factor-authentication-disabled")
            <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert">
              <div class="d-flex">
                <div class="me-1">
                  <i class="ti ti-alert-circle"></i>
                </div>
                <div>
                  Two Factor Authentication has been disabled!
                </div>
              </div>
              <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
            </div>

            @endif
            @if (session('status') == "two-factor-authentication-enabled")
            <div class="alert alert-important bg-success-lt alert-dismissible" role="alert">
              <div class="d-flex">
                <div class="me-1">
                  <i class="ti ti-check"></i>
                </div>
                <div>
                  Two Factor Authentication has been enabled!
                </div>
              </div>
              <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
            @endif
            {{-- Alerts End --}}

            <form method="POST" action="{{route('two-factor.enable')}}" id="ajaxform">
              @csrf

              @if (auth()->user()->two_factor_secret)
              @method("DELETE")
              <div class="card border-0 mb-3">
                <div class="card-body">
                  <h3>Two Factor Authentication (2FA)</h3>
                  <p>
                    To ensure the security of your account.
                    you must enter a verification code to authenticate your identity whenever you log in.
                  </p>
                  {{-- <div class="d-flex align-items-center">
                    <div>
                      <h4>Google Authenticator</h4>
                      <p>Download and Install Google Authenticator to access your code<br>
                        Scan the QR Code
                      </p>
                      <p class="text-center">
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
                    <div class="flex-fill text-center">
                      <span>{!! auth()->user()->twoFactorQrCodeSvg() !!}</span>
                    </div>
                  </div> --}}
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
              <div class="alert alert-important bg-danger-lt text-center" role="alert">
                <p class="mx-3">Turning off Two-Factor Authentication means you won't need to enter a security code when you log in.</p>
                <p class=" mx-3"><b>Note:</b> If you disabled the 2FA and enabled it again, you'll have to scan the QR Code and save the recovery code again.</p>
                <button class="btn btn-danger text-center" type="submit">Disable 2FA</button>
              </div>

              @else
              <div class="card border-0 mb-3">
                <div class="card-body">
                  <h3>Two Factor Authentication (2FA)</h3>
                  <p class="m-4"> Add an extra layer of security to your account by using a one-time security code.
                    Each time you login into your account, you'll need your password and your security code.
                  </p>
                  <div class="text-center">
                    <button class="btn btn-primary" id="enable-2fa" type="submit">Enable 2FA</button>
                  </div>
                </div>
              </div>
              @endif
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
