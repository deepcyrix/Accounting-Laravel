@extends('_layouts.auth')

@section('title', 'Forgot Password')

@section('page-styles')
  <link href="{{ asset('doi/css/styles/pages/authentication/auth-style.css') }}" rel="stylesheet"/>
@endsection

@section('content')
  <div id="forgot-pass" class="page page-center">
    <div class="container-tight">
      <form class="card card-lg border-0" action="{{ route('password.update') }}" method="POST" autocomplete="off">
        @csrf
        <input type="hidden" name="token" value="{{ request()->token }}">
        <input type="hidden" id="email" name="email" value="{{ request()->email }}">
        <div class="card-body pt-5">
    <!-- STEP 3 (PASSWORD RESET): Enter new password -->
          <div class="step-3">
            <div class="text-center mb-4">
              @include('_layouts.sections.branding.logo')
            </div>
            <h2 class="card-title text-center mb-3">Reset your Password</h2>
            @if (count($errors) > 0)
              @foreach ($errors->all() as $error)
                <div class="alert alert-important bg-danger-lt alert-dismissible" role="alert" id="alert" style="width:308px">
                  <div class="d-flex">
                    <div class="me-1">
                      <i class="ti ti-alert-circle icon"></i>
                    </div>
                    <div id="error-msg" class="error-msg">
                      {{ $error }}
                    </div>
                  </div>
                  <a class="btn-close btn-close-gray" data-bs-dismiss="alert" aria-label="close"></a>
                </div>
              @endforeach
            @endif
            <div class="mb-4">
              <div class="text-muted">
                Your new password must be different to previously used passwords.
                <br/>Email: <i><b>{{ request()->email }}</b></i>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">
              Password
              </label>
              <div class="input-group input-group-flat">
                <input id="password" type="password" name="password" class="form-control password-field @error('password') is-invalid @enderror" placeholder="Password" required autocomplete="new-password">
                <span class="input-group-text">
                  <a href="#" class="link-secondary toggle-password" title="Show password" data-bs-toggle="tooltip" tabindex="-1">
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
              <label class="form-label">
              Confirm password
              </label>
              <div class="input-group input-group-flat">
                <input id="password-confirm" type="password" class="form-control password-field" name="password_confirmation" placeholder="Confirm password" autocomplete="new-password">
                <span class="input-group-text">
                  <a href="#" class="link-secondary toggle-password" title="Show password" data-bs-toggle="tooltip" tabindex="-1">
                    <i class="ti ti-eye icon"></i>
                  </a>
                </span>
              </div>
            </div>
            <div class="form-footer">
              <button type="submit" class="btn btn-primary w-100">Reset Password</button>
            </div>
            <div class="text-center text-muted mt-3">
              <a class="muted-link" href="{{ route('login') }}" tabindex="-1">Back to login</a>
            </div>
          </div>
    <!-- STEP 3 (PASSWORD RESET) END -->
        </div>
      </form>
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