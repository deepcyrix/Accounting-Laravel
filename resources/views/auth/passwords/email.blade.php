@extends('_layouts.auth')



@section('content')
<style>
.tblr-round-border{
    border-radius: 14px;
}
.tblr-img{
    height: 90%;
    width: 90%;
}
/* Text Field Custom Start */
div.input-block {
    position: relative;
  }
  div.input-block input {
    font-size: .875rem;
    color: #495055;
    width: 100%;
    padding: 7px 12px;
    border-radius: 1rem;
    border: 2px solid #D9D9D9;
    outline: none;
  }
  div.input-block span.text-field-placeholder {
    position: absolute;
    margin: 10px 0;
    padding: 0 4px;
    color: #6c757d;
    display: flex;
    align-items: center;
    font-size: .875rem;
    top: 0;
    left: 17px;
    transition: all 0.2s;
    transform-origin: 0% 0%;
    background: none;
    pointer-events: none;
  }
  div.input-block input:valid+span.text-field-placeholder,
  div.input-block input:focus+span.text-field-placeholder {
    transform: scale(0.8) translateY(-20px);
    background: #fff;
  }
  div.input-block input:focus {
    color: #284B63;
    border-color: #284B63;
  }
  div.input-block input:focus+span.text-field-placeholder {
    color: #284B63;
  }
/* Text Field Custom End */
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card tblr-round-border mt-5">
                <div class="text-center mt-3 mb-3">
                    <img src="{{ asset('doi/assets/branding/fw-logo.png') }}" height="50" alt="">
                </div> 
                <h3 class="text-center mb-1">{{ __('Reset Password') }}</h3>
                <div class="card-body mt-0 pt-0">
                    @if (session('status'))
                        <div class="alert alert-important bg-success-lt" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf
                        <div class="row mb-3 d-flex justify-content-center mt-0 pt-0">
                            <div class="col-12 d-flex justify-content-center">
                                <img src="{{ asset('doi/Security-pana.png') }}" class="img-fluid tblr-img" alt="img-fluid">
                            </div>
                            <div class="col-12 d-flex justify-content-center">
                                <div class="input-block">
                                    <input id="email" type="email" class=" @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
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
                            <div class="col-md-12 d-flex justify-content-center mt-2">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Send Password Reset Link') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection