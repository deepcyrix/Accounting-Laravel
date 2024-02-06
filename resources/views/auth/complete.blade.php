@extends('_layouts.auth')

@section('title', 'Profile Completion')

@section('page-styles')
  <link href="{{ asset('doi/css/styles/pages/authentication/auth-style.css') }}" rel="stylesheet"/>
@endsection

@section('content')
  <!-- <div class="row g-0 flex-fill h-100">
    <div id="login-2-bg" class="col-12 col-lg-6 col-xl-8 d-none d-lg-flex">
      <div class="d-flex align-items-center">
        <div class="app-title">
          @include('_layouts.sections.branding.description')
        </div>
        <div id="login-2-form" class="col-12 col-lg-6 col-xl-4 bg-white d-flex flex-column justify-content-center">
          <div class="container container-tight my-5 px-lg-5">
            <div class="text-center mb-4">
                @include('_layouts.sections.branding.logo')
            </div>
              <h2 class="card-title text-center mb-4">Complete your profile</h2>
              <form class="card-md" method="POST" action="{{ route('invitations.complete') }}">
                @csrf
                <div class="mb-3">
                  <div class="row">
                    <div class="col-6">
                      <label class="form-label">First Name</label>
                      <input name="first_name" type="text" value="{{ $invitation?->first_name }}" class="form-control" placeholder="Enter first name" required>
                      @include('_partials.validation', [
                        'invalid' => 'enter first name'
                      ])
                    </div>
                    <div class="col-6">
                      <label class="form-label">Last Name</label>
                      <input name="last_name" type="text" value="{{ $invitation?->last_name }}" class="form-control" placeholder="Enter last name" required>
                      @include('_partials.validation', [
                        'invalid' => 'enter last name'
                      ])
                    </div>
                  </div>
                </div>
                <div class="mb-3">
                  <label class="form-label">Email address</label>
                  <input type="email" name="email" value="{{ $invitation->email }}" class="form-control" placeholder="Enter email" readonly>
                </div>
                <div class="mb-3">
                  <div class="input-group input-group-flat">
                    <input id="password" type="password" class="form-control password-field @error('password') is-invalid @enderror" name="password" required placeholder="Password">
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
                  <label class="form-label">Password</label>
                  <div class="input-group input-group-flat">
                  <input type="password" name="password" value="{{ old('password') }}" class="form-control @error('password') is-invalid @enderror"  placeholder="Password" id="passfield" autocomplete="off" required>
                  <span class="input-group-text">
                      <a href="#" onclick="viewPass();" id="pass-trigger" class="link-secondary" title="Show password" data-bs-toggle="tooltip">
                      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="2" /><path d="M22 12c-2.667 4.667 -6 7 -10 7s-7.333 -2.333 -10 -7c2.667 -4.667 6 -7 10 -7s7.333 2.333 10 7" /></svg>
                      </a>
                  </span>
                  </div> 
                  @error('password')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                  @enderror
              </div>
              <div class="mb-3">
                  <label class="form-check">
                  <input type="checkbox" class="form-check-input" required/>
                  <span class="form-check-label">Agree the <a href="./terms-of-service.html" tabindex="-1">terms and policy</a>.</span>
                  </label>
              </div>
                <div class="form-footer">
                    <button type="submit" class="btn {{-- btn-primary --}} w-100" style="background:#2487c8/*#196cc5*/;color:#fff">Login</button>
                </div>
              </form>
              <div class="text-center text-muted mt-3">
                Already have account? <a href="{{route('login')}}" tabindex="-1">Sign in</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div> -->
  <div class="d-flex bg-register justify-content-around align-items-center">
    <div class="app-title">
      @include('_layouts.sections.branding.description')
    </div>
    <div class="bg-register-form d-flex flex-column justify-content-center rounded">
      <div class="container px-5 pt-1 pb-2">
        <div class="text-center mb-1">
            @include('_layouts.sections.branding.logo')
        </div>
          <h2 class="card-title text-center mb-3">Complete your profile</h2>
          <form class="card-md" method="POST" action="{{ route('invitations.complete') }}">
            @csrf
            <div class="mb-3">
              <div class="row">
                <div class="col-6">
                  <label class="form-label">First Name</label>
                  <input name="first_name" type="text" value="{{ $invitation?->first_name }}" class="form-control" placeholder="Enter first name" required>
                  @include('_partials.validation', [
                    'invalid' => 'enter first name'
                  ])
                </div>
                <div class="col-6">
                  <label class="form-label">Last Name</label>
                  <input name="last_name" type="text" value="{{ $invitation?->last_name }}" class="form-control" placeholder="Enter last name" required>
                  @include('_partials.validation', [
                    'invalid' => 'enter last name'
                  ])
                </div>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">Email address</label>
              <input type="email" name="email" value="{{ $invitation->email }}" class="form-control" placeholder="Enter email" readonly>
            </div>
            <div class="mb-3">
              <div class="input-group input-group-flat">
                <input id="password" type="password" class="form-control password-field @error('password') is-invalid @enderror" name="password" required placeholder="Password">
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
              <label class="form-label">Password</label>
              <div class="input-group input-group-flat">
              <input type="password" name="password" value="{{ old('password') }}" class="form-control @error('password') is-invalid @enderror"  placeholder="Password" id="passfield" autocomplete="off" required>
              <span class="input-group-text">
                  <a href="#" onclick="viewPass();" id="pass-trigger" class="link-secondary" title="Show password" data-bs-toggle="tooltip">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="2" /><path d="M22 12c-2.667 4.667 -6 7 -10 7s-7.333 -2.333 -10 -7c2.667 -4.667 6 -7 10 -7s7.333 2.333 10 7" /></svg>
                  </a>
              </span>
              </div> 
              @error('password')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
              @enderror
          </div>
          <div class="mb-3">
              <label class="form-check">
              <input type="checkbox" class="form-check-input" required/>
              <span class="form-check-label">Agree the <a href="./terms-of-service.html" tabindex="-1">terms and policy</a>.</span>
              </label>
          </div>
            <div class="form-footer">
                <button type="submit" class="btn {{-- btn-primary --}} w-100" style="background:#2487c8/*#196cc5*/;color:#fff">Login</button>
            </div>
          </form>
          <div class="text-center text-muted mt-3">
            Already have account? <a href="{{route('login')}}" tabindex="-1">Sign in</a>
        </div>
      </div>
    </div>
  </div>
  
@endsection

@section("page-scripts")
@include('_partials.validation-js')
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
