@extends('_layouts.auth')

@section('title', 'Complete Profile')

@section("page-styles")
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/authentication/auth-bg/auth-style.css')}}">
@endsection

@section('content')
<section class="page page-center">
    <div class="container-1">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class=" col col-xl-10">
                <div class="row g-0">
                    <div class="card col-md-7 col-lg-7 card-left-border card-rb-none card-shadow-none" >
                        <form class="card-md" method="POST" action="{{ route('invitations.complete') }}">
                          @csrf
                            <div class="custom-shape-divider-bottom-1655027713 text-center mb-3">
                                <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                                    <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25" class="shape-fill"></path>
                                    <path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" opacity=".5" class="shape-fill"></path>
                                    <path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z" class="shape-fill"></path>
                                    <a href="." class="navbar-brand navbar-brand-autodark"><img src="{{ asset ('doi/assets/branding/fw-logo.png')}}" height="78" alt=""></a>
                                </svg>
                               
                            </div>
                            <div class="card-body">
                              <h2 class="card-title text-center mb-4">Complete your profile</h2>
                              <div class="mb-3">
                                <div class="row">
                                  <div class="col-6">
                                    <label class="form-label">First Name</label>
                                    <input type="text" value="{{ $invitation->first_name }}" class="form-control" placeholder="Enter name" readonly>
                                  </div>
                                  <div class="col-6">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" value="{{ $invitation->last_name }}" class="form-control" placeholder="Enter name" readonly>
                                  </div>
                                </div>
                              </div>
                              <div class="mb-3">
                                  <label class="form-label">Email address</label>
                                  <input type="email" name="email" value="{{ $invitation->email }}" class="form-control" placeholder="Enter email" readonly>
                              </div>
                              <div class="mb-3">
                                  <label class="form-label">Password</label>
                                  <div class="input-group input-group-flat">
                                  <input type="password" name="password" value="{{ old('password') }}" class="form-control @error('password') is-invalid @enderror"  placeholder="Password" id="passfield" autocomplete="off" required>
                                  <span class="input-group-text">
                                      <a href="#" onclick="viewPass();" id="pass-trigger" class="link-secondary" title="Show password" data-bs-toggle="tooltip"><!-- Download SVG icon from http://tabler-icons.io/i/eye -->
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
                                  <button type="submit" class="btn btn-primary w-100">Complete Profile</button>
                              </div>
                              <div class="text-center text-muted mt-3">
                                  Already have account? <a href="{{route('login')}}" tabindex="-1">Sign in</a>
                              </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-5 col-lg-5 d-flex align-items-center d-none d-md-block ">
                        <div class="card right-image-height card-lb-none card-shadow-none" >
                            <div class="right-image-browsing card-right-border card-border-4" >
                                <h1 class="text-center login-content-title">A Reason For Being</h1>
                                <span class="text-center d-flex justify-content-center align-items-center p-4 pt-0" style="text-shadow: 2px 2px 5px #206bc4;">“And I have filled him with the Spirit of God, with ability and intelligence, with knowledge and all craftsmanship, to devise artistic designs, to work in gold, silver, and bronze, in cutting stones for setting, and in carving wood, to work in every craft.” -- Exodus 31:3-5</span>
                               
                            </div>
                        </div>
                    </div>
                 
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('page-scripts')
<script type="text/javascript">
  function viewPass() {
    x = document.getElementById('passfield');
    if (x.type === "password") {
      x.type = "text";
    } else {
      x.type = "password";
    }
  }
</script>
@endsection