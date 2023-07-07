@extends('_layouts.auth')

@section('title', 'Login')

@section('page-styles')
  <link href="{{ asset('doi/css/styles/pages/authentication/auth-style.css') }}" rel="stylesheet"/>
@endsection

@section('content')
  <div class="row g-0 flex-fill h-100">
    <div id="login-2-bg" class="col-12 col-lg-6 col-xl-8 d-none d-lg-flex">
      <div class="d-flex align-items-center">
        <div class="app-title">
          <h1>Cash Flow <br /> Management System</h1>
          <p>Maximize Your Surplus Potential</p>
        </div>
      </div>
    </div>
    <div id="login-2-form" class="col-12 col-lg-6 col-xl-4 bg-white d-flex flex-column justify-content-center">
      <div class="container container-tight my-5 px-lg-5">
        <div class="text-center mb-4">
            {{-- <a href="." class="navbar-brand navbar-brand-autodark"><img src="{{ asset('doi/assets/branding/doi-logo.png') }}" height="38" alt="doi_logo"></a> --}}
            {{-- <a href="." class="navbar-brand navbar-brand-autodark"><img src="{{ asset('doi/assets/branding/Final Logo-1.png') }}" height="75" alt="maxima_logo"></a> --}}
            <a href="." class="navbar-brand navbar-brand-autodark"><img src="{{ asset('doi/assets/branding/Final Logo-2.png') }}" height="75" alt="maxima_logo"></a>
        </div>
          <h2 class="card-title text-center mb-4">Login to your account</h2>
          <form class="card-md" method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
              <label class="form-label">Email address</label>
              <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Enter email">
              @error('email')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
              @enderror
            </div>
            <div class="mb-2">
              <label class="form-label">
                Password
                <span class="form-label-description">
                  <a href="{{route('password.request')}}">I forgot password</a>
                </span>
              </label>
              <div class="input-group input-group-flat">
                <input id="password" type="password" class="form-control password-field @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Password">
                <span class="input-group-text p-2">
                  <a id="show-pass" href="#" class="link-secondary toggle-password" title="Show password" data-bs-toggle="tooltip">
                    <i class="ti ti-eye icon"></i>
                  </a>
                </span>
                @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
              </div>
            </div>
            <div class="mb-2">
              <label class="form-check" for="remember">
              <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
              <span class="form-check-label">Remember me on this device</span>
              </label>
            </div>
            <div class="form-footer">
                <button type="submit" class="btn {{-- btn-primary --}} w-100" style="background:#2487c8/*#196cc5*/;color:#fff">Login</button>
            </div>
          </form>
          <div class="text-center text-muted mt-3">
            Don't have an account yet? Kindly contact your organization's admin.
          </div>
      </div>
    </div>
   
  </div>
@endsection

@section("page-scripts")
<script type="text/javascript">
  const passwordFields = document.querySelectorAll(".password-field");
  const toggleButtons = document.querySelectorAll(".toggle-password");

  toggleButtons.forEach(function (button, index) {
    button.addEventListener("click", function () {
      const passwordField = passwordFields[index];
      const type = passwordField.getAttribute("type") === "password" ? "text" : "password";
      passwordField.setAttribute("type", type);
      const title = type === "password" ? "Show password" : "Hide password";
      button.setAttribute("title", title);
      button.querySelector("i").classList.toggle("ti-eye");
      button.querySelector("i").classList.toggle("ti-eye-off");
      button.dataset.originalTitle = title; // update the Bootstrap tooltip
    });
  });
</script>
@endsection