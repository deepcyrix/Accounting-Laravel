@extends('_layouts.auth.auth')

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
          <p>Maximize Your Surplus Potential  </p>
      {{-- <p>Drive Your Way to Cash Flow Surplus </p> --}}
          {{-- <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, 
            <br /> sed do eiusmod tempor incididunt ut labore
          </p> --}}
        </div>
      </div>
    </div>
    <div id="login-2-form" class="col-12 col-lg-6 col-xl-4 bg-white d-flex flex-column justify-content-center">
      <div class="container container-tight my-5 px-lg-5">
        <div class="text-center mb-4">
            <a href="." class="navbar-brand navbar-brand-autodark"><img src="{{ asset('doi/assets/branding/doi-logo.png') }}" height="38" alt="doi_logo"></a>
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
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Password">
                <span class="input-group-text p-2">
                  <a id="show-pass" href="#" class="link-secondary" title="Show password" data-bs-toggle="tooltip">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="2" /><path d="M22 12c-2.667 4.667 -6 7 -10 7s-7.333 -2.333 -10 -7c2.667 -4.667 6 -7 10 -7s7.333 2.333 10 7" /></svg>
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
                <button type="submit" class="btn btn-primary w-100">Login</button>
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
  <script src="{{ asset('doi/js/scripts/functions/show-pass.js') }}"></script>
@endsection