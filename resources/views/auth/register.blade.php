@extends('_layouts.auth')

@section('title', 'Register')

@section('content')
  <div class="container-narrow">
    <div class="text-center mb-4">
      <a href="/" class="navbar-brand navbar-brand-autodark">
        <img src="{{ asset('doi/assets/branding/fw-logo.png') }}" height="45" alt="">
      </a>
    </div>
    <div class="card">
      <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="row row-0">
          <div class="col p-4">
            <div class="card-body">
            <h1 class="mb-3">{{ __('Register') }}</h1>
            <div class="alert-container" id="auth-alert-con" style="">
            
            </div>
            <div class="mb-3">
              <div class="input-block">
                <input id="first_name" type="text" class="@error('first_name') is-invalid @enderror" name="first_name" value="{{ old('first_name') }}" required autocomplete="name" autofocus>
                <span class="text-field-placeholder">
                  {{ __('First Name') }}
                </span>
                @error('first_name')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
              </div>
            </div>
            <div class="mb-3">
              <div class="input-block">
                <input id="last_name" type="text" class="@error('last_name') is-invalid @enderror" name="last_name" value="{{ old('last_name') }}" required autocomplete="name" autofocus>
                <span class="text-field-placeholder">
                  {{ __('Last Name') }}
                </span>
                @error('last_name')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
              </div>
            </div>
            <div class="mb-3">
              <div class="input-block">
                <input id="email" type="email" class="@error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">
                <span class="text-field-placeholder">
                  {{ __('Email Address') }}
                </span>
                @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
              </div>
            </div>

            <div class="mb-3">
              <div class="input-block">
                <input id="password" type="password" class="@error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                <span class="text-field-placeholder">
                  {{ __('Password') }}
                </span>
                @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
              </div>
            </div>

            <div class="mb-3">
              <div class="input-block">
                <input id="password-confirm" type="password" name="password_confirmation" required autocomplete="new-password">
                <span class="text-field-placeholder">
                  {{ __('Confirm Password') }}
                </span>
              </div>
            </div>

            <div class="form-footer">
              <button type="submit" class="btn btn-primary w-100 ">
                <span class="ms-auto">{{ __('Register') }}</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-narrow-right ms-auto" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                  <line x1="5" y1="12" x2="19" y2="12"></line>
                  <line x1="15" y1="16" x2="19" y2="12"></line>
                  <line x1="15" y1="8" x2="19" y2="12"></line>
                </svg>
              </button>
            </div>
          </div>
          </div>
          <div class="col-5 d-md-block d-none bg-cyan-lt">
            <img src="{{ asset('doi/register-img.png') }}" class="img-fluid w-100 h-100 object-cover" alt="Card side image">
          </div>
        </div>
      </form>
    </div>
  </div>

@endsection