@extends('_layouts.auth')

@section('title', 'Confirm Password')

@section('content')
<div class="page page-center">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 mt-5">
            <div class="card border-0">
                <div class="card-body">
                    <div class="row">
                        <div class="col-5">
                            <img src="{{ asset('doi/images/illustrations/confirm.png') }}" class="img-fluid w-70 h-100 object-cover" alt="Confirm Password">
                        </div>
                        <div class="col-7">
                            <div class="row">
                                <div class="text-center mb-4">
                                    <img src="{{ asset('doi/images/branding/doi-logo.png') }}" height="50" alt="">
                                </div>  
                                <div class="col-12 mb-0 pb-0">
                                    <h3>{{ __('Confirm Password') }}</h3>
                                    {{ __('Please confirm your password before continuing.') }}
                                    <form method="POST" action="{{ route('password.confirm') }}">
                                        @csrf
                                        <div class="row d-flex justify-content-center mt-2">
                                            <div class="col-12 mb-3">
                                                <div class="input-block">
                                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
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
                                            <div class="col-12 d-flex mb-0 pb-0 row">
                                                <div class="col-6">
                                                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                                                        {{ __('Confirm Password') }}
                                                    </button>
                                                </div>
                                                <div class="col-6">
                                                    @if (Route::has('account.password-change'))
                                                    <a class="btn btn-link" href="{{ route('account.password-change') }}">
                                                        {{ __('Change Your Password?') }}
                                                    </a>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div> 
                            </div>                                                   
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection