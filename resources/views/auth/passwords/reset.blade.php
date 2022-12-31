@extends('_layouts.auth')

@section('content')
<style>
    .tblr-btn{
        width: 100%;
    }
    .tblr-round-border{
        border-radius: 14px;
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
        <div class="col-md-8">
            <div class="card tblr-round-border mt-5">

                <div class="card-body">
                    
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        <input type="hidden" name="token" value="{{ request()->token }}">
                        <div class="row d-flex justify-content-center">
                            <div class="col-5 d-flex justify-content-center">
                                <img src="{{ asset('doi/preset.png') }}" class="img-fluid object-cover" alt="img-fluid">
                            </div>
                            <div class="col-7">
                                <div class="text-center mb-4">
                                    <img src="{{ asset('doi/assets/branding/fw-logo.png') }}" height="50" alt="">
                                </div>  
                                <h3>{{ __('Reset Password') }}</h3>
                                <div class="row mb-3">
                                    <div class="col-md-12 mb-3">
                                        <div class="input-block">
                                            <input id="email" type="email" class=" @error('email') is-invalid @enderror" name="email" value="{{ request()->email ?? old('email') }}" required autocomplete="email" autofocus>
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
        
                                    <div class="col-md-12 mb-3">
                                        <div class="input-block">
                                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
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
        
                                    <div class="col-md-12 mb-2">
                                        <div class="input-block">
                                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                                            <span class="text-field-placeholder">
                                                {{ __('Confirm Password') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-0 d-flex justify-content-center">
                                    <div class="col-md-12 d-flex justify-content-center">
                                        <button type="submit" class="btn btn-primary tblr-btn">
                                            {{ __('Reset Password') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection