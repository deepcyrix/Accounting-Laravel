@extends('_layouts.auth')

@section('title', 'Account Locked')

@section('page-styles')
  <link href="{{ asset('doi/css/styles/pages/authentication/auth-style.css') }}" rel="stylesheet"/>
@endsection

@section('content')
  <div id="lock-screen" class="page page-center">
    <div class="container-tight">
      <form class="card card-lg border-0" action="{{ route('unlock-screen') }}" method="POST" autocomplete="off">
        @csrf
        <div class="card-body pt-5">
          <div class="step-1">
            <div class="text-center mb-4">
              <a href="." class="navbar-brand navbar-brand-autodark"><img src="{{ asset('doi/images/branding/doi-logo.png') }}" height="38" alt="doi_logo"></a>
            </div>
            {{-- <h2 class="card-title text-center mb-3">Account Locked</h2>
            <div class="mb-4">
              <div class="text-muted text-center">You have been idle for awhile, please enter your password to login again.</div>
            </div> --}}
            <h2 class="card-title text-center mb-3">Session Lock Screen</h2>
            <div class="mb-4">
              <div class="text-muted text-center">Auto-locks your session after inactivity to protect your privacy and data. Simply enter your password to unlock.</div>
            </div>
            <div class="text-center">
              @if(auser()->avatar)
                <span class="avatar avatar-xl mb-3 avatar-rounded" style="background-image: url({{ '/' . auser()->avatar }})"></span>
              @else
                <span id="attachment-span-tag" class="avatar avatar-xl mb-3 avatar-rounded">{{ auser()->initialName() }}</span>
              @endif
              <h3 class="m-0 mb-1"><a href="#">{{ auser()->full_name }}</a></h3>
            </div>
            <div class="my-3">
              <input type="hidden" name="url" value="{{ request()->url ?? $url }}">
              <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Enter password" required autocomplete="off">
              @error('password')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
              @enderror
            </div>
            <div class="form-footer">
              <button type="submit" class="btn btn-primary w-100">Unlock</button>
            </div>
            <div class="text-center text-muted mt-3">
              <a class="muted-link" href="{{ route('login') }}" tabindex="-1">Login to other account</a>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
@endsection

@section('page-scripts')
<script>
   history.pushState(null, null, location.href);
  window.addEventListener('popstate', function(event) {
      history.pushState(null, null, location.href);
  });
</script>
@endsection
